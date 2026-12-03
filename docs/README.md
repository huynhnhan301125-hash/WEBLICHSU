# TÀI LIỆU THIẾT KẾ & ĐỒ ÁN CHUYÊN NGÀNH
## Đề tài: Xây dựng Website học Lịch sử tích hợp Video bài giảng và Trắc nghiệm đánh giá kiến thức

### 1. Mô hình thực thể - kết hợp (ERD v3)
Hệ thống gồm 10 bảng dữ liệu:
1. `tai_khoan`: Quản lý tài khoản Học viên và Admin
2. `lo_trinh`: Danh mục lộ trình học tập Lịch sử theo thời kỳ
3. `bai_hoc`: Các bài học lý thuyết
4. `lo_trinh_bai_hoc`: Bảng nối quan hệ N-N giữa Lộ trình và Bài học
5. `video_bai_giang`: Video YouTube nhúng bài giảng trực quan
6. `de_trac_nghiem`: Đề thi trắc nghiệm theo bài học hoặc đề thi thử tổng hợp
7. `cau_hoi`: Ngân hàng câu hỏi trắc nghiệm 4 lựa chọn (A, B, C, D)
8. `luot_lam_bai`: Lịch sử các lần làm bài của học viên, tính giờ và chấm điểm
9. `chi_tiet_tra_loi`: Chi tiết từng câu trả lời trong mỗi lượt làm bài
10. `luot_xem_video`: Thống kê số lượt xem video bài giảng của học viên

### 2. Phân quyền người dùng
- **Học viên**: Đăng ký, đăng nhập, duyệt bài theo lộ trình, xem video, làm bài trắc nghiệm có giới hạn thời gian, xem kết quả và bảng xếp hạng.
- **Admin**: Quản trị bài học, video, đề thi, ngân hàng câu hỏi, nhập câu hỏi hàng loạt từ file SQL, thống kê tổng quan.

### 3. File sơ đồ
- `ERD_v3.png`: Hình chụp sơ đồ ERD từ cơ sở dữ liệu MySQL Workbench / phpMyAdmin.
