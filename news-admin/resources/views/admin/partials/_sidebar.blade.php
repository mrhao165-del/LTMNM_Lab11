<div class="sidebar-brand">
    <span class="brand-mark"><i class="bi bi-newspaper"></i></span>
    <span>
        <strong>Lab 11 News</strong>
        <small>Content Studio</small>
    </span>
</div>

<div class="sidebar-label">Không gian làm việc</div>
<nav class="sidebar-nav">
    <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
        <i class="bi bi-grid-1x2-fill"></i><span>Tổng quan</span>
    </a>
    <a class="{{ request()->routeIs('admin.danhmuc.*') ? 'active' : '' }}" href="{{ route('admin.danhmuc.index') }}">
        <i class="bi bi-collection-fill"></i><span>Danh mục</span>
    </a>
    <a class="{{ request()->routeIs('admin.tin.*') ? 'active' : '' }}" href="{{ route('admin.tin.index') }}">
        <i class="bi bi-file-earmark-text-fill"></i><span>Bài viết</span>
    </a>
</nav>

<div class="sidebar-spacer"></div>
<div class="sidebar-account">
    <span class="account-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
    <span class="account-copy">
        <strong>{{ auth()->user()->name }}</strong>
        <small>{{ auth()->user()->email }}</small>
    </span>
</div>
<a class="sidebar-site-link" href="{{ route('home') }}" target="_blank">
    <i class="bi bi-box-arrow-up-right"></i><span>Xem trang tin</span>
</a>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="sidebar-logout" type="submit">
        <i class="bi bi-box-arrow-left"></i><span>Đăng xuất</span>
    </button>
</form>
