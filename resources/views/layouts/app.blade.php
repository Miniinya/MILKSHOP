<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SellMilk') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        :root {
            --auth-text: #183147;
            --auth-muted: #6f8091;
            --auth-primary: #0f5b97;
            --auth-primary-dark: #0a4776;
            --auth-accent: #ff8a3d;
            --auth-surface: #ffffff;
            --auth-border: #d3e6f4;
            --auth-shadow: 0 16px 40px rgba(24, 84, 126, 0.14);
        }
        body {
            font-family: 'Manrope', sans-serif;
            color: var(--auth-text);
            background:
                radial-gradient(circle at 92% 4%, rgba(18, 103, 163, 0.12), transparent 26%),
                radial-gradient(circle at 10% 0%, rgba(255, 138, 61, 0.11), transparent 24%),
                #edf8ff;
        }
        .site-topbar {
            background: linear-gradient(90deg, #0c4a7b, #0f5b97);
            color: #fff;
        }
        .shop-shell-head {
            max-width: 100%;
            margin: 0;
            padding: 14px 24px 0;
        }
        .shop-announcement {
            color: #173a5b;
            padding: 2px 4px 0;
            font-size: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .shop-header {
            margin-top: 12px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border: 1px solid #d8e9f6;
            border-radius: 16px;
            box-shadow: var(--auth-shadow);
            padding: 14px;
            display: grid;
            grid-template-columns: 230px 1fr auto;
            gap: 12px;
            align-items: center;
        }
        .shop-logo {
            font-family: 'Sora', sans-serif;
            font-size: 35px;
            color: var(--auth-primary);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .shop-logo i {
            color: var(--auth-accent);
            font-size: 38px;
        }
        .shop-search {
            position: relative;
        }
        .shop-search input {
            width: 100%;
            border-radius: 999px;
            border: 1px solid #d6e6f2;
            background: #f7fbff;
            padding: 13px 48px 13px 16px;
            font-size: 16px;
            outline: none;
            transition: border-color .2s ease;
        }
        .shop-search input:focus {
            border-color: #9ac6e7;
        }
        .shop-search button {
            position: absolute;
            right: 6px;
            top: 6px;
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 999px;
            background: #eaf4fc;
            color: #0f5b97;
            font-size: 20px;
        }
        .shop-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 8px;
        }
        .action-link {
            text-decoration: none;
            color: #0a4776;
            border: 1px solid #c9deee;
            background: #f4faff;
            border-radius: 999px;
            padding: 8px 12px;
            font-weight: 700;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .action-link:hover {
            color: var(--auth-primary);
            border-color: #b8d8ef;
        }
        .action-link strong {
            color: var(--auth-primary-dark);
        }
        .shop-nav-strip {
            margin-top: 12px;
            background: linear-gradient(90deg, #ffe2be, #ffefdd);
            border: 1px solid #ffd8b0;
            border-radius: 16px;
            padding: 8px 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }
        .nav-pill {
            text-decoration: none;
            color: #7b4b10;
            background: rgba(255,255,255,0.6);
            border: 1px solid #ffd2a3;
            border-radius: 999px;
            padding: 8px 12px;
            font-weight: 700;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .nav-pill.active {
            background: #fff;
            color: #a24f03;
        }
        .auth-main-wrap {
            min-height: calc(100vh - 170px);
        }
        .auth-screen {
            min-height: calc(100vh - 170px);
            display: flex;
            align-items: center;
            padding: 28px 0;
        }
        .auth-shell {
            border-radius: 24px;
            border: 1px solid var(--auth-border);
            overflow: hidden;
            box-shadow: var(--auth-shadow);
            background: var(--auth-surface);
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            max-width: 1060px;
            margin: 0 auto;
        }
        .auth-panel-brand {
            padding: 34px;
            color: #fff;
            background:
                radial-gradient(circle at 90% 0%, rgba(255, 255, 255, 0.24), transparent 35%),
                linear-gradient(155deg, #0f5b97 0%, #0a4776 57%, #09385f 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 24px;
        }
        .auth-brand-title {
            font-family: 'Sora', sans-serif;
            font-size: 38px;
            margin: 0 0 8px;
        }
        .auth-brand-subtitle {
            margin: 0;
            font-size: 16px;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.92);
        }
        .auth-benefits {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .auth-benefits li {
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 10px 12px;
            font-size: 14px;
        }
        .auth-form-panel {
            padding: 32px;
        }
        .auth-form-head h1 {
            font-family: 'Sora', sans-serif;
            font-size: 30px;
            margin-bottom: 4px;
            color: #133659;
        }
        .auth-form-head p {
            margin: 0;
            color: var(--auth-muted);
        }
        .auth-form {
            margin-top: 22px;
        }
        .auth-form .form-label {
            font-weight: 700;
            color: #1f3f5f;
            margin-bottom: 6px;
        }
        .auth-form .form-control {
            border-radius: 12px;
            border-color: #c7deef;
            padding: 12px 13px;
            background: #f8fcff;
        }
        .auth-form .form-control:focus {
            border-color: #8fc1e5;
            box-shadow: 0 0 0 0.18rem rgba(15, 91, 151, 0.15);
            background: #fff;
        }
        .auth-btn {
            border-radius: 12px;
            padding: 11px 16px;
            font-weight: 800;
            border: 0;
            background: linear-gradient(90deg, #0f5b97, #0d4f84);
        }
        .auth-btn:hover {
            background: linear-gradient(90deg, #0e558f, #0a4776);
        }
        .auth-sub-link {
            color: #1d5f95;
            font-weight: 700;
            text-decoration: none;
        }
        .auth-sub-link:hover {
            color: #0f4a7a;
            text-decoration: underline;
        }
        .auth-footer {
            background: transparent;
        }
        .auth-footer-inner {
            max-width: 100%;
            margin: 0;
            border: 1px solid #d8e9f6;
            background: rgba(255, 255, 255, 0.76);
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
        }
        .auth-footer small {
            color: #4f647a;
        }
        @media (max-width: 992px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }
            .auth-panel-brand {
                padding: 24px;
            }
            .auth-form-panel {
                padding: 24px;
            }
            .shop-header {
                grid-template-columns: 1fr;
            }
            .shop-actions {
                justify-content: flex-start;
            }
        }
        @media (max-width: 576px) {
            .shop-shell-head {
                padding: 10px 10px 0;
            }
            .shop-announcement {
                font-size: 12px;
                padding: 8px 10px;
            }
            .shop-logo {
                font-size: 24px;
            }
            .shop-logo i {
                font-size: 30px;
            }
            .action-link {
                font-size: 13px;
                padding: 7px 10px;
            }
            .nav-pill {
                font-size: 13px;
            }
            .auth-screen {
                padding: 14px 0;
            }
            .auth-panel-brand {
                padding: 20px;
            }
            .auth-form-panel {
                padding: 20px;
            }
            .auth-form-head h1 {
                font-size: 24px;
            }
        }
    </style>
    @stack('styles')
</head>
@php
    $isAuthPage = request()->routeIs('login') || request()->routeIs('register') || request()->routeIs('password.*');
@endphp
<body class="d-flex flex-column min-vh-100">
    <div class="site-topbar py-2">
        <div class="container d-flex flex-column flex-sm-row justify-content-between gap-1">
            <small><i class="bi bi-shield-check"></i> Chính hãng 100% - Giao nhanh toàn quốc</small>
            <small><i class="bi bi-telephone-forward"></i> Hotline: 1800 6608</small>
        </div>
    </div>
    <div id="app">
        <div class="shop-shell-head">
            <div class="shop-announcement">
                <span> SellMilk - Sữa sạch, combo tiết kiệm, tư vấn tận tâm</span>
                <span><i class="bi bi-arrow-repeat"></i> Đổi trả trong 7 ngày</span>
            </div>

            <header class="shop-header">
                <a class="shop-logo" href="{{ route('shop.index') }}">
                    SellMilk
                </a>

                <form class="shop-search" method="GET" action="{{ route('shop.index') }}">
                    <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm sữa, combo, dinh dưỡng...">
                    <button type="submit" aria-label="Tìm kiếm"><i class="bi bi-search"></i></button>
                </form>

                <nav class="shop-actions">
                    @auth
                        <a class="action-link" href="{{ route('orders.index') }}"><i class="bi bi-receipt"></i> Đơn hàng</a>
                        <a class="action-link" href="{{ route('roadmaps.index') }}"><i class="bi bi-diagram-3"></i> Lộ trình</a>
                        <a class="action-link" href="{{ route('support.index') }}"><i class="bi bi-headset"></i> Tư vấn</a>
                        <a class="action-link" href="{{ route('cart.index') }}"><i class="bi bi-cart3"></i> Giỏ hàng <strong>({{ $cartItemCount ?? 0 }})</strong></a>
                        <a class="action-link" href="{{ route('profile.edit') }}"><i class="bi bi-person-vcard"></i> Tài khoản</a>
                        @if(auth()->user()->role === 'admin')
                            <a class="action-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Admin</a>
                        @endif
                        <a class="action-link" href="{{ route('logout') }}"
                           onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                           <i class="bi bi-box-arrow-right"></i> Đăng xuất
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    @else
                        <a class="action-link" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Đăng nhập</a>
                        <a class="action-link" href="{{ route('register') }}"><i class="bi bi-person-plus"></i> Đăng ký</a>
                        <a class="action-link" href="{{ route('roadmaps.index') }}"><i class="bi bi-diagram-3"></i> Lộ trình</a>
                        <a class="action-link" href="{{ route('shop.index') }}"><i class="bi bi-grid"></i> Xem sản phẩm</a>
                    @endauth
                </nav>
            </header>

            <div class="shop-nav-strip">
                <a class="nav-pill {{ request('type') ? '' : 'active' }}" href="{{ route('shop.index') }}"><i class="bi bi-grid"></i> Tất cả</a>
                <a class="nav-pill {{ request('type') === 'single' ? 'active' : '' }}" href="{{ route('shop.index', ['type' => 'single']) }}"><i class="bi bi-droplet-half"></i> Sữa lẻ</a>
                <a class="nav-pill {{ request('type') === 'combo' ? 'active' : '' }}" href="{{ route('shop.index', ['type' => 'combo']) }}"><i class="bi bi-box2-heart"></i> Combo tiết kiệm</a>
                <a class="nav-pill {{ request()->routeIs('roadmaps.*') ? 'active' : '' }}" href="{{ route('roadmaps.index') }}"><i class="bi bi-signpost-split"></i> Lộ trình dinh dưỡng</a>
                <span class="nav-pill"><i class="bi bi-truck"></i> Giao nhanh toàn quốc</span>
                <span class="nav-pill"><i class="bi bi-award"></i> Tích điểm thành viên</span>
            </div>
        </div>

        <main class="flex-grow-1 {{ $isAuthPage ? 'py-0 auth-main-wrap' : 'py-4' }}">
            @yield('content')
        </main>
    </div>

    <footer class="auth-footer py-3 mt-auto">
        <div class="auth-footer-inner">
            <small class="text-muted">SellMilk © {{ now()->year }}</small>
            <small class="text-muted">Sữa sạch - Combo tiết kiệm - Tư vấn tận tâm</small>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>