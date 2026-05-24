@extends('admin.layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Hội thoại #{{ $conversation->id }}</h3>
        <a href="{{ route('admin.support.index') }}" class="btn btn-secondary btn-sm">Quay lại</a>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <span>Khách: {{ $conversation->customer?->name }} ({{ $conversation->customer?->email }})</span>
            <span>Trạng thái: {{ $conversation->status }}</span>
        </div>
        <div class="card-body">
            <div id="adminSupportMessages" class="border rounded p-3 mb-3" style="height:380px;overflow:auto;background:#f8f9fa;">
                @foreach($conversation->messages as $message)
                    <div class="mb-2 d-flex {{ $message->sender_id === auth()->id() ? 'justify-content-end' : 'justify-content-start' }}">
                        <div class="p-2 rounded {{ $message->sender_id === auth()->id() ? 'bg-primary text-white' : 'bg-white border' }}" style="max-width: 75%;">
                            <div>{{ $message->message }}</div>
                            <small class="{{ $message->sender_id === auth()->id() ? 'text-white-50' : 'text-muted' }}">
                                {{ $message->sender?->name }} - {{ $message->created_at->format('H:i d/m') }}
                            </small>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($conversation->status === 'open')
                <form action="{{ route('admin.support.send', $conversation) }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <input type="text" class="form-control" name="message" placeholder="Nhap phan hoi..." required>
                        <button class="btn btn-primary">Gửi</button>
                    </div>
                </form>
                <form action="{{ route('admin.support.close', $conversation) }}" method="POST" class="mt-2">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-outline-danger btn-sm">Đóng hội thoại</button>
                </form>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const container = document.getElementById('adminSupportMessages');
            const currentUserId = {{ (int) auth()->id() }};

            function renderMessage(message) {
                const isMine = message.sender_id === currentUserId;
                return `
                    <div class="mb-2 d-flex ${isMine ? 'justify-content-end' : 'justify-content-start'}">
                        <div class="p-2 rounded ${isMine ? 'bg-primary text-white' : 'bg-white border'}" style="max-width: 75%;">
                            <div>${message.message}</div>
                            <small class="${isMine ? 'text-white-50' : 'text-muted'}">
                                ${message.sender} - ${message.created_at}
                            </small>
                        </div>
                    </div>
                `;
            }

            async function refreshMessages() {
                try {
                    const response = await fetch('{{ route('admin.support.messages', $conversation) }}');
                    const data = await response.json();
                    container.innerHTML = data.messages.map(renderMessage).join('');
                    container.scrollTop = container.scrollHeight;
                } catch (error) {
                    // no-op
                }
            }

            setInterval(refreshMessages, 5000);
        })();
    </script>
@endpush
