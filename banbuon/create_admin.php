<?php
/**
 * Tạo tài khoản Admin
 */

require_once 'db/db.php';

$db = new Database();
$conn = $db->connect();

try {
    // Kiểm tra xem users table có cột role không
    $checkTable = $conn->query("DESCRIBE users")->fetchAll(PDO::FETCH_ASSOC);
    $columns = array_column($checkTable, 'Field');
    
    if (!in_array('role', $columns)) {
        echo "<div style='background: #ff6b6b; color: white; padding: 20px; border-radius: 5px;'>";
        echo "<h3>❌ Lỗi: Table users không có cột 'role'</h3>";
        echo "<p>Cần thêm cột role vào table users</p>";
        echo "</div>";
        exit;
    }
    
    // Kiểm tra admin đã tồn tại chưa
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role = 'admin'");
    $stmt->execute(['admin']);
    $existingAdmin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($existingAdmin) {
        echo "<div style='background: #ffc107; color: #333; padding: 20px; border-radius: 5px;'>";
        echo "<h3>⚠️ Admin đã tồn tại</h3>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($existingAdmin['email']) . "</p>";
        echo "</div>";
    } else {
        // Tạo admin mới
        $username = 'admin';
        $email = 'admin@banbuon.com';
        $password = 'Admin123!'; // Mật khẩu mặc định
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        
        $insertStmt = $conn->prepare(
            "INSERT INTO users (username, email, password_hash, role, created_at) 
             VALUES (?, ?, ?, 'admin', NOW())"
        );
        
        $insertStmt->execute([$username, $email, $passwordHash]);
        
        echo "<div style='background: #4caf50; color: white; padding: 20px; border-radius: 5px;'>";
        echo "<h3>✅ Tài khoản Admin đã được tạo thành công!</h3>";
        echo "<div style='background: rgba(0,0,0,0.2); padding: 15px; border-radius: 3px; margin: 15px 0;'>";
        echo "<p><strong>Username:</strong> <code style='background: rgba(0,0,0,0.3); padding: 5px 10px; border-radius: 3px;'>admin</code></p>";
        echo "<p><strong>Email:</strong> <code style='background: rgba(0,0,0,0.3); padding: 5px 10px; border-radius: 3px;'>admin@banbuon.com</code></p>";
        echo "<p><strong>Password:</strong> <code style='background: rgba(0,0,0,0.3); padding: 5px 10px; border-radius: 3px;'>Admin123!</code></p>";
        echo "</div>";
        echo "<p><strong>⚠️ Lưu ý:</strong> Vui lòng đổi mật khẩu sau lần đăng nhập đầu tiên!</p>";
        echo "<p style='margin-top: 15px;'>";
        echo "<a href='admin_login.php' style='background: white; color: #4caf50; padding: 10px 20px; text-decoration: none; border-radius: 3px; font-weight: 700;'>Đăng nhập Admin</a>";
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
    <title>Tạo Tài khoản Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            background: #f9f9f9;
        }
        a {
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>
<body>
</body>
</html>
