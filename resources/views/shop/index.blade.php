@extends('layouts.shop')

@section('title', 'SellMilk - Cua hang dinh duong')

@push('styles')
    <style>
        .hero-board {
            border-radius: 20px;
            border: 1px solid #d3e7f4;
            background:
                radial-gradient(circle at 88% 0%, rgba(255, 138, 61, 0.16), transparent 24%),
                linear-gradient(130deg, #f8fdff 0%, #eef8ff 47%, #fff6ef 100%);
            padding: 20px;
            box-shadow: var(--shop-shadow);
            margin-bottom: 14px;
            display: grid;
            grid-template-columns: 1.2fr .8fr;
            gap: 14px;
            align-items: center;
        }
        .hero-title {
            font-family: 'Sora', sans-serif;
            font-size: 34px;
            margin-bottom: 6px;
            color: #133759;
        }
        .hero-subtitle {
            color: #5d7490;
            margin-bottom: 12px;
            max-width: 580px;
        }
        .hero-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .stat-pill {
            border-radius: 999px;
            background: #fff;
            border: 1px solid #d3e7f4;
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 700;
            color: #1f486f;
        }
        .hero-card-mini {
            border-radius: 16px;
            border: 1px solid #ffd8bb;
            background: #fff;
            padding: 14px;
        }
        .hero-card-mini .mini-label {
            color: #a46936;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
            font-weight: 800;
        }
        .hero-card-mini .mini-price {
            color: #ff7b23;
            font-size: 28px;
            font-weight: 800;
            margin: 4px 0 6px;
        }
        .catalog-filter {
            margin-bottom: 12px;
            background: #ffffffbf;
            border: 1px solid #d4e6f3;
            border-radius: 16px;
            padding: 12px;
            display: grid;
            grid-template-columns: 1.8fr repeat(6, minmax(0, .8fr)) .8fr;
            gap: 8px;
        }
        .catalog-filter .form-control,
        .catalog-filter .form-select {
            border-radius: 12px;
            border-color: #cadeee;
            background: #f9fcff;
        }
        .catalog-filter .btn {
            border-radius: 12px;
            font-weight: 700;
        }
        .featured-strip {
            margin-bottom: 12px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .combo-chip {
            text-decoration: none;
            color: #24527a;
            background: #edf8ff;
            border: 1px solid #c7e1f5;
            border-radius: 999px;
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            gap: 8px;
            align-items: center;
        }
        .milk-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }
        .milk-card {
            background: #fff;
            border: 1px solid #d8e7f2;
            border-radius: 16px;
            box-shadow: 0 10px 24px rgba(19, 70, 109, .08);
            padding: 10px;
            display: flex;
            flex-direction: column;
            min-height: 100%;
            transition: transform .16s ease, box-shadow .16s ease;
        }
        .milk-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px rgba(18, 70, 111, .14);
        }
        .milk-thumb {
            background: #f6fbff;
            border: 1px solid #e1edf6;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            height: 180px;
            margin-bottom: 10px;
            position: relative;
            overflow: hidden;
        }
        .milk-thumb img {
            max-width: 100%;
            max-height: 156px;
            object-fit: contain;
        }
        .sale-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            border-radius: 999px;
            padding: 4px 8px;
            font-size: 11px;
            font-weight: 800;
            background: #ffefdf;
            color: #af5a18;
        }
        .product-name {
            font-weight: 800;
            color: #1f3651;
            line-height: 1.35;
            margin-bottom: 4px;
            min-height: 44px;
            font-size: 15px;
        }
        .product-meta {
            color: #7a8fa4;
            font-size: 13px;
            margin-bottom: 8px;
            min-height: 36px;
        }
        .meta-row {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
            color: #68809a;
            margin-bottom: 6px;
        }
        .price-line {
            margin-top: auto;
            margin-bottom: 8px;
        }
        .price-line del {
            color: #95a5b8;
            font-size: 13px;
            margin-right: 6px;
        }
        .price-main {
            color: #ff7a22;
            font-size: 30px;
            font-weight: 800;
        }
        .card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        .stock-chip {
            font-size: 12px;
            border-radius: 999px;
            padding: 4px 9px;
            font-weight: 700;
        }
        .stock-in {
            background: #e8f8ef;
            color: #11824a;
        }
        .stock-out {
            background: #ffe8e6;
            color: #d3482f;
        }
        .btn-add {
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 50%;
            background: #ff8a3d;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }
        .pagination-wrap {
            margin-top: 16px;
            display: flex;
            justify-content: center;
        }
        @media (max-width: 1100px) {
            .hero-board {
                grid-template-columns: 1fr;
            }
            .catalog-filter {
                grid-template-columns: repeat(2, 1fr);
            }
            .milk-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        @media (max-width: 860px) {
            .catalog-filter {
                grid-template-columns: 1fr;
            }
            .milk-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .hero-title {
                font-size: 26px;
            }
        }
        @media (max-width: 560px) {
            .milk-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <section class="hero-board">
        <div>
            <h1 class="hero-title">Chọn sữa đúng gu, đúng giai đoạn phát triển</h1>
            <p class="hero-subtitle">
                Hệ thống sữa với sản phẩm lẻ, combo tiết kiệm, giao nhanh và hỗ trợ tư vấn dinh dưỡng.
            </p>
            <div class="hero-stats">
                <span class="stat-pill"><i class="bi bi-patch-check"></i> Chính hãng 100%</span>
                <span class="stat-pill"><i class="bi bi-box-seam"></i> Combo tiết kiệm đến 20%</span>
                <span class="stat-pill"><i class="bi bi-truck"></i> Giao nhanh toàn quốc</span>
            </div>
        </div>
        <div class="hero-card-mini">
            <div class="mini-label">Gợi ý hôm nay</div>
            @php $heroProduct = $featuredCombos->first() ?? $products->first(); @endphp
            @if($heroProduct)
                <h2 class="h5 mb-1">{{ $heroProduct->name }}</h2>
                <div class="mini-price">{{ number_format($heroProduct->effective_price) }}d</div>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('shop.show', $heroProduct) }}">Xem chi tiết</a>
            @else
                <p class="text-muted mb-0">Đang cập nhật sản phẩm...</p>
            @endif
        </div>
    </section>

    <form class="catalog-filter" method="GET" action="{{ route('shop.index') }}">
        <input type="text" class="form-control" name="keyword" value="{{ request('keyword') }}" placeholder="Tim theo ten san pham...">
        <select class="form-select" name="brand_id">
            <option value="">Thương hiệu</option>
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}" @selected((int) request('brand_id') === (int) $brand->id)>{{ $brand->name }}</option>
            @endforeach
        </select>
        <select class="form-select" name="age_tag">
            <option value="">Độ tuổi</option>
            @foreach($ageTags as $tag)
                <option value="{{ $tag->id }}" @selected((int) request('age_tag') === (int) $tag->id)>{{ $tag->name }}</option>
            @endforeach
        </select>
        <select class="form-select" name="need_tag">
            <option value="">Nhu cầu</option>
            @foreach($needTags as $tag)
                <option value="{{ $tag->id }}" @selected((int) request('need_tag') === (int) $tag->id)>{{ $tag->name }}</option>
            @endforeach
        </select>
        <select class="form-select" name="form_tag">
            <option value="">Dạng sữa</option>
            @foreach($formTags as $tag)
                <option value="{{ $tag->id }}" @selected((int) request('form_tag') === (int) $tag->id)>{{ $tag->name }}</option>
            @endforeach
        </select>
        <select class="form-select" name="type">
            <option value="">Tất cả</option>
            <option value="single" @selected(request('type') === 'single')>Sữa lẻ</option>
            <option value="combo" @selected(request('type') === 'combo')>Combo</option>
        </select>
        <input type="number" class="form-control" name="price_from" value="{{ request('price_from') }}" placeholder="Giá từ">
        <input type="number" class="form-control" name="price_to" value="{{ request('price_to') }}" placeholder="Giá đến">
        <button class="btn btn-primary">Lọc</button>
    </form>

    @if($featuredCombos->isNotEmpty())
        <div class="featured-strip">
            @foreach($featuredCombos as $combo)
                <a class="combo-chip" href="{{ route('shop.show', $combo) }}">
                    <i class="bi bi-box2-heart"></i> {{ $combo->name }}
                </a>
            @endforeach
        </div>
    @endif

    <section class="milk-grid">
        @forelse($products as $product)
            <article class="milk-card">
                <a class="milk-thumb text-decoration-none" href="{{ route('shop.show', $product) }}">
                    @if($product->sale_price || $product->type === 'combo')
                        <span class="sale-badge">{{ $product->type === 'combo' ? 'Combo' : 'Sale' }}</span>
                    @endif
                    @if($product->primary_image)
                        <img src="{{ asset('storage/'.$product->primary_image) }}" alt="{{ $product->name }}">
                    @else
                        <span class="text-muted">Không có ảnh</span>
                    @endif
                </a>

                <a href="{{ route('shop.show', $product) }}" class="text-decoration-none">
                    <h3 class="product-name">{{ \Illuminate\Support\Str::limit($product->name, 55) }}</h3>
                </a>
                <div class="meta-row">
                    <span>{{ $product->brand?->name ?: 'Khong ro thuong hieu' }}</span>
                    <span>
                        <i class="bi bi-star-fill text-warning"></i>
                        {{ number_format((float) ($product->rating_avg ?? 0), 1) }}
                        ({{ $product->approved_reviews_count ?? 0 }})
                    </span>
                </div>
                <p class="product-meta">{{ \Illuminate\Support\Str::limit($product->description ?: 'San pham dinh duong chinh hang.', 62) }}</p>

                <div class="price-line">
                    @if($product->sale_price)
                        <del>{{ number_format($product->price) }}d</del>
                    @endif
                    <span class="price-main">{{ number_format($product->effective_price) }}d</span>
                </div>

                <div class="card-bottom">
                    <span class="stock-chip {{ $product->stock > 0 ? 'stock-in' : 'stock-out' }}">
                        {{ $product->stock > 0 ? 'Con hang: '.$product->stock : 'Tam het hang' }}
                    </span>
                    @auth
                        <form action="{{ route('cart.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button class="btn-add" @disabled($product->stock <= 0) title="Them vao gio">
                                <i class="bi bi-cart-plus"></i>
                            </button>
                        </form>
                    @else
                        <a class="btn-add" href="{{ route('login') }}" title="Dang nhap de mua hang">
                            <i class="bi bi-lock"></i>
                        </a>
                    @endauth
                </div>
            </article>
        @empty
            <div class="alert alert-info shop-card">Không tìm thấy sản phẩm phù hợp theo bộ lọc hiện tại.</div>
        @endforelse
    </section>

    <div class="pagination-wrap">
        {{ $products->links() }}
    </div>
@endsection
