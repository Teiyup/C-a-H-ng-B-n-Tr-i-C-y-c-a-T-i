<?php
/**
 * Trang Quản lý Sản phẩm - Admin
 */
session_start();

// Kiểm tra quyền admin
require_once 'admin_check.php';

require_once 'db/db.php';
$db = new Database();
$conn = $db->connect();

$message = '';
$messageType = '';

// Xử lý thêm sản phẩm
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $productName = htmlspecialchars($_POST['product_name'] ?? '', ENT_QUOTES, 'UTF-8');
    $categoryId = intval($_POST['category_id'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $description = htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES, 'UTF-8');
    
    // Validate input
    if (empty($productName)) {
        $message = 'Vui lòng nhập tên sản phẩm';
        $messageType = 'danger';
    } elseif ($price <= 0) {
        $message = 'Vui lòng nhập giá hợp lệ (> 0)';
        $messageType = 'danger';
    } elseif ($price > 9999999999999.99) {
        $message = 'Giá sản phẩm quá lớn';
        $messageType = 'danger';
    } elseif ($stock < 0) {
        $message = 'Vui lòng nhập số lượng hợp lệ (≥ 0)';
        $messageType = 'danger';
    } else {
        try {
            // Xử lý upload hình ảnh
            $imagePath = null;
            if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/products/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                $fileName = time() . '_' . basename($_FILES['product_image']['name']);
                $filePath = $uploadDir . $fileName;
                
                // Kiểm tra loại file
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!in_array($_FILES['product_image']['type'], $allowedTypes)) {
                    $message = 'Chỉ chấp nhận file ảnh (JPG, PNG, GIF, WebP)';
                    $messageType = 'danger';
                } elseif ($_FILES['product_image']['size'] > 5 * 1024 * 1024) {
                    $message = 'Kích thước ảnh không được vượt quá 5MB';
                    $messageType = 'danger';
                } else {
                    if (move_uploaded_file($_FILES['product_image']['tmp_name'], $filePath)) {
                        $imagePath = $filePath;
                    } else {
                        $message = 'Lỗi khi upload ảnh';
                        $messageType = 'danger';
                    }
                }
            }
            
            // Thêm sản phẩm vào database
            if (empty($message)) {
                $stmt = $conn->prepare(
                    'INSERT INTO products (product_name, category_id, price, stock, description, image_path, created_at) 
                     VALUES (?, ?, ?, ?, ?, ?, NOW())'
                );
                
                $stmt->execute([
                    $productName,
                    $categoryId > 0 ? $categoryId : null,
                    $price,
                    $stock,
                    $description,
                    $imagePath
                ]);
                
                $message = '✅ Sản phẩm đã được thêm thành công';
                $messageType = 'success';
            }
        } catch (Exception $e) {
            $message = 'Lỗi: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

// Xử lý xóa sản phẩm
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $productId = intval($_POST['product_id'] ?? 0);
    
    try {
        // Xóa ảnh cũ
        $stmt = $conn->prepare('SELECT image_path FROM products WHERE product_id = ?');
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product && $product['image_path'] && file_exists($product['image_path'])) {
            unlink($product['image_path']);
        }
        
        // Xóa sản phẩm
        $deleteStmt = $conn->prepare('DELETE FROM products WHERE product_id = ?');
        $deleteStmt->execute([$productId]);
        
        $message = '✅ Sản phẩm đã được xóa thành công';
        $messageType = 'success';
    } catch (Exception $e) {
        $message = 'Lỗi: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

// Lấy danh sách danh mục
try {
    $categories = $conn->query('SELECT * FROM categories ORDER BY category_name')->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $categories = [];
}

// Lấy danh sách sản phẩm
try {
    $products = $conn->query(
        'SELECT p.*, c.category_name FROM products p 
         LEFT JOIN categories c ON p.category_id = c.category_id 
         ORDER BY p.created_at DESC'
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $products = [];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Sản phẩm - Admin</title>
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
        .product-image {
            max-width: 100px;
            max-height: 100px;
            border-radius: 5px;
            object-fit: cover;
        }
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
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
                <a href="admin_products.php" class="active">📦 Sản phẩm</a>
                <a href="admin_categories.php">📂 Danh mục</a>
                <a href="voucher_manager.php">🎟️ Voucher</a>
                <a href="admin_users.php">👥 Quản lý Admin</a>
                <a href="admin_logout.php" style="background: #ff6b6b; color: white;">🚪 Đăng xuất</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">📦 Quản lý Sản phẩm</h3>
                </div>
                <div class="card-body">
                    <!-- Message -->
                    <?php if (!empty($message)): ?>
                    <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
                        <?= $message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <!-- Tab Thêm Sản phẩm -->
                    <ul class="nav nav-tabs mb-4" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#addTab">➕ Thêm Sản phẩm</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#listTab">📋 Danh sách Sản phẩm</a>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content">
                        <!-- Thêm Sản phẩm -->
                        <div id="addTab" class="tab-pane fade show active">
                            <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="action" value="add">
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Tên sản phẩm *</label>
                                            <input type="text" class="form-control" name="product_name" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Danh mục</label>
                                            <select class="form-control" name="category_id">
                                                <option value="0">-- Chọn danh mục --</option>
                                                <?php foreach ($categories as $cat): ?>
                                                <option value="<?= $cat['category_id'] ?>">
                                                    <?= htmlspecialchars($cat['category_name']) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Giá (đ) *</label>
                                            <input type="number" class="form-control" name="price" step="0.01" min="0" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Số lượng tồn *</label>
                                            <input type="number" class="form-control" name="stock" min="0" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Mô tả sản phẩm</label>
                                            <textarea class="form-control" name="description" rows="6"></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Hình ảnh sản phẩm</label>
                                            <input type="file" class="form-control" name="product_image" accept="image/*">
                                            <small class="text-muted">Định dạng: JPG, PNG, GIF, WebP (Max 5MB)</small>
                                            <div id="imagePreview" style="margin-top: 10px;"></div>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg">
                                    <span>✅ Thêm Sản phẩm</span>
                                </button>
                            </form>
                        </div>

                        <!-- Danh sách Sản phẩm -->
                        <div id="listTab" class="tab-pane fade">
                            <?php if (empty($products)): ?>
                            <div class="alert alert-info">
                                Chưa có sản phẩm nào. <a href="#addTab" data-bs-toggle="tab">Thêm sản phẩm mới</a>
                            </div>
                            <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Hình ảnh</th>
                                            <th>Tên sản phẩm</th>
                                            <th>Danh mục</th>
                                            <th>Giá (đ)</th>
                                            <th>Tồn kho</th>
                                            <th>Ngày thêm</th>
                                            <th>Hành động</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($products as $p): ?>
                                        <tr>
                                            <td>
                                                <?php if ($p['image_path'] && file_exists($p['image_path'])): ?>
                                                    <img src="<?= htmlspecialchars($p['image_path']) ?>" alt="<?= htmlspecialchars($p['product_name']) ?>" class="product-image">
                                                <?php else: ?>
                                                    <div class="bg-light text-center" style="width: 100px; height: 100px; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                                                        <small>Không có ảnh</small>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong><?= htmlspecialchars($p['product_name']) ?></strong>
                                                <?php if ($p['description']): ?>
                                                <br><small class="text-muted"><?= substr(htmlspecialchars($p['description']), 0, 50) ?>...</small>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $p['category_name'] ?? '<span class="text-muted">-</span>' ?></td>
                                            <td><strong><?= number_format($p['price'], 0, ',', '.') ?></strong></td>
                                            <td><?= $p['stock'] ?></td>
                                            <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                                            <td>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="product_id" value="<?= $p['product_id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Xóa sản phẩm này?')">
                                                        🗑️ Xóa
                                                    </button>
                                                </form>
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
<script>
    // Preview ảnh trước khi upload
    document.querySelector('input[name="product_image"]').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                preview.innerHTML = '<img src="' + event.target.result + '" class="product-image">';
            };
            reader.readAsDataURL(file);
        } else {
            preview.innerHTML = '';
        }
    });
</script>
</body>
</html>
