@extends('layouts.shop')

@section('title', 'Chat tu van truc tiep - SellMilk')

@push('styles')
    <style>
        .support-head {
            margin-bottom: 10px;
        }
        .support-box {
            padding: 14px;
        }
        .support-messages {
            border: 1px solid #dce8f3;
            border-radius: 14px;
            background: #f8fcff;
            height: 420px;
            overflow: auto;
            padding: 12px;
        }
        .chat-bubble {
            max-width: 76%;
            border-radius: 12px;
            padding: 8px 10px;
            margin-bottom: 8px;
        }
        .chat-bubble.mine {
            background: #0f5b97;
            color: #fff;
        }
        .chat-bubble.their {
            background: #fff;
            border: 1px solid #d4e4f1;
            color: #2a4056;
        }
        .chat-meta {
            font-size: 12px;
            opacity: .78;
        }
    </style>
@endpush

@section('content')
    <div class="support-head">
        <h1 class="h4 mb-1">Chat tư vấn trực tiếp</h1>
        <p class="text-muted mb-0">Hội thoại #{{ $conversation->id }} - Trạng thái: {{ $conversation->status }}</p>
    </div>

    <div class="shop-card support-box">
        <div id="supportMessages" class="support-messages mb-3">
            @foreach($conversation->messages as $message)
                <div class="d-flex {{ $message->sender_id === auth()->id() ? 'justify-content-end' : 'justify-content-start' }}">
                    <div class="chat-bubble {{ $message->sender_id === auth()->id() ? 'mine' : 'their' }}">
                        <div>{{ $message->message }}</div>
                        <div class="chat-meta mt-1">{{ $message->sender?->name }} - {{ $message->created_at->format('H:i d/m') }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <form action="{{ route('support.store') }}" method="POST">
            @csrf
            <div class="input-group">
                <input type="text" class="form-control" name="message" placeholder="Nhap noi dung..." required>
                <button class="btn btn-primary">Gửi</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const container = document.getElementById('supportMessages');
            const currentUserId = {{ (int) auth()->id() }};

            function renderMessage(message) {
                const isMine = message.sender_id === currentUserId;
                return `
                    <div class="d-flex ${isMine ? 'justify-content-end' : 'justify-content-start'}">
                        <div class="chat-bubble ${isMine ? 'mine' : 'their'}">
                            <div>${message.message}</div>
                            <div class="chat-meta mt-1">${message.sender} - ${message.created_at}</div>
                        </div>
                    </div>
                `;
            }

            async function refreshMessages() {
                try {
                    const response = await fetch('{{ route('support.messages') }}');
                    const data = await response.json();
                    container.innerHTML = data.messages.map(renderMessage).join('');
                    container.scrollTop = container.scrollHeight;
                } catch (error) {
                    // ignore
                }
            }

            setInterval(refreshMessages, 6000);
        })();
    </script>
@endpush
