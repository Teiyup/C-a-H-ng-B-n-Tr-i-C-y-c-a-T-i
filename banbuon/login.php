<?php
session_start();
require_once __DIR__ . '/db/db.php';
$db = new Database();
$conn = $db->connect();

// ensure csrf token exists
if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // basic CSRF check
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'], $token)) {
                $error = 'Invalid CSRF token.';
        } else {
                $usernameOrEmail = trim($_POST['username'] ?? '');
                $password = $_POST['password'] ?? '';

                if ($usernameOrEmail === '' || $password === '') {
                        $error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
                } else {
                        // tìm theo username hoặc email
                        $user = $db->queryOne("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1", [$usernameOrEmail, $usernameOrEmail]);
                        if ($user && password_verify($password, $user['password_hash'] ?? '')) {
                                // login success
                                session_regenerate_id(true);
                                $_SESSION['user_id'] = $user['id'];
                                $_SESSION['username'] = $user['username'];
                                header('Location: index.php');
                                exit;
                        } else {
                                $error = 'Sai tên đăng nhập hoặc mật khẩu!';
                        }
                }
        }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

<section class="h-100 gradient-form" style="background-color: #eee;">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-xl-10">
                <div class="card rounded-3 text-black">
                    <div class="row g-0">
                        <div class="col-lg-6">
                            <div class="card-body p-md-5 mx-md-4">

                                <div class="text-center">
                                    <img src="https://www.meme-arsenal.com/memes/b569a9ac1de657e16a1ccdea5b1c476c.jpg"
                                        style="width: 185px;" alt="logo">
                                    <h4 class="mt-1 mb-5 pb-1">SHOP BAN HANG SKIBIDI</h4>
                                </div>

                                <?php if (!empty($error)): ?>
                                    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                                <?php endif; ?>

                                <form action="login.php" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                    <p>LAM ON NHAP MAT KHAU VAO👇😓</p>
                                    <div class="form-outline mb-4">
                                        <input type="text" id="form2Example11" class="form-control" name="username" placeholder="Tên đăng nhập hoặc email" required />
                                        <label class="form-label" for="form2Example11">Username or Email</label>
                                    </div>
                                    <div class="form-outline mb-4">
                                        <input type="password" id="form2Example22" class="form-control" name="password" required />
                                        <label class="form-label" for="form2Example22">Mật khẩu</label>
                                    </div>
                                    <div class="text-center pt-1 mb-5 pb-1">
                                        <button class="btn btn-primary btn-block fa-lg gradient-custom-2 mb-3" type="submit">Log in</button>
                                        <a class="text-muted" href="#">Quên mật khẩu?</a>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-center pb-4">
                                        <p class="mb-0 me-2">Không có tài khoản?</p>
                                        <a href="register.php" class="btn btn-outline-danger">Tạo tài khoản</a>
                                    </div>
                                </form>

                            </div>
                        </div>
                        <div class="col-lg-6 d-flex align-items-center gradient-custom-2">
                            <div class="text-white px-3 py-4 p-md-5 mx-md-4">
                                <h4 class="mb-4">KHONG NHU NHUNG GI BAN THAY</h4>
                                <p class="small mb-0">"Chung toi khong chi ban moi hang khong dau..."</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
