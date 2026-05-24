@extends('layouts.app')

@section('content')
<section class="auth-screen">
    <div class="container">
        <div class="auth-shell">
            <aside class="auth-panel-brand">
                <div>
                    <h2 class="auth-brand-title">SellMilk</h2>
                    <p class="auth-brand-subtitle">
                        Đăng nhập để theo dõi đơn hàng, thanh toán nhanh và nhận tư vấn sữa theo độ tuổi.
                    </p>
                </div>

                <ul class="auth-benefits">
                    <li><i class="bi bi-check2-circle"></i> Quản lý giỏ hàng và lịch sử đặt hàng theo tài khoản.</li>
                    <li><i class="bi bi-check2-circle"></i> Nhận gợi ý combo tiết kiệm cho mẹ và bé.</li>
                    <li><i class="bi bi-check2-circle"></i> Chat AI và kết nối tư vấn viên khi cần hỗ trợ.</li>
                </ul>
            </aside>

            <div class="auth-form-panel">
                <div class="auth-form-head">
                    <h1>Đăng nhập</h1>
                    <p>Chào mừng bạn quay lại với hệ thống SellMilk.</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="auth-form">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                               name="password" required autocomplete="current-password">
                        @error('password')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                        </div>

                        @if (Route::has('password.request'))
                            <a class="auth-sub-link" href="{{ route('password.request') }}">Quên mật khẩu?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary auth-btn w-100">Đăng nhập</button>
                </form>

                <div class="mt-3 text-center">
                    <span class="text-muted">Chưa có tài khoản?</span>
                    <a class="auth-sub-link" href="{{ route('register') }}">Đăng ký ngay</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection