@extends('admin.layouts.admin')

@section('content')

<h3 class="mb-4">Dashboard</h3>

<div class="row">

    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalProducts }}</h3>
                <p>Sản phẩm</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalOrders }}</h3>
                <p>Đơn hàng</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ number_format($totalRevenue) }} đ</h3>
                <p>Doanh thu</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-dark">
            <div class="inner">
                <h3>{{ $totalUsers }}</h3>
                <p>Người dùng</p>
            </div>
        </div>
    </div>

</div>

<hr>

<h4>Đơn hàng gần đây</h4>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Mã đơn</th>
            <th>Khách hàng</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        @forelse($recentOrders as $order)
        <tr>
            <td>#{{ $order->id }}</td>
            <td>{{ $order->order_code }}</td>
            <td>{{ $order->user->name ?? '' }}</td>
            <td>{{ number_format($order->total) }} đ</td>
            <td>{{ $order->status }} / {{ $order->payment_status }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center text-muted">Chưa có đơn hàng.</td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
