@extends('admin.layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Quản lý lộ trình dinh dưỡng</h3>
        <a href="{{ route('admin.roadmaps.create') }}" class="btn btn-primary btn-sm">Thêm lộ trình</a>
    </div>

    <form class="card card-body mb-3" method="GET" action="{{ route('admin.roadmaps.index') }}">
        <div class="row g-2">
            <div class="col-md-4">
                <input class="form-control" name="keyword" value="{{ request('keyword') }}" placeholder="Tim theo tieu de">
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary w-100">Tìm</button>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tiêu đề</th>
                        <th>Số bước</th>
                        <th>Trạng thái</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roadmaps as $roadmap)
                        <tr>
                            <td>#{{ $roadmap->id }}</td>
                            <td>{{ $roadmap->title }}</td>
                            <td>{{ $roadmap->steps_count }}</td>
                            <td>{{ $roadmap->is_active ? 'Hoạt động' : 'Tạm ngưng' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.roadmaps.edit', $roadmap) }}" class="btn btn-sm btn-warning">Sửa</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.roadmaps.destroy', $roadmap) }}" onsubmit="return confirm('óa lộ trình này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Không có lộ trình.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $roadmaps->links() }}
    </div>
@endsection
