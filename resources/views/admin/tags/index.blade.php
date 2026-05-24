@extends('admin.layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Quản lý thẻ phân loại</h3>
        <a href="{{ route('admin.tags.create') }}" class="btn btn-primary btn-sm">Thêm tag</a>
    </div>

    <form class="card card-body mb-3" method="GET" action="{{ route('admin.tags.index') }}">
        <div class="row g-2">
            <div class="col-md-4">
                <input class="form-control" name="keyword" value="{{ request('keyword') }}" placeholder="Tim tag">
            </div>
            <div class="col-md-3">
                <select class="form-control" name="type">
                    <option value="">Tất cả loại</option>
                    <option value="age" @selected(request('type') === 'age')>Độ tuổi</option>
                    <option value="need" @selected(request('type') === 'need')>Nhu cầu</option>
                    <option value="form" @selected(request('type') === 'form')>Dạng sữa</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary w-100">Lọc</button>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tag</th>
                        <th>Loại</th>
                        <th>Trạng thái</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tags as $tag)
                        <tr>
                            <td>#{{ $tag->id }}</td>
                            <td>
                                <div class="fw-bold">{{ $tag->name }}</div>
                                <small class="text-muted">{{ $tag->slug }}</small>
                            </td>
                            <td>
                                <span class="badge
                                    @switch($tag->type)
                                        @case('age') bg-primary @break
                                        @case('need') bg-success @break
                                        @case('form') bg-info @break
                                    @endswitch
                                ">
                                    @switch($tag->type)
                                        @case('age') Độ tuổi @break
                                        @case('need') Nhu cầu @break
                                        @case('form') Dạng sữa @break
                                    @endswitch
                                </span>
                            </td>
                            <td>{{ $tag->is_active ? 'Hoạt động' : 'Tạm ẩn' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.tags.edit', $tag) }}" class="btn btn-sm btn-warning">Sửa</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.tags.destroy', $tag) }}" onsubmit="return confirm('Xóa tag này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Không có tag.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $tags->links() }}
    </div>
@endsection
