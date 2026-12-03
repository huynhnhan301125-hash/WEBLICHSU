# Sử Việt Ra Trường — Website Học Lịch Sử Tích Hợp Video & Trắc Nghiệm

Đồ án tốt nghiệp / Chuyên ngành Công nghệ Thông tin: **Xây dựng Website học Lịch sử tích hợp Video bài giảng và Trắc nghiệm đánh giá kiến thức**.
Xây dựng trên nền tảng **PHP thuần (Kiến trúc MVC) & Cơ sở dữ liệu MySQL**.

---

## 📁 Cấu trúc Thư mục Chuẩn MVC (Theo Nghiệp Vụ Đồ Án)

```
su_viet_php/
├── docs/                       # Tài liệu đồ án, sơ đồ usecase, ERD v3
│   └── README.md
├── database/                   # Cơ sở dữ liệu MySQL
│   ├── schema.sql              # Lệnh tạo 10 bảng theo sơ đồ ERD v3
│   ├── seed.sql                # Dữ liệu mẫu (admin, học viên, lộ trình, bài học, câu hỏi)
│   └── sample-import.sql       # File mẫu test chức năng nhập câu hỏi từ SQL (UC-ADM-11)
├── app/                        # Ứng dụng trung tâm (KHÔNG cho phép truy cập trực tiếp từ web)
│   ├── config/
│   │   ├── config.php          # Cấu hình kết nối PDO & URL (đã được đưa vào .gitignore)
│   │   └── config.example.php  # File cấu hình mẫu
│   ├── core/                   # Các lớp cốt lõi
│   │   ├── Database.php        # Kết nối PDO Singleton duy nhất
│   │   ├── Router.php          # Điều hướng URL đẹp sang Controller
│   │   ├── Controller.php      # Lớp cơ sở (render view, redirect, json)
│   │   └── Auth.php            # Xử lý phiên đăng nhập & phân quyền (Admin / Học viên)
│   ├── models/                 # Lớp tương tác cơ sở dữ liệu (khớp 100% ERD v3)
│   │   ├── TaiKhoan.php
│   │   ├── LoTrinh.php
│   │   ├── BaiHoc.php
│   │   ├── DeTracNghiem.php
│   │   ├── CauHoi.php
│   │   └── LuotLamBai.php
│   ├── controllers/            # Xử lý luồng nghiệp vụ
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── admin/
│   │   │   └── AdminController.php
│   │   └── student/
│   │       └── StudentController.php
│   ├── services/
│   │   └── ExamService.php     # Nghiệp vụ sinh đề ngẫu nhiên & chấm điểm tự động
│   ├── helpers/
│   │   └── functions.php       # Hàm bảo mật escape htmlspecialchars (e) và tiện ích
│   └── views/                  # Giao diện HTML/PHP
│       ├── layouts/
│       │   ├── header.php      # Header sticky + thanh chuyển đổi theme Sáng/Tối
│       │   └── footer.php      # Footer 3 hàng chuẩn tienganhratruong.com
│       ├── home/
│       │   └── index.php       # Trang chủ 6 phân vùng tương tác
│       ├── auth/
│       │   ├── login.php       # Giao diện đăng nhập
│       │   └── register.php    # Giao diện đăng ký
│       ├── student/
│       │   ├── dashboard.php   # Bảng học tập & tiến độ học viên
│       │   ├── bai-hoc.php     # Xem bài giảng & Video YouTube nhúng
│       │   ├── phong-thi.php   # Phòng thi trắc nghiệm đếm ngược thời gian thực
│       │   └── ket-qua.php     # Kết quả bài thi & Bảng xếp hạng
│       └── admin/
│           ├── dashboard.php   # Thống kê tổng quan quản trị
│           ├── bai-hoc.php     # Quản lý bài học & video
│           ├── de-trac-nghiem.php # Quản lý đề trắc nghiệm
│           └── nhap-cau-hoi.php   # Nhập câu hỏi từ file SQL có kiểm duyệt bảo mật
├── public/                     # Thư mục Web Root (Chỉ thư mục này expose ra ngoài)
│   ├── index.php               # Điểm vào duy nhất (Front Controller)
│   ├── .htaccess               # URL Rewrite & ngăn duyệt thư mục (Options -Indexes)
│   └── assets/
│       ├── css/style.css       # Toàn bộ CSS (hỗ trợ Light / Dark Mode)
│       ├── js/main.js          # JS tương tác giao diện
│       └── img/                # Hình ảnh và linh vật
├── tests/                      # Thử nghiệm kiểm thử (khớp Chương 4 Luận văn)
│   └── ExamServiceTest.php
├── composer.json               # Cấu hình autoload PSR-4
├── .gitignore
└── README.md
```

