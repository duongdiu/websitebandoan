-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th3 31, 2025 lúc 05:38 PM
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
-- Cơ sở dữ liệu: `food_ordering`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `content`, `image`, `created_at`) VALUES
(1, 'Cách làm gà rán giòn rụm', 'Hướng dẫn chi tiết cách làm gà rán giòn như KFC.', '1742309799_ga_ran_gion.jpg', '2025-03-18 14:56:39');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `food_id`, `quantity`, `created_at`) VALUES
(36, 101, 70, 1, '2025-03-12 07:04:38'),
(37, 101, 6, 1, '2025-03-13 15:06:52'),
(38, 101, 8, 1, '2025-03-13 15:06:55'),
(61, 2, 71, 4, '2025-03-26 15:51:30');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `category_slug` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `created_at`, `category_slug`) VALUES
(1, 'Gà', '0000-00-00 00:00:00', 'ga'),
(2, 'Hamburger', '0000-00-00 00:00:00', 'hamburger'),
(4, 'Cơm', '0000-00-00 00:00:00', 'com'),
(5, 'Ăn vặt', '0000-00-00 00:00:00', 'an vat'),
(6, 'Nước uống', '0000-00-00 00:00:00', 'nuoc uong'),
(7, 'Tokbokki', '0000-00-00 00:00:00', 'tokbokki'),
(8, 'Gimbap', '0000-00-00 00:00:00', 'gimbap'),
(9, 'Mỳ cay', '0000-00-00 00:00:00', 'my cay');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `delivery`
--

CREATE TABLE `delivery` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `shipper_name` varchar(100) DEFAULT NULL,
  `shipper_phone` varchar(15) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'shipped',
  `delivered_at` datetime DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(15) NOT NULL,
  `customer_address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `delivery`
--

INSERT INTO `delivery` (`id`, `order_id`, `shipper_name`, `shipper_phone`, `status`, `delivered_at`, `customer_name`, `customer_phone`, `customer_address`) VALUES
(1, 9, 'Nguyễn Thị Mến', '0345315505', 'shipped', NULL, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu'),
(2, 10, 'Nguyễn Thị Mến', '0345315505', 'shipped', NULL, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La'),
(3, 11, 'Nguyễn Thị Mến', '0345315505', 'shipped', NULL, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `delivery_order`
--

CREATE TABLE `delivery_order` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','delivering','delivered') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `shipper_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `delivery_order`
--

