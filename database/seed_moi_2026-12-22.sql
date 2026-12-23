-- =========================================================================
-- SEED MỚI CỦA main (e8b4cec, 18/12/2026) - bản chạy an toàn trên database
-- đã có dữ liệu: giữ nguyên tài khoản hiện có (INSERT IGNORE), xóa bài
-- học/video/đề/câu hỏi/lịch sử cũ rồi nạp dữ liệu khối 10-12 + thi thử.
-- Nhóm giáo viên (nhom_hoc_tap) và thành viên được giữ, chỉ gỡ bài/đề đã gắn.
-- Chạy 1 LẦN trong phpMyAdmin, database `webhoclichsu`. Sao lưu trước khi chạy.
-- =========================================================================

-- =========================================================================
-- Dữ liệu khởi tạo cho hệ thống `webhoclichsu`
-- Bao gồm: tài khoản, lộ trình, bài học, video giảng dạy, đề thi, câu hỏi và nhóm học tập
-- =========================================================================

USE `webhoclichsu`;

-- -------------------------------------------------------------------------
-- 0. Làm sạch dữ liệu nội dung và lịch sử làm bài (giữ nguyên bảng `tai_khoan`)
-- -------------------------------------------------------------------------
SET FOREIGN_KEY_CHECKS = 0;
DELETE FROM `chi_tiet_tra_loi`;
ALTER TABLE `chi_tiet_tra_loi` AUTO_INCREMENT = 1;
DELETE FROM `luot_lam_bai`;
ALTER TABLE `luot_lam_bai` AUTO_INCREMENT = 1;
DELETE FROM `luot_xem_video`;
ALTER TABLE `luot_xem_video` AUTO_INCREMENT = 1;
DELETE FROM `nhom_hoc_tap_de_thi`;
DELETE FROM `nhom_hoc_tap_bai_hoc`;
DELETE FROM `nhom_de_thi`;
DELETE FROM `nhom_video`;
DELETE FROM `nhom_bai_hoc`;
DELETE FROM `nhom_hoc_vien`;
DELETE FROM `nhom_hoc`;
ALTER TABLE `nhom_hoc` AUTO_INCREMENT = 1;
DELETE FROM `cau_hoi`;
ALTER TABLE `cau_hoi` AUTO_INCREMENT = 1;
DELETE FROM `de_trac_nghiem`;
ALTER TABLE `de_trac_nghiem` AUTO_INCREMENT = 1;
DELETE FROM `video_bai_giang`;
ALTER TABLE `video_bai_giang` AUTO_INCREMENT = 1;
DELETE FROM `lo_trinh_bai_hoc`;
DELETE FROM `bai_hoc`;
ALTER TABLE `bai_hoc` AUTO_INCREMENT = 1;
DELETE FROM `lo_trinh`;
ALTER TABLE `lo_trinh` AUTO_INCREMENT = 1;
SET FOREIGN_KEY_CHECKS = 1;

-- -------------------------------------------------------------------------
-- 1. Tài khoản hệ thống (Admin, Giáo viên và Học viên)
-- -------------------------------------------------------------------------
INSERT IGNORE INTO `tai_khoan` (`MaTaiKhoan`, `TenDangNhap`, `MatKhau`, `HoTen`, `Email`, `VaiTro`, `DuocCapPhep`, `TrangThai`) VALUES
(1, 'admin', 'admin123', 'Quản trị viên Hệ thống', 'admin@webhoclichsu.edu.vn', 'admin', 1, 'active'),
(2, 'hocvien', '123456', 'Nguyễn Văn Học Viên', 'hocvien@gmail.com', 'hocvien', 0, 'active'),
(3, 'tranduc', '123456', 'Trần Đức Minh', 'tranduc@gmail.com', 'hocvien', 0, 'active'),
(4, 'lethihuong', '123456', 'Lê Thị Thu Hương', 'huongle@gmail.com', 'hocvien', 0, 'active'),
(5, 'giaovien', '123456', 'Thầy Nguyễn Minh Tuấn', 'giaovien@webhoclichsu.edu.vn', 'giaovien', 1, 'active'),
(6, 'giaovien_cho', '123456', 'Cô Phạm Thu Hà', 'giaovien2@webhoclichsu.edu.vn', 'giaovien', 0, 'active')
ON DUPLICATE KEY UPDATE
    `HoTen`       = VALUES(`HoTen`),
    `VaiTro`      = VALUES(`VaiTro`),
    `DuocCapPhep` = VALUES(`DuocCapPhep`);

-- -------------------------------------------------------------------------
-- 2. Lộ trình học tập theo khối lớp
-- -------------------------------------------------------------------------
INSERT INTO `lo_trinh` (`MaLoTrinh`, `TenLoTrinh`, `MoTa`, `KhoiLop`, `ThuTu`) VALUES
(1, 'Lịch sử Lớp 10 — Văn minh Đại Việt và Cộng đồng các dân tộc Việt Nam', 'Tìm hiểu cơ sở hình thành, thành tựu tiêu biểu của văn minh Đại Việt cùng thành phần dân tộc, ngữ hệ và đời sống vật chất, tinh thần của 54 dân tộc Việt Nam.', '10', 1),
(2, 'Lịch sử Lớp 11 — Chiến tranh bảo vệ Tổ quốc và Cải cách Hồ Quý Ly', 'Khái quát lịch sử chống ngoại xâm, các cuộc khởi nghĩa giải phóng dân tộc tiêu biểu và công cuộc cải cách của Hồ Quý Ly đầu thế kỉ XV.', '11', 2),
(3, 'Lịch sử Lớp 12 — Cách mạng tháng Tám, Kháng chiến chống Mỹ và Bảo vệ Tổ quốc', 'Từ bước ngoặt Cách mạng tháng Tám 1945, cuộc kháng chiến chống Mỹ cứu nước (1954–1975) đến công cuộc đấu tranh bảo vệ Tổ quốc từ sau 4/1975 đến nay.', '12', 3)
ON DUPLICATE KEY UPDATE
    `TenLoTrinh` = VALUES(`TenLoTrinh`),
    `MoTa`       = VALUES(`MoTa`),
    `KhoiLop`    = VALUES(`KhoiLop`),
    `ThuTu`      = VALUES(`ThuTu`);

-- -------------------------------------------------------------------------
-- 3. Bài học lý thuyết (9 bài thuộc 3 khối lớp: 10, 11, 12)
-- -------------------------------------------------------------------------
INSERT INTO `bai_hoc` (`MaBaiHoc`, `TieuDe`, `MoTa`, `KhoiLop`, `ThuTu`) VALUES
-- Lịch sử 10
(1, 'Bài 1: Văn minh Đại Việt',
 'Tóm tắt trọng tâm bài học:\n- Khái niệm & cơ sở hình thành: Kế thừa văn minh Văn Lang – Âu Lạc, nền độc lập tự chủ và tiếp thu chọn lọc tinh hoa văn hóa bên ngoài.\n- Chính trị & pháp luật: Nhà nước quân chủ chuyên chế trung ương tập quyền; các bộ luật lớn như Hình thư, Quốc triều hình luật (Luật Hồng Đức).\n- Kinh tế & xã hội: Nông nghiệp là nền tảng (khai hoang, đê điều, lễ Tịch điền); thủ công nghiệp và thương nghiệp phát triển với Thăng Long là trung tâm buôn bán sầm uất.\n- Văn hóa, giáo dục & sử học: Tín ngưỡng dân gian (thờ cúng tổ tiên, Thành hoàng làng, thờ Mẫu), Tam giáo đồng tồn (từ Lê sơ Nho giáo giữ vai trò chính thống), khoa cử từ thời Lý, sáng tạo chữ Nôm và bộ sử Đại Việt sử ký toàn thư.',
 '10', 1),

(2, 'Bài 2: Các dân tộc trên đất nước Việt Nam',
 'Tóm tắt trọng tâm bài học:\n- Khái niệm dân tộc: Dùng theo hai nghĩa là dân tộc - quốc gia (Việt Nam) và dân tộc - tộc người.\n- Thành phần dân tộc: Theo dân số chia làm 2 nhóm gồm dân tộc Kinh (đa số) và 53 dân tộc thiểu số, hợp thành cộng đồng 54 dân tộc Việt Nam.\n- Ngôn ngữ & ngữ hệ: Chia thành 5 ngữ hệ (Nam Á, Thái - Ka-đai, H''Mông - Dao, Nam Đảo, Hán - Tạng) với 8 nhóm ngôn ngữ, trong đó tiếng Việt thuộc nhóm Việt - Mường (ngữ hệ Nam Á).\n- Đặc điểm phân bố: Các dân tộc cư trú vừa tập trung theo vùng, vừa đan xen nhau rộng khắp.',
 '10', 2),

(3, 'Bài 3: Khái quát về đời sống vật chất và tinh thần của cộng đồng các dân tộc Việt Nam',
 'Tóm tắt trọng tâm bài học:\n- Đời sống vật chất: Hoạt động kinh tế chủ đạo kết hợp trồng trọt (lúa, ngô) với chăn nuôi và nghề thủ công; bữa ăn truyền thống phổ biến cơm - rau - cá; nhà ở đa dạng (nhà trệt phổ biến ở người Kinh, Hoa, Chăm; nhà sàn ở nhiều dân tộc miền núi); trang phục và phương tiện đi lại mang bản sắc riêng.\n- Đời sống tinh thần: Phong phú về tín ngưỡng dân gian, tôn giáo, lễ hội truyền thống, văn học nghệ thuật và phong tục tập quán tạo nên bản sắc văn hóa Việt Nam thống nhất trong đa dạng.',
 '10', 3),

-- Lịch sử 11
(4, 'Bài 1: Khái quát về chiến tranh bảo vệ Tổ quốc trong lịch sử Việt Nam',
 'Tóm tắt trọng tâm bài học:\n- Vị trí địa chiến lược: Việt Nam án ngữ tuyến giao thông quan trọng ở Đông Nam Á nên thường xuyên phải đối mặt với các cuộc chiến tranh xâm lược từ bên ngoài.\n- Các cuộc kháng chiến thắng lợi tiêu biểu: Bạch Đằng (938), kháng chiến chống Tống (981, 1075–1077), ba lần kháng chiến chống Mông – Nguyên (1258–1288), Rạch Gầm – Xoài Mút (1785), Ngọc Hồi – Đống Đa (1789).\n- Kháng chiến không thành công & bài học: Triều Hồ chống Minh (1406–1407) và triều Nguyễn chống Pháp (1858–1884) thất bại do không tập hợp được sức mạnh toàn dân và đường lối bảo thủ; khẳng định vai trò quyết định của khối đại đoàn kết dân tộc.',
 '11', 4),

(5, 'Bài 2: Một số cuộc khởi nghĩa và chiến tranh giải phóng trong lịch sử Việt Nam',
 'Tóm tắt trọng tâm bài học:\n- Thời Bắc thuộc: Khởi nghĩa Hai Bà Trưng, Bà Triệu (chống nhà Ngô), Lý Bí (chống nhà Lương, lập nước Vạn Xuân), Phùng Hưng (chống nhà Đường) mở đường đến chiến thắng Bạch Đằng năm 938.\n- Thời kì độc lập & chống ngoại xâm: Khởi nghĩa Lam Sơn (1418–1427) trải qua các giai đoạn 1418–1423, 1423–1424, 1424–1425 và toàn thắng 1426–1427, chấm dứt 20 năm đô hộ của nhà Minh.\n- Phong trào Tây Sơn (từ năm 1771): Đánh đổ các tập đoàn phong kiến Nguyễn – Trịnh, bước đầu thống nhất đất nước và đánh tan quân xâm lược Xiêm, Thanh.',
 '11', 5),

(6, 'Bài 3: Cuộc cải cách của Hồ Quý Ly và triều Hồ (đầu thế kỉ XV)',
 'Tóm tắt trọng tâm bài học:\n- Bối cảnh: Cuối thế kỉ XIV, nhà Trần suy yếu, khủng hoảng kinh tế – xã hội sâu sắc. Năm 1397 Hồ Quý Ly ép vua Trần dời đô vào Tây Đô (Thanh Hóa); năm 1400 lập ra triều Hồ, quốc hiệu Đại Ngu.\n- Nội dung cải cách: Củng cố quân chủ tập quyền, giảm thế lực quý tộc Trần; ban hành chính sách hạn điền, hạn nô, phát hành tiền giấy; cải cách học tập – thi cử, đề cao chữ Nôm.\n- Ý nghĩa & hạn chế: Cải cách táo bạo nhưng chưa triệt để, thiếu sự ủng hộ rộng rãi của nhân dân nên nhà Hồ thất bại trước cuộc xâm lược của nhà Minh.',
 '11', 6),

-- Lịch sử 12
(7, 'Bài 1: Cách mạng tháng Tám năm 1945',
 'Tóm tắt trọng tâm bài học:\n- Thời cơ "ngàn năm có một": Ngày 15/8/1945 phát xít Nhật đầu hàng Đồng minh; Đảng và Mặt trận Việt Minh kịp thời phát động Tổng khởi nghĩa trước khi quân Đồng minh vào giải giáp.\n- Diễn biến nhanh chóng trong 15 ngày: Bắc Giang, Hải Dương, Hà Tĩnh, Quảng Nam giành chính quyền sớm nhất; tiếp đến Hà Nội (19/8), Huế (23/8), Sài Gòn (25/8), Đồng Nai Thượng và Hà Tiên (28/8); ngày 30/8 vua Bảo Đại thoái vị.\n- Kết quả & ý nghĩa: Ngày 2/9/1945, Chủ tịch Hồ Chí Minh đọc Tuyên ngôn Độc lập (bản tuyên ngôn thứ ba của dân tộc), khai sinh nước Việt Nam Dân chủ Cộng hòa.',
 '12', 7),

(8, 'Bài 2: Cuộc kháng chiến chống Mỹ, cứu nước (1954 - 1975)',
 'Tóm tắt trọng tâm bài học:\n- Bối cảnh sau Hiệp định Giơ-ne-vơ 1954: Đất nước tạm thời chia cắt hai miền; miền Bắc xây dựng CNXH làm hậu phương lớn, miền Nam tiếp tục cuộc cách mạng dân tộc dân chủ nhân dân.\n- Các mốc thắng lợi tiêu biểu: Phong trào Đồng khởi (1959–1960), chiến thắng Ấp Bắc (1963) đánh bại Chiến tranh đặc biệt, Tết Mậu Thân (1968), "Điện Biên Phủ trên không" (12/1972), Hiệp định Pa-ri (27/1/1973).\n- Đỉnh cao: Cuộc Tổng tiến công và nổi dậy mùa Xuân 1975 với Chiến dịch Hồ Chí Minh toàn thắng, giải phóng hoàn toàn miền Nam, thống nhất đất nước.',
 '12', 8),

(9, 'Bài 3: Cuộc đấu tranh bảo vệ Tổ quốc từ sau tháng 4 - 1975 đến nay',
 'Tóm tắt trọng tâm bài học:\n- Bảo vệ biên giới Tây Nam (1975–1979): Đánh bại các cuộc tấn công lấn chiếm của tập đoàn Khơ-me Đỏ (Pôn Pốt), bảo vệ chủ quyền lãnh thổ và giúp nhân dân Campuchia thoát họa diệt chủng.\n- Bảo vệ biên giới phía Bắc (từ tháng 2/1979): Quân dân các tỉnh biên giới anh dũng chiến đấu giữ vững từng tấc đất thiêng liêng của Tổ quốc.\n- Bảo vệ chủ quyền biển, đảo: Kiên quyết đấu tranh giữ vững chủ quyền đối với hai quần đảo Hoàng Sa, Trường Sa và giải quyết các tranh chấp trên Biển Đông bằng biện pháp hòa bình, trên cơ sở luật pháp quốc tế (UNCLOS 1982).',
 '12', 9);

-- -------------------------------------------------------------------------
-- 4. Bảng nối Lộ trình – Bài học (lo_trinh_bai_hoc)
-- -------------------------------------------------------------------------
INSERT INTO `lo_trinh_bai_hoc` (`MaLoTrinh`, `MaBaiHoc`, `ThuTu`) VALUES
(1, 1, 1),
(1, 2, 2),
(1, 3, 3),
(2, 4, 1),
(2, 5, 2),
(2, 6, 3),
(3, 7, 1),
(3, 8, 2),
(3, 9, 3);

