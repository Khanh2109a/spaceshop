<?php
session_start();
require_once 'config/database.php';

// Get product ID from URL
$product_id = $_GET['id'] ?? 0;

// Fetch product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
}

// Fetch cart count
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_count = $stmt->fetchColumn();
}

// Fetch storage options for the product
$stmt = $pdo->prepare("
    SELECT s.id, s.size, ps.price_increment 
    FROM product_storage ps
    JOIN storage s ON ps.storage_id = s.id
    WHERE ps.product_id = ?
");
$stmt->execute([$product_id]);
$product_storage = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch color options for the product
$stmt = $pdo->prepare("
    SELECT c.id, c.name 
    FROM product_colors pc
    JOIN colors c ON pc.color_id = c.id
    WHERE pc.product_id = ?
");
$stmt->execute([$product_id]);
$product_colors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch inventory data for the product
$selected_color_id = $product_colors[0]['id'] ?? 0; // Default to the first color
$selected_storage_id = $product_storage[0]['id'] ?? 0; // Default to the first storage

$stmt = $pdo->prepare("
    SELECT stock 
    FROM product_inventory 
    WHERE product_id = ? AND color_id = ? AND storage_id = ?
");
$stmt->execute([$product_id, $selected_color_id, $selected_storage_id]);
$product_inventory = $stmt->fetch(PDO::FETCH_ASSOC);
$quantity = $product_inventory['stock'] ?? 0; // Nếu không có dữ liệu, đặt mặc định là 0

// Calculate base price
$base_price = $product['price'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Chi tiết sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .product-image {
            max-width: 100%;
            height: 300px;
            object-fit: contain;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .summary {
            font-size: 14px;
            color: #555;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
            margin-top: 20px;
        }
        .description {
            font-size: 14px;
            color: #333;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
            margin-bottom: 20px;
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
                <form action="phone.php" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Tìm kiếm sản phẩm..." required>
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

    <div class="container mt-4">
        <div class="row">
            <!-- Tên sản phẩm -->
             <h1 class="mt-3"><?php echo htmlspecialchars($product['name']); ?></h1>
            <!-- Hình ảnh sản phẩm -->
            <div class="col-md-6">
                <img src="images/<?php echo htmlspecialchars($product['image']); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                     class="product-image">
                <!-- Summary -->
                <div class="summary">
                    <strong>Tóm tắt:</strong>
                    <p style="margin-top: 10px;"><?php echo htmlspecialchars($product['summary']); ?></p>
                </div>
            </div>

            <!-- Thông tin sản phẩm -->
            <div class="col-md-6">
                <!-- Description -->
                <div class="description">
                    <strong>Mô tả:</strong>
                    <table class="table table-bordered" style="margin-top: 10px;">
                        <tbody>
                            <?php
                            $specs = explode("\r\n", $product['description']);
                            foreach ($specs as $spec) {
                                echo "<tr><td>" . htmlspecialchars($spec) . "</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <form id="product-form">
                    <div class="mb-3">
                       <label for="storage" class="form-label">Chọn dung lượng bộ nhớ:</label>
                       <select id="storage" class="form-select" name="storage_id" onchange="updateStock()">
                          <?php foreach ($product_storage as $storage): ?>
                             <option value="<?php echo $storage['id']; ?>" data-price-increase="<?php echo $storage['price_increment']; ?>">
                                <?php echo htmlspecialchars($storage['size']); ?>
                             </option>
                          <?php endforeach; ?>
                       </select>
                    </div>

                    <div class="mb-3">
                        <label for="color" class="form-label">Chọn màu sắc:</label>
                        <select id="color" class="form-select" name="color_id" onchange="updateStock()">
                            <?php foreach ($product_colors as $color): ?>
                                <option value="<?php echo $color['id']; ?>">
                                    <?php echo htmlspecialchars($color['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Số lượng còn lại:</label>
                        <input type="text" id="quantity" class="form-control" value="<?php echo $quantity; ?>" readonly>
                    </div>

                    <!-- Giá tiền -->
                    <h4 class="mt-3">Giá: <span id="base-price"><?php echo number_format($base_price, 0, ',', '.') . ' ₫'; ?></span></h4>
                    <h5>Tổng giá: <span id="total-price"><?php echo number_format($base_price, 0, ',', '.') . ' ₫'; ?></span></h5>

                    <button type="button" class="btn btn-primary mt-3" onclick="addToCart(<?php echo $product_id; ?>)">Đặt hàng</button>
                </form>
            </div>
        </div>
    </div>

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

    <script>
        function updateStock() {
            const storage = document.getElementById('storage').value;
            const color = document.getElementById('color').value;

            fetch(`get_stock.php?product_id=<?php echo $product_id; ?>&storage_id=${storage}&color_id=${color}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('quantity').value = data.stock || 0;
                })
                .catch(error => console.error('Error:', error));
        }

        function addToCart(productId) {
            const storage = document.getElementById('storage').value;
            const color = document.getElementById('color').value;
            const quantity = 1; // Số lượng mặc định là 1

            fetch('cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `action=add&product_id=${productId}&quantity=${quantity}&storage_id=${storage}&color_id=${color}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Sản phẩm đã được thêm vào giỏ hàng!');
                    window.location.href = 'cart.php'; // Chuyển hướng đến trang giỏ hàng
                } else {
                    alert(data.error || 'Có lỗi xảy ra khi thêm sản phẩm vào giỏ hàng.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Có lỗi xảy ra khi thêm sản phẩm vào giỏ hàng.');
            });
        }

        function updateStock() {
        const storageSelect = document.getElementById('storage');
        const color = document.getElementById('color').value;

        // Lấy giá trị price_increment từ option được chọn
        const selectedOption = storageSelect.options[storageSelect.selectedIndex];
        const priceIncrement = parseFloat(selectedOption.getAttribute('data-price-increase')) || 0;

        // Tính toán giá mới
        const basePrice = <?php echo $base_price; ?>;
        const totalPrice = basePrice + priceIncrement;

        // Cập nhật giá hiển thị
        document.getElementById('base-price').innerText = totalPrice.toLocaleString('vi-VN') + ' ₫';
        document.getElementById('total-price').innerText = totalPrice.toLocaleString('vi-VN') + ' ₫';

        // Gửi yêu cầu để lấy số lượng tồn kho
        fetch(`get_stock.php?product_id=<?php echo $product_id; ?>&storage_id=${storageSelect.value}&color_id=${color}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('quantity').value = data.stock || 0;
            })
            .catch(error => console.error('Error:', error));
    }


    </script>
</body>
</html>