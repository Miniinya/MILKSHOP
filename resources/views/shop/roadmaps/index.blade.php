@extends('layouts.shop')

@section('title', 'Lộ trình dinh dưỡng - SellMilk')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h1 class="h4 mb-0">Lộ trình dinh dưỡng</h1>
        <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary btn-sm">Về cửa hàng</a>
    </div>

    <div class="row g-3">
        @forelse($roadmaps as $roadmap)
            <div class="col-12 col-md-6">
                <article class="shop-card p-3 h-100">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <h2 class="h5 mb-1">{{ $roadmap->title }}</h2>
                            <div class="text-muted small mb-2">{{ $roadmap->steps_count }} bước</div>
                        </div>
                        @if(in_array($roadmap->id, $favoriteIds, true))
                            <span class="badge text-bg-warning">Yêu thích</span>
                        @endif
                    </div>
                    <p class="text-muted mb-3">{{ $roadmap->summary ?: 'Lộ trình bổ sung dinh dưỡng theo từng giai đoạn.' }}</p>

                    <div class="d-flex gap-2">
                        <a href="{{ route('roadmaps.show', $roadmap) }}" class="btn btn-primary btn-sm">Xem chi tiết</a>
                        @auth
                            <form method="POST" action="{{ route('roadmaps.favorite.toggle', $roadmap) }}">
                                @csrf
                                <button class="btn btn-outline-secondary btn-sm">
                                    {{ in_array($roadmap->id, $favoriteIds, true) ? 'Bỏ lưu' : 'Lưu yêu thích' }}
                                </button>
                            </form>
                        @endauth
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info shop-card">Chưa có lộ trình nào đang hoạt động.</div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $roadmaps->links() }}
    </div>
@endsection
