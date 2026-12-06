-- =========================================================================
-- ĐỒ ÁN CHUYÊN NGÀNH: XÂY DỰNG WEBSITE HỌC LỊCH SỬ
-- FILE DỮ LIỆU MẪU BAN ĐẦU (SEED DATA)
-- Khớp hoàn toàn với ERD v3 (10 bảng)
-- =========================================================================

USE `webhoclichsu`;

-- 1. TÀI KHOẢN MẪU (Admin và Học viên)
-- Lưu ý: Mật khẩu được hỗ trợ tự động băm chuẩn bcrypt khi đăng nhập lần đầu
INSERT INTO `tai_khoan` (`MaTaiKhoan`, `TenDangNhap`, `MatKhau`, `HoTen`, `Email`, `VaiTro`, `TrangThai`) VALUES
(1, 'admin', 'admin123', 'Quản trị viên Hệ thống', 'admin@webhoclichsu.edu.vn', 'admin', 'active'),
(2, 'hocvien', '123456', 'Nguyễn Văn Học Viên', 'hocvien@gmail.com', 'hocvien', 'active'),
(3, 'tranduc', '123456', 'Trần Đức Minh', 'tranduc@gmail.com', 'hocvien', 'active'),
(4, 'lethihuong', '123456', 'Lê Thị Thu Hương', 'huongle@gmail.com', 'hocvien', 'active')
ON DUPLICATE KEY UPDATE `HoTen` = VALUES(`HoTen`);

-- 2. LỘ TRÌNH HỌC TẬP TỔNG THỂ
INSERT INTO `lo_trinh` (`MaLoTrinh`, `TenLoTrinh`, `MoTa`, `KhoiLop`, `ThuTu`) VALUES
(1, 'Lộ trình 1: Thời kỳ Dựng nước và Đấu tranh giành Độc lập (Từ nguồn gốc đến TK X)', 'Hệ thống hóa thời đại Hùng Vương, An Dương Vương, 1000 năm Bắc thuộc và bước ngoặt Chiến thắng Bạch Đằng năm 938.', '10', 1),
(2, 'Lộ trình 2: Kỷ nguyên Độc lập Tự chủ và Kháng chiến chống ngoại xâm (TK X – TK XVIII)', 'Trải qua các triều đại Ngô, Đinh, Tiền Lê, Lý, Trần, Hậu Lê với các chiến công kháng chiến chống Tống, Mông - Nguyên, Minh và Thanh.', '10', 2),
(4, 'Lộ trình 3: Lịch sử Việt Nam Cận đại và Phong trào chống Pháp (1858 – 1930)', 'Từ cuộc kháng chiến chống thực dân Pháp xâm lược, phong trào Cần Vương đến các khuynh hướng cứu nước đầu thế kỷ XX.', '11', 3),
(3, 'Lộ trình 4: Lịch sử Việt Nam Hiện đại (1945 – 1975)', 'Từ Cách mạng Tháng Tám năm 1945 đến hai cuộc kháng chiến chống thực dân Pháp và đế quốc Mỹ thống nhất đất nước.', '12', 4),
(5, 'Lộ trình 5: Tổng ôn chuyên đề Lịch sử Việt Nam (Ôn thi THPT & ĐGNL)', 'Hệ thống hóa các mốc sự kiện trọng tâm xuyên suốt các thời kỳ, rèn kỹ năng đọc hiểu sử liệu và luyện đề thi thử.', 'on-thi', 5)
ON DUPLICATE KEY UPDATE
    `TenLoTrinh` = VALUES(`TenLoTrinh`),
    `MoTa`       = VALUES(`MoTa`),
    `KhoiLop`    = VALUES(`KhoiLop`),
    `ThuTu`      = VALUES(`ThuTu`);