INSERT INTO `delivery_order` (`id`, `order_id`, `user_id`, `fullname`, `phone`, `address`, `total_price`, `status`, `created_at`, `shipper_id`) VALUES
(1, 12, 101, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 50000.00, 'delivered', '2025-03-12 06:06:48', 1),
(2, 13, 101, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 50000.00, 'delivered', '2025-03-12 06:51:13', 2),
(3, 21, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 50000.00, 'delivering', '2025-03-18 16:39:06', 1),
(4, 22, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 240000.00, 'delivered', '2025-03-18 16:40:29', 3),
(5, 23, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 245000.00, 'delivered', '2025-03-18 16:53:42', 2),
(6, 24, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 250000.00, 'delivering', '2025-03-18 17:04:16', 3),
(7, 26, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 200000.00, 'delivering', '2025-03-20 14:22:18', 2),
(8, 29, 104, 'Ngô Diệc Phàm', '0218365422', 'Phú Thọ', 225000.00, 'delivered', '2025-03-20 15:42:04', 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `foods`
--

CREATE TABLE `foods` (
  `food_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `food_code` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `foods`
--

INSERT INTO `foods` (`food_id`, `name`, `description`, `price`, `image`, `category_id`, `created_at`, `food_code`) VALUES
(1, 'Gà Rán Giòn', 'Gà rán giòn tan, thơm ngon.', 40000.00, 'ga_ran_gion.jpg', 1, '2025-03-02 14:25:32', 'GA01'),
(2, 'Gà Sốt Cay', 'Gà rán với sốt cay Hàn Quốc.', 50000.00, 'ga_sot_cay.jpg', 1, '2025-03-02 14:25:32', 'GA02'),
(3, 'Gà Nướng Mật Ong', 'Gà nướng tẩm mật ong ngọt dịu.', 55000.00, 'ga_nuong_mat_ong.jpg', 1, '2025-03-02 14:25:32', 'GA03'),
(4, 'Cánh Gà Chiên Nước Mắm', 'Cánh gà chiên nước mắm đậm đà.', 48000.00, 'ga_chien_nuoc_mam.jpg', 1, '2025-03-02 14:25:32', 'GA04'),
(5, 'Hamburger bò', 'Được làm từ thịt bò nhập khẩu từ Úc', 50000.00, 'hamburge_bo.jpg', 2, '2025-03-05 14:50:29', 'HA05'),
(6, 'Cheeseburger', 'Burger bò kèm phô mai cheddar tan chảy.', 45000.00, 'cheesseburgers.webp', 2, '2025-03-06 15:50:26', 'HA06'),
(7, 'Bacon Cheeseburger', 'Burger bò, phô mai và thịt xông khói giòn.', 50000.00, 'baccon.jpg', 2, '2025-03-06 15:53:38', 'HA07'),
(8, 'Grilled Chicken Burger', 'Burger gà nướng với rau củ và sốt mayo.', 40000.00, 'chickenburger.jpg', 2, '2025-03-06 15:55:36', 'HA08'),
(9, 'Mushroom Swiss Burger', 'Burger bò kèm nấm và phô mai Thụy Sĩ.', 60000.00, 'nam.webp', 2, '2025-03-06 15:57:18', 'HA09'),
(10, 'Hawaiian Burger', 'Burger kèm dứa nướng và sốt teriyaki.', 55000.00, 'dua.jpg', 2, '2025-03-06 15:58:38', 'HA10'),
(11, 'Gà Rán Phô Mai', 'Gà rán phủ sốt phô mai béo ngậy.', 100000.00, 'gaphomai.jpg', 1, '2025-03-06 16:01:09', 'GA11'),
(12, 'Gà Sốt Kem Hành', 'Ức gà áp chảo mềm thơm, phủ sốt kem béo ngậy kết hợp với hành tây caramelized, ăn kèm bánh mì hoặc cơm nóng.', 90000.00, 'kemhanh.jpg', 1, '2025-03-06 16:03:02', 'GA12'),
(13, 'Cơm Gà Nướng Mật Ong', 'Gà nướng sốt mật ong thơm lừng, da giòn.', 45000.00, 'comga.jpg', 4, '2025-03-06 16:05:30', 'CO13'),
(14, 'Cơm Gà Sốt Teriyaki', 'Gà áp chảo với sốt teriyaki Nhật Bản.', 40000.00, 'gasot.jpg', 4, '2025-03-06 16:06:38', 'CO14'),
(15, 'Cơm Bò Sốt Tiêu Đen', 'Bò áp chảo sốt tiêu đen cay nồng.', 50000.00, 'sotieuden.jpg', 4, '2025-03-06 16:07:39', 'CO15'),
(16, 'Khoai Tây Lắc Phô Mai', 'Khoai chiên giòn, lắc phô mai béo thơm.', 30000.00, 'khoailac.jpg', 5, '2025-03-06 16:09:32', 'AN16'),
(17, 'Khoai Lang Kén', 'Khoai lang bọc bột chiên giòn, ngọt bùi.', 30000.00, 'khoailang.jpg', 5, '2025-03-06 16:10:22', 'AN17'),
(18, 'Phô Mai Que', 'Phô mai mozzarella chiên giòn, kéo sợi hấp dẫn.', 35000.00, 'phomaique.webp', 5, '2025-03-06 16:11:45', 'AN18'),
(19, 'Trà Chanh Mật Ong', 'Vị chua nhẹ, ngọt thanh, mát lạnh.', 20000.00, 'chanhmatong.png', 6, '2025-03-06 16:13:14', 'NU19'),
(20, 'Nước Ép Dưa Hấu', 'Vị ngọt tự nhiên, giúp giải nhiệt.', 25000.00, 'duahau.jpg', 6, '2025-03-06 16:14:06', 'NU20'),
(21, 'Trà Sữa Trân Châu Đường Đen', 'Trân châu dẻo, hòa quyện cùng sữa béo ngậy.', 35000.00, 'chantrau.jpg', 6, '2025-03-06 16:14:52', 'NU21'),
(22, 'Tokbokki Sốt Cay Truyền Thống', 'Bánh gạo mềm dẻo, sốt cay đậm đà chuẩn Hàn.', 35000.00, 'tokcay.jpg', 7, '2025-03-06 16:16:19', 'TO22'),
(23, 'Tokbokki Phô Mai', 'Bánh gạo cay kết hợp lớp phô mai tan chảy béo ngậy.', 40000.00, 'tokphomai.jpg', 7, '2025-03-06 16:17:05', 'TO23'),
(24, 'Tokbokki Sốt Tương Đen (Jjajang Tokbokki)', 'Bánh gạo dai dai phủ sốt tương đen Hàn Quốc đặc trưng.', 45000.00, 'sottieuden.webp', 7, '2025-03-06 16:18:19', 'TO24'),
(25, 'Gimbap Truyền Thống', 'Cơm cuộn rong biển với trứng, cà rốt, dưa leo, xúc xích và chả cá.', 20000.00, 'gimbaptt.jpg', 8, '2025-03-06 16:19:50', 'GI25'),
(26, 'Gimbap Chiên Xù', 'Gimbap lăn bột chiên giòn, ăn kèm sốt mayonnaise hoặc tương ớt.', 25000.00, 'kimbapchien.webp', 8, '2025-03-06 16:20:48', 'GI26'),
(27, 'Gimbap Thịt Nướng', 'cơm cuộn rong biển với thịt nướng đậm đà, thơm lừng, cuốn hút ngay từ miếng đầu tiên! ????', 30000.00, 'thitnuong.webp', 8, '2025-03-06 16:24:20', 'GI27'),
(28, 'Mì Cay Hàn Quốc', 'Mì cay cấp độ, nước dùng đậm đà, topping đa dạng.', 40000.00, 'mycay.jpg', 9, '2025-03-06 16:25:55', 'MY28'),
(29, 'Mì Cay Hải Sản', 'Mì cay kết hợp tôm, mực, nghêu tươi ngon.', 55000.00, 'haisan.webp', 9, '2025-03-06 16:26:52', 'MY29'),
(30, 'Mì Cay Phô Mai', 'Mì cay béo ngậy với lớp phô mai tan chảy.', 50000.00, 'mycaypm.jpg', 9, '2025-03-06 16:27:38', 'MY30'),
(31, 'Cơm tấm sườn bì chả', 'Cơm tấm mềm thơm, ăn kèm sườn nướng, bì và chả trứng.', 45000.00, 'comtam.jpg', 4, '2025-03-07 00:15:27', 'CO31'),
(32, 'Cơm chiên dương châu', 'Cơm chiên vàng ươm với trứng, tôm, xúc xích và rau củ.', 35000.00, 'comchien.jpg', 4, '2025-03-07 00:16:48', 'CO32'),
(33, 'Bánh tráng nướng', '“Pizza Việt Nam” với trứng, ruốc, phô mai và hành phi.', 20000.00, 'banhtrang.jpg', 5, '2025-03-07 00:19:10', 'AN33'),
(34, 'Bắp xào bơ tôm', 'Hạt bắp dẻo, xào cùng bơ, tôm khô và hành lá.', 25000.00, 'ngo.jpg', 5, '2025-03-07 00:22:27', 'AN34'),
(35, 'Trà sữa matcha', 'Hương vị trà xanh Nhật Bản thơm dịu, kết hợp cùng sữa béo.', 35000.00, 'traxanh.webp', 6, '2025-03-07 00:26:28', 'NU35'),
(36, 'Cookies & Cream đá xay', 'Bánh Oreo nghiền mịn, kết hợp với sữa tươi và kem.', 30000.00, 'coki.jpg', 6, '2025-03-07 00:28:07', 'NU36'),
(37, 'Tokbokki hải sản', 'Kết hợp tôm, mực, nghêu cùng sốt cay đặc biệt.', 40000.00, 'tokhaisan.webp', 7, '2025-03-07 00:30:52', 'TO37'),
(38, 'Tokbokki chiên giòn', 'Bánh gạo lăn bột chiên xù giòn rụm, chấm sốt mayonnaise hoặc tương ớt.', 30000.00, 'tokchien.png', 7, '2025-03-07 00:32:55', 'TO38'),
(39, 'Gimbap nhân cá ngừ', 'Cơm cuộn với cá ngừ ngâm dầu, sốt mayonnaise, thanh cua và rau củ.', 30000.00, 'cangu.jpg', 8, '2025-03-07 00:37:07', 'GI39'),
(40, 'Gimbap bò Bulgogi', 'Cơm cuộn kèm thịt bò xào sốt Bulgogi đậm đà.', 35000.00, 'bo.jpg', 8, '2025-03-07 00:39:34', 'GI40'),
(41, 'Mì cay Tokbokki', 'Mì cay Hàn Quốc kèm bánh gạo dẻo dai, thấm đẫm nước dùng.', 45000.00, 'mybanhgao.jpg', 9, '2025-03-07 00:42:17', 'MY41'),
(42, 'Mì cay bò', 'Mì cay đậm đà với thịt bò mềm, nấm kim châm và rau cải xanh.', 50000.00, 'mybo.jpg', 9, '2025-03-07 00:44:50', 'MY42'),
(45, 'Gà Teriyaki (Nhật Bản)', ' Gà áp chảo sốt ngọt mặn, bóng bẩy và hấp dẫn.', 45000.00, 'gateri.jpg', 1, '2025-03-07 12:32:29', 'GA07'),
(69, 'Gà tandoori (Ấn Độ)', 'Đậm đà, cay nồng nhẹ, thơm mùi gia vị Ấn Độ.', 45000.00, '1741366410_ga-nuong-tandoori.webp', 1, '2025-03-07 16:53:30', 'GA08'),
(70, 'Cơm rang hải sản', 'Cơm chiên cùng tôm, mực, trứng và rau củ.', 50000.00, '1741366782_maxresdefault.jpg', 4, '2025-03-07 16:59:42', 'CO06'),
(71, 'Cơm lươn Nhật (Unadon)', 'Cơm trắng ăn với lươn nướng sốt ngọt.', 35000.00, '1741367104_Com-Luon-Unagi-Don.png', 4, '2025-03-07 17:05:04', 'CO07');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `payment_method` enum('cod','qr') NOT NULL,
  `order_status` enum('pending','processing','shipped','completed','canceled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `final_total` decimal(10,2) GENERATED ALWAYS AS (`total_price` - `discount_amount`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `fullname`, `phone`, `address`, `total_price`, `discount_amount`, `payment_method`, `order_status`, `created_at`) VALUES
(5, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 50000.00, 0.00, 'cod', 'completed', '2025-03-06 15:21:02'),
(6, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 35000.00, 0.00, 'cod', 'completed', '2025-03-08 06:20:43'),
(7, 101, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 1080000.00, 0.00, 'cod', 'completed', '2025-03-09 04:53:51'),
(8, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 80000.00, 0.00, 'cod', 'completed', '2025-03-12 03:43:28'),
(9, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 90000.00, 0.00, 'cod', 'completed', '2025-03-12 03:51:34'),
(10, 101, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 45000.00, 0.00, 'cod', 'completed', '2025-03-12 04:02:32'),
(11, 101, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 100000.00, 0.00, 'cod', 'completed', '2025-03-12 04:15:53'),
(12, 101, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 50000.00, 0.00, 'cod', 'completed', '2025-03-12 06:06:48'),
(13, 101, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 50000.00, 0.00, 'cod', 'completed', '2025-03-12 06:51:13'),
(14, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 35000.00, 0.00, 'cod', 'pending', '2025-03-13 13:23:08'),
(15, 101, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 35000.00, 0.00, '', 'processing', '2025-03-13 14:55:54'),
(16, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 35000.00, 0.00, '', 'processing', '2025-03-14 00:10:56'),
(17, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 35000.00, 0.00, 'cod', 'completed', '2025-03-14 00:21:19'),
(18, 103, 'Phạm Đức Phương Nam', '0375515510', 'Bắc Ninh', 50000.00, 0.00, 'cod', 'completed', '2025-03-18 14:12:43'),
(19, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 270000.00, 0.00, 'cod', 'completed', '2025-03-18 16:16:49'),
(20, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 215000.00, 0.00, 'cod', 'completed', '2025-03-18 16:26:55'),
(21, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 50000.00, 0.00, 'cod', 'shipped', '2025-03-18 16:39:06'),
(22, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 240000.00, 0.00, 'cod', 'completed', '2025-03-18 16:40:29'),
(23, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 245000.00, 49000.00, 'cod', 'completed', '2025-03-18 16:53:42'),
(24, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 250000.00, 0.00, 'cod', 'shipped', '2025-03-18 17:04:16'),
(25, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 200000.00, 0.00, 'cod', 'processing', '2025-03-20 14:10:31'),
(26, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 200000.00, 0.00, 'cod', 'shipped', '2025-03-20 14:22:18'),
(27, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 250000.00, 0.00, 'cod', 'canceled', '2025-03-20 14:22:47'),
(28, 2, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 275000.00, 82500.00, 'cod', 'completed', '2025-03-20 14:46:02'),
(29, 104, 'Ngô Diệc Phàm', '0218365422', 'Phú Thọ', 225000.00, 67500.00, 'cod', 'completed', '2025-03-20 15:42:04');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_details`
--

CREATE TABLE `order_details` (
  `order_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_details`
--

INSERT INTO `order_details` (`order_id`, `name`, `phone`, `address`, `payment_method`, `note`) VALUES
(5, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(6, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(7, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 'COD', ''),
(8, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(9, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(10, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 'COD', ''),
(11, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 'COD', ''),
(12, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 'COD', ''),
(13, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 'COD', ''),
(14, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(15, 'Nguyễn Văn Ninh', '0379467390', 'Sơn La', 'VNPAY', ''),
(16, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'VNPAY', ''),
(17, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(18, 'Phạm Đức Phương Nam', '0375515510', 'Bắc Ninh', 'COD', ''),
(19, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(20, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(21, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(22, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(23, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(24, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(25, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(26, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(27, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(28, 'Dương Thanh Dịu', '0336697915', 'Mộc Châu', 'COD', ''),
(29, 'Ngô Diệc Phàm', '0218365422', 'Phú Thọ', 'COD', '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `food_id`, `quantity`, `price`, `subtotal`) VALUES
(19, 5, 5, 1, 50000.00, 50000.00),
(20, 6, 71, 1, 35000.00, 35000.00),
(21, 7, 1, 5, 40000.00, 200000.00),
(22, 7, 2, 1, 50000.00, 50000.00),
(23, 7, 70, 3, 50000.00, 150000.00),
(24, 7, 69, 2, 45000.00, 90000.00),
(25, 7, 6, 2, 45000.00, 90000.00),
(26, 7, 11, 5, 100000.00, 500000.00),
(27, 8, 71, 1, 35000.00, 35000.00),
(28, 8, 45, 1, 45000.00, 45000.00),
(29, 9, 12, 1, 90000.00, 90000.00),
(30, 10, 45, 1, 45000.00, 45000.00),
(31, 11, 11, 1, 100000.00, 100000.00),
(32, 12, 15, 1, 50000.00, 50000.00),
(33, 13, 70, 1, 50000.00, 50000.00),
(34, 14, 71, 1, 35000.00, 35000.00),
(35, 15, 71, 1, 35000.00, 35000.00),
(36, 16, 71, 1, 35000.00, 35000.00),
(37, 17, 71, 1, 35000.00, 35000.00),
(38, 18, 70, 1, 50000.00, 50000.00),
(39, 19, 71, 2, 35000.00, 70000.00),
(40, 19, 2, 1, 50000.00, 50000.00),
(41, 19, 11, 1, 100000.00, 100000.00),
(42, 19, 15, 1, 50000.00, 50000.00),
(43, 20, 12, 1, 90000.00, 90000.00),
(44, 20, 45, 1, 45000.00, 45000.00),
(45, 20, 7, 1, 50000.00, 50000.00),
(46, 20, 17, 1, 30000.00, 30000.00),
(47, 21, 2, 1, 50000.00, 50000.00),
(48, 22, 9, 1, 60000.00, 60000.00),
(49, 22, 15, 1, 50000.00, 50000.00),
(50, 22, 37, 1, 40000.00, 40000.00),
(51, 22, 41, 1, 45000.00, 45000.00),
(52, 22, 6, 1, 45000.00, 45000.00),
(53, 23, 45, 1, 45000.00, 45000.00),
(54, 23, 7, 1, 50000.00, 50000.00),
(55, 23, 15, 3, 50000.00, 150000.00),
(56, 24, 70, 5, 50000.00, 250000.00),
(57, 25, 70, 4, 50000.00, 200000.00),
(58, 26, 70, 4, 50000.00, 200000.00),
(59, 27, 2, 5, 50000.00, 250000.00),
(60, 28, 3, 5, 55000.00, 275000.00),
(61, 29, 69, 5, 45000.00, 225000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `promotions`
--

CREATE TABLE `promotions` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `code` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `discount_percent` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `promotions`
--

INSERT INTO `promotions` (`id`, `title`, `code`, `description`, `discount_percent`, `start_date`, `end_date`, `status`) VALUES
(1, 'Giảm 20% tất cả món ăn', 'KM18701', 'Áp dụng cho tất cả đơn hàng trên 200K.', 20, '2025-03-10', '2025-03-20', 'active'),
(2, 'Mua 1 Gà Tặng 1 Gà', 'KM26781', 'Chỉ áp dụng vào thứ 6 hàng tuần.', 50, '2025-03-15', '2025-03-15', 'active'),
(3, 'Giảm giá sốc cuối tuần - Chốt đơn ngay kẻo lỡ!', 'KM0221', '', 20, '2025-03-08', '2025-03-09', 'active'),
(4, 'Thứ 5 vui vẻ', 'KM1911', '', 30, '2025-03-20', '2025-03-27', 'active');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `reply` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `reviews`
--

INSERT INTO `reviews` (`id`, `order_id`, `user_id`, `rating`, `comment`, `reply`, `created_at`, `updated_at`) VALUES
(1, 6, 2, 5, 'Đồ ăn rất ngon, con tôi rất thích.', 'Cảm ơn khách hàng đã yêu thích đồ ăn của chúng tôi.', '2025-03-08 08:37:18', '2025-03-17 14:00:14'),
(3, 18, 103, 5, 'Đồ ăn rất ngon sẽ quay lại mua', NULL, '2025-03-18 14:14:12', '2025-03-18 14:14:12'),
(4, 9, 2, 5, 'Mê nhất món này của cửa hàng', NULL, '2025-03-18 14:16:24', '2025-03-18 14:16:24'),
(5, 29, 104, 4, 'Giao hàng quá nhanh, đồ ăn nóng hổi', NULL, '2025-03-20 15:43:12', '2025-03-20 15:43:12');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `shippers`
--

CREATE TABLE `shippers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `vehicle` varchar(50) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `shippers`
--

INSERT INTO `shippers` (`id`, `name`, `phone`, `email`, `vehicle`, `status`, `created_at`) VALUES
(1, 'Nguyễn Thị Ngọc Linh', '0345315505', NULL, NULL, 'active', '2025-03-12 06:32:58'),
(2, 'Vũ Hoàng Long', '0347510550', NULL, NULL, 'active', '2025-03-12 06:37:11'),
(3, 'Nguyễn Văn Vượng', '0321938281', NULL, NULL, 'active', '2025-03-19 07:05:10');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `membership` varchar(20) DEFAULT 'Thường',
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL,
  `status` enum('active','inactive','banned') DEFAULT 'active',
  `total_spent` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`user_id`, `name`, `gender`, `dob`, `email`, `password`, `phone`, `address`, `membership`, `role`, `created_at`, `last_login`, `status`, `total_spent`) VALUES
(2, 'Dương Thanh Dịu', 'Nữ', '2004-11-19', 'diu@gmail.com', '$2y$10$9Yo0Fxt3KeZZRTPOoAXyrOQWr7XJmGviYiCArtCNjaafJaIK8O0QW', '0336697915', 'Mộc Châu', 'Thường', 'customer', '2025-03-02 15:40:54', NULL, 'active', 85000.00),
(100, 'Admin', NULL, NULL, 'admin@gmail.com', '$2y$10$rEYzRhRj7NxuW/NfLAVL3uyy90LLxEl4dn.E7Sj3AJNNkJBtoJtj.', '0345315505', 'HN', '', 'admin', '0000-00-00 00:00:00', NULL, 'active', 0.00),
(101, 'Nguyễn Văn Ninh', 'Nam', '2003-08-06', 'ninh@gmail.com', '$2y$10$rxl/3/TN.V.GD0e7el26JOkVlvY7n9zbd4ybWlpMNOT68sjh/FE42', '0379467390', 'Sơn La ', 'Đồng', 'customer', '2025-03-05 02:09:17', NULL, 'active', 1080000.00),
(103, 'Phạm Đức Phương Nam', 'male', '2003-08-06', 'nem@gmail.com', '$2y$10$B3vVRESE/vqlux26ZpBc.OFondZgfUDZSVBo3.aPjtO1VEuen/qeG', '0375515510', 'Bắc Ninh', 'Thường', 'customer', '2025-03-13 15:18:10', NULL, 'active', 0.00),
(104, 'Ngô Diệc Phàm', 'male', '2002-06-04', 'pham@gmail.com', '$2y$10$9/btggW4Y49XSoB83U0Ek.DZW7SPvpgh6AtZQUpI3eROSTL/Yif5u', '0218365422', 'Phú Thọ', 'Thường', 'customer', '2025-03-20 15:41:31', NULL, 'active', 0.00);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_id` (`food_id`),
  ADD KEY `cart_ibfk_1` (`user_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Chỉ mục cho bảng `delivery`
--
ALTER TABLE `delivery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Chỉ mục cho bảng `delivery_order`
--
ALTER TABLE `delivery_order`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `shipper_id` (`shipper_id`);

--
-- Chỉ mục cho bảng `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`food_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `orders_ibfk_1` (`user_id`);

--
-- Chỉ mục cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `food_id` (`food_id`);

--
-- Chỉ mục cho bảng `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD UNIQUE KEY `code_2` (`code`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `reviews_ibfk_2` (`user_id`);

--
-- Chỉ mục cho bảng `shippers`
--
ALTER TABLE `shippers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `delivery`
--
ALTER TABLE `delivery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `delivery_order`
--
ALTER TABLE `delivery_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `foods`
--
ALTER TABLE `foods`
  MODIFY `food_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT cho bảng `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `shippers`
--
ALTER TABLE `shippers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `foods` (`food_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `delivery`
--
ALTER TABLE `delivery`
  ADD CONSTRAINT `delivery_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Các ràng buộc cho bảng `delivery_order`
--
ALTER TABLE `delivery_order`
  ADD CONSTRAINT `delivery_order_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `delivery_order_ibfk_2` FOREIGN KEY (`shipper_id`) REFERENCES `shippers` (`id`);

--
-- Các ràng buộc cho bảng `foods`
--
ALTER TABLE `foods`
  ADD CONSTRAINT `foods_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `foods` (`food_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
