@extends('admin.layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Quản lý thương hiệu</h3>
        <a href="{{ route('admin.brands.create') }}" class="btn btn-primary btn-sm">Thêm thương hiệu</a>
    </div>

    <form class="card card-body mb-3" method="GET" action="{{ route('admin.brands.index') }}">
        <div class="row g-2">
            <div class="col-md-4">
                <input class="form-control" name="keyword" value="{{ request('keyword') }}" placeholder="Tim theo ten thuong hieu">
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary w-100">Tim</button>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên</th>
                        <th>Trạng thái</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($brands as $brand)
                        <tr>
                            <td>#{{ $brand->id }}</td>
                            <td>
                                <div class="fw-bold">{{ $brand->name }}</div>
                                <div class="small text-muted">{{ $brand->slug }}</div>
                            </td>
                            <td>{{ $brand->is_active ? 'Hoạt động' : 'Tạm ẩn' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.brands.edit', $brand) }}" class="btn btn-sm btn-warning">Sửa</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.brands.destroy', $brand) }}" onsubmit="return confirm('Xóa thương hiệu này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Không có dữ liệu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $brands->links() }}
    </div>
@endsection
