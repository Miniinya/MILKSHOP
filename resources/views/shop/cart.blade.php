@extends('layouts.shop')

@section('title', 'Gio hang - SellMilk')

@push('styles')
    <style>
        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 14px;
        }
        .cart-table-wrap {
            overflow: hidden;
        }
        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }
        .cart-table th,
        .cart-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #e3eef6;
            vertical-align: middle;
        }
        .cart-table th {
            font-size: 13px;
            color: #658097;
            text-transform: uppercase;
            letter-spacing: .4px;
        }
        .product-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .product-cell img {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #d9e8f3;
            background: #f8fcff;
        }
        .qty-form {
            display: flex;
            gap: 6px;
            align-items: center;
        }
        .qty-form input {
            width: 86px;
        }
        .summary-card {
            padding: 14px;
            height: fit-content;
            position: sticky;
            top: 16px;
        }
        .summary-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            color: #58718a;
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            font-family: 'Sora', sans-serif;
            color: #103659;
            margin-top: 10px;
            font-size: 20px;
        }
        @media (max-width: 1024px) {
            .cart-layout {
                grid-template-columns: 1fr;
            }
            .summary-card {
                position: static;
            }
        }
    </style>
@endpush

@section('content')
    <h1 class="h4 mb-3">Giỏ hàng của bạn</h1>

    @if($cartItems->isEmpty())
        <div class="shop-card p-4 text-center">
            <h2 class="h5">Giỏ hàng đang trống</h2>
            <p class="text-muted mb-3">Hay quay lại cửa hàng để chọn sữa và combo phù hợp.</p>
            <a class="btn btn-primary" href="{{ route('shop.index') }}">Mua ngay</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="shop-card cart-table-wrap">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $item)
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        @if($item['product']->primary_image)
                                            <img src="{{ asset('storage/'.$item['product']->primary_image) }}" alt="{{ $item['product']->name }}">
                                        @endif
                                        <div>
                                            <div class="fw-semibold">{{ $item['product']->name }}</div>
                                            <small class="text-muted">{{ $item['product']->type === 'combo' ? 'Combo' : 'Sua le' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-semibold">{{ number_format($item['unit_price']) }}d</td>
                                <td>
                                    <form method="POST" action="{{ route('cart.update', $item['product']->id) }}" class="qty-form">
                                        @csrf
                                        @method('PATCH')
                                        <input class="form-control form-control-sm" min="0" max="{{ $item['product']->stock }}" type="number" name="quantity" value="{{ $item['quantity'] }}">
                                        <button class="btn btn-sm btn-outline-primary">Lưu</button>
                                    </form>
                                </td>
                                <td class="fw-bold text-primary">{{ number_format($item['line_total']) }}d</td>
                                <td>
                                    <form method="POST" action="{{ route('cart.destroy', $item['product']->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <aside class="shop-card summary-card">
                <h2 class="h5 mb-3">Tổng đơn hàng</h2>
                <div class="summary-line"><span>Tạm tính</span><strong>{{ number_format($subtotal) }}d</strong></div>
                <div class="summary-line"><span>Phí ship</span><span>0d</span></div>
                <hr>
                <div class="summary-total"><span>Tổng</span><span>{{ number_format($subtotal) }}d</span></div>
                @auth
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 mt-3">Tiến hành thanh toán</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary w-100 mt-3">Đăng nhập để thanh toán</a>
                @endauth
            </aside>
        </div>
    @endif
@endsection
