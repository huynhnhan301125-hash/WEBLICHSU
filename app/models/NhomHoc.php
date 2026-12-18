<?php
/**
 * Model truy vấn Nhóm học tập của Giáo viên và học liệu (bài học, video, đề thi) mà Giáo viên lựa chọn cho Học viên.
 */
class NhomHoc {
    private ?PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Lấy danh sách nhóm học tập mà học viên đã tham gia (chỉ lấy nhóm đang hoạt động).
     */
    public function getNhomCuaHocVien(int $maTaiKhoan): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT nh.*,
                    gv.HoTen AS TenGiaoVien,
                    nhv.NgayThamGia,
                    (SELECT COUNT(*) FROM nhom_bai_hoc nbh WHERE nbh.MaNhom = nh.MaNhom) AS SoBaiHoc,
                    (SELECT COUNT(*)
                     FROM nhom_video nv
                     JOIN video_bai_giang v ON nv.MaVideo = v.MaVideo
                     WHERE nv.MaNhom = nh.MaNhom AND v.TrangThai = 'active') AS SoVideo,
                    (SELECT COUNT(*) FROM nhom_de_thi ndt WHERE ndt.MaNhom = nh.MaNhom) AS SoDeThi,
                    (SELECT COUNT(*) FROM nhom_hoc_vien nhv2 WHERE nhv2.MaNhom = nh.MaNhom) AS SoThanhVien
             FROM nhom_hoc nh
             JOIN nhom_hoc_vien nhv ON nh.MaNhom = nhv.MaNhom
             JOIN tai_khoan gv ON nh.MaGiaoVien = gv.MaTaiKhoan
             WHERE nhv.MaTaiKhoan = ?
               AND nh.TrangThai = 'active'
               AND gv.TrangThai = 'active'
             ORDER BY nhv.NgayThamGia DESC, nh.MaNhom DESC"
        );
        $stmt->execute([$maTaiKhoan]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy thông tin chi tiết một nhóm nếu học viên là thành viên của nhóm đó.
     */
    public function getByIdForHocVien(int $maNhom, int $maTaiKhoan): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare(
            "SELECT nh.*,
                    gv.HoTen AS TenGiaoVien,
                    gv.Email AS EmailGiaoVien,
                    nhv.NgayThamGia,
                    (SELECT COUNT(*) FROM nhom_hoc_vien nhv2 WHERE nhv2.MaNhom = nh.MaNhom) AS SoThanhVien
             FROM nhom_hoc nh
             JOIN nhom_hoc_vien nhv ON nh.MaNhom = nhv.MaNhom
             JOIN tai_khoan gv ON nh.MaGiaoVien = gv.MaTaiKhoan
             WHERE nh.MaNhom = ?
               AND nhv.MaTaiKhoan = ?
               AND nh.TrangThai = 'active'
               AND gv.TrangThai = 'active'
             LIMIT 1"
        );
        $stmt->execute([$maNhom, $maTaiKhoan]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Tìm nhóm đang hoạt động theo mã tham gia (không phân biệt hoa thường).
     */
    public function findByMaThamGia(string $maThamGia): ?array {
        if (!$this->db) return null;
        $code = strtoupper(trim($maThamGia));
        if ($code === '') return null;

        $stmt = $this->db->prepare(
            "SELECT nh.*, gv.HoTen AS TenGiaoVien
             FROM nhom_hoc nh
             JOIN tai_khoan gv ON nh.MaGiaoVien = gv.MaTaiKhoan
             WHERE UPPER(nh.MaThamGia) = ?
               AND nh.TrangThai = 'active'
               AND gv.TrangThai = 'active'
             LIMIT 1"
        );
        $stmt->execute([$code]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Kiểm tra học viên đã là thành viên của nhóm hay chưa.
     */
    public function isThanhVien(int $maNhom, int $maTaiKhoan): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare(
            "SELECT 1 FROM nhom_hoc_vien WHERE MaNhom = ? AND MaTaiKhoan = ? LIMIT 1"
        );
        $stmt->execute([$maNhom, $maTaiKhoan]);
        return (bool)$stmt->fetchColumn();
    }

    /**
     * Ghi nhận học viên tham gia vào nhóm.
     */
    public function thamGiaNhom(int $maNhom, int $maTaiKhoan): bool {
        if (!$this->db) return false;
        if ($this->isThanhVien($maNhom, $maTaiKhoan)) {
            return true;
        }
        $stmt = $this->db->prepare(
            "INSERT INTO nhom_hoc_vien (MaNhom, MaTaiKhoan, NgayThamGia) VALUES (?, ?, NOW())"
        );
        return $stmt->execute([$maNhom, $maTaiKhoan]);
    }

    /**
     * Học viên rời khỏi nhóm học tập.
     */
    public function roiNhom(int $maNhom, int $maTaiKhoan): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare(
            "DELETE FROM nhom_hoc_vien WHERE MaNhom = ? AND MaTaiKhoan = ?"
        );
        return $stmt->execute([$maNhom, $maTaiKhoan]);
    }

    /**
     * Lấy danh sách bài học giáo viên đã lựa chọn từ kho cho nhóm.
     */
    public function getBaiHocTrongNhom(int $maNhom): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT bh.*,
                    nbh.ThuTu AS ThuTuTrongNhom,
                    nbh.NgayThem,
                    (SELECT COUNT(*) FROM video_bai_giang v WHERE v.MaBaiHoc = bh.MaBaiHoc AND v.TrangThai = 'active') AS SoVideo,
                    (SELECT COUNT(*) FROM de_trac_nghiem d WHERE d.MaBaiHoc = bh.MaBaiHoc) AS SoDeThi
             FROM nhom_bai_hoc nbh
             JOIN bai_hoc bh ON nbh.MaBaiHoc = bh.MaBaiHoc
             WHERE nbh.MaNhom = ?
             ORDER BY nbh.ThuTu ASC, bh.ThuTu ASC, bh.MaBaiHoc ASC"
        );
        $stmt->execute([$maNhom]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy danh sách video bài giảng giáo viên đã lựa chọn từ kho cho nhóm.
     */
    public function getVideoTrongNhom(int $maNhom): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT v.*,
                    nv.ThuTu AS ThuTuTrongNhom,
                    nv.NgayThem,
                    bh.TieuDe AS TenBaiHoc,
                    bh.KhoiLop
             FROM nhom_video nv
             JOIN video_bai_giang v ON nv.MaVideo = v.MaVideo
             LEFT JOIN bai_hoc bh ON v.MaBaiHoc = bh.MaBaiHoc
             WHERE nv.MaNhom = ?
               AND v.TrangThai = 'active'
             ORDER BY nv.ThuTu ASC, v.ThuTu ASC, v.MaVideo ASC"
        );
        $stmt->execute([$maNhom]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy danh sách đề trắc nghiệm giáo viên đã lựa chọn từ kho cho nhóm.
     */
    public function getDeThiTrongNhom(int $maNhom): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT dt.*,
                    ndt.ThuTu AS ThuTuTrongNhom,
                    ndt.NgayThem,
                    bh.TieuDe AS TenBaiHoc,
                    bh.KhoiLop,
                    (SELECT COUNT(*) FROM cau_hoi ch WHERE ch.MaDe = dt.MaDe) AS SoCauHienCo
             FROM nhom_de_thi ndt
             JOIN de_trac_nghiem dt ON ndt.MaDe = dt.MaDe
             LEFT JOIN bai_hoc bh ON dt.MaBaiHoc = bh.MaBaiHoc
             WHERE ndt.MaNhom = ?
             ORDER BY ndt.ThuTu ASC, dt.MaDe ASC"
        );
        $stmt->execute([$maNhom]);
        return $stmt->fetchAll();
    }
}
