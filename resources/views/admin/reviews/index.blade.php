@extends('admin.layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Đánh giá sản phẩm</h3>
    </div>

    <form class="card card-body mb-3" method="GET" action="{{ route('admin.reviews.index') }}">
        <div class="row g-2">
            <div class="col-md-3">
                <select class="form-control" name="status">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" @selected(request('status') === 'pending')>Đang chờ</option>
                    <option value="approved" @selected(request('status') === 'approved')>Đã duyệt</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Bị từ chối</option>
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
                        <th>Tên sản phẩm</th>
                        <th>Người dùng</th>
                        <th>Đánh giá</th>
                        <th>Nội dung</th>
                        <th>Trạng thái</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td>#{{ $review->id }}</td>
                            <td>{{ $review->product?->name }}</td>
                            <td>{{ $review->user?->name }}</td>
                            <td>{{ $review->rating }}/5</td>
                            <td>{{ \Illuminate\Support\Str::limit($review->comment, 90) }}</td>
                            <td>
                                @switch($review->status)
                                    @case('pending')
                                        Chờ duyệt
                                        @break
                                    @case('approved')
                                        Đã duyệt
                                        @break
                                    @case('rejected')
                                        Bị từ chối
                                        @break
                                    @default
                                        Không xác định
                                @endswitch
                            </td>
                            <td class="text-end">
                                <form class="d-inline" method="POST" action="{{ route('admin.reviews.updateStatus', $review) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="approved">
                                    <button class="btn btn-sm btn-success">Duyệt</button>
                                </form>
                                <form class="d-inline" method="POST" action="{{ route('admin.reviews.updateStatus', $review) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <button class="btn btn-sm btn-danger">Từ chối</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Không có đánh giá.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $reviews->links() }}
    </div>
@endsection
