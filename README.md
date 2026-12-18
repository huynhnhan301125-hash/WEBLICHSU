# Sử Việt — Website Học Lịch Sử Tích Hợp Video & Trắc Nghiệm

Đồ án chuyên ngành Công nghệ Thông tin: **Xây dựng Website học Lịch sử tích hợp Video bài giảng và Trắc nghiệm đánh giá kiến thức**.
Xây dựng trên nền tảng **PHP thuần (Kiến trúc MVC) & Cơ sở dữ liệu MySQL**.

---

## 📁 Cấu trúc Thư mục Dự án (MVC)

```
su_viet_php/
├── docs/                                   # Tài liệu thiết kế đồ án
│   └── README.md
├── database/                               # Cơ sở dữ liệu MySQL
│   ├── schema.sql                          # Lệnh tạo 15 bảng theo sơ đồ ERD mở rộng
│   ├── seed.sql                            # Dữ liệu chính (tài khoản, lộ trình, bài học, video, đề & câu hỏi)
│   ├── sample-import.sql                   # File mẫu test chức năng nhập câu hỏi từ SQL
│   
├── app/                                    # Ứng dụng trung tâm (không cho phép truy cập trực tiếp từ web)
│   ├── config/
│   │   ├── config.php                      # Cấu hình kết nối PDO & BASE_URL (đã đưa vào .gitignore)
│   │   └── config.example.php              # File cấu hình mẫu
│   ├── core/                               # Các lớp cốt lõi
│   │   ├── Auth.php                        # Xử lý phiên đăng nhập & phân quyền (Admin / Học viên)
│   │   ├── Controller.php                  # Lớp cơ sở (render view, redirect, json)
│   │   ├── Database.php                    # Kết nối PDO Singleton duy nhất
│   │   └── Router.php                      # Điều hướng URL sang Controller
│   ├── helpers/
│   │   └── functions.php                   # Hàm bảo mật escape HTML (e), chuẩn hóa link video & tiện ích
│   ├── models/                             # Lớp tương tác cơ sở dữ liệu
│   │   ├── BaiHoc.php
│   │   ├── CauHoi.php
│   │   ├── DeTracNghiem.php
│   │   ├── LoTrinh.php
│   │   ├── LuotLamBai.php
│   │   ├── LuotXemVideo.php
│   │   ├── NhomHoc.php
│   │   └── TaiKhoan.php
│   ├── services/
│   │   └── ExamService.php                 # Nghiệp vụ sinh đề ngẫu nhiên & chấm điểm tự động
│   ├── controllers/                        # Xử lý luồng nghiệp vụ
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── admin/
│   │   │   └── AdminController.php
│   │   └── student/
│   │       └── StudentController.php
│   └── views/                              # Giao diện HTML/PHP
│       ├── layouts/
│       │   ├── header.php                  # Thanh điều hướng dùng chung
│       │   ├── footer.php                  # Footer dùng chung toàn trang
│       │   ├── iframe-top.php              # Phần đầu khung tải cục bộ
│       │   └── iframe-bottom.php           # Phần cuối khung tải cục bộ
│       ├── home/
│       │   └── index.php                   # Trang chủ giới thiệu chương trình & lộ trình Lịch sử
│       ├── auth/
│       │   ├── login.php                   # Giao diện đăng nhập
│       │   └── register.php                # Giao diện đăng ký
│       ├── student/
│       │   ├── dashboard.php               # Bảng học tập & tiến độ học viên
│       │   ├── dashboard-noi-dung.php      # Nội dung lọc lớp, lộ trình, bài học, kho đề & nhóm học
│       │   ├── bai-hoc.php                 # Chi tiết bài học & phát video bài giảng
│       │   ├── bai-hoc-bai-tap.php         # Xác nhận xem video & mở khóa bài tập trắc nghiệm
│       │   ├── phong-thi.php               # Phòng thi trắc nghiệm đếm ngược thời gian thực
│       │   ├── phong-thi-cau-hoi.php       # Khung hiển thị từng câu hỏi trong phòng thi
│       │   ├── ket-qua.php                 # Kết quả bài thi, đáp án & giải thích chi tiết
│       │   ├── on-cau-sai.php              # Ôn tập lại các câu làm sai
│       │   ├── bang-xep-hang.php           # Trang Bảng xếp hạng thành tích
│       │   ├── bang-xep-hang-noi-dung.php  # Bảng xếp hạng lọc theo đề thi
│       │   ├── nhom-hoc.php                # Không gian nhóm học tập của học viên
│       │   └── ho-so.php                   # Hồ sơ cá nhân & đổi mật khẩu
│       └── admin/
│           ├── dashboard.php               # Thống kê tổng quan quản trị
│           ├── bai-hoc.php                 # Quản lý danh sách bài học & video
│           ├── de-trac-nghiem.php          # Quản lý danh sách đề trắc nghiệm
│           ├── nhap-cau-hoi.php            # Nhập câu hỏi hàng loạt từ file SQL
│           ├── _frame_top.php              # Khung giao diện đầu trang quản trị cục bộ
│           └── _frame_bottom.php           # Khung giao diện cuối trang quản trị cục bộ
├── public/                                 # Thư mục Web Root (chỉ thư mục này expose ra ngoài)
│   ├── index.php                           # Điểm vào duy nhất (Front Controller)
│   ├── .htaccess                           # URL Rewrite & ngăn duyệt thư mục (Options -Indexes)
│   └── assets/
│       ├── css/style.css                   # Toàn bộ CSS của ứng dụng Lịch sử
│       └── img/TrauVN.png                  # Linh vật Trâu Việt Nam
├── tests/
│   └── ExamServiceTest.php                 # Kiểm thử nghiệp vụ chấm điểm và thời gian làm bài
├── .gitignore
├── composer.json                           # Cấu hình autoload PSR-4
└── README.md
```
