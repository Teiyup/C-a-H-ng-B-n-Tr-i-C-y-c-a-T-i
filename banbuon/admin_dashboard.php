<?php
require_once __DIR__ . '/admin_check.php';

// Lấy thống kê
try {
    // Tổng đơn hàng
    $stmt = $conn->prepare('SELECT COUNT(*) as total, SUM(total_amount) as revenue FROM orders');
    $stmt->execute();
    $orderStats = $stmt->fetch(PDO::FETCH_ASSOC);

    // Tổng voucher
    $stmt = $conn->prepare('SELECT COUNT(*) as total FROM vouchers');
    $stmt->execute();
    $voucherStats = $stmt->fetch(PDO::FETCH_ASSOC);

    // Đơn hàng gần đây
    $stmt = $conn->prepare('SELECT order_id, total_amount, order_status, created_at FROM orders ORDER BY created_at DESC LIMIT 10');
    $stmt->execute();
    $recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Bản Buôn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
            padding: 20px 0;
            position: fixed;
            width: 250px;
            left: 0;
            top: 0;
        }

        .sidebar-brand {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar-brand h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }

        .sidebar-brand p {
            margin: 5px 0 0 0;
            font-size: 12px;
            opacity: 0.8;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 0;
        }

        .sidebar-menu a {
            display: block;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, 0.1);
            border-left-color: white;
        }

        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.2);
            border-left-color: white;
            font-weight: 600;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .topbar-title {
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }

        .topbar-actions {
            display: flex;
            gap: 10px;
        }

        .topbar-actions a, .topbar-actions button {
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .topbar-actions .btn-logout {
            background: #ff6b6b;
            color: white;
        }

        .topbar-actions .btn-logout:hover {
            background: #ff5252;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .stat-card-value {
            font-size: 32px;
            font-weight: 700;
            color: #667eea;
            margin: 10px 0;
        }

        .stat-card-label {
            font-size: 14px;
            color: #666;
        }

        .stat-card-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin: 20px 0 15px 0;
        }

        .table-responsive {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .table {
            margin: 0;
        }

        .table thead {
            background: #f5f7fa;
            font-weight: 600;
            color: #333;
        }

        .table tbody tr {
            border-bottom: 1px solid #f0f0f0;
        }

        .table tbody tr:hover {
            background: #f9f9f9;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-processing {
            background: #cfe2ff;
            color: #084298;
        }

        .status-completed {
            background: #d1e7dd;
            color: #0a3622;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                margin-bottom: 20px;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h3>🏪 Admin Panel</h3>
            <p>Bản Buôn</p>
        </div>

        <ul class="sidebar-menu">
            <li><a href="admin_dashboard.php" class="active">📊 Dashboard</a></li>
            <li><a href="admin_products.php">📦 Sản phẩm</a></li>
            <li><a href="orders.php">📋 Đơn hàng</a></li>
            <li><a href="voucher_manager.php">🎟️ Voucher</a></li>
            <li><a href="admin_users.php">👥 Admin</a></li>
            <li><a href="index.php" target="_blank">🏠 Trang chủ</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">📊 Dashboard</div>
            <div class="topbar-actions">
                <span style="color: #666; font-size: 14px;">👤 <?= htmlspecialchars($_SESSION['admin_username'], ENT_QUOTES, 'UTF-8') ?></span>
                <a href="admin_logout.php" class="btn-logout">Đăng xuất</a>
            </div>
        </div>

        <!-- Stats -->
        <div class="row">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-card-icon">📦</div>
                    <div class="stat-card-label">Tổng đơn hàng</div>
                    <div class="stat-card-value"><?= $orderStats['total'] ?? 0 ?></div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-card-icon">💰</div>
                    <div class="stat-card-label">Doanh thu</div>
                    <div class="stat-card-value">
                        <?= number_format($orderStats['revenue'] ?? 0, 0, ',', '.') ?>đ
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-card-icon">🎟️</div>
                    <div class="stat-card-label">Voucher active</div>
                    <div class="stat-card-value"><?= $voucherStats['total'] ?? 0 ?></div>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="section-title">📋 Đơn hàng gần đây</div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Số tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recentOrders)): ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td>#<?= $order['order_id'] ?></td>
                                <td><?= number_format($order['total_amount'], 0, ',', '.') ?>đ</td>
                                <td>
                                    <span class="status-badge status-<?= $order['order_status'] ?>">
                                        <?php
                                        $statusLabels = [
                                            'pending' => 'Chờ xử lý',
                                            'processing' => 'Đang xử lý',
                                            'completed' => 'Hoàn tất',
                                            'cancelled' => 'Hủy'
                                        ];
                                        echo $statusLabels[$order['order_status']] ?? $order['order_status'];
                                        ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <a href="orders.php?id=<?= $order['order_id'] ?>" style="color: #667eea; text-decoration: none; font-size: 14px;">Xem chi tiết →</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 20px; color: #999;">
                                Chưa có đơn hàng
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
