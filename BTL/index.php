<?php
session_start();
require_once 'config/database.php';

// Fetch categories for filter
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle category filter
$category_id = $_GET['category_id'] ?? 'all';
$where_conditions = [];
$params = [];

// Lọc theo danh mục
if ($category_id !== 'all') {
    $where_conditions[] = "p.category_id = ?";
    $params[] = intval($category_id);
}

// Handle search
$search = $_GET['search'] ?? '';
if (!empty($search)) {
    $where_conditions[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

// Build WHERE clause
$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Fetch products
$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id
          $where_clause
          ORDER BY p.id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get cart count if user is logged in
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_count = $stmt->fetchColumn();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpaceShop - Điện thoại chính hãng</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        .filters {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .filters a {
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            background-color: #f5f5f5;
            color: #333;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        .filters a.active {
            background-color: #007bff;
            color: #fff;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .product-card {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
            height: 100%; /* Đảm bảo chiều cao đồng nhất */
        }

        .product-card img {
            max-width: 100%;
            height: 150px;
            object-fit: contain;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .product-info {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-grow: 1; /* Đẩy các phần tử xuống để căn chỉnh */
            width: 100%;
        }

        .product-info h3 {
            font-size: 16px;
            font-weight: 500;
            margin: 10px 0;
            min-height: 40px; /* Đặt chiều cao tối thiểu để đảm bảo tiêu đề đồng nhất */
        }

        .product-info .price {
            font-size: 18px;
            font-weight: bold;
            color: #e74c3c;
            margin-bottom: 10px;
        }

        .product-info a {
            display: block;
            width: 100%;
            padding: 10px 0;
            background-color: #333;
            color: #fff;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            transition: background-color 0.3s;
            margin-top: auto; /* Đẩy nút xuống cuối thẻ */
        }

        .product-info a:hover {
            background-color: #555;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="nav">
            <div class="logo">
                <a href="/"><span>Space</span>Shop</a>
            </div>
            <div class="nav-items">
                <a href="/" class="active"><i class="fas fa-home"></i> Trang chủ</a>
                <a href="phone.php"><i class="fas fa-mobile-alt"></i> Điện thoại</a>
                <a href="#about"><i class="fas fa-info-circle"></i> Giới thiệu</a>
                <a href="#contact"><i class="fas fa-envelope"></i> Liên hệ</a>
            </div>
            <div class="search">
                <form action="index.php" method="GET">
                    <input type="text" name="search" placeholder="Tìm kiếm sản phẩm..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
            <div class="user-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="user-menu">
                        <button onclick="toggleDropdown()" class="user-button">
                            <i class="fas fa-user"></i>
                            <?php echo htmlspecialchars($_SESSION['username']); ?>
                            <i class="fas fa-caret-down"></i>
                        </button>
                        <div id="userDropdown" class="dropdown-menu">
                            <a href="profile.php"><i class="fas fa-user"></i> Tài khoản</a>
                            <a href="orders.php"><i class="fas fa-shopping-bag"></i> Đơn hàng</a>
                            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="auth-buttons">
                        <a href="login.php"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a>
                        <a href="register.php"><i class="fas fa-user-plus"></i> Đăng ký</a>
                    </div>
                <?php endif; ?>
                <div class="cart">
                    <a href="cart.php">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="cart-count"><?php echo $cart_count; ?></span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Chào mừng đến với <span>SpaceShop</span></h1>
            <p>Khám phá bộ sưu tập điện thoại thông minh mới nhất với giá tốt nhất</p>
            <a href="#products" class="cta-button">Xem sản phẩm</a>
        </div>
    </section>

    <!-- Filters -->
    <section id="filters" class="filters">
        <div class="container">
            <a href="index.php?category_id=all" class="<?php echo ($category_id === 'all') ? 'active' : ''; ?>">Tất cả</a>
            <?php foreach ($categories as $category): ?>
                <a href="index.php?category_id=<?php echo $category['id']; ?>" class="<?php echo ($category_id == $category['id']) ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($category['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Products -->
    <section id="products" class="products">
        <div class="container">
            <h2>Sản phẩm nổi bật</h2>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card" data-category="<?php echo htmlspecialchars($product['category_id']); ?>">
                        <img src="/BTL/images/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="category"><?php echo htmlspecialchars($product['category_name']); ?></p>
                            <div class="price">₫<?php echo number_format($product['price'], 0, ',', '.'); ?></div>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="view-details">
                                    <i class="fas fa-shopping-cart"></i> Mua hàng
                                </a>
                            <?php else: ?>
                                <a href="login.php" class="view-details">
                                    <i class="fas fa-sign-in-alt"></i> Đăng nhập để mua
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Về SpaceShop</h3>
                    <p>Chuyên cung cấp điện thoại chính hãng với giá tốt nhất thị trường</p>
                </div>
                <div class="footer-section">
                    <h3>Liên hệ</h3>
                    <p>Email: contact@spaceshop.com</p>
                    <p>Phone: 1900 1234</p>
                </div>
                <div class="footer-section">
                    <h3>Theo dõi</h3>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>