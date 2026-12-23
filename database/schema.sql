-- =========================================================================
-- Khởi tạo lược đồ cơ sở dữ liệu `webhoclichsu` (15 bảng, utf8mb4_unicode_ci)
-- =========================================================================

CREATE DATABASE IF NOT EXISTS `webhoclichsu` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `webhoclichsu`;

-- 1. Bảng Tài khoản (Học viên, Giáo viên & Admin)
CREATE TABLE IF NOT EXISTS `tai_khoan` (
    `MaTaiKhoan` INT AUTO_INCREMENT PRIMARY KEY,
    `TenDangNhap` VARCHAR(50) NOT NULL UNIQUE,
    `MatKhau` VARCHAR(255) NOT NULL,
    `HoTen` VARCHAR(100) NOT NULL,
    `Email` VARCHAR(100) NOT NULL UNIQUE,
    `VaiTro` VARCHAR(20) NOT NULL DEFAULT 'hocvien' COMMENT 'hocvien, giaovien hoặc admin',
    `DuocCapPhep` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = được Admin cho phép tạo nhóm và lựa chọn học liệu cho học viên (dành cho giaovien)',
    `TrangThai` VARCHAR(20) NOT NULL DEFAULT 'active' COMMENT 'active hoặc locked',
    `NgayTao` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Bảng Lộ trình học tổng thể
CREATE TABLE IF NOT EXISTS `lo_trinh` (
    `MaLoTrinh` INT AUTO_INCREMENT PRIMARY KEY,
    `TenLoTrinh` VARCHAR(255) NOT NULL,
    `MoTa` TEXT NULL,
    `KhoiLop` VARCHAR(20) NOT NULL DEFAULT '10' COMMENT '10, 11, 12 hoặc on-thi',
    `ThuTu` INT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bảng Bài học lý thuyết
CREATE TABLE IF NOT EXISTS `bai_hoc` (
    `MaBaiHoc` INT AUTO_INCREMENT PRIMARY KEY,
    `TieuDe` VARCHAR(255) NOT NULL,
    `MoTa` TEXT NULL,
    `KhoiLop` VARCHAR(20) NOT NULL DEFAULT '10' COMMENT '10, 11, 12 hoặc on-thi',
    `ThuTu` INT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bảng nối Lộ trình – Bài học (Quan hệ N–N)
CREATE TABLE IF NOT EXISTS `lo_trinh_bai_hoc` (
    `MaLoTrinh` INT NOT NULL,
    `MaBaiHoc` INT NOT NULL,
    `ThuTu` INT NOT NULL DEFAULT 1,
    PRIMARY KEY (`MaLoTrinh`, `MaBaiHoc`),
    CONSTRAINT `fk_ltbh_lotrinh` FOREIGN KEY (`MaLoTrinh`) REFERENCES `lo_trinh` (`MaLoTrinh`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_ltbh_baihoc` FOREIGN KEY (`MaBaiHoc`) REFERENCES `bai_hoc` (`MaBaiHoc`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bảng Video bài giảng
CREATE TABLE IF NOT EXISTS `video_bai_giang` (
    `MaVideo` INT AUTO_INCREMENT PRIMARY KEY,
    `MaBaiHoc` INT NOT NULL,
    `TieuDe` VARCHAR(255) NOT NULL,
    `MoTa` TEXT NULL,
    `LoaiNguon` VARCHAR(50) DEFAULT 'youtube',
    `DuongDan` VARCHAR(500) NOT NULL,
    `ThuTu` INT NOT NULL DEFAULT 1,
    `TrangThai` VARCHAR(20) NOT NULL DEFAULT 'active' COMMENT 'active hoặc hidden',
    CONSTRAINT `fk_video_baihoc` FOREIGN KEY (`MaBaiHoc`) REFERENCES `bai_hoc` (`MaBaiHoc`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Bảng Đề trắc nghiệm
CREATE TABLE IF NOT EXISTS `de_trac_nghiem` (
    `MaDe` INT AUTO_INCREMENT PRIMARY KEY,
    `TenDe` VARCHAR(255) NOT NULL,
    `LoaiDe` VARCHAR(50) DEFAULT 'TracNghiem',
    `MaBaiHoc` INT NULL,
    `SoCauHoi` INT NOT NULL DEFAULT 10,
    `ThoiGianGioiHan` INT NOT NULL DEFAULT 15 COMMENT 'Tính theo phút',
    `DiemDat` FLOAT NOT NULL DEFAULT 5.0,
    `HienThiBXH` TINYINT(1) NOT NULL DEFAULT 1,
    `SoViTriBXH` INT NOT NULL DEFAULT 10,
    CONSTRAINT `fk_detn_baihoc` FOREIGN KEY (`MaBaiHoc`) REFERENCES `bai_hoc` (`MaBaiHoc`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Bảng Câu hỏi trắc nghiệm
CREATE TABLE IF NOT EXISTS `cau_hoi` (
    `MaCauHoi` INT AUTO_INCREMENT PRIMARY KEY,
    `MaDe` INT NOT NULL,
    `NoiDung` TEXT NOT NULL,
    `DapAnA` VARCHAR(500) NOT NULL,
    `DapAnB` VARCHAR(500) NOT NULL,
    `DapAnC` VARCHAR(500) NOT NULL,
    `DapAnD` VARCHAR(500) NOT NULL,
    `DapAnDung` VARCHAR(10) NOT NULL COMMENT 'A, B, C, hoặc D',
    `GiaiThich` TEXT NULL,
    `DoKho` VARCHAR(50) DEFAULT 'TrungBinh' COMMENT 'De, TrungBinh, Kho',
    CONSTRAINT `fk_cauhoi_de` FOREIGN KEY (`MaDe`) REFERENCES `de_trac_nghiem` (`MaDe`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Bảng Lượt làm bài của học viên
CREATE TABLE IF NOT EXISTS `luot_lam_bai` (
    `MaLuotLam` INT AUTO_INCREMENT PRIMARY KEY,
    `MaTaiKhoan` INT NOT NULL,
    `MaDe` INT NOT NULL,
    `ThoiGianBatDau` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `ThoiGianNopBai` DATETIME NULL,
    `ThoiGianLamBai` INT NULL COMMENT 'Tính theo giây',
    `Diem` FLOAT NULL,
    CONSTRAINT `fk_luot_taikhoan` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `tai_khoan` (`MaTaiKhoan`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_luot_de` FOREIGN KEY (`MaDe`) REFERENCES `de_trac_nghiem` (`MaDe`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Bảng Chi tiết từng câu trả lời trong lượt làm
CREATE TABLE IF NOT EXISTS `chi_tiet_tra_loi` (
    `MaChiTiet` INT AUTO_INCREMENT PRIMARY KEY,
    `MaLuotLam` INT NOT NULL,
    `MaCauHoi` INT NOT NULL,
    `DapAnChon` VARCHAR(10) NULL,
    `LaCauDung` TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT `fk_cttl_luot` FOREIGN KEY (`MaLuotLam`) REFERENCES `luot_lam_bai` (`MaLuotLam`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_cttl_cauhoi` FOREIGN KEY (`MaCauHoi`) REFERENCES `cau_hoi` (`MaCauHoi`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Bảng Thống kê Lượt xem video bài giảng
CREATE TABLE IF NOT EXISTS `luot_xem_video` (
    `MaLuotXem` INT AUTO_INCREMENT PRIMARY KEY,
    `MaTaiKhoan` INT NOT NULL,
    `MaVideo` INT NOT NULL,
    `ThoiDiemXem` DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_lxv_taikhoan` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `tai_khoan` (`MaTaiKhoan`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_lxv_video` FOREIGN KEY (`MaVideo`) REFERENCES `video_bai_giang` (`MaVideo`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Bảng Nhóm học tập do Giáo viên tạo
CREATE TABLE IF NOT EXISTS `nhom_hoc` (
    `MaNhom` INT AUTO_INCREMENT PRIMARY KEY,
    `TenNhom` VARCHAR(255) NOT NULL,
    `MoTa` TEXT NULL,
    `MaThamGia` VARCHAR(20) NOT NULL UNIQUE COMMENT 'Mã mời để học viên nhập tham gia nhóm',
    `MaGiaoVien` INT NOT NULL,
    `TrangThai` VARCHAR(20) NOT NULL DEFAULT 'active' COMMENT 'active hoặc archived',
    `NgayTao` DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_nhomhoc_giaovien` FOREIGN KEY (`MaGiaoVien`) REFERENCES `tai_khoan` (`MaTaiKhoan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Bảng Thành viên Học viên trong Nhóm (Quan hệ N–N)
CREATE TABLE IF NOT EXISTS `nhom_hoc_vien` (
    `MaNhom` INT NOT NULL,
    `MaTaiKhoan` INT NOT NULL,
    `NgayThamGia` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`MaNhom`, `MaTaiKhoan`),
    CONSTRAINT `fk_nhv_nhom` FOREIGN KEY (`MaNhom`) REFERENCES `nhom_hoc` (`MaNhom`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_nhv_taikhoan` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `tai_khoan` (`MaTaiKhoan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Bảng Bài học thuộc Nhóm (giáo viên lựa chọn từ kho bài học có sẵn)
CREATE TABLE IF NOT EXISTS `nhom_bai_hoc` (
    `MaNhom` INT NOT NULL,
    `MaBaiHoc` INT NOT NULL,
    `ThuTu` INT NOT NULL DEFAULT 1,
    `NgayThem` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`MaNhom`, `MaBaiHoc`),
    CONSTRAINT `fk_nhbh_nhom` FOREIGN KEY (`MaNhom`) REFERENCES `nhom_hoc` (`MaNhom`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_nhbh_baihoc` FOREIGN KEY (`MaBaiHoc`) REFERENCES `bai_hoc` (`MaBaiHoc`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Bảng Video bài giảng thuộc Nhóm (giáo viên lựa chọn từ kho video có sẵn)
CREATE TABLE IF NOT EXISTS `nhom_video` (
    `MaNhom` INT NOT NULL,
    `MaVideo` INT NOT NULL,
    `ThuTu` INT NOT NULL DEFAULT 1,
    `NgayThem` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`MaNhom`, `MaVideo`),
    CONSTRAINT `fk_nv_nhom` FOREIGN KEY (`MaNhom`) REFERENCES `nhom_hoc` (`MaNhom`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_nv_video` FOREIGN KEY (`MaVideo`) REFERENCES `video_bai_giang` (`MaVideo`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Bảng Đề trắc nghiệm thuộc Nhóm (giáo viên lựa chọn từ kho đề có sẵn)
CREATE TABLE IF NOT EXISTS `nhom_de_thi` (
    `MaNhom` INT NOT NULL,
    `MaDe` INT NOT NULL,
    `ThuTu` INT NOT NULL DEFAULT 1,
    `NgayThem` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`MaNhom`, `MaDe`),
    CONSTRAINT `fk_nhdt_nhom` FOREIGN KEY (`MaNhom`) REFERENCES `nhom_hoc` (`MaNhom`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_nhdt_de` FOREIGN KEY (`MaDe`) REFERENCES `de_trac_nghiem` (`MaDe`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
