@extends('admin.layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Danh sách sản phẩm</h3>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Thêm mới</a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="text" name="keyword" class="form-control" placeholder="Tim theo ten..." value="{{ request('keyword') }}">
        </div>
        <div class="col-md-2">
            <input type="number" name="min_price" class="form-control" placeholder="Gia tu" value="{{ request('min_price') }}">
        </div>
        <div class="col-md-2">
            <input type="number" name="max_price" class="form-control" placeholder="Gia den" value="{{ request('max_price') }}">
        </div>
        <div class="col-md-2">
            <select name="type" class="form-control">
                <option value="">Loại</option>
                <option value="single" @selected(request('type') === 'single')>Sữa lẻ</option>
                <option value="combo" @selected(request('type') === 'combo')>Combo</option>
            </select>
        </div>
        <div class="col-md-1">
            <select name="is_active" class="form-control">
                <option value="">Trạng thái</option>
                <option value="1" @selected(request('is_active') === '1')>Đang bán</option>
                <option value="0" @selected(request('is_active') === '0')>Tạm ẩn</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Lọc</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th>Tên</th>
                    <th>Loại</th>
                    <th>Giá</th>
                    <th>Tồn kho</th>
                    <th>Hiển thị</th>
                    <th width="150">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            @if($product->primary_image)
                                <img src="{{ asset('storage/'.$product->primary_image) }}" width="60" class="img-thumbnail">
                            @else
                                <small class="text-muted">Không ảnh</small>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $product->name }}</div>
                            <small class="text-muted">{{ $product->sku }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $product->type === 'combo' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $product->type }}
                            </span>
                        </td>
                        <td>
                            @if($product->sale_price)
                                <div><del>{{ number_format($product->price) }} d</del></div>
                                <div class="text-success fw-bold">{{ number_format($product->sale_price) }} d</div>
                            @else
                                <div class="text-success fw-bold">{{ number_format($product->price) }} d</div>
                            @endif
                        </td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'bg-primary' : 'bg-danger' }}">
                                {{ $product->is_active ? 'Đang bán' : 'Tạm ẩn' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Xoa san pham nay?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Chưa có sản phẩm nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $products->withQueryString()->links() }}
@endsection
