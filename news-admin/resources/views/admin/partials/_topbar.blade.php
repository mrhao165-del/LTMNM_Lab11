<header class="admin-topbar">
    <div>
        <p class="topbar-kicker mb-1">Hệ thống quản trị nội dung</p>
        <h1 class="topbar-title mb-0">@yield('page-title', 'Tổng quan')</h1>
    </div>
    <div class="topbar-actions">
        <span class="topbar-date"><i class="bi bi-calendar3"></i>{{ now()->format('d/m/Y') }}</span>
        <a class="btn btn-primary admin-primary-btn" href="{{ route('admin.tin.create') }}">
            <i class="bi bi-plus-lg"></i><span class="d-none d-sm-inline">Viết bài mới</span>
        </a>
    </div>
</header>
