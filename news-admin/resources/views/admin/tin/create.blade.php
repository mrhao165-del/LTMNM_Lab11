@extends('admin.layouts.main')
@section('title', 'Thêm bài viết')
@section('page-title', 'Thêm bài viết')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.tin.index') }}">Bài viết</a></li>
    <li class="breadcrumb-item active">Thêm mới</li>
@endsection
@section('content')
<div class="page-heading compact"><div><h2>Tạo nội dung mới</h2><p>Hoàn thiện thông tin và chọn trạng thái trước khi lưu.</p></div></div>
<form class="editor-form" method="post" action="{{ route('admin.tin.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.tin._form', ['button' => 'Lưu bài viết'])
</form>
@endsection
