@extends('layouts.shop')

@section('title', $roadmap->title . ' - Lộ trình dinh dưỡng')

@section('content')
    <div class="shop-card p-3">
        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
            <div>
                <h1 class="h4 mb-1">{{ $roadmap->title }}</h1>
                <p class="text-muted mb-0">{{ $roadmap->summary }}</p>
            </div>
            <div class="d-flex gap-2">
                @auth
                    <form method="POST" action="{{ route('roadmaps.favorite.toggle', $roadmap) }}">
                        @csrf
                        <button class="btn btn-outline-primary btn-sm">
                            {{ $isFavorite ? 'Bỏ lưu' : 'Lưu yêu thích' }}
                        </button>
                    </form>
                @endauth
                <a href="{{ route('roadmaps.index') }}" class="btn btn-outline-secondary btn-sm">Quay lại</a>
            </div>
        </div>
        <hr>
        <div class="list-group">
            @forelse($roadmap->steps as $step)
                <article class="list-group-item">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <h2 class="h6 mb-1">Bước {{ $step->step_order }}: {{ $step->title }}</h2>
                            <p class="text-muted mb-1">{{ $step->description ?: 'Đang cập nhật mô tả bước.' }}</p>
                            @if($step->product)
                                <a href="{{ route('shop.show', $step->product) }}" class="small">Sản phẩm gợi ý: {{ $step->product->name }}</a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="list-group-item text-muted">Lộ trình này chưa có bước chi tiết.</div>
            @endforelse
        </div>
    </div>
@endsection
