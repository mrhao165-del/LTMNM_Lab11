<?php

namespace Database\Seeders;

use App\Models\DanhMuc;
use App\Models\TinTuc;
use Illuminate\Database\Seeder;

class SampleNewsSeeder extends Seeder
{
    public function run()
    {
        $categories = collect([
            ['ten' => 'Công nghệ', 'slug' => 'cong-nghe'],
            ['ten' => 'Đời sống', 'slug' => 'doi-song'],
            ['ten' => 'Giáo dục', 'slug' => 'giao-duc'],
            ['ten' => 'Thể thao', 'slug' => 'the-thao'],
        ])->mapWithKeys(function ($data) {
            $category = DanhMuc::updateOrCreate(['slug' => $data['slug']], $data);
            return [$data['slug'] => $category->id];
        });

        $posts = [
            ['tieude' => 'Xu hướng trí tuệ nhân tạo trong năm 2026', 'slug' => 'xu-huong-tri-tue-nhan-tao-nam-2026', 'tomtat' => 'AI tiếp tục thay đổi cách con người học tập và làm việc.', 'noidung' => 'Các công cụ trí tuệ nhân tạo đang được áp dụng rộng rãi trong doanh nghiệp, giáo dục và đời sống. Người dùng cần trang bị kỹ năng số để khai thác công nghệ hiệu quả.', 'danhmuc' => 'cong-nghe', 'ngaydang' => '2026-07-02', 'trang_thai' => 'published'],
            ['tieude' => 'Sinh viên khám phá kỹ năng lập trình web hiện đại', 'slug' => 'sinh-vien-kham-pha-ky-nang-lap-trinh-web-hien-dai', 'tomtat' => 'Lập trình web là nền tảng quan trọng cho nhiều nghề nghiệp công nghệ.', 'noidung' => 'Thông qua các dự án thực hành, sinh viên rèn luyện kỹ năng xây dựng giao diện, làm việc với cơ sở dữ liệu và triển khai ứng dụng web.', 'danhmuc' => 'giao-duc', 'ngaydang' => '2026-07-05', 'trang_thai' => 'published'],
            ['tieude' => 'Mẹo bảo vệ dữ liệu cá nhân trên mạng', 'slug' => 'meo-bao-ve-du-lieu-ca-nhan-tren-mang', 'tomtat' => 'Một vài thói quen đơn giản giúp tăng an toàn khi sử dụng Internet.', 'noidung' => 'Hãy sử dụng mật khẩu mạnh, bật xác thực hai lớp và chỉ cung cấp thông tin cá nhân cho các dịch vụ đáng tin cậy.', 'danhmuc' => 'cong-nghe', 'ngaydang' => '2026-07-08', 'trang_thai' => 'published'],
            ['tieude' => 'Không gian xanh giúp nâng cao chất lượng cuộc sống', 'slug' => 'khong-gian-xanh-nang-cao-chat-luong-cuoc-song', 'tomtat' => 'Cây xanh và thói quen vận động đem lại nhiều lợi ích cho sức khỏe.', 'noidung' => 'Dành thời gian đi bộ, chăm sóc cây và nghỉ ngơi ở nơi thoáng đãng là những lựa chọn tích cực cho nhịp sống hiện đại.', 'danhmuc' => 'doi-song', 'ngaydang' => '2026-07-10', 'trang_thai' => 'published'],
            ['tieude' => 'Đội tuyển trẻ chuẩn bị cho giải đấu mùa hè', 'slug' => 'doi-tuyen-tre-chuan-bi-giai-dau-mua-he', 'tomtat' => 'Các vận động viên đang hoàn thiện thể lực và chiến thuật.', 'noidung' => 'Ban huấn luyện xây dựng kế hoạch tập luyện khoa học nhằm giúp đội tuyển đạt phong độ tốt nhất trước giải đấu.', 'danhmuc' => 'the-thao', 'ngaydang' => '2026-07-12', 'trang_thai' => 'published'],
            ['tieude' => 'Học trực tuyến hiệu quả với kế hoạch rõ ràng', 'slug' => 'hoc-truc-tuyen-hieu-qua-voi-ke-hoach-ro-rang', 'tomtat' => 'Xác định mục tiêu nhỏ giúp việc tự học bền vững hơn.', 'noidung' => 'Người học nên chia nội dung thành từng phần, ghi chép chủ động và dành thời gian ôn lại kiến thức theo tuần.', 'danhmuc' => 'giao-duc', 'ngaydang' => '2026-07-15', 'trang_thai' => 'published'],
            ['tieude' => 'Thiết bị thông minh và ngôi nhà kết nối', 'slug' => 'thiet-bi-thong-minh-va-ngoi-nha-ket-noi', 'tomtat' => 'Nhà thông minh ngày càng gần gũi với cuộc sống hằng ngày.', 'noidung' => 'Các thiết bị kết nối hỗ trợ quản lý ánh sáng, nhiệt độ và an ninh. Người dùng nên lựa chọn sản phẩm có chính sách bảo mật rõ ràng.', 'danhmuc' => 'cong-nghe', 'ngaydang' => '2026-07-18', 'trang_thai' => 'draft'],
            ['tieude' => 'Thói quen đọc sách mỗi ngày', 'slug' => 'thoi-quen-doc-sach-moi-ngay', 'tomtat' => 'Đọc sách đều đặn giúp mở rộng kiến thức và nuôi dưỡng tư duy.', 'noidung' => 'Chỉ cần dành từ mười đến hai mươi phút mỗi ngày, bạn có thể hình thành thói quen đọc và khám phá nhiều chủ đề mới.', 'danhmuc' => 'doi-song', 'ngaydang' => '2026-07-20', 'trang_thai' => 'published'],
            ['tieude' => 'Công nghệ hỗ trợ luyện tập thể thao', 'slug' => 'cong-nghe-ho-tro-luyen-tap-the-thao', 'tomtat' => 'Ứng dụng theo dõi sức khỏe giúp người tập duy trì mục tiêu.', 'noidung' => 'Đồng hồ thông minh và ứng dụng di động có thể theo dõi bước chân, nhịp tim và tiến độ tập luyện để đưa ra gợi ý phù hợp.', 'danhmuc' => 'the-thao', 'ngaydang' => '2026-07-23', 'trang_thai' => 'draft'],
            ['tieude' => 'Ngày hội sáng tạo của sinh viên', 'slug' => 'ngay-hoi-sang-tao-cua-sinh-vien', 'tomtat' => 'Nhiều ý tưởng khởi nghiệp và sản phẩm công nghệ được giới thiệu.', 'noidung' => 'Ngày hội là dịp để sinh viên trình bày sản phẩm, trao đổi với doanh nghiệp và kết nối cùng cộng đồng yêu công nghệ.', 'danhmuc' => 'giao-duc', 'ngaydang' => '2026-07-28', 'trang_thai' => 'published'],
        ];

        foreach ($posts as $post) {
            $categorySlug = $post['danhmuc'];
            unset($post['danhmuc']);
            $post['danhmuc_id'] = $categories[$categorySlug];
            TinTuc::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
