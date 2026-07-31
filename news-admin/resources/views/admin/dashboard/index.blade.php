@extends('admin.layouts.main')

@section('title', 'Tổng quan')
@section('page-title', 'Tổng quan')
@section('breadcrumb')
    <li class="breadcrumb-item active">Tổng quan</li>
@endsection

@section('content')
<section class="welcome-panel">
    <div>
        <span class="welcome-eyebrow">Xin chào, {{ auth()->user()->name }}</span>
        <h2>Nội dung hôm nay thế nào?</h2>
        <p>Theo dõi bài viết, bản nháp và danh mục của website từ một nơi duy nhất.</p>
    </div>
    <a href="{{ route('admin.tin.create') }}" class="btn welcome-action">
        <i class="bi bi-pencil-square"></i> Tạo bài viết
    </a>
</section>

<div class="row g-3 stats-grid">
    <div class="col-sm-6 col-xl">
        <div class="stat-card stat-indigo">
            <span class="stat-icon"><i class="bi bi-files"></i></span>
            <div><small>Tất cả bài viết</small><strong>{{ $totalPost }}</strong></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="stat-card stat-green">
            <span class="stat-icon"><i class="bi bi-broadcast"></i></span>
            <div><small>Đã xuất bản</small><strong>{{ $publishedPost }}</strong></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="stat-card stat-amber">
            <span class="stat-icon"><i class="bi bi-pencil"></i></span>
            <div><small>Bản nháp</small><strong>{{ $draftPost }}</strong></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="stat-card stat-rose">
            <span class="stat-icon"><i class="bi bi-trash3"></i></span>
            <div><small>Thùng rác</small><strong>{{ $trashPost }}</strong></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="stat-card stat-cyan">
            <span class="stat-icon"><i class="bi bi-collection"></i></span>
            <div><small>Danh mục</small><strong>{{ $totalCat }}</strong></div>
        </div>
    </div>
</div>

<section class="admin-card mt-4">
    <div class="admin-card-header">
        <div>
            <h2>Bài viết gần đây</h2>
            <p>Năm nội dung được cập nhật gần nhất</p>
        </div>
        <a href="{{ route('admin.tin.index') }}" class="link-arrow">Xem tất cả <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="table-responsive">
        <table class="table admin-table mb-0">
            <thead><tr><th>Bài viết</th><th>Danh mục</th><th>Trạng thái</th><th>Ngày đăng</th><th></th></tr></thead>
            <tbody>
            @forelse($recentPosts as $post)
                <tr>
                    <td>
                        <div class="post-cell">
                            <img src="{{ $post->thumb_url }}" alt="">
                            <div><strong>{{ $post->tieude }}</strong><small>{{ $post->slug }}</small></div>
                        </div>
                    </td>
                    <td>{{ optional($post->danhMuc)->ten ?? 'Chưa phân loại' }}</td>
                    <td><span class="status-badge {{ $post->trang_thai === 'published' ? 'published' : 'draft' }}">{{ $post->trang_thai === 'published' ? 'Đã đăng' : 'Bản nháp' }}</span></td>
                    <td>{{ optional($post->ngaydang)->format('d/m/Y') ?: '—' }}</td>
                    <td class="text-end"><a class="icon-btn" href="{{ route('admin.tin.edit', $post) }}" aria-label="Sửa"><i class="bi bi-pencil"></i></a></td>
                </tr>
            @empty
                <tr><td colspan="5">@include('admin.partials._empty', ['message' => 'Chưa có bài viết nào.'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
