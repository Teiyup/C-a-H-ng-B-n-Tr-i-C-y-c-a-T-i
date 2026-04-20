<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../db/db.php';

$db = new Database();
$conn = $db->connect();

// Nhận dữ liệu từ request
$input = json_decode(file_get_contents('php://input'), true);
$voucherCode = $input['code'] ?? null;
$discount = $input['discount'] ?? 0;

if (!$voucherCode || $discount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
    exit;
}

try {
    // Kiểm tra voucher đã tồn tại chưa
    $checkStmt = $conn->prepare('SELECT * FROM vouchers WHERE voucher_code = ?');
    $checkStmt->execute([$voucherCode]);
    $existingVoucher = $checkStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($existingVoucher) {
        // Nếu voucher đã tồn tại, cập nhật thời gian hết hạn
        $expireDate = date('Y-m-d', strtotime('+1 day'));
        $updateStmt = $conn->prepare('UPDATE vouchers SET expire_date = ? WHERE voucher_code = ?');
        $updateStmt->execute([$expireDate, $voucherCode]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Voucher đã được cập nhật',
            'voucher' => [
                'code' => $voucherCode,
                'discount' => $discount,
                'expire_date' => $expireDate
            ]
        ]);
    } else {
        // Tạo voucher mới với hạn 1 ngày
        $expireDate = date('Y-m-d', strtotime('+1 day'));
        
        $insertStmt = $conn->prepare(
            'INSERT INTO vouchers (voucher_code, discount_percent, expire_date, used_by) 
             VALUES (?, ?, ?, NULL)'
        );
        
        $insertStmt->execute([
            $voucherCode,
            $discount,
            $expireDate
        ]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Voucher đã được lưu',
            'voucher' => [
                'code' => $voucherCode,
                'discount' => $discount,
                'expire_date' => $expireDate
            ]
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage()
    ]);
}
?>
