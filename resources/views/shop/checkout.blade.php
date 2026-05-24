@extends('layouts.shop')

@section('title', 'Thanh toan - SellMilk')

@push('styles')
    <style>
        .checkout-layout {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 14px;
        }
        .checkout-card {
            padding: 16px;
        }
        .checkout-card label {
            font-weight: 700;
            font-size: 14px;
            color: #38526b;
        }
        .checkout-card .form-control {
            border-radius: 11px;
            border-color: #cfe0ee;
            background: #f9fcff;
        }
        .pay-box {
            border: 1px solid #d6e5f2;
            border-radius: 12px;
            padding: 10px;
            background: #f8fcff;
        }
        .point-box {
            border: 1px dashed #bcd7ea;
            border-radius: 12px;
            padding: 12px;
            background: #f7fbff;
        }
        .point-note {
            font-size: 12px;
            color: #5d7590;
        }
        .order-mini-list {
            max-height: 320px;
            overflow: auto;
            padding-right: 2px;
        }
        .order-mini-item {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            border-bottom: 1px dashed #dceaf5;
            padding: 8px 0;
            color: #4d657e;
        }
        .order-mini-item:last-child {
            border-bottom: 0;
        }
        @media (max-width: 980px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <h1 class="h4 mb-3">Thông tin giao hàng và thanh toán</h1>

    <div class="checkout-layout">
        <div class="shop-card checkout-card">
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Họ và tên người nhận</label>
                        <input type="text" class="form-control" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" class="form-control" name="customer_phone" value="{{ old('customer_phone') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="customer_email" value="{{ old('customer_email', auth()->user()->email) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Địa chỉ nhận hàng</label>
                        <input type="text" class="form-control" name="customer_address" value="{{ old('customer_address') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Ghi chú</label>
                        <textarea class="form-control" rows="3" name="note">{{ old('note') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Sử dụng điểm tích lũy</label>
                        <div class="point-box">
                            <div class="mb-2">
                                Bạn đang có <strong>{{ number_format($availablePoints) }} điểm</strong>
                                (1 điểm = {{ number_format($pointValueVnd) }}d).
                            </div>
                            <div class="mb-2 point-note">
                                Tối đa dùng {{ $maxRedeemPercent }}% tổng giá trị đơn hàng.
                            </div>
                            <input type="number"
                                   class="form-control"
                                   id="pointsToUse"
                                   name="points_to_use"
                                   min="0"
                                   max="{{ $availablePoints }}"
                                   value="{{ old('points_to_use', $pointsToUse) }}">
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Phương thức thanh toán</label>
                        <div class="pay-box">
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="payment_method" id="payCod" value="cod" @checked(old('payment_method', 'cod') === 'cod')>
                                <label class="form-check-label" for="payCod">COD - Thanh toán khi nhận hàng</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="payVnpay" value="vnpay" @checked(old('payment_method') === 'vnpay')>
                                <label class="form-check-label" for="payVnpay">VNPAY - Thanh toán online</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 d-flex gap-2 flex-wrap">
                        <button class="btn btn-primary px-4">Đặt hàng</button>
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">Quay lại giỏ hàng</a>
                    </div>
                </div>
            </form>
        </div>

        <aside class="shop-card checkout-card">
            <h2 class="h5 mb-3">Đơn hàng của bạn</h2>
            <div class="order-mini-list">
                @foreach($cartItems as $item)
                    <div class="order-mini-item">
                        <div>
                            <div class="fw-semibold">{{ $item['product']->name }}</div>
                            <small>x{{ $item['quantity'] }}</small>
                        </div>
                        <strong>{{ number_format($item['line_total']) }}d</strong>
                    </div>
                @endforeach
            </div>

            <hr>
            <div class="d-flex justify-content-between mb-2">
                <span>Tạm tính</span>
                <strong id="sumSubtotal" data-subtotal="{{ $subtotal }}">{{ number_format($subtotal) }}d</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Điểm đã dùng</span>
                <strong id="sumPointsUsed">{{ number_format($pointsToUse) }} điểm</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Giảm từ điểm</span>
                <strong id="sumPointsDiscount">-{{ number_format($pointsDiscount) }}d</strong>
            </div>
            <div class="d-flex justify-content-between mb-2"><span>Phí ship</span><span>{{ number_format($shippingFee) }}d</span></div>
            <div class="d-flex justify-content-between mb-2 point-note">
                <span>Điểm dự kiến nhận sau đơn hàng này</span>
                <strong id="sumEarnedPoints">+{{ number_format($estimatedEarnPoints) }} điểm</strong>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <span class="h6 mb-0">Tổng cộng</span>
                <span class="h5 text-primary mb-0" id="sumTotal">{{ number_format($total) }}d</span>
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const pointsInput = document.getElementById('pointsToUse');
            const subtotalEl = document.getElementById('sumSubtotal');
            const pointsUsedEl = document.getElementById('sumPointsUsed');
            const pointsDiscountEl = document.getElementById('sumPointsDiscount');
            const totalEl = document.getElementById('sumTotal');
            const earnedPointsEl = document.getElementById('sumEarnedPoints');

            if (!pointsInput || !subtotalEl || !pointsUsedEl || !pointsDiscountEl || !totalEl || !earnedPointsEl) {
                return;
            }

            const subtotal = Number(subtotalEl.dataset.subtotal || 0);
            const shippingFee = {{ (int) $shippingFee }};
            const availablePoints = {{ (int) $availablePoints }};
            const pointValue = {{ (int) $pointValueVnd }};
            const maxRedeemPercent = {{ (int) $maxRedeemPercent }};
            const earnPerVnd = {{ \App\Services\LoyaltyPointService::EARN_PER_VND }};

            function formatVnd(value) {
                return Number(value).toLocaleString('vi-VN') + 'd';
            }

            function formatPoints(value) {
                return Number(value).toLocaleString('vi-VN') + ' diem';
            }

            function recalculate() {
                const requested = Math.max(0, Math.floor(Number(pointsInput.value || 0)));
                const maxBySubtotal = Math.floor((subtotal * maxRedeemPercent / 100) / pointValue);
                const pointsUsed = Math.min(requested, availablePoints, maxBySubtotal);
                const pointsDiscount = pointsUsed * pointValue;
                const total = Math.max(0, subtotal + shippingFee - pointsDiscount);
                const earned = Math.floor(total / earnPerVnd);

                pointsInput.value = pointsUsed;
                pointsUsedEl.textContent = formatPoints(pointsUsed);
                pointsDiscountEl.textContent = '-' + formatVnd(pointsDiscount);
                totalEl.textContent = formatVnd(total);
                earnedPointsEl.textContent = '+' + formatPoints(earned);
            }

            pointsInput.addEventListener('input', recalculate);
            recalculate();
        })();
    </script>
@endpush