-- -------------------------------------------------------------------------
-- 5. Video bài giảng (9 video gắn với 9 bài học)
-- -------------------------------------------------------------------------
INSERT INTO `video_bai_giang` (`MaVideo`, `MaBaiHoc`, `TieuDe`, `MoTa`, `LoaiNguon`, `DuongDan`, `ThuTu`, `TrangThai`) VALUES
(1, 1, 'Bài giảng: Văn minh Đại Việt (Lịch sử 10)',
 'Video hệ thống hóa khái niệm, cơ sở hình thành, tiến trình phát triển từ thế kỉ X đến XIX và những thành tựu nổi bật của văn minh Đại Việt trên các lĩnh vực chính trị, pháp luật, kinh tế, tín ngưỡng – tôn giáo, giáo dục, chữ viết và nghệ thuật.',
 'youtube', 'https://youtu.be/QtkKZORmgQU?si=J5-KFMKkhRMqiKX8', 1, 'active'),

(2, 2, 'Bài giảng: Các dân tộc trên đất nước Việt Nam (Lịch sử 10)',
 'Video phân tích khái niệm dân tộc, cơ cấu 54 dân tộc Việt Nam theo dân số và 5 ngữ hệ cùng 8 nhóm ngôn ngữ, giúp nắm vững sự phân bố cư trú đan xen và truyền thống đoàn kết của các dân tộc.',
 'youtube', 'https://youtu.be/I_wRPBLY4Mc?si=K8j-gZ-rYlyzsxsX', 1, 'active'),

(3, 3, 'Bài giảng: Đời sống vật chất và tinh thần của cộng đồng các dân tộc Việt Nam',
 'Video giới thiệu những nét chung và bản sắc riêng trong sản xuất nông nghiệp, thủ công nghiệp, bữa ăn, nhà ở, trang phục, đi lại cũng như đời sống tín ngưỡng, lễ hội và văn hóa tinh thần của cộng đồng các dân tộc Việt Nam.',
 'youtube', 'https://youtu.be/F_0SyNl18M0?si=7MSNN3hplTj15Fz0', 1, 'active'),

(4, 4, 'Bài giảng: Khái quát về chiến tranh bảo vệ Tổ quốc trong lịch sử Việt Nam',
 'Video làm rõ vị trí địa chiến lược của Việt Nam, tổng hợp các cuộc kháng chiến bảo vệ Tổ quốc tiêu biểu từ thế kỉ X đến XVIII, phân tích nguyên nhân thắng lợi – thất bại và bài học lịch sử còn nguyên giá trị.',
 'youtube', 'https://youtu.be/k4_2GPMTbgM?si=jTWawaPhdo6QEJ-E', 1, 'active'),

(5, 5, 'Bài giảng: Một số cuộc khởi nghĩa và chiến tranh giải phóng trong lịch sử Việt Nam',
 'Video tóm tắt diễn biến chính, nét đặc sắc và ý nghĩa của các cuộc khởi nghĩa tiêu biểu thời Bắc thuộc (Bà Triệu, Lý Bí, Phùng Hưng), khởi nghĩa Lam Sơn (1418–1427) và phong trào Tây Sơn cuối thế kỉ XVIII.',
 'youtube', 'https://youtu.be/ctWAehrFOu4?si=NhoiSDLDhHKfkwWr', 1, 'active'),

(6, 6, 'Bài giảng: Cuộc cải cách của Hồ Quý Ly và triều Hồ (đầu thế kỉ XV)',
 'Video trình bày bối cảnh khủng hoảng cuối thời Trần, quá trình thành lập triều Hồ và các cải cách táo bạo của Hồ Quý Ly trên các lĩnh vực chính trị, quân sự, kinh tế, văn hóa – giáo dục cùng nguyên nhân thất bại.',
 'youtube', 'https://youtu.be/dCcnZxsEBkA?si=CA-ri9v5yFHB_aEe', 1, 'active'),

(7, 7, 'Bài giảng: Cách mạng tháng Tám năm 1945 (Lịch sử 12)',
 'Video phân tích bối cảnh thế giới – trong nước, nghệ thuật chớp thời cơ "ngàn năm có một" tháng 8/1945, diễn biến Tổng khởi nghĩa giành chính quyền trên cả nước và sự ra đời nước Việt Nam Dân chủ Cộng hòa.',
 'youtube', 'https://youtu.be/Z_I9wVcj06Q?si=gkd8-wdfQ4Ke-QT5', 1, 'active'),

(8, 8, 'Bài giảng: Cuộc kháng chiến chống Mỹ, cứu nước (1954 - 1975)',
 'Video hệ thống hóa bối cảnh sau Hiệp định Giơ-ne-vơ 1954, các giai đoạn phát triển của cuộc kháng chiến chống Mỹ ở hai miền Nam – Bắc qua các chiến lược chiến tranh đến Đại thắng mùa Xuân 1975, cùng nguyên nhân thắng lợi và ý nghĩa lịch sử.',
 'youtube', 'https://youtu.be/MdOWUV7MJGQ?si=OlK9eCn9qOEIVoob', 1, 'active'),

(9, 9, 'Bài giảng: Cuộc đấu tranh bảo vệ Tổ quốc từ sau tháng 4 - 1975 đến nay',
 'Video hệ thống hóa cuộc đấu tranh bảo vệ biên giới Tây Nam (1975–1979), biên giới phía Bắc (1979–1989) và cuộc đấu tranh bảo vệ chủ quyền biển, đảo thiêng liêng của Tổ quốc trên Biển Đông từ sau 1975 đến nay.',
 'youtube', 'https://youtu.be/-CszjeIJkkA?si=qgCeEriVXmokycUM', 1, 'active');

-- -------------------------------------------------------------------------
-- 6. Đề trắc nghiệm (9 đề theo bài học và 1 đề thi thử THPT, cấu hình 5 câu/lượt)
-- -------------------------------------------------------------------------
INSERT INTO `de_trac_nghiem` (`MaDe`, `TenDe`, `LoaiDe`, `MaBaiHoc`, `SoCauHoi`, `ThoiGianGioiHan`, `DiemDat`, `HienThiBXH`, `SoViTriBXH`) VALUES
(1,  'Trắc nghiệm Bài 1 (Sử 10): Văn minh Đại Việt', 'TracNghiem', 1, 5, 10, 5.0, 1, 10),
(2,  'Trắc nghiệm Bài 2 (Sử 10): Các dân tộc trên đất nước Việt Nam', 'TracNghiem', 2, 5, 10, 5.0, 1, 10),
(3,  'Trắc nghiệm Bài 3 (Sử 10): Cộng đồng các dân tộc và đời sống văn hóa', 'TracNghiem', 3, 5, 10, 5.0, 1, 10),
(4,  'Trắc nghiệm Bài 1 (Sử 11): Chiến tranh bảo vệ Tổ quốc trong lịch sử Việt Nam', 'TracNghiem', 4, 5, 10, 5.0, 1, 10),
(5,  'Trắc nghiệm Bài 2 (Sử 11): Khởi nghĩa và chiến tranh giải phóng dân tộc', 'TracNghiem', 5, 5, 10, 5.0, 1, 10),
(6,  'Trắc nghiệm Bài 3 (Sử 11): Cuộc cải cách của Hồ Quý Ly và triều Hồ', 'TracNghiem', 6, 5, 10, 5.0, 1, 10),
(7,  'Trắc nghiệm Bài 1 (Sử 12): Cách mạng tháng Tám năm 1945', 'TracNghiem', 7, 5, 10, 5.0, 1, 10),
(8,  'Trắc nghiệm Bài 2 (Sử 12): Cuộc kháng chiến chống Mỹ, cứu nước (1954–1975)', 'TracNghiem', 8, 5, 10, 5.0, 1, 10),
(9,  'Trắc nghiệm Bài 3 (Sử 12): Bảo vệ Tổ quốc từ sau tháng 4/1975 đến nay', 'TracNghiem', 9, 5, 10, 5.0, 1, 10),
(10, 'Đề thi thử Tốt nghiệp THPT môn Lịch sử — Đề tổng hợp chuẩn cấu trúc', 'ThiThu', NULL, 5, 10, 5.0, 1, 10);

-- -------------------------------------------------------------------------
-- 7. Ngân hàng câu hỏi trắc nghiệm (149 câu kèm giải thích)
-- -------------------------------------------------------------------------

-- === ĐỀ 1: SỬ 10 - BÀI 1 (20 câu) ===
INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(1, 'Một trong những cơ sở hình thành văn minh Đại Việt là',
 'quá trình áp đặt về kinh tế lên các quốc gia láng giềng.',
 'quá trình xâm lược và bành trướng lãnh thổ ra bên ngoài.',
 'sự tiếp thu hoàn toàn những thành tựu văn minh Hy Lạp cổ đại.',
 'sự kế thừa những thành tựu của văn minh Văn Lang - Âu Lạc.',
 'D', 'Văn minh Đại Việt được hình thành trên cơ sở kế thừa trực tiếp nền văn minh Văn Lang – Âu Lạc, kết hợp với nền độc lập tự chủ và tiếp thu có chọn lọc văn hóa bên ngoài.', 'De'),

(1, 'Nội dung nào sau đây không phản ánh đúng chính sách phát triển nông nghiệp của các triều đại phong kiến Việt Nam?',
 'Chú trọng khai hoang mở rộng diện tích canh tác.',
 'Đặt chức Hà đê sứ để chăm lo việc đê điều, trị thuỷ.',
 'Tổ chức lễ Tịch điền để khuyến khích sản xuất.',
 'Xóa bỏ chế độ tư hữu ruộng đất trong cả nước.',
 'D', 'Các triều đại phong kiến Việt Nam khuyến khích khai hoang, đắp đê, làm lễ Tịch điền, nhưng vẫn tồn tại song song ruộng đất công làng xã và ruộng đất tư hữu chứ không xóa bỏ tư hữu.', 'TrungBinh'),

(1, 'Trung tâm buôn bán sầm uất nhất của Đại Việt trong các thế kỉ XI - XV là',
 'Phố Hiến.',
 'Hội An.',
 'Thanh Hà.',
 'Thăng Long.',
 'D', 'Từ thế kỉ XI đến XV (thời Lý – Trần – Lê sơ), kinh đô Thăng Long là trung tâm chính trị, kinh tế và buôn bán sầm uất bậc nhất cả nước; các đô thị Phố Hiến, Hội An, Thanh Hà phát triển mạnh vào thế kỉ XVI–XVIII.', 'De'),

(1, 'Các triều đại phong kiến ở Việt Nam đều theo thể chế nào sau đây?',
 'Quân chủ chuyên chế.',
 'Quân chủ lập hiến.',
 'Dân chủ chủ nô.',
 'Dân chủ đại nghị.',
 'A', 'Xuyên suốt các triều đại phong kiến Việt Nam (từ Đinh, Tiền Lê đến Lý, Trần, Hậu Lê, Nguyễn) đều xây dựng nhà nước theo thể chế quân chủ chuyên chế trung ương tập quyền, quyền lực cao nhất tập trung vào nhà vua.', 'De'),

(1, 'Luật Hồng Đức là bộ luật được ban hành dưới triều đại nào?',
 'Lý.',
 'Trần.',
 'Lê sơ.',
 'Nguyễn.',
 'C', 'Luật Hồng Đức (tên chính thức là Quốc triều hình luật) được biên soạn và ban hành hoàn chỉnh dưới triều vua Lê Thánh Tông (nhà Lê sơ), niên hiệu Hồng Đức.', 'De'),

(1, 'Quốc triều hình luật là bộ luật được ban hành dưới triều đại nào?',
 'Lý.',
 'Trần.',
 'Lê sơ.',
 'Nguyễn.',
 'C', 'Quốc triều hình luật (thường gọi là Luật Hồng Đức) là bộ luật tiêu biểu nhất thời Lê sơ, gồm 722 điều với nhiều quy định tiến bộ bảo vệ quyền lợi phụ nữ và trật tự xã hội.', 'De'),

(1, 'Vì sao các triều đại phong kiến Đại Việt ban hành quy định nghiêm cấm giết mổ trâu, bò bừa bãi?',
 'Để bảo vệ sức kéo phục vụ trực tiếp cho sản xuất nông nghiệp lúa nước.',
 'Để phát triển nghề thuộc da xuất khẩu sang nước ngoài.',
 'Vì trâu bò là vật linh thiêng duy nhất được thờ trong đình làng.',
 'Để phục vụ chủ yếu cho hoạt động vận tải đường biển.',
 'A', 'Nền kinh tế Đại Việt lấy nông nghiệp lúa nước làm gốc nên trâu, bò là nguồn sức kéo chủ yếu; nhiều triều đại đặt luật nghiêm cấm giết trâu, bò bừa bãi để bảo vệ sức kéo nông nghiệp.', 'TrungBinh'),

(1, 'Tín ngưỡng nào sau đây không phải là tín ngưỡng dân gian của người Việt?',
 'Thờ thần Đồng Cổ.',
 'Thờ Mẫu.',
 'Thờ Phật.',
 'Thờ Thành hoàng làng.',
 'C', 'Thờ Phật thuộc về tôn giáo (Phật giáo du nhập từ Ấn Độ và Trung Hoa), còn thờ thần Đồng Cổ, thờ Mẫu, thờ Thành hoàng làng là các tín ngưỡng dân gian bản địa của người Việt.', 'TrungBinh'),

(1, 'Từ thời Lê sơ, tôn giáo nào sau đây trở thành hệ tư tưởng chính thống của nhà nước quân chủ ở Việt Nam?',
 'Phật giáo.',
 'Đạo giáo.',
 'Nho giáo.',
 'Công giáo.',
 'C', 'Từ thời Lê sơ (thế kỉ XV), Nho giáo được nhà nước quân chủ nâng lên vị trí độc tôn và trở thành hệ tư tưởng chính thống chi phối bộ máy chính trị, pháp luật và giáo dục thi cử.', 'De'),

(1, 'Nền giáo dục, khoa cử của Đại Việt bắt đầu được triển khai từ triều đại nào?',
 'Nhà Lý.',
 'Nhà Trần.',
 'Nhà Lê sơ.',
 'Nhà Nguyễn.',
 'A', 'Năm 1070 nhà Lý dựng Văn Miếu, năm 1075 mở khoa thi Minh kinh bác học đầu tiên và năm 1076 lập Quốc Tử Giám, đánh dấu sự khởi đầu của nền giáo dục, khoa cử Đại Việt.', 'De'),

(1, 'Trên cơ sở chữ Hán, người Việt đã sáng tạo ra loại chữ viết nào sau đây?',
 'Chữ Phạn.',
 'Chữ Nôm.',
 'Chữ La-tinh.',
 'Chữ Quốc ngữ.',
 'B', 'Trên cơ sở vay mượn và cải biến chữ Hán, người Việt đã sáng tạo ra chữ Nôm để ghi âm tiếng Việt, phục vụ sáng tác văn học và khẳng định bản sắc văn hóa dân tộc.', 'De'),

(1, 'Văn học Đại Việt bao gồm hai bộ phận, đó là',
 'văn học dân gian và văn học viết.',
 'văn học chữ Hán và văn học chữ Quốc ngữ.',
 'văn học dân tộc và văn học ngoại lai.',
 'văn học chữ Nôm và văn học chữ Quốc ngữ.',
 'A', 'Nền văn học Đại Việt phát triển phong phú với hai bộ phận song hành và bổ trợ lẫn nhau là văn học dân gian (truyền miệng) và văn học viết (sáng tác bằng chữ Hán và chữ Nôm).', 'De'),

(1, 'Kinh đô của Đại Việt dưới thời Lý, Trần và Lê sơ là',
 'Hoa Lư.',
 'Tây Đô.',
 'Thăng Long.',
 'Phú Xuân.',
 'C', 'Sau Chiếu dời đô năm 1010 của vua Lý Thái Tổ, Thăng Long (Hà Nội ngày nay) giữ vai trò kinh đô của Đại Việt suốt các triều đại Lý, Trần và Lê sơ.', 'De'),

