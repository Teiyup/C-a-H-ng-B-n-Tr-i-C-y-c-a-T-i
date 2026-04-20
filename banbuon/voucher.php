<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db/db.php';

$db = new Database();
$conn = $db->connect();

$action = $_POST['action'] ?? $_GET['action'] ?? null;

// Apply voucher code
if ($action === 'apply') {
    $code = strtoupper(trim($_POST['code'] ?? ''));
    $cartTotal = floatval($_POST['cart_total'] ?? 0);

    if (empty($code)) {
        echo json_encode(['status' => 'error', 'message' => 'Vui lòng nhập mã voucher']);
        exit;
    }

    try {
        // Kiểm tra voucher có tồn tại và hợp lệ không
        $stmt = $conn->prepare('SELECT * FROM vouchers WHERE voucher_code = ?');
        $stmt->execute([$code]);
        $voucher = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$voucher) {
            echo json_encode(['status' => 'error', 'message' => 'Mã voucher không hợp lệ hoặc đã hết hạn']);
            exit;
        }

        // Kiểm tra thời hạn voucher
        if ($voucher['expire_date'] && strtotime($voucher['expire_date']) < time()) {
            echo json_encode(['status' => 'error', 'message' => 'Mã voucher đã hết hạn']);
            exit;
        }

        // Kiểm tra xem voucher đã được sử dụng hay chưa
        if ($voucher['used_by'] !== null) {
            echo json_encode(['status' => 'error', 'message' => 'Mã voucher đã được sử dụng']);
            exit;
        }

        // Tính toán giảm giá
        $discount = ($cartTotal * $voucher['discount_percent']) / 100;
        $discountPercent = $voucher['discount_percent'];

        echo json_encode([
            'status' => 'success',
            'message' => 'Áp dụng voucher thành công',
            'discount' => $discount,
            'discount_percent' => $discountPercent,
            'discount_amount' => 0
        ]);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Lỗi kết nối: ' . $e->getMessage()]);
    }

} elseif ($action === 'get_vouchers') {
    // Lấy danh sách voucher hợp lệ (cho admin)
    try {
        $stmt = $conn->prepare('SELECT voucher_code, discount_percent, expire_date, used_by FROM vouchers');
        $stmt->execute();
        $vouchers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['status' => 'success', 'vouchers' => $vouchers]);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Hành động không hợp lệ']);
}
?>
