<?php
/**
 * Phần chân trang (Footer) dùng chung cho toàn bộ website.
 */
$currentUser = $currentUser ?? Auth::getCurrentUser();
?>
    <footer class="site-footer">
        <div class="container">
            <!-- Hàng 1: Logo + Tagline | Email -->
            <div class="footer-row footer-row-1">
                <div class="footer-brand-group">
                    <a href="<?= BASE_URL ?>/" class="brand-logo">
                        <span class="logo-icon">QN</span>
                        <span class="logo-text">Sử Việt</span>
                    </a>
                    <span class="footer-divider">|</span>
                    <p class="footer-tagline">"Dân ta phải biết sử ta, cho tường gốc tích nước nhà Việt Nam."</p>
                </div>
                <a href="mailto:suviet@gmail.com" class="footer-email-pill">
                    ✉️ suviet@gmail.com
                </a>
            </div>

            <!-- Hàng 2: Chương trình học theo Lớp -->
            <div class="footer-row footer-row-2">
                <div class="footer-program-label">CHƯƠNG TRÌNH HỌC</div>
                <div class="footer-program-links">
                    <a href="<?= BASE_URL ?>/hoc-vien?lop=10">Lịch sử Lớp 10</a>
                    <a href="<?= BASE_URL ?>/hoc-vien?lop=11">Lịch sử Lớp 11</a>
                    <a href="<?= BASE_URL ?>/hoc-vien?lop=12">Lịch sử Lớp 12</a>
                    <a href="<?= BASE_URL ?>/hoc-vien?lop=on-thi">Ôn thi THPT &amp; ĐGNL</a>
                    <a href="<?= BASE_URL ?>/hoc-vien/bang-xep-hang">Bảng xếp hạng</a>
                </div>
            </div>

            <!-- Hàng 3: Bản quyền | Điều hướng tài khoản -->
            <div class="footer-row footer-row-3">
                <div class="footer-copyright">© <?= date('Y') ?> Sử Việt. Xây dựng trên nền tảng PHP MVC &amp; MySQL (Đồ án chuyên ngành).</div>
                <div class="footer-auth-links">
                    <?php if ($currentUser): ?>
                        <a href="<?= BASE_URL ?>/hoc-vien">Bảng học tập</a>
                        <a href="<?= BASE_URL ?>/hoc-vien/ho-so">Hồ sơ cá nhân</a>
                        <a href="<?= BASE_URL ?>/dang-xuat">Đăng xuất</a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/dang-ky">Đăng ký tài khoản</a>
                        <a href="<?= BASE_URL ?>/dang-nhap">Đăng nhập</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>