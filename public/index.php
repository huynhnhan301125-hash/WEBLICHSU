<?php
/**
 * Front Controller — điểm vào duy nhất tiếp nhận và điều hướng mọi request của ứng dụng.
 */

define('APP_ROOT', dirname(__DIR__) . '/app');

require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/core/Database.php';
require_once APP_ROOT . '/core/Auth.php';
require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/core/Router.php';
require_once APP_ROOT . '/helpers/functions.php';

Auth::start();

$router = new Router();

// ── 1. Trang chủ ─────────────────────────────────────────────────────────────
$router->get('/', 'HomeController', 'index');

// ── 2. Xác thực tài khoản (Auth) ─────────────────────────────────────────────
$router->get('/dang-nhap',  'AuthController', 'loginForm');
$router->post('/dang-nhap', 'AuthController', 'login');
$router->get('/dang-ky',    'AuthController', 'registerForm');
$router->post('/dang-ky',   'AuthController', 'register');
$router->get('/dang-xuat',  'AuthController', 'logout');

// ── 3. Phân hệ Học viên ──────────────────────────────────────────────────────
$router->get('/hoc-vien',                   'StudentController', 'dashboard');
$router->get('/hoc-vien/ho-so',             'StudentController', 'hoSo');
$router->post('/hoc-vien/ho-so',            'StudentController', 'capNhatHoSo');
$router->get('/hoc-vien/bai-hoc/(\d+)',     'StudentController', 'xemBaiHoc');
$router->post('/hoc-vien/xac-nhan-video',   'StudentController', 'xacNhanVideo');
$router->get('/hoc-vien/phong-thi/(\d+)',   'StudentController', 'phongThi');
$router->get('/hoc-vien/cau-hoi',           'StudentController', 'cauHoiIframe');
$router->post('/hoc-vien/cau-hoi',          'StudentController', 'luuCauHoiIframe');
$router->post('/hoc-vien/nop-bai',          'StudentController', 'nopBai');
$router->get('/hoc-vien/tu-dong-nop',       'StudentController', 'tuDongNop');
$router->get('/hoc-vien/ket-qua',           'StudentController', 'ketQua');
$router->get('/hoc-vien/on-cau-sai/(\d+)',  'StudentController', 'onCauSai');
$router->get('/hoc-vien/bang-xep-hang',     'StudentController', 'bangXepHang');
$router->get('/hoc-vien/nhom/(\d+)',        'StudentController', 'xemNhom');
$router->post('/hoc-vien/nhom/tham-gia',    'StudentController', 'thamGiaNhom');
$router->post('/hoc-vien/nhom/roi',         'StudentController', 'roiNhom');

// ── 4. Phân hệ Quản trị viên (Admin) ─────────────────────────────────────────
$router->get('/admin',               'AdminController', 'dashboard');
$router->get('/admin/bai-hoc',       'AdminController', 'danhSachBaiHoc');
$router->get('/admin/de-thi',        'AdminController', 'danhSachDe');
$router->get('/admin/nhap-cau-hoi',  'AdminController', 'nhapCauHoiForm');
$router->post('/admin/nhap-cau-hoi', 'AdminController', 'xuLyNhapCauHoi');

// ── 5. Điều hướng Request (Dispatch) ─────────────────────────────────────────
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
