<?php
/**
 * API: Lấy danh sách voucher đã lưu
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');

try {
    $vouchers = $_SESSION['saved_vouchers'] ?? [];
    
    echo json_encode([
        'success' => true,
        'vouchers' => $vouchers,
        'count' => count($vouchers)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
