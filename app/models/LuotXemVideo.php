<?php
/**
 * Model quản lý lượt xác nhận xem video bài giảng trên bảng `luot_xem_video`.
 */
class LuotXemVideo {
    private ?PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Tìm một video đang hoạt động theo mã ID.
     */
    public function findVideoById(int $maVideo): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare("SELECT * FROM video_bai_giang WHERE MaVideo = ? AND TrangThai = 'active' LIMIT 1");
        $stmt->execute([$maVideo]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Lấy toàn bộ mã video mà học viên đã từng xác nhận xem.
     */
    public function getAllWatchedVideoIds(int $maTaiKhoan): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT DISTINCT MaVideo FROM luot_xem_video WHERE MaTaiKhoan = ?"
        );
        $stmt->execute([$maTaiKhoan]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    /**
     * Lấy danh sách mã video thuộc bài học mà học viên đã xác nhận xem.
     */
    public function getWatchedVideoIds(int $maTaiKhoan, int $maBaiHoc): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT DISTINCT lxv.MaVideo
             FROM luot_xem_video lxv
             JOIN video_bai_giang v ON lxv.MaVideo = v.MaVideo
             WHERE lxv.MaTaiKhoan = ? AND v.MaBaiHoc = ?"
        );
        $stmt->execute([$maTaiKhoan, $maBaiHoc]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    /**
     * Kiểm tra điều kiện mở khóa bài tập: học viên đã xem ít nhất 1 video của bài (hoặc bài không có video).
     */
    public function daXemVideoTrongBai(int $maTaiKhoan, int $maBaiHoc): bool {
        if (!$this->db) return true;

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM video_bai_giang WHERE MaBaiHoc = ? AND TrangThai = 'active'");
        $stmt->execute([$maBaiHoc]);
        $soVideo = (int)$stmt->fetchColumn();

        if ($soVideo === 0) {
            return true;
        }

        return count($this->getWatchedVideoIds($maTaiKhoan, $maBaiHoc)) > 0;
    }

    /**
     * Ghi nhận hoặc cập nhật thời điểm học viên xác nhận đã xem video.
     */
    public function ghiNhanXem(int $maTaiKhoan, int $maVideo): bool {
        if (!$this->db) return false;

        $check = $this->db->prepare(
            "SELECT MaLuotXem FROM luot_xem_video WHERE MaTaiKhoan = ? AND MaVideo = ? LIMIT 1"
        );
        $check->execute([$maTaiKhoan, $maVideo]);
        $existingId = $check->fetchColumn();

        if ($existingId) {
            $upd = $this->db->prepare("UPDATE luot_xem_video SET ThoiDiemXem = NOW() WHERE MaLuotXem = ?");
            return $upd->execute([$existingId]);
        }

        $ins = $this->db->prepare(
            "INSERT INTO luot_xem_video (MaTaiKhoan, MaVideo, ThoiDiemXem) VALUES (?, ?, NOW())"
        );
        return $ins->execute([$maTaiKhoan, $maVideo]);
    }
}
