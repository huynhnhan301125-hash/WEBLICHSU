<?php
/**
 * Model truy vấn lộ trình học tập và các bài học thuộc lộ trình.
 */
class LoTrinh {
    private ?PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Lấy danh sách lộ trình (kèm số bài học), có thể lọc theo khối lớp.
     */
    public function getAll(?string $khoiLop = null): array {
        if (!$this->db) return [];

        $sql = "SELECT lt.*,
                       (SELECT COUNT(*) FROM lo_trinh_bai_hoc lbh WHERE lbh.MaLoTrinh = lt.MaLoTrinh) AS SoBaiHoc
                FROM lo_trinh lt";
        $params = [];

        $validLop = ['10', '11', '12', 'on-thi'];
        if ($khoiLop !== null && in_array($khoiLop, $validLop, true)) {
            $sql .= " WHERE lt.KhoiLop = ?";
            $params[] = $khoiLop;
        }

        $sql .= " ORDER BY lt.ThuTu ASC, lt.MaLoTrinh ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Lấy chi tiết một lộ trình theo mã.
     */
    public function getById(int $id): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare("SELECT * FROM lo_trinh WHERE MaLoTrinh = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Lấy các bài học thuộc một lộ trình (kèm số video, số đề thi và lọc theo từ khóa).
     */
    public function getBaiHocByLoTrinh(int $maLoTrinh, ?string $keyword = null): array {
        if (!$this->db) return [];

        $sql = "SELECT bh.*, lbh.ThuTu AS ThuTuTrongLo,
                       (SELECT COUNT(*) FROM video_bai_giang v WHERE v.MaBaiHoc = bh.MaBaiHoc AND v.TrangThai = 'active') AS SoVideo,
                       (SELECT COUNT(*) FROM de_trac_nghiem d WHERE d.MaBaiHoc = bh.MaBaiHoc) AS SoDeThi
                FROM bai_hoc bh
                JOIN lo_trinh_bai_hoc lbh ON bh.MaBaiHoc = lbh.MaBaiHoc
                WHERE lbh.MaLoTrinh = ?";
        $params = [$maLoTrinh];

        if ($keyword !== null && trim($keyword) !== '') {
            $kw = '%' . trim($keyword) . '%';
            $sql .= " AND (bh.TieuDe LIKE ? OR bh.MoTa LIKE ?)";
            $params[] = $kw;
            $params[] = $kw;
        }

        $sql .= " ORDER BY lbh.ThuTu ASC, bh.ThuTu ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // ── Phần quản trị lộ trình (Admin) ──────────────────────────────────────

    /** Tạo lộ trình mới, trả về mã lộ trình vừa tạo. */
    public function create(string $tenLoTrinh, ?string $moTa, string $khoiLop, int $thuTu): int {
        if (!$this->db) return 0;
        if (!in_array($khoiLop, ['10', '11', '12', 'on-thi'], true)) $khoiLop = '10';
        $stmt = $this->db->prepare(
            "INSERT INTO lo_trinh (TenLoTrinh, MoTa, KhoiLop, ThuTu) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$tenLoTrinh, $moTa, $khoiLop, $thuTu]);
        return (int)$this->db->lastInsertId();
    }

    /** Cập nhật thông tin lộ trình. */
    public function update(int $maLoTrinh, string $tenLoTrinh, ?string $moTa, string $khoiLop, int $thuTu): bool {
        if (!$this->db) return false;
        if (!in_array($khoiLop, ['10', '11', '12', 'on-thi'], true)) $khoiLop = '10';
        $stmt = $this->db->prepare(
            "UPDATE lo_trinh SET TenLoTrinh = ?, MoTa = ?, KhoiLop = ?, ThuTu = ? WHERE MaLoTrinh = ?"
        );
        return $stmt->execute([$tenLoTrinh, $moTa, $khoiLop, $thuTu, $maLoTrinh]);
    }

    /** Xóa lộ trình (các dòng gắn bài học tự xóa theo CASCADE). */
    public function delete(int $maLoTrinh): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare("DELETE FROM lo_trinh WHERE MaLoTrinh = ?");
        return $stmt->execute([$maLoTrinh]);
    }

    /** Danh sách mã bài học đang gắn trong lộ trình, theo thứ tự hiển thị. */
    public function getBaiHocIds(int $maLoTrinh): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT MaBaiHoc FROM lo_trinh_bai_hoc WHERE MaLoTrinh = ? ORDER BY ThuTu ASC"
        );
        $stmt->execute([$maLoTrinh]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    /** Gắn lại toàn bộ bài học cho lộ trình theo đúng thứ tự mảng truyền vào. */
    public function setBaiHoc(int $maLoTrinh, array $maBaiHocList): bool {
        if (!$this->db) return false;
        $this->db->beginTransaction();
        try {
            $del = $this->db->prepare("DELETE FROM lo_trinh_bai_hoc WHERE MaLoTrinh = ?");
            $del->execute([$maLoTrinh]);
            $ins = $this->db->prepare(
                "INSERT INTO lo_trinh_bai_hoc (MaLoTrinh, MaBaiHoc, ThuTu) VALUES (?, ?, ?)"
            );
            $thuTu = 1;
            foreach ($maBaiHocList as $maBaiHoc) {
                $maBaiHoc = (int)$maBaiHoc;
                if ($maBaiHoc <= 0) continue;
                $ins->execute([$maLoTrinh, $maBaiHoc, $thuTu++]);
            }
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            error_log($e->getMessage());
            return false;
        }
    }

    /** Đếm tổng số lộ trình (thẻ thống kê trang tổng quan). */
    public function countAll(): int {
        if (!$this->db) return 0;
        return (int)$this->db->query("SELECT COUNT(*) FROM lo_trinh")->fetchColumn();
    }


    /** Tên các lộ trình KHÁC mà từng bài học đang thuộc về: [MaBaiHoc => "Tên A, Tên B"]. */
    public function getTenLoTrinhKhacTheoBaiHoc(int $truMaLoTrinh): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT ltb.MaBaiHoc, GROUP_CONCAT(lt.TenLoTrinh ORDER BY lt.ThuTu SEPARATOR ', ') AS TenLoTrinh
               FROM lo_trinh_bai_hoc ltb
               JOIN lo_trinh lt ON lt.MaLoTrinh = ltb.MaLoTrinh
              WHERE ltb.MaLoTrinh <> ?
              GROUP BY ltb.MaBaiHoc"
        );
        $stmt->execute([$truMaLoTrinh]);
        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $map[(int)$row['MaBaiHoc']] = $row['TenLoTrinh'];
        }
        return $map;
    }

