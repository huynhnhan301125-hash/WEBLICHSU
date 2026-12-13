<?php
/**
 * Model thao tác ngân hàng câu hỏi trên bảng `cau_hoi` (dùng cho quản trị câu hỏi).
 */
class CauHoi {
    private ?PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Lấy danh sách câu hỏi thuộc một đề trắc nghiệm.
     */
    public function getByDe(int $maDe): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare("SELECT * FROM cau_hoi WHERE MaDe = ? ORDER BY MaCauHoi ASC");
        $stmt->execute([$maDe]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy chi tiết một câu hỏi theo mã ID.
     */
    public function getById(int $id): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare("SELECT * FROM cau_hoi WHERE MaCauHoi = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    // ── Phần quản trị câu hỏi (Admin) ───────────────────────────────────────

    /** Thêm một câu hỏi vào đề, trả về mã câu hỏi vừa tạo. */
    public function create(array $d): int {
        if (!$this->db) return 0;
        $stmt = $this->db->prepare(
            "INSERT INTO cau_hoi (MaDe, NoiDung, DapAnA, DapAnB, DapAnC, DapAnD, DapAnDung, GiaiThich, DoKho)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $d['MaDe'], $d['NoiDung'], $d['DapAnA'], $d['DapAnB'], $d['DapAnC'],
            $d['DapAnD'], $d['DapAnDung'], $d['GiaiThich'], $d['DoKho'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    /** Cập nhật nội dung một câu hỏi. */
    public function update(int $maCauHoi, array $d): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare(
            "UPDATE cau_hoi
             SET NoiDung = ?, DapAnA = ?, DapAnB = ?, DapAnC = ?, DapAnD = ?,
                 DapAnDung = ?, GiaiThich = ?, DoKho = ?
             WHERE MaCauHoi = ?"
        );
        return $stmt->execute([
            $d['NoiDung'], $d['DapAnA'], $d['DapAnB'], $d['DapAnC'], $d['DapAnD'],
            $d['DapAnDung'], $d['GiaiThich'], $d['DoKho'], $maCauHoi,
        ]);
    }

    /** Xóa một câu hỏi khỏi ngân hàng. */
    public function delete(int $maCauHoi): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare("DELETE FROM cau_hoi WHERE MaCauHoi = ?");
        return $stmt->execute([$maCauHoi]);
    }

}
