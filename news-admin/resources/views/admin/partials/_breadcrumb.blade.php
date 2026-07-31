@hasSection('breadcrumb')
<nav aria-label="breadcrumb" class="admin-breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
        @yield('breadcrumb')
    </ol>
</nav>
@endif
