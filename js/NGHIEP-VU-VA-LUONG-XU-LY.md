# Nghiệp vụ và luồng xử lý (trọng tâm)

Tài liệu này trả lời câu hỏi: **Hệ thống phục vụ ai, làm gì, theo quy tắc nào?** — trước khi đi sâu từng dòng code.

---

## 1. Mục tiêu nghiệp vụ tổng quát

Đây là website **bán lẻ đơn giản**:

- **Khách** (không cần tài khoản) xem sản phẩm, bỏ **giỏ hàng**, nhập thông tin giao hàng và **thanh toán** (ở demo này thanh toán được hiểu là **xác nhận đặt hàng** — không tích hợp cổng thẻ/Ví).  
- **Quản trị** đăng nhập để **thêm / sửa / xóa sản phẩm**, upload ảnh, và xem **thống kê doanh thu / số đơn**.

Không có đăng ký khách hàng: mọi người đều xem và mua như khách vãng lai; chỉ có tài khoản **admin** trong bảng `users`.

---

## 2. Các “tác nhân” (actor)

| Tác nhân | Mô tả trong dự án |
|----------|-------------------|
| **Khách** | Truy cập công khai. Session lưu giỏ hàng (`$_SESSION['cart']`). |
| **Quản trị** | Sau khi đăng nhập, `$_SESSION['admin_id']` được set. Được phép CRUD sản phẩm, xem dashboard. |

Hai vai trò **độc lập về quyền**: khách không cần đăng nhập vẫn mua được; admin đăng nhập để quản lý kho và số liệu.

---

## 3. Luồng nghiệp vụ khách (mua hàng)

### 3.1. Xem và chọn sản phẩm

1. Vào **Trang chủ** (`index.php`) hoặc **Sản phẩm** (`products.php`).  
2. Hệ thống đọc bảng `products` kèm `categories` để hiển thị tên danh mục, giá, tồn kho.  
3. **Nghiệp vụ:** chỉ nên cho phép đặt số lượng **không vượt tồn kho** (`stock`). Trên giao diện, nút “Thêm giỏ” bị vô hiệu khi `stock = 0`.

### 3.2. Giỏ hàng (session)

1. Khi khách bấm thêm giỏ, request POST tới `cart_add.php`.  
2. **Nghiệp vụ:**  
   - Kiểm tra sản phẩm tồn tại.  
   - Cộng dồn số lượng trong giỏ nếu đã có cùng `product_id`.  
   - **Không** cho tổng số lượng trong giỏ vượt quá `stock` (code sẽ “cắt” về mức tối đa cho phép).

3. Cấu trúc nghiệp vụ trong session (khái niệm):

   - `$_SESSION['cart']` là mảng kiểu: `[id_sản_phẩm => số_lượng, ...]`.

4. Trang **Giỏ hàng** (`cart.php`):  
   - Hiển thị từng dòng: tên, đơn giá, số lượng, thành tiền.  
   - **Đồng bộ lại với CSDL:** mỗi lần tải trang, số lượng trong giỏ được so với `stock` thực tế (tránh trường hợp admin vừa giảm kho sau khi khách đã thêm giỏ).  
   - Khách có thể **cập nhật số lượng** hoặc **xóa dòng**.

**Vì sao dùng session mà không lưu giỏ vào MySQL?**  
- Đơn giản cho bài học / demo: không cần bảng `cart` và không cần định danh khách.  
- Hạn chế: đổi trình duyệt / xóa cookie session thì giỏ mất.

### 3.3. Thanh toán (tạo đơn) — **lõi nghiệp vụ**

File: `checkout.php`.

**Ý nghĩa nghiệp vụ:** một lần khách “Thanh toán” thành công phải đảm bảo **đồng thời**:

1. Có **một bản ghi đơn** (`orders`): ai mua, giao đến đâu, tổng tiền, trạng thái.  
2. Có **nhiều bản ghi chi tiết** (`order_details`): từng sản phẩm, số lượng, **đơn giá tại thời điểm mua**.  
3. **Tồn kho** (`products.stock`) phải **giảm** đúng theo số lượng đã bán.

**Quy tắc nghiệp vụ quan trọng:**

- **Đơn giá lưu trong `order_details` (`unit_price`):**  
  Giá sản phẩm có thể đổi sau này; đơn hàng cũ vẫn phải phản ánh **giá lúc mua**. Vì vậy không chỉ lưu `product_id`, mà còn lưu snapshot `unit_price`.

