@extends('admin.layouts.main')
@section('title', 'Sửa bài viết')
@section('page-title', 'Sửa bài viết')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.tin.index') }}">Bài viết</a></li>
    <li class="breadcrumb-item active">#{{ $tin->id }}</li>
@endsection
@section('content')
<div class="page-heading compact">
    <div><h2>Chỉnh sửa bài viết</h2><p>Cập nhật nội dung “{{ $tin->tieude }}”.</p></div>
    @if($tin->trang_thai === 'published')
        <a class="btn admin-outline-btn" href="{{ route('tin.show', $tin->slug) }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Xem bài</a>
    @endif
</div>
<form class="editor-form" method="post" action="{{ route('admin.tin.update', $tin) }}" enctype="multipart/form-data">
    @csrf
    @method('put')
    @include('admin.tin._form', ['button' => 'Lưu thay đổi'])
</form>

@if($tin->hinhAnhs->isNotEmpty())
<section class="admin-card gallery-panel mt-4">
    <div class="admin-card-header">
        <div><h2>Thư viện ảnh</h2><p>{{ $tin->hinhAnhs->count() }} ảnh đang được sử dụng</p></div>
    </div>
    <div class="gallery-grid">
        @foreach($tin->hinhAnhs as $image)
            <div class="gallery-item">
                <img src="{{ $image->url }}" alt="">
                <form method="post" action="{{ route('admin.gallery.destroy', $image) }}" onsubmit="return confirm('Xóa ảnh này khỏi thư viện?')">
                    @csrf @method('delete')
                    <button type="submit" title="Xóa ảnh"><i class="bi bi-trash3"></i></button>
                </form>
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection
