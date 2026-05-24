@extends('layouts.shop')

@section('title', 'Đơn hàng - SellMilk')

@push('styles')
    <style>
        .orders-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }
        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }
        .orders-table th,
        .orders-table td {
            border-bottom: 1px solid #e2edf6;
            padding: 10px 8px;
            vertical-align: middle;
        }
        .orders-table th {
            color: #6f8397;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: .35px;
        }
        .status-pill {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
            background: #eef5fb;
            color: #35506a;
        }
        .point-wallet {
            border: 1px solid #cfe2f0;
            border-radius: 14px;
            background: linear-gradient(120deg, #f8fcff 0%, #edf7ff 100%);
            padding: 14px;
        }
        .point-value {
            font-size: 30px;
            font-weight: 800;
            color: #115a95;
            line-height: 1;
        }
        .point-history-table {
            width: 100%;
            border-collapse: collapse;
        }
        .point-history-table th,
        .point-history-table td {
            border-bottom: 1px dashed #dbe9f4;
            padding: 8px 6px;
            font-size: 13px;
        }
        .point-history-table th {
            color: #6c8195;
            text-transform: uppercase;
            font-size: 11px;
        }
        .point-plus {
            color: #198754;
            font-weight: 700;
        }
        .point-minus {
            color: #dc3545;
            font-weight: 700;
        }
    </style>
@endpush

@section('content')
    <div class="orders-head">
        <h1 class="h4 mb-0">Đơn hàng của tôi</h1>
        <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary btn-sm">Tiếp tục mua hàng</a>
    </div>

    <div class="shop-card p-3 mb-3">
        <div class="row g-3">
            <div class="col-12 col-lg-4">
                <div class="point-wallet h-100">
                    <div class="text-muted mb-1">Số điểm hiện tại</div>
                    <div class="point-value">{{ number_format($userPoints) }} điểm</div>
                    <div class="small text-muted mt-2">Có thể dùng điểm khi thanh toán để giảm giá đơn hàng.</div>
                </div>
            </div>
            <div class="col-12 col-lg-8">
                <div class="table-responsive">
                    <table class="point-history-table">
                        <thead>
                            <tr>
                                <th>Thời gian</th>
                                <th>Loại</th>
                                <th>Đơn hàng</th>
                                <th>Điểm</th>
                                <th>Số dư</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pointTransactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->created_at->format('d/m H:i') }}</td>
                                    <td>
                                        @switch($transaction->type)
                                        @case('earn')
                                            Nhận điểm
                                            @break
                                        @case('refund')
                                            Hoàn điểm
                                            @break
                                        @case('redeem')
                                            Sử dụng điểm
                                            @break
                                        @default
                                            Không xác định
                                    @endswitch
                                    </td>
                                    <td>{{ $transaction->order?->order_code ?? '-' }}</td>
                                    <td class="{{ $transaction->points >= 0 ? 'point-plus' : 'point-minus' }}">
                                        {{ $transaction->points >= 0 ? '+' : '' }}{{ number_format($transaction->points) }}
                                    </td>
                                    <td>{{ number_format($transaction->balance_after) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Chưa có lịch sử điểm.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <form class="shop-card p-3 mb-3 row g-2" method="GET" action="{{ route('orders.index') }}">
        <div class="col-12 col-md-4">
            <select class="form-select" name="status">
                <option value="">Tất cả trạng thái</option>
                <option value="pending" @selected(request('status') === 'pending')>Đang chờ</option>
                <option value="processing" @selected(request('status') === 'processing')>Đang xử lý</option>
                <option value="completed" @selected(request('status') === 'completed')>Hoàn thành</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Đã hủy</option>
                <option value="failed" @selected(request('status') === 'failed')>Thất bại</option>
            </select>
        </div>
        <div class="col-12 col-md-2">
            <button class="btn btn-primary w-100">Lọc</button>
        </div>
    </form>

    <div class="shop-card p-2 p-md-3">
        <div class="table-responsive">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày tạo</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái</th>
                        <th>Tổng tiền</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->order_code }}</td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                {{ strtoupper($order->payment_method) }}
                                <div class="small text-muted">{{ $order->payment_status }}</div>
                            </td>
                            <td><span class="status-pill">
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
                            </span></td>
                            <td class="fw-bold text-primary">{{ number_format($order->total) }}d</td>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Chi tiết</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Bạn chưa có đơn hàng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $orders->links() }}
    </div>
@endsection
