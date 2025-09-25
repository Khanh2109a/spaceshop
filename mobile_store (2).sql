-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th4 21, 2025 lúc 06:05 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `mobile_store`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL CHECK (`quantity` > 0),
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `color_id` int(11) NOT NULL,
  `storage_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Iphone', NULL),
(2, 'Samsung', NULL),
(3, 'xiaomi', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `colors`
--

CREATE TABLE `colors` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `colors`
--

INSERT INTO `colors` (`id`, `name`) VALUES
(1, 'Titan Đen'),
(2, 'Titan Xanh'),
(3, 'Titan Tự nhiên'),
(4, 'Titan Sa mạc'),
(5, 'Titan Trắng'),
(6, 'Đen'),
(7, 'Hồng'),
(8, 'Xanh dương'),
(9, 'Xanh lá'),
(10, 'Vàng'),
(11, 'Đỏ'),
(12, 'Trắng'),
(13, 'Tím'),
(14, 'Bạc'),
(15, 'Xám');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL CHECK (`total_price` >= 0),
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','completed','delivered','declined','canceled') NOT NULL DEFAULT 'pending',
  `customer_name` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_price`, `order_date`, `status`, `customer_name`, `phone`, `address`) VALUES
(84, 3, 4990000.00, '2025-04-21 15:41:38', '', '', '', ''),
(85, 3, 9980000.00, '2025-04-21 15:47:53', 'completed', '', '', ''),
(86, 3, 17990000.00, '2025-04-21 15:52:16', 'pending', '', '', ''),
(87, 3, 17990000.00, '2025-04-21 15:52:22', 'pending', '', '', ''),
(88, 3, 35980000.00, '2025-04-21 15:55:38', 'pending', 'abc ', '1234567891', '35356879'),
(89, 3, 3490000.00, '2025-04-21 15:56:37', 'completed', 'abc ', '1234567891', '35356879');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL CHECK (`quantity` > 0),
  `price` decimal(10,2) NOT NULL CHECK (`price` >= 0),
  `color_id` int(11) NOT NULL,
  `storage_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `quantity`, `price`, `color_id`, `storage_id`) VALUES
(96, 84, 22, 1, 4990000.00, 0, 0),
(97, 85, 22, 2, 4990000.00, 0, 0),
(98, 86, 17, 1, 17990000.00, 0, 0),
(99, 87, 17, 1, 17990000.00, 0, 0),
(100, 88, 17, 2, 17990000.00, 0, 0),
(101, 89, 23, 1, 3490000.00, 0, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_method` enum('cash','credit_card','paypal','bank_transfer') NOT NULL,
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `transaction_id` varchar(255) DEFAULT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_method`, `payment_status`, `transaction_id`, `payment_date`) VALUES
(24, 84, 'cash', 'paid', NULL, '2025-04-21 15:41:44'),
(25, 85, 'cash', 'paid', NULL, '2025-04-21 15:47:58'),
(26, 89, 'cash', 'paid', NULL, '2025-04-21 15:56:40');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `summary` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `category_id`, `created_at`, `summary`) VALUES
(1, 'iPhone 15 Pro Max', 'Màn hình: 6.7\" LTPO Super Retina XDR OLED, 120Hz, HDR10, Dolby Vision, 1290 x 2796 px.\r\n\r\nChip: Apple A17 Pro (3nm), CPU 6 nhân, GPU 6 nhân.\r\n\r\nRAM: 8GB LPDDR5X.\r\n\r\nBộ nhớ: 256GB / 512GB / 1TB (NVMe).\r\n\r\nCamera chính: 48MP (f/1.8) + 12MP tele 5x (f/2.8) + 12MP góc rộng (f/2.2), LiDAR.\r\n\r\nCamera trước: 12MP (f/1.9).\r\n\r\nPin: 4441mAh, sạc nhanh USB-C PD2.0, sạc không dây MagSafe 15W.\r\n\r\nKết nối: 5G, Wi-Fi 6E, Bluetooth 5.3, USB-C 3.2 Gen 2.\r\n\r\nChống nước/bụi: IP68.\r\n', 33990000.00, 'iphone_15_pro_max.jpg', 1, '2025-03-24 12:30:47', 'Mang trong mình chip A17 Bionic mạnh mẽ, iPhone 15 Pro Max không chỉ nổi bật với thiết kế khung titan bền bỉ mà còn gây ấn tượng nhờ cụm camera cải tiến vượt bậc. Máy còn có khả năng xử lý đồ họa và chơi game ở cấp độ chuyên nghiệp'),
(2, 'Samsung Galaxy S23 Ultra', 'Màn hình: 6.8\" Dynamic AMOLED 2X, QHD+, 120Hz, HDR10+.\r\n\r\nChipset: Snapdragon 8 Gen 2 for Galaxy (4nm).\r\n\r\nRAM & ROM: 8GB/12GB + 256GB/512GB/1TB (UFS 4.0).\r\n\r\nCamera: 200MP (chính) + 10MP (tele 10x) + 10MP (tele 3x) + 12MP (góc rộng), quay 8K.\r\n\r\nCamera trước: 12MP, quay 4K.\r\n\r\nPin: 5000mAh, sạc nhanh 45W, sạc không dây 10W.\r\n\r\nTính năng: Bút S Pen, IP68, loa AKG, Wi-Fi 6E, UWB.', 29990000.00, 's23_ultra.jpg', 2, '2025-03-24 12:30:47', 'Chiếc flagship này không chỉ sở hữu màn hình AMOLED 2X với tần số quét 120Hz mà còn tích hợp camera chính 200MP mạnh mẽ, giúp chụp ảnh rõ nét ngay cả trong điều kiện thiếu sáng. S Pen thông minh đi kèm là công cụ lý tưởng để ghi chú, vẽ vời hoặc sáng tạo'),
(3, 'Xiaomi 13 Pro', 'Màn hình: 6.73\" LTPO AMOLED, 2K+ (1440 x 3200), 120Hz, HDR10+, Dolby Vision.\r\n\r\nChipset: Snapdragon 8 Gen 2 (4nm).\r\n\r\nRAM & ROM: 8GB/12GB + 128GB/256GB/512GB (UFS 3.1/4.0).\r\n\r\nCamera: 50.3MP (chính, 1-inch, OIS) + 50MP (tele 3.2x) + 50MP (góc rộng), Leica tuning.\r\n\r\nCamera trước: 32MP.\r\n\r\nPin: 4820mAh, sạc nhanh 120W, sạc không dây 50W.\r\n\r\nTính năng: IP68, loa stereo, Wi-Fi 6E, IR Blaster.', 21990000.00, 'xiaomi_13_pro.jpg', 3, '2025-03-24 12:30:47', 'Đây là mẫu điện thoại hoàn hảo cho người yêu thích nhiếp ảnh, với hệ thống camera hợp tác cùng Leica mang lại những bức ảnh sắc nét và màu sắc tuyệt đẹp. Đồng thời, sạc nhanh 120W giúp bạn sẵn sàng sử dụng chỉ sau vài phút.'),
(4, 'iPhone 15', 'Màn hình: 6.1 inch Super Retina XDR OLED, 60Hz\r\n\r\nChipset: Apple A16 Bionic\r\n\r\nRAM & ROM: 6GB/128GB, 6GB/256GB, 6GB/512GB\r\n\r\nCamera: 48MP (chính) + 12MP (ultrawide), selfie 12MP\r\n\r\nPin & Sạc: 3349 mAh, sạc nhanh 20W, MagSafe 15W\r\n\r\nTính năng khác: Dynamic Island, cổng USB-C, chống nước IP68', 22990000.00, 'iphone15.jpg', 1, '2025-03-24 12:33:17', 'Được trang bị chip A16 Bionic, iPhone 15 mang lại sự ổn định và mượt mà trong mọi tác vụ. Thiết kế tối giản và thân thiện với người dùng khiến nó trở thành lựa chọn lý tưởng cho nhiều đối tượng'),
(5, 'iPhone 16 Pro Max', 'Màn hình: 6.9 inch Super Retina XDR OLED, 120Hz (ProMotion)\r\n\r\nChipset: Apple A18 Pro\r\n\r\nRAM & ROM: 8GB/256GB, 8GB/512GB, 8GB/1TB\r\n\r\nCamera: 48MP (chính) + 48MP (ultrawide) + 12MP (tele 5X), selfie 12MP\r\n\r\nPin & Sạc: 4500mAh, sạc nhanh 25W, MagSafe 15W\r\n\r\nTính năng khác: Action Button, khung Titanium, USB-C 3.2, chống nước IP68\r\n', 36990000.00, 'iphone16_pro_max.jpg', 1, '2025-03-24 12:33:17', 'Đột phá với màn hình ProMotion và khả năng chụp ảnh chuyên nghiệp, mẫu điện thoại này phù hợp với những người dùng đòi hỏi công nghệ tiên tiến nhất.'),
(6, 'iPhone 16E', 'Màn hình: 6.1 inch Super Retina XDR OLED, 60Hz\r\n\r\nChipset: Apple A17 Bionic\r\n\r\nRAM & ROM: 6GB/128GB, 6GB/256GB\r\n\r\nCamera: 48MP (chính) + 12MP (ultrawide), selfie 12MP\r\n\r\nPin & Sạc: 3349 mAh, sạc nhanh 20W, MagSafe 15W\r\n\r\nTính năng khác: Dynamic Island, USB-C, Face ID', 19990000.00, 'iphone16e.jpg', 1, '2025-03-24 12:33:17', 'Dành cho phân khúc tiết kiệm, iPhone 16E cung cấp hiệu năng ổn định và trải nghiệm iOS đáng tin cậy, trong khi vẫn giữ mức giá dễ tiếp cận.'),
(7, 'iPhone 16 Pro', 'Màn hình: 6.3 inch Super Retina XDR OLED, 120Hz (ProMotion)\r\n\r\nChipset: Apple A18 Pro\r\n\r\nRAM & ROM: 8GB/256GB, 8GB/512GB, 8GB/1TB\r\n\r\nCamera: 48MP (chính) + 48MP (ultrawide) + 12MP (tele 3X), selfie 12MP\r\n\r\nPin & Sạc: 4300mAh, sạc nhanh 25W, MagSafe 15W\r\n\r\nTính năng khác: Action Button, khung Titanium, USB-C 3.2, chống nước IP68\r\n', 31990000.00, 'iphone16_pro.jpg', 1, '2025-03-24 12:33:17', 'Với màn hình OLED sống động và nâng cấp hệ thống camera, iPhone 16 Pro tiếp tục khẳng định vị trí của mình trong phân khúc cao cấp.'),
(8, 'Samsung Galaxy Z Fold6', 'Màn hình: 7.6 inch Dynamic AMOLED 2X, 120Hz\r\n\r\nMàn hình phụ: 6.2 inch Dynamic AMOLED 2X, 120Hz\r\n\r\nChip: Snapdragon 8 Gen 3\r\n\r\nRAM & ROM: 12GB/256GB - 1TB\r\n\r\nCamera sau: 50MP (chính) + 12MP (siêu rộng) + 10MP (tele 3x)\r\n\r\nCamera trước: 10MP (màn hình ngoài) + 4MP (dưới màn hình)\r\n\r\nPin & Sạc: 4400mAh, sạc nhanh 25W\r\n\r\nTính năng: Hỗ trợ bút S Pen, chuẩn kháng nước IPX8', 49990000.00, 'samsung_z_fold6.jpg', 2, '2025-03-24 12:33:17', 'Là biểu tượng của công nghệ màn hình gập, Galaxy Z Fold6 mang lại sự linh hoạt đáng kinh ngạc, cho phép bạn tận dụng thiết bị như máy tính bảng khi cần thiết.'),
(9, 'Samsung Galaxy Z Flip6', 'Màn hình: 7.6 inch Dynamic AMOLED 2X, 120Hz\r\n\r\nMàn hình phụ: 6.2 inch Dynamic AMOLED 2X, 120Hz\r\n\r\nChip: Snapdragon 8 Gen 3\r\n\r\nRAM & ROM: 12GB/256GB - 1TB\r\n\r\nCamera sau: 50MP (chính) + 12MP (siêu rộng) + 10MP (tele 3x)\r\n\r\nCamera trước: 10MP (màn hình ngoài) + 4MP (dưới màn hình)\r\n\r\nPin & Sạc: 4400mAh, sạc nhanh 25W\r\n\r\nTính năng: Hỗ trợ bút S Pen, chuẩn kháng nước IPX8', 29990000.00, 'samsung_z_flip6.jpg', 2, '2025-03-24 12:33:17', 'Mẫu máy này là sự kết hợp hoàn hảo giữa thiết kế nhỏ gọn, phong cách thời trang và khả năng xử lý mạnh mẽ, hướng đến người dùng thích sự sáng tạo và khác biệt'),
(10, 'Samsung Galaxy S25 Ultra', 'Màn hình: 6.8 inch Dynamic AMOLED 2X, 144Hz\r\n\r\nChip: Snapdragon 8 Gen 3 for Galaxy\r\n\r\nRAM & ROM: 12GB/256GB - 1TB\r\n\r\nCamera sau: 200MP (chính) + 50MP (zoom 5x) + 10MP (zoom 3x) + 12MP (siêu rộng)\r\n\r\nCamera trước: 12MP\r\n\r\nPin & Sạc: 5000mAh, sạc nhanh 45W\r\n\r\nTính năng: Bút S Pen, chuẩn chống nước IP68', 37990000.00, 'samsung_s25_ultra.jpg', 2, '2025-03-24 12:33:17', 'Với công nghệ pin tiên tiến, hệ thống camera zoom xa và hiệu suất vượt trội, Galaxy S25 Ultra là lựa chọn hàng đầu cho những ai tìm kiếm một thiết bị hoàn hảo trong mọi khía cạnh'),
(11, 'Samsung A25', 'Màn hình: 6.5 inch Super AMOLED, 120Hz\r\n\r\nChip: Exynos 1280\r\n\r\nRAM & ROM: 6GB/128GB - 8GB/256GB\r\n\r\nCamera sau: 50MP (chính) + 8MP (siêu rộng) + 2MP (macro)\r\n\r\nCamera trước: 13MP\r\n\r\nPin & Sạc: 5000mAh, sạc nhanh 25W\r\n\r\nTính năng: Cảm biến vân tay cạnh bên', 8990000.00, 'samsung_a25.jpg', 2, '2025-03-24 12:33:17', 'Một sự lựa chọn hợp lý với camera sắc nét, hiệu năng ổn định và thiết kế hiện đại, phù hợp với đa dạng nhu cầu sử dụng hàng ngày'),
(12, 'Xiaomi 15 5G', 'Màn hình: 6.36 inch AMOLED 1.5K, 120Hz\r\n\r\nChip: Snapdragon 8 Gen 3\r\n\r\nRAM & ROM: 12GB/256GB - 16GB/1TB\r\n\r\nCamera sau: 50MP (chính) + 50MP (tele 3x) + 50MP (siêu rộng)\r\n\r\nCamera trước: 32MP\r\n\r\nPin & Sạc: 5000mAh, sạc nhanh 120W\r\n\r\nTính năng: Hợp tác Leica, chống nước IP68\r\n', 10990000.00, 'xiaomi_15g.jpg', 3, '2025-03-24 12:33:17', 'Với khả năng kết nối 5G tốc độ cao, màn hình AMOLED sống động, chiếc điện thoại này mang lại trải nghiệm công nghệ tiên tiến trong một mức giá hợp lý.'),
(13, 'Xiaomi Redmi Note 13 Pro', 'Màn hình: 6.67 inch AMOLED, 120Hz\r\n\r\nChip: Snapdragon 7s Gen 2\r\n\r\nRAM & ROM: 8GB/128GB - 12GB/512GB\r\n\r\nCamera sau: 200MP (chính) + 8MP (siêu rộng) + 2MP (macro)\r\n\r\nCamera trước: 16MP\r\n\r\nPin & Sạc: 5100mAh, sạc nhanh 67W\r\n\r\nTính năng: Kính cường lực Gorilla Glass Victus', 12990000.00, 'xiaomi_redmi_note_13pro.jpg', 3, '2025-03-24 12:33:17', 'Thiết bị nổi bật với hệ thống camera chất lượng, sạc nhanh và màn hình lớn, đáp ứng tốt nhu cầu giải trí và làm việc'),
(14, 'Samsung S24 Ultra', 'Màn hình: Dynamic AMOLED 2X, 6.8 inch, Quad HD+, 120Hz, sáng tối đa 2600 nits.\r\nCamera: 200MP (chính), 12MP (siêu rộng), 10MP & 50MP (tele), 12MP (trước).\r\nChip xử lý: Snapdragon 8 Gen 3 (4nm).\r\nRAM/Bộ nhớ: 12GB RAM, từ 256GB đến 1TB.\r\nPin: 5000mAh, sạc nhanh 45W, không dây 15W.\r\nThiết kế: Khung viền titan, IP68.\r\nHệ điều hành: Android 14, One UI 6.1.', 23990000.00, 'samsung_s24_ultra.jpg', 2, '2025-04-02 13:06:21', 'Đẳng cấp flagship với camera zoom xa, công nghệ màn hình vượt trội và hiệu năng mạnh mẽ, đây là mẫu máy không thể bỏ qua cho những ai yêu thích sự sang trọng và đỉnh cao'),
(15, 'Samsung Galaxy M55', 'Màn hình: Super AMOLED+, kích thước 6.7 inch, độ phân giải Full HD+, tần số quét 120Hz.\r\nCamera: Camera chính 50MP (hỗ trợ chống rung quang học OIS), cùng các tính năng chụp ảnh thông minh.\r\nChip xử lý: Qualcomm Snapdragon 7 Gen 1, mang lại hiệu suất mạnh mẽ.\r\nRAM và bộ nhớ: RAM 8GB hoặc 12GB, bộ nhớ trong 256GB.\r\n', 8990000.00, 'samsung_galaxy_m55.jpg', 2, '2025-04-02 13:06:21', 'Lựa chọn đáng tin cậy với dung lượng pin lớn, màn hình sắc nét và hiệu năng ổn định, rất phù hợp với người dùng thường xuyên di chuyển'),
(16, 'Samsung Galaxy A06', 'Màn hình: PLS LCD, kích thước 6.7 inch, độ phân giải HD+.\r\nCamera: Camera chính 50MP, camera phụ 2MP, hỗ trợ AI để cải thiện chất lượng ảnh.\r\nChip xử lý: MediaTek Helio G85, mang lại hiệu năng ổn định.\r\nRAM và bộ nhớ: RAM 4GB hoặc 6GB, bộ nhớ trong 64GB hoặc 128GB.\r\nPin: Dung lượng 5000mAh, hỗ trợ sạc nhanh 25W.', 2799000.00, 'samsung_galaxy_a06.jpg', 2, '2025-04-02 13:06:21', 'Được thiết kế cho phân khúc giá rẻ, Galaxy A06 vẫn mang đến trải nghiệm ổn định và hiệu quả, đáp ứng nhu cầu cơ bản hàng ngày'),
(17, 'iPhone 14', 'Màn hình: Super Retina XDR OLED, kích thước 6.1 inch, độ phân giải 1170 x 2532 pixels.\r\nChip xử lý: Apple A15 Bionic, mang lại hiệu năng mạnh mẽ.\r\nCamera: Camera kép 12MP (chính và siêu rộng), hỗ trợ quay video 4K, chế độ Cinematic.\r\nPin: Thời lượng pin cải thiện, hỗ trợ sạc nhanh 20W và sạc không dây MagSafe.\r\nHệ điều hành: iOS 16 (có thể nâng cấp lên các phiên bản mới hơn).\r\n', 17990000.00, 'iphone14.jpg', 1, '2025-04-02 13:07:26', 'Với thiết kế thanh lịch và chip A15 Bionic, mẫu điện thoại này mang lại trải nghiệm iOS mượt mà cùng hệ thống camera chất lượng'),
(18, 'iPhone 15 Plus', 'Màn hình: Super Retina XDR OLED, kích thước 6.7 inch, độ phân giải 2796 x 1290 pixels, hỗ trợ Dynamic Island.\r\nChip xử lý: Apple A16 Bionic, mang lại hiệu năng vượt trội.\r\nCamera: Camera chính 48MP (hỗ trợ tele 2x), camera siêu rộng 12MP, quay video 4K Dolby Vision.\r\nPin: Thời lượng pin dài, hỗ trợ sạc nhanh qua cổng USB-C.\r\n', 22990000.00, 'iphone15plus.jpg', 1, '2025-04-02 13:07:26', 'Kích thước màn hình lớn hơn giúp tăng trải nghiệm giải trí, trong khi hiệu năng vẫn mượt mà nhờ chip A16 Bionic'),
(19, 'iPhone 14 Pro Max', 'Màn hình: Super Retina XDR OLED, kích thước 6.7 inch, hỗ trợ Dynamic Island và Always-On Display.\r\nChip xử lý: Apple A16 Bionic, mang lại hiệu năng mạnh mẽ và tiết kiệm năng lượng.\r\nCamera: Camera chính 48MP, camera siêu rộng 12MP, camera tele 12MP (zoom quang 3x), hỗ trợ quay video 4K Dolby \r\nPin: Thời lượng pin dài, hỗ trợ sạc nhanh 20W và sạc không dây MagSafe.', 27990000.00, 'iphone14promax.jpg', 1, '2025-04-02 13:07:26', 'Cụm camera tiên tiến với khả năng chụp ảnh chuyên nghiệp và màn hình ProMotion 120Hz, đây là chiếc điện thoại lý tưởng cho người yêu thích công nghệ'),
(20, 'Xiaomi 14T', 'Màn hình: AMOLED 6.67 inch, độ phân giải 1.5K, tần số quét 144Hz.\r\nChip xử lý: MediaTek Dimensity 8300 Ultra\r\nCamera: Camera chính 50MP (Sony IMX906, chống rung quang học OIS), camera tele Leica 50mm, camera góc siêu rộng Leica 15mm.\r\nRAM và bộ nhớ: RAM 12GB, bộ nhớ trong 512GB.\r\nPin: Dung lượng 5000mAh, hỗ trợ sạc nhanh 67W.\r\n', 12590000.00, 'xiaomi_14t.jpg', 3, '2025-04-02 13:48:43', 'Một mẫu máy dành cho người đam mê công nghệ với hiệu năng mạnh mẽ, thiết kế tinh tế và camera chụp ảnh chi tiết'),
(21, 'Xiaomi 15 Ultra', 'Màn hình: LTPO AMOLED 6.73 inch, 2K, 120Hz, sáng 3200 nits.\r\nChip xử lý: Snapdragon 8 Elite (3nm).\r\nCamera: 50MP (Leica 1 inch), 200MP (tele 4.3x), 50MP (tele 3x), 50MP (siêu rộng).\r\nPin: 5410mAh, sạc nhanh 90W, không dây 80W.', 31990000.00, 'xiaomi_15_ultra.jpg', 3, '2025-04-02 13:48:43', 'Siêu phẩm với khả năng zoom camera ấn tượng, công nghệ sạc nhanh và thiết kế cao cấp, phù hợp với người dùng chuyên nghiệp'),
(22, 'Xiaomi Redmi Note 14', 'Màn hình: AMOLED 6.67 inch, độ phân giải Full HD+, tần số quét 120Hz.\r\nChip xử lý: MediaTek Helio G99-Ultra (6nm), hiệu năng ổn định.\r\nCamera: Camera chính 108MP (AI, chống rung OIS), camera góc siêu rộng 8MP, camera cận cảnh 2MP.\r\nPin: Dung lượng 5110mAh, hỗ trợ sạc nhanh 45W.', 4990000.00, 'xiaomi_redmi_note_14.jpg', 3, '2025-04-02 13:48:43', 'Thiết bị cung cấp khả năng sử dụng toàn diện với màn hình lớn, hiệu năng ổn định và mức giá phải chăng'),
(23, 'Xiaomi Poco M6', 'Màn hình: AMOLED 6.79 inch, Full HD+, tần số quét 90Hz.\r\nChip xử lý: MediaTek Helio G91-Ultra, hiệu năng ổn định\r\nCamera: Camera chính 108MP, camera trước 13MP, hỗ trợ quay video 1080p.\r\nPin: 5030mAh, hỗ trợ sạc nhanh 33W.\r\n', 3490000.00, 'xiaomi_poco_m6.jpg', 3, '2025-04-02 13:48:43', 'Xiaomi Poco M6 là một chiếc điện thoại tầm trung nổi bật với màn hình FHD+ tần số quét 90Hz, đem lại trải nghiệm hiển thị mượt mà và sắc nét. Máy được trang bị chip Helio G91-Ultra, kết hợp RAM lớn, tối ưu hiệu năng cho cả chơi game và đa nhiệm.'),
(24, 'Xiaomi Redmi Note 13', 'Màn hình: AMOLED 6.67 inch, Full HD+, tần số quét 120Hz.\r\nChip xử lý: Snapdragon 685, hiệu năng ổn định.\r\nCamera: Camera chính 108MP, camera phụ 2MP (độ sâu), camera trước 16MP.\r\nPin: 5000mAh, hỗ trợ sạc nhanh 33W.', 3990000.00, 'xiaomi_redmi_note_13.jpg', 3, '2025-04-02 13:48:43', 'Mẫu điện thoại phổ thông với giá thành hợp lý, pin dung lượng cao và camera đáng tin cậy');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_colors`
--

