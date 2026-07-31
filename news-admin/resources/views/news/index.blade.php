@extends('news.layout')

@section('title', $keyword ? 'Tìm kiếm: '.$keyword : 'Tin tức mới nhất')

@section('content')
@if($featured)
<section class="hero-section">
    <div class="container">
        <article class="featured-story">
            <div class="featured-image">
                <img src="{{ $featured->thumb_url }}" alt="{{ $featured->tieude }}">
            </div>
            <div class="featured-copy">
                <div class="story-meta">
                    <span class="story-category">{{ optional($featured->danhMuc)->ten ?? 'Tin mới' }}</span>
                    <span>{{ optional($featured->ngaydang)->format('d/m/Y') }}</span>
                </div>
                <h1>{{ $featured->tieude }}</h1>
                <p>{{ $featured->tomtat }}</p>
                <a class="read-story" href="{{ route('tin.show', $featured->slug) }}">Đọc câu chuyện <i class="bi bi-arrow-up-right"></i></a>
            </div>
        </article>
    </div>
</section>
@endif

<section class="news-section">
    <div class="container">
        <div class="news-toolbar">
            <div>
                <span class="section-kicker">Cập nhật mỗi ngày</span>
                <h2>{{ $keyword ? 'Kết quả tìm kiếm' : ($category ? 'Tin theo danh mục' : 'Dòng tin mới') }}</h2>
            </div>
            <form class="site-search" method="get" action="{{ route('home') }}">
                @if($category)<input type="hidden" name="category" value="{{ $category }}">@endif
                <i class="bi bi-search"></i>
                <input name="q" value="{{ $keyword }}" placeholder="Tìm kiếm bài viết..." aria-label="Tìm kiếm bài viết">
                <button type="submit">Tìm</button>
            </form>
        </div>

        <div class="category-chips">
            <a class="{{ !$category ? 'active' : '' }}" href="{{ route('home') }}">Tất cả</a>
            @foreach($categories as $item)
                <a class="{{ $category === $item->slug ? 'active' : '' }}" href="{{ route('home', ['category' => $item->slug]) }}">
                    {{ $item->ten }} <span>{{ $item->tins_count }}</span>
                </a>
            @endforeach
        </div>

        @if($keyword)
            <p class="search-summary">Tìm thấy <strong>{{ $posts->total() }}</strong> bài viết cho “{{ $keyword }}”. <a href="{{ route('home') }}">Xóa tìm kiếm</a></p>
        @endif

        <div class="row g-4 news-grid">
            @forelse($posts as $post)
                <div class="col-md-6 col-xl-4">
                    <article class="news-card">
                        <a class="news-card-image" href="{{ route('tin.show', $post->slug) }}">
                            <img src="{{ $post->thumb_url }}" alt="{{ $post->tieude }}">
                            <span>{{ optional($post->danhMuc)->ten ?? 'Tin mới' }}</span>
                        </a>
                        <div class="news-card-body">
                            <div class="news-card-date"><i class="bi bi-calendar3"></i>{{ optional($post->ngaydang)->format('d/m/Y') }}</div>
                            <h3><a href="{{ route('tin.show', $post->slug) }}">{{ $post->tieude }}</a></h3>
                            <p>{{ $post->tomtat }}</p>
                            <a class="news-card-link" href="{{ route('tin.show', $post->slug) }}">Đọc thêm <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="site-empty"><i class="bi bi-search"></i><h3>Chưa tìm thấy bài viết</h3><p>Hãy thử từ khóa hoặc danh mục khác.</p><a href="{{ route('home') }}">Trở về trang chủ</a></div>
                </div>
            @endforelse
        </div>

        @if($posts->hasPages())
            <div class="site-pagination">{{ $posts->links() }}</div>
        @endif
    </div>
</section>
@endsection
