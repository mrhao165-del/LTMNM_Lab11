<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Lab 11 News - góc nhìn mới về công nghệ, giáo dục và đời sống.')">
    <title>@yield('title', 'Trang chủ') · Lab 11 News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/site.css') }}" rel="stylesheet">
</head>
<body class="site-body">
<header class="site-header">
    <div class="container site-nav">
        <a class="site-brand" href="{{ route('home') }}">
            <span class="site-brand-mark"><i class="bi bi-newspaper"></i></span>
            <span><strong>Lab 11</strong><small>NEWS</small></span>
        </a>
        <nav class="site-links" aria-label="Điều hướng chính">
            <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Trang chủ</a>
            <a href="{{ route('home', ['category' => 'cong-nghe']) }}">Công nghệ</a>
            <a href="{{ route('home', ['category' => 'giao-duc']) }}">Giáo dục</a>
            <a href="{{ route('home', ['category' => 'doi-song']) }}">Đời sống</a>
        </nav>
        <div class="site-actions">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a class="site-admin-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid"></i><span>Quản trị</span></a>
                @endif
            @else
                <a class="site-login-link" href="{{ route('login') }}">Đăng nhập</a>
            @endauth
        </div>
    </div>
</header>

<main>@yield('content')</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="site-brand footer-brand" href="{{ route('home') }}">
                <span class="site-brand-mark"><i class="bi bi-newspaper"></i></span>
                <span><strong>Lab 11</strong><small>NEWS</small></span>
            </a>
            <p>Góc nhìn mới về công nghệ, giáo dục, thể thao và đời sống.</p>
        </div>
        <div class="footer-links">
            <strong>Khám phá</strong>
            <a href="{{ route('home') }}">Tin mới nhất</a>
            <a href="{{ route('home', ['category' => 'cong-nghe']) }}">Công nghệ</a>
            <a href="{{ route('home', ['category' => 'giao-duc']) }}">Giáo dục</a>
        </div>
        <div class="footer-meta">
            <strong>Lab 11 News</strong>
            <span>Laravel · MySQL · XAMPP</span>
            <span>© {{ date('Y') }} All rights reserved.</span>
        </div>
    </div>
</footer>
</body>
</html>
