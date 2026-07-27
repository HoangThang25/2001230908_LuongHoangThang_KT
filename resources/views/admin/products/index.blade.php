@extends('admin.layouts.main')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Danh sách Sản phẩm</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Thêm mới</a>
</div>
<!-- Nút tải file mẫu (lưu ý có chữ storage vì nằm trong storage/app/public) -->
<a href="{{ asset('storage/uploads/product_template.xlsx') }}" class="btn btn-info mb-3">Tải file Excel mẫu</a>

<!-- Form Upload file Excel -->
<form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data" class="mb-3">
    @csrf
    <div class="input-group">
        <input type="file" name="file_excel" class="form-control" required accept=".xlsx, .xls, .csv">
        <button type="submit" class="btn btn-success">Import vào Database</button>
    </div>
</form>
<!-- Form Lọc & Tìm kiếm -->
<form action="{{ route('admin.products.index') }}" method="GET" class="row g-3 mb-4">
    <div class="col-md-4">
        <input type="text" name="keyword" class="form-control" placeholder="Tìm tên sản phẩm..." value="{{ request('keyword') }}">
    </div>
    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="">-- Tất cả danh mục --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">-- Tất cả trạng thái --</option>
            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Xuất bản</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Bản nháp</option>
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-secondary w-100">Lọc</button>
    </div>
</form>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Hình ảnh</th>
            <th>Tên SP</th>
            <th>Danh mục</th>
            <th>Giá</th>
            <th>Tài liệu</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>
                @if($product->image_path)
                    <img src="{{ Storage::url($product->image_path) }}" width="50" alt="Ảnh SP">
                @endif
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->name ?? 'Không có' }}</td>
            <td>{{ number_format($product->price) }} VNĐ</td>
            <td>
                @if($product->document_path)
                    <a href="{{ route('admin.products.download', $product->id) }}" class="btn btn-sm btn-info">Tải file</a>
                @endif
            </td>
            <td>
                <span class="badge {{ $product->status == 'published' ? 'bg-success' : 'bg-warning' }}">
                    {{ $product->status == 'published' ? 'Xuất bản' : 'Bản nháp' }}
                </span>
            </td>
            <td>
                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning">Sửa</a>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Đưa vào thùng rác?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Phân trang -->
{{ $products->links() }}
@endsection