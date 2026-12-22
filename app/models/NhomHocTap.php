<?php
/**
 * Model nhóm học tập do Giáo viên tạo.
 * Bảng: `nhom_hoc_tap`, `thanh_vien_nhom`, `nhom_hoc_tap_bai_hoc`, `nhom_hoc_tap_de_thi`.
 */
class NhomHocTap {
    private ?PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /** Sinh mã tham gia dạng SV-XXXX (chữ/số dễ đọc, tránh ký tự gây nhầm 0/O, 1/I). */
    private function generateJoinCode(): string {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $code = 'SV-';
            for ($i = 0; $i < 4; $i++) {
                $code .= $chars[random_int(0, strlen($chars) - 1)];
            }
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM nhom_hoc_tap WHERE MaThamGia = ?");
            $stmt->execute([$code]);
        } while ((int)$stmt->fetchColumn() > 0);
        return $code;
    }

    /** Danh sách nhóm của một giáo viên (kèm số thành viên, số bài/đề đã gắn). */
    public function getByTeacher(int $maGiaoVien, ?string $keyword = null): array {
        if (!$this->db) return [];
        $sql = "SELECT n.*,
                       (SELECT COUNT(*) FROM thanh_vien_nhom tv WHERE tv.MaNhom = n.MaNhom) AS SoThanhVien,
                       (SELECT COUNT(*) FROM nhom_hoc_tap_bai_hoc nb WHERE nb.MaNhom = n.MaNhom) AS SoBaiHocGan,
                       (SELECT COUNT(*) FROM nhom_hoc_tap_de_thi nd WHERE nd.MaNhom = n.MaNhom) AS SoDeThiGan
                FROM nhom_hoc_tap n
                WHERE n.MaGiaoVien = ?";
        $params = [$maGiaoVien];
        if ($keyword !== null && trim($keyword) !== '') {
            $sql .= " AND (n.TenNhom LIKE ? OR n.MaThamGia LIKE ?)";
            $kw = '%' . trim($keyword) . '%';
            $params[] = $kw; $params[] = $kw;
        }
        $sql .= " ORDER BY n.TrangThai ASC, n.NgayTao DESC, n.MaNhom DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Danh sách mọi nhóm cho Admin (kèm tên giáo viên và các số liệu tổng hợp). */
    public function getAllAdmin(?string $keyword = null): array {
        if (!$this->db) return [];
        $sql = "SELECT n.*, tk.HoTen AS TenGiaoVien, tk.TenDangNhap AS TenDangNhapGV,
                       (SELECT COUNT(*) FROM thanh_vien_nhom tv WHERE tv.MaNhom = n.MaNhom) AS SoThanhVien,
                       (SELECT COUNT(*) FROM nhom_hoc_tap_bai_hoc nb WHERE nb.MaNhom = n.MaNhom) AS SoBaiHocGan,
                       (SELECT COUNT(*) FROM nhom_hoc_tap_de_thi nd WHERE nd.MaNhom = n.MaNhom) AS SoDeThiGan
                FROM nhom_hoc_tap n
                JOIN tai_khoan tk ON n.MaGiaoVien = tk.MaTaiKhoan
                WHERE 1 = 1";
        $params = [];
        if ($keyword !== null && trim($keyword) !== '') {
            $kw = '%' . trim($keyword) . '%';
            $sql .= " AND (n.TenNhom LIKE ? OR n.MaThamGia LIKE ? OR tk.HoTen LIKE ?)";
            $params[] = $kw; $params[] = $kw; $params[] = $kw;
        }
        $sql .= " ORDER BY n.NgayTao DESC, n.MaNhom DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Chi tiết một nhóm (kèm tên giáo viên phụ trách). */
    public function getById(int $maNhom): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare(
            "SELECT n.*, tk.HoTen AS TenGiaoVien
             FROM nhom_hoc_tap n
             JOIN tai_khoan tk ON n.MaGiaoVien = tk.MaTaiKhoan
             WHERE n.MaNhom = ? LIMIT 1"
        );
        $stmt->execute([$maNhom]);
        return $stmt->fetch() ?: null;
    }

    /** Tìm nhóm đang mở của giáo viên đang hoạt động theo mã tham gia. */
    public function findByJoinCode(string $maThamGia): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare(
            "SELECT n.*, tk.HoTen AS TenGiaoVien
             FROM nhom_hoc_tap n
             JOIN tai_khoan tk ON n.MaGiaoVien = tk.MaTaiKhoan
             WHERE n.MaThamGia = ? AND n.TrangThai = 'active' AND tk.TrangThai = 'active' LIMIT 1"
        );
        $stmt->execute([strtoupper(trim($maThamGia))]);
        return $stmt->fetch() ?: null;
    }

    /** Tạo nhóm mới (tự sinh MaThamGia), trả về mã nhóm vừa tạo. */
    public function create(int $maGiaoVien, string $tenNhom, ?string $moTa): int {
        if (!$this->db) return 0;
        $stmt = $this->db->prepare(
            "INSERT INTO nhom_hoc_tap (TenNhom, MoTa, MaThamGia, MaGiaoVien, TrangThai)
             VALUES (?, ?, ?, ?, 'active')"
        );
        $stmt->execute([$tenNhom, $moTa, $this->generateJoinCode(), $maGiaoVien]);
        return (int)$this->db->lastInsertId();
    }

    /** Cập nhật tên/mô tả của nhóm. */
    public function update(int $maNhom, string $tenNhom, ?string $moTa): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare(
            "UPDATE nhom_hoc_tap SET TenNhom = ?, MoTa = ? WHERE MaNhom = ?"
        );
        return $stmt->execute([$tenNhom, $moTa, $maNhom]);
    }

    /** Đóng hoặc mở lại nhóm ('closed' = không nhận thêm học viên). */
    public function updateStatus(int $maNhom, string $trangThai): bool {
        if (!$this->db) return false;
        if (!in_array($trangThai, ['active', 'closed'], true)) return false;
        $stmt = $this->db->prepare(
            "UPDATE nhom_hoc_tap SET TrangThai = ? WHERE MaNhom = ?"
        );
        return $stmt->execute([$trangThai, $maNhom]);
    }

    /** Sinh lại mã tham gia mới (mã cũ hết hiệu lực), trả về mã mới. */
    public function regenerateJoinCode(int $maNhom): ?string {
        if (!$this->db) return null;
        $code = $this->generateJoinCode();
        $stmt = $this->db->prepare(
            "UPDATE nhom_hoc_tap SET MaThamGia = ? WHERE MaNhom = ?"
        );
        return $stmt->execute([$code, $maNhom]) ? $code : null;
    }

    /** Xóa nhóm (thành viên và bài/đề đã gắn tự xóa theo CASCADE). */
    public function delete(int $maNhom): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare("DELETE FROM nhom_hoc_tap WHERE MaNhom = ?");
        return $stmt->execute([$maNhom]);
    }

    /** Danh sách học viên đang thuộc nhóm. */
    public function getMembers(int $maNhom): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT tk.MaTaiKhoan, tk.TenDangNhap, tk.HoTen, tk.Email, tk.TrangThai, tv.NgayThamGia
             FROM thanh_vien_nhom tv
             JOIN tai_khoan tk ON tv.MaTaiKhoan = tk.MaTaiKhoan
             WHERE tv.MaNhom = ?
             ORDER BY tv.NgayThamGia ASC, tk.HoTen ASC"
        );
        $stmt->execute([$maNhom]);
        return $stmt->fetchAll();
    }

    /**
     * Tiến độ & điểm làm bài của từng học viên trong nhóm
     * (tổng hợp từ luot_lam_bai và luot_xem_video, lọc theo thành viên nhóm).
     */
    public function getMemberProgress(int $maNhom): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT tk.MaTaiKhoan, tk.TenDangNhap, tk.HoTen, tk.Email, tk.TrangThai, tv.NgayThamGia,
                    (SELECT COUNT(*) FROM luot_lam_bai llb
                      WHERE llb.MaTaiKhoan = tk.MaTaiKhoan
                        AND llb.Diem IS NOT NULL AND llb.ThoiGianNopBai IS NOT NULL) AS TongLuotThi,
                    (SELECT AVG(llb.Diem) FROM luot_lam_bai llb
                      WHERE llb.MaTaiKhoan = tk.MaTaiKhoan
                        AND llb.Diem IS NOT NULL AND llb.ThoiGianNopBai IS NOT NULL) AS DiemTrungBinh,
                    (SELECT MAX(llb.Diem) FROM luot_lam_bai llb
                      WHERE llb.MaTaiKhoan = tk.MaTaiKhoan
                        AND llb.Diem IS NOT NULL AND llb.ThoiGianNopBai IS NOT NULL) AS DiemCaoNhat,
                    (SELECT COUNT(DISTINCT llb.MaDe) FROM luot_lam_bai llb
                      JOIN de_trac_nghiem dt ON llb.MaDe = dt.MaDe
                      WHERE llb.MaTaiKhoan = tk.MaTaiKhoan
                        AND llb.Diem IS NOT NULL AND llb.Diem >= dt.DiemDat) AS SoDeDaDat,
                    (SELECT COUNT(DISTINCT lxv.MaVideo) FROM luot_xem_video lxv
                      WHERE lxv.MaTaiKhoan = tk.MaTaiKhoan) AS SoVideoDaXem,
                    (SELECT MAX(llb.ThoiGianNopBai) FROM luot_lam_bai llb
                      WHERE llb.MaTaiKhoan = tk.MaTaiKhoan
                        AND llb.ThoiGianNopBai IS NOT NULL) AS LanLamGanNhat
             FROM thanh_vien_nhom tv
             JOIN tai_khoan tk ON tv.MaTaiKhoan = tk.MaTaiKhoan
             WHERE tv.MaNhom = ?
             ORDER BY tk.HoTen ASC"
        );
        $stmt->execute([$maNhom]);
        return $stmt->fetchAll();
    }

    /** Nhóm giáo viên (SV-XXXX) đang mở mà học viên đã tham gia. */
    public function getNhomCuaHocVien(int $maTaiKhoan): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT n.*, tk.HoTen AS TenGiaoVien, tv.NgayThamGia,
                    (SELECT COUNT(*) FROM nhom_hoc_tap_bai_hoc nb WHERE nb.MaNhom = n.MaNhom) AS SoBaiHocGan,
                    (SELECT COUNT(*) FROM nhom_hoc_tap_de_thi nd WHERE nd.MaNhom = n.MaNhom) AS SoDeThiGan,
                    (SELECT COUNT(*) FROM thanh_vien_nhom tv2 WHERE tv2.MaNhom = n.MaNhom) AS SoThanhVien
             FROM thanh_vien_nhom tv
             JOIN nhom_hoc_tap n ON n.MaNhom = tv.MaNhom
             JOIN tai_khoan tk ON tk.MaTaiKhoan = n.MaGiaoVien
             WHERE tv.MaTaiKhoan = ? AND n.TrangThai = 'active' AND tk.TrangThai = 'active'
             ORDER BY tv.NgayThamGia DESC"
        );
        $stmt->execute([$maTaiKhoan]);
        return $stmt->fetchAll();
    }

    /** Thông tin chi tiết một nhóm SV-XXXX nếu học viên là thành viên và nhóm đang mở. */
    public function getByIdForHocVien(int $maNhom, int $maTaiKhoan): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare(
            "SELECT n.*, tk.HoTen AS TenGiaoVien, tv.NgayThamGia,
                    (SELECT COUNT(*) FROM thanh_vien_nhom tv2 WHERE tv2.MaNhom = n.MaNhom) AS SoThanhVien
             FROM nhom_hoc_tap n
             JOIN thanh_vien_nhom tv ON n.MaNhom = tv.MaNhom
             JOIN tai_khoan tk ON n.MaGiaoVien = tk.MaTaiKhoan
             WHERE n.MaNhom = ? AND tv.MaTaiKhoan = ?
               AND n.TrangThai = 'active' AND tk.TrangThai = 'active'
             LIMIT 1"
        );
        $stmt->execute([$maNhom, $maTaiKhoan]);
        return $stmt->fetch() ?: null;
    }

    /** Kiểm tra một học viên đã thuộc nhóm hay chưa. */

    public function isMember(int $maNhom, int $maTaiKhoan): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM thanh_vien_nhom WHERE MaNhom = ? AND MaTaiKhoan = ?"
        );
        $stmt->execute([$maNhom, $maTaiKhoan]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /** Thêm một học viên vào nhóm (bỏ qua nếu đã có trong nhóm). */
    public function addMember(int $maNhom, int $maTaiKhoan): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare(
            "INSERT IGNORE INTO thanh_vien_nhom (MaNhom, MaTaiKhoan) VALUES (?, ?)"
        );
        return $stmt->execute([$maNhom, $maTaiKhoan]);
    }

    /** Loại một học viên khỏi nhóm. */
    public function removeMember(int $maNhom, int $maTaiKhoan): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare(
            "DELETE FROM thanh_vien_nhom WHERE MaNhom = ? AND MaTaiKhoan = ?"
        );
        return $stmt->execute([$maNhom, $maTaiKhoan]);
    }

    // ── Lựa chọn bài học & đề thi 'chung' gắn vào nhóm ─────────────────────

    /** Mã các bài học đang gắn vào nhóm. */
    public function getAssignedBaiHocIds(int $maNhom): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare("SELECT MaBaiHoc FROM nhom_hoc_tap_bai_hoc WHERE MaNhom = ?");
        $stmt->execute([$maNhom]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    /** Mã các đề thi đang gắn vào nhóm. */
    public function getAssignedDeIds(int $maNhom): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare("SELECT MaDe FROM nhom_hoc_tap_de_thi WHERE MaNhom = ?");
        $stmt->execute([$maNhom]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    /** Chi tiết các bài học đã gắn vào nhóm. */
    public function getAssignedBaiHoc(int $maNhom): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT bh.*,
                    (SELECT COUNT(*) FROM video_bai_giang v WHERE v.MaBaiHoc = bh.MaBaiHoc AND v.TrangThai = 'active') AS SoVideo,
                    (SELECT COUNT(*) FROM de_trac_nghiem d WHERE d.MaBaiHoc = bh.MaBaiHoc) AS SoDeThi
             FROM nhom_hoc_tap_bai_hoc nb
             JOIN bai_hoc bh ON nb.MaBaiHoc = bh.MaBaiHoc
             WHERE nb.MaNhom = ?
             ORDER BY bh.KhoiLop ASC, bh.ThuTu ASC"
        );
        $stmt->execute([$maNhom]);
        return $stmt->fetchAll();
    }

    /** Chi tiết các đề thi đã gắn vào nhóm. */
    public function getAssignedDe(int $maNhom): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT dt.*, bh.TieuDe AS TenBaiHoc, bh.KhoiLop,
                    (SELECT COUNT(*) FROM cau_hoi ch WHERE ch.MaDe = dt.MaDe) AS SoCauHienCo
             FROM nhom_hoc_tap_de_thi nd
             JOIN de_trac_nghiem dt ON nd.MaDe = dt.MaDe
             LEFT JOIN bai_hoc bh ON dt.MaBaiHoc = bh.MaBaiHoc
             WHERE nd.MaNhom = ?
             ORDER BY dt.MaDe ASC"
        );
        $stmt->execute([$maNhom]);
        return $stmt->fetchAll();
    }

    /**
     * Gắn lại toàn bộ bài học + đề thi cho nhóm theo danh sách tích chọn.
     * Chỉ thay đổi bảng nối của nhóm, không đụng dữ liệu gốc bài học/đề thi.
     */
    public function setAssigned(int $maNhom, array $maBaiHocList, array $maDeList): bool {
        if (!$this->db) return false;
        $this->db->beginTransaction();
        try {
            $this->db->prepare("DELETE FROM nhom_hoc_tap_bai_hoc WHERE MaNhom = ?")->execute([$maNhom]);
            $this->db->prepare("DELETE FROM nhom_hoc_tap_de_thi WHERE MaNhom = ?")->execute([$maNhom]);
            $insBai = $this->db->prepare("INSERT IGNORE INTO nhom_hoc_tap_bai_hoc (MaNhom, MaBaiHoc) VALUES (?, ?)");
            foreach ($maBaiHocList as $maBaiHoc) {
                if ((int)$maBaiHoc > 0) $insBai->execute([$maNhom, (int)$maBaiHoc]);
            }
            $insDe = $this->db->prepare("INSERT IGNORE INTO nhom_hoc_tap_de_thi (MaNhom, MaDe) VALUES (?, ?)");
            foreach ($maDeList as $maDe) {
                if ((int)$maDe > 0) $insDe->execute([$maNhom, (int)$maDe]);
            }
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            error_log($e->getMessage());
            return false;
        }
    }

    /** Đếm tổng số nhóm học tập (thẻ thống kê trang tổng quan Admin). */
    public function countAll(): int {
        if (!$this->db) return 0;
        return (int)$this->db->query("SELECT COUNT(*) FROM nhom_hoc_tap")->fetchColumn();
    }
}
