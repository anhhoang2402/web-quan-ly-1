# Cơ sở dữ liệu — ý nghĩa nghiệp vụ và ràng buộc

File SQL gốc: `database/quan_ly_ban_hang.sql` (trong thư mục cha của `giai-thich-du-an`).

---

## 1. Tên database

- **`quan_ly_ban_hang`**: một database chứa toàn bộ bảng phục vụ nghiệp vụ bán hàng.

---

## 2. Thứ tự tạo / xóa bảng

Script **DROP** theo thứ tự: `order_details` → `orders` → `products` → `categories` → `users`.

**Lý do nghiệp vụ / kỹ thuật:** bảng con (có khóa ngoại trỏ tới bảng cha) phải xóa **trước** để không vi phạm FK khi làm lại từ đầu.

---

## 3. Từng bảng và vai trò nghiệp vụ

### 3.1. `users` — người dùng hệ thống (ở demo: quản trị)

| Cột | Ý nghĩa |
|-----|---------|
| `id` | Định danh duy nhất. |
| `username` | Tên đăng nhập (duy nhất). |
| `password_hash` | Mật khẩu đã băm (**không** lưu mật khẩu thô). |
| `full_name` | Tên hiển thị. |
| `created_at` | Thời điểm tạo tài khoản. |

**Nghiệp vụ:** chỉ dùng cho **đăng nhập quản trị** trong phiên bản hiện tại. Bảng có thể mở rộng thêm vai trò (admin / nhân viên) sau này.

---

### 3.2. `categories` — danh mục sản phẩm

| Cột | Ý nghĩa |
|-----|---------|
| `id` | Khóa chính. |
| `name` | Tên danh mục (VD: Điện tử). |
| `description` | Mô tả ngắn. |

**Nghiệp vụ:** nhóm sản phẩm để dễ tìm và (trong code) gợi ý ảnh minh họa theo loại.

**FK:** `products.category_id` → `categories.id`  
- `ON DELETE RESTRICT`: không cho xóa danh mục nếu còn sản phẩm thuộc danh mục đó — tránh “mồ côi” dữ liệu.

---

### 3.3. `products` — sản phẩm / tồn kho

| Cột | Ý nghĩa |
|-----|---------|
| `category_id` | Thuộc danh mục nào. |
| `name`, `description` | Thông tin trưng bày. |
| `price` | **Giá bán hiện tại** (có thể đổi theo thời gian). |
| `stock` | **Tồn kho** — số có thể bán. |
| `image` | Đường dẫn ảnh (upload) hoặc URL; có thể `NULL`. |

**Nghiệp vụ lõi:**  
- Mọi thao tác “bán” hợp lệ phải làm `stock` **giảm** tương ứng.  
- Giá trên **đơn cũ** không được phụ thuộc vào việc sau này admin đổi `price` — vì vậy có bảng `order_details.unit_price`.

---

### 3.4. `orders` — đơn hàng (cấp “phiếu bán”)

| Cột | Ý nghĩa |
|-----|---------|
| `user_id` | Có thể `NULL` nếu khách không đăng nhập (demo: thường để null). |
| `customer_name`, `customer_phone`, `customer_address` | Thông tin giao hàng do khách nhập lúc checkout. |
| `total_amount` | Tổng tiền đơn. |
| `status` | Trạng thái (`completed` trong demo). |
| `created_at` | Thời điểm tạo đơn. |

**Nghiệp vụ:** một đơn là **một giao dịch bán** với một tổng tiền và một bộ thông tin giao hàng.

**FK:** `user_id` → `users.id`, `ON DELETE SET NULL`: nếu (lý thuyết) xóa user, đơn vẫn giữ nhưng mất liên kết người tạo — phù hợp lưu lịch sử.

---

### 3.5. `order_details` — chi tiết đơn (từng dòng hàng)

| Cột | Ý nghĩa |
|-----|---------|
| `order_id` | Thuộc đơn nào. |
| `product_id` | Sản phẩm nào. |
| `quantity` | Số lượng mua. |
| `unit_price` | **Đơn giá tại thời điểm đặt hàng** (snapshot). |

**Nghiệp vụ:** một đơn có **nhiều dòng**; mỗi dòng là một SKU (sản phẩm) với SL và giá cố định trên đơn.

**FK:**  
- `order_id` → `orders.id`, **`ON DELETE CASCADE`**: xóa đơn thì xóa luôn chi tiết (thường dùng khi admin “hủy đơn và xóa dữ liệu” — cần cân nhắc nghiệp vụ thực tế).  
- `product_id` → `products.id`, **`ON DELETE RESTRICT`**: không cho xóa sản phẩm nếu đã có trong chi tiết đơn — **bảo vệ lịch sử**.

---

## 4. Quan hệ tổng quát (mô tả bằng lời)

- Một **category** có nhiều **products**.  
- Một **order** có nhiều **order_details**.  
- Mỗi **order_detail** trỏ tới một **product**.  
- **orders** có thể liên kết **user** (tuỳ chọn).

---

## 5. Liên hệ với code xử lý nghiệp vụ

| Thao tác nghiệp vụ | Bảng / cột chịu ảnh hưởng |
|---------------------|---------------------------|
| Thêm giỏ / xem giỏ | Chủ yếu **session**; đọc `products` để biết giá & tồn. |
| Checkout thành công | INSERT `orders`, INSERT nhiều `order_details`, UPDATE `products.stock`. |
| Thống kê | Đọc `orders` (lọc `status`, SUM `total_amount`). |
| Xóa sản phẩm | Kiểm tra `order_details` trước; FK `RESTRICT` cũng bảo vệ. |

---

Quay lại [README.md](./README.md) hoặc chuyển sang [CAC-FILE-VA-DOAN-CODE-CHINH.md](./CAC-FILE-VA-DOAN-CODE-CHINH.md).
