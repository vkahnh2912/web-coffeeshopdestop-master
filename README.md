# 22COFFEE — Website Quản Lý & Đặt Đồ Uống Trực Tuyến

Hệ thống website thương mại điện tử và quản trị quán cà phê **22COFFEE** (40 Lê Trực, Yên Bái), được xây dựng bằng **PHP 8 + MySQL (MariaDB)** với thiết kế đồng bộ, hiện đại, tối ưu cho cả máy tính và điện thoại.

---

## Tính năng nổi bật

### Phía khách hàng
- **Trang chủ Flagship (`index.php`)**:
  - Hero giới thiệu không gian 3 tầng & số liệu live từ database.
  - Danh mục đồ uống 3×2 cân đối, khu vực **Bộ sưu tập Signature**, **tab chuyển danh mục thực đơn** ngay trên trang chủ.
  - Khu vực Không gian 3 tầng (*Bar • Workspace • Lounge*), quy trình rang mộc 4 bước, 3 gói Combo/Ưu đãi.
  - **Carousel đánh giá khách hàng** trượt mượt bằng nút `‹` / `›`, rê chuột hoặc kéo thả/vuốt cảm ứng.
- **Thực đơn đầy đủ (`menu.php`)**: 6 danh mục với **24 món đồ uống & bánh**, tìm kiếm rộng, lọc theo danh mục, sắp xếp bán chạy / giá / mới nhất.
- **Chi tiết sản phẩm (`product.php`)**: Chọn **Size S/M/L**, mức đường, đá/nóng và **Topping** (Trân châu đen, Kem muối mặn, Thạch cà phê, Kem phô mai) — **giá tự tính trực tiếp**, xem & gửi đánh giá khách hàng.
- **Combo & Đặt bàn nhóm (`combo.php`)**: Đặt trực tiếp *Combo Sáng Tỉnh Táo*, *Bộ Đôi Signature 22* hoặc gửi lịch đặt bàn hội nhóm/workshop (giảm 15%) lưu vào database.
- **Giỏ hàng & Mã giảm giá (`cart.php`)**: Cập nhật số lượng, xóa món, tính phí vận chuyển tự động (miễn phí đơn từ 100.000đ) và áp dụng **Voucher** (`22NEW10`, `COMBO20`, `FREESHIP`).
- **Thanh toán (`checkout.php`)**:
  - Chọn địa chỉ liên hoàn **Tỉnh/TP → Quận/Huyện → Phường/Xã** + tùy chọn **Nhận tại quầy**.
  - Kiểm tra chặt chẽ **số điện thoại Việt Nam 10 chữ số**.
  - Hỗ trợ **COD** và **VietQR động** (tự điền đúng tổng tiền & nội dung chuyển khoản, nhấn vào mã để phóng to/tải ảnh/copy nội dung).
- **Tài khoản & Lịch sử đơn hàng (`sign.php`, `profile.php`, `orders.php`, `change-password.php`)**: Đăng nhập/đăng ký, đổi ảnh đại diện, đổi mật khẩu, theo dõi tiến độ đơn hàng (`Chờ xác nhận → Đang pha chế → Đang giao → Hoàn thành`).
- **Về chúng tôi (`about.php`) & Liên hệ (`contact.php`)**: Câu chuyện thương hiệu, timeline 2022–2026, nguyên liệu chọn lọc, đội ngũ, gallery ảnh và **bản đồ Google Maps nhúng trực tiếp** vị trí quán tại `40 Lê Trực, Yên Bái`.
- **Trang `404.php` riêng** & thẻ SEO / OpenGraph đầy đủ.

### Phía Quản trị Admin (`admin.php` — 9 tab)
1. **Tổng quan**: 4 KPI chính, biểu đồ **Chart.js** doanh thu 7 ngày & tỷ lệ trạng thái đơn hàng, top món bán chạy.
2. **Đơn hàng**: Lọc theo trạng thái, xem chi tiết/ảnh chuyển khoản, cập nhật trạng thái, xóa, xuất CSV và **in hóa đơn / phiếu pha chế** (`print_order.php`).
3. **Sản phẩm**: Thêm / sửa / ẩn hiện / xóa món, upload ảnh có kiểm tra MIME.
4. **Danh mục**: Thêm / sửa / xóa danh mục đồ uống.
5. **Mã giảm giá**: Tạo / bật / tắt / xóa voucher (`percent`, `fixed`, `freeship`) và theo dõi lượt dùng.
6. **Đặt bàn nhóm**: Duyệt lịch giữ bàn từ `combo.php` (`Chờ xác nhận → Đã giữ bàn → Hoàn thành / Đã hủy`).
7. **Liên hệ**: Quản lý tin nhắn khách gửi, đổi trạng thái xử lý, xuất CSV.
8. **Đánh giá**: Ẩn / hiện / xóa nhận xét khách hàng.
9. **Tài khoản**: Xem khách hàng, phân quyền Admin / Nhân viên / Khách và khóa/mở tài khoản (dành cho Admin).

