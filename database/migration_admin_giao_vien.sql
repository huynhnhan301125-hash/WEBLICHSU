-- =========================================================================
-- MIGRATION: PHÂN HỆ ADMIN + GIÁO VIÊN (NHÓM HỌC TẬP)
-- Chạy file này 1 lần trong phpMyAdmin (chọn CSDL webhoclichsu) sau schema.sql.
-- An toàn khi chạy lại: CREATE TABLE IF NOT EXISTS.
-- =========================================================================

USE `webhoclichsu`;

-- 1. Vai trò mới 'giaovien' dùng chung cột VaiTro sẵn có (VARCHAR) nên
--    không cần thêm cột. Chỉ cập nhật ghi chú cột cho rõ nghĩa.
ALTER TABLE `tai_khoan`
    MODIFY `VaiTro` VARCHAR(20) NOT NULL DEFAULT 'hocvien'
    COMMENT 'admin, giaovien hoặc hocvien';

-- 2. Bảng Nhóm học tập do Giáo viên tạo
--    MaThamGia: mã tự sinh dạng SV-XXXX để học viên nhập khi tham gia nhóm.
--    TrangThai: 'active' (đang mở) hoặc 'closed' (đã đóng, không nhận thêm).
CREATE TABLE IF NOT EXISTS `nhom_hoc_tap` (
    `MaNhom` INT AUTO_INCREMENT PRIMARY KEY,
    `TenNhom` VARCHAR(255) NOT NULL,
    `MoTa` TEXT NULL,
    `MaThamGia` VARCHAR(20) NOT NULL UNIQUE,
    `MaGiaoVien` INT NOT NULL,
    `TrangThai` VARCHAR(20) NOT NULL DEFAULT 'active' COMMENT 'active hoặc closed',
    `NgayTao` DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_nht_giaovien` FOREIGN KEY (`MaGiaoVien`)
        REFERENCES `tai_khoan` (`MaTaiKhoan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bảng nối Thành viên của nhóm (N–N: 1 học viên vào được nhiều nhóm)
CREATE TABLE IF NOT EXISTS `thanh_vien_nhom` (
    `MaNhom` INT NOT NULL,
    `MaTaiKhoan` INT NOT NULL,
    `NgayThamGia` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`MaNhom`, `MaTaiKhoan`),
    CONSTRAINT `fk_tvn_nhom` FOREIGN KEY (`MaNhom`)
        REFERENCES `nhom_hoc_tap` (`MaNhom`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_tvn_taikhoan` FOREIGN KEY (`MaTaiKhoan`)
        REFERENCES `tai_khoan` (`MaTaiKhoan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bài học 'chung' được giáo viên lựa chọn gắn vào nhóm
--    (gỡ khỏi nhóm không ảnh hưởng dữ liệu gốc của bài học)
CREATE TABLE IF NOT EXISTS `nhom_hoc_tap_bai_hoc` (
    `MaNhom` INT NOT NULL,
    `MaBaiHoc` INT NOT NULL,
    `NgayGan` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`MaNhom`, `MaBaiHoc`),
    CONSTRAINT `fk_nhtbh_nhom` FOREIGN KEY (`MaNhom`)
        REFERENCES `nhom_hoc_tap` (`MaNhom`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_nhtbh_baihoc` FOREIGN KEY (`MaBaiHoc`)
        REFERENCES `bai_hoc` (`MaBaiHoc`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Đề thi 'chung' được giáo viên lựa chọn gắn vào nhóm
CREATE TABLE IF NOT EXISTS `nhom_hoc_tap_de_thi` (
    `MaNhom` INT NOT NULL,
    `MaDe` INT NOT NULL,
    `NgayGan` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`MaNhom`, `MaDe`),
    CONSTRAINT `fk_nhtdt_nhom` FOREIGN KEY (`MaNhom`)
        REFERENCES `nhom_hoc_tap` (`MaNhom`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_nhtdt_de` FOREIGN KEY (`MaDe`)
        REFERENCES `de_trac_nghiem` (`MaDe`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. (Tùy chọn) Tạo sẵn 1 tài khoản giáo viên mẫu để đăng nhập kiểm tra.
--    Tên đăng nhập: giaovien1 | Mật khẩu: 123456 (đăng nhập lần đầu hệ thống
--    sẽ tự băm Bcrypt). Bỏ dấu -- ở đầu 3 dòng dưới nếu muốn dùng.
-- INSERT INTO `tai_khoan` (`TenDangNhap`, `MatKhau`, `HoTen`, `Email`, `VaiTro`, `TrangThai`)
-- VALUES ('giaovien1', '123456', 'Giáo viên mẫu', 'giaovien1@suviet.local', 'giaovien', 'active')
-- ON DUPLICATE KEY UPDATE `VaiTro` = 'giaovien';
