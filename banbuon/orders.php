<?php
session_start();
require_once __DIR__ . '/db/db.php';
require_once __DIR__ . '/admin_check.php';

$db = new Database();
$conn = $db->connect();

// Xử lý xóa đơn hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $orderId = intval($_POST['order_id'] ?? 0);
    if ($orderId > 0) {
        try {
            $deleteStmt = $conn->prepare('DELETE FROM orders WHERE order_id = ?');
            $deleteStmt->execute([$orderId]);
            $_SESSION['delete_message'] = 'Đơn hàng đã được xóa thành công';
        } catch (Exception $e) {
            $_SESSION['delete_error'] = 'Lỗi khi xóa đơn hàng: ' . $e->getMessage();
        }
        header('Location: orders.php');
        exit;
    }
}

// Fetch all orders
$orders = $db->queryAll('SELECT * FROM orders ORDER BY created_at DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding: 20px 0; }
        .container { max-width: 1200px; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-radius: 12px; }
        .card-header { background: linear-gradient(135deg, #6BB252 0%, #7bc76a 100%); color: white; border-radius: 12px 12px 0 0; }
        .status-badge { padding: 0.4rem 0.6rem; font-size: 0.85rem; border-radius: 20px; }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-confirmed { background-color: #17a2b8; color: #fff; }
        .status-processing { background-color: #0d6efd; color: #fff; }
        .status-shipped { background-color: #6f42c1; color: #fff; }
        .status-delivered { background-color: #198754; color: #fff; }
        .status-cancelled { background-color: #dc3545; color: #fff; }
        .table-hover tbody tr:hover { background-color: #f8f9fa; }
        .btn-sm { border-radius: 6px; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="mb-0">Quản lý Đơn hàng</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="admin_dashboard.php" class="btn btn-secondary">← Về Dashboard</a>
        </div>
    </div>

    <?php if (!empty($_SESSION['delete_message'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_SESSION['delete_message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['delete_message']); endif; ?>

    <?php if (!empty($_SESSION['delete_error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_SESSION['delete_error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['delete_error']); endif; ?>

    <?php if (empty($orders)): ?>
    <div class="alert alert-info" role="alert">
        Chưa có đơn hàng nào
    </div>
    <?php else: ?>
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Số đơn</th>
                            <th>Tổng tiền</th>
                            <th>Voucher</th>
                            <th>Trạng thái</th>
                            <th>Ngày đặt</th>
                            <th class="text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($order['order_id'] ?? '#' . $order['id'] ?? 'N/A') ?></strong></td>
                            <td><?= number_format($order['total_amount'] ?? 0, 0, ',', '.') ?>đ</td>
                            <td><?= $order['voucher_code'] ? htmlspecialchars($order['voucher_code']) : '—' ?></td>
                            <td>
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
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'] ?? 'now')) ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary" onclick="viewOrder(<?= $order['order_id'] ?? $order['id'] ?? 0 ?>)">Xem</button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteOrder(<?= $order['order_id'] ?? $order['id'] ?? 0 ?>)">Xóa</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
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
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function viewOrder(orderId) {
    fetch('order.php?action=get&id=' + orderId)
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                const order = data.order;
                const items = order.order_items || [];
                
                let itemsHtml = '<table class="table table-sm"><thead><tr><th>Sản phẩm</th><th class="text-end">Giá</th><th class="text-end">SL</th><th class="text-end">Tổng</th></tr></thead><tbody>';
                
                items.forEach(item => {
                    itemsHtml += `<tr>
                        <td>${item.name || 'Sản phẩm'}</td>
                        <td class="text-end">${(item.price || 0).toLocaleString('vi-VN')}đ</td>
                        <td class="text-end">${item.quantity || 1}</td>
                        <td class="text-end fw-bold">${((item.price * item.quantity) || 0).toLocaleString('vi-VN')}đ</td>
                    </tr>`;
                });
                
                itemsHtml += '</tbody></table>';
                
                const html = `
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Thông tin khách hàng</h6>
                            <p class="mb-1"><strong>Tên:</strong> ${order.customer_name}</p>
                            <p class="mb-1"><strong>Email:</strong> ${order.customer_email || '—'}</p>
                            <p class="mb-1"><strong>Điện thoại:</strong> ${order.customer_phone}</p>
                            <p class="mb-0"><strong>Địa chỉ:</strong><br>${order.customer_address}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Thông tin đơn hàng</h6>
                            <p class="mb-1"><strong>Số đơn:</strong> ${order.order_number}</p>
                            <p class="mb-1"><strong>Phương thức:</strong> ${order.payment_method || '—'}</p>
                            <p class="mb-1"><strong>Trạng thái:</strong> ${order.order_status}</p>
                            <p class="mb-0"><strong>Ngày đặt:</strong> ${new Date(order.created_at).toLocaleString('vi-VN')}</p>
                        </div>
                    </div>
                    
                    <h6>Sản phẩm</h6>
                    ${itemsHtml}
                    
                    <div class="row mt-4">
                        <div class="col-md-6"></div>
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <td>Tạm tính:</td>
                                    <td class="text-end">${order.total_amount.toLocaleString('vi-VN')}đ</td>
                                </tr>
                                ${order.discount_amount > 0 ? `<tr class="text-danger">
                                    <td>Giảm giá:</td>
                                    <td class="text-end">-${order.discount_amount.toLocaleString('vi-VN')}đ</td>
                                </tr>` : ''}
                                <tr class="table-light fw-bold">
                                    <td>Thành tiền:</td>
                                    <td class="text-end text-danger">${order.final_amount.toLocaleString('vi-VN')}đ</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                `;
                
                document.getElementById('orderDetails').innerHTML = html;
                new bootstrap.Modal(document.getElementById('orderModal')).show();
            }
        });
}

function deleteOrder(orderId) {
    if (confirm('Bạn chắc chắn muốn xóa đơn hàng này?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="order_id" value="${orderId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
</body>
</html>
