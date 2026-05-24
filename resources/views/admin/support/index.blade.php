@extends('admin.layouts.admin')

@section('content')
    <h3 class="mb-3">Chat tư vấn trực tiếp</h3>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Khách hàng</th>
                    <th>Admin xử lý</th>
                    <th>Trang thái</th>
                    <th>Số tin nhắn</th>
                    <th>Cập nhật</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($conversations as $conversation)
                    <tr>
                        <td>#{{ $conversation->id }}</td>
                        <td>{{ $conversation->customer?->name }}<br><small>{{ $conversation->customer?->email }}</small></td>
                        <td>{{ $conversation->admin?->name ?? 'Chua gan' }}</td>
                        <td><span class="badge {{ $conversation->status === 'open' ? 'bg-success' : 'bg-secondary' }}">{{ $conversation->status }}</span></td>
                        <td>{{ $conversation->messages_count }}</td>
                        <td>{{ optional($conversation->last_message_at)->format('d/m/Y H:i') }}</td>
                        <td><a href="{{ route('admin.support.show', $conversation) }}" class="btn btn-sm btn-primary">Mở chat</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Chưa có cuộc trò chuyện nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $conversations->links() }}
@endsection
