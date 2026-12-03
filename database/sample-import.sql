-- =========================================================================
-- FILE MẪU NHẬP CÂU HỎI TRẮC NGHIỆM VÀO HỆ THỐNG
-- Dùng để test chức năng Quản trị viên nhập câu hỏi từ file SQL (UC-ADM-11)
-- Lưu ý bảo mật: Hệ thống chỉ chấp nhận câu lệnh INSERT INTO cau_hoi!
-- =========================================================================

INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(1, 'Bộ luật thành văn đầu tiên của nước ta có tên là gì?',
 'Hình thư (triều Lý, 1042)',
 'Quốc triều hình luật (Bộ luật Hồng Đức)',
 'Hoàng triều luật lệ (Bộ luật Gia Long)',
 'Hình luật (triều Trần)',
 'A', 'Năm 1042, vua Lý Thái Tông cho ban hành bộ luật Hình thư - bộ luật thành văn đầu tiên của Đại Việt.', 'TrungBinh');

INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(1, 'Hội nghị quân sự Bình Than (1282) và Hội nghị Diên Hồng (1285) được triệu tập dưới triều đại nào?',
 'Triều Lý',
 'Triều Trần',
 'Triều Tiền Lê',
 'Triều Hậu Lê',
 'B', 'Nhà Trần đã tổ chức Hội nghị Bình Than của quý tộc và Hội nghị Diên Hồng của các bô lão để thống nhất ý chí đánh giặc Mông Nguyên.', 'De');

INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(2, 'Tác phẩm được xem là bản Tuyên ngôn Độc lập thứ hai của dân tộc Việt Nam là:',
 'Nam quốc sơn hà (Lý Thường Kiệt)',
 'Bình Ngô đại cáo (Nguyễn Trãi)',
 'Hịch tướng sĩ (Trần Hưng Đạo)',
 'Tuyên ngôn Độc lập (Hồ Chí Minh)',
 'B', 'Bình Ngô đại cáo của Nguyễn Trãi công bố năm 1428 sau chiến thắng khởi nghĩa Lam Sơn được coi là bản Tuyên ngôn độc lập thứ hai.', 'TrungBinh');

INSERT INTO `cau_hoi` (`MaDe`, `NoiDung`, `DapAnA`, `DapAnB`, `DapAnC`, `DapAnD`, `DapAnDung`, `GiaiThich`, `DoKho`) VALUES
(3, 'Đảng Cộng sản Việt Nam được thành lập vào ngày tháng năm nào?',
 '03/02/1930',
 '19/08/1945',
 '22/12/1944',
 '02/09/1945',
 'A', 'Hội nghị thành lập Đảng diễn ra từ ngày 6/1/1930 đến đầu tháng 2/1930 tại Cửu Long (Hương Cảng, Trung Quốc) do Nguyễn Ái Quốc chủ trì, lấy ngày 3/2 làm ngày kỷ niệm thành lập Đảng.', 'De');
