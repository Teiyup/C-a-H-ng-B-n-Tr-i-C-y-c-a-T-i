<?php
session_start();
require_once __DIR__ . '/db/db.php';
require_once __DIR__ . '/admin_check.php';

$db = new Database();
$conn = $db->connect();

$action = $_POST['action'] ?? $_GET['action'] ?? null;

if ($action === 'add') {
    $code = strtoupper(trim($_POST['code'] ?? ''));
    $discountPercent = floatval($_POST['discount_percent'] ?? 0);
    $discountAmount = floatval($_POST['discount_amount'] ?? 0);
    $validUntil = $_POST['valid_until'] ?? null;

    if (empty($code) || ($discountPercent == 0 && $discountAmount == 0)) {
        echo json_encode(['status' => 'error', 'message' => 'Vui lòng điền đầy đủ thông tin']);
        exit;
    }

    try {
        // Schema cũ: voucher_code (PRIMARY KEY), discount_percent, expire_date, used_by
        $finalDiscount = $discountPercent > 0 ? $discountPercent : $discountAmount;
        $stmt = $conn->prepare(
            'INSERT INTO vouchers (voucher_code, discount_percent, expire_date, used_by) VALUES (?, ?, ?, NULL)'
        );
        $stmt->execute([$code, $finalDiscount, $validUntil ?: null]);
        echo json_encode(['status' => 'success', 'message' => 'Tạo voucher thành công']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

if ($action === 'list') {
    try {
        $stmt = $conn->prepare('SELECT * FROM vouchers ORDER BY voucher_code DESC');
        $stmt->execute();
        $vouchers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['status' => 'success', 'vouchers' => $vouchers]);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

if ($action === 'delete') {
    $voucherCode = $_POST['code'] ?? '';
    try {
        $stmt = $conn->prepare('DELETE FROM vouchers WHERE voucher_code = ?');
        $stmt->execute([$voucherCode]);
        echo json_encode(['status' => 'success', 'message' => 'Xóa voucher thành công']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

if ($action === 'toggle') {
    $voucherCode = $_POST['code'] ?? '';
    try {
        // Schema cũ không có cột is_active, nên ta skip toggle
        echo json_encode(['status' => 'success', 'message' => 'Schema cũ không hỗ trợ toggle']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

// HTML Page
$vouchers = [];
$errorMessage = '';

try {
    // Check if table exists
    $checkTable = $conn->query("SHOW TABLES LIKE 'vouchers'")->fetch();
    if (!$checkTable) {
        $errorMessage = "Bảng 'vouchers' chưa được tạo. <a href='setup_database.php' style='color: #0066cc;'>Click vào đây để tạo bảng</a>";
    } else {
        $stmt = $conn->prepare('SELECT * FROM vouchers');
        $stmt->execute();
        $vouchers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {
    $errorMessage = "Lỗi: " . htmlspecialchars($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Voucher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding: 20px 0; }
        .container { max-width: 1000px; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-radius: 12px; }
        .card-header { background: linear-gradient(135deg, #6BB252 0%, #7bc76a 100%); color: white; border-radius: 12px 12px 0 0; }
        .btn-primary { background-color: #6BB252; border-color: #6BB252; }
        .btn-primary:hover { background-color: #5d9a48; border-color: #5d9a48; }
        .badge { padding: 0.5rem 0.75rem; }
        .form-label { font-weight: 600; }
        .table-hover tbody tr:hover { background-color: #f8f9fa; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="mb-0">Quản lý Voucher</h1>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVoucherModal">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: -2px;">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg> Thêm Voucher
            </button>
        </div>
    </div>

    <?php if (!empty($errorMessage)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $errorMessage ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mã voucher</th>
                            <th>Giảm giá</th>
                            <th>Hết hạn</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="voucherTableBody">
                        <?php foreach ($vouchers as $v): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($v['voucher_code']) ?></strong></td>
                            <td>Giảm <?= $v['discount_percent'] ?>%</td>
                            <td>
                                <?php if ($v['expire_date']): ?>
                                    <?= date('d/m/Y', strtotime($v['expire_date'])) ?>
                                <?php else: ?>
                                    <span class="text-muted">Không hạn</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($v['used_by'] === null): ?>
                                    <span class="badge bg-success">Chưa dùng</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Đã dùng</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteVoucher('<?= $v['voucher_code'] ?>')">Xóa</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="admin_dashboard.php" class="btn btn-secondary">← Về Dashboard</a>
    </div>
</div>

<!-- Add Voucher Modal -->
<div class="modal fade" id="addVoucherModal" tabindex="-1" aria-labelledby="addVoucherModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addVoucherModalLabel">Thêm Voucher Mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addVoucherForm">
                    <div class="mb-3">
                        <label class="form-label">Mã voucher</label>
                        <input type="text" class="form-control" id="voucherCode" placeholder="VD: WELCOME10" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Giảm theo %</label>
                                <input type="number" class="form-control" id="discountPercent" placeholder="10" min="0" max="100" step="0.01">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Hoặc giảm cố định (đ)</label>
                                <input type="number" class="form-control" id="discountAmount" placeholder="50000" min="0" step="1000">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Đơn hàng tối thiểu (đ)</label>
                        <input type="number" class="form-control" id="minOrderValue" placeholder="100000" min="0" step="10000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số lần sử dụng tối đa (-1 = vô hạn)</label>
                        <input type="number" class="form-control" id="maxUses" placeholder="-1" value="-1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hết hạn (nếu có)</label>
                        <input type="date" class="form-control" id="validUntil">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" onclick="addVoucher()">Thêm Voucher</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function addVoucher() {
    const code = document.getElementById('voucherCode').value.trim();
    const discountPercent = parseFloat(document.getElementById('discountPercent').value) || 0;
    const discountAmount = parseFloat(document.getElementById('discountAmount').value) || 0;
    const minOrderValue = parseFloat(document.getElementById('minOrderValue').value) || 0;
    const maxUses = parseInt(document.getElementById('maxUses').value) || -1;
    const validUntil = document.getElementById('validUntil').value;

    if (!code || (discountPercent == 0 && discountAmount == 0)) {
        alert('Vui lòng điền mã voucher và loại giảm giá');
        return;
    }

    fetch('voucher_manager.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            action: 'add',
            code: code,
            discount_percent: discountPercent,
            discount_amount: discountAmount,
            min_order_value: minOrderValue,
            max_uses: maxUses,
            valid_until: validUntil
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Thêm voucher thành công!');
            document.getElementById('addVoucherForm').reset();
            bootstrap.Modal.getInstance(document.getElementById('addVoucherModal')).hide();
            location.reload();
        } else {
            alert('Lỗi: ' + data.message);
        }
    });
}

function toggleVoucher(id) {
    if (!confirm('Thay đổi trạng thái voucher?')) return;
    
    fetch('voucher_manager.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ action: 'toggle', id: id })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            location.reload();
        } else {
            alert('Lỗi: ' + data.message);
        }
    });
}

function deleteVoucher(id) {
    if (!confirm('Bạn chắc muốn xóa voucher này?')) return;
    
    fetch('voucher_manager.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ action: 'delete', code: id })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            location.reload();
        } else {
            alert('Lỗi: ' + data.message);
        }
    });
}
</script>
</body>
</html>