CREATE TABLE `product_colors` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `color_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product_colors`
--

INSERT INTO `product_colors` (`id`, `product_id`, `color_id`) VALUES
(1, 5, 1),
(2, 5, 3),
(3, 5, 5),
(4, 5, 4),
(5, 1, 1),
(6, 1, 3),
(7, 1, 2),
(8, 1, 5),
(9, 4, 6),
(10, 4, 7),
(11, 4, 8),
(12, 4, 9),
(13, 4, 10),
(14, 6, 6),
(15, 6, 12),
(16, 7, 1),
(17, 7, 3),
(18, 7, 5),
(19, 7, 4),
(20, 17, 6),
(21, 17, 12),
(22, 17, 8),
(23, 17, 11),
(24, 17, 13),
(25, 17, 10),
(26, 18, 9),
(27, 18, 8),
(28, 18, 6),
(29, 18, 7),
(30, 18, 10),
(31, 19, 13),
(32, 19, 10),
(33, 19, 6),
(34, 19, 14),
(65, 2, 6),
(66, 2, 8),
(67, 2, 11),
(68, 2, 15),
(69, 2, 13),
(70, 8, 12),
(71, 8, 8),
(72, 8, 7),
(73, 8, 15),
(74, 8, 6),
(75, 9, 6),
(76, 9, 15),
(77, 9, 9),
(78, 9, 10),
(79, 9, 8),
(80, 10, 12),
(81, 10, 6),
(82, 10, 15),
(83, 10, 8),
(84, 11, 6),
(85, 11, 10),
(86, 11, 8),
(87, 14, 10),
(88, 14, 15),
(89, 14, 13),
(90, 14, 6),
(91, 15, 9),
(92, 15, 6),
(93, 16, 6),
(94, 16, 9),
(95, 16, 8),
(96, 3, 12),
(97, 3, 6),
(98, 12, 6),
(99, 12, 12),
(100, 12, 9),
(101, 13, 13),
(102, 13, 6),
(103, 13, 9),
(104, 20, 15),
(105, 20, 6),
(106, 21, 6),
(107, 21, 14),
(108, 22, 9),
(109, 22, 6),
(110, 22, 13),
(111, 23, 6),
(112, 23, 13),
(113, 23, 14),
(114, 24, 6),
(115, 24, 9),
(116, 24, 10);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_inventory`
--

CREATE TABLE `product_inventory` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `color_id` int(11) NOT NULL,
  `storage_id` int(11) NOT NULL,
  `stock` int(11) NOT NULL CHECK (`stock` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product_inventory`
