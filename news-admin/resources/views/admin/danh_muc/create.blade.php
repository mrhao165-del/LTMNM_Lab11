@extends('admin.layouts.main')
@section('title', 'Thêm danh mục')
@section('page-title', 'Thêm danh mục')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.danhmuc.index') }}">Danh mục</a></li>
    <li class="breadcrumb-item active">Thêm mới</li>
@endsection
@section('content')
<div class="page-heading compact"><div><h2>Tạo danh mục mới</h2><p>Thêm một chủ đề để phân loại bài viết.</p></div></div>
<form class="admin-card form-card" method="post" action="{{ route('admin.danhmuc.store') }}">
    @csrf
    @include('admin.danh_muc._form', ['button' => 'Lưu danh mục'])
</form>
@endsection
