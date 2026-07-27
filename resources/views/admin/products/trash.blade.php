@extends('admin.layouts.main')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Thùng rác (Sản phẩm đã xóa)</h2>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Quay lại danh sách</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-danger">
        <tr>
            <th>ID</th>
            <th>Hình ảnh</th>
            <th>Tên SP</th>
            <th>Ngày xóa</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>
                @if($product->image_path)
                    <img src="{{ Storage::url($product->image_path) }}" width="50" alt="Ảnh SP">
                @endif
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->deleted_at->format('d/m/Y H:i') }}</td>
            <td>
                <!-- Nút Khôi phục -->
                <form action="{{ route('admin.products.restore', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-success">Khôi phục</button>
                </form>

                <!-- Nút Xóa vĩnh viễn -->
                <form action="{{ route('admin.products.force_delete', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('CẢNH BÁO: Hành động này sẽ xóa vĩnh viễn dữ liệu và file đính kèm. Bạn có chắc không?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Xóa vĩnh viễn</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Thùng rác trống!</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $products->links() }}
@endsection