(1, 'Bộ quốc sử tiêu biểu của nước ta dưới thời Lê sơ là',
 'Đại Việt sử ký.',
 'Đại Việt sử ký toàn thư.',
 'Đại Nam thực lục.',
 'Khâm định Việt sử thông giám cương mục.',
 'B', 'Đại Việt sử ký toàn thư do Ngô Sĩ Liên và các sử thần triều Lê sơ biên soạn là bộ quốc sử đồ sộ, tiêu biểu nhất của sử học Đại Việt thời Lê sơ.', 'TrungBinh'),

(1, 'Tập bản đồ tiêu biểu của nước ta dưới thời Nguyễn là',
 'Dư địa chí.',
 'Hoàng Việt nhất thống dư địa chí.',
 'Hồng Đức bản đồ.',
 'Đại Nam nhất thống toàn đồ.',
 'D', 'Dưới thời Nguyễn, triều đình chú trọng vẽ bản đồ cả nước thống nhất, trong đó tiêu biểu là tập bản đồ Đại Nam nhất thống toàn đồ được hoàn thành dưới thời vua Minh Mạng.', 'TrungBinh'),

(1, 'Thương cảng quốc tế nổi tiếng nào của Đại Việt được hình thành từ thời Lý và phát triển sầm uất dưới thời Trần?',
 'Thương cảng Vân Đồn (Quảng Ninh).',
 'Thương cảng Hội An (Quảng Nam).',
 'Thương cảng Gia Định (Sài Gòn).',
 'Thương cảng Thị Nại (Bình Định).',
 'A', 'Năm 1149, vua Lý Anh Tông cho lập trang Vân Đồn (Quảng Ninh), mở đầu cho thương cảng quốc tế sầm uất bậc nhất của Đại Việt thời Lý – Trần trong giao thương với Trung Quốc và Đông Nam Á.', 'TrungBinh'),

(1, 'Chính sách "Ngụ binh ư nông" được thực hiện từ thời Tiền Lê, Lý, Trần có tác dụng trực tiếp nào đối với kinh tế Đại Việt?',
 'Bảo đảm nguồn nhân lực thường xuyên cho sản xuất nông nghiệp trong thời bình.',
 'Xóa bỏ hoàn toàn quân đội thường trực của triều đình.',
 'Chuyển toàn bộ nông dân sang làm thợ thủ công ở kinh thành.',
 'Hạn chế tối đa hoạt động buôn bán với thương nhân nước ngoài.',
 'A', 'Chính sách "Ngụ binh ư nông" cho phép quân lính luân phiên về quê làm ruộng thời bình và tập trung chiến đấu khi có giặc, vừa giữ được lực lượng quốc phòng vừa đảm bảo sức lao động nông nghiệp.', 'TrungBinh'),

(1, 'Công trình kiến trúc Phật giáo nổi tiếng nào được xây dựng dưới thời Lý với hình dáng như một đóa sen vươn lên trên mặt nước?',
 'Chùa Một Cột (Diên Hựu tự).',
 'Chùa Thiên Mụ.',
 'Chùa Bái Đính.',
 'Tháp Chàm Pô Klông Garai.',
 'A', 'Chùa Một Cột (xây dựng năm 1049 dưới thời vua Lý Thái Tông) là công trình kiến trúc nghệ thuật độc đáo của văn minh Đại Việt thời Lý.', 'De'),

(1, 'Danh y tiêu biểu của Đại Việt ở thế kỉ XVIII với bộ sách y học nổi tiếng "Hải Thượng y tông tâm lĩnh" là ai?',
 'Lê Hữu Trác (Hải Thượng Lãn Ông).',
 'Tuệ Tĩnh.',
 'Lương Thế Vinh.',
 'Lê Quý Đôn.',
 'A', 'Lê Hữu Trác (Hải Thượng Lãn Ông) là danh y lỗi lạc thế kỉ XVIII, để lại bộ y thư đồ sộ "Hải Thượng y tông tâm lĩnh" đóng góp lớn cho y học dân tộc.', 'TrungBinh'),

(1, 'Bia Tiến sĩ tại Văn Miếu – Quốc Tử Giám (Hà Nội) bắt đầu được triều đình cho dựng nhằm tôn vinh người đỗ đạt từ triều đại nào?',
 'Nhà Lê sơ (thời vua Lê Thánh Tông).',
 'Nhà Ngô.',
 'Nhà Đinh.',
 'Nhà Tiền Lê.',
 'A', 'Năm 1484, vua Lê Thánh Tông (nhà Lê sơ) cho dựng những tấm bia Tiến sĩ đầu tiên tại Văn Miếu để khắc tên người đỗ đạt từ khoa thi năm 1442, thể hiện chính sách trọng dụng hiền tài.', 'TrungBinh');

-- === ĐỀ 2: SỬ 10 - BÀI 2 (3 câu) ===
INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(2, 'Địa bàn cư trú chủ yếu của các dân tộc thiểu số ở Việt Nam hiện nay là khu vực nào?',
 'Chủ yếu ở các đô thị lớn và vùng đồng bằng châu thổ.',
 'Chủ yếu ở vùng trung du, miền núi, vùng sâu, vùng xa và biên giới.',
 'Chỉ tập trung dọc theo dải ven biển miền Trung và hải đảo.',
 'Chỉ sinh sống tập trung ở đồng bằng sông Cửu Long.',
 'B', 'Trong cộng đồng 54 dân tộc Việt Nam, người Kinh tập trung chủ yếu ở đồng bằng, đô thị và ven biển; còn 53 dân tộc thiểu số phân bố chủ yếu ở vùng trung du, miền núi và biên giới có vị trí chiến lược quan trọng.', 'De'),

(2, 'Đặc điểm nổi bật trong sự phân bố cư trú của các dân tộc ở Việt Nam hiện nay là gì?',
 'Các dân tộc cư trú vừa tập trung theo vùng, vừa đan xen nhau.',
 'Mỗi dân tộc chỉ sinh sống khép kín trong một tỉnh duy nhất.',
 'Toàn bộ các dân tộc chỉ sinh sống tập trung ở vùng đồng bằng Bắc Bộ.',
 'Các dân tộc không có sự giao lưu văn hóa với nhau trong quá trình cư trú.',
 'A', 'Quá trình lịch sử lâu dài đã tạo nên bức tranh cư trú đan xen nhiều dân tộc trên cùng một địa bàn xã, huyện, tỉnh, qua đó thúc đẩy giao lưu kinh tế, văn hóa và thắt chặt khối đại đoàn kết.', 'TrungBinh'),

(2, 'Cơ sở quan trọng nhất tạo nên khối đại đoàn kết bền chặt giữa 54 dân tộc Việt Nam qua các thời kì lịch sử là',
 'sự giống nhau hoàn toàn về ngôn ngữ và chữ viết.',
 'điều kiện địa hình đồng nhất trên toàn lãnh thổ.',
 'cùng chung cội nguồn, gắn bó mật thiết trong công cuộc dựng nước và giữ nước.',
 'cùng một nghề thủ công truyền thống duy nhất.',
 'C', 'Mặc dù đa dạng về ngôn ngữ và phong tục, 54 dân tộc Việt Nam luôn gắn bó keo sơn vì cùng chung cội nguồn lịch sử, chung một Tổ quốc và kề vai sát cánh trong lao động sản xuất cũng như chống giặc ngoại xâm.', 'TrungBinh');

-- === ĐỀ 3: SỬ 10 - BÀI 3 (20 câu) ===
INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(3, 'Khái niệm "dân tộc" trong tiếng Việt hiện nay được sử dụng theo những nghĩa nào?',
 'Dân tộc - quốc gia và dân tộc - tộc người.',
 'Dân tộc đa số và dân tộc thiểu số.',
 'Dân tộc miền núi và dân tộc đồng bằng.',
 'Dân tộc - tộc người và dân tộc - ngữ hệ.',
 'A', 'Trong tiếng Việt, từ "dân tộc" mang hai nghĩa chính: nghĩa rộng chỉ cộng đồng quốc gia (dân tộc Việt Nam) và nghĩa hẹp chỉ từng cộng đồng tộc người cụ thể (như dân tộc Kinh, Tày, Thái, Mường...).', 'De'),

(3, 'Thành phần dân tộc theo dân số ở Việt Nam hiện nay được chia thành mấy nhóm?',
 'Hai nhóm.',
 'Ba nhóm.',
 'Bốn nhóm.',
 'Năm nhóm.',
 'A', 'Xét theo quy mô dân số, thành phần dân tộc ở Việt Nam được chia thành 2 nhóm là dân tộc đa số (dân tộc Kinh chiếm trên 85% dân số) và 53 dân tộc thiểu số.', 'De'),

(3, 'Hiện nay ở Việt Nam có bao nhiêu dân tộc?',
 '50 dân tộc.',
 '52 dân tộc.',
 '54 dân tộc.',
 '56 dân tộc.',
 'C', 'Theo danh mục chính thức của Nhà nước Việt Nam, nước ta có 54 dân tộc anh em cùng sinh sống đoàn kết trên lãnh thổ.', 'De'),

(3, 'Hiện nay, ở Việt Nam có bao nhiêu ngữ hệ?',
 'Ba.',
 'Bốn.',
 'Năm.',
 'Sáu.',
 'C', 'Ngôn ngữ của 54 dân tộc Việt Nam thuộc về 5 ngữ hệ khác nhau: Nam Á, Thái - Ka-đai, H''Mông - Dao, Nam Đảo và Hán - Tạng.', 'De'),

(3, 'Hiện nay, ở Việt Nam có bao nhiêu nhóm ngôn ngữ?',
 'Năm.',
 'Sáu.',
 'Bảy.',
 'Tám.',
 'D', 'Trong 5 ngữ hệ ở Việt Nam, các dân tộc được phân loại cụ thể thành 8 nhóm ngôn ngữ: Việt - Mường, Môn - Khơ-me, Tày - Thái, Ka-đai, H''Mông - Dao, Tạng - Miến, Hán và Nam Đảo.', 'TrungBinh'),

(3, 'Hoạt động kinh tế chính của người Kinh là',
 'buôn bán đường biển.',
 'sản xuất thủ công nghiệp.',
 'sản xuất nông nghiệp.',
 'buôn bán đường bộ.',
 'C', 'Từ truyền thống lâu đời, người Kinh sinh sống chủ yếu ở các vùng đồng bằng châu thổ nên hoạt động kinh tế chủ đạo là sản xuất nông nghiệp trồng lúa nước.', 'De'),

(3, 'Nội dung nào sau đây phản ánh điểm tương đồng về sản xuất nông nghiệp của người Kinh và các dân tộc thiểu số ở Việt Nam?',
 'Canh tác lúa và các cây lương thực.',
 'Chủ yếu canh tác ở nương rẫy.',
 'Canh tác lúa bằng ruộng bậc thang.',
 'Chủ yếu canh tác ở đồng bằng.',
 'A', 'Dù phương thức canh tác khác nhau theo địa hình (ruộng nước đồng bằng, nương rẫy hay ruộng bậc thang), điểm chung cơ bản của người Kinh và các dân tộc thiểu số là đều lấy trồng lúa và các cây lương thực làm gốc.', 'TrungBinh'),

(3, 'Nội dung nào sau đây không phản ánh đúng vai trò của các nghề thủ công đối với đời sống kinh tế - xã hội của người Việt?',
 'Đáp ứng nhu cầu của người dân.',
 'Tạo ra nguồn hàng hóa xuất khẩu.',
 'Đem lại việc làm cho người dân.',
 'Là động lực chính phát triển kinh tế.',
 'D', 'Nghề thủ công giúp đáp ứng tiêu dùng, tạo việc làm và nguồn hàng xuất khẩu, nhưng trong xã hội truyền thống Việt Nam nông nghiệp mới giữ vai trò nền tảng chủ đạo chứ không phải thủ công nghiệp là động lực chính.', 'TrungBinh'),

(3, 'Bữa ăn truyền thống của người Kinh bao gồm',
 'thịt, cá, rau.',
 'cơm, rau, cá.',
 'cơm, thịt, hải sản.',
 'ngô, khoai, sắn.',
 'B', 'Gắn liền với nền văn minh lúa nước và hệ thống sông ngòi phong phú, cơ cấu bữa ăn truyền thống đặc trưng của người Kinh là cơm, rau và cá.', 'De'),

(3, 'Các dân tộc thiểu số ở Việt Nam chủ yếu vận chuyển đồ bằng',
 'gùi.',
 'ô tô.',
 'địu.',
 'tàu hỏa.',
 'A', 'Do đặc thù địa hình đồi núi dốc và đường nhỏ hẹp, đồng bào nhiều dân tộc thiểu số truyền thống sử dụng chiếc gùi đan bằng mây, tre để vận chuyển nông sản và đồ đạc.', 'De'),

(3, 'Dân tộc có số lượng đông nhất ở Việt Nam hiện nay là',
 'dân tộc Tày.',
 'dân tộc Thái.',
 'dân tộc Mường.',
 'dân tộc Kinh.',
 'D', 'Trong 54 dân tộc Việt Nam, dân tộc Kinh (Việt) có số dân đông nhất, chiếm khoảng hơn 85% tổng dân số cả nước.', 'De'),

(3, 'Chọn cụm từ thích hợp điền vào chỗ chấm để hoàn thiện khái niệm sau: "......là một nhóm các ngôn ngữ có cùng nguồn gốc, có những đặc điểm tương đồng về ngữ âm, thanh điệu, cú pháp và vốn từ vị cơ bản".',
 'Ngữ hệ.',
 'Tiếng nói.',
 'Chữ viết.',
 'Ngôn từ.',
 'A', 'Theo định nghĩa ngôn ngữ học trong SGK Lịch sử 10, ngữ hệ (hay họ ngôn ngữ) là nhóm các ngôn ngữ có cùng nguồn gốc lịch sử và chia sẻ nhiều nét tương đồng về ngữ âm, thanh điệu, cú pháp và vốn từ cơ bản.', 'TrungBinh'),

(3, 'Tiếng Việt thuộc ngữ hệ nào sau đây?',
 'Ngữ hệ H''Mông - Dao.',
 'Ngữ hệ Nam Á.',
 'Ngữ hệ Hán - Tạng.',
 'Ngữ hệ Thái - Ka-đai.',
 'B', 'Tiếng Việt thuộc nhóm ngôn ngữ Việt - Mường, nằm trong ngữ hệ Nam Á (cùng với nhóm Môn - Khơ-me).', 'De'),

(3, 'Nhóm ngôn ngữ Việt - Mường thuộc ngữ hệ nào sau đây?',
 'Nam Á.',
 'Nam Đảo.',
 'Thái - Ka-đai.',
 'Hán - Tạng.',
 'A', 'Nhóm ngôn ngữ Việt - Mường (bao gồm tiếng Việt, tiếng Mường, tiếng Thổ, tiếng Chứt) trực thuộc ngữ hệ Nam Á.', 'De'),

(3, 'Ngôn ngữ chính thức của nhà nước Việt Nam hiện nay là',
 'tiếng Thái.',
 'tiếng Môn.',
 'tiếng Hán.',
 'tiếng Việt.',
 'D', 'Hiến pháp và pháp luật Việt Nam quy định tiếng Việt là ngôn ngữ quốc gia, được sử dụng chính thức trong quản lý nhà nước, giáo dục và giao tiếp chung của cộng đồng 54 dân tộc.', 'De'),

(3, 'Một trong những đặc điểm cư trú của các dân tộc ở Việt Nam là',
 'vừa tập trung vừa xen kẽ.',
 'chỉ sinh sống ở đồng bằng.',
 'chỉ sinh sống ở miền núi.',
 'chủ yếu sinh sống ở hải đảo.',
 'A', 'Các dân tộc Việt Nam phân bố vừa có vùng tập trung truyền thống (miền núi phía Bắc, Tây Nguyên, đồng bằng...), vừa sống đan xen lẫn nhau trên nhiều địa bàn.', 'De'),

(3, 'Nội dung nào sau đây phản ánh đúng hoạt động sản xuất của hầu hết các dân tộc ở Việt Nam?',
 'Thương nghiệp đường biển là ngành kinh tế chính.',
 'Nông nghiệp có vai trò bổ trợ cho thủ công nghiệp.',
 'Kết hợp trồng trọt với chăn nuôi gia súc, gia cầm.',
 'Chăn nuôi gia súc, gia cầm là ngành kinh tế chủ đạo.',
 'C', 'Hoạt động kinh tế truyền thống phổ biến của hầu hết các dân tộc Việt Nam là sản xuất nông nghiệp kết hợp chặt chẽ giữa trồng trọt (lương thực, hoa màu) với chăn nuôi gia súc, gia cầm.', 'TrungBinh'),

