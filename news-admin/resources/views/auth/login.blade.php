<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập quản trị · Lab 11 News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/site.css') }}" rel="stylesheet">
</head>
<body class="login-body">
<main class="login-shell">
    <section class="login-visual">
        <a class="site-brand login-brand" href="{{ route('home') }}">
            <span class="site-brand-mark"><i class="bi bi-newspaper"></i></span>
            <span><strong>Lab 11</strong><small>NEWS</small></span>
        </a>
        <div class="login-quote">
            <span class="quote-icon"><i class="bi bi-quote"></i></span>
            <h1>Mỗi câu chuyện hay đều bắt đầu từ một trang viết.</h1>
            <p>Quản lý nội dung, hình ảnh và xuất bản tin tức trong một không gian tập trung.</p>
        </div>
        <div class="login-pattern"></div>
    </section>
    <section class="login-form-side">
        <div class="login-card">
            <a class="mobile-login-brand" href="{{ route('home') }}"><i class="bi bi-newspaper"></i> Lab 11 News</a>
            <span class="login-eyebrow">Chào mừng trở lại</span>
            <h2>Đăng nhập quản trị</h2>
            <p class="login-description">Nhập thông tin tài khoản để tiếp tục.</p>

            @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

            <form method="post" action="{{ route('login.store') }}">
                @csrf
                <div class="login-field">
                    <label for="email">Email</label>
                    <div><i class="bi bi-envelope"></i><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com" required autofocus></div>
                </div>
                <div class="login-field">
                    <label for="password">Mật khẩu</label>
                    <div><i class="bi bi-lock"></i><input id="password" type="password" name="password" placeholder="Nhập mật khẩu" required><button type="button" id="toggle-password" aria-label="Hiện mật khẩu"><i class="bi bi-eye"></i></button></div>
                </div>
                <label class="remember-row"><input type="checkbox" name="remember" value="1"><span>Ghi nhớ đăng nhập</span></label>
                <button class="login-submit" type="submit">Đăng nhập <i class="bi bi-arrow-right"></i></button>
            </form>
            <div class="demo-account"><i class="bi bi-info-circle"></i><span>Tài khoản mẫu: <strong>admin@example.com</strong> / <strong>admin123</strong></span></div>
            <a class="login-back" href="{{ route('home') }}"><i class="bi bi-arrow-left"></i> Về trang tin</a>
        </div>
    </section>
</main>
<script>
    document.getElementById('toggle-password').addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = this.querySelector('i');
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
</script>
</body>
</html>
