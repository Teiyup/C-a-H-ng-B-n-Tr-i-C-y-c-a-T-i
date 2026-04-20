<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db/db.php';

$db = new Database();
$conn = $db->connect();

$action = $_POST['action'] ?? $_GET['action'] ?? null;

// Tạo đơn hàng mới
if ($action === 'create') {
    try {
        $cart = $_SESSION['cart'] ?? [];
        
        if (empty($cart)) {
            echo json_encode(['status' => 'error', 'message' => 'Giỏ hàng trống']);
            exit;
        }

        $customerName = htmlspecialchars($_POST['customer_name'] ?? '', ENT_QUOTES, 'UTF-8');
        $customerEmail = htmlspecialchars($_POST['customer_email'] ?? '', ENT_QUOTES, 'UTF-8');
        $customerPhone = htmlspecialchars($_POST['customer_phone'] ?? '', ENT_QUOTES, 'UTF-8');
        $customerAddress = htmlspecialchars($_POST['customer_address'] ?? '', ENT_QUOTES, 'UTF-8');
        $voucherCode = strtoupper(trim($_POST['voucher_code'] ?? ''));
        $paymentMethod = htmlspecialchars($_POST['payment_method'] ?? 'COD', ENT_QUOTES, 'UTF-8');

        // Validate input
        if (empty($customerName) || empty($customerPhone) || empty($customerAddress)) {
            echo json_encode(['status' => 'error', 'message' => 'Vui lòng điền đầy đủ thông tin']);
            exit;
        }

        // Tính toán tổng tiền
        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        // Kiểm tra và áp dụng voucher nếu có
        $discountAmount = 0;
        $voucherValid = false;
        if (!empty($voucherCode)) {
            $stmt = $conn->prepare('SELECT * FROM vouchers WHERE voucher_code = ?');
            $stmt->execute([$voucherCode]);
            $voucher = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($voucher && $voucher['used_by'] === null) {
                // Tính giảm giá
                $discountAmount = ($totalAmount * $voucher['discount_percent']) / 100;
                $voucherValid = true;
            }
        }

        $finalAmount = $totalAmount - $discountAmount;

        // Tạo số đơn hàng
        $orderNumber = 'ORD-' . date('YmdHis') . '-' . substr(uniqid(), -4);

        // Insert đơn hàng (không dùng customer_id vì đã xóa cột)
        $insertStmt = $conn->prepare(
            'INSERT INTO orders (total_amount, order_status, voucher_code, created_at) VALUES (?, ?, ?, NOW())'
        );
        $insertStmt->execute([
            $finalAmount,
            'pending',
            $voucherValid && !empty($voucherCode) ? $voucherCode : null
        ]);

        $orderId = $conn->lastInsertId();

        // Đánh dấu voucher đã sử dụng (set used_by = -1 để đánh dấu, không xóa)
        if ($voucherValid && !empty($voucherCode)) {
            try {
                $updateStmt = $conn->prepare('UPDATE vouchers SET used_by = -1 WHERE voucher_code = ?');
                $updateStmt->execute([$voucherCode]);
            } catch (Exception $e) {
                // Nếu cột used_by không tồn tại, bỏ qua
            }
        }

        // Xóa giỏ hàng
        $_SESSION['cart'] = [];

        // Tạo khóa duy nhất cho từng người dùng dựa trên session ID
        $userKey = md5(session_id());
        
        // Lưu đơn hàng vào session theo từng người dùng
        if (!isset($_SESSION['my_orders'])) {
            $_SESSION['my_orders'] = [];
        }

        $orderData = [
            'order_id' => $orderId,
            'customer_name' => $customerName,
            'customer_email' => $customerEmail,
            'customer_phone' => $customerPhone,
            'customer_address' => $customerAddress,
            'total_amount' => $finalAmount,
            'voucher_code' => !empty($voucherCode) ? $voucherCode : null,
            'order_status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
            'items' => $cart
        ];

        array_unshift($_SESSION['my_orders'], $orderData);
        // Giới hạn lưu 20 đơn hàng gần nhất
        if (count($_SESSION['my_orders']) > 20) {
            $_SESSION['my_orders'] = array_slice($_SESSION['my_orders'], 0, 20);
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Đơn hàng đã được tạo thành công',
            'order_id' => $orderId,
            'order_number' => $orderNumber,
            'final_amount' => $finalAmount
        ]);

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Lỗi kết nối: ' . $e->getMessage()]);
    }

} elseif ($action === 'get') {
    // Lấy thông tin đơn hàng
    $orderId = intval($_GET['id'] ?? 0);
    try {
        $stmt = $conn->prepare('SELECT * FROM orders WHERE order_id = ?');
        $stmt->execute([$orderId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($order) {
            echo json_encode(['status' => 'success', 'order' => $order]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Đơn hàng không tìm thấy']);
        }
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }

// Lấy đơn hàng từ database theo customer_id
} elseif ($action === 'get_customer_orders') {
    try {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Bạn phải đăng nhập để xem đơn hàng']);
            exit;
        }

        $customerId = intval($_SESSION['user_id']);
        $stmt = $conn->prepare(
            'SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC'
        );
        $stmt->execute([$customerId]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'status' => 'success',
            'orders' => $orders
        ]);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Hành động không hợp lệ']);
}
?>