(3, 'Lương thực chính của các dân tộc ở Việt Nam là',
 'thịt, cá.',
 'rau, củ.',
 'cá, rau.',
 'lúa, ngô.',
 'D', 'Nguồn lương thực chủ yếu nuôi sống cư dân các dân tộc Việt Nam từ xưa đến nay là lúa (lúa nước, lúa nương) và ngô, bên cạnh các loại khoai, sắn.', 'De'),

(3, 'Nhà ở của người Kinh, Hoa và Chăm chủ yếu là loại nhà nào?',
 'Nhà sàn.',
 'Nhà thuyền.',
 'Nhà rông.',
 'Nhà trệt.',
 'D', 'Sinh sống chủ yếu ở vùng đồng bằng và ven biển, người Kinh, người Hoa và người Chăm (ở Nam Trung Bộ) truyền thống ở nhà trệt xây hoặc dựng sát mặt đất.', 'De'),

(3, 'Nhận định nào sau đây là không đúng về trang phục của các dân tộc ở Việt Nam?',
 'Chủ yếu vay mượn từ bên ngoài.',
 'Phong phú về hoa văn trang trí.',
 'Đa dạng về kiểu dáng và màu sắc.',
 'Thể hiện tập quán của mỗi dân tộc.',
 'A', 'Trang phục truyền thống của 54 dân tộc Việt Nam do chính đồng bào sáng tạo phù hợp với điều kiện khí hậu, lao động và thẩm mỹ riêng, rất giàu bản sắc dân tộc chứ không phải chủ yếu vay mượn từ bên ngoài.', 'TrungBinh');

-- === ĐỀ 4: SỬ 11 - BÀI 1 (20 câu) ===
INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(4, 'Yếu tố địa lí nào khiến Việt Nam thường xuyên trở thành đối tượng nhòm ngó, xâm lược của các thế lực ngoại bang trong lịch sử?',
 'Nằm sâu trong lục địa, hoàn toàn cách biệt với biển lớn.',
 'Có vị trí địa chiến lược quan trọng, án ngữ cầu nối giữa Đông Nam Á lục địa và hải đảo.',
 'Diện tích lãnh thổ lớn nhất khu vực châu Á.',
 'Địa hình chỉ toàn đồng bằng bằng phẳng, không có đồi núi.',
 'B', 'Việt Nam nằm ở khu vực Đông Nam Á, tiếp giáp Biển Đông, là cầu nối giữa Trung Quốc với Đông Nam Á và án ngữ các tuyến hàng hải quốc tế nên có vị trí địa chiến lược rất quan trọng.', 'De'),

(4, 'Chiến thắng nào năm 938 đã chấm dứt hoàn toàn thời kì Bắc thuộc kéo dài hơn 1.000 năm, mở ra kỉ nguyên độc lập, tự chủ lâu dài cho dân tộc?',
 'Chiến thắng Bạch Đằng do Ngô Quyền lãnh đạo.',
 'Chiến thắng Chi Lăng do Lê Lợi lãnh đạo.',
 'Chiến thắng Rạch Gầm – Xoài Mút do Nguyễn Huệ lãnh đạo.',
 'Chiến thắng Đống Đa do vua Quang Trung lãnh đạo.',
 'A', 'Năm 938, Ngô Quyền dùng trận địa cọc ngầm trên sông Bạch Đằng đánh tan quân Nam Hán, chấm dứt hơn 10 thế kỉ đô hộ của phong kiến phương Bắc.', 'De'),

(4, 'Trong cuộc kháng chiến chống quân Tống xâm lược lần thứ nhất (năm 981), người lãnh đạo quân dân Đại Cồ Việt giành thắng lợi là',
 'Ngô Quyền.',
 'Đinh Bộ Lĩnh.',
 'Lê Hoàn.',
 'Lý Thường Kiệt.',
 'C', 'Năm 981, trước cuộc xâm lược của nhà Tống, vua Lê Hoàn (Lê Đại Hành) đã trực tiếp chỉ huy quân dân Đại Cồ Việt đánh bại quân Tống ở Bạch Đằng và Chi Lăng.', 'De'),

(4, 'Chủ trương quân sự độc đáo "Tiên phát chế nhân" (ngồi yên đợi giặc không bằng đem quân đánh trước để chặn thế mạnh của giặc) gắn liền với vị danh tướng nào?',
 'Trần Quốc Tuấn trong kháng chiến chống Mông – Nguyên.',
 'Lý Thường Kiệt trong kháng chiến chống Tống (1075–1077).',
 'Lê Lợi trong khởi nghĩa Lam Sơn.',
 'Quang Trung trong kháng chiến chống Thanh.',
 'B', 'Cuối năm 1075, Lý Thường Kiệt chủ động đưa quân sang đất Tống đánh phá các căn cứ xuất phát xâm lược (Ung Châu, Khâm Châu, Liêm Châu) nhằm làm suy yếu đối phương trước khi về phòng thủ ở sông Như Nguyệt.', 'TrungBinh'),

(4, 'Trong ba lần kháng chiến chống quân xâm lược Mông – Nguyên (1258–1288), nhà Trần đã vận dụng kế sách nào để làm tiêu hao sinh lực địch?',
 'Đánh nhanh thắng nhanh ngay tại biên giới phía Bắc.',
 'Cố thủ hoàn toàn trong kinh thành Thăng Long.',
 'Kêu gọi quân đội nước ngoài sang trợ chiến.',
 'Thực hiện "vườn không nhà trống", rút lui chiến lược rồi phản công đúng thời cơ.',
 'D', 'Khi thế giặc đang mạnh, quân dân nhà Trần chủ động rút khỏi Thăng Long và thực hiện "vườn không nhà trống" cắt nguồn lương thảo của địch, chờ thời cơ địch mệt mỏi để phản công quyết định.', 'TrungBinh'),

(4, 'Hội nghị nào thời Trần đã thể hiện quyết tâm sắt đá "Đánh!" của các bô lão đại diện cho ý chí toàn dân trước nạn ngoại xâm?',
 'Hội nghị Diên Hồng (năm 1285).',
 'Hội nghị Bình Than (năm 1282).',
 'Hội nghị Tân Trào (năm 1945).',
 'Hội nghị Thành lập Đảng (năm 1930).',
 'A', 'Đầu năm 1285, trước cuộc xâm lược lần thứ hai của quân Nguyên, vua Trần Nhân Tông triệu tập Hội nghị Diên Hồng hỏi ý kiến các bô lão cả nước, tất cả đều đồng thanh hô "Đánh!".', 'De'),

(4, 'Chiến thắng Rạch Gầm – Xoài Mút (tháng 1/1785) của quân Tây Sơn do Nguyễn Huệ chỉ huy đã đánh tan đội quân xâm lược nào?',
 'Quân Minh.',
 'Quân Thanh.',
 'Quân Xiêm.',
 'Quân Nam Hán.',
 'C', 'Đầu năm 1785, Nguyễn Huệ bố trí trận địa mai phục trên sông Tiền (đoạn Rạch Gầm – Xoài Mút, Tiền Giang), đánh tan 5 vạn quân Xiêm do Nguyễn Ánh cầu viện.', 'De'),

(4, 'Cuộc tiến công thần tốc mùa Xuân năm 1789 của nghĩa quân Tây Sơn do vua Quang Trung chỉ huy gắn liền với thắng lợi vang dội nào?',
 'Chiến thắng Đông Bộ Đầu.',
 'Chiến thắng Ngọc Hồi – Đống Đa.',
 'Chiến thắng Chi Lăng – Xương Giang.',
 'Chiến thắng Chương Dương – Hàm Tử.',
 'B', 'Đêm 30 đến mùng 5 Tết Kỷ Dậu (1789), vua Quang Trung chỉ huy quân Tây Sơn thần tốc tiến ra Thăng Long, giành thắng lợi quyết định tại Ngọc Hồi – Đống Đa, đánh tan 29 vạn quân Thanh.', 'De'),

(4, 'Nguyên nhân chủ quan quan trọng nhất dẫn đến thất bại của cuộc kháng chiến chống quân Minh do nhà Hồ lãnh đạo (1406–1407) là gì?',
 'Nhà Hồ không tập hợp và phát huy được sức mạnh đoàn kết của toàn dân.',
 'Quân nhà Hồ chưa được trang bị bất kì vũ khí nào.',
 'Địa hình nước ta không thuận lợi cho phòng thủ.',
 'Nhà Hồ không xây dựng thành lũy phòng ngự.',
 'A', 'Dù có thành Tây Đô kiên cố và súng thần cơ, nhưng triều Hồ không được lòng dân, chỉ dựa vào quân đội triều đình và phòng ngự bị động nên nhanh chóng thất bại trước quân Minh.', 'TrungBinh'),

(4, 'Cuộc kháng chiến chống thực dân Pháp của triều đình nhà Nguyễn (1858–1884) không thành công chủ yếu xuất phát từ nguyên nhân nào?',
 'Nhân dân cả nước không chịu đứng lên chống Pháp.',
 'Nước ta không có lực lượng quân đội chính quy.',
 'Thực dân Pháp được sự giúp đỡ trực tiếp của nhà Thanh.',
 'Triều đình nhà Nguyễn bảo thủ, thiếu quyết tâm kháng chiến, đường lối quân sự sai lầm.',
 'D', 'Mặc dù nhân dân và nhiều tướng lĩnh chiến đấu rất anh dũng, triều đình nhà Nguyễn lại có tư tưởng chủ hòa, nhu nhược, bỏ lỡ thời cơ phản công và lần lượt kí các hiệp ước đầu hàng.', 'TrungBinh'),

(4, 'Bài học kinh nghiệm xuyên suốt, mang ý nghĩa quyết định nhất được rút ra từ các cuộc chiến tranh bảo vệ Tổ quốc trong lịch sử Việt Nam là',
 'chỉ dựa vào vũ khí hiện đại của phương Tây.',
 'tập trung xây dựng nhiều thành lũy kiên cố ở đồng bằng.',
 'xây dựng và phát huy sức mạnh khối đại đoàn kết toàn dân tộc.',
 'chờ đợi sự viện trợ quân sự từ các nước láng giềng.',
 'C', 'Thực tiễn lịch sử chứng minh: khi nào tập hợp được lòng dân và phát huy sức mạnh toàn dân tộc thì thắng lợi (Lý, Trần, Tây Sơn); khi nào xa rời nhân dân thì thất bại (An Dương Vương, nhà Hồ, nhà Nguyễn).', 'De'),

(4, 'Trong sự nghiệp xây dựng và bảo vệ Tổ quốc hiện nay, bài học từ truyền thống chống ngoại xâm của dân tộc được vận dụng trực tiếp vào chủ trương nào?',
 'Kết hợp chặt chẽ phát triển kinh tế – xã hội với củng cố quốc phòng, an ninh.',
 'Dừng giao lưu hợp tác quốc tế để bảo đảm an toàn biên giới.',
 'Chỉ chú trọng phát triển quân sự, hạn chế phát triển kinh tế.',
 'Chỉ tập trung bảo vệ vùng đồng bằng, bỏ qua biển đảo.',
 'A', 'Kế thừa truyền thống "ngụ binh ư nông" và "dựng nước đi đôi với giữ nước", Việt Nam hiện nay kết hợp chặt chẽ phát triển kinh tế với tăng cường quốc phòng – an ninh và mở rộng đối ngoại hòa bình.', 'TrungBinh'),

(4, 'Chiến tranh bảo vệ Tổ quốc có vai trò quan trọng hàng đầu đối với lịch sử dân tộc Việt Nam vì',
 'giúp nước ta mở rộng lãnh thổ ra toàn châu Á.',
 'làm thay đổi hoàn toàn chế độ chính trị ở các nước láng giềng.',
 'làm suy yếu nền kinh tế nông nghiệp truyền thống.',
 'giữ vững độc lập, chủ quyền, thống nhất lãnh thổ và bảo tồn bản sắc văn hóa dân tộc.',
 'D', 'Thắng lợi của các cuộc chiến tranh bảo vệ Tổ quốc đã bảo vệ sự tồn vong của quốc gia, tạo môi trường hòa bình để xây dựng đất nước và giữ gìn bản sắc văn hóa Việt Nam.', 'De'),

(4, 'Bài thơ nào được coi là bản Tuyên ngôn Độc lập đầu tiên của Việt Nam, vang lên trên phòng tuyến sông Như Nguyệt năm 1077?',
 'Bình Ngô đại cáo.',
 'Nam quốc sơn hà.',
 'Hịch tướng sĩ.',
 'Tuyên ngôn Độc lập.',
 'B', 'Bài thơ thần "Nam quốc sơn hà" vang lên trong cuộc kháng chiến chống Tống trên phòng tuyến Như Nguyệt (1077) khẳng định chủ quyền thiêng liêng của quốc gia Đại Việt.', 'De'),

(4, 'Điểm chung về nghệ thuật quân sự giúp dân tộc Việt Nam nhiều lần đánh thắng các đạo quân xâm lược đông và mạnh hơn gấp nhiều lần là gì?',
 'Lấy nhỏ thắng lớn, lấy ít địch nhiều, kết hợp chiến tranh nhân dân và đánh vào chỗ yếu của địch.',
 'Chỉ sử dụng thủy quân đánh nhau ngoài khơi xa.',
 'Chủ yếu phòng ngự thụ động chờ đối phương tự rút quân.',
 'Dựa hoàn toàn vào thành quách kiên cố ở kinh đô.',
 'A', 'Nghệ thuật quân sự đặc sắc của Việt Nam là chiến tranh nhân dân toàn dân đánh giặc, lấy nhỏ thắng lớn, lấy yếu thắng mạnh, biết chuyển hóa thế trận và chọn đúng thời cơ quyết chiến.', 'Kho'),

(4, 'Bài thơ "Hịch tướng sĩ" nhằm khích lệ tinh thần chiến đấu quyết tử bảo vệ non sông trước giặc Nguyên – Mông là tác phẩm của ai?',
 'Trần Quốc Tuấn (Trần Hưng Đạo).',
 'Lý Thường Kiệt.',
 'Phạm Ngũ Lão.',
 'Nguyễn Trãi.',
 'A', 'Trước cuộc kháng chiến chống quân Nguyên lần thứ hai (1285), Hưng Đạo Đại vương Trần Quốc Tuấn đã soạn "Hịch tướng sĩ" để giáo dục lòng yêu nước và nâng cao sĩ khí cho quân sĩ nhà Trần.', 'De'),

(4, 'Trong cuộc kháng chiến chống quân xâm lược Nguyên năm 1285, quân dân nhà Trần đã giành chiến thắng vang dội ở các trận quyết chiến nào?',
 'Tây Kết, Hàm Tử, Chương Dương và Thăng Long.',
 'Ngọc Hồi, Đống Đa và Rạch Gầm – Xoài Mút.',
 'Chi Lăng – Xương Giang và Tốt Động – Chúc Động.',
 'Bạch Đằng năm 938 và Bạch Đằng năm 981.',
 'A', 'Mùa hè năm 1285, quân dân nhà Trần tổng phản công đánh bại quân Nguyên liên tiếp tại Tây Kết, Hàm Tử, Chương Dương, giải phóng kinh thành Thăng Long.', 'TrungBinh'),

(4, 'Cuộc kháng chiến chống quân xâm lược Tống năm 1075–1077 do Lý Thường Kiệt chỉ huy kết thúc thắng lợi tại phòng tuyến nào?',
 'Phòng tuyến sông Như Nguyệt (sông Cầu).',
 'Phòng tuyến thành Đa Bang.',
 'Phòng tuyến sông Gianh.',
 'Phòng tuyến thành Cổ Loa.',
 'A', 'Đầu năm 1077, quân dân nhà Lý chặn đứng và đánh bại cuộc tiến công của quân Tống trên phòng tuyến sông Như Nguyệt, buộc nhà Tống phải chấp nhận giảng hòa và rút quân.', 'De'),

