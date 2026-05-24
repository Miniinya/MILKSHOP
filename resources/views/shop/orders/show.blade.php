@extends('layouts.shop')

@section('title', 'Chi tiet don hang - SellMilk')

@push('styles')
    <style>
        .order-show-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }
        .order-show-layout {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 14px;
        }
        .order-table {
            width: 100%;
            border-collapse: collapse;
        }
        .order-table th,
        .order-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #e3edf6;
        }
        .order-table th {
            color: #6f8295;
            font-size: 12px;
            text-transform: uppercase;
        }
        .pay-badge {
            border-radius: 999px;
            padding: 4px 8px;
            font-size: 12px;
            font-weight: 700;
        }
        @media (max-width: 980px) {
            .order-show-layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <div class="order-show-head">
        <h1 class="h4 mb-0">Don hang {{ $order->order_code }}</h1>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">Quay lai</a>
    </div>

    @if($order->payment_status === 'paid')
        <div class="alert alert-success shop-card">Don hang da thanh toan thanh cong.</div>
    @elseif($order->payment_method === 'vnpay')
        <div class="alert alert-warning shop-card">Don hang chua thanh toan thanh cong.</div>
    @endif

    <div class="order-show-layout">
        <div class="shop-card p-3">
            <h2 class="h5 mb-3">San pham</h2>
            <div class="table-responsive">
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>San pham</th>
                            <th class="text-end">Don gia</th>
                            <th class="text-end">SL</th>
                            <th class="text-end">Thanh tien</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td class="text-end">{{ number_format($item->unit_price) }}d</td>
                                <td class="text-end">{{ $item->quantity }}</td>
                                <td class="text-end fw-bold">{{ number_format($item->line_total) }}d</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <aside class="shop-card p-3">
            <h2 class="h5 mb-3">Thong tin don hang</h2>
            <p class="mb-1"><strong>Trang thai:</strong> {{ $order->status }}</p>
            <p class="mb-1">
                <strong>Thanh toan:</strong> {{ strtoupper($order->payment_method) }} -
                @if($order->payment_status === 'paid')
                    <span class="pay-badge text-bg-success">Da thanh toan</span>
                @elseif($order->payment_status === 'failed')
                    <span class="pay-badge text-bg-danger">That bai</span>
                @else
                    <span class="pay-badge text-bg-secondary">Chua thanh toan</span>
                @endif
            </p>
            <p class="mb-1"><strong>Nguoi nhan:</strong> {{ $order->customer_name }}</p>
            <p class="mb-1"><strong>SDT:</strong> {{ $order->customer_phone }}</p>
            <p class="mb-1"><strong>Email:</strong> {{ $order->customer_email }}</p>
            <p class="mb-2"><strong>Dia chi:</strong> {{ $order->customer_address }}</p>
            @if($order->note)
                <p class="mb-2"><strong>Ghi chu:</strong> {{ $order->note }}</p>
            @endif
            <hr>
            <div class="d-flex justify-content-between mb-2"><span>Tam tinh</span><strong>{{ number_format($order->subtotal) }}d</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Diem da dung</span><strong>{{ number_format($order->points_used) }} diem</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Giam tu diem</span><strong>-{{ number_format($order->points_discount) }}d</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Phi ship</span><strong>{{ number_format($order->shipping_fee) }}d</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Diem da nhan</span><strong>+{{ number_format($order->points_earned) }} diem</strong></div>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <span class="h6 mb-0">Tong</span>
                <span class="h5 text-primary mb-0">{{ number_format($order->total) }}d</span>
            </div>

            @if(auth()->check() && auth()->id() === $order->user_id && $order->payment_method === 'vnpay' && $order->payment_status === 'unpaid')
                <a href="{{ route('payment.vnpay.redirect', $order) }}" class="btn btn-primary w-100 mt-3">
                    Thanh toan lai bang VNPAY
                </a>
            @endif
        </aside>
    </div>
@endsection
