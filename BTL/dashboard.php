<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .sidebar {
            width: 250px;
            background-color: #333;
            color: #fff;
            height: 100vh;
            position: fixed;
            padding: 20px;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            margin: 10px 0;
        }
        .sidebar a:hover {
            background-color: #575757;
            padding-left: 10px;
        }
        .content {
            margin-left: 270px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Dashboard</h2>
        <a href="manage_products.php">Quản lý sản phẩm</a>
        <a href="manage_orders.php">Quản lý đơn hàng</a>
        <a href="manage_users.php">Quản lý người dùng</a>
        <a href="logout.php">Đăng xuất</a>
    </div>
    <div class="content">
        <h1>Chào mừng Admin!</h1>
        <p>Chọn một mục từ menu bên trái để bắt đầu quản lý.</p>
    </div>
</body>
</html>