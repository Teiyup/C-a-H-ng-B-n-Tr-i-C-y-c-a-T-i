<?php
/**
 * Quick Setup - Tạo bảng vouchers trực tiếp
 */

require_once __DIR__ . '/db/db.php';

$db = new Database();
$conn = $db->connect();

try {
    // Drop existing table if needed (xóa bảng cũ nếu có)
    // $conn->exec("DROP TABLE IF EXISTS vouchers");
    
    // Create vouchers table
    $sql = "CREATE TABLE IF NOT EXISTS vouchers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(50) NOT NULL UNIQUE,
        discount_percent DECIMAL(5, 2) DEFAULT 0,
        discount_amount DECIMAL(15, 2) DEFAULT 0,
        min_order_value DECIMAL(15, 2) DEFAULT 0,
        max_uses INT DEFAULT -1,
        current_uses INT DEFAULT 0,
        is_active BOOLEAN DEFAULT 1,
        valid_from TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        valid_until TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        KEY idx_code (code),
        KEY idx_is_active (is_active)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $conn->exec($sql);
    
    echo "<div style='background: #d4edda; color: #155724; padding: 20px; border-radius: 5px; max-width: 600px; margin: 50px auto;'>
            <h3>✓ Thành công!</h3>
            <p>Bảng <code>vouchers</code> đã được tạo thành công.</p>
            <p>Bây giờ bạn có thể:</p>
            <ul>
              <li>Truy cập: <a href='voucher_manager.php'><strong>voucher_manager.php</strong></a> để quản lý voucher</li>
              <li>Hoặc nhập voucher mẫu bên dưới</li>
            </ul>
            <hr style='margin: 20px 0;'>
            <h4>Hoặc chạy SQL này để thêm voucher mẫu:</h4>
            <code style='display: block; background: #f5f5f5; padding: 10px; border-radius: 4px; margin: 10px 0;'>
            INSERT INTO vouchers (code, discount_percent, min_order_value, max_uses, is_active) VALUES ('WELCOME10', 10, 100000, -1, 1);
            </code>
            <a href='index.php' style='display: inline-block; margin-top: 10px; padding: 10px 20px; background: #155724; color: white; text-decoration: none; border-radius: 3px;'>Về trang chủ</a>
          </div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 20px; border-radius: 5px; max-width: 600px; margin: 50px auto;'>
            <h3>✗ Lỗi!</h3>
            <p><strong>" . get_class($e) . "</strong></p>
            <p>" . htmlspecialchars($e->getMessage()) . "</p>
            <hr>
            <p style='font-size: 0.9rem; margin-top: 10px;'><strong>Kiểm tra:</strong></p>
            <ul style='font-size: 0.9rem;'>
              <li>MySQL đã chạy chưa?</li>
              <li>Database 'banbuon' đã được tạo chưa?</li>
              <li>Kiểm tra db/db.php có cấu hình đúng không</li>
            </ul>
            <a href='index.php' style='display: inline-block; margin-top: 10px; padding: 10px 20px; background: #721c24; color: white; text-decoration: none; border-radius: 3px;'>Về trang chủ</a>
          </div>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Quick Setup</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        code { background: #f1f1f1; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
</body>
</html>
