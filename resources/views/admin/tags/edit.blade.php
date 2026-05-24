@extends('admin.layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header"><h3 class="card-title mb-0">Sửa tag #{{ $tag->id }}</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.tags.update', $tag) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Tên tag</label>
                    <input class="form-control" name="name" value="{{ old('name', $tag->name) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Loại tag</label>
                    <select class="form-control" name="type" required>
                        <option value="age" @selected(old('type', $tag->type) === 'age')>Độ tuối</option>
                        <option value="need" @selected(old('type', $tag->type) === 'need')>Nhu cầu</option>
                        <option value="form" @selected(old('type', $tag->type) === 'form')>Dạng sữa</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>
                    <select class="form-control" name="is_active">
                        <option value="1" @selected(old('is_active', $tag->is_active ? '1' : '0') === '1')>Hoạt động</option>
                        <option value="0" @selected(old('is_active', $tag->is_active ? '1' : '0') === '0')>Tạm ẩn</option>
                    </select>
                </div>
                <button class="btn btn-primary">Cập nhật</button>
                <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
@endsection
