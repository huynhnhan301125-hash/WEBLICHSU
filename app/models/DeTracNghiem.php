<?php
/**
 * Model truy vấn đề trắc nghiệm và ngân hàng câu hỏi (`de_trac_nghiem`, `cau_hoi`).
 */
class DeTracNghiem {
    private ?PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Lấy danh sách đề thi (kèm tên bài học, số câu hiện có), hỗ trợ lọc khối lớp và loại đề.
     */
    public function getAll(?string $khoiLop = null, ?string $loaiDe = null): array {
        if (!$this->db) return [];

        $sql = "SELECT dt.*, bh.TieuDe AS TenBaiHoc, bh.KhoiLop,
                       (SELECT COUNT(*) FROM cau_hoi ch WHERE ch.MaDe = dt.MaDe) AS SoCauHienCo
                FROM de_trac_nghiem dt
                LEFT JOIN bai_hoc bh ON dt.MaBaiHoc = bh.MaBaiHoc
                WHERE 1 = 1";
        $params = [];

        if ($loaiDe !== null && $loaiDe !== '') {
            $sql .= " AND dt.LoaiDe = ?";
            $params[] = $loaiDe;
        }

        if ($khoiLop === 'on-thi') {
            $sql .= " AND (dt.LoaiDe = 'ThiThu' OR dt.MaBaiHoc IS NULL OR bh.KhoiLop = 'on-thi')";
        } elseif ($khoiLop !== null && in_array($khoiLop, ['10', '11', '12'], true)) {
            $sql .= " AND bh.KhoiLop = ?";
            $params[] = $khoiLop;
        }

        $sql .= " ORDER BY dt.MaDe ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Lấy danh sách các đề đang bật hiển thị Bảng xếp hạng.
     */
    public function getAllForBXH(): array {
        if (!$this->db) return [];
        return $this->db->query(
            "SELECT dt.*, bh.TieuDe AS TenBaiHoc
             FROM de_trac_nghiem dt
             LEFT JOIN bai_hoc bh ON dt.MaBaiHoc = bh.MaBaiHoc
             WHERE dt.HienThiBXH = 1
             ORDER BY dt.MaDe ASC"
        )->fetchAll();
    }

    /**
     * Lấy thông tin cấu hình của một đề thi theo mã.
     */
    public function getById(int $id): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare("SELECT * FROM de_trac_nghiem WHERE MaDe = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Lấy toàn bộ câu hỏi thuộc một đề thi.
     */
    public function getCauHoi(int $maDe): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare("SELECT * FROM cau_hoi WHERE MaDe = ? ORDER BY MaCauHoi ASC");
        $stmt->execute([$maDe]);
        return $stmt->fetchAll();
    }

    /**
     * Bốc ngẫu nhiên một số lượng câu hỏi của đề.
     */
    public function getRandomCauHoi(int $maDe, int $soCau): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare("SELECT * FROM cau_hoi WHERE MaDe = ? ORDER BY RAND() LIMIT ?");
        // Phải ép PARAM_INT vì PDO tắt EMULATE_PREPARES sẽ từ chối chuỗi trong LIMIT
        $stmt->bindValue(1, $maDe, PDO::PARAM_INT);
        $stmt->bindValue(2, max(1, $soCau), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Tải lại danh sách câu hỏi theo đúng thứ tự ID đã lưu trong Session lúc sinh đề.
     */
    public function getCauHoiByIds(array $ids): array {
        if (!$this->db || empty($ids)) return [];
        $cleanIds = array_values(array_filter(array_map('intval', $ids), fn($id) => $id > 0));
        if (empty($cleanIds)) return [];

        $placeholders = implode(',', array_fill(0, count($cleanIds), '?'));
        $stmt = $this->db->prepare("SELECT * FROM cau_hoi WHERE MaCauHoi IN ($placeholders)");
        $stmt->execute($cleanIds);
        $rows = $stmt->fetchAll();

        $byId = [];
        foreach ($rows as $r) {
            $byId[(int)$r['MaCauHoi']] = $r;
        }
        $ordered = [];
        foreach ($cleanIds as $id) {
            if (isset($byId[$id])) {
                $ordered[] = $byId[$id];
            }
        }
        return $ordered;
    }

    /**
     * Đếm số câu hỏi hiện có trong kho của một đề.
     */
    public function countCauHoiByDe(int $maDe): int {
        if (!$this->db) return 0;
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM cau_hoi WHERE MaDe = ?");
        $stmt->execute([$maDe]);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Đếm tổng số đề trắc nghiệm toàn hệ thống.
     */
    /** Đếm đề thi thử (LoaiDe = 'ThiThu'). */
    public function countThiThu(): int {
        if (!$this->db) return 0;
        return (int)$this->db->query("SELECT COUNT(*) FROM de_trac_nghiem WHERE LoaiDe = 'ThiThu'")->fetchColumn();
    }

    public function countAll(): int {
        if (!$this->db) return 0;
        return (int)$this->db->query("SELECT COUNT(*) FROM de_trac_nghiem")->fetchColumn();
    }

    /**
     * Đếm tổng số câu hỏi toàn hệ thống.
     */
    public function countCauHoi(): int {
        if (!$this->db) return 0;
        return (int)$this->db->query("SELECT COUNT(*) FROM cau_hoi")->fetchColumn();
    }

    // ── Phần quản trị đề trắc nghiệm (Admin) ────────────────────────────────

    /** Tạo đề trắc nghiệm mới, trả về mã đề vừa tạo. */
    public function create(array $d): int {
        if (!$this->db) return 0;
        $stmt = $this->db->prepare(
            "INSERT INTO de_trac_nghiem
                (TenDe, LoaiDe, MaBaiHoc, SoCauHoi, ThoiGianGioiHan, DiemDat, HienThiBXH, SoViTriBXH)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $d['TenDe'], $d['LoaiDe'], $d['MaBaiHoc'], $d['SoCauHoi'],
            $d['ThoiGianGioiHan'], $d['DiemDat'], $d['HienThiBXH'], $d['SoViTriBXH'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    /** Cập nhật cấu hình một đề trắc nghiệm. */
    public function update(int $maDe, array $d): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare(
            "UPDATE de_trac_nghiem
             SET TenDe = ?, LoaiDe = ?, MaBaiHoc = ?, SoCauHoi = ?, ThoiGianGioiHan = ?,
                 DiemDat = ?, HienThiBXH = ?, SoViTriBXH = ?
             WHERE MaDe = ?"
        );
        return $stmt->execute([
            $d['TenDe'], $d['LoaiDe'], $d['MaBaiHoc'], $d['SoCauHoi'],
            $d['ThoiGianGioiHan'], $d['DiemDat'], $d['HienThiBXH'], $d['SoViTriBXH'], $maDe,
        ]);
    }

    /** Xóa đề (câu hỏi và lượt làm bài của đề tự xóa theo CASCADE). */
    public function delete(int $maDe): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare("DELETE FROM de_trac_nghiem WHERE MaDe = ?");
        return $stmt->execute([$maDe]);
    }

}