-- 3. BÀI HỌC LÝ THUYẾT
INSERT INTO `bai_hoc` (`MaBaiHoc`, `TieuDe`, `MoTa`, `KhoiLop`, `ThuTu`) VALUES
(1, 'Nhà nước Văn Lang – Âu Lạc và Nền văn hóa Đông Sơn', 'Tìm hiểu sự hình thành nhà nước đầu tiên của dân tộc, đời sống văn hóa cư dân Lạc Việt và ý nghĩa của trống đồng Đông Sơn.', '10', 1),
(2, 'Chiến thắng Bạch Đằng năm 938 – Khẳng định chủ quyền non sông', 'Nghệ thuật quân sự cắm cọc gỗ trên sông Bạch Đằng của Ngô Quyền, chấm dứt hoàn toàn hơn 1.000 năm Bắc thuộc.', '10', 2),
(3, 'Chiếu dời đô 1010 và Ba lần đại thắng quân Mông – Nguyên', 'Vua Lý Thái Tổ định đô Thăng Long mở ra kỷ nguyên hưng thịnh; Hào khí Đông A thời Trần ba lần đánh tan đế chế Nguyên Mông hùng mạnh.', '10', 3),
(4, 'Khởi nghĩa Lam Sơn (1418–1427) và Vương triều Lê Sơ', 'Cuộc kháng chiến 10 năm ròng rã do Lê Lợi và Nguyễn Trãi lãnh đạo; tư tưởng nhân nghĩa và Bình Ngô đại cáo.', '10', 4),
(8, 'Phong trào Cần Vương (1885–1896) và Khởi nghĩa Yên Thế', 'Chiếu Cần Vương của vua Hàm Nghi, các cuộc khởi nghĩa tiêu biểu cuối thế kỷ XIX và tinh thần chiến đấu bền bỉ của nghĩa quân Yên Thế.', '11', 5),
(9, 'Phong trào yêu nước đầu TK XX và Nguyễn Ái Quốc tìm đường cứu nước', 'Khuynh hướng cứu nước của Phan Bội Châu, Phan Châu Trinh và hành trình ra đi tìm đường cứu nước từ năm 1911 đến 1930.', '11', 6),
(5, 'Cách mạng Tháng Tám năm 1945 và Bản Tuyên ngôn Độc lập', 'Thời cơ ngàn năm có một, cuộc Tổng khởi nghĩa tháng Tám và ngày 2/9/1945 khai sinh ra nước Việt Nam Dân chủ Cộng hòa.', '12', 7),
(6, 'Chiến dịch Điện Biên Phủ 1954 – Lừng lẫy năm châu, chấn động địa cầu', 'Đỉnh cao của cuộc kháng chiến chống Pháp; nghệ thuật chuyển phương châm đánh từ "đánh nhanh thắng nhanh" sang "đánh chắc tiến chắc".', '12', 8),
(7, 'Đại thắng Mùa xuân năm 1975 và Thống nhất đất nước', 'Chiến dịch Tây Nguyên, Chiến dịch Huế - Đà Nẵng và Chiến dịch Hồ Chí Minh lịch sử, non sông thu về một mối.', '12', 9),
(10, 'Tổng hợp mốc sự kiện trọng tâm ôn thi THPT & ĐGNL', 'Hệ thống bảng niên biểu và các bước ngoặt lịch sử quan trọng giúp ôn tập nhanh trước kỳ thi.', 'on-thi', 10)
ON DUPLICATE KEY UPDATE
    `TieuDe`  = VALUES(`TieuDe`),
    `MoTa`    = VALUES(`MoTa`),
    `KhoiLop` = VALUES(`KhoiLop`),
    `ThuTu`   = VALUES(`ThuTu`);

-- 4. BẢNG NỐI LỘ TRÌNH – BÀI HỌC (lo_trinh_bai_hoc)
INSERT INTO `lo_trinh_bai_hoc` (`MaLoTrinh`, `MaBaiHoc`, `ThuTu`) VALUES
(1, 1, 1),
(1, 2, 2),
(2, 3, 1),
(2, 4, 2),
(4, 8, 1),
(4, 9, 2),
(3, 5, 1),
(3, 6, 2),
(3, 7, 3),
(5, 10, 1)
ON DUPLICATE KEY UPDATE `ThuTu` = VALUES(`ThuTu`);

