<?php
/**
 * Quản lý kết nối PDO duy nhất tới MySQL (Singleton).
 */
class Database {
    private static ?PDO $instance = null;

    /**
     * Trả về kết nối PDO đang dùng hoặc khởi tạo mới nếu chưa kết nối.
     */
    public static function getInstance(): ?PDO {
        if (self::$instance !== null) return self::$instance;

        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        try {
            self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Tắt giả lập prepare để MySQL tự tách lệnh SQL và tham số, chống SQL Injection
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log("DB Error: " . $e->getMessage());
            return null;
        }
        return self::$instance;
    }
}