---

## Cải tiến kỹ thuật & tối ưu
- **Thiết kế đồng bộ 100%** bảng màu thương hiệu (`#FFFCF4`, `#2E2100`, `#B08A22`, `#B87333`) với bộ font đứng sắc nét **Be Vietnam Pro + Sen** và logo SVG `22`.
- **Tối ưu ảnh nặng**: Nén toàn bộ ảnh sản phẩm & không gian từ **24.21 MB xuống ~2.11 MB (giảm 91.3%)**, load nhanh cả trên 4G/mobile.
- **Bảo mật**: Prepared Statements (`mysqli`), CSRF token cho form POST, kiểm tra MIME file upload, `htmlspecialchars` chống XSS, `password_hash` / `password_verify` (tương thích ngược & tự nâng cấp hash SHA-1 cũ khi đăng nhập).
- **Responsive Mobile**: Header gọn không rớt dòng, 2 nút Hero nằm ngang trên màn hình đầu, danh mục 2×3 gọn đẹp, tab menu vuốt ngang.

---

## Công nghệ sử dụng
- **Backend**: PHP 8.2, MySQL / MariaDB (`mysqli` Prepared Statements)
- **Frontend**: HTML5, CSS3 (design tokens riêng trong `assets/css/`), Vanilla JavaScript
- **Thư viện / Dịch vụ**: Font Awesome 6.5, Google Fonts (*Be Vietnam Pro*, *Sen*), Chart.js 4.4, VietQR

---

## Cấu trúc thư mục chính
```text
web-coffeeshopdestop-master/
├── assets/
│   ├── css/                  # theme.css, auth.css, admin.css
│   ├── img/gen/              # Ảnh studio đã tối ưu dung lượng
│   └── js/                   # app.js, vn-addresses.js
├── coffeeshopdestop-master/
│   ├── assets/img/           # Ảnh sản phẩm, không gian, QR fallback (ma.jpg)
│   ├── config/               # Cấu hình legacy
│   └── mysql/                # coffee_db.sql (bản dump đầy đủ mới nhất)
├── includes/                 # bootstrap.php, header.php, footer.php
├── index.php                 # Trang chủ
├── menu.php                  # Thực đơn & tìm kiếm/lọc
├── product.php               # Chi tiết món + chọn size/topping
├── combo.php                 # Combo & đặt bàn hội nhóm
├── about.php                 # Về chúng tôi
├── contact.php               # Liên hệ & Google Maps
├── cart.php                  # Giỏ hàng & mã giảm giá
├── checkout.php              # Thanh toán (COD / VietQR động)
├── orders.php                # Lịch sử đơn hàng của khách
├── sign.php                  # Đăng nhập / Đăng ký
├── profile.php               # Hồ sơ cá nhân
├── change-password.php       # Đổi mật khẩu
├── admin.php                 # Trang quản trị 9 tab
├── print_order.php           # Phiếu pha chế / hóa đơn in nhiệt
└── 404.php                   # Trang báo lỗi 404
```

---

## Hướng dẫn cài đặt local (XAMPP)

1. **Sao chép dự án** vào thư mục `htdocs` của XAMPP:
   ```text
   C:\xampp\htdocs\web-coffeeshopdestop-master
   ```
2. **Khởi động Apache và MySQL** trong XAMPP Control Panel.
3. **Import cơ sở dữ liệu**:
   - Mở `http://localhost/phpmyadmin`
   - Tạo database mới tên **`coffee_db`** (collation `utf8mb4_general_ci`)
   - Import file **`coffeeshopdestop-master/mysql/coffee_db.sql`**
4. **Cấu hình kết nối (nếu máy có mật khẩu MySQL)** trong `includes/bootstrap.php`:
   ```php
   const DB_HOST = 'localhost';
   const DB_USER = 'root';
   const DB_PASS = '';
   const DB_NAME = 'coffee_db';
   ```
5. **Truy cập website**:
   - Trang chủ: `http://localhost/web-coffeeshopdestop-master/`
   - Đăng nhập: `http://localhost/web-coffeeshopdestop-master/sign.php`
   - Quản trị: `http://localhost/web-coffeeshopdestop-master/admin.php`

### Tài khoản mẫu (nên đổi mật khẩu khi đưa lên hosting thật)
| Vai trò | Tên đăng nhập | Mật khẩu |
|---|---|---|
| Admin | `admin` | `123` |
| Nhân viên | `nv1` | `123` |
| Khách hàng | `user1` | `123` |

---

## Tác giả
Thiết kế & phát triển bởi **Vũ Trọng Khánh** — **22COFFEE (40 Lê Trực, Yên Bái)**.
