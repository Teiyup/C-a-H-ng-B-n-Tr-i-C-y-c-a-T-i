<?php
session_start();
header('Content-Type: application/json');

// Simple session-based cart implementation
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_POST['action'] ?? $_GET['action'] ?? null;

if ($action === 'add') {
    $productId = intval($_POST['product_id'] ?? 0);
    $productName = htmlspecialchars($_POST['product_name'] ?? 'Unknown', ENT_QUOTES, 'UTF-8');
    $productPrice = floatval($_POST['product_price'] ?? 0);
    // allow an image URL to be passed from frontend (sanitized minimally)
    $productImage = filter_var($_POST['product_image'] ?? '', FILTER_SANITIZE_URL);
    $quantity = intval($_POST['quantity'] ?? 1);

    if ($productId > 0 && $quantity > 0) {
        $replace = isset($_POST['replace']) && ($_POST['replace'] == '1' || $_POST['replace'] === 'true');
        if (isset($_SESSION['cart'][$productId])) {
            if ($replace) {
                // replace quantity with provided value
                $_SESSION['cart'][$productId]['quantity'] = $quantity;
            } else {
                // increment existing quantity
                $_SESSION['cart'][$productId]['quantity'] += $quantity;
            }
            // update other metadata if provided
            $_SESSION['cart'][$productId]['name'] = $productName;
            $_SESSION['cart'][$productId]['price'] = $productPrice;
            $_SESSION['cart'][$productId]['image'] = $productImage;
        } else {
            $_SESSION['cart'][$productId] = [
                'id' => $productId,
                'name' => $productName,
                'price' => $productPrice,
                'image' => $productImage,
                'quantity' => $quantity
            ];
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Đã thêm vào giỏ hàng!',
            'cartCount' => count($_SESSION['cart'])
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Dữ liệu không hợp lệ']);
    }

} elseif ($action === 'remove') {
    $productId = intval($_POST['product_id'] ?? 0);
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
        echo json_encode(['status' => 'success', 'message' => 'Đã xóa khỏi giỏ hàng!', 'cartCount' => count($_SESSION['cart'])]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Sản phẩm không tìm thấy']);
    }

} elseif ($action === 'update') {
    $productId = intval($_POST['product_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);
    if (isset($_SESSION['cart'][$productId]) && $quantity > 0) {
        $_SESSION['cart'][$productId]['quantity'] = $quantity;
        echo json_encode(['status' => 'success', 'message' => 'Cập nhật số lượng thành công!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Sản phẩm không tìm thấy']);
    }

} elseif ($action === 'get') {
    $cart = $_SESSION['cart'];
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    echo json_encode(['status' => 'success', 'cart' => $cart, 'total' => $total, 'count' => count($cart)]);

} elseif ($action === 'clear') {
    $_SESSION['cart'] = [];
    echo json_encode(['status' => 'success', 'message' => 'Giỏ hàng đã được xóa trống!', 'cartCount' => 0]);

} else {
    echo json_encode(['status' => 'error', 'message' => 'Hành động không hợp lệ']);
}

?>
