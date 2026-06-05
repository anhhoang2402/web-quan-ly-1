# Các file và đoạn code chính — lần theo từng phần

Đường dẫn trong tài liệu là **tương đối thư mục gốc dự án** (`duan1/`), không nằm trong `giai-thich-du-an/`.

---

## 1. Điểm vào và hạ tầng dùng chung

### `config/db.php`

- Tạo biến **`$pdo`** (PDO MySQL).  
- Bật exception, fetch mặc định dạng mảng kết hợp, tắt emulate prepares (hướng tới prepared statement “đúng nghĩa”).  
- **Nghiệp vụ:** mọi truy vấn CSDL đi qua một kết nối cấu hình tập trung — sửa host/user/pass một chỗ.

### `includes/bootstrap.php`

- `session_start()` nếu session chưa chạy.  
- `require` `config/db.php` và `includes/product_image.php`.

**Luồng:** hầu hết trang public đều `require_once` file này **đầu tiên** để có `$pdo` + session + hàm ảnh.

### `includes/auth.php`

- `is_admin_logged_in()`: kiểm tra `$_SESSION['admin_id']`.  
- `require_admin()`: nếu chưa đăng nhập thì chuyển hướng `login.php`.

**Nghiệp vụ:** phân tách **khách** vs **quản trị** ở mức tối thiểu.

### `includes/product_image.php`

- Hàm `product_image_url($stored, $productId, $categoryId)`:  
  - Có file/URL hợp lệ trong DB → dùng.  
  - Không → ảnh mẫu Unsplash theo danh mục / id (chỉ phục vụ **hiển thị**, không thay đổi nghiệp vụ bán hàng).

### `includes/header.php` / `includes/footer.php`

- Khung HTML, Bootstrap 5, `assets/css/theme.css`, navbar.  
- **Không** chứa logic nghiệp vụ lõi; chỉ hiển thị.

---

## 2. Trang công khai (khách)

### `index.php`

- Truy vấn một số sản phẩm nổi bật (`LIMIT 8`).  
- Hiển thị thẻ sản phẩm + form POST tới `cart_add.php`.  
- **Nghiệp vụ:** giới thiệu cửa hàng và đưa khách nhanh tới hành động “Thêm giỏ”.

### `products.php`

- Đọc toàn bộ sản phẩm + tên danh mục.  
- **Admin:** bảng quản trị + nút sửa/xóa/thêm.  
- **Khách / chưa đăng nhập admin:** vẫn thấy **lưới sản phẩm** để mua.  
- Thông báo lỗi khi xóa SP đã có trong đơn (`?err=ordered`).  

**Nghiệp vụ:** một trang vừa **showroom** vừa **back-office** tối giản.

### `cart_add.php`

- Chỉ xử lý POST: nhận `product_id`, `qty`.  
- Kiểm tra tồn tại SP, cộng dồn giỏ, không vượt `stock`.  
- Redirect `cart.php`.

### `cart.php`

- GET: đọc session giỏ, join `products` để lấy giá/tên/tồn, **chuẩn hóa** số lượng theo tồn thực tế, tính tổng tiền.  
- POST: cập nhật số lượng hoặc xóa một `product_id` khỏi giỏ.  

**Nghiệp vụ:** đây là “phiếu tạm tính” trước khi thành đơn chính thức.

### `checkout.php` (**quan trọng**)

- Bước 1 (mọi request): từ session giỏ, dựng mảng `$lines` + `$total` (đọc giá/tồn từ `products`).  
- Bước 2 (POST): validate họ tên / SĐT / địa chỉ → `beginTransaction` →  
  - `SELECT stock ... FOR UPDATE` từng SP trong giỏ;  
  - `INSERT orders`;  
  - lặp: `INSERT order_details`, `UPDATE products SET stock = stock - ?`;  
  - `commit`; xóa giỏ; redirect.  
- Lỗi: `rollBack` + hiển thị `$error`.

**Nghiệp vụ:** đảm bảo tính **toàn vẹn** đơn hàng và kho — xem chi tiết trong `NGHIEP-VU-VA-LUONG-XU-LY.md`.

### `orders.php` / `order_view.php`

- Liệt kê đơn; xem chi tiết dòng hàng + tổng.  
- **Nghiệp vụ:** theo dõi sau mua; `order_view` join `products` để lấy tên (và ảnh hiển thị).

---

## 3. Quản trị

### `login.php` / `logout.php`

- Xác thực username/password; set / hủy session admin.

### `product_form.php`

- GET `id` (tuỳ chọn): sửa; không có: thêm.  
- Form POST tới `product_save.php`, có `enctype` multipart cho file.

### `product_save.php`

- POST: validate → INSERT hoặc UPDATE `products`.  
- Upload: kiểm tra MIME, tên file ngẫu nhiên, lưu `uploads/`, ghi đường dẫn vào `image`.  
- **Nghiệp vụ:** ảnh là thuộc tính của sản phẩm, không ảnh hưởng đơn cũ (đơn cũ dùng snapshot giá trong `order_details`, không lưu URL ảnh trên đơn trong bản demo này).

### `product_delete.php`

- POST `id`: kiểm tra không có `order_details` → xóa file ảnh (nếu có) → `DELETE products`.

### `dashboard.php`

- `require_admin()`.  
- SQL: `SUM(total_amount)`, `COUNT(*)` với `status = 'completed'`.

---

## 4. Tài nguyên tĩnh

### `assets/css/theme.css`

- Giao diện: màu, thẻ sản phẩm, navbar, v.v.  
- Không ảnh hưởng nghiệp vụ CSDL.

### `database/quan_ly_ban_hang.sql`

- Định nghĩa schema + dữ liệu mẫu + user admin mặc định.

---

## 5. Bảng “file → trách nhiệm” nhanh

| File | Trách nhiệm chính |
|------|-------------------|
| `bootstrap.php` | Session + PDO + helper ảnh |
| `auth.php` | Kiểm tra admin |
| `index.php` | Trang chủ + SP nổi bật |
| `products.php` | Danh sách / lưới + điều hướng CRUD |
| `cart_add.php` | Thêm vào session giỏ |
| `cart.php` | Xem / sửa / xóa giỏ |
| `checkout.php` | Tạo đơn + chi tiết + trừ kho (transaction) |
| `orders.php` | Danh sách đơn |
| `order_view.php` | Chi tiết đơn |
| `login.php` / `logout.php` | Phiên admin |
| `product_form.php` | Form thêm/sửa |
| `product_save.php` | Lưu CSDL + upload |
| `product_delete.php` | Xóa có kiểm tra đơn |

---

Tiếp theo: [KY-THUAT-BO-SUNG.md](./KY-THUAT-BO-SUNG.md) (PDO, bảo mật cơ bản, hạn chế demo).
