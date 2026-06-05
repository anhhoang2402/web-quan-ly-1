# Tài liệu giải thích dự án — Quản lý bán hàng (PHP & MySQL)

Thư mục này **không chứa code chạy**; chỉ chứa **tài liệu tiếng Việt** giúp bạn đọc hiểu toàn bộ dự án từ **nghiệp vụ** đến **kỹ thuật**.

## Đọc theo thứ tự gợi ý

| Thứ tự | File | Nội dung chính |
|--------|------|----------------|
| 1 | [NGHIEP-VU-VA-LUONG-XU-LY.md](./NGHIEP-VU-VA-LUONG-XU-LY.md) | **Quan trọng nhất:** vai trò người dùng, luồng mua hàng, luồng quản trị, quy tắc tồn kho, thanh toán, transaction |
| 2 | [CO-SO-DU-LIEU.md](./CO-SO-DU-LIEU.md) | Bảng, khóa, quan hệ, vì sao thiết kế như vậy cho nghiệp vụ |
| 3 | [CAC-FILE-VA-DOAN-CODE-CHINH.md](./CAC-FILE-VA-DOAN-CODE-CHINH.md) | Từng file `.php`, file cấu hình, SQL — chức năng và điểm cần chú ý |
| 4 | [KY-THUAT-BO-SUNG.md](./KY-THUAT-BO-SUNG.md) | PDO, session, upload ảnh, giao diện, bảo mật cơ bản |

## Cấu trúc code thực tế (tham chiếu)

Toàn bộ mã nguồn nằm ở thư mục **cha** của thư mục này (`duan1/`), gồm:

- `config/db.php` — kết nối CSDL  
- `includes/` — bootstrap session, PDO, auth, header/footer, ảnh sản phẩm  
- `assets/css/theme.css` — giao diện tùy chỉnh  
- `database/quan_ly_ban_hang.sql` — script tạo DB  
- Các trang: `index.php`, `products.php`, `cart.php`, `checkout.php`, …

Khi đọc tài liệu, mở song song file PHP tương ứng trong IDE để đối chiếu.

## Ai nên đọc tài liệu này

- Sinh viên / người mới cần **hiểu nghiệp vụ bán hàng** được mô hình hóa trong code.  
- Người cần **bảo trì** hoặc **mở rộng** (thêm đăng nhập khách, mã giảm giá, v.v.).

---

*Tài liệu mô tả đúng trạng thái dự án tại thời điểm tạo; nếu code thay đổi, cần cập nhật lại các file `.md` cho khớp.*
