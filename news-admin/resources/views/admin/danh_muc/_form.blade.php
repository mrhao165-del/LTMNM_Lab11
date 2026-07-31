<div class="form-section">
    <div class="form-section-heading">
        <span><i class="bi bi-collection"></i></span>
        <div><h3>Thông tin danh mục</h3><p>Tên danh mục sẽ xuất hiện trên trang tin.</p></div>
    </div>
    <div class="row g-4">
        <div class="col-md-6">
            <label class="form-label" for="ten">Tên danh mục <span class="required">*</span></label>
            <input id="ten" name="ten" value="{{ old('ten', $danhmuc->ten ?? '') }}" class="form-control admin-input @error('ten') is-invalid @enderror" placeholder="Ví dụ: Công nghệ" required autofocus>
            @error('ten')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="slug">Đường dẫn (slug)</label>
            <input id="slug" name="slug" value="{{ old('slug', $danhmuc->slug ?? '') }}" class="form-control admin-input @error('slug') is-invalid @enderror" placeholder="Để trống để tự tạo">
            @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-hint"><i class="bi bi-info-circle"></i> Chỉ dùng chữ không dấu, số và dấu gạch ngang.</div>
        </div>
    </div>
</div>

<div class="form-actions">
    <a class="btn btn-light admin-cancel-btn" href="{{ route('admin.danhmuc.index') }}">Hủy bỏ</a>
    <button class="btn btn-primary admin-primary-btn" type="submit"><i class="bi bi-check-lg"></i> {{ $button }}</button>
</div>