(4, 'Một trong những bài học rút ra từ thất bại của nước Âu Lạc trước cuộc xâm lược của Triệu Đà (năm 179 TCN) là gì?',
 'Luôn nêu cao tinh thần cảnh giác trước âm mưu chia rẽ nội bộ và giữ vững lòng dân.',
 'Không cần xây dựng thành lũy hay chế tạo vũ khí phòng ngự.',
 'Phải nhanh chóng đầu hàng khi kẻ thù cầu hòa.',
 'Chỉ dựa vào địa hình đồi núi mà không cần tổ chức quân đội.',
 'A', 'Thất bại của An Dương Vương trước Triệu Đà để lại bài học sâu sắc về việc không được chủ quan mất cảnh giác trước âm mưu thâm độc của kẻ thù và phải giữ được sự đoàn kết tin cậy trong nội bộ.', 'TrungBinh'),

(4, 'Chiến thắng nào năm 1426 trong khởi nghĩa Lam Sơn đã làm phá sản hoàn toàn kế hoạch phản công của viện binh nhà Minh do Vương Thông chỉ huy?',
 'Chiến thắng Tốt Động – Chúc Động.',
 'Chiến thắng Đông Bộ Đầu.',
 'Chiến thắng Bình Lệ Nguyên.',
 'Chiến thắng Vân Đồn.',
 'A', 'Tháng 11/1426, nghĩa quân Lam Sơn phục kích đánh tan hàng vạn quân Minh tại Tốt Động – Chúc Động (Hà Nội), đẩy quân Minh vào thế bị động co cụm cố thủ chờ viện binh.', 'TrungBinh');

-- === ĐỀ 5: SỬ 11 - BÀI 2 (19 câu) ===
INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(5, 'Cuộc khởi nghĩa của Bà Triệu chống lại chính quyền cai trị nào?',
 'Nhà Hán',
 'Nhà Ngô',
 'Nhà Lương',
 'Nhà Tuỳ',
 'B', 'Năm 248, Triệu Thị Trinh (Bà Triệu) lãnh đạo nhân dân Cửu Chân nổi dậy chống lại ách đô hộ tàn bạo của chính quyền Đông Ngô.', 'De'),

(5, 'Cuộc khởi nghĩa của Lý Bí chống lại chính quyền cai trị nào?',
 'Nhà Hán',
 'Nhà Ngô',
 'Nhà Lương',
 'Nhà Tuỳ, nhà Đường',
 'C', 'Năm 542, Lý Bí phất cờ khởi nghĩa chống lại chính quyền đô hộ của nhà Lương, giành thắng lợi và lập nên nhà nước Vạn Xuân vào năm 544.', 'De'),

(5, '"Con gái nước ta, nhiều người hùng dũng khác thường. Bà Triệu Ẩu cũng là người sánh vai được với Hai Bà Trưng". Đây là câu nói của vị vua nào?',
 'Tự Đức',
 'Lý Thường Kiệt',
 'Quang Trung',
 'Lê Lợi',
 'A', 'Câu nhận xét nổi tiếng ca ngợi tinh thần quật khởi của phụ nữ Việt Nam gắn với tên tuổi Hai Bà Trưng và Bà Triệu này được vua Tự Đức (triều Nguyễn) nêu trong Khâm định Việt sử thông giám cương mục.', 'TrungBinh'),

(5, 'Năm 542-543 diễn ra sự kiện gì?',
 'Lý Bí lãnh đạo nhân dân khởi nghĩa. Nghĩa quân giành được nhiều quận huyện',
 'Lý Bí lên ngôi vua, thiết lập triều đình, đặt tên nước là Vạn Xuân',
 'Triệu Quang Phục lên làm vua nước Vạn Xuân',
 'Nhà Tùy đưa quân sang xâm lược, nhà nước Vạn Xuân chấm dứt',
 'A', 'Từ mùa xuân năm 542 đến 543, nghĩa quân Lý Bí nổi dậy đánh chiếm thành Long Biên và nhiều quận huyện ở Giao Châu, đánh tan quân phản công của nhà Lương trước khi dựng nước Vạn Xuân năm 544.', 'TrungBinh'),

(5, 'Cuộc khởi nghĩa của Phùng Hưng chống lại chính quyền cai trị nào?',
 'Nhà Hán',
 'Nhà Đường',
 'Nhà Lương',
 'Nhà Tuỳ',
 'B', 'Cuối thế kỉ VIII (khoảng năm 776–791), Phùng Hưng lãnh đạo nhân dân Đường Lâm khởi nghĩa đánh chiếm phủ thành Tống Bình, chống lại ách đô hộ của nhà Đường.', 'De'),

(5, 'Cuộc khởi nghĩa Lam Sơn giành thắng lợi đã',
 'Chấm dứt thời kì đô hộ của nhà Minh, khôi phục nền độc lập dân tộc',
 'Đập tan âm mưu thủ tiêu nền văn hoá Đại Việt',
 'Mở ra thời kì phát triển mới của đất nước',
 'Tất cả các đáp án trên.',
 'D', 'Thắng lợi của khởi nghĩa Lam Sơn (1418–1427) đã kết thúc 20 năm đô hộ của nhà Minh, bảo vệ và phục hưng văn hóa Đại Việt, đồng thời mở ra thời kì phát triển thịnh đạt của vương triều Lê sơ.', 'De'),

(5, 'Những năm đầu của cuộc khởi nghĩa Lam Sơn là vào giai đoạn nào?',
 '1418-1423',
 '1423-1424',
 '1424-1425',
 '1426-1428',
 'A', 'Giai đoạn 1418–1423 là thời kì đầu đầy gian khổ của nghĩa quân Lam Sơn tại vùng núi rừng Thanh Hóa, với ba lần rút lên núi Chí Linh.', 'De'),

(5, 'Đầu thế kỉ VII diễn ra sự kiện gì?',
 'Lý Bí lãnh đạo nhân dân khởi nghĩa. Nghĩa quân giành được nhiều quận huyện',
 'Lý Bí lên ngôi vua, thiết lập triều đình, đặt tên nước là Vạn Xuân',
 'Triệu Quang Phục lên làm vua nước Vạn Xuân',
 'Nhà Tùy đưa quân sang xâm lược, nhà nước Vạn Xuân chấm dứt',
 'D', 'Năm 602 (đầu thế kỉ VII), nhà Tùy đưa quân sang xâm lược nước Vạn Xuân dưới thời Hậu Lý Nam Đế (Lý Phật Tử), khiến nhà nước Vạn Xuân chấm dứt.', 'TrungBinh'),

(5, 'Chiến thắng nào đã kết thúc hoàn toàn hơn 1.000 năm đô hộ của phong kiến phương Bắc, mở ra thời kì độc lập, tự chủ lâu dài của dân tộc?',
 'Cuộc nổi dậy năm 931 do Khúc Thừa Dụ lãnh đạo',
 'Trận chiến trên sông Bạch Đằng năm 938 do Ngô Quyền lãnh đạo.',
 'Trận chiến trên sông Bạch Đằng năm 981 do Lê Hoàn lãnh đạo',
 'Trận chiến chống quân Tống xâm lược năm 1077 do Lý Thường Kiệt lãnh đạo',
 'B', 'Chiến thắng Bạch Đằng năm 938 của Ngô Quyền đã chấm dứt vĩnh viễn hơn 1.000 năm Bắc thuộc, mở đầu kỉ nguyên độc lập tự chủ lâu dài của dân tộc Việt Nam.', 'De'),

(5, 'Giai đoạn tạm hoãn của cuộc khởi nghĩa Lam Sơn là vào giai đoạn nào?',
 '1418-1423',
 '1423-1424',
 '1424-1425',
 '1426-1428',
 'B', 'Từ tháng 5/1423 đến cuối năm 1424, Lê Lợi chủ động đề nghị tạm hòa với quân Minh để giữ gìn, củng cố lực lượng trước khi chuyển sang giai đoạn tiến công mới.', 'TrungBinh'),

(5, 'Cuộc khởi nghĩa Lam Sơn kéo dài trong khoảng bao nhiêu năm:',
 '10 năm',
 '15 năm',
 '20 năm',
 '5 năm',
 'A', 'Khởi nghĩa Lam Sơn bùng nổ từ đầu năm 1418 và kết thúc thắng lợi hoàn toàn vào cuối năm 1427, kéo dài 10 năm ròng rã.', 'De'),

(5, 'Giai đoạn 1424 – 1425 là giai đoạn nào của khởi nghĩa Lam Sơn?',
 'Giai đoạn tiến quân ra Bắc, khởi nghĩa toàn thắng',
 'Giai đoạn mở rộng hoạt động và giành những thắng lợi đầu tiên',
 'Giai đoạn tạm hoà hoãn',
 'Những năm đầu của cuộc khởi nghĩa.',
 'B', 'Theo kế sách của Nguyễn Chích, từ cuối năm 1424 đến 1425 nghĩa quân tiến vào Nghệ An, giải phóng hàng loạt châu huyện rộng lớn từ Thanh Hóa vào đến Thuận Hóa.', 'TrungBinh'),

(5, 'Cuộc khởi nghĩa Lam Sơn đã chấm dứt bao nhiêu năm đô hộ của nhà Minh?',
 '10 năm',
 '15 năm',
 '20 năm',
 '25 năm',
 'C', 'Nhà Minh đô hộ nước ta từ năm 1407 (sau khi nhà Hồ thất bại) đến năm 1427 (khi khởi nghĩa Lam Sơn thắng lợi), kéo dài tròn 20 năm.', 'De'),

(5, 'Khởi nghĩa Tây Sơn bùng nổ vào thời gian nào?',
 'Năm 1771',
 'Năm 1772',
 'Năm 1773',
 'Năm 1774',
 'A', 'Mùa xuân năm 1771, ba anh em Nguyễn Nhạc, Nguyễn Huệ, Nguyễn Lữ dựng cờ khởi nghĩa ở vùng Tây Sơn thượng đạo (nay thuộc Gia Lai và Bình Định).', 'De'),

(5, 'Ý nghĩa lịch sử của phong trào Tây Sơn là gì?',
 'Phong trào đã lật đổ các chính quyền phong kiến Nguyễn – Trịnh, xoá bỏ tình trạng chia cắt đất nước',
 'Phong trào đánh tan các thế lực ngoại xâm hùng mạnh, bảo vệ vững chắc nền độc lập dân tộc và chủ quyền lãnh thổ của Tổ quốc.',
 'Phong trào để lại bài học cho chính quyền sau này, đó là phải thật nhẫn tâm, tàn độc.',
 'Cả A và B.',
 'D', 'Phong trào Tây Sơn vừa hoàn thành sự nghiệp bước đầu thống nhất đất nước sau hơn hai thế kỉ chia cắt Đàng Trong – Đàng Ngoài, vừa đánh tan hai đạo quân xâm lược Xiêm và Thanh.', 'De'),

(5, 'Tình hình ở Đàng Ngoài như thế nào vào khoảng những năm 30 của thế kỉ XVIII:',
 'Chính quyền Trịnh - Lê suy thoái, không chăm lo đời sống nhân dân',
 'Mất mùa, đói kém diễn ra thường xuyên',
 'Các cuộc khởi nghĩa liên tục bùng nổ',
 'A,B,C đúng',
 'D', 'Vào những năm 30 của thế kỉ XVIII, chính quyền vua Lê – chúa Trịnh mục nát, kinh tế kiệt quệ, mất mùa đói kém liên miên làm bùng nổ nhiều cuộc khởi nghĩa nông dân ở Đàng Ngoài.', 'De'),

(5, 'Chính quyền họ Nguyễn ở Đàng Trong suy yếu dần vào thời gian nào?',
 'Đầu thế kỉ XVIII',
 'Giữa thế kỉ XVIII',
 'Nửa cuối thế kỉ XVIII',
 'Cuối thế kỉ XVIII',
 'D', 'Từ nửa sau đến cuối thế kỉ XVIII, chính quyền chúa Nguyễn ở Đàng Trong lâm vào khủng hoảng trầm trọng do nạn tham nhũng của quyền thần Trương Phúc Loan và sưu cao thuế nặng.', 'TrungBinh'),

(5, 'Sự nghiệp thống nhất đất nước của nghĩa quân Tây Sơn bước đầu được hoàn thành khi quân Tây Sơn',
 'Đánh bại quân xâm lược Xiêm.',
 'Đánh bại quân xâm lược Thanh.',
 'Đánh đổ chính quyền chúa Nguyễn.',
 'Đánh đổ chính quyền Lê-Trịnh.',
 'D', 'Sau khi lật đổ chúa Nguyễn ở Đàng Trong (1777), đến năm 1786 Nguyễn Huệ tiến quân ra Bắc lật đổ chính quyền chúa Trịnh rồi giao lại Bắc Hà cho vua Lê, bước đầu chấm dứt tình trạng chia cắt Đàng Trong – Đàng Ngoài.', 'TrungBinh'),

(5, 'Tổ tiên của Nguyễn Nhạc, Nguyễn Huệ, Nguyễn Lữ ở đâu?',
 'Bình Định',
 'Thanh Hóa',
 'Nghệ An',
 'Hà Tĩnh',
 'C', 'Tổ tiên của ba anh em Tây Sơn vốn họ Hồ ở huyện Hưng Nguyên (tỉnh Nghệ An), sau bị chúa Nguyễn đưa vào khai khẩn đất Đàng Trong ở Quy Nhơn (Bình Định) và đổi sang họ Nguyễn.', 'TrungBinh');

-- === ĐỀ 6: SỬ 11 - BÀI 3 (20 câu) ===
INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(6, 'Thành Tây Đô được xây dựng vào thời gian nào?',
 'Thế kỉ XIV',
 'Thế kỉ XV',
 'Thế kỉ XVI',
 'Thế kỉ XVII',
 'A', 'Thành Tây Đô (Thành nhà Hồ, thuộc huyện Vĩnh Lộc, tỉnh Thanh Hóa) được Hồ Quý Ly cho xây dựng năm 1397 — tức cuối thế kỉ XIV.', 'De'),

(6, 'Nhà Hồ thành lập khi nào?',
 'Sau khi nhà Trần ngày càng suy yếu.',
 'Trong khi nhà Trần mới thành lập không lâu.',
 'Trong khi nhà Trần bắt đầu suy yếu.',
 'Trong khi nhà Trần hưng thịnh.',
 'A', 'Cuối thế kỉ XIV, vương triều Trần ngày càng suy yếu và khủng hoảng sâu sắc trên mọi mặt, tạo điều kiện cho Hồ Quý Ly thâu tóm quyền lực và lập nên triều Hồ vào năm 1400.', 'De'),

(6, 'Ý nào dưới đây không phải lợi thế giúp Hồ Quý Ly thâu tóm quyền lực?',
 'Tầng lớp quý tộc ăn chơi, hưởng lạc.',
 'Khởi nghĩa nông dân và nô tì nổ ra ở nhiều nơi.',
 'Chăm-pa liên tục tấn công ra Thăng Long.',
 'Vua Trần qua đời, nội bộ quan lại lục đục.',
 'D', 'Trong bối cảnh cuối thời Trần, việc quý tộc sa đọa, khởi nghĩa nông dân – nô tì bùng phát và Chăm-pa liên tục tấn công ra Thăng Long làm triều đình bất lực là điều kiện để Hồ Quý Ly nắm quyền; còn yếu tố D không phải nguyên nhân chính theo nội dung bài học.', 'Kho'),

(6, 'Năm 1397 xảy ra sự kiện gì?',
 'Hồ Quý Ly buộc vua Trần nhường ngôi.',
 'Hồ Quý Ly ép vua Trần dời đô vào Thanh Hóa.',
 'Triều đại nhà Trần kết thúc.',
 'Hồ Quý Ly đặt tên nước là Đại Ngu.',
 'B', 'Năm 1397, Hồ Quý Ly ép vua Trần Thuận Tông dời kinh đô từ Thăng Long vào thành Tây Đô (Thanh Hóa); còn việc buộc vua Trần nhường ngôi, kết thúc triều Trần và đặt quốc hiệu Đại Ngu diễn ra năm 1400.', 'TrungBinh'),

(6, 'Người sáng lập ra nhà Hồ là ai?',
 'Hồ Hán Thương.',
 'Hồ Quý Ly.',
 'Hồ Nguyên Trừng.',
 'Hồ Chí Minh.',
 'B', 'Năm 1400, Hồ Quý Ly truất ngôi vua Trần Thiếu Đế, tự lên làm vua và lập ra triều đại nhà Hồ (sau đó nhường ngôi cho con thứ là Hồ Hán Thương làm vua, còn mình làm Thái thượng hoàng).', 'De'),

