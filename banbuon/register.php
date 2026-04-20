<?php
require_once __DIR__ . '/db/db.php';
$db = new Database();
$conn = $db->connect();

if (empty($_SESSION)) session_start();
if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'], $token)) {
                $error = 'Invalid CSRF token.';
        } else {
                $username = trim($_POST['username'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $plainPassword = $_POST['password'] ?? '';

                // basic validation
                if ($username === '' || $email === '' || $plainPassword === '') {
                        $error = 'Vui lòng điền đầy đủ thông tin.';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $error = 'Email không hợp lệ.';
                } elseif (strlen($plainPassword) < 8) {
                        $error = 'Mật khẩu phải có ít nhất 8 ký tự.';
                } else {
                        // check duplicates
                        $check = $db->queryOne("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1", [$username, $email]);
                        if ($check) {
                                $error = 'Tên đăng nhập hoặc email đã tồn tại!';
                        } else {
                                $passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
                                $sql = "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)";
                                $result = $db->execute($sql, [$username, $email, $passwordHash]);
                                if ($result) {
                                        $success = 'Đăng ký thành công! Bạn có thể đăng nhập.';
                                } else {
                                        $error = 'Đăng ký thất bại, vui lòng thử lại.';
                                }
                        }
                }
        }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{padding-top:40px}</style>
</head>
<body>
    <div class="container py-5">
        <h2 class="mb-4">Đăng ký tài khoản</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <form action="register.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <div class="mb-3">
                <label for="username" class="form-label">Tên đăng nhập</label>
                <input type="text" class="form-control" id="username" name="username" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username'], ENT_QUOTES, 'UTF-8') : '' ?>">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : '' ?>">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mật khẩu</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Đăng ký</button>
            <a href="login.php" class="btn btn-link">Đã có tài khoản? Đăng nhập</a>
        </form>
    </div>
</body>
</html>
