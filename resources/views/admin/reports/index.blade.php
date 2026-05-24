@extends('admin.layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Báo cáo thống kê</h3>
    </div>

    <form class="card card-body mb-3" method="GET" action="{{ route('admin.reports.index') }}">
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label">Từ ngày</label>
                <input type="date" class="form-control" name="date_from" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Đến ngày</label>
                <input type="date" class="form-control" name="date_to" value="{{ $dateTo }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-outline-primary w-100">Xem báo cáo</button>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card card-body">
                <div class="text-muted">Tổng doanh thu</div>
                <h4 class="mb-0">{{ number_format($totalRevenue) }} d</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-body">
                <div class="text-muted">Tổng đơn đã thanh toán</div>
                <h4 class="mb-0">{{ number_format($totalOrders) }}</h4>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><strong>Sản phẩm bán chạy</strong></div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th class="text-end">Số lượng bán</th>
                        <th class="text-end">Doanh thu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topProducts as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td class="text-end">{{ number_format($item->sold_qty) }}</td>
                            <td class="text-end">{{ number_format($item->sold_amount) }} d</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">Không có dữ liệu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><strong>Doanh thu theo ngày</strong></div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Ngày</th>
                        <th class="text-end">Doanh thu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($revenueByDay as $day)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($day->order_date)->format('d/m/Y') }}</td>
                            <td class="text-end">{{ number_format($day->revenue) }} d</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="text-center text-muted">Không có dữ liệu theo ngày.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
