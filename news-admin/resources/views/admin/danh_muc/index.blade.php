@extends('admin.layouts.main')

@section('title', 'Danh mục')
@section('page-title', 'Quản lý danh mục')
@section('breadcrumb')
    <li class="breadcrumb-item active">Danh mục</li>
@endsection

@section('content')
<div class="page-heading">
    <div>
        <h2>Danh mục tin tức</h2>
        <p>Sắp xếp nội dung thành các chủ đề rõ ràng cho người đọc.</p>
    </div>
    <a class="btn btn-primary admin-primary-btn" href="{{ route('admin.danhmuc.create') }}">
        <i class="bi bi-plus-lg"></i> Thêm danh mục
    </a>
</div>

<section class="admin-card">
    <form class="filter-bar" method="get">
        <div class="filter-search">
            <i class="bi bi-search"></i>
            <input name="kw" value="{{ $kw }}" placeholder="Tìm theo tên hoặc slug..." aria-label="Tìm danh mục">
        </div>
        <button class="btn filter-submit" type="submit">Tìm kiếm</button>
        @if($kw)
            <a class="btn filter-reset" href="{{ route('admin.danhmuc.index') }}"><i class="bi bi-x-lg"></i> Xóa lọc</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="table admin-table mb-0">
            <thead><tr><th style="width:90px">ID</th><th>Tên danh mục</th><th>Slug</th><th>Số bài viết</th><th class="text-end">Thao tác</th></tr></thead>
            <tbody>
            @forelse($rows as $row)
                <tr>
                    <td><span class="id-pill">#{{ $row->id }}</span></td>
                    <td><strong>{{ $row->ten }}</strong></td>
                    <td><code class="slug-code">{{ $row->slug }}</code></td>
                    <td><span class="count-pill">{{ $row->tins_count }} bài</span></td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a class="icon-btn" href="{{ route('admin.danhmuc.edit', $row) }}" title="Chỉnh sửa"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="{{ route('admin.danhmuc.destroy', $row) }}" onsubmit="return confirm('Bạn chắc chắn muốn xóa danh mục này?')">
                                @csrf
                                @method('delete')
                                <button class="icon-btn danger" type="submit" title="Xóa"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">@include('admin.partials._empty', ['message' => 'Không tìm thấy danh mục phù hợp.'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($rows->hasPages())
        <div class="admin-card-footer">{{ $rows->links() }}</div>
    @endif
</section>
@endsection