    /** Mã lộ trình đầu tiên bài học đang thuộc về (null nếu chưa thuộc lộ trình nào). */
    public function getMaLoTrinhCuaBaiHoc(int $maBaiHoc): ?int {
        if (!$this->db) return null;
        $stmt = $this->db->prepare(
            "SELECT MaLoTrinh FROM lo_trinh_bai_hoc WHERE MaBaiHoc = ? ORDER BY MaLoTrinh ASC LIMIT 1"
        );
        $stmt->execute([$maBaiHoc]);
        $val = $stmt->fetchColumn();
        return $val === false ? null : (int)$val;
    }

    /** Gỡ bài học khỏi mọi lộ trình (dùng khi lưu form Bài học). */
    public function goBaiHocKhoiMoiLoTrinh(int $maBaiHoc): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare("DELETE FROM lo_trinh_bai_hoc WHERE MaBaiHoc = ?");
        return $stmt->execute([$maBaiHoc]);
    }

    /** Gắn một bài học vào lộ trình (bỏ qua nếu đã gắn), thứ tự xếp cuối danh sách. */
    public function ganMotBaiHoc(int $maLoTrinh, int $maBaiHoc): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare(
            "INSERT IGNORE INTO lo_trinh_bai_hoc (MaLoTrinh, MaBaiHoc, ThuTu)
             VALUES (?, ?, (SELECT COALESCE(MAX(ThuTu), 0) + 1 FROM lo_trinh_bai_hoc ltb WHERE ltb.MaLoTrinh = ?))"
        );
        return $stmt->execute([$maLoTrinh, $maBaiHoc, $maLoTrinh]);
    }

    /** Gỡ bài học khỏi đúng một lộ trình. */
    public function goBaiHocKhoiLoTrinh(int $maLoTrinh, int $maBaiHoc): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare(
            "DELETE FROM lo_trinh_bai_hoc WHERE MaLoTrinh = ? AND MaBaiHoc = ?"
        );
        return $stmt->execute([$maLoTrinh, $maBaiHoc]);
    }
}
