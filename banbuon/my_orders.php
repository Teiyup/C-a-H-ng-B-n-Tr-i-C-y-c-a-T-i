<?php
session_start();

// Lấy danh sách đơn hàng từ session
$myOrders = $_SESSION['my_orders'] ?? [];
$error = '';

// Parse JSON order_items nếu cần
foreach ($myOrders as &$order) {
    if (is_string($order['items'] ?? null)) {
        $order['items'] = json_decode($order['items'], true);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng của tôi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #f8f9fa; padding: 20px 0; }
        .container { max-width: 1000px; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-radius: 12px; margin-bottom: 20px; }
        .card-header { background: linear-gradient(135deg, #6BB252 0%, #7bc76a 100%); color: white; border-radius: 12px 12px 0 0; padding: 15px 20px; }
        .status-badge { padding: 0.4rem 0.8rem; font-size: 0.85rem; border-radius: 20px; }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-confirmed { background-color: #17a2b8; color: #fff; }
        .status-processing { background-color: #0d6efd; color: #fff; }
        .status-shipped { background-color: #6f42c1; color: #fff; }
        .status-delivered { background-color: #198754; color: #fff; }
        .status-cancelled { background-color: #dc3545; color: #fff; }
        .order-item { padding: 12px 0; border-bottom: 1px solid #eee; }
        .order-item:last-child { border-bottom: none; }
        .btn-sm { border-radius: 6px; }
        .empty-state { text-align: center; padding: 40px 20px; }
        .empty-state img { max-width: 150px; margin-bottom: 20px; opacity: 0.7; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white" style="box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="my_orders.php">Đơn hàng của tôi</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="mb-0">📦 Đơn hàng của tôi</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="index.php" class="btn btn-outline-secondary">← Quay lại</a>
        </div>
    </div>

    <?php if (!empty($error)): ?>
    <div class="alert alert-danger" role="alert">
        <?= $error ?>
    </div>
    <?php endif; ?>

    <?php if (empty($myOrders)): ?>
    <div class="card">
        <div class="card-body empty-state">
            <h5>Chưa có đơn hàng nào</h5>
            <p class="text-muted">Bạn chưa thực hiện đơn hàng nào. Hãy bắt đầu mua sắm ngay!</p>
            <a href="index.php" class="btn btn-primary mt-3">Tiếp tục mua sắm</a>
        </div>
    </div>
    <?php else: ?>
        <?php foreach ($myOrders as $order): ?>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">Đơn hàng #<?= htmlspecialchars($order['order_id'] ?? 'N/A') ?></h6>
                    <small><?= date('d/m/Y H:i', strtotime($order['created_at'] ?? 'now')) ?></small>
                </div>
                <span class="status-badge status-<?= $order['order_status'] ?? 'pending' ?>">
                    <?php
                    $status_text = [
                        'pending' => 'Chờ xác nhận',
                        'confirmed' => 'Đã xác nhận',
                        'processing' => 'Đang xử lý',
                        'shipped' => 'Đã gửi',
                        'delivered' => 'Đã giao',
                        'cancelled' => 'Đã hủy'
                    ];
                    echo $status_text[$order['order_status']] ?? $order['order_status'] ?? 'Chờ xác nhận';
                    ?>
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6>Thông tin khách hàng</h6>
                        <p class="mb-1"><strong>Tên:</strong> <?= htmlspecialchars($order['customer_name'] ?? 'N/A') ?></p>
                        <p class="mb-1"><strong>Điện thoại:</strong> <?= htmlspecialchars($order['customer_phone'] ?? 'N/A') ?></p>
                        <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($order['customer_email'] ?? 'N/A') ?></p>
                        <p class="mb-0"><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['customer_address'] ?? 'N/A') ?></p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h6>Thành tiền</h6>
                        <h5 class="text-danger fw-bold"><?= number_format($order['total_amount'] ?? 0, 0, ',', '.') ?>đ</h5>
                        <small class="text-muted">Thanh toán khi nhận hàng</small>
                    </div>
                </div>
                <hr>
                <div>
                    <h6 class="mb-3">Sản phẩm</h6>
                    <?php if (!empty($order['items'])): ?>
                        <?php foreach ($order['items'] as $item): ?>
                        <div class="order-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong><?= htmlspecialchars($item['product_name'] ?? 'Sản phẩm') ?></strong>
                                    <br>
                                    <small class="text-muted">x<?= $item['quantity'] ?? 1 ?></small>
                                </div>
                                <div class="text-end">
                                    <div><?= number_format($item['price'] ?? 0, 0, ',', '.') ?>đ</div>
                                    <small class="text-muted">Subtotal: <?= number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 0, ',', '.') ?>đ</small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                    <p class="text-muted mb-0">Không có sản phẩm nào</p>
                    <?php endif; ?>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">Trạng thái: <strong><?= htmlspecialchars($order['order_status'] ?? 'pending') ?></strong></small>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-sm btn-outline-primary" onclick="viewOrderDetails(<?= htmlspecialchars(json_encode($order)) ?>)">Xem chi tiết</button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Order Detail Modal -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="orderModalLabel">Chi tiết đơn hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="orderDetails">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function viewOrderDetails(order) {
    let itemsHtml = '<table class="table table-sm"><thead><tr><th>Sản phẩm</th><th class="text-end">Giá</th><th class="text-end">SL</th><th class="text-end">Tổng</th></tr></thead><tbody>';
    
    if (order.items && order.items.length > 0) {
        order.items.forEach(item => {
            itemsHtml += `<tr>
                <td>${item.product_name || 'Sản phẩm'}</td>
                <td class="text-end">${(item.price || 0).toLocaleString('vi-VN')}đ</td>
                <td class="text-end">${item.quantity || 1}</td>
                <td class="text-end fw-bold">${((item.price * item.quantity) || 0).toLocaleString('vi-VN')}đ</td>
            </tr>`;
        });
    }
    
    itemsHtml += '</tbody></table>';
    
    const statusText = {
        'pending': 'Chờ xác nhận',
        'confirmed': 'Đã xác nhận',
        'processing': 'Đang xử lý',
        'shipped': 'Đã gửi',
        'delivered': 'Đã giao',
        'cancelled': 'Đã hủy'
    };
    
    const html = `
        <div class="row mb-4">
            <div class="col-md-6">
                <h6>Thông tin đơn hàng</h6>
                <p class="mb-1"><strong>Mã đơn:</strong> #${order.order_id}</p>
                <p class="mb-1"><strong>Ngày đặt:</strong> ${new Date(order.created_at).toLocaleString('vi-VN')}</p>
                <p class="mb-0"><strong>Trạng thái:</strong> <span class="badge bg-info">${statusText[order.order_status] || order.order_status}</span></p>
            </div>
            <div class="col-md-6">
                <h6>Tóm tắt đơn hàng</h6>
                <p class="mb-1"><strong>Tổng tiền:</strong> ${(order.total_amount || 0).toLocaleString('vi-VN')}đ</p>
                ${order.voucher_code ? `<p class="mb-0"><strong>Voucher:</strong> ${order.voucher_code}</p>` : ''}
            </div>
        </div>
        
        <h6>Sản phẩm</h6>
        ${itemsHtml}
        
        <div class="alert alert-info mt-3 mb-0">
            <strong>💡 Thông tin giao hàng:</strong><br>
            Chúng tôi sẽ liên hệ với bạn sớm để xác nhận đơn hàng và thỏa thuận thời gian giao hàng.
        </div>
    `;
    
    document.getElementById('orderDetails').innerHTML = html;
    new bootstrap.Modal(document.getElementById('orderModal')).show();
}
</script>
</body>
</html>
