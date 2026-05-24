@extends('admin.layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header"><h3 class="card-title mb-0">Sửa thương hiệu #{{ $brand->id }}</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.brands.update', $brand) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Tên thương hiệu</label>
                    <input class="form-control" name="name" value="{{ old('name', $brand->name) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea class="form-control" rows="4" name="description">{{ old('description', $brand->description) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>
                    <select class="form-control" name="is_active">
                        <option value="1" @selected(old('is_active', $brand->is_active ? '1' : '0') === '1')>Hoạt động</option>
                        <option value="0" @selected(old('is_active', $brand->is_active ? '1' : '0') === '0')>Tạm ẩn</option>
                    </select>
                </div>
                <button class="btn btn-primary">Cập nhật</button>
                <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
@endsection
