@extends('admin.layouts.main')

@section('content')
<h2>Thêm Sản phẩm mới</h2>

<!-- QUAN TRỌNG: Phải có enctype="multipart/form-data" mới upload file được -->
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="mb-3">
        <label>Tên sản phẩm *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Danh mục</label>
            <select name="category_id" class="form-select">
                <option value="">-- Chọn danh mục --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Giá *</label>
            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}">
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label>Mô tả</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Ảnh đại diện (Tối đa 2MB)</label>
            <input type="file" name="image_up" class="form-control @error('image_up') is-invalid @enderror" accept="image/*">
            @error('image_up') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label>Tài liệu đính kèm (PDF, DOC - Tối đa 5MB)</label>
            <input type="file" name="document_up" class="form-control @error('document_up') is-invalid @enderror" accept=".pdf,.doc,.docx">
            @error('document_up') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label>Trạng thái</label>
        <select name="status" class="form-select">
            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Bản nháp</option>
            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Xuất bản</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">Lưu sản phẩm</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Hủy</a>
</form>
@endsection