-- 5. VIDEO BÀI GIẢNG (video_bai_giang)
INSERT INTO `video_bai_giang` (`MaVideo`, `MaBaiHoc`, `TieuDe`, `LoaiNguon`, `DuongDan`, `ThuTu`) VALUES
(1, 1, 'Tóm tắt Thời kỳ Hùng Vương & Văn Lang Âu Lạc trong 10 phút', 'youtube', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 1),
(2, 2, 'Diễn biến trận chiến Bạch Đằng Giang 938 — Ngô Quyền', 'youtube', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 1),
(3, 3, 'Chiếu Dời Đô 1010 & Hào khí Đông A ba lần thắng Mông Cổ', 'youtube', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 1),
(4, 5, 'Phim tài liệu: Toàn cảnh Cách mạng Tháng Tám năm 1945', 'youtube', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 1),
(5, 6, '56 ngày đêm Chiến dịch Điện Biên Phủ 1954', 'youtube', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 1),
(6, 8, 'Phong trào Cần Vương và 30 năm Khởi nghĩa Yên Thế', 'youtube', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 1),
(7, 9, 'Hành trình tìm đường cứu nước của Nguyễn Ái Quốc (1911–1930)', 'youtube', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 1),
(8, 10, 'Tổng ôn các mốc lịch sử trọng tâm thi THPT Quốc gia', 'youtube', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 1)
ON DUPLICATE KEY UPDATE `TieuDe` = VALUES(`TieuDe`);

-- 6. ĐỀ TRẮC NGHIỆM (de_trac_nghiem)
INSERT INTO `de_trac_nghiem` (`MaDe`, `TenDe`, `LoaiDe`, `MaBaiHoc`, `SoCauHoi`, `ThoiGianGioiHan`, `DiemDat`, `HienThiBXH`, `SoViTriBXH`) VALUES
(1, 'Đề kiểm tra trắc nghiệm: Thời kỳ Dựng nước và Bạch Đằng 938', 'TracNghiem', 2, 5, 10, 5.0, 1, 10),
(2, 'Đề trắc nghiệm: Kỷ nguyên Lý - Trần & Kháng chiến Mông Nguyên', 'TracNghiem', 3, 5, 10, 5.0, 1, 10),
(3, 'Đề thi thử THPT: Cách mạng Tháng Tám & Kháng chiến 1945–1975', 'ThiThu', 5, 5, 15, 6.0, 1, 10),
(4, 'Đề trắc nghiệm: Phong trào yêu nước chống Pháp (1858–1930)', 'TracNghiem', 9, 5, 10, 5.0, 1, 10)
ON DUPLICATE KEY UPDATE `TenDe` = VALUES(`TenDe`);

