<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\ProductRequest; 
use Illuminate\Support\Facades\Storage;
use App\Imports\ProductsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
class ProductAdminController extends Controller
{
    // 1. Hiển thị danh sách sản phẩm (Đã thêm Request $request để bắt form lọc)
    public function index(Request $request)
    {
        // Lấy toàn bộ danh mục để hiển thị ra thẻ <select>
        $categories = Category::all();

        // Khởi tạo query để chuẩn bị lọc
        $query = Product::query();

        // 1. Lọc theo từ khóa (Tên sản phẩm)
        if ($request->has('keyword') && $request->keyword != '') {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        // 2. Lọc theo danh mục
        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        // 3. Lọc theo trạng thái (Xuất bản / Bản nháp)
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Lấy kết quả cuối cùng (sắp xếp mới nhất lên đầu và phân trang)
        $products = $query->orderBy('id', 'desc')->paginate(5)->withQueryString();

        return view('admin.products.index', compact('products', 'categories'));
    }

    // 2. Form thêm mới
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // 3. Xử lý lưu sản phẩm mới
    public function store(ProductRequest $request)
    {
        // Lấy dữ liệu đã pass qua validation
        $data = $request->validated();

        // Xử lý upload ảnh (nếu có)
        if ($request->hasFile('image_up')) {
            $data['image_path'] = $request->file('image_up')->store('products/images', 'public');
        }

        // Xử lý upload tài liệu (nếu có)
        if ($request->hasFile('document_up')) {
            $data['document_path'] = $request->file('document_up')->store('products/documents', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('ok', 'Thêm sản phẩm thành công!');
    }

    // 4. Form sửa sản phẩm
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // 5. Xử lý cập nhật
    public function update(ProductRequest $request, string $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->validated();

        // Xử lý cập nhật ảnh
        if ($request->hasFile('image_up')) {
            // Xóa ảnh cũ
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            // Lưu ảnh mới
            $data['image_path'] = $request->file('image_up')->store('products/images', 'public');
        }

        // Xử lý cập nhật tài liệu
        if ($request->hasFile('document_up')) {
            // Xóa tài liệu cũ
            if ($product->document_path) {
                Storage::disk('public')->delete($product->document_path);
            }
            // Lưu tài liệu mới
            $data['document_path'] = $request->file('document_up')->store('products/documents', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('ok', 'Cập nhật sản phẩm thành công!');
    }

    // 6. Xóa mềm (Cho vào thùng rác)
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete(); // Soft Delete

        return redirect()->route('admin.products.index')->with('ok', 'Đã chuyển sản phẩm vào thùng rác!');
    }

    // ==========================================
    // CÁC HÀM XỬ LÝ THÙNG RÁC & TẢI FILE
    // ==========================================

    // 7. Hiển thị thùng rác
    public function trash()
    {
        // Lấy các sản phẩm đã xóa mềm
        $products = Product::onlyTrashed()->paginate(10);
        return view('admin.products.trash', compact('products'));
    }

    // 8. Khôi phục sản phẩm
    public function restore($id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->restore();

        return redirect()->route('admin.products.trash')->with('ok', 'Khôi phục sản phẩm thành công!');
    }

    // 9. Xóa vĩnh viễn (Xóa cả dữ liệu lẫn file thực tế)
    public function forceDelete($id)
    {
        $product = Product::withTrashed()->findOrFail($id);

        // Xóa file cứng trong storage
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        if ($product->document_path) {
            Storage::disk('public')->delete($product->document_path);
        }

        $product->forceDelete();

        return redirect()->route('admin.products.trash')->with('ok', 'Đã xóa vĩnh viễn sản phẩm!');
    }

    // 10. Tải tài liệu
    public function downloadDocument($id)
    {
        // Cho phép tải cả khi sản phẩm nằm trong thùng rác
        $product = Product::withTrashed()->findOrFail($id);
        
        if (!$product->document_path || !Storage::disk('public')->exists($product->document_path)) {
            abort(404, 'Không tìm thấy tài liệu đính kèm.');
        }

        return Storage::disk('public')->download($product->document_path);
    }
    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            Excel::import(new ProductsImport, $request->file('file_excel'));
            return redirect()->back()->with('ok', 'Import dữ liệu từ Excel thành công!');
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi khi import file: ' . $e->getMessage());
        }
    }
}