(6, 'Nguyên nhân quan trọng nhất dẫn đến cuộc cải cách của Hồ Quý Ly thất bại là gì?',
 'Sự uy hiếp của nhà Minh.',
 'Sự chống đối của quý tộc Trần.',
 'Tài chính đất nước trống rỗng.',
 'Không được sự ủng hộ của nhân dân.',
 'D', 'Dù đề ra nhiều biện pháp táo bạo, một số chính sách (như tiền giấy, thu thuế nặng, xây thành tốn sức) chưa giải quyết triệt để quyền lợi nông dân khiến nhà Hồ không có hậu thuẫn của đông đảo nhân dân.', 'TrungBinh'),

(6, 'Ý nào không phải là cải cách của Hồ Quý Ly trong lĩnh vực chính trị, quân sự?',
 'Đề cao văn hoá dân tộc, khuyến khích sử dụng chữ Nôm',
 'Tăng cường xây dựng lực lượng quân đội chính quy, xây dựng nhiều thành luỹ,...',
 'Tiến hành các biện pháp để củng cố chế độ quân chủ tập quyền',
 'Chế tạo súng thần cơ, đóng thuyền chiến,...',
 'A', 'Đề cao văn hóa dân tộc và khuyến khích sử dụng chữ Nôm thuộc lĩnh vực văn hóa – giáo dục, không thuộc lĩnh vực chính trị – quân sự.', 'De'),

(6, 'Ý nào là cải cách Hồ Quý Ly thực hiện trong lĩnh vực văn hóa, giáo dục?',
 'Chế tạo súng thần cơ, đóng thuyền chiến,...',
 'Tăng cường tiềm lực kinh tế đất nước và phát triển văn hoá dân tộc.',
 'Tiến hành các biện pháp để củng cố chế độ quân chủ tập quyền.',
 'Cải cách chế độ học tập và thi cử.',
 'D', 'Trong văn hóa – giáo dục, Hồ Quý Ly cho sửa đổi quy chế thi cử, thêm môn thi toán và viết chữ, mở rộng trường học ở các lộ, phủ và đề cao chữ Nôm.', 'De'),

(6, 'Cải cách của Hồ Quý Ly có tác động gì đến xã hội nước ta lúc bấy giờ?',
 'Củng cố quyền lực của chính quyền trung ương, giảm bớt thế lực của tầng lớp quý tộc.',
 'Chỉ tập trung chuẩn bị cho chiến tranh dẫn đến đời sống nhân dân đói khổ, bần cùng.',
 'Khiến cho xã hội rối ren, nội chiến liên miên.',
 'Giúp cho đất nước phát triển rực rỡ, đời sống nhân dân ấm no, giặc ngoại xâm không dám bén mảng.',
 'A', 'Các chính sách chính trị và hạn điền, hạn nô của Hồ Quý Ly đã làm suy yếu thế lực của quý tộc, tôn thất nhà Trần, tập trung quyền lực và ruộng đất về tay chính quyền trung ương.', 'TrungBinh'),

(6, 'Nội dung nào dưới đây không phản ánh đúng bối cảnh dẫn đến sự thành lập của nhà Hồ?',
 'Kinh tế phát triển, đất nước thái bình, thịnh trị.',
 'Nhà Trần khủng hoảng, suy yếu nghiêm trọng.',
 'Kinh tế trì trệ, nạn mất mùa xảy ra liên tiếp.',
 'Các cuộc khởi nghĩa của nông dân nổ ra khắp nơi.',
 'A', 'Nhà Hồ ra đời trong bối cảnh cuối triều Trần suy thoái trầm trọng, kinh tế sa sút, mất mùa đói kém và khởi nghĩa nông dân lan rộng chứ không phải lúc đất nước thái bình, thịnh trị.', 'De'),

(6, 'Nhà Hồ đã dời kinh đô từ Thăng Long (Hà Nội) về',
 'Hoa Lư (Ninh Bình).',
 'Phú Xuân (Huế).',
 'Lam Kinh (Thanh Hóa).',
 'Tây Đô (Thanh Hóa).',
 'D', 'Để thoát khỏi ảnh hưởng của thế lực quý tộc nhà Trần ở vùng đồng bằng Bắc Bộ, Hồ Quý Ly chọn vùng đất Thanh Hóa xây dựng thành Tây Đô làm kinh đô mới.', 'De'),

(6, 'Ý nào không phải nguyên nhân dẫn đến thất bại của nhà Hồ?',
 'Nhà Hồ không được lòng dân',
 'Đường lối kháng chiến sai lầm',
 'Không đoàn kết được lực lượng toàn dân',
 'Do nhà vua nhu nhược, không biết lãnh đạo.',
 'D', 'Hồ Quý Ly và Hồ Hán Thương là những người có quyết tâm cải cách và tổ chức chống giặc, nên thất bại của nhà Hồ bắt nguồn từ việc mất lòng dân và đường lối phòng ngự sai lầm chứ không phải do vua nhu nhược.', 'TrungBinh'),

(6, 'Vì sao Chu Văn An từ quan về ở ẩn và dạy học ở Chí Linh (Hải Dương)?',
 'Vì ông dâng sớ chém 7 gian thần nhưng không được chấp nhận.',
 'Vì ông có thể kiếm được nhiều tiền hơn việc làm quan.',
 'Vì làm vậy ông có thể tập hợp được nghĩa quân nhằm lật đổ triều đình đã mục nát.',
 'Tất cả các đáp án trên.',
 'A', 'Trước sự lộng hành của bọn nịnh thần làm hại triều chính dưới thời vua Trần Dụ Tông, Chu Văn An dâng "Thất trảm sớ" xin chém 7 gian thần nhưng vua không nghe nên ông từ quan về Chí Linh dạy học.', 'De'),

(6, 'Mặc cho đời sống của nhân dân sa sút nghiêm trọng, vua và tầng lớp quý tộc, quan lại cuối nhà Trần:',
 'Ngày càng chuyên quyền, độc đoán, muốn phát động chiến tranh với phương Bắc.',
 'Ngày càng mở rộng các loại hình kinh tế thay thế cho làm nông nghiệp truyền thống',
 'Ngày càng sa vào những thú ăn chơi, hưởng lạc.',
 'Tất cả các đáp án trên.',
 'C', 'Từ giữa thế kỉ XIV, nhiều vua Trần và tầng lớp quý tộc không còn chăm lo triều chính mà sa vào xây dựng cung điện, ăn chơi xa hoa khiến triều đình mất uy tín với nhân dân.', 'De'),

(6, 'Ngay từ khi còn là một đại thần, đặc biệt sau khi lên ngôi vua, Hồ Quý Ly đã tiến hành một cuộc cải cách khá hệ thống trên hầu hết các lĩnh vực, nhằm:',
 'Củng cố chế độ quân chủ tập quyền',
 'Giải quyết các mâu thuẫn về kinh tế, xã hội xuất hiện cuối thời Trần',
 'Đưa nước Đại Việt đi theo mô hình của phương Tây, chú trọng phát triển kinh tế, giáo dục.',
 'Cả A và B.',
 'D', 'Cuộc cải cách của Hồ Quý Ly hướng tới hai mục tiêu trọng tâm: củng cố quyền lực quân chủ trung ương tập quyền và giải quyết tình trạng khủng hoảng kinh tế – xã hội cuối triều Trần.', 'TrungBinh'),

(6, 'Quốc hiệu của nhà Hồ là gì?',
 'Đại Ngu.',
 'Văn Lang.',
 'Đại Cồ Việt.',
 'Đại Nam.',
 'A', 'Sau khi lên ngôi năm 1400, Hồ Quý Ly đổi quốc hiệu từ Đại Việt thành Đại Ngu (với mong muốn đất nước được yên vui, thái bình).', 'De'),

(6, 'Cuối thế kỉ XIV, nhà Trần trong tình cảnh:',
 'Phát triển rực rỡ trên nhiều lĩnh vực.',
 'Đời sống nhân dân ấm no, hạnh phúc.',
 'Rơi vào tình trạng khủng hoảng, suy yếu.',
 'Bước đầu phát triển trên lĩnh vực giáo dục.',
 'C', 'Cuối thế kỉ XIV đánh dấu sự suy tàn toàn diện của vương triều Trần về chính trị, kinh tế, xã hội và khả năng phòng thủ đất nước.', 'De'),

(6, 'Dưới triều đại nhà Hồ đã ban hành chính sách ruộng đất gì?',
 'Quân điền.',
 'Hạn điền.',
 'Phú điền.',
 'Lộc điền.',
 'B', 'Chính sách hạn điền (ban hành từ năm 1397 khi Hồ Quý Ly nắm quyền) quy định hạn chế mức sở hữu ruộng tư của quý tộc, địa chủ nhằm thu hẹp thế lực quý tộc Trần và bổ sung ruộng công nhà nước.', 'De'),

(6, 'Người đã dâng sớ yêu cầu vua Trần Dụ Tông chém đầu 7 tên nịnh thần là:',
 'Nguyễn Trãi.',
 'Chu Văn An.',
 'Nguyễn Bỉnh Khiêm.',
 'Trần Quốc Tuấn.',
 'B', 'Nhà giáo, danh sĩ Chu Văn An đã nổi tiếng thanh liêm, cương trực với bản "Thất trảm sớ" yêu cầu vua Trần Dụ Tông trừng trị 7 tên nịnh thần.', 'De'),

(6, 'Hồ Quý Ly khi còn làm quan triều Trần đã làm gì để lập ra triều Hồ?',
 'Từng bước thâu tóm quyền lực, buộc vua Trần nhường ngôi, lập ra triều Hồ',
 'Kêu gọi dân chúng đứng lên đấu tranh, cuộc khởi nghĩa thắng lợi, ông được tôn lên làm vua.',
 'Ông được vua Trần nhường ngôi một cách tình nguyện vì cho rằng mình không khả năng lãnh đạo đất nước.',
 'Tất cả các đáp án trên.',
 'A', 'Từ vị trí đại thần ngoại thích, Hồ Quý Ly dần loại bỏ phe đối lập, nắm quyền điều hành triều chính, ép dời đô về Tây Đô và đến năm 1400 buộc vua Trần nhường ngôi để lập triều Hồ.', 'De');

-- === ĐỀ 7: SỬ 12 - BÀI 1 (20 câu) ===
INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(7, 'Những địa phương cuối cùng giành được chính quyền là',
 'Hà Tĩnh và Quảng Nam.',
 'Hà Nội và Sài Gòn.',
 'Bắc Giang và Hà Tiên.',
 'Đồng Nai Thượng và Hà Tiên.',
 'D', 'Đến ngày 28/8/1945, hai tỉnh cuối cùng là Đồng Nai Thượng và Hà Tiên đã giành được chính quyền, đánh dấu thắng lợi hoàn toàn của Tổng khởi nghĩa trên cả nước.', 'De'),

(7, 'Những địa phương giành được chính quyền ở tỉnh lị sớm nhất trong cả nước là',
 'Thái Nguyên, Bắc Giang, Hải Dương, Hà Tĩnh.',
 'Bắc Giang, Hải Dương, Hà Tĩnh, Quảng Nam.',
 'Hải Dương, Hà Tĩnh, Quảng Nam, Đồng Nai Thượng.',
 'Sài Gòn, Hà Nội, Hải Dương, Hà Tĩnh.',
 'B', 'Ngày 18/8/1945, nhân dân bốn tỉnh Bắc Giang, Hải Dương, Hà Tĩnh và Quảng Nam đã khởi nghĩa giành chính quyền ở tỉnh lị sớm nhất cả nước.', 'De'),

(7, 'Ngày 23-8, ở Huế diễn ra sự kiện nào?',
 'Đơn vị Giải phóng quân do Võ Nguyên Giáp chỉ huy, xuất phát từ Tân Trào tiến về giải phóng thị xã Thái Nguyên.',
 'Hàng vạn nhân dân biểu tình thị uy, chiếm các công sở giành chính quyền về tay nhân dân.',
 'Nhân dân tham gia cuộc mít tinh lớn do Mặt trận Việt Minh tổ chức.',
 'Quần chúng cách mạng có sự hỗ trợ của các đội tự vệ chiến đấu lần lượt chiếm Phủ Khâm sai, Sở Bưu Điện,...',
 'B', 'Ngày 23/8/1945, hàng vạn nhân dân nội ngoại thành Huế xuống đường biểu tình thị uy, tiến vào chiếm các công sở và giành chính quyền về tay nhân dân.', 'TrungBinh'),

(7, 'Ngày 30-8-1945, Vua Bảo Đại tuyên bố thoái vị, là sự kiện đánh dấu',
 'nhiệm vụ dân tộc của cách mạng hoàn thành.',
 'nhiệm vụ dân chủ của cách mạng hoàn thành.',
 'chế độ phong kiến Việt Nam hoàn toàn sụp đổ.',
 'tổng khởi nghĩa thắng lợi trên cả nước.',
 'C', 'Chiều ngày 30/8/1945, tại Ngọ Môn (Huế), vua Bảo Đại đọc chiếu thoái vị và trao ấn kiếm cho đại diện Chính phủ lâm thời, chấm dứt vĩnh viễn chế độ quân chủ phong kiến Việt Nam.', 'De'),

(7, 'Thời cơ trong Cách mạng tháng Tám được xác định vào thời điểm lịch sử nào?',
 '9-3-1945.',
 '12-8-1945.',
 '15-8-1945.',
 '16-8-1945.',
 'C', 'Ngày 15/8/1945, Nhật Hoàng tuyên bố đầu hàng Đồng minh vô điều kiện trên đài phát thanh, tạo ra thời cơ "ngàn năm có một" cho nhân dân Việt Nam đứng lên tổng khởi nghĩa.', 'TrungBinh'),

(7, 'Ý nghĩa quan trọng nhất của Cách mạng tháng Tám năm 1945 ở Việt Nam là',
 'Lật đổ chế độ phong kiến tồn tại hàng chục thế kỉ ở Việt Nam.',
 'Chọc thủng khâu yếu nhất trong hệ thống thuộc địa của chủ nghĩa đế quốc.',
 'Người dân Việt Nam từ thân phận nô lệ trở thành người làm chủ.',
 'Đem lại độc lập tự do cho dân tộc Việt Nam.',
 'D', 'Ý nghĩa lịch sử to lớn và quan trọng nhất của Cách mạng tháng Tám năm 1945 là đập tan ách thống trị của thực dân Pháp – phát xít Nhật, giành lại độc lập tự do cho dân tộc Việt Nam.', 'De'),

(7, 'Nhiệm vụ hàng đầu của cách mạng Việt Nam sau khi Cách mạng tháng Tám thành công là',
 'Xây dựng và bảo vệ chính quyền cách mạng.',
 'Đấu tranh chống thù trong giặc ngoài.',
 'Giải quyết tàn dư của chế độ cũ để lại.',
 'Thực hiện đại đoàn kết dân tộc.',
 'A', 'Ngay sau khi giành được chính quyền nhưng phải đối mặt tình thế "ngàn cân treo sợi tóc", nhiệm vụ bao trùm và hàng đầu của nhân dân ta là xây dựng, củng cố và bảo vệ chính quyền cách mạng.', 'TrungBinh'),

(7, 'Thời cơ ngàn năm có một trong Cách mạng tháng Tám tồn tại trong thời gian nào?',
 'Từ khi Mỹ ném bom nguyên tử xuống Hi-rô-si-ma và Na-ga-xa-ki của Nhật Bản.',
 'Từ khi Chiến tranh thế giới thứ hai kết thúc ở châu Âu (tháng 5-1945).',
 'Sau khi Nhật đầu hàng Đồng minh đến lúc Pháp nổ súng xâm lược Việt Nam lần hai.',
 'Sau khi quân Nhật đầu hàng Đồng minh đến trước khi quân Đồng minh vào giải giáp quân Nhật.',
 'D', 'Khoảng thời gian ngắn ngủi từ lúc Nhật đầu hàng Đồng minh (giữa tháng 8/1945) đến trước khi quân Đồng minh (Anh, Tưởng) kéo vào Đông Dương (đầu tháng 9/1945) chính là thời cơ ngàn năm có một.', 'TrungBinh'),

