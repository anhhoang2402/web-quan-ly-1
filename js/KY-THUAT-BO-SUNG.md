# Kỹ thuật bổ sung — liên quan nghiệp vụ & triển khai

Tài liệu này giải thích **cách** code thực hiện các quy tắc nghiệp vụ và những **hạn chế** khi đưa lên production.

---

## 1. PDO và prepared statement

**Mục đích:** giảm rủi ro **SQL Injection** khi ghép chuỗi SQL với dữ liệu người dùng.

**Cách dùng trong dự án:** các câu có tham số (id, username, …) đều dùng dạng:

```sql
SELECT ... WHERE id = ?
```

và `$stmt->execute([$id])`.

**Lưu ý:** prepared statement bảo vệ khi **tham số hóa** đúng; không tự thay thế mọi rủi ro (VD: logic nghiệp vụ sai vẫn sai).

---

## 2. Session và giỏ hàng

- Session lưu trên server (cookie `PHPSESSID` trên trình duyệt).  
- Giỏ chỉ là mảng `product_id => qty` — **nhẹ** nhưng **không có lịch sử giỏ** trên DB.

**Hạn chế nghiệp vụ:** không có “giỏ đa thiết bị”, không phân tích abandoned cart trừ khi tự mở rộng.

---

## 3. Transaction và InnoDB

**Điều kiện:** engine InnoDB (trong script SQL đã dùng `ENGINE=InnoDB`).

**Trong `checkout.php`:**

1. `beginTransaction()` mở giao dịch.  
2. Mọi `INSERT`/`UPDATE` trong cùng giao dịch nhìn thấy snapshot nhất quán.  
3. `commit()` cố định thay đổi; `rollBack()` khi lỗi.

**FOR UPDATE:** khóa dòng `products` đang bán trong transaction để tránh race condition trừ kho.

---

## 4. Upload ảnh sản phẩm

- Chỉ chấp nhận một số MIME (jpeg, png, webp, gif).  
- Tên file random để tránh ghi đè và hạn chế đoán tên file.  
- Loại bỏ `..` trong đường dẫn khi kiểm tra file local trong `product_image_url()`.

**Production nên thêm:** giới hạn kích thước file, quét virus, lưu object storage, v.v.

---

## 5. Mật khẩu admin

- Lưu `password_hash` (bcrypt).  
- Đăng nhập dùng `password_verify`.

**Không** commit mật khẩu thật vào git; file SQL mẫu chỉ phục vụ môi trường học tập.

---

## 6. Phân quyền và dữ liệu nhạy cảm

**Demo hiện tại:**

- Ai cũng xem được danh sách đơn (`orders.php`) — **không** phù hợp cửa hàng thật có dữ liệu khách.  
- Không có CSRF token trên form — với ứng dụng nội bộ / bài tập có thể chấp nhận; production nên thêm.

---

## 7. Giao diện (Bootstrap + `theme.css`)

- Bootstrap 5 CDN: layout, form, table.  
- `theme.css`: thương hiệu màu, thẻ sản phẩm, navbar.

Không tác động tới luồng nghiệp vụ CSDL.

---

## 8. Gợ ý mở rộng nghiệp vụ (ngoài phạm vi code hiện tại)

| Ý tưởng | Ghi chú |
|---------|---------|
| Đăng nhập khách | Bảng `customers`, liên kết `orders.customer_id` |
| Trạng thái đơn đầy đủ | `pending` → `paid` → `shipping` → `completed` |
| Thanh toán online | Tích hợp cổng; webhook xác nhận rồi mới trừ kho |
| Mã giảm giá | Bảng `coupons`, validate trước khi `commit` |
| Hoàn kho khi hủy đơn | Transaction ngược: hoàn `stock`, đổi `status` |

---

[← Về mục lục](./README.md)
