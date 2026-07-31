@extends('news.layout')

@section('title', $tin->tieude)
@section('description', $tin->tomtat)

@section('content')
<article class="article-page">
    <header class="article-header">
        <div class="container article-container">
            <a class="back-link" href="{{ route('home') }}"><i class="bi bi-arrow-left"></i> Trở về dòng tin</a>
            <div class="article-meta">
                <span class="story-category">{{ optional($tin->danhMuc)->ten ?? 'Tin mới' }}</span>
                <span><i class="bi bi-calendar3"></i>{{ optional($tin->ngaydang)->format('d/m/Y') }}</span>
            </div>
            <h1>{{ $tin->tieude }}</h1>
            @if($tin->tomtat)<p class="article-lead">{{ $tin->tomtat }}</p>@endif
        </div>
    </header>

    <div class="container article-container">
        <figure class="article-cover"><img src="{{ $tin->thumb_url }}" alt="{{ $tin->tieude }}"></figure>
        <div class="article-content">{!! nl2br(e($tin->noidung)) !!}</div>

        @if($tin->hinhAnhs->isNotEmpty())
            <section class="article-gallery">
                <div class="section-title"><span>Hình ảnh</span><h2>Thư viện bài viết</h2></div>
                <div class="row g-3">
                    @foreach($tin->hinhAnhs as $image)
                        <div class="col-md-4"><img src="{{ $image->url }}" alt="Ảnh bài viết {{ $tin->tieude }}"></div>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="article-end"><span></span><i class="bi bi-newspaper"></i><span></span></div>
    </div>
</article>

@if($relatedPosts->isNotEmpty())
<section class="related-section">
    <div class="container">
        <div class="section-title"><span>Đọc tiếp</span><h2>Có thể bạn quan tâm</h2></div>
        <div class="row g-4">
            @foreach($relatedPosts as $post)
                <div class="col-md-4">
                    <article class="related-card">
                        <a href="{{ route('tin.show', $post->slug) }}"><img src="{{ $post->thumb_url }}" alt="{{ $post->tieude }}"></a>
                        <span>{{ optional($post->ngaydang)->format('d/m/Y') }}</span>
                        <h3><a href="{{ route('tin.show', $post->slug) }}">{{ $post->tieude }}</a></h3>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
