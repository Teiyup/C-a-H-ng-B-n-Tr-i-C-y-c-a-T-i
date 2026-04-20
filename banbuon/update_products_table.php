<?php
/**
 * Cập nhật database để thêm cột image_path vào products
 */

require_once 'db/db.php';

$db = new Database();
$conn = $db->connect();

try {
    // Kiểm tra xem cột image_path đã tồn tại chưa
    $result = $conn->query("DESCRIBE products")->fetchAll(PDO::FETCH_ASSOC);
    $columns = array_column($result, 'Field');
    
    if (!in_array('image_path', $columns)) {
        // Thêm cột image_path
        $conn->exec("ALTER TABLE products ADD COLUMN image_path VARCHAR(255) DEFAULT NULL AFTER description");
        echo "<div style='background: #4caf50; color: white; padding: 20px; border-radius: 5px;'>";
        echo "<h3>✅ Cập nhật database thành công!</h3>";
        echo "<p>Đã thêm cột <strong>image_path</strong> vào table products</p>";
        echo "<p style='margin-top: 15px;'>";
        echo "<a href='admin_products.php' style='background: white; color: #4caf50; padding: 10px 20px; text-decoration: none; border-radius: 3px; font-weight: 700;'>Quản lý Sản phẩm</a>";
        echo "</p>";
        echo "</div>";
    } else {
        echo "<div style='background: #ffc107; color: #333; padding: 20px; border-radius: 5px;'>";
        echo "<h3>⚠️ Cột image_path đã tồn tại</h3>";
        echo "<p style='margin-top: 15px;'>";
        echo "<a href='admin_products.php' style='background: #ffc107; color: #333; padding: 10px 20px; text-decoration: none; border-radius: 3px; font-weight: 700;'>Quản lý Sản phẩm</a>";
        echo "</p>";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background: #d32f2f; color: white; padding: 20px; border-radius: 5px;'>";
    echo "<h3>❌ Lỗi</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật Database</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            background: #f9f9f9;
        }
    </style>
</head>
<body>
</body>
</html>
