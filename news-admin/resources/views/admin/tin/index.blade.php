@extends('admin.layouts.main')

@section('title', request('trash') ? 'Thùng rác' : 'Bài viết')
@section('page-title', request('trash') ? 'Thùng rác bài viết' : 'Quản lý bài viết')
@section('breadcrumb')
    <li class="breadcrumb-item active">{{ request('trash') ? 'Thùng rác' : 'Bài viết' }}</li>
@endsection

@section('content')
<div class="page-heading">
    <div>
        <h2>{{ request('trash') ? 'Bài viết đã xóa' : 'Tất cả bài viết' }}</h2>
        <p>{{ request('trash') ? 'Khôi phục nội dung hoặc xóa vĩnh viễn khỏi hệ thống.' : 'Tạo, biên tập và quản lý trạng thái xuất bản.' }}</p>
    </div>
    <div class="heading-actions">
        <a class="btn admin-outline-btn" href="{{ request('trash') ? route('admin.tin.index') : route('admin.tin.index', ['trash' => 1]) }}">
            <i class="bi {{ request('trash') ? 'bi-arrow-left' : 'bi-trash3' }}"></i>
            {{ request('trash') ? 'Về danh sách' : 'Thùng rác' }}
        </a>
        @unless(request('trash'))
            <a class="btn btn-primary admin-primary-btn" href="{{ route('admin.tin.create') }}"><i class="bi bi-plus-lg"></i> Thêm bài viết</a>
        @endunless
    </div>
</div>

<section class="admin-card">
    <form class="advanced-filter" method="get">
        @if(request('trash'))<input type="hidden" name="trash" value="1">@endif
        <div class="filter-grid">
            <div class="filter-search">
                <i class="bi bi-search"></i>
                <input name="kw" value="{{ $filters['kw'] ?? '' }}" placeholder="Tìm tiêu đề hoặc slug...">
            </div>
            <select class="form-select admin-input" name="danhmuc_id" aria-label="Danh mục">
                <option value="">Tất cả danh mục</option>
                @foreach($dm as $category)
                    <option value="{{ $category->id }}" @selected(($filters['danhmuc_id'] ?? '') == $category->id)>{{ $category->ten }}</option>
                @endforeach
            </select>
            <select class="form-select admin-input" name="trang_thai" aria-label="Trạng thái">
                <option value="">Tất cả trạng thái</option>
                <option value="published" @selected(($filters['trang_thai'] ?? '') === 'published')>Đã đăng</option>
                <option value="draft" @selected(($filters['trang_thai'] ?? '') === 'draft')>Bản nháp</option>
            </select>
            <div class="date-filter"><label>Từ ngày</label><input type="date" name="from" value="{{ $filters['from'] ?? '' }}"></div>
            <div class="date-filter"><label>Đến ngày</label><input type="date" name="to" value="{{ $filters['to'] ?? '' }}"></div>
            <button class="btn filter-submit" type="submit"><i class="bi bi-funnel"></i> Lọc</button>
        </div>
        @if(array_filter($filters))
            <a class="clear-filter" href="{{ route('admin.tin.index', request('trash') ? ['trash' => 1] : []) }}"><i class="bi bi-x-circle"></i> Xóa bộ lọc</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="table admin-table posts-table mb-0">
            <thead>
                <tr><th>Bài viết</th><th>Danh mục</th><th>Trạng thái</th><th>Ngày đăng</th><th class="text-end">Thao tác</th></tr>
            </thead>
            <tbody>
            @forelse($rows as $row)
                <tr>
                    <td>
                        <div class="post-cell">
                            <img src="{{ $row->thumb_url }}" alt="">
                            <div>
                                <strong>{{ $row->tieude }}</strong>
                                <small>{{ $row->slug }}</small>
                            </div>
                        </div>
                    </td>
                    <td><span class="category-label">{{ optional($row->danhMuc)->ten ?? 'Chưa phân loại' }}</span></td>
                    <td><span class="status-badge {{ $row->trang_thai === 'published' ? 'published' : 'draft' }}">{{ $row->trang_thai === 'published' ? 'Đã đăng' : 'Bản nháp' }}</span></td>
                    <td>{{ optional($row->ngaydang)->format('d/m/Y') ?: '—' }}</td>
                    <td class="text-end">
                        <div class="table-actions">
                        @if(!$row->deleted_at)
                            @if($row->trang_thai === 'published')
                                <a class="icon-btn" href="{{ route('tin.show', $row->slug) }}" target="_blank" title="Xem bài"><i class="bi bi-eye"></i></a>
                            @endif
                            <a class="icon-btn" href="{{ route('admin.tin.edit', $row) }}" title="Chỉnh sửa"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="{{ route('admin.tin.destroy', $row) }}" onsubmit="return confirm('Đưa bài viết này vào thùng rác?')">
                                @csrf @method('delete')
                                <button class="icon-btn danger" type="submit" title="Xóa"><i class="bi bi-trash3"></i></button>
                            </form>
                        @else
                            <form method="post" action="{{ route('admin.tin.restore', $row->id) }}">
                                @csrf
                                <button class="action-text restore" type="submit"><i class="bi bi-arrow-counterclockwise"></i> Khôi phục</button>
                            </form>
                            <form method="post" action="{{ route('admin.tin.force-delete', $row->id) }}" onsubmit="return confirm('Hành động này không thể hoàn tác. Tiếp tục xóa vĩnh viễn?')">
                                @csrf @method('delete')
                                <button class="action-text delete" type="submit"><i class="bi bi-trash3-fill"></i> Xóa hẳn</button>
                            </form>
                        @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">@include('admin.partials._empty', ['message' => request('trash') ? 'Thùng rác đang trống.' : 'Không tìm thấy bài viết phù hợp.'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($rows->hasPages())
        <div class="admin-card-footer">{{ $rows->links() }}</div>
    @endif
</section>
@endsection
