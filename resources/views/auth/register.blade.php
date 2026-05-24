@extends('layouts.app')

@section('content')
<section class="auth-screen">
    <div class="container">
        <div class="auth-shell">
            <aside class="auth-panel-brand">
                <div>
                    <h2 class="auth-brand-title">Tạo tài khoản mới</h2>
                    <p class="auth-brand-subtitle">
                        Đăng ký ngay để mua sắm tiện lợi, tạo combo tiết kiệm và dễ dàng quản lý giao dịch.
                    </p>
                </div>

                <ul class="auth-benefits">
                    <li><i class="bi bi-check2-circle"></i> Đặt hàng nhanh hơn với thông tin đã lưu.</li>
                    <li><i class="bi bi-check2-circle"></i> Nhận ưu đãi thành viên và combo theo chủ đề.</li>
                    <li><i class="bi bi-check2-circle"></i> Lưu lịch sử chat tư vấn để theo dõi dài hạn.</li>
                </ul>
            </aside>

            <div class="auth-form-panel">
                <div class="auth-form-head">
                    <h1>Đăng ký</h1>
                    <p>Nhập thông tin cơ bản để kích hoạt tài khoản SellMilk.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="auth-form">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Họ và tên</label>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                               name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                        @error('name')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}" required autocomplete="email">
                        @error('email')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                               name="password" required autocomplete="new-password">
                        @error('password')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password-confirm" class="form-label">Xác nhận mật khẩu</label>
                        <input id="password-confirm" type="password" class="form-control"
                               name="password_confirmation" required autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-primary auth-btn w-100">Tạo tài khoản</button>
                </form>

                <div class="mt-3 text-center">
                    <span class="text-muted">Đã có tài khoản?</span>
                    <a class="auth-sub-link" href="{{ route('login') }}">Đăng nhập ngay</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection