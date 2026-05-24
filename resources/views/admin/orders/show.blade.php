@extends('admin.layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Đơn hàng {{ $order->order_code }}</h3>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">Quay lại</a>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header">Chi tiết sản phẩm</div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-end">SL</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td class="text-end">{{ number_format($item->unit_price) }} d</td>
                                    <td class="text-end">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_format($item->line_total) }} d</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card mb-3">
                <div class="card-header">Thông tin giao hàng</div>
                <div class="card-body">
                    <p class="mb-1"><strong>Khách:</strong> {{ $order->customer_name }}</p>
                    <p class="mb-1"><strong>SDT:</strong> {{ $order->customer_phone }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $order->customer_email }}</p>
                    <p class="mb-2"><strong>Địa chỉ:</strong> {{ $order->customer_address }}</p>
                    @if($order->note)
                        <p class="mb-0"><strong>Ghi chú:</strong> {{ $order->note }}</p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">Cập nhật trạng thái</div>
                <div class="card-body">
                    <p class="mb-1"><strong>Payment:</strong> {{ strtoupper($order->payment_method) }} - {{ $order->payment_status }}</p>
                    <p class="mb-1"><strong>Điểm đã dùng:</strong> {{ number_format($order->points_used) }} điểm</p>
                    <p class="mb-1"><strong>Giảm từ điểm:</strong> -{{ number_format($order->points_discount) }} d</p>
                    <p class="mb-3"><strong>Điểm đã nhận:</strong> +{{ number_format($order->points_earned) }} điểm</p>
                    <p class="mb-3"><strong>Tổng tiền:</strong> {{ number_format($order->total) }} d</p>

                    <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
                        @csrf
                        @method('PATCH')
                        <div class="mb-2">
                            <select name="status" class="form-control">
                                @php
                                $statuses = [
                                    'pending' => 'Đang chờ',
                                    'processing' => 'Đang xử lý',
                                    'completed' => 'Hoàn thành',
                                    'cancelled' => 'Đã hủy',
                                    'failed' => 'Thất bại'
                                ];
                                @endphp
                                @foreach($statuses as $value => $text)
                                    <option value="{{ $value }}" @selected($order->status === $value)>
                                        {{ $text }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-primary">Lưu trạng thái</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
