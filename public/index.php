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

// Lộ trình
$router->get('/admin/lo-trinh',                  'AdminController', 'danhSachLoTrinh');
$router->get('/admin/lo-trinh/them',             'AdminController', 'formLoTrinh');
$router->get('/admin/lo-trinh/(\d+)/sua',        'AdminController', 'formLoTrinh');
$router->post('/admin/lo-trinh/luu',             'AdminController', 'luuLoTrinh');
$router->get('/admin/lo-trinh/(\d+)/xoa',        'AdminController', 'xacNhanXoaLoTrinh');
$router->post('/admin/lo-trinh/(\d+)/xoa',       'AdminController', 'thucHienXoaLoTrinh');

// Bài học & Video
$router->get('/admin/bai-hoc',                              'AdminController', 'danhSachBaiHoc');
$router->get('/admin/bai-hoc/them',                         'AdminController', 'formBaiHoc');
$router->get('/admin/bai-hoc/(\d+)/sua',                    'AdminController', 'formBaiHoc');
$router->post('/admin/bai-hoc/luu',                         'AdminController', 'luuBaiHoc');
$router->get('/admin/bai-hoc/(\d+)/xoa',                    'AdminController', 'xacNhanXoaBaiHoc');
$router->post('/admin/bai-hoc/(\d+)/xoa',                   'AdminController', 'thucHienXoaBaiHoc');
$router->get('/admin/bai-hoc/(\d+)/video',                  'AdminController', 'danhSachVideo');
$router->get('/admin/bai-hoc/(\d+)/video/them',             'AdminController', 'formVideo');
$router->get('/admin/bai-hoc/(\d+)/video/(\d+)/sua',        'AdminController', 'formVideo');
$router->post('/admin/bai-hoc/video/luu',                   'AdminController', 'luuVideo');
$router->get('/admin/bai-hoc/(\d+)/video/(\d+)/xoa',        'AdminController', 'xacNhanXoaVideo');
$router->post('/admin/bai-hoc/(\d+)/video/(\d+)/xoa',       'AdminController', 'thucHienXoaVideo');

// Đề trắc nghiệm & Câu hỏi
$router->get('/admin/de-thi',                               'AdminController', 'danhSachDe');
$router->get('/admin/de-thi/them',                          'AdminController', 'formDe');
$router->get('/admin/de-thi/(\d+)/sua',                     'AdminController', 'formDe');
$router->post('/admin/de-thi/luu',                          'AdminController', 'luuDe');
$router->get('/admin/de-thi/(\d+)/xoa',                     'AdminController', 'xacNhanXoaDe');
$router->post('/admin/de-thi/(\d+)/xoa',                    'AdminController', 'thucHienXoaDe');
$router->get('/admin/de-thi/(\d+)/cau-hoi',                 'AdminController', 'danhSachCauHoi');
$router->get('/admin/de-thi/(\d+)/cau-hoi/them',            'AdminController', 'formCauHoi');
$router->get('/admin/de-thi/(\d+)/cau-hoi/(\d+)/sua',       'AdminController', 'formCauHoi');
$router->post('/admin/de-thi/cau-hoi/luu',                  'AdminController', 'luuCauHoi');
$router->get('/admin/de-thi/(\d+)/cau-hoi/(\d+)/xoa',       'AdminController', 'xacNhanXoaCauHoi');
$router->post('/admin/de-thi/(\d+)/cau-hoi/(\d+)/xoa',      'AdminController', 'thucHienXoaCauHoi');

// Nhập câu hỏi từ file SQL
$router->get('/admin/nhap-cau-hoi',  'AdminController', 'nhapCauHoiForm');
$router->post('/admin/nhap-cau-hoi', 'AdminController', 'xuLyNhapCauHoi');

// Tài khoản & Phân quyền
$router->get('/admin/tai-khoan',             'AdminController', 'danhSachTaiKhoan');
$router->get('/admin/tai-khoan/them',        'AdminController', 'formTaiKhoan');
$router->post('/admin/tai-khoan/luu',        'AdminController', 'luuTaiKhoan');
$router->post('/admin/tai-khoan/doi-vai-tro','AdminController', 'doiVaiTro');
$router->post('/admin/tai-khoan/doi-trang-thai', 'AdminController', 'doiTrangThai');

// Nhóm học tập (Admin xem toàn bộ, đóng/mở, xóa)
$router->get('/admin/nhom-hoc-tap',                    'AdminController', 'danhSachNhom');
$router->post('/admin/nhom-hoc-tap/(\d+)/dong-mo',     'AdminController', 'doiTrangThaiNhom');
$router->get('/admin/nhom-hoc-tap/(\d+)/xoa',          'AdminController', 'xacNhanXoaNhomAdmin');
$router->post('/admin/nhom-hoc-tap/(\d+)/xoa',         'AdminController', 'thucHienXoaNhomAdmin');

// ── 5. Phân hệ Giáo viên (/giao-vien/... — nhóm học viên) ───────────────────
$router->get('/giao-vien',                                       'TeacherController', 'dashboard');
$router->get('/giao-vien/nhom/them',                             'TeacherController', 'formNhom');
$router->get('/giao-vien/nhom/(\d+)',                            'TeacherController', 'chiTietNhom');
$router->get('/giao-vien/nhom/(\d+)/sua',                        'TeacherController', 'formNhom');
$router->post('/giao-vien/nhom/luu',                             'TeacherController', 'luuNhom');
$router->post('/giao-vien/nhom/(\d+)/dong-mo',                   'TeacherController', 'dongMoNhom');
$router->post('/giao-vien/nhom/(\d+)/tao-lai-ma',                'TeacherController', 'taoLaiMa');
$router->post('/giao-vien/nhom/(\d+)/them-thanh-vien',           'TeacherController', 'themThanhVien');
$router->post('/giao-vien/nhom/(\d+)/them-truc-tiep',            'TeacherController', 'themThanhVienTrucTiep');
$router->post('/giao-vien/nhom/(\d+)/xoa-thanh-vien',            'TeacherController', 'xoaThanhVien');
$router->get('/giao-vien/nhom/(\d+)/chon-bai',                   'TeacherController', 'chonBai');
$router->post('/giao-vien/nhom/(\d+)/chon-bai',                  'TeacherController', 'luuChonBai');
$router->get('/giao-vien/nhom/(\d+)/hoc-vien/(\d+)',             'TeacherController', 'tienDoHocVien');
$router->get('/giao-vien/nhom/(\d+)/xoa',                        'TeacherController', 'xacNhanXoaNhom');
$router->post('/giao-vien/nhom/(\d+)/xoa',                       'TeacherController', 'xoaNhom');
// Đường dẫn cũ /giang-vien vẫn vào được (tương thích ngược)
$router->get('/giang-vien',                                      'TeacherController', 'dashboard');
$router->get('/giang-vien/nhom/(\d+)',                           'TeacherController', 'chiTietNhom');
// Giữ đường dẫn cũ /hoc-vien/tham-gia-nhom dùng chung luồng Nhóm của tôi
$router->get('/hoc-vien/tham-gia-nhom',                          'StudentController', 'thamGiaNhom');
$router->post('/hoc-vien/tham-gia-nhom',                         'StudentController', 'thamGiaNhom');

// ── 6. Điều hướng Request (Dispatch) ─────────────────────────────────────────
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