-- 7. CÂU HỎI TRẮC NGHIỆM (cau_hoi)
INSERT INTO `cau_hoi` (`MaCauHoi`, `MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(1, 1, 'Chiến thắng Bạch Đằng năm 938 của Ngô Quyền có ý nghĩa lịch sử to lớn nhất là gì?',
 'Mở đầu thời kỳ đấu tranh giành quyền tự chủ của dân tộc',
 'Chấm dứt hoàn toàn hơn 1.000 năm Bắc thuộc, mở ra kỷ nguyên độc lập lâu dài',
 'Đánh bại hoàn toàn âm mưu xâm lược của nhà Tống',
 'Thống nhất đất nước sau loạn 12 sứ quân',
 'B', 'Chiến thắng Bạch Đằng năm 938 đánh tan quân Nam Hán, kết thúc hơn 10 thế kỷ đô hộ của phong kiến phương Bắc.', 'TrungBinh'),

(2, 1, 'Vị thủ lĩnh nào đã lãnh đạo nhân dân khởi nghĩa lập nên nhà nước Vạn Xuân vào năm 544?',
 'Hai Bà Trưng',
 'Mai Thúc Loan',
 'Lý Bí (Lý Nam Đế)',
 'Phùng Hưng',
 'C', 'Năm 544, Lý Bí khởi nghĩa thắng lợi, lên ngôi hoàng đế, đặt tên nước là Vạn Xuân.', 'De'),

(3, 1, 'Nguyên nhân trực tiếp dẫn tới chiến thắng Bạch Đằng năm 938 là:',
 'Kế sách cắm cọc nhọn dưới lòng sông đón nước triều rút',
 'Quân Nam Hán nội bộ lục đục, tướng lĩnh chia rẽ',
 'Nhà Đường suy yếu trầm trọng ở chính quốc',
 'Quân ta được trang bị thuyền chiến vượt trội đối phương',
 'A', 'Ngô Quyền đã tận dụng quy luật thủy triều của sông Bạch Đằng cắm bãi cọc ngầm tạo nên thế trận mai phục độc đáo.', 'TrungBinh'),

(4, 1, 'Kinh đô đầu tiên của nhà nước Âu Lạc dưới thời An Dương Vương đặt tại đâu?',
 'Bạch Hạc (Phú Thọ)',
 'Hoa Lư (Ninh Bình)',
 'Cổ Loa (Đông Anh, Hà Nội)',
 'Mê Linh (Hà Nội)',
 'C', 'An Dương Vương dời kinh đô về Cổ Loa (Đông Anh, Hà Nội) và cho xây thành Cổ Loa kiên cố.', 'De'),

(5, 1, 'Hiện vật tiêu biểu khẳng định đỉnh cao kỹ thuật đúc đồng của cư dân Văn Lang – Âu Lạc là:',
 'Trống đồng Đông Sơn',
 'Gốm hoa nâu thời Lý',
 'Chuông đồng Cổ Lễ',
 'Bia tiến sĩ Văn Miếu',
 'A', 'Trống đồng Đông Sơn là đỉnh cao của nền văn hóa Đông Sơn thời kỳ Văn Lang - Âu Lạc.', 'De'),

(6, 2, 'Năm 1010, vua Lý Thái Tổ quyết định dời đô từ Hoa Lư về đâu?',
 'Thành Thăng Long (Hà Nội)',
 'Thành Tây Đô (Thanh Hóa)',
 'Thành Cổ Loa',
 'Phú Xuân (Huế)',
 'A', 'Năm 1010, Lý Thái Tổ ban Chiếu dời đô từ Hoa Lư về thành Đại La và đổi tên thành Thăng Long.', 'De'),

(7, 2, 'Câu nói nổi tiếng: "Nếu bệ hạ muốn hàng, trước hết hãy chém đầu thần rồi hãy hàng" là của ai?',
 'Trần Quốc Tuấn (Trần Hưng Đạo)',
 'Trần Thủ Độ',
 'Trần Quang Khải',
 'Trần Bình Trọng',
 'B', 'Đây là câu nói khẳng định quyết tâm kháng chiến sắt đá của Thái sư Trần Thủ Độ trước vua Trần Thái Tông.', 'TrungBinh'),

(8, 2, 'Chiến thắng tiêu biểu nào đã chặn đứng cuộc xâm lược của quân Mông Cổ lần thứ nhất (1258)?',
 'Chiến thắng Đông Bộ Đầu',
 'Chiến thắng Chương Dương',
 'Chiến thắng Hàm Tử',
 'Chiến thắng Bạch Đằng',
 'A', 'Ngày 29/1/1258, quân dân nhà Trần phản công quyết định tại Đông Bộ Đầu, đánh đuổi giặc Mông Cổ.', 'TrungBinh'),

(9, 3, 'Chủ tịch Hồ Chí Minh đọc bản Tuyên ngôn Độc lập tại Quảng trường Ba Đình vào ngày tháng năm nào?',
 '19/08/1945',
 '02/09/1945',
 '23/09/1945',
 '19/12/1946',
 'B', 'Ngày 2/9/1945 tại Quảng trường Ba Đình, Chủ tịch Hồ Chí Minh đọc bản Tuyên ngôn Độc lập khai sinh nước VNDCCH.', 'De'),

(10, 3, 'Chiến dịch nào đã giáng đòn quyết định đập tan Kế hoạch Navarre, buộc Pháp phải ký Hiệp định Genève 1954?',
 'Chiến dịch Việt Bắc thu - đông 1947',
 'Chiến dịch Biên giới thu - đông 1950',
 'Chiến dịch Hòa Bình 1951',
 'Chiến dịch Điện Biên Phủ 1954',
 'D', 'Chiến thắng Điện Biên Phủ (7/5/1954) đập tan nỗ lực quân sự cao nhất của Pháp và Mỹ tại Đông Dương.', 'De'),

(11, 4, 'Ai là vị vua gắn liền với Chiếu Cần Vương năm 1885, mở đầu phong trào Cần Vương chống thực dân Pháp?',
 'Vua Hàm Nghi',
 'Vua Tự Đức',
 'Vua Duy Tân',
 'Vua Thành Thái',
 'A', 'Ngày 13/7/1885, Tôn Thất Thuyết nhân danh vua Hàm Nghi ra Chiếu Cần Vương kêu gọi văn thân, sĩ phu và nhân dân giúp vua cứu nước.', 'De'),

(12, 4, 'Cuộc khởi nghĩa nào tiêu biểu cho phong trào đấu tranh vũ trang chống Pháp của nông dân, kéo dài gần 30 năm (1884–1913)?',
 'Khởi nghĩa Ba Đình',
 'Khởi nghĩa Bãi Sậy',
 'Khởi nghĩa Hương Khê',
 'Khởi nghĩa Yên Thế',
 'D', 'Khởi nghĩa Yên Thế (Bắc Giang) do Đề Nắm và Hoàng Hoa Thám (Đề Thám) lãnh đạo kéo dài bền bỉ từ 1884 đến 1913.', 'De'),

(13, 4, 'Đầu thế kỷ XX, Phan Bội Châu khởi xướng phong trào nào nhằm đưa thanh niên Việt Nam sang Nhật Bản học tập?',
 'Phong trào Duy Tân',
 'Phong trào Đông Du',
 'Đông Kinh Nghĩa Thục',
 'Phong trào chống thuế ở Trung Kỳ',
 'B', 'Từ năm 1905 đến 1908, Hội Duy Tân do Phan Bội Châu lãnh đạo đã tổ chức phong trào Đông Du đưa thanh niên sang Nhật học tập.', 'De'),

(14, 4, 'Ngày 05/06/1911, từ Bến cảng Nhà Rồng (Sài Gòn), người thanh niên Nguyễn Tất Thành ra đi tìm đường cứu nước trên con tàu nào?',
 'Tàu Amiral Latouche-Tréville',
 'Tàu Bình Chuẩn',
 'Tàu La Pérouse',
 'Tàu Édouard Vaillant',
 'A', 'Nguyễn Tất Thành lấy tên Văn Ba, làm phụ bếp trên tàu buôn Amiral Latouche-Tréville của Pháp rời bến Nhà Rồng ngày 05/06/1911.', 'TrungBinh'),

(15, 4, 'Sự kiện nào năm 1920 đánh dấu bước ngoặt Nguyễn Ái Quốc từ chủ nghĩa yêu nước đến với chủ nghĩa Mác – Lênin?',
 'Gửi Bản yêu sách của nhân dân An Nam tới Hội nghị Vécxai',
 'Thành lập Hội Việt Nam Cách mạng Thanh niên',
 'Đọc Sơ thảo Luận cương về vấn đề dân tộc và thuộc địa của Lênin',
 'Chủ trì Hội nghị thành lập Đảng Cộng sản Việt Nam',
 'C', 'Tháng 7/1920, khi đọc bản Sơ thảo lần thứ nhất Luận cương của Lênin, Nguyễn Ái Quốc đã tìm thấy con đường cứu nước đúng đắn cho dân tộc.', 'TrungBinh')
ON DUPLICATE KEY UPDATE `NoiDung` = VALUES(`NoiDung`);

-- 8. LƯỢT LÀM BÀI MẪU & BẢNG XẾP HẠNG
INSERT INTO `luot_lam_bai` (`MaLuotLam`, `MaTaiKhoan`, `MaDe`, `ThoiGianBatDau`, `ThoiGianNopBai`, `ThoiGianLamBai`, `Diem`) VALUES
(1, 3, 1, '2026-11-15 08:30:00', '2026-11-15 08:35:20', 320, 10.0),
(2, 4, 1, '2026-11-16 09:10:00', '2026-11-16 09:16:40', 400, 8.0),
(3, 2, 1, '2026-11-17 14:00:00', '2026-11-17 14:07:30', 450, 6.0)
ON DUPLICATE KEY UPDATE `Diem` = VALUES(`Diem`);