- **Tổng tiền đơn (`orders.total_amount`):**  
  Là tổng các dòng (số lượng × đơn giá). Trong code hiện tại, tổng được tính lại từ giỏ trước khi ghi — **nghiệp vụ thực tế** thường kiểm tra lại tổng với tổng chi tiết để chống sai lệch (có thể bổ sung sau).

**Xử lý đồng thời (hai khách mua cùng lúc):**

- Dùng **transaction** MySQL: `BEGIN` → thao tác → `COMMIT` hoặc `ROLLBACK`.  
- Trước khi trừ kho, dùng `SELECT ... FOR UPDATE` trên từng dòng `products` liên quan để **khóa hàng** trong transaction, tránh hai request cùng “đọc tồn 1” rồi cả hai đều bán thành công (bán âm kho).

**Nếu một bước lỗi:** toàn bộ transaction **hoàn tác** — không có đơn “nửa vời”, không trừ kho lệch.

**Sau khi thành công:**  
- Xóa giỏ session (`$_SESSION['cart'] = []`).  
- Chuyển hướng tới danh sách đơn với thông báo thành công.

### 3.4. Theo dõi đơn

- `orders.php`: danh sách đơn (demo liệt kê tối đa 100 đơn).  
- `order_view.php`: chi tiết từng dòng sản phẩm trong đơn.

**Lưu ý nghiệp vụ thực tế:** hiện tại mọi người đều xem được danh sách đơn — phù hợp **demo**; production cần **phân quyền** (khách chỉ xem đơn của mình qua mã tra cứu / đăng nhập).

---

## 4. Luồng nghiệp vụ quản trị

### 4.1. Đăng nhập / đăng xuất

- `login.php`: kiểm tra `users.username` + `password_verify` với `password_hash` trong CSDL.  
- `logout.php`: hủy session.

### 4.2. CRUD sản phẩm

- Danh sách + thao tác: `products.php`, `product_form.php`.  
- Lưu: `product_save.php` (INSERT/UPDATE).  
- Xóa: `product_delete.php`.

**Nghiệp vụ xóa:**  
Nếu sản phẩm đã xuất hiện trong `order_details`, **không cho xóa** (tránh mất lịch sử đơn hàng / vi phạm khóa ngoại `RESTRICT`). Code chuyển hướng về danh sách kèm thông báo lỗi.

### 4.3. Upload ảnh

- Ảnh lưu dưới thư mục `uploads/`, đường dẫn tương đối (ví dụ `uploads/tenfile.jpg`) ghi vào cột `products.image`.  
- **Nghiệp vụ:** ảnh minh họa khi chưa có file — xử lý hiển thị bằng `product_image_url()` trong `includes/product_image.php` (URL ngoài hoặc ảnh mẫu).

### 4.4. Thống kê

- `dashboard.php`: tổng doanh thu và số đơn có `status = 'completed'`.

Trong demo, đơn mới tạo luôn là `completed`. Thực tế có thể mở rộng: `pending`, `cancelled`, hoàn tiền, v.v.

---

## 5. Sơ đồ luồng (tóm tắt)

```
Khách:  Trang chủ / Sản phẩm → Thêm giỏ (cart_add) → Giỏ (cart) → Thanh toán (checkout)
                ↓ POST transaction: orders + order_details + trừ stock
                → Đơn hàng (orders / order_view)

Admin:  Login → CRUD sản phẩm + upload → Dashboard thống kê
```

---

## 6. Bảng tổng hợp “quy tắc nghiệp vụ ↔ nơi xử lý trong code”

| Quy tắc | File / vị trí gần đúng |
|--------|-------------------------|
| Không bán quá tồn kho | `cart_add.php`, `cart.php` (đồng bộ), `checkout.php` (FOR UPDATE + kiểm tra) |
| Đơn + chi tiết + kho cùng lúc hoặc không có gì | `checkout.php` — `beginTransaction` / `commit` / `rollBack` |
| Giá trên đơn là giá lúc mua | `order_details.unit_price` khi INSERT |
| Không xóa SP đã có trong đơn | `product_delete.php` |
| Chỉ admin sửa/xóa SP | `includes/auth.php` — `require_admin()` trên form/lưu/xóa |

---

Phần tiếp theo: đọc [CO-SO-DU-LIEU.md](./CO-SO-DU-LIEU.md) để hiểu **bảng nào phục vụ quy tắc nào**, rồi [CAC-FILE-VA-DOAN-CODE-CHINH.md](./CAC-FILE-VA-DOAN-CODE-CHINH.md) để lần theo **từng file PHP**.
