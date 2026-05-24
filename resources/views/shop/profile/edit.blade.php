@extends('layouts.shop')

@section('title', 'Thông tin tài khoản - SellMilk')

@section('content')
    <h1 class="h4 mb-3">Quản lý tài khoản</h1>

    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="shop-card p-3">
                <h2 class="h5 mb-3">Thông tin cá nhân</h2>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Họ và tên</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <button class="btn btn-primary">Cập nhật thông tin</button>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="shop-card p-3">
                <h2 class="h5 mb-3">Đổi mật khẩu</h2>
                <form method="POST" action="{{ route('profile.password.update') }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu hiện tại</label>
                        <input type="password" class="form-control" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu mới</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Xác nhận mật khẩu mới</label>
                        <input type="password" class="form-control" name="password_confirmation" required>
                    </div>
                    <button class="btn btn-outline-primary">Đổi mật khẩu</button>
                </form>
            </div>
        </div>
    </div>
@endsection