---

## 🚀 Hướng Dẫn Cài Đặt & Chạy Dự Án

### Bước 1: Tạo Cơ sở dữ liệu trên phpMyAdmin / MySQL
1. Mở phpMyAdmin (WAMP/XAMPP/Laragon).
2. Tạo database mới tên: `webhoclichsu` (Charset: `utf8mb4`, Collation: `utf8mb4_unicode_ci`).
3. Import lần lượt 2 file:
   - `database/schema.sql` (Tạo 10 bảng)
   - `database/seed.sql` (Tạo dữ liệu mẫu)

### Bước 2: Cấu hình kết nối (Nếu cần)
Mở file `app/config/config.php` để kiểm tra tài khoản MySQL:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'webhoclichsu');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### Bước 3: Chạy Website

#### Cách A: Chạy qua VirtualHost (Khuyên dùng theo đề tài)
1. Trong Apache tạo VirtualHost trỏ DocumentRoot vào thư mục `public`:
   ```apache
   <VirtualHost *:80>
       ServerName lichsu.local
       DocumentRoot "D:/LEARNING/WEBLICHSU/su_viet_php/public"
       <Directory "D:/LEARNING/WEBLICHSU/su_viet_php/public">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```
2. Thêm vào file `C:\Windows\System32\drivers\etc\hosts`:
   ```
   127.0.0.1   lichsu.local
   ```
3. Truy cập: `http://lichsu.local/`

#### Cách B: Chạy trực tiếp qua Localhost thông thường
Truy cập qua đường dẫn:
```
http://localhost/WEBLICHSU/su_viet_php/public/
(hoặc http://localhost/su_viet_php/public/)
```
> Hệ thống Router đã được tích hợp thuật toán tự động nhận diện `BASE_URL`, tự cắt subfolder nên chạy trực tiếp trên localhost vẫn tải đầy đủ CSS, JS và điều hướng chính xác mà không bị lỗi 404!

---

## 🔑 Tài Khoản Mẫu Trải Nghiệm Hệ Thống

| Nhóm người dùng | Tên đăng nhập | Mật khẩu | Chức năng chính |
|-----------------|--------------|----------|-----------------|
| **Quản trị viên (Admin)** | `admin` | `admin123` | Bảng quản trị (`/admin`), Quản lý bài học, Quản lý đề, Nhập câu hỏi từ file SQL |
| **Học viên mẫu** | `hocvien` | `123456` | Bảng học tập (`/hoc-vien`), xem bài giảng, xem video, làm bài trắc nghiệm, xem bảng xếp hạng |

---

## 🛡️ Điểm Nhấn Nghiệp Vụ & Bảo Mật

1. **Kiến trúc MVC & Front Controller**: Chỉ có thư mục `public/` được truy cập; toàn bộ mã nguồn `app/` được bảo vệ an toàn.
2. **Prepared Statements PDO 100%**: Ngăn chặn hoàn toàn lỗ hổng SQL Injection.
3. **Mã hóa mật khẩu chuẩn `password_hash()`**: Thuật toán Bcrypt bảo vệ tài khoản; cơ chế `session_regenerate_id()` chống tấn công Session Fixation.
4. **Kiểm duyệt SQL Upload (UC-ADM-11)**: Chức năng nhập câu hỏi từ file SQL chỉ chấp nhận cú pháp `INSERT INTO cau_hoi`, chủ động chặn đứng mọi lệnh nguy hiểm như `DROP`, `DELETE`, `UPDATE`, `ALTER`.
5. **Chống tấn công XSS**: Toàn bộ dữ liệu hiển thị ra view đều được lọc qua hàm `e()` (`htmlspecialchars`).
