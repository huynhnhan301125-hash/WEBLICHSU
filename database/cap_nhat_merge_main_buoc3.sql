-- =========================================================================
-- CHẠY TIẾP SAU cap_nhat_merge_main_2026-12-22.sql (22/12/2026)
-- File trước đã đổi tên 2 bảng + thêm cột xong, nhưng dừng ở bước tạo bảng
-- mới vì trùng tên khóa ngoại fk_nhom_giaovien. File này chỉ tạo 5 bảng
-- nhóm học của main với tên khóa ngoại đã đổi. Chạy 1 LẦN trong phpMyAdmin,
-- database `webhoclichsu`. KHÔNG chạy lại file trước.
-- =========================================================================

USE `webhoclichsu`;

-- 3) Các bảng nhóm học mới của main (phía HỌC VIÊN)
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

CREATE TABLE IF NOT EXISTS `nhom_hoc_vien` (
    `MaNhom` INT NOT NULL,
    `MaTaiKhoan` INT NOT NULL,
    `NgayThamGia` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`MaNhom`, `MaTaiKhoan`),
    CONSTRAINT `fk_nhv_nhom` FOREIGN KEY (`MaNhom`) REFERENCES `nhom_hoc` (`MaNhom`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_nhv_taikhoan` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `tai_khoan` (`MaTaiKhoan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nhom_bai_hoc` (
    `MaNhom` INT NOT NULL,
    `MaBaiHoc` INT NOT NULL,
    `ThuTu` INT NOT NULL DEFAULT 1,
    `NgayThem` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`MaNhom`, `MaBaiHoc`),
    CONSTRAINT `fk_nhbh_nhom` FOREIGN KEY (`MaNhom`) REFERENCES `nhom_hoc` (`MaNhom`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_nhbh_baihoc` FOREIGN KEY (`MaBaiHoc`) REFERENCES `bai_hoc` (`MaBaiHoc`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nhom_video` (
    `MaNhom` INT NOT NULL,
    `MaVideo` INT NOT NULL,
    `ThuTu` INT NOT NULL DEFAULT 1,
    `NgayThem` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`MaNhom`, `MaVideo`),
    CONSTRAINT `fk_nv_nhom` FOREIGN KEY (`MaNhom`) REFERENCES `nhom_hoc` (`MaNhom`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_nv_video` FOREIGN KEY (`MaVideo`) REFERENCES `video_bai_giang` (`MaVideo`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nhom_de_thi` (
    `MaNhom` INT NOT NULL,
    `MaDe` INT NOT NULL,
    `ThuTu` INT NOT NULL DEFAULT 1,
    `NgayThem` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`MaNhom`, `MaDe`),
    CONSTRAINT `fk_nhdt_nhom` FOREIGN KEY (`MaNhom`) REFERENCES `nhom_hoc` (`MaNhom`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_nhdt_de` FOREIGN KEY (`MaDe`) REFERENCES `de_trac_nghiem` (`MaDe`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
