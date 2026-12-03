<?php
require_once APP_ROOT . '/models/BaiHoc.php';
require_once APP_ROOT . '/models/DeTracNghiem.php';
require_once APP_ROOT . '/models/TaiKhoan.php';

/**
 * Điều khiển các chức năng dành cho Quản trị viên (Admin).
 */
class AdminController extends Controller {

    /**
     * Hiển thị bảng thống kê tổng quan hệ thống.
     */
    public function dashboard(): void {
        Auth::requireAdmin();
        $bhModel = new BaiHoc();
        $deModel = new DeTracNghiem();
        $tkModel = new TaiKhoan();
        $this->render('admin/dashboard', [
            'pageTitle'   => 'Quản trị hệ thống — Sử Việt',
            'so_bai_hoc'  => $bhModel->countAll(),
            'so_cau_hoi'  => $deModel->countCauHoi(),
            'so_de'       => $deModel->countAll(),
            'so_hoc_vien' => $tkModel->countStudents(),
            'isHomePage'  => false,
        ]);
    }

    /**
     * Hiển thị danh sách bài học hiện có.
     */
    public function danhSachBaiHoc(): void {
        Auth::requireAdmin();
        $bhModel = new BaiHoc();
        $this->render('admin/bai-hoc', [
            'pageTitle'  => 'Quản lý bài học — Admin',
            'bai_hoc'    => $bhModel->getAll(),
            'isHomePage' => false,
        ]);
    }

    /**
     * Hiển thị danh sách đề trắc nghiệm hiện có.
     */
    public function danhSachDe(): void {
        Auth::requireAdmin();
        $deModel = new DeTracNghiem();
        $this->render('admin/de-trac-nghiem', [
            'pageTitle'  => 'Quản lý đề trắc nghiệm — Admin',
            'de_list'    => $deModel->getAll(),
            'isHomePage' => false,
        ]);
    }

    /**
     * Hiển thị form nhập ngân hàng câu hỏi từ file SQL.
     */
    public function nhapCauHoiForm(): void {
        Auth::requireAdmin();
        $this->render('admin/nhap-cau-hoi', [
            'pageTitle'  => 'Nhập câu hỏi từ file SQL — Admin',
            'isHomePage' => false,
        ]);
    }

    /**
     * Kiểm duyệt bảo mật file SQL tải lên (chỉ cho phép INSERT INTO cau_hoi) và thực thi trong Transaction.
     */
    public function xuLyNhapCauHoi(): void {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_FILES['sql_file']['tmp_name'])) {
            $this->render('admin/nhap-cau-hoi', [
                'error'      => 'Vui lòng chọn file SQL hợp lệ.',
                'pageTitle'  => 'Nhập câu hỏi từ file SQL — Admin',
                'isHomePage' => false,
            ]);
            return;
        }

        $file = $_FILES['sql_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($ext !== 'sql') {
            $this->render('admin/nhap-cau-hoi', [
                'error'      => 'Chỉ chấp nhận định dạng file .sql',
                'pageTitle'  => 'Nhập câu hỏi từ file SQL — Admin',
                'isHomePage' => false,
            ]);
            return;
        }

        $content = file_get_contents($file['tmp_name']);
        if (!$content) {
            $this->render('admin/nhap-cau-hoi', [
                'error'      => 'File tải lên rỗng hoặc không thể đọc được.',
                'pageTitle'  => 'Nhập câu hỏi từ file SQL — Admin',
                'isHomePage' => false,
            ]);
            return;
        }

        $statements = array_filter(array_map('trim', explode(';', $content)));
        $db = Database::getInstance();
        if (!$db) {
            $this->render('admin/nhap-cau-hoi', [
                'error'      => 'Không thể kết nối cơ sở dữ liệu để thực thi.',
                'pageTitle'  => 'Nhập câu hỏi từ file SQL — Admin',
                'isHomePage' => false,
            ]);
            return;
        }

        $imported = 0;

        $db->beginTransaction();
        try {
            foreach ($statements as $index => $sql) {
                if (empty($sql)) continue;

                // Loại bỏ comment SQL trước khi kiểm tra từ khóa nguy hiểm
                $cleanSql = preg_replace('/--.*$/m', '', $sql);
                $cleanSql = preg_replace('/\/\*.*?\*\//s', '', $cleanSql);
                $cleanSql = trim($cleanSql);
                if (empty($cleanSql)) continue;

                if (preg_match('/\b(DROP|UPDATE|DELETE|ALTER|TRUNCATE|CREATE|GRANT|REVOKE|RENAME)\b/i', $cleanSql)) {
                    throw new Exception("Lỗi bảo mật ở câu lệnh #" . ($index + 1) . ": Phát hiện câu lệnh cấm! Hệ thống chỉ chấp nhận câu lệnh INSERT.");
                }

                if (!preg_match('/^INSERT\s+INTO\s+[`]?cau_hoi[`]?/i', $cleanSql)) {
                    throw new Exception("Lỗi ở câu lệnh #" . ($index + 1) . ": Chỉ cho phép chèn dữ liệu vào bảng `cau_hoi`.");
                }

                $db->exec($cleanSql);
                $imported++;
            }
            $db->commit();
            $success = "Đã nhập thành công $imported câu hỏi vào ngân hàng câu hỏi an toàn!";
        } catch (Throwable $e) {
            $db->rollBack();
            $error = $e->getMessage();
        }

        $this->render('admin/nhap-cau-hoi', [
            'success'    => $success ?? null,
            'error'      => $error ?? null,
            'pageTitle'  => 'Nhập câu hỏi từ file SQL — Admin',
            'isHomePage' => false,
        ]);
    }
}
