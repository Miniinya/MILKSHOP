<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SellMilk - Milk & Combo')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --shop-bg: #f4fbff;
            --shop-bg-soft: #e7f4ff;
            --shop-surface: #ffffff;
            --shop-text: #183147;
            --shop-muted: #6c7f93;
            --shop-primary: #0f5b97;
            --shop-primary-dark: #0a4776;
            --shop-accent: #ff8a3d;
            --shop-accent-soft: #fff1e7;
            --shop-border: #d6e6f2;
            --shop-shadow: 0 14px 40px rgba(28, 90, 137, 0.12);
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Manrope', sans-serif;
            color: var(--shop-text);
            background:
                radial-gradient(circle at 92% 4%, rgba(18, 103, 163, 0.12), transparent 26%),
                radial-gradient(circle at 10% 0%, rgba(255, 138, 61, 0.11), transparent 24%),
                #edf8ff;
            min-height: 100vh;
        }
        .site-topbar {
            background: linear-gradient(90deg, #0c4a7b, #0f5b97);
            color: #fff;
        }
        .shop-shell {
            max-width: 100%;
            margin: 0;
            padding: 14px 24px 18px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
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
            border: 1px solid #d8e9f6;
            backdrop-filter: blur(12px);
            border-radius: 16px;
            padding: 14px;
            box-shadow: var(--shop-shadow);
            display: grid;
            grid-template-columns: 230px 1fr auto;
            gap: 12px;
            align-items: center;
        }
        .shop-logo {
            text-decoration: none;
            color: var(--shop-primary);
            font-family: 'Sora', sans-serif;
            font-size: 35px;
            letter-spacing: .2px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .shop-logo i {
            color: var(--shop-accent);
            font-size: 38px;
        }
        .shop-search {
            position: relative;
        }
        .shop-search input {
            width: 100%;
            border-radius: 999px;
            border: 1px solid var(--shop-border);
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
            color: var(--shop-primary);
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
        .action-link strong {
            color: var(--shop-primary-dark);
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
            font-size: 14px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .nav-pill.active {
            background: #fff;
            color: #a24f03;
        }
        .shop-content {
            margin: 14px auto 0;
            width: 100%;
            max-width: 1280px;
            flex: 1;
            animation: pageIn .35s ease;
        }
        @keyframes pageIn {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .shop-card {
            background: var(--shop-surface);
            border-radius: 18px;
            border: 1px solid var(--shop-border);
            box-shadow: var(--shop-shadow);
        }
        .shop-footer {
            margin-top: 18px;
            width: 100%;
            background: rgba(255, 255, 255, 0.76);
            border: 1px solid #d8e9f6;
            border-radius: 12px;
            padding: 14px 16px;
            color: #4f6479;
            font-size: 14px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
        }
        .chatbot-box {
            position: fixed;
            right: 20px;
            bottom: 26px;
            z-index: 1050;
            width: 368px;
            max-width: calc(100vw - 24px);
            opacity: 0;
            pointer-events: none;
            transform: translateY(14px) scale(0.98);
            transition: opacity .2s ease, transform .2s ease;
        }
        .chatbot-box.is-open {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0) scale(1);
        }
        .chatbot-panel {
            background: #fff;
            border: 1px solid #cde2f2;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 24px 44px rgba(17, 70, 107, 0.24);
        }
        .chatbot-header {
            padding: 11px 12px;
            color: #fff;
            background: linear-gradient(145deg, #0f5b97, #0d4f84);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        .chatbot-title {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .chatbot-title i {
            color: #ffd49b;
            font-size: 16px;
        }
        .chatbot-subtitle {
            margin-top: 2px;
            font-size: 12px;
            color: rgba(255, 255, 255, .8);
        }
        .chatbot-close {
            width: 30px;
            height: 30px;
            border: 0;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            line-height: 1;
            transition: background .2s ease;
        }
        .chatbot-close:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        .chatbot-body {
            padding: 10px;
            background: #f8fcff;
        }
        .chat-quick {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 8px;
        }
        .chat-quick button {
            border: 1px solid #d2e7f5;
            border-radius: 999px;
            background: #fff;
            color: #1c557f;
            font-weight: 700;
            font-size: 12px;
            padding: 6px 10px;
            transition: all .15s ease;
        }
        .chat-quick button:hover {
            background: #ecf6ff;
            border-color: #bddcf1;
        }
        .chat-log {
            max-height: 300px;
            min-height: 208px;
            border: 1px solid #d7e8f4;
            border-radius: 12px;
            background:
                radial-gradient(circle at 96% 0%, rgba(20, 121, 181, 0.1), transparent 30%),
                #fff;
            padding: 10px;
            overflow: auto;
            margin-bottom: 8px;
        }
        .chat-row {
            display: flex;
            flex-direction: column;
            margin-bottom: 8px;
            max-width: 86%;
        }
        .chat-row.user {
            margin-left: auto;
            align-items: flex-end;
        }
        .chat-row.bot {
            margin-right: auto;
            align-items: flex-start;
        }
        .chat-bubble {
            border-radius: 14px;
            padding: 9px 11px;
            font-size: 13px;
            line-height: 1.5;
            box-shadow: 0 6px 12px rgba(17, 67, 104, 0.08);
            word-break: break-word;
            white-space: pre-line;
        }
        .chat-bubble.user {
            background: linear-gradient(145deg, #1d6aa8, #0f5b97);
            color: #fff;
            border-bottom-right-radius: 4px;
        }
        .chat-bubble.bot {
            background: #fff;
            color: #1d3650;
            border: 1px solid #deebf4;
            border-bottom-left-radius: 4px;
        }
        .chat-meta {
            font-size: 11px;
            color: #6e8196;
            margin-top: 3px;
            padding: 0 2px;
        }
        .chat-row.typing .chat-bubble.bot {
            display: inline-flex;
            gap: 4px;
            align-items: center;
            min-width: 56px;
            justify-content: center;
            padding: 10px 12px;
        }
        .typing-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #6993b8;
            animation: typingBounce 1s infinite ease-in-out;
        }
        .typing-dot:nth-child(2) {
            animation-delay: .15s;
        }
        .typing-dot:nth-child(3) {
            animation-delay: .3s;
        }
        @keyframes typingBounce {
            0%, 80%, 100% {
                transform: translateY(0);
                opacity: .7;
            }
            40% {
                transform: translateY(-4px);
                opacity: 1;
            }
        }
        .chat-input-wrap {
            display: grid;
            grid-template-columns: 1fr 46px;
            gap: 6px;
        }
        .chat-input-wrap input {
            border-radius: 10px;
            border: 1px solid #cadeee;
            background: #fff;
            padding: 10px 11px;
            font-size: 13px;
            outline: none;
        }
        .chat-input-wrap input:focus {
            border-color: #8fc1e5;
        }
        .chat-send {
            border: 0;
            border-radius: 10px;
            background: linear-gradient(145deg, #ff9e58, #ff8732);
            color: #fff;
            font-size: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .chatbot-toggle {
            position: fixed;
            right: 20px;
            bottom: 24px;
            z-index: 1049;
            border: 0;
            border-radius: 999px;
            box-shadow: 0 18px 34px rgba(18, 70, 111, 0.24);
            background: linear-gradient(145deg, #0f5b97, #0d4f84);
            color: #fff;
            padding: 11px 16px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: transform .18s ease, opacity .18s ease;
            animation: togglePulse 2.4s infinite;
        }
        .chatbot-toggle:hover {
            transform: translateY(-2px);
        }
        .chatbot-toggle.is-hidden {
            opacity: 0;
            pointer-events: none;
            transform: translateY(8px);
        }
        .chatbot-note {
            margin-top: 7px;
            color: #6e8195;
            font-size: 11px;
            text-align: center;
        }
        @keyframes togglePulse {
            0%, 100% {
                box-shadow: 0 18px 34px rgba(18, 70, 111, 0.24);
            }
            50% {
                box-shadow: 0 22px 42px rgba(18, 70, 111, 0.31);
            }
        }
        @media (max-width: 1024px) {
            .shop-header {
                grid-template-columns: 1fr;
            }
            .shop-actions {
                justify-content: flex-start;
            }
        }
        @media (max-width: 768px) {
            .shop-shell {
                padding: 10px 10px 14px;
            }
            .shop-announcement {
                font-size: 12px;
                border-radius: 14px;
                padding: 8px 10px;
            }
            .shop-logo {
                font-size: 28px;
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
            .chatbot-box {
                right: 10px;
                bottom: 14px;
                width: calc(100vw - 20px);
            }
            .chatbot-toggle {
                right: 10px;
                bottom: 14px;
                padding: 10px 14px;
            }
            .chat-log {
                max-height: 270px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="site-topbar py-2">
        <div class="container d-flex flex-column flex-sm-row justify-content-between gap-1">
            <small><i class="bi bi-shield-check"></i> Chính hãng 100% - Giao nhanh toàn quốc</small>
            <small><i class="bi bi-telephone-forward"></i> Hotline: 1800 6608</small>
        </div>
    </div>

    <div class="shop-shell">
        <div class="shop-announcement">
            <span></i> SellMilk - Sữa sạch, combo tiết kiệm, tư vấn tận tâm</span>
            <span><i class="bi bi-arrow-repeat"></i> Đổi trả trong 7 ngày</span>
        </div>

        <header class="shop-header">
            <a class="shop-logo" href="{{ route('shop.index') }}">
                <span>SellMilk</span>
            </a>

            <form class="shop-search" method="GET" action="{{ route('shop.index') }}">
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tim sua, combo, dinh duong...">
                <button type="submit" aria-label="Tim kiem"><i class="bi bi-search"></i></button>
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

        <main class="shop-content">
            @if(session('success'))
                <div class="alert alert-success shop-card mb-3">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger shop-card mb-3">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger shop-card mb-3">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="shop-footer">
            <div>SellMilk © {{ now()->year }} - Hệ thống bán sữa và combo dinh dưỡng.</div>
            <div>Email: support@sellmilk.local | Địa chỉ: 123 Nguyễn Văn A, Q1</div>
        </footer>
    </div>

    <button id="chatbotToggle" class="chatbot-toggle">
        <span>Tư vấn AI</span>
    </button>
    <div id="chatbotBox" class="chatbot-box">
        <div class="chatbot-panel">
            <div class="chatbot-header">
                <div>
                    <p class="chatbot-title"><i class="bi bi-robot"></i> Tư vấn AI</p>
                    <div class="chatbot-subtitle">Hỗ trợ giải đáp thắc mắc về sản phẩm</div>
                </div>
                <button type="button" class="chatbot-close" id="chatbotClose" aria-label="Dong chatbot">&times;</button>
            </div>
            <div class="chatbot-body">
                <div id="chatQuick" class="chat-quick">
                    <button type="button" data-prompt="Tu van sua cho be 1 tuoi">Bé 1 tuổi nên dùng sữa nào?</button>
                    <button type="button" data-prompt="Combo nao dang giam gia tot?">Combo nào đang giảm giá tốt?</button>
                    <button type="button" data-prompt="Sua nao tang de khang cho be?">Sữa nào tăng đề kháng cho bé?</button>
                </div>
                <div id="chatLog" class="chat-log"></div>
                <div class="chat-input-wrap">
                    <input type="text" id="chatMessage" placeholder="Nhap cau hoi cua ban...">
                    <button id="chatSend" class="chat-send" aria-label="Gui tin nhan">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
                <div class="chatbot-note">Cần người thực hiện hỗ trợ? Chọn mục "Tư vấn" trên thanh menu.</div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const toggle = document.getElementById('chatbotToggle');
            const box = document.getElementById('chatbotBox');
            const closeBtn = document.getElementById('chatbotClose');
            const sendBtn = document.getElementById('chatSend');
            const input = document.getElementById('chatMessage');
            const log = document.getElementById('chatLog');
            const quick = document.getElementById('chatQuick');
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
            let isSending = false;
            let typingRow = null;

            if (!toggle || !box || !closeBtn || !sendBtn || !input || !log || !quick) {
                return;
            }

            function getTimeLabel() {
                const now = new Date();
                return now.toLocaleTimeString('vi-VN', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                });
            }

            function appendMessage(role, content) {
                const row = document.createElement('div');
                row.className = 'chat-row ' + role;
                const bubble = document.createElement('div');
                bubble.className = 'chat-bubble ' + role;
                bubble.textContent = content;
                const meta = document.createElement('div');
                meta.className = 'chat-meta';
                meta.textContent = (role === 'user' ? 'Ban' : 'SellMilk AI') + ' | ' + getTimeLabel();
                row.appendChild(bubble);
                row.appendChild(meta);
                log.appendChild(row);
                log.scrollTop = log.scrollHeight;
            }

            function showTyping() {
                if (typingRow) {
                    return;
                }
                typingRow = document.createElement('div');
                typingRow.className = 'chat-row bot typing';
                const bubble = document.createElement('div');
                bubble.className = 'chat-bubble bot';
                bubble.innerHTML = '<span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span>';
                typingRow.appendChild(bubble);
                log.appendChild(typingRow);
                log.scrollTop = log.scrollHeight;
            }

            function hideTyping() {
                if (typingRow) {
                    typingRow.remove();
                    typingRow = null;
                }
            }

            async function sendMessage() {
                const message = input.value.trim();
                if (!message || isSending) {
                    return;
                }

                isSending = true;
                appendMessage('user', message);
                input.value = '';
                showTyping();

                try {
                    const response = await fetch('{{ route('chatbot.ask') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({ message })
                    });

                    const data = await response.json().catch(function () { return {}; });
                    hideTyping();
                    appendMessage('bot', data.reply ?? 'Xin loi, chatbot dang ban.');
                } catch (error) {
                    hideTyping();
                    appendMessage('bot', 'Khong ket noi duoc chatbot.');
                } finally {
                    isSending = false;
                    input.focus();
                }
            }

            toggle.addEventListener('click', () => {
                box.classList.add('is-open');
                toggle.classList.add('is-hidden');
                if (!log.dataset.welcomeShown) {
                    appendMessage('bot', 'Chào bạn, mình là trợ lý ảo. Mình có thể giúp bạn giải đáp thắc mắc về sữa, combo và cách dùng.');
                    appendMessage('bot', 'Bạn có thể bấm các gợi ý nhanh bên trên để hỏi nhanh hơn.');
                    log.dataset.welcomeShown = '1';
                }
                input.focus();
            });

            closeBtn.addEventListener('click', () => {
                box.classList.remove('is-open');
                toggle.classList.remove('is-hidden');
            });

            sendBtn.addEventListener('click', sendMessage);
            quick.addEventListener('click', function (event) {
                const button = event.target.closest('button[data-prompt]');
                if (!button) {
                    return;
                }
                input.value = button.dataset.prompt || '';
                sendMessage();
            });
            input.addEventListener('keypress', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    sendMessage();
                }
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    box.classList.remove('is-open');
                    toggle.classList.remove('is-hidden');
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