(7, 'Bài học kinh nghiệm quan trọng nhất trong chỉ đạo khởi nghĩa Cách mạng tháng Tám năm 1945 của Đảng là',
 'Xây dựng khối liên minh công nông và mặt trận dân tộc thống nhất.',
 'Tổ chức, lãnh đạo quần chúng đấu tranh công khai, hợp tác, nửa hợp pháp.',
 'Phải có chủ trương và biện pháp phù hợp với tình hình thực tiễn cách mạng trong cả nước.',
 'Kết hợp đấu tranh chính trị với đấu tranh vũ trang, khởi nghĩa từng phần, giành chính quyền từng bộ phận, kịp thời chớp thời cơ khởi nghĩa.',
 'D', 'Trong chỉ đạo khởi nghĩa, Đảng đã sáng tạo kết hợp nhuần nhuyễn đấu tranh chính trị với đấu tranh vũ trang, tiến hành khởi nghĩa từng phần tiến lên tổng khởi nghĩa đúng lúc thời cơ chín muồi.', 'Kho'),

(7, 'Tính chất của cuộc Cách mạng tháng Tám năm 1945 là',
 'Tính chất dân tộc.',
 'Tính chất dân chủ.',
 'Tính chất dân chủ tư sản.',
 'Tính chất dân tộc dân chủ nhân dân.',
 'D', 'Cách mạng tháng Tám năm 1945 vừa đánh đổ đế quốc giành độc lập dân tộc, vừa lật đổ chế độ phong kiến đem lại quyền làm chủ cho nhân dân nên mang tính chất dân tộc dân chủ nhân dân.', 'TrungBinh'),

(7, 'Cách mạng tháng Tám để lại cho cách mạng Việt Nam bài học gì về chỉ đạo chiến lược cách mạng?',
 'Tập hợp, tổ chức đoàn kết lực lượng cách mạng trong một mặt trận dân tộc thống nhất.',
 'Sử dụng bạo lực cách mạng của quần chúng, kết hợp lực lượng chính trị và lực lượng vũ trang.',
 'Luôn kết hợp giữa tổ chức và đấu tranh, làm cho Đảng vững mạnh về chính trị, tư tưởng.',
 'Vận dụng sáng tạo chủ nghĩa Mác – Lênin vào thực tiễn Việt Nam, thay đổi chủ trương phù hợp với tình hình.',
 'D', 'Bài học nổi bật về chỉ đạo chiến lược là sự nhạy bén phân tích bối cảnh, kiên quyết chuyển hướng chỉ đạo chiến lược (đặt nhiệm vụ giải phóng dân tộc lên hàng đầu) phù hợp với thực tiễn Việt Nam.', 'Kho'),

(7, 'Tổng khởi nghĩa tháng Tám 1945 ở Việt Nam chỉ diễn ra, giành thắng lợi trong vòng 15 ngày và ít đổ máu xuất phát từ nguyên nhân chủ yếu là',
 'Sự lãnh đạo tài tình của Đảng cộng sản Đông Dương.',
 'Truyền thống yêu nước, đấu tranh bất khuất của dân tộc.',
 'Có sự chuẩn bị chu đáo về mọi mặt để chớp thời cơ.',
 'Phát xít Nhật đã đầu hàng Đồng minh.',
 'D', 'Khi phát xít Nhật đã đầu hàng Đồng minh, quân Nhật ở Đông Dương rệu rã và mất hết ý chí chiến đấu, nhờ đó nhân dân ta nhanh chóng giành được chính quyền trong 15 ngày và hạn chế tối đa đổ máu.', 'TrungBinh'),

(7, 'Tại sao ngày 2-9-1945, Chủ tịch Hồ Chí Minh đọc bản Tuyên ngôn độc lập, tuyên bố với quốc dân và thế giới nước Việt Nam Dân chủ Cộng hòa được thành lập?',
 'Để khẳng định tính hợp pháp của Chính phủ mới.',
 'Để thay thế nền thống trị của Pháp – Nhật.',
 'Để đáp ứng nguyện vọng của quần chúng nhân dân.',
 'Để sẵn sàng "đón tiếp" quân Đồng minh.',
 'A', 'Việc công bố Tuyên ngôn Độc lập ngày 2/9/1945 trước khi quân Đồng minh vào Đông Dương nhằm khẳng định chủ quyền quốc gia độc lập và tư cách pháp lý hợp pháp của Chính phủ lâm thời Việt Nam Dân chủ Cộng hòa.', 'TrungBinh'),

(7, 'Cuộc cách mạng nào đã đánh dấu một bước tiến nhảy vọt trong lịch sử dân tộc, mở ra kỉ nguyên độc lập, tự do và phát triển dưới chế độ dân chủ cộng hòa?',
 'Chiến thắng Điện Biên Phủ năm 1954.',
 'Cách mạng tháng Tám năm 1945.',
 'Chiến dịch Tây Nguyên năm 1975.',
 'Chiến dịch Hồ Chí Minh năm 1975.',
 'B', 'Cách mạng tháng Tám năm 1945 là bước ngoặt vĩ đại đưa dân tộc Việt Nam từ thân phận thuộc địa trở thành một quốc gia độc lập, mở ra kỉ nguyên độc lập, tự do và chế độ dân chủ cộng hòa.', 'De'),

(7, '"Hỡi quốc dân đồng bào! Phát xít Nhật đã đầu hàng Đồng minh quân Nhật đã bị tan rã tại khắp các mặt trận, kẻ thù chúng ta đã gục ngã...". Câu nói trên thể hiện điều gì trong Cách mạng tháng Tám năm 1945?',
 'Thời cơ khách quan thuận lợi.',
 'Thời cơ chủ quan thuận lợi.',
 'Cách mạng tháng Tám đã thành công.',
 'Thời kì tiền khởi nghĩa đã bắt đầu.',
 'A', 'Lời hiệu triệu trích từ Quân lệnh số 1 của Ủy ban Khởi nghĩa toàn quốc nhấn mạnh sự sụp đổ hoàn toàn của phát xít Nhật — tức điều kiện thời cơ khách quan vô cùng thuận lợi đã xuất hiện.', 'TrungBinh'),

(7, 'Từ cuộc đấu tranh ngoại giao sau Cách mạng tháng Tám năm 1945, bài học kinh nghiệm được rút ra cho cuộc đấu tranh bảo vệ chủ quyền Tổ quốc hiện nay là',
 'Nhân nhượng với kẻ thù.',
 'Luôn mềm dẻo trong đấu tranh.',
 'Linh hoạt, mềm dẻo, khôn khéo nhưng cương quyết giữ vững độc lập chính quyền lãnh thổ.',
 'Cương quyết trong đấu tranh.',
 'C', 'Chính sách "dĩ bất biến, ứng vạn biến" trong ngoại giao 1945–1946 để lại bài học quý báu: mềm dẻo về sách lược, linh hoạt trong ứng xử nhưng luôn kiên định nguyên tắc giữ vững độc lập, chủ quyền.', 'TrungBinh'),

(7, 'Bài học kinh nghiệm nào của Tổng khởi nghĩa tháng Tám 1945 được Đảng ta tiếp tục vận dụng trong công cuộc công nghiệp hóa, hiện đại hóa đất nước nhằm phát huy sức mạnh của dân tộc?',
 'Phải linh hoạt kết hợp các hình thức đấu tranh.',
 'Kết hợp giữa đấu tranh với xây dựng để ngày càng vững mạnh.',
 'Tập hợp, tổ chức các lực lượng yêu nước.',
 'Có đường lối đúng đắn, phù hợp.',
 'C', 'Trong công cuộc xây dựng đất nước hiện nay, bài học tập hợp rộng rãi mọi tầng lớp nhân dân trong khối đại đoàn kết toàn dân tộc tiếp tục là nguồn sức mạnh to lớn để thực hiện CNH, HĐH.', 'TrungBinh'),

(7, '"Tôi thà làm dân một nước tự do còn hơn làm vua một nước nô lệ" câu nói trên là của nhân vật nào?',
 'Hàm Nghi.',
 'Bảo Đại.',
 'Duy Tân.',
 'Thành Thái.',
 'B', 'Đây là câu nói nổi tiếng của vua Bảo Đại khi tuyên bố thoái vị chiều ngày 30/8/1945 tại Huế, trao quyền cho chính quyền cách mạng.', 'De'),

(7, 'Bản Tuyên ngôn độc lập của nước Việt Nam Dân chủ Cộng hòa được Chủ tịch Hồ Chí Minh viết được coi là bản tuyên ngôn độc lập thứ mấy trong lịch sử Việt Nam?',
 'thứ nhất.',
 'thứ hai.',
 'thứ ba.',
 'thứ tư.',
 'C', 'Trong lịch sử dân tộc, Tuyên ngôn Độc lập (2/9/1945) được xem là bản tuyên ngôn độc lập thứ ba, tiếp nối bài thơ "Nam quốc sơn hà" (thời Lý) và "Bình Ngô đại cáo" (Nguyễn Trãi, thời Lê sơ).', 'De'),

(7, 'Sau Cách mạng tháng Tám năm 1945, Chính phủ nước ta đã thực hiện biện pháp nào để giải quyết nạn đói trước mắt?',
 'Tịch thu gạo của người giàu chia cho dân nghèo.',
 'Kêu gọi sự cứu trợ của thế giới.',
 'Lập hũ gạo cứu đói, không dùng gạo, ngô để nấu rượu, tổ chức "Ngày đồng tâm".',
 'Cải tiến kĩ thuật gieo trồng.',
 'C', 'Để chống "giặc đói" cấp bách ngay sau Cách mạng tháng Tám, Chủ tịch Hồ Chí Minh phát động phong trào "nhường cơm sẻ áo", lập "hũ gạo cứu đói", tổ chức "Ngày đồng tâm" và cấm dùng gạo, ngô nấu rượu.', 'De');

-- === ĐỀ 8: SỬ 12 - BÀI 2 (4 câu) ===
INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(8, 'Phong trào nào diễn ra trong những năm 1959–1960 đã giáng đòn nặng nề vào chính sách thực dân mới của Mỹ ở miền Nam, đưa cách mạng chuyển sang thế tiến công?',
 'Phong trào Phá ấp chiến lược.',
 'Phong trào Đồng khởi.',
 'Phong trào Thi đua Ấp Bắc.',
 'Phong trào Ba sẵn sàng.',
 'B', 'Phong trào Đồng khởi (1959–1960), tiêu biểu là ở Bến Tre, đã làm lung lay tận gốc chính quyền Ngô Đình Diệm, đưa cách mạng miền Nam từ thế giữ gìn lực lượng sang thế tiến công và dẫn tới sự ra đời của Mặt trận Dân tộc Giải phóng miền Nam Việt Nam.', 'De'),

(8, 'Chiến thắng nào đầu năm 1963 chứng tỏ quân dân miền Nam hoàn toàn có khả năng đánh bại chiến lược "Chiến tranh đặc biệt" của Mỹ?',
 'Chiến thắng Ấp Bắc (Mỹ Tho).',
 'Chiến thắng Vạn Tường (Quảng Ngãi).',
 'Chiến thắng Bình Giã (Bà Rịa).',
 'Chiến thắng Ba Gia (Quảng Ngãi).',
 'A', 'Ngày 2/1/1963, quân dân miền Nam đánh bại cuộc càn quy mô lớn có trực thăng vận và thiết xa vận của quân đội Sài Gòn tại Ấp Bắc (Mỹ Tho), mở ra phong trào "Thi đua Ấp Bắc, giết giặc lập công".', 'TrungBinh'),

(8, 'Hiệp định Pa-ri về chấm dứt chiến tranh, lập lại hòa bình ở Việt Nam được các bên chính thức kí kết vào ngày tháng năm nào?',
 '21/07/1954.',
 '30/04/1975.',
 '27/01/1973.',
 '19/08/1945.',
 'C', 'Sau thắng lợi của trận "Điện Biên Phủ trên không" cuối năm 1972, Hiệp định Pa-ri được chính thức kí kết ngày 27/01/1973, buộc Mỹ phải rút hết quân viễn chinh khỏi miền Nam Việt Nam.', 'De'),

(8, 'Chiến dịch nào là đỉnh cao của cuộc Tổng tiến công và nổi dậy mùa Xuân năm 1975, giải phóng hoàn toàn miền Nam, thống nhất đất nước?',
 'Chiến dịch Tây Nguyên.',
 'Chiến dịch Huế – Đà Nẵng.',
 'Chiến dịch Đường 14 – Phước Long.',
 'Chiến dịch Hồ Chí Minh.',
 'D', 'Chiến dịch Hồ Chí Minh diễn ra từ ngày 26/4 đến 11 giờ 30 phút ngày 30/4/1975 đã giải phóng Sài Gòn – Gia Định, kết thúc thắng lợi hoàn toàn cuộc kháng chiến chống Mỹ, cứu nước.', 'De');

-- === ĐỀ 9: SỬ 12 - BÀI 3 (3 câu) ===
INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(9, 'Ngay sau đại thắng mùa Xuân 1975, ở vùng biên giới Tây Nam, quân dân Việt Nam phải chiến đấu bảo vệ Tổ quốc trước sự tấn công xâm lược của lực lượng nào?',
 'Tập đoàn Khơ-me Đỏ (Pôn Pốt).',
 'Thực dân Pháp quay trở lại.',
 'Đế quốc Mỹ tái chiếm Đông Dương.',
 'Quân phiệt Nhật Bản.',
 'A', 'Từ năm 1975 đến cuối năm 1978, tập đoàn Khơ-me Đỏ (Pôn Pốt) liên tiếp mở các cuộc tấn công tàn sát nhân dân Việt Nam dọc biên giới Tây Nam, buộc quân dân ta phải thực hiện quyền tự vệ chính đáng và giúp nhân dân Campuchia thoát họa diệt chủng.', 'De'),

(9, 'Cuộc chiến đấu bảo vệ biên giới phía Bắc của quân và dân Việt Nam trước cuộc tấn công quy mô lớn của quân đội nước ngoài bắt đầu quyết liệt từ thời điểm nào?',
 'Tháng 4/1975.',
 'Tháng 12/1978.',
 'Tháng 2/1979.',
 'Tháng 12/1986.',
 'C', 'Ngày 17/2/1979, cuộc chiến đấu bảo vệ biên giới phía Bắc bùng nổ quyết liệt suốt 6 tỉnh biên giới từ Lai Châu đến Quảng Ninh nhằm bảo vệ độc lập, chủ quyền lãnh thổ của Tổ quốc.', 'De'),

(9, 'Để bảo vệ vững chắc chủ quyền đối với hai quần đảo Hoàng Sa, Trường Sa và các vùng biển đảo hiện nay, Nhà nước Việt Nam kiên trì giải quyết tranh chấp bằng phương thức nào?',
 'Sử dụng biện pháp quân sự phủ đầu.',
 'Giải quyết bằng biện pháp hòa bình trên cơ sở luật pháp quốc tế và Công ước UNCLOS 1982.',
 'Cắt đứt toàn bộ quan hệ kinh tế với các quốc gia trong khu vực.',
 'Nhượng bộ chủ quyền biển đảo để đổi lấy ổn định tạm thời.',
 'B', 'Việt Nam có đầy đủ chứng cứ lịch sử và cơ sở pháp lý khẳng định chủ quyền đối với Hoàng Sa, Trường Sa, đồng thời kiên trì nguyên tắc giải quyết tranh chấp trên Biển Đông bằng biện pháp hòa bình, tuân thủ Công ước Liên hợp quốc về Luật Biển (UNCLOS 1982).', 'TrungBinh');

-- === ĐỀ 10: ĐỀ THI THỬ TỐT NGHIỆP THPT MÔN LỊCH SỬ (20 câu) ===
INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(10, 'Hội nghị I-an-ta (tháng 2/1945) xác lập khuôn khổ trật tự thế giới mới sau Chiến tranh thế giới thứ hai có sự tham gia của nguyên thủ ba cường quốc nào?',
 'Liên Xô, Mỹ, Anh.',
 'Liên Xô, Mỹ, Pháp.',
 'Mỹ, Anh, Trung Quốc.',
 'Liên Xô, Anh, Đức.',
 'A', 'Từ ngày 4 đến 11/2/1945, nguyên thủ ba nước Liên Xô (Xta-lin), Mỹ (Ru-dơ-ven) và Anh (Sớc-sin) họp tại I-an-ta để bàn việc kết thúc chiến tranh và phân chia phạm vi ảnh hưởng, hình thành trật tự hai cực I-an-ta.', 'De'),