--

INSERT INTO `product_inventory` (`id`, `product_id`, `color_id`, `storage_id`, `stock`) VALUES
(13, 2, 6, 2, 30),
(14, 2, 6, 3, 20),
(15, 2, 8, 2, 25),
(16, 2, 8, 3, 15),
(17, 2, 11, 2, 30),
(18, 2, 11, 3, 20),
(19, 2, 13, 2, 25),
(20, 2, 13, 3, 15),
(21, 2, 15, 2, 25),
(22, 2, 15, 3, 15),
(23, 3, 12, 2, 40),
(24, 3, 6, 2, 35),
(25, 4, 6, 1, 50),
(26, 4, 6, 2, 40),
(27, 4, 7, 1, 45),
(28, 4, 7, 2, 35),
(29, 4, 8, 1, 50),
(30, 4, 8, 2, 40),
(31, 4, 9, 1, 45),
(32, 4, 9, 2, 35),
(33, 4, 10, 1, 45),
(34, 4, 10, 2, 35),
(35, 5, 1, 2, 20),
(36, 5, 1, 3, 15),
(37, 5, 1, 4, 10),
(38, 5, 3, 2, 25),
(39, 5, 3, 3, 20),
(40, 5, 3, 4, 5),
(41, 5, 4, 2, 20),
(42, 5, 4, 3, 15),
(43, 5, 4, 4, 10),
(44, 5, 3, 2, 25),
(45, 5, 3, 3, 20),
(46, 5, 3, 4, 5),
(47, 6, 6, 1, 20),
(48, 6, 6, 2, 15),
(49, 6, 6, 3, 10),
(50, 6, 12, 1, 20),
(51, 6, 12, 2, 15),
(52, 6, 12, 3, 10),
(53, 7, 1, 1, 20),
(54, 7, 1, 2, 20),
(55, 7, 1, 3, 15),
(56, 7, 1, 4, 10),
(57, 7, 4, 1, 20),
(58, 7, 4, 2, 25),
(59, 7, 4, 3, 20),
(60, 7, 4, 4, 5),
(61, 7, 3, 1, 20),
(62, 7, 3, 2, 15),
(63, 7, 3, 3, 10),
(64, 7, 3, 4, 5),
(65, 7, 5, 1, 20),
(66, 7, 5, 2, 20),
(67, 7, 5, 3, 15),
(68, 7, 5, 4, 5),
(69, 8, 12, 2, 30),
(70, 8, 12, 3, 20),
(71, 8, 12, 4, 10),
(72, 8, 8, 2, 25),
(73, 8, 8, 3, 15),
(74, 8, 8, 4, 5),
(75, 8, 6, 2, 30),
(76, 8, 6, 3, 20),
(77, 8, 6, 4, 10),
(78, 8, 7, 2, 25),
(79, 8, 7, 3, 15),
(80, 8, 7, 4, 5),
(81, 8, 15, 2, 25),
(82, 8, 15, 3, 15),
(83, 8, 15, 4, 5),
(84, 9, 6, 2, 29),
(85, 9, 6, 3, 14),
(86, 9, 8, 2, 27),
(87, 9, 8, 3, 11),
(88, 9, 9, 2, 28),
(89, 9, 9, 3, 21),
(90, 9, 10, 2, 14),
(91, 9, 10, 3, 11),
(92, 9, 15, 2, 10),
(93, 9, 15, 3, 30),
(94, 10, 6, 2, 15),
(95, 10, 6, 3, 14),
(96, 10, 6, 4, 25),
(97, 10, 8, 2, 30),
(98, 10, 8, 3, 18),
(99, 10, 8, 4, 17),
(100, 10, 12, 2, 15),
(101, 10, 12, 3, 27),
(102, 10, 12, 4, 22),
(103, 10, 15, 2, 22),
(104, 10, 15, 3, 30),
(105, 10, 15, 4, 23),
(106, 11, 6, 1, 11),
(107, 11, 8, 1, 18),
(108, 11, 10, 1, 20),
(109, 12, 6, 2, 30),
(110, 12, 9, 2, 19),
(111, 12, 12, 2, 25),
(112, 13, 6, 1, 22),
(113, 13, 6, 2, 13),
(114, 13, 6, 3, 18),
(115, 13, 9, 1, 14),
(116, 13, 9, 2, 13),
(117, 13, 9, 3, 30),
(118, 13, 13, 1, 24),
(119, 13, 13, 2, 21),
(120, 13, 13, 3, 19),
(121, 14, 6, 2, 17),
(122, 14, 6, 3, 30),
(123, 14, 6, 4, 29),
(124, 14, 10, 2, 29),
(125, 14, 10, 3, 19),
(126, 14, 10, 4, 28),
(127, 14, 13, 2, 14),
(128, 14, 13, 3, 18),
(129, 14, 13, 4, 29),
(130, 14, 15, 2, 15),
(131, 14, 15, 3, 21),
(132, 14, 15, 4, 14),
(133, 15, 6, 2, 21),
(134, 15, 9, 2, 23),
(135, 16, 6, 1, 21),
(136, 16, 8, 1, 15),
(137, 16, 9, 1, 10),
(138, 17, 6, 1, 21),
(139, 17, 6, 2, 18),
(140, 17, 8, 1, 30),
(141, 17, 8, 2, 18),
(142, 17, 10, 1, 11),
(143, 17, 10, 2, 19),
(144, 17, 11, 1, 50),
(145, 17, 11, 2, 30),
(146, 17, 12, 1, 60),
(147, 17, 12, 2, 29),
(148, 17, 13, 1, 30),
(149, 17, 13, 2, 34),
(150, 18, 6, 1, 50),
(151, 18, 6, 2, 33),
(152, 18, 7, 1, 19),
(153, 18, 7, 2, 19),
(154, 18, 8, 1, 45),
(155, 18, 8, 2, 26),
(156, 18, 9, 1, 34),
(157, 18, 9, 2, 23),
(158, 18, 10, 1, 68),
(159, 18, 10, 2, 24),
(160, 19, 6, 1, 30),
(161, 19, 6, 2, 20),
(162, 19, 6, 3, 7),
(163, 19, 6, 4, 16),
(164, 19, 10, 1, 22),
(165, 19, 10, 2, 19),
(166, 19, 10, 3, 17),
(167, 19, 10, 4, 18),
(168, 19, 13, 1, 29),
(169, 19, 13, 2, 46),
(170, 19, 13, 3, 20),
(171, 19, 13, 4, 15),
(172, 19, 14, 1, 32),
(173, 19, 14, 2, 29),
(174, 19, 14, 3, 12),
(175, 19, 14, 4, 12),
(176, 20, 6, 3, 12),
(177, 20, 15, 3, 22),
(178, 21, 6, 3, 28),
(179, 21, 14, 3, 10),
(180, 22, 6, 1, 17),
(181, 22, 6, 2, 14),
(182, 22, 9, 1, 23),
(183, 22, 9, 2, 24),
(184, 22, 13, 1, 37),
(185, 22, 13, 2, 18),
(186, 23, 6, 1, 32),
(187, 23, 6, 2, 21),
(188, 23, 13, 1, 13),
(189, 23, 13, 2, 11),
(190, 23, 14, 1, 23),
(191, 23, 14, 2, 20),
(192, 24, 6, 1, 50),
(193, 24, 6, 2, 33),
(194, 24, 9, 1, 20),
(195, 24, 9, 2, 13),
(196, 24, 10, 1, 10),
(197, 24, 10, 2, 13),
(199, 6, 6, 2, 45),
(212, 1, 1, 2, 20),
(213, 1, 2, 2, 25),
(214, 1, 3, 2, 15),
(215, 1, 5, 2, 20),
(216, 1, 1, 3, 30),
(217, 1, 2, 3, 20),
(218, 1, 3, 3, 10),
(219, 1, 5, 3, 15),
(220, 1, 1, 4, 10),
(221, 1, 2, 4, 43),
(222, 1, 3, 4, 74),
(223, 1, 5, 4, 68);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_storage`
--

CREATE TABLE `product_storage` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `storage_id` int(11) NOT NULL,
  `price_increment` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product_storage`
