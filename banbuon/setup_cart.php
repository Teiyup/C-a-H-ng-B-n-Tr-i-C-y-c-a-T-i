<?php
/**
 * Cart Database Setup
 * Run this once to create the cart_items table
 * 
 * Usage: Open http://localhost/PHP/setup_cart.php in browser
 */

require_once __DIR__ . '/db/db.php';

$db = new Database();
$conn = $db->connect();

$sql = "CREATE TABLE IF NOT EXISTS cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(255) NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(15, 2) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_session_product (session_id, product_id),
    KEY idx_session_id (session_id),
    KEY idx_product_id (product_id)
)";

try {
    $conn->exec($sql);
    echo "<div style='background: #d4edda; color: #155724; padding: 20px; border-radius: 5px; max-width: 600px; margin: 50px auto;'>
            <h3>✓ Thành công!</h3>
            <p>Bảng <code>cart_items</code> đã được tạo thành công.</p>
            <p>Bạn có thể xóa file này sau khi chạy.</p>
            <a href='index.php' style='display: inline-block; margin-top: 10px; padding: 10px 20px; background: #155724; color: white; text-decoration: none; border-radius: 3px;'>Về trang chủ</a>
          </div>";
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 20px; border-radius: 5px; max-width: 600px; margin: 50px auto;'>
            <h3>✗ Lỗi!</h3>
            <p>" . htmlspecialchars($e->getMessage()) . "</p>
            <a href='index.php' style='display: inline-block; margin-top: 10px; padding: 10px 20px; background: #721c24; color: white; text-decoration: none; border-radius: 3px;'>Về trang chủ</a>
          </div>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cart Setup</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        code { background: #f1f1f1; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
</body>
</html>
