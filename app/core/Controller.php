<?php
/**
 * Lớp cha cung cấp các hàm dùng chung cho tất cả Controller.
 */
class Controller {
    /**
     * Nạp file view và truyền mảng dữ liệu thành các biến cho giao diện.
     */
    protected function render(string $view, array $data = []): void {
        extract($data);
        $viewPath = APP_ROOT . '/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            die("View not found: $view");
        }
        require $viewPath;
    }

    /**
     * Chuyển hướng trình duyệt sang đường dẫn nội bộ khác và dừng thực thi.
     */
    protected function redirect(string $url): void {
        header('Location: ' . BASE_URL . $url);
        exit;
    }
}
