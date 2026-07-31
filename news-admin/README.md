# Lab 11 – Laravel News Admin

Ứng dụng hoàn thành các bài tập trong đề: xác thực/role admin, CRUD danh mục và tin tức, upload ảnh, Soft Delete, khôi phục/xóa vĩnh viễn, trạng thái Draft/Published, slug duy nhất, tìm kiếm nâng cao và thư viện ảnh.

## Chạy với XAMPP

1. Mở XAMPP và khởi động **Apache** và **MySQL**.
2. Cấu hình database nằm trong `.env`: `lab11_news`, user `root`, mật khẩu trống. Nếu XAMPP của bạn đặt mật khẩu root, chỉ cập nhật `DB_PASSWORD`.
3. Từ thư mục `news-admin`, chạy:

```powershell
C:\xampp\php\php.exe artisan migrate --seed
C:\xampp\php\php.exe artisan storage:link
```

4. Truy cập `http://localhost/news-admin/public` nếu thư mục `lab11` nằm dưới `C:\xampp\htdocs`; hoặc cấu hình Virtual Host trỏ tới thư mục `news-admin\public`.

Tài khoản quản trị mẫu: `admin@example.com` / `admin123`.

## Ghi chú

- Tất cả route `/admin/*` yêu cầu đăng nhập và role `admin`.
- Ảnh được lưu tại `storage/app/public/news` và `storage/app/public/news/gallery`.
- Không dùng Breeze/Vite, nên không cần `npm install` hay `npm run build`.
