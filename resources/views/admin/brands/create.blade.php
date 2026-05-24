@extends('admin.layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header"><h3 class="card-title mb-0">Thêm thương hiệu</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.brands.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Tên thương hiệu</label>
                    <input class="form-control" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea class="form-control" rows="4" name="description">{{ old('description') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>
                    <select class="form-control" name="is_active">
                        <option value="1" @selected(old('is_active', '1') === '1')>Hoạt động</option>
                        <option value="0" @selected(old('is_active') === '0')>Tạm ẩn</option>
                    </select>
                </div>
                <button class="btn btn-primary">Lưu</button>
                <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
@endsection
