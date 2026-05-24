@extends('admin.layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Quản lý thanh toán VNPAY</h3>
    </div>

    <form class="card card-body mb-3" method="GET" action="{{ route('admin.payments.index') }}">
        <div class="row g-2">
            <div class="col-md-3">
                <select class="form-control" name="status">
                    <option value="">Tất cả trạng thái</option>
                    <option value="initiated" @selected(request('status') === 'initiated')>initiated</option>
                    <option value="success" @selected(request('status') === 'success')>success</option>
                    <option value="failed" @selected(request('status') === 'failed')>failed</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary w-100">Lọc</button>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Mã đơn hàng</th>
                        <th>Mã giao dịch</th>
                        <th>Mã phản hồi</th>
                        <th>Trạng thái</th>
                        <th>Thời gian</th>
                        <th>Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>#{{ $transaction->id }}</td>
                            <td>
                                @if($transaction->order)
                                    <a href="{{ route('admin.orders.show', $transaction->order) }}">{{ $transaction->order->order_code }}</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $transaction->txn_ref }}</td>
                            <td>{{ $transaction->response_code }}</td>
                            <td>{{ $transaction->status }}</td>
                            <td>{{ $transaction->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($transaction->message, 80) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Không có giao dịch.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $transactions->links() }}
    </div>
@endsection
