@extends('admin.layouts.main')
@section('title', 'Sửa danh mục')
@section('page-title', 'Sửa danh mục')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.danhmuc.index') }}">Danh mục</a></li>
    <li class="breadcrumb-item active">{{ $danhmuc->ten }}</li>
@endsection
@section('content')
<div class="page-heading compact"><div><h2>Chỉnh sửa “{{ $danhmuc->ten }}”</h2><p>Cập nhật tên và đường dẫn của danh mục.</p></div></div>
<form class="admin-card form-card" method="post" action="{{ route('admin.danhmuc.update', $danhmuc) }}">
    @csrf
    @method('put')
    @include('admin.danh_muc._form', ['button' => 'Lưu thay đổi'])
</form>
@endsection
