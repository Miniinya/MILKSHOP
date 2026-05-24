@extends('layouts.shop')

@section('title', $product->name . ' - SellMilk')

@push('styles')
    <style>
        .detail-wrap {
            display: grid;
            grid-template-columns: .95fr 1.05fr;
            gap: 14px;
            margin-bottom: 16px;
        }
        .gallery-main {
            height: 420px;
            border-radius: 16px;
            border: 1px solid #d7e7f3;
            background: #f8fcff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .gallery-main img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        .gallery-thumb-row {
            margin-top: 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .gallery-thumb {
            width: 82px;
            height: 82px;
            border-radius: 10px;
            border: 1px solid #cde0ef;
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            overflow: hidden;
        }
        .gallery-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .product-panel {
            padding: 16px;
        }
        .detail-badges {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }
        .detail-badges .badge {
            font-size: 12px;
            border-radius: 999px;
            padding: 6px 10px;
        }
        .detail-title {
            font-family: 'Sora', sans-serif;
            font-size: 32px;
            line-height: 1.3;
            margin-bottom: 10px;
            color: #173149;
        }
        .detail-desc {
            color: #5f7489;
            margin-bottom: 12px;
        }
        .detail-price {
            margin-bottom: 10px;
        }
        .detail-price del {
            color: #8ea1b4;
            margin-right: 8px;
            font-size: 18px;
        }
        .detail-price strong {
            color: #ff7c25;
            font-size: 40px;
            font-weight: 800;
        }
        .combo-box {
            border: 1px dashed #bcd8eb;
            background: #f5fbff;
            border-radius: 12px;
            padding: 10px 12px;
            margin-bottom: 12px;
        }
        .buy-row {
            display: flex;
            gap: 8px;
            align-items: flex-end;
            flex-wrap: wrap;
        }
        .qty-group {
            width: 120px;
        }
        .related-title {
            font-family: 'Sora', sans-serif;
            font-size: 24px;
            margin-bottom: 10px;
        }
        .info-grid {
            margin-bottom: 14px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .info-box {
            border: 1px solid #d9e7f3;
            border-radius: 12px;
            background: #fff;
            padding: 12px;
        }
        .info-box h3 {
            font-size: 15px;
            margin-bottom: 8px;
            color: #173e63;
        }
        .review-list {
            margin-top: 12px;
            display: grid;
            gap: 10px;
        }
        .review-item {
            border: 1px solid #dbe8f4;
            border-radius: 12px;
            background: #fff;
            padding: 11px;
        }
        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4px;
            gap: 8px;
        }
        .review-stars {
            color: #f59f00;
            font-size: 13px;
        }
        .related-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }
        .related-card {
            text-decoration: none;
            color: inherit;
            background: #fff;
            border: 1px solid #d6e6f2;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 22px rgba(19, 68, 109, .08);
        }
        .related-image {
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fcff;
            border-bottom: 1px solid #e3eef6;
        }
        .related-image img {
            max-width: 90%;
            max-height: 130px;
            object-fit: contain;
        }
        .related-body {
            padding: 10px;
        }
        .related-name {
            font-weight: 700;
            font-size: 14px;
            min-height: 40px;
        }
        .related-price {
            margin-top: 6px;
            font-size: 26px;
            font-weight: 800;
            color: #ff7b23;
        }
        @media (max-width: 1024px) {
            .detail-wrap {
                grid-template-columns: 1fr;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .related-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        @media (max-width: 768px) {
            .detail-title {
                font-size: 24px;
            }
            .detail-price strong {
                font-size: 32px;
            }
            .related-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 560px) {
            .gallery-main {
                height: 280px;
            }
            .related-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $galleryImages = is_array($product->gallery_images) ? $product->gallery_images : [];
        $mainImage = $product->primary_image;
        $displayImages = $galleryImages;
        if ($mainImage && !in_array($mainImage, $displayImages, true)) {
            array_unshift($displayImages, $mainImage);
        }
    @endphp

    <section class="detail-wrap">
        <div class="shop-card p-3">
            <div class="gallery-main">
                @if($mainImage)
                    <img id="mainProductImage" src="{{ asset('storage/'.$mainImage) }}" alt="{{ $product->name }}">
                @else
                    <div class="text-muted">Không có hình ảnh</div>
                @endif
            </div>

            @if(count($displayImages) > 1)
                <div class="gallery-thumb-row">
                    @foreach($displayImages as $image)
                        <button type="button" class="gallery-thumb" data-image="{{ asset('storage/'.$image) }}">
                            <img src="{{ asset('storage/'.$image) }}" alt="{{ $product->name }}">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="shop-card product-panel">
            <div class="detail-badges">
                <span class="badge text-bg-primary">{{ $product->type === 'combo' ? 'Combo' : 'Sua le' }}</span>
                <span class="badge {{ $product->stock > 0 ? 'text-bg-success' : 'text-bg-danger' }}">
                    {{ $product->stock > 0 ? 'Con hang: '.$product->stock : 'Tam het hang' }}
                </span>
            </div>

            <h1 class="detail-title">{{ $product->name }}</h1>
            <p class="mb-2">
                <span class="badge text-bg-light border">Thương hiệu: {{ $product->brand?->name ?? 'Đang cập nhật' }}</span>
                @foreach($product->tags as $tag)
                    <span class="badge text-bg-light border">{{ $tag->name }}</span>
                @endforeach
            </p>
            <p class="detail-desc">{{ $product->description }}</p>

            <div class="detail-price">
                @if($product->sale_price)
                    <del>{{ number_format($product->price) }}d</del>
                @endif
                <strong>{{ number_format($product->effective_price) }}d</strong>
            </div>

            @if($product->type === 'combo' && $product->items->isNotEmpty())
                <div class="combo-box">
                    <h2 class="h6 mb-2">Thành phần combo</h2>
                    <ul class="mb-0 ps-3">
                        @foreach($product->items as $item)
                            <li>{{ $item->name }} x {{ $item->pivot->quantity }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @auth
                <form action="{{ route('cart.store') }}" method="POST" class="buy-row">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="qty-group">
                        <label class="form-label mb-1">Số lượng</label>
                        <input type="number" class="form-control" min="1" max="{{ $product->stock }}" name="quantity" value="1">
                    </div>
                    <button class="btn btn-primary" @disabled($product->stock <= 0)>
                        <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                    </button>
                    <a class="btn btn-outline-secondary" href="{{ route('shop.index') }}">Quay lại</a>
                </form>
            @else
                <div class="buy-row">
                    <a class="btn btn-primary" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right"></i> Đăng nhập để mua hàng
                    </a>
                    <a class="btn btn-outline-secondary" href="{{ route('shop.index') }}">Quay lại</a>
                </div>
            @endauth
        </div>
    </section>

    <section class="info-grid">
        <article class="info-box">
            <h3><i class="bi bi-heart-pulse"></i> Thông tin dinh dưỡng</h3>
            <p class="mb-0 text-muted">{{ $product->nutrition_info ?: 'Đang cập nhật thông tin dinh dưỡng.' }}</p>
        </article>
        <article class="info-box">
            <h3><i class="bi bi-journal-check"></i> Hướng dẫn sử dụng</h3>
            <p class="mb-0 text-muted">{{ $product->usage_guide ?: 'Đang cập nhật hướng dẫn sử dụng.' }}</p>
        </article>
        <article class="info-box">
            <h3><i class="bi bi-exclamation-triangle"></i> Chống chỉ định</h3>
            <p class="mb-0 text-muted">{{ $product->contraindications ?: 'Không có thông tin chống chỉ định đặc biệt.' }}</p>
        </article>
    </section>

    <section class="shop-card p-3 mb-3">
        <h2 class="h5 mb-3">Đánh giá từ người dùng</h2>

        @auth
            @if($canReview)
                <form action="{{ route('reviews.store', $product) }}" method="POST" class="row g-2 mb-3">
                    @csrf
                    <div class="col-md-2">
                        <select name="rating" class="form-control" required>
                            <option value="">Số sao</option>
                            @for($i=5; $i>=1; $i--)
                                <option value="{{ $i }}" @selected((int) old('rating') === $i)>{{ $i }} sao</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-8">
                        <input type="text" name="comment" value="{{ old('comment') }}" class="form-control" placeholder="Chia se nhan xet cua ban...">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">Gửi đánh giá</button>
                    </div>
                </form>
            @else
                <div class="alert alert-info mb-3">Bạn chỉ có thể đánh giá sau khi mua và thanh toán sản phẩm, mỗi đơn hàng chỉ được đánh giá một lần.</div>
            @endif
        @else
            <div class="alert alert-info mb-3">Đăng nhập để gửi đánh giá sau khi mua hàng.</div>
        @endauth

        <div class="review-list">
            @forelse($product->approvedReviews as $review)
                <article class="review-item">
                    <div class="review-header">
                        <strong>{{ $review->user?->name ?? 'Nguoi dung' }}</strong>
                        <span class="review-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </span>
                    </div>
                    <p class="mb-1 text-muted">{{ $review->comment ?: 'Khong co nhan xet.' }}</p>
                    <small class="text-muted">{{ $review->created_at->format('d/m/Y H:i') }}</small>
                </article>
            @empty
                <div class="text-muted">Chưa có đánh giá cho sản phẩm này.</div>
            @endforelse
        </div>
    </section>

    @if($relatedProducts->isNotEmpty())
        <section>
            <h2 class="related-title">Sản phẩm liên quan</h2>
            <div class="related-grid">
                @foreach($relatedProducts as $related)
                    <a class="related-card" href="{{ route('shop.show', $related) }}">
                        <div class="related-image">
                            @if($related->primary_image)
                                <img src="{{ asset('storage/'.$related->primary_image) }}" alt="{{ $related->name }}">
                            @else
                                <span class="text-muted">Không có hình ảnh</span>
                            @endif
                        </div>
                        <div class="related-body">
                            <div class="related-name">{{ \Illuminate\Support\Str::limit($related->name, 45) }}</div>
                            <div class="related-price">{{ number_format($related->effective_price) }}d</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        (function () {
            const mainImage = document.getElementById('mainProductImage');
            if (!mainImage) return;

            document.querySelectorAll('.gallery-thumb').forEach(function (button) {
                button.addEventListener('click', function () {
                    const imageUrl = button.getAttribute('data-image');
                    if (imageUrl) {
                        mainImage.src = imageUrl;
                    }
                });
            });
        })();
    </script>
@endpush
