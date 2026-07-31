<div class="editor-grid">
    <div class="editor-main">
        <section class="form-section">
            <div class="form-section-heading">
                <span><i class="bi bi-file-earmark-text"></i></span>
                <div><h3>Nội dung bài viết</h3><p>Thông tin chính mà độc giả sẽ nhìn thấy.</p></div>
            </div>

            <div class="mb-4">
                <label class="form-label" for="tieude">Tiêu đề <span class="required">*</span></label>
                <input id="tieude" name="tieude" value="{{ old('tieude', $tin->tieude ?? '') }}" class="form-control admin-input title-input @error('tieude') is-invalid @enderror" placeholder="Nhập tiêu đề bài viết" maxlength="200" required autofocus>
                <div class="d-flex justify-content-between">
                    @error('tieude')<div class="invalid-feedback d-block">{{ $message }}</div>@else<div class="form-hint">Tiêu đề rõ ràng, ngắn gọn sẽ dễ thu hút người đọc.</div>@enderror
                    <small class="char-counter"><span id="title-count">0</span>/200</small>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label" for="slug">Đường dẫn (slug)</label>
                <div class="slug-input-group"><span>/tin/</span><input id="slug" name="slug" value="{{ old('slug', $tin->slug ?? '') }}" class="@error('slug') is-invalid @enderror" placeholder="tu-dong-tao-tu-tieu-de"></div>
                @error('slug')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="tomtat">Tóm tắt</label>
                <textarea id="tomtat" name="tomtat" rows="3" maxlength="300" class="form-control admin-input @error('tomtat') is-invalid @enderror" placeholder="Mô tả ngắn nội dung bài viết">{{ old('tomtat', $tin->tomtat ?? '') }}</textarea>
                @error('tomtat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div>
                <label class="form-label" for="noidung">Nội dung <span class="required">*</span></label>
                <textarea id="noidung" name="noidung" rows="15" class="form-control admin-input content-editor @error('noidung') is-invalid @enderror" placeholder="Viết nội dung bài viết tại đây..." required>{{ old('noidung', $tin->noidung ?? '') }}</textarea>
                @error('noidung')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </section>
    </div>

    <aside class="editor-side">
        <section class="side-panel">
            <h3><i class="bi bi-send"></i> Xuất bản</h3>
            <div class="mb-3">
                <label class="form-label" for="trang_thai">Trạng thái</label>
                <select id="trang_thai" name="trang_thai" class="form-select admin-input">
                    <option value="draft" @selected(old('trang_thai', $tin->trang_thai ?? 'draft') === 'draft')>Bản nháp</option>
                    <option value="published" @selected(old('trang_thai', $tin->trang_thai ?? '') === 'published')>Đã đăng</option>
                </select>
            </div>
            <div>
                <label class="form-label" for="ngaydang">Ngày đăng</label>
                <input id="ngaydang" type="date" name="ngaydang" value="{{ old('ngaydang', isset($tin) && $tin->ngaydang ? $tin->ngaydang->toDateString() : '') }}" class="form-control admin-input">
                <div class="form-hint">Để trống sẽ dùng ngày hiện tại khi xuất bản.</div>
            </div>
        </section>

        <section class="side-panel">
            <h3><i class="bi bi-folder2-open"></i> Phân loại</h3>
            <label class="form-label" for="danhmuc_id">Danh mục</label>
            <select id="danhmuc_id" name="danhmuc_id" class="form-select admin-input @error('danhmuc_id') is-invalid @enderror">
                <option value="">Chưa phân loại</option>
                @foreach($dm as $category)
                    <option value="{{ $category->id }}" @selected(old('danhmuc_id', $tin->danhmuc_id ?? '') == $category->id)>{{ $category->ten }}</option>
                @endforeach
            </select>
            @error('danhmuc_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </section>

        <section class="side-panel">
            <h3><i class="bi bi-image"></i> Ảnh đại diện</h3>
            <label class="cover-dropzone" for="cover-input">
                <img id="cover-preview" src="{{ isset($tin) ? $tin->thumb_url : asset('images/news-placeholder.svg') }}" alt="Xem trước ảnh">
                <span><i class="bi bi-cloud-arrow-up"></i> Chọn ảnh mới</span>
                <small>JPG, PNG hoặc WEBP · tối đa 2MB</small>
            </label>
            <input id="cover-input" type="file" name="hinhanh_up" class="visually-hidden" accept=".jpg,.jpeg,.png,.webp">
            @error('hinhanh_up')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
        </section>

        <section class="side-panel">
            <h3><i class="bi bi-images"></i> Thư viện ảnh</h3>
            <label class="form-label" for="gallery">Thêm nhiều ảnh</label>
            <input id="gallery" type="file" name="gallery[]" multiple class="form-control admin-input" accept=".jpg,.jpeg,.png,.webp">
            <div class="form-hint">Mỗi ảnh không vượt quá 2MB.</div>
            @error('gallery.*')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
        </section>
    </aside>
</div>

<div class="sticky-form-actions">
    <a class="btn btn-light admin-cancel-btn" href="{{ route('admin.tin.index') }}">Hủy bỏ</a>
    <button class="btn btn-primary admin-primary-btn" type="submit"><i class="bi bi-check-lg"></i> {{ $button }}</button>
</div>

@push('scripts')
<script>
    const titleInput = document.getElementById('tieude');
    const titleCount = document.getElementById('title-count');
    const coverInput = document.getElementById('cover-input');
    const coverPreview = document.getElementById('cover-preview');

    function updateTitleCount() {
        titleCount.textContent = titleInput.value.length;
    }

    updateTitleCount();
    titleInput.addEventListener('input', updateTitleCount);
    coverInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            coverPreview.src = URL.createObjectURL(this.files[0]);
        }
    });
</script>
@endpush
