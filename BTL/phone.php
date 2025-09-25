<?php
session_start();
require_once 'config/database.php';

// Handle search and price filters
$price_min = null;
$price_max = null;
$search = $_GET['search'] ?? '';
$category_id = $_GET['category_id'] ?? 'all';
$price_range = $_GET['price_range'] ?? 'all';

// Xử lý giá trị từ dropdown price_range
if ($price_range !== 'all') {
    $price_parts = explode('-', $price_range);
    $price_min = $price_parts[0];
    $price_max = $price_parts[1] ?? null; // Nếu không có giá trị max, để null
}

// Fetch categories for filter
$stmt = $pdo->query("SELECT id, name FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Build where clause
$where_conditions = [];
$params = [];

if ($price_min) {
    $where_conditions[] = "p.price >= ?";
    $params[] = $price_min;
}

if ($price_max) {
    $where_conditions[] = "p.price <= ?";
    $params[] = $price_max;
}

if ($search) {
    $where_conditions[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category_id !== 'all') {
    $where_conditions[] = "p.category_id = ?";
    $params[] = $category_id;
}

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

// Get cart count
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
    <title>Điện thoại - SpaceShop</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        .filters-container {
            display: flex;
            gap: 20px;
        }

        .filters {
            flex: 1;
            max-width: 300px;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        .filters form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .filters input, .filters select, .filters button {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .filters button {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .filters button:hover {
            background-color: #0056b3;
        }

        .product-grid {
            flex: 3;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px; /* Thêm khoảng cách giữa bộ lọc và danh sách sản phẩm */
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
            height: 100%;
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
            flex-grow: 1;
            width: 100%;
        }

        .product-info h3 {
            font-size: 16px;
            font-weight: 500;
            margin: 10px 0;
            min-height: 40px;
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
            margin-top: auto;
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
                <a href="index.php"><span>Space</span>Shop</a>
            </div>
            <div class="nav-items">
                <a href="index.php"><i class="fas fa-home"></i> Trang chủ</a>
                <a href="phone.php" class="active"><i class="fas fa-mobile-alt"></i> Điện thoại</a>
                <a href="index.php#about"><i class="fas fa-info-circle"></i> Giới thiệu</a>
                <a href="index.php#contact"><i class="fas fa-envelope"></i> Liên hệ</a>
            </div>
            <div class="search">
                <form action="phone.php" method="GET">
                    <input type="text" name="search" placeholder="Tìm kiếm sản phẩm..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
            <div class="user-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="user-menu">
                        <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <div class="dropdown-menu">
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

    <!-- Filters and Products -->
    <section class="filters-container">
        <!-- Filters -->
        <div class="filters">
            <form action="phone.php" method="GET">
                <select name="category_id">
                    <option value="all">Tất cả hãng</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category['id']); ?>" <?php echo ($category_id == $category['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <select name="price_range">
                    <option value="all">Tất cả mức giá</option>
                    <option value="0-5000000" <?php echo ($price_range == '0-5000000') ? 'selected' : ''; ?>>Dưới 5 triệu</option>
                    <option value="5000000-10000000" <?php echo ($price_range == '5000000-10000000') ? 'selected' : ''; ?>>5 - 10 triệu</option>
                    <option value="10000000-20000000" <?php echo ($price_range == '10000000-20000000') ? 'selected' : ''; ?>>10 - 20 triệu</option>
                    <option value="20000000-50000000" <?php echo ($price_range == '20000000-50000000') ? 'selected' : ''; ?>>20 - 50 triệu</option>
                    <option value="50000000-100000000" <?php echo ($price_range == '50000000-100000000') ? 'selected' : ''; ?>>Trên 50 triệu</option>
                </select>
                <button type="submit">Lọc</button>
            </form>
        </div>

        <!-- Products -->
        <div class="product-grid">
            <?php if (empty($products)): ?>
                <div class="no-products">
                    <p>Không tìm thấy sản phẩm nào phù hợp.</p>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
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
            <?php endif; ?>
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