<?php
/**
 * API: Lưu voucher vào session/tài khoản của khách hàng
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');

// Kiểm tra file db.php
$db_path = dirname(__DIR__) . '/db/db.php';
if (!file_exists($db_path)) {
    http_response_code(500);
    die(json_encode(['success' => false, 'message' => 'Database config not found']));
}
require_once $db_path;

try {
    $input = json_decode(file_get_contents('php://input'), true);
    $code = $input['code'] ?? null;
    $discount = $input['discount'] ?? null;
    
    if (!$code || !$discount) {
        throw new Exception('Dữ liệu không hợp lệ');
    }
    
    // Khởi tạo session voucher nếu chưa có
    if (!isset($_SESSION['saved_vouchers'])) {
        $_SESSION['saved_vouchers'] = [];
    }
    
    // Kiểm tra voucher đã lưu chưa
    foreach ($_SESSION['saved_vouchers'] as $v) {
        if ($v['code'] === $code) {
            echo json_encode([
                'success' => false,
                'message' => 'Voucher này đã được lưu'
            ]);
            exit;
        }
    }
    
    // Thêm voucher vào session
    $_SESSION['saved_vouchers'][] = [
        'code' => $code,
        'discount' => $discount,
        'saved_at' => date('Y-m-d H:i:s')
    ];
    
    echo json_encode([
        'success' => true,
        'message' => 'Voucher đã được lưu'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
