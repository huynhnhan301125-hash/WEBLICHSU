<?php
/**
 * Bộ định tuyến URL: đối chiếu đường dẫn trình duyệt và gọi đúng Controller/Action.
 */
class Router {
    private array $routes = [];

    /**
     * Đăng ký một tuyến đường mới vào danh sách route.
     */
    public function add(string $method, string $pattern, string $controller, string $action): void {
        $this->routes[] = compact('method', 'pattern', 'controller', 'action');
    }

    /**
     * Đăng ký route cho request GET.
     */
    public function get(string $pattern, string $controller, string $action): void {
        $this->add('GET', $pattern, $controller, $action);
    }

    /**
     * Đăng ký route cho request POST.
     */
    public function post(string $pattern, string $controller, string $action): void {
        $this->add('POST', $pattern, $controller, $action);
    }

    /**
     * Phân tích URI hiện tại, tìm Controller tương ứng (kể cả trong admin/ hoặc student/) và thực thi.
     */
    public function dispatch(string $requestUri, string $method): void {
        $path = parse_url($requestUri, PHP_URL_PATH) ?? '/';

        // Cắt bỏ phần thư mục gốc (BASE_URL) nếu chạy trong thư mục con của localhost
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($scriptDir !== '/' && $scriptDir !== '.' && $scriptDir !== '' && strpos($path, $scriptDir) === 0) {
            $path = substr($path, strlen($scriptDir));
        }

        $uri = '/' . trim($path, '/');
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }

        foreach ($this->routes as $route) {
            $pattern = '#^' . $route['pattern'] . '$#';
            if (strtoupper($method) === strtoupper($route['method']) && preg_match($pattern, $uri, $matches)) {
                // Bỏ phần khớp toàn bộ ở vị trí 0, chỉ giữ các tham số trong ngoặc regex để truyền vào hàm
                array_shift($matches);

                $controllerRaw = $route['controller'];
                $className = basename(str_replace('\\', '/', $controllerRaw));

                $candidates = [
                    APP_ROOT . '/controllers/' . $controllerRaw . '.php',
                    APP_ROOT . '/controllers/' . $className . '.php',
                    APP_ROOT . '/controllers/admin/' . $className . '.php',
                    APP_ROOT . '/controllers/student/' . $className . '.php',
                    APP_ROOT . '/controllers/teacher/' . $className . '.php',
                ];

                $foundFile = null;
                foreach ($candidates as $file) {
                    if (file_exists($file)) {
                        $foundFile = $file;
                        break;
                    }
                }

                if (!$foundFile) {
                    http_response_code(500);
                    echo "<h1>Lỗi hệ thống</h1><p>Không tìm thấy Controller: <strong>" . htmlspecialchars($className) . "</strong></p>";
                    return;
                }

                require_once $foundFile;

                if (!class_exists($className)) {
                    http_response_code(500);
                    echo "<h1>Lỗi hệ thống</h1><p>Không tìm thấy lớp <strong>" . htmlspecialchars($className) . "</strong></p>";
                    return;
                }

                $ctrl = new $className();
                $action = $route['action'];

                if (!method_exists($ctrl, $action)) {
                    http_response_code(500);
                    echo "<h1>Lỗi hệ thống</h1><p>Không tìm thấy phương thức <strong>" . htmlspecialchars($action) . "</strong> trong " . htmlspecialchars($className) . "</p>";
                    return;
                }

                call_user_func_array([$ctrl, $action], $matches);
                return;
            }
        }

        http_response_code(404);
        echo '<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>404 - Không tìm thấy</title><style>body{font-family:sans-serif;text-align:center;padding:80px 20px;background:#f8fafc;color:#1e293b;}h1{font-size:3rem;margin-bottom:10px;color:#ef4444;}p{font-size:1.1rem;margin-bottom:24px;}a{color:#2563eb;text-decoration:none;font-weight:bold;}</style></head><body>';
        echo '<h1>404</h1>';
        echo '<p>Trang bạn yêu cầu không tồn tại hoặc đã được di chuyển.</p>';
        echo '<p><a href="' . (defined('BASE_URL') ? BASE_URL : '') . '/">← Quay về Trang chủ</a></p>';
        echo '</body></html>';
    }
}
