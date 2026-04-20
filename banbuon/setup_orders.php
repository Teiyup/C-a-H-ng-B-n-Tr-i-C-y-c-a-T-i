<?php
/**
 * Vouchers & Orders Database Setup
 * Run this once to create the vouchers and orders tables
 * 
 * Usage: Open http://localhost/banbuon/setup_orders.php in browser
 */

require_once __DIR__ . '/db/db.php';

$db = new Database();
$conn = $db->connect();

$sql_vouchers = "CREATE TABLE IF NOT EXISTS vouchers (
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

$sql_orders = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    session_id VARCHAR(255) NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255),
    customer_phone VARCHAR(20),
    customer_address TEXT,
    total_amount DECIMAL(15, 2) NOT NULL,
    discount_amount DECIMAL(15, 2) DEFAULT 0,
    final_amount DECIMAL(15, 2) NOT NULL,
    voucher_code VARCHAR(50),
    order_items JSON,
    order_status ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_status ENUM('unpaid', 'paid', 'failed') DEFAULT 'unpaid',
    payment_method VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_session_id (session_id),
    KEY idx_order_number (order_number),
    KEY idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

try {
    $conn->exec($sql_vouchers);
    $conn->exec($sql_orders);
    
    // Insert sample vouchers
    $db->execute(
        'INSERT INTO vouchers (code, discount_percent, discount_amount, min_order_value, max_uses, is_active, valid_until) VALUES (?, ?, ?, ?, ?, ?, ?)',
        ['WELCOME10', 10, 0, 100000, -1, 1, NULL]
    );
    
    $db->execute(
        'INSERT INTO vouchers (code, discount_percent, discount_amount, min_order_value, max_uses, is_active, valid_until) VALUES (?, ?, ?, ?, ?, ?, ?)',
        ['SAVE50K', 0, 50000, 500000, 20, 1, NULL]
    );

    echo "<div style='background: #d4edda; color: #155724; padding: 20px; border-radius: 5px; max-width: 600px; margin: 50px auto;'>
            <h3>✓ Thành công!</h3>
            <p>Các bảng <code>vouchers</code> và <code>orders</code> đã được tạo thành công.</p>
            <h4 style='margin-top: 20px;'>Mã voucher mẫu:</h4>
            <ul>
              <li><strong>WELCOME10</strong> - Giảm 10% (tối thiểu 100,000đ)</li>
              <li><strong>SAVE50K</strong> - Giảm 50,000đ (tối thiểu 500,000đ, giới hạn 20 lần sử dụng)</li>
            </ul>
            <p style='margin-top: 20px; font-size: 0.9rem;'>Bạn có thể xóa file này sau khi chạy.</p>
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
    <title>Orders Setup</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        code { background: #f1f1f1; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
</body>
</html>
