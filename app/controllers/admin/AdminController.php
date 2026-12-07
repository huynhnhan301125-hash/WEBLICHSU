<?php
require_once APP_ROOT . '/models/BaiHoc.php';
require_once APP_ROOT . '/models/DeTracNghiem.php';
require_once APP_ROOT . '/models/TaiKhoan.php';

/**
 * Điều khiển các chức năng dành cho Quản trị viên (Admin).
 */
class AdminController extends Controller {

    /**
     * Kiểm tra request hiện tại có đang chạy bên trong iframe quản trị hay không.
     */
    private function isPartialRequest(): bool {
        return !empty($_GET['partial']) || !empty($_POST['partial']);
    }

    /**
     * Hiển thị bảng thống kê tổng quan hệ thống và khung quản trị tải cục bộ.
     */
    public function dashboard(): void {
        Auth::requireAdmin();
        $bhModel = new BaiHoc();
        $deModel = new DeTracNghiem();
        $tkModel = new TaiKhoan();

        $tabMap = [
            'bai-hoc'      => '/admin/bai-hoc?partial=1',
            'de-thi'       => '/admin/de-thi?partial=1',
            'nhap-cau-hoi' => '/admin/nhap-cau-hoi?partial=1',
        ];
        $activeTab = trim($_GET['tab'] ?? 'bai-hoc');
        if (!isset($tabMap[$activeTab])) {
            $activeTab = 'bai-hoc';
        }

        $this->render('admin/dashboard', [
            'pageTitle'    => 'Quản trị hệ thống — Sử Việt',
            'so_bai_hoc'   => $bhModel->countAll(),
            'so_cau_hoi'   => $deModel->countCauHoi(),
            'so_de'        => $deModel->countAll(),
            'so_hoc_vien'  => $tkModel->countStudents(),
            'iframe_src'   => BASE_URL . $tabMap[$activeTab],
            'isHomePage'   => false,
        ]);
    }

    /**
     * Hiển thị danh sách bài học hiện có.
     */
    public function danhSachBaiHoc(): void {
        Auth::requireAdmin();
        $bhModel = new BaiHoc();
        $this->render('admin/bai-hoc', [
            'pageTitle'      => 'Quản lý bài học — Admin',
            'bai_hoc'        => $bhModel->getAll(),
            'isPartial'      => $this->isPartialRequest(),
            'activeAdminTab' => 'bai-hoc',
            'isHomePage'     => false,
        ]);
    }

    /**
     * Hiển thị danh sách đề trắc nghiệm hiện có.
     */
    public function danhSachDe(): void {
        Auth::requireAdmin();
        $deModel = new DeTracNghiem();
        $this->render('admin/de-trac-nghiem', [
            'pageTitle'      => 'Quản lý đề trắc nghiệm — Admin',
            'de_list'        => $deModel->getAll(),
            'isPartial'      => $this->isPartialRequest(),
            'activeAdminTab' => 'de-thi',
            'isHomePage'     => false,
        ]);
    }

    /**
     * Render trang nhập câu hỏi SQL (dùng chung cho form ban đầu và kết quả xử lý).
     */
    private function renderImportForm(?string $success = null, ?string $error = null): void {
        $this->render('admin/nhap-cau-hoi', [
            'success'        => $success,
            'error'          => $error,
            'pageTitle'      => 'Nhập câu hỏi từ file SQL — Admin',
            'isPartial'      => $this->isPartialRequest(),
            'activeAdminTab' => 'nhap-cau-hoi',
            'isHomePage'     => false,
        ]);
    }

    /**
     * Hiển thị form nhập ngân hàng câu hỏi từ file SQL.
     */
    public function nhapCauHoiForm(): void {
        Auth::requireAdmin();
        $this->renderImportForm();
    }

    /**
     * Kiểm duyệt bảo mật file SQL tải lên (chỉ cho phép INSERT INTO cau_hoi) và thực thi trong Transaction.
     */
    public function xuLyNhapCauHoi(): void {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_FILES['sql_file']['tmp_name'])) {
            $this->renderImportForm(null, 'Vui lòng chọn file SQL hợp lệ.');
            return;
        }

        $file = $_FILES['sql_file'];
        if (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'sql') {
            $this->renderImportForm(null, 'Chỉ chấp nhận định dạng file .sql');
            return;
        }

        $content = file_get_contents($file['tmp_name']);
        if (!$content) {
            $this->renderImportForm(null, 'File tải lên rỗng hoặc không thể đọc được.');
            return;
        }

        $db = Database::getInstance();
        if (!$db) {
            $this->renderImportForm(null, 'Không thể kết nối cơ sở dữ liệu để thực thi.');
            return;
        }

        $statements = array_filter(array_map('trim', explode(';', $content)));
        $imported   = 0;
        $success    = null;
        $error      = null;

        $db->beginTransaction();
        try {
            foreach ($statements as $index => $sql) {
                $cleanSql = preg_replace('/--.*$/m', '', $sql);
                $cleanSql = trim((string)preg_replace('/\/\*.*?\*\//s', '', $cleanSql));
                if ($cleanSql === '') continue;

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

        $this->renderImportForm($success, $error);
    }
}
