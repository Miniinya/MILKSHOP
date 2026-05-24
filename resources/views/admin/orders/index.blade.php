@extends('admin.layouts.admin')

@section('content')
    <h3 class="mb-3">Quản lý đơn hàng</h3>

    <form class="row g-2 mb-3" method="GET" action="{{ route('admin.orders.index') }}">
        <div class="col-md-4">
            <input type="text" class="form-control" name="keyword" value="{{ request('keyword') }}" placeholder="Ma don, ten KH, SDT...">
        </div>
        <div class="col-md-3">
            <select class="form-control" name="status">
                <option value="">Tất cả trạng thái</option>
                <option value="pending" @selected(request('status') === 'pending')>Đang chờ</option>
                <option value="processing" @selected(request('status') === 'processing')>Đang xử lý</option>
                <option value="completed" @selected(request('status') === 'completed')>Hoàn thành</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Đã hủy</option>
                <option value="failed" @selected(request('status') === 'failed')>Thất bại</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Lọc</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->order_code }}</td>
                        <td>
                            <div>{{ $order->customer_name }}</div>
                            <small class="text-muted">{{ $order->customer_phone }}</small>
                        </td>
                        <td class="text-success fw-bold">{{ number_format($order->total) }} d</td>
                        <td>{{ strtoupper($order->payment_method) }} - {{ $order->payment_status }}</td>
                        <td>
                            <span class="badge bg-secondary">
                                @switch($order->status)
                                    @case('pending')
                                        Đang chờ
                                        @break
                                    @case('processing')
                                        Đang xử lý
                                        @break
                                    @case('completed')
                                        Hoàn thành
                                        @break
                                    @case('cancelled')
                                        Đã hủy
                                        @break
                                    @case('failed')
                                        Thất bại
                                        @break
                                    @default
                                        Không xác định
                                @endswitch
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">Chi tiết</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Chưa có đơn hàng.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $orders->withQueryString()->links() }}
@endsection
