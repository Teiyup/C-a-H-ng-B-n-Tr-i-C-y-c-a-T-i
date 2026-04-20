<?php
/**
 * Trang Quản lý Danh mục - Admin
 */
session_start();

// Kiểm tra quyền admin
require_once 'admin_check.php';

require_once 'db/db.php';
$db = new Database();
$conn = $db->connect();

$message = '';
$messageType = '';

// Xử lý thêm danh mục
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $categoryName = htmlspecialchars($_POST['category_name'] ?? '', ENT_QUOTES, 'UTF-8');
    
    // Validate input
    if (empty($categoryName)) {
        $message = 'Vui lòng nhập tên danh mục';
        $messageType = 'danger';
    } else {
        try {
            // Kiểm tra danh mục đã tồn tại
            $checkStmt = $conn->prepare('SELECT category_id FROM categories WHERE category_name = ?');
            $checkStmt->execute([$categoryName]);
            if ($checkStmt->fetch()) {
                $message = 'Danh mục này đã tồn tại!';
                $messageType = 'warning';
            } else {
                // Thêm danh mục vào database
                $stmt = $conn->prepare(
                    'INSERT INTO categories (category_name) VALUES (?)'
                );
                $stmt->execute([$categoryName]);
                
                $message = '✅ Danh mục đã được thêm thành công';
                $messageType = 'success';
            }
        } catch (Exception $e) {
            $message = 'Lỗi: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

// Xử lý xóa danh mục
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $categoryId = intval($_POST['category_id'] ?? 0);
    
    try {
        // Kiểm tra danh mục có sản phẩm không
        $checkStmt = $conn->prepare('SELECT COUNT(*) as count FROM products WHERE category_id = ?');
        $checkStmt->execute([$categoryId]);
        $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['count'] > 0) {
            $message = 'Không thể xóa danh mục này vì còn có ' . $result['count'] . ' sản phẩm!';
            $messageType = 'warning';
        } else {
            // Xóa danh mục
            $deleteStmt = $conn->prepare('DELETE FROM categories WHERE category_id = ?');
            $deleteStmt->execute([$categoryId]);
            
            $message = '✅ Danh mục đã được xóa thành công';
            $messageType = 'success';
        }
    } catch (Exception $e) {
        $message = 'Lỗi: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

// Lấy danh sách danh mục
try {
    $categories = $conn->query(
        'SELECT c.*, COUNT(p.product_id) as product_count FROM categories c 
         LEFT JOIN products p ON c.category_id = p.category_id 
         GROUP BY c.category_id 
         ORDER BY c.created_at DESC'
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $categories = [];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Danh mục - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            padding: 20px 0;
        }
        .sidebar {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .sidebar a {
            display: block;
            padding: 10px 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #4caf50;
            color: white;
        }
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0;
        }
        .btn-primary {
            background: #667eea;
            border: none;
        }
        .btn-primary:hover {
            background: #5568d3;
        }
        .btn-danger {
            background: #ff6b6b;
        }
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
        }
        .category-badge {
            display: inline-block;
            padding: 5px 10px;
            background: #667eea;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2">
            <div class="sidebar">
                <h5 style="margin-bottom: 20px; font-weight: 700;">Admin Menu</h5>
                <a href="admin_dashboard.php">📊 Dashboard</a>
                <a href="admin_products.php">📦 Sản phẩm</a>
                <a href="admin_categories.php" class="active">📂 Danh mục</a>
                <a href="voucher_manager.php">🎟️ Voucher</a>
                <a href="admin_users.php">👥 Quản lý Admin</a>
                <a href="admin_logout.php" style="background: #ff6b6b; color: white;">🚪 Đăng xuất</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">📂 Quản lý Danh mục</h3>
                </div>
                <div class="card-body">
                    <!-- Message -->
                    <?php if (!empty($message)): ?>
                    <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
                        <?= $message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <!-- Tab Thêm Danh mục -->
                    <ul class="nav nav-tabs mb-4" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#addTab">➕ Thêm Danh mục</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#listTab">📋 Danh sách Danh mục</a>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content">
                        <!-- Thêm Danh mục -->
                        <div id="addTab" class="tab-pane fade show active">
                            <form method="POST">
                                <input type="hidden" name="action" value="add">
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Tên danh mục *</label>
                                            <input type="text" class="form-control" name="category_name" placeholder="Nhập tên danh mục" required>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <span>✅ Thêm Danh mục</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Danh sách Danh mục -->
                        <div id="listTab" class="tab-pane fade">
                            <?php if (empty($categories)): ?>
                            <div class="alert alert-info">
                                Chưa có danh mục nào. <a href="#addTab" data-bs-toggle="tab">Thêm danh mục mới</a>
                            </div>
                            <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tên danh mục</th>
                                            <th>Số sản phẩm</th>
                                            <th>Ngày tạo</th>
                                            <th>Hành động</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($categories as $cat): ?>
                                        <tr>
                                            <td>
                                                <span class="category-badge"><?= htmlspecialchars($cat['category_name']) ?></span>
                                            </td>
                                            <td>
                                                <span class="badge bg-info"><?= $cat['product_count'] ?? 0 ?> sản phẩm</span>
                                            </td>
                                            <td><?= date('d/m/Y H:i', strtotime($cat['created_at'])) ?></td>
                                            <td>
                                                <?php if (($cat['product_count'] ?? 0) == 0): ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="category_id" value="<?= $cat['category_id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Xóa danh mục này?')">
                                                        🗑️ Xóa
                                                    </button>
                                                </form>
                                                <?php else: ?>
                                                <button class="btn btn-sm btn-secondary" disabled title="Không thể xóa, vẫn có sản phẩm">
                                                    🗑️ Xóa
                                                </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
