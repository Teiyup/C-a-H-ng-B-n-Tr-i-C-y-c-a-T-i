<?php
require_once __DIR__ . '/admin_check.php';

$error = '';
$success = '';

// Lấy danh sách admin
try {
    $stmt = $conn->prepare('SELECT id, username, email, role, created_at FROM users WHERE role = "admin" ORDER BY created_at DESC');
    $stmt->execute();
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = $e->getMessage();
}

// Xử lý thêm admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'add_admin') {
    $username = htmlspecialchars(trim($_POST['username'] ?? ''), ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars(trim($_POST['email'] ?? ''), ENT_QUOTES, 'UTF-8');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Vui lòng điền đầy đủ thông tin';
    } elseif ($password !== $password_confirm) {
        $error = 'Mật khẩu không khớp';
    } elseif (strlen($password) < 6) {
        $error = 'Mật khẩu phải có ít nhất 6 ký tự';
    } else {
        try {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare('INSERT INTO users (username, email, password_hash, role, created_at) VALUES (?, ?, ?, "admin", NOW())');
            $stmt->execute([$username, $email, $hashedPassword]);
            $success = 'Thêm admin thành công!';
            
            // Reload danh sách
            $stmt = $conn->prepare('SELECT id, username, email, role, created_at FROM users WHERE role = "admin" ORDER BY created_at DESC');
            $stmt->execute();
            $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $error = 'Lỗi: ' . $e->getMessage();
        }
    }
}

// Xử lý xóa admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete_admin') {
    $admin_id = intval($_POST['admin_id'] ?? 0);
    
    if ($admin_id === $_SESSION['admin_id']) {
        $error = 'Không thể xóa chính mình';
    } else {
        try {
            $stmt = $conn->prepare('DELETE FROM users WHERE id = ? AND role = "admin"');
            $stmt->execute([$admin_id]);
            $success = 'Xóa admin thành công!';
            
            // Reload danh sách
            $stmt = $conn->prepare('SELECT id, username, email, role, created_at FROM users WHERE role = "admin" ORDER BY created_at DESC');
            $stmt->execute();
            $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $error = 'Lỗi: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Admin - Bản Buôn</title>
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

        .sidebar-menu {
            list-style: none;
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

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .card-header {
            background: #f5f7fa;
            border-bottom: 1px solid #e0e0e0;
            border-radius: 10px 10px 0 0;
            padding: 20px;
            font-weight: 600;
        }

        .card-body {
            padding: 20px;
        }

        .table {
            margin: 0;
        }

        .btn-delete {
            background: #ff6b6b;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-delete:hover {
            background: #ff5252;
        }

        .alert {
            border-radius: 8px;
            border: none;
            margin-bottom: 20px;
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
        </div>

        <ul class="sidebar-menu" style="list-style: none;">
            <li><a href="admin_dashboard.php">📊 Dashboard</a></li>
            <li><a href="orders.php">📦 Quản lý Đơn hàng</a></li>
            <li><a href="voucher_manager.php">🎟️ Quản lý Voucher</a></li>
            <li><a href="admin_users.php" class="active">👥 Quản lý Admin</a></li>
            <li><a href="index.php" target="_blank">🏠 Về trang chủ</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">👥 Quản lý Admin</div>
            <div>
                <a href="admin_logout.php" style="color: #ff6b6b; text-decoration: none; font-weight: 600;">Đăng xuất</a>
            </div>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                ❌ <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                ✅ <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Form thêm admin -->
        <div class="card">
            <div class="card-header">➕ Thêm Admin Mới</div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="add_admin">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tên đăng nhập</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mật khẩu</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Xác nhận mật khẩu</label>
                            <input type="password" class="form-control" name="password_confirm" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="background: #667eea; border: none;">Thêm Admin</button>
                </form>
            </div>
        </div>

        <!-- Danh sách admin -->
        <div class="card">
            <div class="card-header">📋 Danh sách Admin (<?= count($admins) ?>)</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead style="background: #f5f7fa;">
                            <tr>
                                <th>ID</th>
                                <th>Tên đăng nhập</th>
                                <th>Email</th>
                                <th>Ngày tạo</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($admins)): ?>
                                <?php foreach ($admins as $admin): ?>
                                    <tr>
                                        <td>#<?= $admin['id'] ?></td>
                                        <td><strong><?= htmlspecialchars($admin['username'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                        <td><?= htmlspecialchars($admin['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= date('d/m/Y', strtotime($admin['created_at'])) ?></td>
                                        <td>
                                            <?php if ($admin['id'] !== $_SESSION['admin_id']): ?>
                                                <form method="POST" action="" style="display: inline;">
                                                    <input type="hidden" name="action" value="delete_admin">
                                                    <input type="hidden" name="admin_id" value="<?= $admin['id'] ?>">
                                                    <button type="submit" class="btn-delete" onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</button>
                                                </form>
                                            <?php else: ?>
                                                <span style="color: #999; font-size: 12px;">(Đang sử dụng)</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 20px; color: #999;">
                                        Chưa có admin
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
