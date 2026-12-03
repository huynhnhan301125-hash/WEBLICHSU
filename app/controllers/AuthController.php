<?php
require_once APP_ROOT . '/models/TaiKhoan.php';

/**
 * Xử lý đăng nhập, đăng ký và đăng xuất tài khoản.
 */
class AuthController extends Controller {

    /**
     * Hiển thị form đăng nhập (tự chuyển trang nếu đã đăng nhập sẵn).
     */
    public function loginForm(): void {
        if (Auth::isLoggedIn()) {
            $this->redirect(Auth::isAdmin() ? '/admin' : '/hoc-vien');
            return;
        }
        $this->render('auth/login', ['pageTitle' => 'Đăng nhập — Sử Việt']);
    }

    /**
     * Xác thực đăng nhập bằng tên đăng nhập hoặc email và mở phiên làm việc.
     */
    public function login(): void {
        $identifier = trim($_POST['ten_dang_nhap'] ?? '');
        $matKhau    = $_POST['mat_khau'] ?? '';

        if ($identifier === '' || $matKhau === '') {
            $this->render('auth/login', [
                'error'     => 'Vui lòng nhập đầy đủ tên đăng nhập/email và mật khẩu.',
                'pageTitle' => 'Đăng nhập — Sử Việt',
            ]);
            return;
        }

        $model = new TaiKhoan();
        $user  = $model->findByLoginIdentifier($identifier);

        if (!$user) {
            $this->render('auth/login', [
                'error'           => 'Tài khoản không tồn tại trong hệ thống.',
                'suggestRegister' => true,
                'pageTitle'       => 'Đăng nhập — Sử Việt',
            ]);
            return;
        }

        if (($user['TrangThai'] ?? '') !== 'active') {
            $this->render('auth/login', [
                'error'     => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.',
                'pageTitle' => 'Đăng nhập — Sử Việt',
            ]);
            return;
        }

        $isMatched = false;
        if (password_verify($matKhau, $user['MatKhau'])) {
            $isMatched = true;
        } elseif ($user['MatKhau'] === $matKhau) {
            // Tự động băm mật khẩu mẫu dạng chữ thường sang chuẩn Bcrypt ở lần đăng nhập đầu
            $isMatched = true;
            $model->updatePassword((int)$user['MaTaiKhoan'], $matKhau);
        }

        if (!$isMatched) {
            $this->render('auth/login', [
                'error'     => 'Mật khẩu không chính xác.',
                'pageTitle' => 'Đăng nhập — Sử Việt',
            ]);
            return;
        }

        Auth::login($user);
        $this->redirect($user['VaiTro'] === 'admin' ? '/admin' : '/hoc-vien');
    }

    /**
     * Hiển thị form đăng ký tài khoản học viên mới.
     */
    public function registerForm(): void {
        if (Auth::isLoggedIn()) {
            $this->redirect(Auth::isAdmin() ? '/admin' : '/hoc-vien');
            return;
        }
        $this->render('auth/register', ['pageTitle' => 'Đăng ký miễn phí — Sử Việt']);
    }

    /**
     * Kiểm tra dữ liệu đăng ký, chống trùng lặp và tạo tài khoản mới.
     */
    public function register(): void {
        $hoTen          = trim($_POST['ho_ten'] ?? '');
        $tenDangNhap    = trim($_POST['ten_dang_nhap'] ?? '');
        $email          = trim($_POST['email'] ?? '');
        $matKhau        = $_POST['mat_khau'] ?? '';
        $xacNhanMatKhau = $_POST['xac_nhan_mat_khau'] ?? '';

        $errors = [];
        if ($hoTen === '') {
            $errors[] = 'Vui lòng nhập họ và tên.';
        }
        if (!preg_match('/^[a-zA-Z0-9_]{4,50}$/', $tenDangNhap)) {
            $errors[] = 'Tên đăng nhập gồm 4–50 ký tự chữ, số hoặc dấu gạch dưới (không dấu cách).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Địa chỉ email không hợp lệ.';
        }
        if (strlen($matKhau) < 6) {
            $errors[] = 'Mật khẩu tối thiểu 6 ký tự.';
        }
        if ($matKhau !== $xacNhanMatKhau) {
            $errors[] = 'Mật khẩu nhập lại không khớp.';
        }

        if ($errors) {
            $this->render('auth/register', ['errors' => $errors, 'pageTitle' => 'Đăng ký — Sử Việt']);
            return;
        }

        $model = new TaiKhoan();
        if ($model->findByTenDangNhap($tenDangNhap)) {
            $this->render('auth/register', ['errors' => ['Tên đăng nhập đã tồn tại, vui lòng chọn tên khác.'], 'pageTitle' => 'Đăng ký — Sử Việt']);
            return;
        }
        if ($model->findByEmail($email)) {
            $this->render('auth/register', ['errors' => ['Email này đã được sử dụng.'], 'pageTitle' => 'Đăng ký — Sử Việt']);
            return;
        }

        $model->create($tenDangNhap, $matKhau, $hoTen, $email);
        $this->redirect('/dang-nhap?registered=1');
    }

    /**
     * Hủy phiên đăng nhập và đưa người dùng về Trang chủ.
     */
    public function logout(): void {
        Auth::logout();
        $this->redirect('/');
    }
}