--

INSERT INTO `product_storage` (`id`, `product_id`, `storage_id`, `price_increment`) VALUES
(1, 5, 2, 0.00),
(2, 5, 3, 2000000.00),
(3, 5, 4, 4000000.00),
(4, 1, 2, 0.00),
(5, 1, 3, 2000000.00),
(6, 1, 4, 4000000.00),
(7, 4, 1, 0.00),
(8, 4, 2, 0.00),
(9, 6, 1, 0.00),
(10, 6, 2, 0.00),
(11, 6, 3, 2000000.00),
(12, 7, 1, 0.00),
(13, 7, 2, 0.00),
(14, 7, 3, 2000000.00),
(15, 7, 4, 4000000.00),
(16, 17, 1, 0.00),
(17, 17, 2, 0.00),
(18, 18, 1, 0.00),
(19, 18, 2, 0.00),
(20, 19, 1, 0.00),
(21, 19, 2, 0.00),
(22, 19, 3, 2000000.00),
(23, 19, 4, 4000000.00),
(24, 2, 2, 0.00),
(25, 2, 3, 2000000.00),
(26, 8, 2, 0.00),
(27, 8, 3, 2000000.00),
(28, 8, 4, 4000000.00),
(29, 9, 2, 0.00),
(30, 9, 3, 2000000.00),
(31, 10, 2, 0.00),
(32, 10, 3, 2000000.00),
(33, 10, 4, 4000000.00),
(34, 11, 1, 0.00),
(35, 14, 2, 0.00),
(36, 14, 3, 2000000.00),
(37, 14, 4, 4000000.00),
(38, 15, 2, 0.00),
(39, 16, 1, 0.00),
(40, 3, 2, 0.00),
(41, 12, 2, 0.00),
(42, 13, 1, 0.00),
(43, 13, 2, 0.00),
(44, 13, 3, 2000000.00),
(45, 20, 3, 2000000.00),
(46, 21, 3, 2000000.00),
(47, 22, 1, 0.00),
(48, 22, 2, 0.00),
(49, 23, 1, 0.00),
(50, 23, 2, 0.00),
(51, 24, 1, 0.00),
(52, 24, 2, 0.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `review_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `storage`
--

CREATE TABLE `storage` (
  `id` int(11) NOT NULL,
  `size` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `storage`
--

INSERT INTO `storage` (`id`, `size`) VALUES
(1, '128GB'),
(2, '256GB'),
(3, '512GB'),
(4, '1TB');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'hihihi', '1234@gmail.com', '$2y$10$SHy9ECcFs6sVi/kdk1Fx7en8loWY64w7DBVC1yN31mDAWV1EOJ/YW', 'user', '2025-04-11 07:19:46'),
(2, 'pimngu', 'pimngu@gmail.com', '$2y$10$Jb5SL1lZYXTlRoZvXX/xWeSoEwYEsvmYXFKyF/Z4/5TUG33Vf2ow.', 'user', '2025-04-18 06:49:46'),
(3, 'admin', 'admin@gmail.com', 'admin@gmail.com', 'admin', '2025-04-18 08:21:14');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_user_fk` (`user_id`),
  ADD KEY `cart_product_fk` (`product_id`),
  ADD KEY `cart_color_fk` (`color_id`),
  ADD KEY `cart_storage_fk` (`storage_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Chỉ mục cho bảng `colors`
--
ALTER TABLE `colors`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `fk_order_details_color` (`color_id`),
  ADD KEY `fk_order_details_storage` (`storage_id`);

--
-- Chỉ mục cho bảng `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaction_id` (`transaction_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Chỉ mục cho bảng `product_colors`
--
ALTER TABLE `product_colors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_colors_product_fk` (`product_id`),
  ADD KEY `product_colors_color_fk` (`color_id`);

--
-- Chỉ mục cho bảng `product_inventory`
--
ALTER TABLE `product_inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `color_id` (`color_id`),
  ADD KEY `storage_id` (`storage_id`);

--
-- Chỉ mục cho bảng `product_storage`
--
ALTER TABLE `product_storage`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_storage_product_fk` (`product_id`),
  ADD KEY `product_storage_storage_fk` (`storage_id`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `storage`
--
ALTER TABLE `storage`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `colors`
--
ALTER TABLE `colors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT cho bảng `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT cho bảng `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT cho bảng `product_colors`
--
ALTER TABLE `product_colors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT cho bảng `product_inventory`
--
ALTER TABLE `product_inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=224;

--
-- AUTO_INCREMENT cho bảng `product_storage`
--
ALTER TABLE `product_storage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `storage`
--
ALTER TABLE `storage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_color_fk` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_storage_fk` FOREIGN KEY (`storage_id`) REFERENCES `storage` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `product_colors`
--
ALTER TABLE `product_colors`
  ADD CONSTRAINT `product_colors_color_fk` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_colors_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `product_inventory`
--
ALTER TABLE `product_inventory`
  ADD CONSTRAINT `product_inventory_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_inventory_ibfk_2` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_inventory_ibfk_3` FOREIGN KEY (`storage_id`) REFERENCES `storage` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `product_storage`
--
ALTER TABLE `product_storage`
  ADD CONSTRAINT `product_storage_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_storage_storage_fk` FOREIGN KEY (`storage_id`) REFERENCES `storage` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