(10, 'Hiệp hội các quốc gia Đông Nam Á (ASEAN) được thành lập ngày 8/8/1967 tại đâu?',
 'Gia-các-ta (In-đô-nê-xi-a).',
 'Băng Cốc (Thái Lan).',
 'Ma-ni-la (Phi-líp-pin).',
 'Cua-la Lăm-pơ (Ma-lai-xi-a).',
 'B', 'Ngày 8/8/1967, đại diện 5 nước (In-đô-nê-xi-a, Ma-lai-xi-a, Phi-líp-pin, Xin-ga-po và Thái Lan) đã họp tại Băng Cốc (Thái Lan) ra Tuyên bố Băng Cốc thành lập tổ chức ASEAN.', 'De'),

(10, 'Sự kiện nào năm 1991 đánh dấu sự sụp đổ hoàn toàn của Trật tự thế giới hai cực I-an-ta và chấm dứt Chiến tranh lạnh?',
 'Bức tường Béc-lin bị phá bỏ.',
 'Khối quân sự NATO giải thể.',
 'Nước Đức thống nhất thành một quốc gia.',
 'Liên Xô tan rã và chấm dứt sự tồn tại.',
 'D', 'Tháng 12/1991, sự tan rã của Liên bang Cộng hòa XHCN Xô viết (Liên Xô) đã chấm dứt hoàn toàn sự đối đầu hai cực Mỹ – Xô, mở ra xu thế đa cực sau Chiến tranh lạnh.', 'De'),

(10, 'Sự kiện Nguyễn Ái Quốc đọc bản Sơ thảo lần thứ nhất những luận cương về vấn đề dân tộc và vấn đề thuộc địa của Lê-nin (7/1920) có ý nghĩa quyết định nào?',
 'Chứng tỏ giai cấp công nhân Việt Nam đã chuyển sang đấu tranh tự giác.',
 'Đánh dấu sự ra đời của Đảng Cộng sản Việt Nam.',
 'Giúp Người tìm thấy con đường cứu nước đúng đắn cho dân tộc: con đường cách mạng vô sản.',
 'Chấm dứt hoàn toàn sự tồn tại của khuynh hướng cứu nước phong kiến.',
 'C', 'Tháng 7/1920, khi đọc bản Sơ thảo Luận cương của Lê-nin, Nguyễn Ái Quốc khẳng định chỉ có con đường cách mạng vô sản mới giải phóng được dân tộc Việt Nam khỏi ách thực dân.', 'De'),

(10, 'Hội nghị thành lập Đảng Cộng sản Việt Nam (đầu năm 1930) diễn ra tại Hương Cảng (Trung Quốc) do ai chủ trì?',
 'Nguyễn Ái Quốc.',
 'Trần Phú.',
 'Lê Hồng Phong.',
 'Nguyễn Văn Cừ.',
 'A', 'Từ ngày 6/1 đến 7/2/1930, Nguyễn Ái Quốc đã triệu tập và chủ trì Hội nghị hợp nhất các tổ chức cộng sản tại Cửu Long (Hương Cảng, Trung Quốc), thành lập Đảng Cộng sản Việt Nam.', 'De'),

(10, 'Chiến dịch nào trong năm 1947 đã làm thất bại hoàn toàn âm mưu "đánh nhanh thắng nhanh" của thực dân Pháp ở Việt Nam?',
 'Chiến dịch Biên giới thu - đông 1950.',
 'Chiến dịch Việt Bắc thu - đông 1947.',
 'Chiến dịch Hòa Bình 1951–1952.',
 'Chiến dịch Điện Biên Phủ 1954.',
 'B', 'Thắng lợi của Chiến dịch Việt Bắc thu - đông 1947 đã bảo toàn được cơ quan đầu não kháng chiến, đánh bại chiến lược "đánh nhanh thắng nhanh" và buộc Pháp phải chuyển sang đánh lâu dài.', 'De'),

(10, 'Thắng lợi quân sự nào của quân dân Việt Nam năm 1954 đã đập tan hoàn toàn Kế hoạch Na-va, buộc thực dân Pháp phải kí Hiệp định Giơ-ne-vơ?',
 'Chiến dịch Thượng Lào.',
 'Chiến dịch Tây Bắc.',
 'Chiến dịch Trung Du.',
 'Chiến dịch Điện Biên Phủ.',
 'D', 'Sau 56 ngày đêm chiến đấu anh dũng, ngày 7/5/1954 quân đội nhân dân Việt Nam giành thắng lợi hoàn toàn ở Điện Biên Phủ, tạo thế quyết định trên bàn đàm phán Hiệp định Giơ-ne-vơ.', 'De'),

(10, 'Cuộc Tổng tiến công và nổi dậy Tết Mậu Thân năm 1968 của quân dân miền Nam đã buộc đế quốc Mỹ phải thực hiện bước xuống thang nào?',
 'Kí kết ngay Hiệp định Pa-ri và rút hết quân về nước.',
 'Chuyển sang chiến lược "Chiến tranh đặc biệt".',
 'Chấm dứt không điều kiện chiến tranh phá hoại miền Bắc và chấp nhận đàm phán ở Pa-ri.',
 'Tăng cường ném bom toàn diện miền Bắc bằng máy bay B-52.',
 'C', 'Thắng lợi Tết Mậu Thân 1968 làm lung lay ý chí xâm lược của Mỹ, buộc Tổng thống Mỹ Giôn-xơn phải tuyên bố ngừng ném bom miền Bắc không điều kiện và chấp nhận đàm phán tại Pa-ri.', 'TrungBinh'),

(10, 'Chiến thắng nào cuối năm 1972 được ví như trận "Điện Biên Phủ trên không", buộc Mỹ phải quay trở lại bàn đàm phán kí Hiệp định Pa-ri?',
 'Đánh bại cuộc tập kích chiến lược đường không bằng máy bay B-52 của Mỹ ở Hà Nội, Hải Phòng.',
 'Chiến thắng Đường 9 – Nam Lào.',
 'Chiến thắng Thành cổ Quảng Trị.',
 'Chiến thắng Vạn Tường.',
 'A', 'Trong 12 ngày đêm cuối năm 1972 (18–29/12/1972), quân dân miền Bắc bắn rơi nhiều máy bay B-52 và chiến đấu cơ của Mỹ, đập tan cuộc tập kích chiến lược đường không và buộc Mỹ kí Hiệp định Pa-ri (1/1973).', 'De'),

(10, 'Đại hội đại biểu toàn quốc lần thứ VI của Đảng Cộng sản Việt Nam (tháng 12/1986) đã khởi xướng đường lối mang tính bước ngoặt nào?',
 'Đường lối kháng chiến toàn dân, toàn diện.',
 'Đường lối Đổi mới toàn diện đất nước.',
 'Đường lối xây dựng nền kinh tế tập trung bao cấp.',
 'Đường lối cải cách ruộng đất ở miền Bắc.',
 'B', 'Trước tình hình khủng hoảng kinh tế – xã hội gay gắt, Đại hội VI (12/1986) đã đề ra đường lối Đổi mới toàn diện, mở đầu thời kì phát triển mới của cách mạng Việt Nam.', 'De'),

(10, 'Trong công cuộc Đổi mới từ năm 1986, Việt Nam chủ trương chuyển đổi nền kinh tế từ cơ chế tập trung bao cấp sang cơ chế nào?',
 'Kinh tế thị trường tự do hoàn toàn không có sự điều tiết của Nhà nước.',
 'Kinh tế tự cung tự cấp khép kín.',
 'Kinh tế hàng hóa nhiều thành phần có sự quản lý của Nhà nước theo định hướng XHCN.',
 'Chỉ duy trì thành phần kinh tế nhà nước và kinh tế tập thể.',
 'C', 'Đổi mới kinh tế xác định xóa bỏ cơ chế tập trung quan liêu bao cấp, phát triển nền kinh tế hàng hóa nhiều thành phần vận hành theo cơ chế thị trường có sự quản lý của Nhà nước.', 'TrungBinh'),

(10, 'Việt Nam chính thức gia nhập và trở thành thành viên thứ 7 của Hiệp hội các quốc gia Đông Nam Á (ASEAN) vào năm nào?',
 'Năm 1986.',
 'Năm 1991.',
 'Năm 1999.',
 'Năm 1995.',
 'D', 'Ngày 28/7/1995, Việt Nam chính thức trở thành thành viên thứ 7 của ASEAN, đánh dấu bước hội nhập sâu rộng vào khu vực Đông Nam Á.', 'De'),

(10, 'Nhà nước đầu tiên của người Việt trong thời kì dựng nước có tên gọi là gì?',
 'Văn Lang.',
 'Âu Lạc.',
 'Vạn Xuân.',
 'Đại Cồ Việt.',
 'A', 'Khoảng thế kỉ VII TCN, trên lưu vực các con sông lớn ở Bắc Bộ và Bắc Trung Bộ, các Hùng Vương đã lập nên nhà nước đầu tiên của dân tộc là nhà nước Văn Lang.', 'De'),

(10, 'Vua Lý Thái Tổ ban "Chiếu dời đô" chuyển kinh đô từ Hoa Lư (Ninh Bình) ra thành Đại La và đổi tên thành Thăng Long vào năm nào?',
 'Năm 938.',
 'Năm 1010.',
 'Năm 1054.',
 'Năm 1288.',
 'B', 'Năm 1010, vua Lý Thái Tổ ban Chiếu dời đô về thành Đại La (Thăng Long), mở ra thời kì phát triển rực rỡ của văn minh Đại Việt.', 'De'),

(10, 'Bộ luật thành văn đầu tiên của nước Đại Việt được ban hành dưới triều Lý (năm 1042) có tên là gì?',
 'Hình thư.',
 'Quốc triều hình luật.',
 'Hoàng Việt luật lệ.',
 'Hình luật thời Trần.',
 'A', 'Năm 1042, vua Lý Thái Tông cho biên soạn và ban hành bộ "Hình thư" — bộ luật thành văn đầu tiên của nước ta, sau này đến thời Lê sơ mới có Quốc triều hình luật.', 'TrungBinh'),

(10, 'Chiến thắng Bạch Đằng năm 1288 dưới sự chỉ huy của Quốc công Tiết chế Trần Hưng Đạo đã đánh tan quân xâm lược nào?',
 'Quân Nguyên (lần thứ ba).',
 'Quân Nam Hán.',
 'Quân Tống.',
 'Quân Minh.',
 'A', 'Tháng 4/1288, Trần Hưng Đạo bày trận cọc trên sông Bạch Đằng tiêu diệt đoàn thuyền chiến của Ô Mã Nhi, kết thúc thắng lợi cuộc kháng chiến chống quân Nguyên lần thứ ba.', 'De'),

(10, 'Tác phẩm chính luận bất hủ "Bình Ngô đại cáo" do Nguyễn Trãi soạn thảo được công bố sau thắng lợi của cuộc khởi nghĩa nào?',
 'Khởi nghĩa Hai Bà Trưng.',
 'Khởi nghĩa Phùng Hưng.',
 'Phong trào Tây Sơn.',
 'Khởi nghĩa Lam Sơn (1418–1427).',
 'D', 'Đầu năm 1428, sau khi cuộc khởi nghĩa Lam Sơn quét sạch giặc Minh, Nguyễn Trãi thừa lệnh Lê Lợi viết "Bình Ngô đại cáo" tuyên bố nền độc lập tự chủ của Đại Việt.', 'De'),

(10, 'Chủ trương đối ngoại "Việt Nam muốn là bạn với tất cả các nước trong cộng đồng thế giới, phấn đấu vì hòa bình, độc lập và phát triển" thuộc thời kì nào?',
 'Giai đoạn kháng chiến chống Pháp (1945–1954).',
 'Thời kì Đổi mới và hội nhập quốc tế (từ 1986 đến nay).',
 'Giai đoạn trước Cách mạng tháng Tám 1945.',
 'Giai đoạn 1954–1975.',
 'B', 'Trong thời kì Đổi mới (nhất là từ sau Đại hội VII năm 1991), Việt Nam thực hiện nhất quán đường lối đối ngoại độc lập, tự chủ, đa phương hóa, đa dạng hóa quan hệ quốc tế.', 'TrungBinh'),

(10, 'Điểm tương đồng nổi bật giữa Cách mạng tháng Tám năm 1945 và cuộc Tổng tiến công, nổi dậy mùa Xuân năm 1975 ở Việt Nam là gì?',
 'Đều diễn ra trong điều kiện chiến tranh thế giới đang bùng nổ.',
 'Đều chỉ sử dụng phương pháp đấu tranh ngoại giao trên bàn đàm phán.',
 'Đều có sự kết hợp giữa lực lượng chính trị và lực lượng vũ trang, biết tạo và chớp thời cơ chiến lược.',
 'Đều diễn ra đồng thời ở hai miền Bắc – Nam nhằm chống thực dân Pháp.',
 'C', 'Cả năm 1945 và mùa Xuân 1975 đều thể hiện đỉnh cao nghệ thuật kết hợp sức mạnh chính trị quần chúng với đòn tiến công quân sự sắc bén và quyết đoán chớp thời cơ giành thắng lợi nhanh gọn.', 'Kho'),

(10, 'Điểm khác biệt căn bản của cuộc cải cách Hồ Quý Ly (cuối thế kỉ XIV – đầu thế kỉ XV) so với các triều đại trước đó là gì?',
 'Thực hiện cải cách toàn diện, táo bạo nhằm hạn chế thế lực quý tộc Trần và giải quyết khủng hoảng xã hội.',
 'Chú trọng mở rộng quyền lực và thái ấp cho tầng lớp tôn thất quý tộc.',
 'Lấy Phật giáo làm quốc giáo độc tôn chi phối toàn bộ bộ máy hành chính.',
 'Không tiến hành thay đổi nào về kinh tế, ruộng đất hay chế độ thi cử.',
 'A', 'Khác với các triều Lý – Trần dựa nhiều vào quý tộc tôn thất, Hồ Quý Ly tiến hành cải cách sâu rộng nhằm cắt giảm đặc quyền quý tộc (hạn điền, hạn nô), đề cao chữ Nôm và tăng cường quyền lực trung ương.', 'Kho');

-- -------------------------------------------------------------------------
-- 8. Nhóm học tập mẫu (liên kết bài học, video và đề thi của từng lớp)
-- -------------------------------------------------------------------------
INSERT INTO `nhom_hoc` (`MaNhom`, `TenNhom`, `MoTa`, `MaThamGia`, `MaGiaoVien`, `TrangThai`) VALUES
(1, 'Lớp 12A1 — Ôn thi Lịch sử THPT', 'Nhóm luyện chuyên đề Cách mạng tháng Tám, Kháng chiến chống Mỹ, Bảo vệ Tổ quốc và Đề thi thử THPT (kho 20 câu).', 'SU12A1', 5, 'active'),
(2, 'Lớp 10A2 — Văn minh Đại Việt & Cộng đồng các dân tộc', 'Nhóm học tập các chuyên đề Lịch sử Lớp 10 theo chương trình mới kèm video và trắc nghiệm.', 'SU10A2', 5, 'active');

INSERT INTO `nhom_hoc_vien` (`MaNhom`, `MaTaiKhoan`) VALUES
(1, 2),
(1, 3);

INSERT INTO `nhom_bai_hoc` (`MaNhom`, `MaBaiHoc`, `ThuTu`) VALUES
(1, 7, 1),
(1, 8, 2),
(1, 9, 3),
(2, 1, 1),
(2, 2, 2),
(2, 3, 3);

INSERT INTO `nhom_video` (`MaNhom`, `MaVideo`, `ThuTu`) VALUES
(1, 7, 1),
(1, 8, 2),
(1, 9, 3),
(2, 1, 1),
(2, 2, 2),
(2, 3, 3);

INSERT INTO `nhom_de_thi` (`MaNhom`, `MaDe`, `ThuTu`) VALUES
(1, 7, 1),
(1, 10, 2),
(2, 1, 1),
(2, 3, 2);
