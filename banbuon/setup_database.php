<?php
/**
 * Tệp thiết lập cơ sở dữ liệu hoàn chỉnh
 * Tạo tất cả các bảng cần thiết cho hệ thống quản lý bán hàng
 * 
 * Hướng dẫn sử dụng:
 * 1. Truy cập: http://localhost/banbuon/setup_database.php
 * 2. Xem kết quả tạo bảng
 * 3. Nếu thành công, có thể xóa tệp này
 */

// Thiết lập múi giờ
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Kết nối cơ sở dữ liệu
try {
    $pdo = new PDO(
        'mysql:host=localhost;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    
    // Tạo cơ sở dữ liệu 'banbuon' nếu chưa tồn tại
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `banbuon` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    
    // Chọn cơ sở dữ liệu
    $pdo->exec("USE `banbuon`");
    
    // Thiết lập charset
    $pdo->exec("SET NAMES utf8mb4");
    
    echo "<h2 style='color: #333;'>🔧 Thiết lập Cơ sở Dữ liệu</h2>";
    echo "<p style='color: #666;'>Đang tạo các bảng...</p>";
    echo "<div style='background: #f5f5f5; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    
    // 1. Danh mục sản phẩm
    $pdo->exec("CREATE TABLE IF NOT EXISTS `categories` (
        `category_id` INT AUTO_INCREMENT PRIMARY KEY,
        `category_name` VARCHAR(100) NOT NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY `ux_categories_name` (`category_name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    echo "✓ Bảng <strong>categories</strong> (Danh mục sản phẩm)<br>";
    
    // 2. Bảng users
    $pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `email` VARCHAR(255) NOT NULL UNIQUE,
        `password_hash` VARCHAR(255) NOT NULL,
        `role` VARCHAR(50) DEFAULT 'user',
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    echo "✓ Bảng <strong>users</strong> (Tài khoản hệ thống)<br>";
    
    // 3. Bảng khách hàng
    $pdo->exec("CREATE TABLE IF NOT EXISTS `customers` (
        `customer_id` INT AUTO_INCREMENT PRIMARY KEY,
        `full_name` VARCHAR(100),
        `email` VARCHAR(255) NOT NULL UNIQUE,
        `password_hash` VARCHAR(255) NOT NULL,
        `phone` VARCHAR(20),
        `address` TEXT,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    echo "✓ Bảng <strong>customers</strong> (Khách hàng)<br>";
    
    // 4. Bảng sản phẩm
    $pdo->exec("CREATE TABLE IF NOT EXISTS `products` (
        `product_id` INT AUTO_INCREMENT PRIMARY KEY,
        `product_name` VARCHAR(150) NOT NULL,
        `category_id` INT NULL,
        `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        `stock` INT NOT NULL DEFAULT 0,
        `description` TEXT,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX (`category_id`),
        CONSTRAINT `fk_products_categories` FOREIGN KEY (`category_id`) REFERENCES `categories`(`category_id`)
            ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    echo "✓ Bảng <strong>products</strong> (Sản phẩm)<br>";
    
    // 5. Giỏ hàng
    $pdo->exec("CREATE TABLE IF NOT EXISTS `cart_items` (
        `cart_item_id` INT AUTO_INCREMENT PRIMARY KEY,
        `customer_id` INT NOT NULL,
        `product_id` INT NOT NULL,
        `quantity` INT NOT NULL DEFAULT 1,
        `added_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY `ux_cart_customer_product` (`customer_id`,`product_id`),
        INDEX (`customer_id`),
        INDEX (`product_id`),
        CONSTRAINT `fk_cart_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers`(`customer_id`)
            ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`product_id`)
            ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    echo "✓ Bảng <strong>cart_items</strong> (Giỏ hàng)<br>";
    
    // 6. Đơn hàng
    $pdo->exec("CREATE TABLE IF NOT EXISTS `orders` (
        `order_id` INT AUTO_INCREMENT PRIMARY KEY,
        `customer_id` INT NULL,
        `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        `order_status` ENUM('pending','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',
        `voucher_code` VARCHAR(50) DEFAULT NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX (`customer_id`),
        CONSTRAINT `fk_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers`(`customer_id`)
            ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    echo "✓ Bảng <strong>orders</strong> (Đơn hàng)<br>";
    
    // 7. Chi tiết đơn hàng
    $pdo->exec("CREATE TABLE IF NOT EXISTS `order_items` (
        `order_item_id` INT AUTO_INCREMENT PRIMARY KEY,
        `order_id` INT NOT NULL,
        `product_id` INT NOT NULL,
        `quantity` INT NOT NULL DEFAULT 1,
        `price` DECIMAL(10,2) NOT NULL,
        INDEX (`order_id`),
        INDEX (`product_id`),
        CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders`(`order_id`)
            ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`product_id`)
            ON DELETE RESTRICT ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    echo "✓ Bảng <strong>order_items</strong> (Chi tiết đơn hàng)<br>";
    
    // 8. Phản hồi khách hàng
    $pdo->exec("CREATE TABLE IF NOT EXISTS `feedbacks` (
        `feedback_id` INT AUTO_INCREMENT PRIMARY KEY,
        `customer_id` INT NULL,
        `message` TEXT NOT NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX (`customer_id`),
        CONSTRAINT `fk_feedbacks_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers`(`customer_id`)
            ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    echo "✓ Bảng <strong>feedbacks</strong> (Phản hồi khách hàng)<br>";
    
    // 9. Mã giảm giá (cập nhật schema để khớp với order.php và voucher.php)
    // Kiểm tra xem bảng vouchers đã tồn tại với schema cũ
    try {
        $result = $pdo->query("DESCRIBE `vouchers`")->fetchAll();
        $columns = array_column($result, 'Field');
        
        // Nếu bảng tồn tại nhưng có schema cũ, xóa và tạo lại
        if (!in_array('discount_type', $columns)) {
            $pdo->exec("DROP TABLE IF EXISTS `vouchers`");
            echo "⚠ Xóa bảng vouchers cũ (schema không khớp)<br>";
        }
    } catch (Exception $e) {
        // Bảng chưa tồn tại, sẽ được tạo ở dưới
    }
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS `vouchers` (
        `voucher_id` INT AUTO_INCREMENT PRIMARY KEY,
        `code` VARCHAR(50) NOT NULL UNIQUE,
        `discount_type` ENUM('percent','fixed') NOT NULL DEFAULT 'percent',
        `discount_value` DECIMAL(10,2) NOT NULL DEFAULT 0,
        `min_order_value` DECIMAL(10,2) DEFAULT 0,
        `max_uses` INT DEFAULT -1,
        `used_count` INT DEFAULT 0,
        `valid_from` DATETIME,
        `valid_until` DATETIME,
        `is_active` BOOLEAN DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX (`code`),
        INDEX (`is_active`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    echo "✓ Bảng <strong>vouchers</strong> (Mã giảm giá)<br>";
    
    echo "</div>";
    
    // Thêm dữ liệu mẫu
    echo "<h3 style='color: #333;'>📝 Thêm dữ liệu mẫu</h3>";
    echo "<div style='background: #f5f5f5; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    
    // Kiểm tra và thêm khách hàng mẫu
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM customers");
    $stmt->execute();
    $result = $stmt->fetch();
    
    if ($result['count'] == 0) {
        $pdo->exec("INSERT INTO `customers` (`full_name`, `email`, `password_hash`, `phone`, `address`)
        VALUES ('Nguyen Van A', 'vana@example.com', 'hash_pass', '0909000000', 'Ha Noi')");
        echo "✓ Thêm khách hàng mẫu <strong>Nguyen Van A</strong><br>";
    } else {
        echo "→ Khách hàng đã tồn tại<br>";
    }
    
    // Kiểm tra và thêm vouchers mẫu
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM vouchers");
    $stmt->execute();
    $result = $stmt->fetch();
    
    if ($result['count'] == 0) {
        try {
            // Thêm các voucher random với discount 5-20%
            $vouchers = [
                ['code' => 'LUCKY5', 'value' => 5],
                ['code' => 'LUCKY8', 'value' => 8],
                ['code' => 'LUCKY10', 'value' => 10],
                ['code' => 'LUCKY12', 'value' => 12],
                ['code' => 'LUCKY15', 'value' => 15],
                ['code' => 'LUCKY18', 'value' => 18],
                ['code' => 'LUCKY20', 'value' => 20],
            ];
            
            foreach ($vouchers as $voucher) {
                $stmt = $pdo->prepare("INSERT INTO `vouchers` (`code`, `discount_type`, `discount_value`, `min_order_value`, `max_uses`, `is_active`, `valid_until`) 
                VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $voucher['code'],
                    'percent',
                    $voucher['value'],
                    0,
                    -1,
                    1,
                    date('Y-m-d', strtotime('+30 days'))
                ]);
            }
            echo "✓ Thêm <strong>7 voucher random</strong> (LUCKY5, LUCKY8, LUCKY10, LUCKY12, LUCKY15, LUCKY18, LUCKY20)<br>";
        } catch (PDOException $e) {
            echo "⚠ Lỗi thêm vouchers: " . $e->getMessage() . "<br>";
        }
    } else {
        echo "→ Vouchers đã tồn tại<br>";
    }
    
    echo "</div>";
    
    // Hiển thị thông tin kết nối
    echo "<h3 style='color: #333;'>✅ Thiết lập thành công!</h3>";
    echo "<div style='background: #e8f5e9; padding: 15px; border-radius: 5px; margin: 10px 0; border-left: 4px solid #4caf50;'>";
    echo "<p><strong>Cơ sở dữ liệu:</strong> banbuon</p>";
    echo "<p><strong>Charset:</strong> utf8mb4</p>";
    echo "<p><strong>Số bảng tạo:</strong> 9 bảng</p>";
    echo "<p style='margin-top: 15px;'>";
    echo "<a href='voucher_manager.php' style='background: #4caf50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 3px; margin-right: 10px;'>Quản lý Voucher</a>";
    echo "<a href='orders.php' style='background: #2196f3; color: white; padding: 10px 20px; text-decoration: none; border-radius: 3px; margin-right: 10px;'>Quản lý Đơn hàng</a>";
    echo "<a href='index.php' style='background: #ff9800; color: white; padding: 10px 20px; text-decoration: none; border-radius: 3px;'>Về trang chủ</a>";
    echo "</p>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<h2 style='color: #d32f2f;'>❌ Lỗi thiết lập cơ sở dữ liệu</h2>";
    echo "<div style='background: #ffebee; padding: 15px; border-radius: 5px; margin: 10px 0; border-left: 4px solid #d32f2f;'>";
    echo "<p><strong>Chi tiết lỗi:</strong></p>";
    echo "<pre style='background: #fff; padding: 10px; border-radius: 3px; overflow-x: auto;'>";
    echo htmlspecialchars($e->getMessage());
    echo "</pre>";
    echo "<p><strong>Khắc phục:</strong></p>";
    echo "<ul>";
    echo "<li>Kiểm tra MySQL đang chạy</li>";
    echo "<li>Kiểm tra thông tin kết nối (host, user, password)</li>";
    echo "<li>Kiểm tra quyền người dùng 'root'</li>";
    echo "</ul>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thiết lập Cơ sở Dữ liệu</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: #f9f9f9;
        }
        h2, h3 {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Content generated by PHP above -->
</body>
</html>
