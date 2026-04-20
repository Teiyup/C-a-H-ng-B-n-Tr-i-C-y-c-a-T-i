<?php
/**
 * Admin check - Kiểm tra xem có đăng nhập admin không
 * Include file này ở đầu mỗi trang admin
 */

// Kiểm tra session đã được khởi động chưa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Nếu chưa đăng nhập, redirect sang login
if (empty($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Kiểm tra session timeout (1 giờ)
$timeout = 3600; // 3600 giây = 1 giờ
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout) {
    session_destroy();
    header('Location: admin_login.php?timeout=1');
    exit;
}

// Cập nhật thời gian hoạt động cuối cùng
$_SESSION['last_activity'] = time();

// Kết nối database
require_once __DIR__ . '/db/db.php';
$db = new Database();
$conn = $db->connect();
?>
