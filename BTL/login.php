<?php
session_start();
require_once 'config/database.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$debug = ''; // For debugging purposes

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Vui lòng nhập đầy đủ email và mật khẩu';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {
                // Kiểm tra mật khẩu đã mã hóa
                if (password_verify($password, $user['password'])) {
                    // Login successful
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    
                    // Redirect based on role
                    if ($user['role'] === 'admin') {
                        header('Location: dashboard.php');
                    } else {
                        header('Location: index.php');
                    }
                    exit;
                }

                // Kiểm tra mật khẩu không mã hóa (nhập trực tiếp)
                if ($password === $user['password']) {
                    // Login successful
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    
                    // Redirect based on role
                    if ($user['role'] === 'admin') {
                        header('Location: dashboard.php');
                    } else {
                        header('Location: index.php');
                    }
                    exit;
                }

                // Nếu cả hai kiểm tra đều thất bại
                $error = 'Mật khẩu không chính xác';
                $debug = 'Password verification failed';
            } else {
                $error = 'Email không tồn tại trong hệ thống';
                $debug = 'User not found';
            }
        } catch (PDOException $e) {
            $error = 'Có lỗi xảy ra, vui lòng thử lại sau';
            $debug = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - SpaceShop</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="nav">
            <div class="logo">
                <a href="index.php"><span>Space</span>Shop</a>
            </div>
            <div class="nav-items">
                <a href="index.php"><i class="fas fa-home"></i> Trang chủ</a>
                <a href="phone.php"><i class="fas fa-mobile-alt"></i> Điện thoại</a>
                <a href="index.php#about"><i class="fas fa-info-circle"></i> Giới thiệu</a>
                <a href="index.php#contact"><i class="fas fa-envelope"></i> Liên hệ</a>
            </div>
        </div>
    </header>

    <div class="auth-container">
        <form method="POST" action="login.php" class="auth-form">
            <h2>Đăng nhập</h2>
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                    <?php if (!empty($debug)): ?>
                        <br><small class="text-muted"><?php echo htmlspecialchars($debug); ?></small>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required 
                       placeholder="Nhập email của bạn"
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" required 
                       placeholder="Nhập mật khẩu">
            </div>
            <button type="submit" class="gradient-button">Đăng nhập</button>
            <p>Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
        </form>
    </div>

    <style>
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        .text-muted {
            color: #6c757d;
            font-size: 0.875em;
        }
    </style>
</body>
</html> 