-- =========================================================================
-- CẬP NHẬT DATABASE KHI MERGE main (18/12/2026) VÀO feat/admin-giao-vien
-- Chạy 1 LẦN DUY NHẤT trong phpMyAdmin, database `webhoclichsu`.
-- Lý do: main thêm bảng nhóm học của học viên trùng tên với 2 bảng gắn bài
-- của nhóm giáo viên (nhom_bai_hoc, nhom_de_thi). File này đổi tên 2 bảng
-- phía giáo viên trước, rồi mới tạo các bảng mới của main.
-- =========================================================================

USE `webhoclichsu`;

-- 1) Đổi tên 2 bảng gắn bài phía GIÁO VIÊN (giữ nguyên dữ liệu đã gắn)
RENAME TABLE `nhom_bai_hoc` TO `nhom_hoc_tap_bai_hoc`;
RENAME TABLE `nhom_de_thi`  TO `nhom_hoc_tap_de_thi`;

-- 2) Cột mới của main trên bảng tài khoản
ALTER TABLE `tai_khoan`
    ADD COLUMN `DuocCapPhep` TINYINT(1) NOT NULL DEFAULT 0
    COMMENT '1 = được Admin cho phép tạo nhóm và lựa chọn học liệu cho học viên (dành cho giaovien)'
    AFTER `VaiTro`;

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
