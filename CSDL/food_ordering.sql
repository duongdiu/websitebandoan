-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th9 22, 2025 lúc 03:25 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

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
-- Cấu trúc bảng cho bảng `admin_notifications`
--

CREATE TABLE `admin_notifications` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `message` varchar(255) NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `admin_notifications`
--

INSERT INTO `admin_notifications` (`id`, `order_id`, `message`, `is_read`, `created_at`) VALUES
(2, 23, '📦 Có đơn hàng mới (#23) từ khách hàng Dương Thanh Dịu', 1, '2025-09-19 02:53:48'),
(3, 24, '📦 Có đơn hàng mới (#24) từ khách hàng Dương Thanh Dịu', 1, '2025-09-19 02:59:59'),
(6, 27, '📦 Có đơn hàng mới (#27) từ khách hàng Dương Thanh Dịu', 1, '2025-09-20 15:30:43'),
(11, 32, '📦 Có đơn hàng mới (#32) từ khách hàng Dương Thanh Dịu', 1, '2025-09-20 15:58:05'),
(12, 33, '📦 Có đơn hàng mới (#33) từ khách hàng Dương Thanh Dịu', 1, '2025-09-21 15:41:46'),
(13, 34, '📦 Có đơn hàng mới (#34) từ khách hàng Dương Thanh Dịu', 1, '2025-09-21 15:43:43');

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
(1, 'Cách làm gà rán giòn rụm', 'Bạn có muốn thưởng thức món gà rán giòn tan như ngoài hàng mà không cần ra ngoài? Hãy thử ngay bí quyết sau đây!\r\n\r\nNguyên liệu cần chuẩn bị:\r\n- 500g cánh gà hoặc đùi gà\r\n- 1 cup bột mì đa dụng\r\n- 1/2 cup bột ngô\r\n- 1 muỗng cà phê muối\r\n- 1 muỗng cà phê tiêu đen\r\n- 1 muỗng cà phê ớt bột (tùy khẩu vị)\r\n- 1 quả trứng\r\n- Dầu ăn để chiên\r\n\r\n### Cách thực hiện:\r\n1. **Ướp gà**: Rửa sạch gà, ướp với muối, tiêu và ớt bột trong 30 phút để thấm gia vị.\r\n2. **Trộn bột**: Trộn bột mì, bột ngô, và gia vị trong một bát lớn.\r\n3. **Nhúng trứng**: Đánh tan trứng, nhúng từng miếng gà qua trứng rồi lăn qua hỗn hợp bột.\r\n4. **Chiên gà**: Đun nóng dầu, chiên gà ở lửa vừa đến khi vàng giòn (khoảng 8-10 phút). Vớt ra để ráo dầu.\r\n5. **Thưởng thức**: Dọn gà với sốt mayonnaise hoặc tương ớt, ăn ngay khi nóng để giữ độ giòn!\r\n\r\nMẹo nhỏ: Để gà giòn lâu, bạn có thể để nguội tự nhiên trước khi bảo quản. Chúc bạn thành công với món ăn này!', '1742309799_ga_ran_gion.jpg', '2025-03-18 14:56:39'),
(2, 'Bí quyết làm Hamburger Bò Mỹ ngon chuẩn vị', 'Hướng dẫn chi tiết cách làm hamburger bò Mỹ với phần nhân bò tươi ngon, phô mai tan chảy và rau củ giòn mát. Món ăn nhanh nhưng vẫn đủ chất dinh dưỡng.', '1757664868_hamburge_bo.jpg', '2025-09-12 08:14:14'),
(3, 'Top 5 món ăn vặt đường phố Việt Nam', 'Việt Nam nổi tiếng với văn hóa ẩm thực đường phố đa dạng và hấp dẫn. Dưới đây là top 5 món ăn vặt bạn không thể bỏ qua:\r\n\r\n1. Bánh tráng trộn\r\n- Món ăn phổ biến ở Sài Gòn với bánh tráng cắt nhỏ, trộn cùng xoài xanh, khô bò và nước sốt đặc trưng.\r\n\r\n2. Nem chua rán\r\n- Nem chua được chiên giòn, ăn kèm rau sống và nước chấm chua ngọt, rất được yêu thích ở miền Trung.\r\n\r\n3. Bánh mì pate\r\n- Bánh mì giòn rụm với pate béo ngậy, thêm chút ớt và dưa leo, là lựa chọn hoàn hảo cho bữa ăn nhẹ.\r\n\r\n4. Chè ba màu\r\n- Món tráng miệng mát lạnh với đậu xanh, đậu đỏ và thạch, phổ biến ở miền Nam.\r\n\r\n5. Khoai lang kén\r\n- Khoai lang được chiên giòn, phủ đường, tạo nên hương vị ngọt ngào khó cưỡng.\r\n\r\nHãy thử ngay khi có dịp ghé thăm Việt Nam hoặc tự làm tại nhà nhé! Chia sẻ trải nghiệm của bạn với chúng tôi!', '1757665961_duongpho.jpg', '2025-09-12 08:32:41');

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
(66, 100, 3, 4, '2025-09-08 03:31:21'),
(87, 105, 69, 2, '2025-09-11 14:43:06'),
(91, 105, 71, 1, '2025-09-11 14:55:57');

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
(11, 3, 0, 'Dương Thanh Dịu', '0336697915', 'Số nhà 10, gần khu Bách Kinh Xây, Bách Khoa, Hai Bà Trưng', 180000.00, 'delivered', '2025-09-12 05:24:38', 3),
(12, 5, 0, 'Dương Thanh Dịu', '0336697915', 'Số nhà 40, Trúc Bạch, Ba Đình', 185000.00, 'delivered', '2025-09-12 05:24:38', 1),
(13, 33, 0, 'Dương Thanh Dịu', '0336697915', 'Số nhà 20, Hạ Đình, Thanh Xuân', 110000.00, 'delivered', '2025-09-21 15:51:58', 1),
(14, 34, 0, 'Dương Thanh Dịu', '0336697915', 'Số nhà 22, Nhật Tân, Tây Hồ', 210000.00, 'delivered', '2025-09-21 15:51:58', 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `foods`
--

CREATE TABLE `foods` (
  `food_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `nguyen_lieu` text DEFAULT NULL,
  `calories` int(11) DEFAULT NULL,
  `protein` decimal(5,2) DEFAULT NULL,
  `fat` decimal(5,2) DEFAULT NULL,
  `carbs` decimal(5,2) DEFAULT NULL,
  `fiber` decimal(5,2) DEFAULT NULL,
  `vitamins` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `so_luong` int(20) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `food_code` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `foods`
--

INSERT INTO `foods` (`food_id`, `name`, `description`, `nguyen_lieu`, `calories`, `protein`, `fat`, `carbs`, `fiber`, `vitamins`, `price`, `so_luong`, `image`, `category_id`, `created_at`, `food_code`) VALUES
(1, 'Gà Rán Giòn', 'Gà rán giòn tan, thơm ngon.', 'Đùi gà, bột chiên giòn, dầu ăn, muối, tiêu, tỏi, ớt bột', 450, 28.50, 25.00, 30.00, 1.20, 'Vitamin B6, Vitamin B12', 40000.00, 34, 'ga_ran_gion.jpg', 1, '2025-03-02 14:25:32', 'GA01'),
(2, 'Gà Sốt Cay', 'Gà rán với sốt cay Hàn Quốc.', 'Đùi gà, bột chiên giòn, tỏi, hành, tương ớt Gochujang, mật ong, dầu mè', 480, 30.00, 20.00, 35.00, 2.00, 'Vitamin A, Vitamin B6, Vitamin C', 60000.00, 20, 'ga_sot_cay.jpg', 1, '2025-03-02 14:25:32', 'GA02'),
(3, 'Gà Nướng Mật Ong', 'Gà nướng tẩm mật ong ngọt dịu.', 'Đùi gà, mật ong, tỏi, gừng, dầu ô liu, muối, tiêu', 430, 32.00, 18.00, 25.00, 1.50, 'Vitamin B6, Vitamin D', 55000.00, 22, 'ga_nuong_mat_ong.jpg', 1, '2025-03-02 14:25:32', 'GA03'),
(4, 'Cánh Gà Chiên Nước Mắm', 'Cánh gà chiên nước mắm đậm đà.', 'Cánh gà, nước mắm, tỏi, đường, tiêu, dầu ăn', 460, 27.00, 24.00, 20.00, 1.00, 'Vitamin B3, Vitamin B6', 48000.00, 10, 'ga_chien_nuoc_mam.jpg', 1, '2025-03-02 14:25:32', 'GA04'),
(5, 'Hamburger bò', 'Được làm từ thịt bò nhập khẩu từ Úc', 'Bánh burger, thịt bò xay, phô mai cheddar, rau xà lách, cà chua, sốt mayonnaise', 520, 25.00, 28.00, 40.00, 2.50, 'Vitamin B12, Vitamin D', 50000.00, 20, 'hamburge_bo.jpg', 2, '2025-03-05 14:50:29', 'HA05'),
(6, 'Cheeseburger', 'Burger bò kèm phô mai cheddar tan chảy.', 'Bánh burger, thịt bò, phô mai cheddar, hành tây, sốt mayonnaise', 550, 26.00, 30.00, 38.00, 2.20, 'Vitamin A, Vitamin B12', 45000.00, 30, 'cheesseburgers.webp', 2, '2025-03-06 15:50:26', 'HA06'),
(7, 'Bacon Cheeseburger', 'Burger bò, phô mai và thịt xông khói giòn.', 'Bánh burger, thịt bò, phô mai, thịt xông khói, cà chua, xà lách, sốt mayonnaise', 580, 28.00, 32.00, 36.00, 2.00, 'Vitamin B6, Vitamin B12', 50000.00, 10, 'baccon.jpg', 2, '2025-03-06 15:53:38', 'HA07'),
(8, 'Grilled Chicken Burger', 'Burger gà nướng với rau củ và sốt mayo.', 'Bánh burger, ức gà nướng, xà lách, cà chua, sốt mayonnaise', 490, 27.00, 22.00, 35.00, 2.30, 'Vitamin B6, Vitamin C', 40000.00, 15, 'chickenburger.jpg', 2, '2025-03-06 15:55:36', 'HA08'),
(9, 'Mushroom Swiss Burger', 'Burger bò kèm nấm và phô mai Thụy Sĩ.', 'Bánh burger, thịt bò, nấm, phô mai Swiss, hành tây, sốt mayonnaise', 560, 29.00, 30.00, 37.00, 2.60, 'Vitamin B12, Vitamin D', 60000.00, 25, 'nam.webp', 2, '2025-03-06 15:57:18', 'HA09'),
(10, 'Hawaiian Burger', 'Burger kèm dứa nướng và sốt teriyaki.', 'Bánh burger, thịt bò, dứa nướng, phô mai, sốt teriyaki, xà lách', 570, 28.00, 29.00, 39.00, 2.40, 'Vitamin C, Vitamin B6, Vitamin B12', 55000.00, 25, 'dua.jpg', 2, '2025-03-06 15:58:38', 'HA10'),
(11, 'Gà Rán Phô Mai', 'Gà rán phủ sốt phô mai béo ngậy.', 'Đùi gà, phô mai mozzarella, bột chiên giòn, sữa, bột mì, dầu ăn, muối, tiêu', 450, 28.00, 25.00, 30.00, 1.20, 'Vitamin B6, Vitamin D, Vitamin A', 100000.00, 9, 'gaphomai.jpg', 1, '2025-03-06 16:01:09', 'GA11'),
(12, 'Gà Sốt Kem Hành', 'Ức gà phủ sốt kem hành béo ngậy.', 'Ức gà, kem tươi, hành tây, bơ, tỏi, sữa tươi, muối, tiêu', 420, 32.00, 20.00, 12.00, 0.80, 'Vitamin B6, Vitamin A, Vitamin D', 90000.00, 10, 'kemhanh.jpg', 1, '2025-03-06 16:03:02', 'GA12'),
(13, 'Cơm Gà Nướng Mật Ong', 'Gà nướng sốt mật ong thơm lừng, da giòn.', 'Cơm trắng, ức gà, mật ong, tỏi, dầu ô liu, rau cải, cà rốt, dưa leo', 500, 35.00, 18.00, 55.00, 3.00, 'Vitamin B6, Vitamin C, Vitamin A', 45000.00, 20, 'comga.jpg', 4, '2025-03-06 16:05:30', 'CO13'),
(14, 'Cơm Gà Sốt Teriyaki', 'Gà áp chảo với sốt teriyaki Nhật Bản.', 'Cơm trắng, ức gà, sốt Teriyaki, hành tây, tỏi, dầu mè, vừng rang', 520, 36.00, 19.00, 58.00, 2.40, 'Vitamin B6, Vitamin A, Vitamin C', 40000.00, 20, 'gasot.jpg', 4, '2025-03-06 16:06:38', 'CO14'),
(15, 'Cơm Bò Sốt Tiêu Đen', 'Bò áp chảo sốt tiêu đen cay nồng.', 'Cơm trắng, thịt bò, sốt tiêu đen, hành tây, tỏi, dầu hào, tiêu đen', 540, 38.00, 20.00, 56.00, 2.80, 'Vitamin B12, Vitamin B6, Vitamin C', 50000.00, 34, 'sotieuden.jpg', 4, '2025-03-06 16:07:39', 'CO15'),
(16, 'Khoai Tây Lắc Phô Mai', 'Khoai chiên giòn, lắc phô mai béo thơm.', 'Khoai tây, bột phô mai, muối, dầu ăn', 420, 6.00, 18.00, 62.00, 4.20, 'Vitamin C, Vitamin B6, Vitamin A', 30000.00, 40, 'khoailac.jpg', 5, '2025-03-06 16:09:32', 'AN16'),
(17, 'Khoai Lang Kén', 'Khoai lang bọc bột chiên giòn, ngọt bùi.', 'Khoai lang, bột chiên giòn, đường, dừa nạo, dầu ăn', 310, 3.00, 8.00, 58.00, 4.80, 'Vitamin A, Vitamin B6, Vitamin C', 30000.00, 28, 'khoailang.jpg', 5, '2025-03-06 16:10:22', 'AN17'),
(18, 'Phô Mai Que', 'Phô mai mozzarella kéo sợi hấp dẫn.', 'Phô mai mozzarella, bột chiên xù, trứng, bột mì, dầu ăn', 400, 12.00, 22.00, 30.00, 1.00, 'Vitamin A, Vitamin B12, Vitamin D', 35000.00, 45, 'phomaique.webp', 5, '2025-03-06 16:11:45', 'AN18'),
(19, 'Trà Chanh Mật Ong', 'Vị chua nhẹ, ngọt thanh, mát lạnh.', 'Trà xanh, mật ong, chanh tươi, đường, đá viên', 120, 0.50, 0.00, 30.00, 0.50, 'Vitamin C, Vitamin B1, Vitamin B6', 20000.00, 35, 'chanhmatong.png', 6, '2025-03-06 16:13:14', 'NU19'),
(20, 'Nước Ép Dưa Hấu', 'Vị ngọt tự nhiên, giúp giải nhiệt.', 'Dưa hấu tươi, đường (tùy chọn), đá viên', 90, 1.00, 0.20, 22.00, 0.60, 'Vitamin A, Vitamin C', 25000.00, 9, 'duahau.jpg', 6, '2025-03-06 16:14:06', 'NU20'),
(21, 'Trà Sữa Trân Châu Đường Đen', 'Trân châu dẻo cùng sữa béo ngậy.', 'Trà đen, sữa tươi, trân châu, đường đen, đá viên', 300, 4.00, 6.00, 58.00, 1.20, 'Vitamin B2, Vitamin B12', 35000.00, 25, 'chantrau.jpg', 6, '2025-03-06 16:14:52', 'NU21'),
(22, 'Tokbokki Sốt Cay Truyền Thống', 'Bánh gạo mềm dẻo, sốt cay đậm đà chuẩn Hàn.', 'Bánh gạo, chả cá, bắp cải, cà rốt, hành lá, tương ớt Gochujang', 350, 8.00, 9.00, 60.00, 3.50, 'Vitamin A, Vitamin B2, Vitamin C', 35000.00, 30, 'tokcay.jpg', 7, '2025-03-06 16:16:19', 'TO22'),
(23, 'Tokbokki Phô Mai', 'Bánh gạo cay kết hợp lớp phô mai tan chảy béo ngậy.', 'Bánh gạo, phô mai mozzarella, chả cá, tương ớt Gochujang', 420, 11.00, 14.00, 63.00, 3.80, 'Vitamin A, Vitamin B2, Vitamin D', 40000.00, 25, 'tokphomai.jpg', 7, '2025-03-06 16:17:05', 'TO23'),
(24, 'Tokbokki Sốt Tương Đen (Jjajang Tokbokki)', 'Bánh gạo dai dai phủ sốt tương đen HQ.', 'Bánh gạo, sốt tương đen, hành tây, tỏi, dầu mè', 380, 7.50, 10.00, 62.00, 3.20, 'Vitamin B2, Vitamin B6', 45000.00, 14, 'sottieuden.webp', 7, '2025-03-06 16:18:19', 'TO24'),
(25, 'Gimbap Truyền Thống', 'Cơm cuộn rong biển với trứng, cà rốt, dưa leo, xúc xích và chả cá.', 'Cơm, trứng, cà rốt, dưa leo, xúc xích, lá rong biển, dầu mè', 280, 9.00, 7.00, 45.00, 2.80, 'Vitamin A, Vitamin B1, Vitamin C', 20000.00, 19, 'gimbaptt.jpg', 8, '2025-03-06 16:19:50', 'GI25'),
(26, 'Gimbap Chiên Xù', 'Gimbap lăn bột chiên giòn, ăn kèm sốt mayonnaise hoặc tương ớt.', 'Cơm, rong biển, cà rốt, dưa leo, xúc xích, trứng, bột chiên xù, dầu ăn', 300, 8.00, 10.00, 40.00, 2.50, 'Vitamin A, Vitamin B1, Vitamin C', 25000.00, 18, 'kimbapchien.webp', 8, '2025-03-06 16:20:48', 'GI26'),
(27, 'Gimbap Thịt Nướng', 'cơm cuộn rong biển với thịt nướng đậm đà, thơm lừng.', 'Cơm, rong biển, thịt bò, cà rốt, dưa leo, trứng, sốt Bulgogi', 320, 14.00, 9.00, 38.00, 3.00, 'Vitamin B6, Vitamin A, Vitamin C', 30000.00, 15, 'thitnuong.webp', 8, '2025-03-06 16:24:20', 'GI27'),
(28, 'Mì Cay Hàn Quốc', 'Mì cay cấp độ, nước dùng đậm đà, topping đa dạng.', 'Mì, kim chi, xúc xích, nấm kim châm, chả cá, ớt bột, hành lá', 450, 12.00, 13.00, 65.00, 4.00, 'Vitamin B1, Vitamin C', 40000.00, 30, 'mycay.jpg', 9, '2025-03-06 16:25:55', 'MY28'),
(29, 'Mì Cay Hải Sản', 'Mì cay kết hợp tôm, mực, nghêu tươi ngon.', 'Mì, tôm, mực, nghêu, rau cải, nấm kim châm, sốt cay', 480, 20.00, 12.00, 60.00, 4.50, 'Vitamin B12, Vitamin C, Vitamin D', 55000.00, 19, 'haisan.webp', 9, '2025-03-06 16:26:52', 'MY29'),
(30, 'Mì Cay Phô Mai', 'Mì cay béo ngậy với lớp phô mai tan chảy.', 'Mì, phô mai mozzarella, kim chi, xúc xích, chả cá, hành lá', 500, 18.00, 15.00, 58.00, 3.80, 'Vitamin A, Vitamin B1, Vitamin C', 50000.00, 35, 'mycaypm.jpg', 9, '2025-03-06 16:27:38', 'MY30'),
(31, 'Cơm tấm sườn bì chả', 'Cơm tấm mềm thơm, ăn kèm sườn nướng, bì và chả trứng.', 'Cơm tấm, sườn nướng, bì, chả trứng, dưa leo, cà chua, hành phi', 650, 22.00, 18.00, 80.00, 3.20, 'Vitamin B1, Vitamin C, Vitamin A', 45000.00, 15, 'comtam.jpg', 4, '2025-03-07 00:15:27', 'CO31'),
(32, 'Cơm chiên dương châu', 'Cơm chiên vàng ươm với trứng, tôm, xúc xích và rau củ.', 'Cơm, trứng, tôm, xúc xích, cà rốt, đậu Hà Lan, hành lá', 420, 14.00, 12.00, 55.00, 3.50, 'Vitamin A, Vitamin B1, Vitamin C', 35000.00, 19, 'comchien.jpg', 4, '2025-03-07 00:16:48', 'CO32'),
(33, 'Bánh tráng nướng', '“Pizza Việt Nam” với trứng, ruốc, phô mai và hành phi.', 'Bánh tráng, trứng, phô mai, ruốc, hành lá, tương ớt, sốt mayonnaise', 280, 8.00, 10.00, 36.00, 2.00, 'Vitamin A, Vitamin B1', 20000.00, 20, 'banhtrang.jpg', 5, '2025-03-07 00:19:10', 'AN33'),
(34, 'Bắp xào bơ tôm', 'Hạt bắp dẻo, xào cùng bơ, tôm khô và hành lá.', 'Bắp, tôm khô, bơ, hành lá, đường, muối, tiêu', 250, 7.00, 9.00, 36.00, 3.00, 'Vitamin B1, Vitamin C', 25000.00, 28, 'ngo.jpg', 5, '2025-03-07 00:22:27', 'AN34'),
(35, 'Trà sữa matcha', 'Hương vị trà xanh Nhật Bản thơm dịu, kết hợp cùng sữa béo.', 'Bột matcha, sữa tươi, đường, trân châu', 280, 6.00, 7.00, 45.00, 1.50, 'Vitamin A, Vitamin D', 35000.00, 30, 'traxanh.webp', 6, '2025-03-07 00:26:28', 'NU35'),
(36, 'Cookies & Cream đá xay', 'Bánh Oreo nghiền mịn, kết hợp với sữa tươi và kem.', 'Bánh Oreo, sữa tươi, kem tươi, đá xay', 300, 5.00, 11.00, 40.00, 1.80, 'Vitamin D, Vitamin B12', 30000.00, 20, 'coki.jpg', 6, '2025-03-07 00:28:07', 'NU36'),
(37, 'Tokbokki hải sản', 'Kết hợp tôm, mực, nghêu cùng sốt cay đặc biệt.', 'Bánh gạo, tôm, mực, nghêu, hành lá, sốt cay', 380, 14.00, 8.00, 50.00, 3.20, 'Vitamin B12, Vitamin C', 40000.00, 19, 'tokhaisan.webp', 7, '2025-03-07 00:30:52', 'TO37'),
(38, 'Tokbokki chiên giòn', 'Bánh gạo lăn bột chiên xù giòn rụm, chấm sốt mayonnaise hoặc tương ớt.', 'Bánh gạo, bột chiên xù, dầu ăn, sốt mayonnaise', 350, 7.00, 12.00, 48.00, 2.00, 'Vitamin A, Vitamin B1', 30000.00, 30, 'tokchien.png', 7, '2025-03-07 00:32:55', 'TO38'),
(39, 'Gimbap nhân cá ngừ', 'Cơm cuộn với cá ngừ ngâm dầu, sốt mayonnaise, thanh cua và rau củ.', 'Cơm, cá ngừ ngâm dầu, sốt mayonnaise, rong biển, dưa leo', 330, 13.00, 9.00, 40.00, 2.50, 'Vitamin B12, Vitamin A', 30000.00, 20, 'cangu.jpg', 8, '2025-03-07 00:37:07', 'GI39'),
(40, 'Gimbap bò Bulgogi', 'Cơm cuộn kèm thịt bò xào sốt Bulgogi đậm đà.', 'Cơm, thịt bò, sốt Bulgogi, cà rốt, dưa leo, trứng, rong biển', 340, 14.00, 8.00, 42.00, 3.00, 'Vitamin B6, Vitamin C', 35000.00, 23, 'bo.jpg', 8, '2025-03-07 00:39:34', 'GI40'),
(41, 'Mì cay Tokbokki', 'Mì cay Hàn Quốc kèm bánh gạo dẻo dai, thấm đẫm nước dùng.', 'Mì, bánh gạo, kim chi, xúc xích, chả cá, hành lá', 480, 13.00, 14.00, 64.00, 4.20, 'Vitamin B1, Vitamin C', 45000.00, 17, 'mybanhgao.jpg', 9, '2025-03-07 00:42:17', 'MY41'),
(42, 'Mì cay bò', 'Mì cay đậm đà với thịt bò mềm, nấm kim châm và rau cải xanh.', 'Mì, thịt bò, nấm kim châm, rau cải, sốt cay', 490, 18.00, 13.00, 62.00, 4.50, 'Vitamin B6, Vitamin C', 50000.00, 30, 'mybo.jpg', 9, '2025-03-07 00:44:50', 'MY42'),
(45, 'Gà Teriyaki (Nhật Bản)', ' Gà áp chảo sốt ngọt mặn, bóng bẩy và hấp dẫn.', 'Ức gà, sốt teriyaki, dầu mè, hành lá', 320, 25.00, 10.00, 12.00, 1.50, 'Vitamin B6, Vitamin D', 45000.00, 20, 'gateri.jpg', 1, '2025-03-07 12:32:29', 'GA07'),
(69, 'Gà tandoori (Ấn Độ)', 'Đậm đà, cay nồng nhẹ, thơm mùi gia vị Ấn Độ.', 'Gà nguyên con, sữa chua, bột nghệ, gừng, tỏi, bột ớt, gia vị Ấn Độ', 350, 28.00, 11.00, 8.00, 1.80, 'Vitamin B6, Vitamin C', 45000.00, 16, '1741366410_ga-nuong-tandoori.webp', 1, '2025-03-07 16:53:30', 'GA08'),
(70, 'Cơm rang hải sản', 'Cơm chiên cùng tôm, mực, trứng và rau củ.', 'Cơm, tôm, mực, trứng, rau củ, hành lá, dầu ăn', 460, 16.00, 14.00, 60.00, 3.50, 'Vitamin A, Vitamin B1, Vitamin C', 50000.00, 12, '1741366782_maxresdefault.jpg', 4, '2025-03-07 16:59:42', 'CO06'),
(71, 'Cơm lươn Nhật (Unadon)', 'Cơm trắng ăn với lươn nướng sốt ngọt.', 'Cơm trắng, lươn nướng, sốt ngọt Nhật Bản', 490, 20.00, 14.00, 65.00, 2.50, 'Vitamin D, Vitamin B12', 35000.00, 19, '1741367104_Com-Luon-Unagi-Don.png', 4, '2025-03-07 17:05:04', 'CO07');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES
(1, 105, 'Đơn hàng #17 đã được xác nhận ✅', 1, '2025-09-19 02:18:35'),
(2, 105, 'Đơn hàng #17 đang được xử lý ????', 1, '2025-09-19 02:22:10'),
(3, 105, 'Đơn hàng #17 đã được giao cho đơn vị vận chuyển ????', 1, '2025-09-19 02:23:23'),
(4, 105, 'Đơn hàng #17 đã hoàn thành ????', 1, '2025-09-19 02:29:05'),
(5, 105, 'Đơn hàng #21 đã được xác nhận ✅', 1, '2025-09-19 02:32:25'),
(6, 105, 'Đơn hàng #23 đã được xác nhận ✅', 1, '2025-09-19 02:55:27'),
(7, 105, 'Đơn hàng #23 đang được xử lý 🔄', 1, '2025-09-19 02:56:44'),
(8, 105, 'Đơn hàng #23 đã được giao cho đơn vị vận chuyển 🚚', 1, '2025-09-19 03:00:40'),
(9, 105, 'Đơn hàng #24 đã được xác nhận ✅', 1, '2025-09-19 03:02:39'),
(10, 105, 'Đơn hàng #24 đang được xử lý 🔄', 1, '2025-09-19 03:02:55'),
(11, 105, 'Đơn hàng #24 đang được giao hàn, quý khách vui lòng chú ý điện thoại', 1, '2025-09-19 03:03:28'),
(12, 105, 'Đơn hàng #24 đã hoàn thành 🎉', 1, '2025-09-19 03:06:47'),
(13, 105, 'Đơn hàng #27 đang được chuẩn bị', 1, '2025-09-21 15:15:01'),
(14, 105, 'Đơn hàng #32 đã được xác nhận ✅', 1, '2025-09-21 15:18:59'),
(15, 105, 'Đơn hàng #32 đang giao hàng 🚚, vui lòng chú ý điện thoại', 1, '2025-09-21 15:36:15'),
(16, 105, 'Đơn hàng #27 đang giao hàng 🚚, vui lòng chú ý điện thoại', 1, '2025-09-21 15:36:17'),
(17, 105, 'Đơn hàng #23 đã hoàn thành 🎉', 1, '2025-09-21 15:37:15'),
(18, 105, 'Đơn hàng #27 đã hoàn thành 🎉', 1, '2025-09-21 15:37:16'),
(19, 105, 'Đơn hàng #32 đã hoàn thành 🎉', 1, '2025-09-21 15:37:20'),
(20, 105, 'Đơn hàng #33 đã được xác nhận', 1, '2025-09-21 15:45:01'),
(21, 105, 'Đơn hàng #34 đã được xác nhận', 1, '2025-09-21 15:49:03'),
(22, 105, 'Đơn hàng #34 đang giao hàng, vui lòng chú ý điện thoại', 1, '2025-09-21 15:50:38');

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
  `payment_method` enum('cod','zalopay','vnpay') NOT NULL DEFAULT 'cod',
  `order_status` enum('waiting','pending_payment','paid','failed','processing','shipped','completed','canceled') NOT NULL DEFAULT 'waiting',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `shipping_fee` decimal(10,2) DEFAULT NULL,
  `final_total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `fullname`, `phone`, `address`, `total_price`, `discount_amount`, `payment_method`, `order_status`, `created_at`, `shipping_fee`, `final_total`) VALUES
(1, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 20, Giáp Bát, Hoàng Mai', 50000.00, 0.00, 'cod', 'completed', '2025-09-08 15:05:09', 55000.00, 105000.00),
(2, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 30, Quảng An, Tây Hồ', 287000.00, 143500.00, 'cod', 'completed', '2025-09-11 14:01:19', 30000.00, 173500.00),
(3, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 10, gần khu Bách Kinh Xây, Bách Khoa, Hai Bà Trưng', 135000.00, 0.00, 'cod', 'completed', '2025-09-12 04:01:51', 45000.00, 180000.00),
(4, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 22, Bưởi, Tây Hồ', 30000.00, 0.00, 'cod', 'completed', '2025-09-12 04:07:06', 30000.00, 60000.00),
(5, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 40, Trúc Bạch, Ba Đình', 300000.00, 150000.00, 'cod', 'completed', '2025-09-12 05:19:19', 35000.00, 185000.00),
(17, 105, 'Dương Thanh Dịu', '0336697915', '20, Phúc Xá, Ba Đình', 72000.00, 0.00, 'zalopay', 'completed', '2025-09-12 15:11:13', 35000.00, 107000.00),
(18, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 10, Bưởi, Tây Hồ', 35000.00, 0.00, 'zalopay', 'canceled', '2025-09-12 15:20:28', 30000.00, 65000.00),
(19, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 20, Liên Mạc, Bắc Từ Liêm', 45000.00, 0.00, 'zalopay', 'canceled', '2025-09-12 15:22:04', 0.00, 45000.00),
(20, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 30, Hạ Đình, Thanh Xuân', 90000.00, 0.00, 'cod', 'completed', '2025-09-18 16:05:58', 25000.00, 115000.00),
(21, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 20, Nhật Tân, Tây Hồ', 45000.00, 0.00, 'cod', 'canceled', '2025-09-19 02:32:12', 30000.00, 75000.00),
(23, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 40, Dịch Vọng Hậu, Cầu Giấy', 45000.00, 0.00, 'cod', 'completed', '2025-09-19 02:53:48', 15000.00, 60000.00),
(24, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 31, Giáp Bát, Hoàng Mai', 100000.00, 0.00, 'cod', 'completed', '2025-09-19 02:59:59', 55000.00, 155000.00),
(27, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 111, Trúc Bạch, Ba Đình', 70000.00, 0.00, 'cod', 'completed', '2025-09-20 15:30:43', 35000.00, 105000.00),
(32, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 20, Bồ Đề, Long Biên', 90000.00, 0.00, 'zalopay', 'completed', '2025-09-20 15:58:05', 60000.00, 150000.00),
(33, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 20, Hạ Đình, Thanh Xuân', 85000.00, 0.00, 'zalopay', 'completed', '2025-09-21 15:41:46', 25000.00, 110000.00),
(34, 105, 'Dương Thanh Dịu', '0336697915', 'Số nhà 22, Nhật Tân, Tây Hồ', 180000.00, 0.00, 'cod', 'completed', '2025-09-21 15:43:43', 30000.00, 210000.00);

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
(1, 1, 70, 1, 50000.00, 50000.00),
(2, 2, 71, 1, 35000.00, 35000.00),
(3, 2, 69, 1, 36000.00, 36000.00),
(4, 2, 12, 3, 72000.00, 216000.00),
(5, 3, 31, 3, 45000.00, 135000.00),
(6, 4, 17, 1, 30000.00, 30000.00),
(19, 17, 12, 1, 72000.00, 72000.00),
(20, 18, 18, 1, 35000.00, 35000.00),
(21, 19, 31, 1, 45000.00, 45000.00),
(23, 21, 31, 1, 45000.00, 45000.00),
(25, 23, 31, 1, 45000.00, 45000.00),
(26, 24, 11, 1, 100000.00, 100000.00),
(29, 27, 40, 2, 35000.00, 70000.00),
(34, 32, 12, 1, 90000.00, 90000.00),
(35, 33, 41, 1, 45000.00, 45000.00),
(36, 33, 37, 1, 40000.00, 40000.00),
(37, 34, 9, 3, 60000.00, 180000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `permissions`
--

CREATE TABLE `permissions` (
  `permission_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `display_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `permissions`
--

INSERT INTO `permissions` (`permission_id`, `name`, `display_name`, `description`) VALUES
(1, 'manage_products', 'Quản lý sản phẩm', NULL),
(2, 'manage_orders', 'Quản lý đơn hàng', NULL),
(3, 'manage_customers', 'Quản lý khách hàng', NULL),
(4, 'manage_cart', 'Quản lý giỏ hàng', NULL),
(5, 'manage_promotions', 'Quản lý khuyến mãi', NULL),
(6, 'manage_revenue', 'Quản lý doanh thu', NULL),
(7, 'manage_reviews', 'Quản lý đánh giá', NULL),
(8, 'manage_delivery', 'Quản lý giao hàng', NULL),
(9, 'manage_posts', 'Quản lý bài viết', NULL),
(10, 'manage_shipper', 'Quản lý shipper', '');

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
  `apply_type` enum('order','food') NOT NULL DEFAULT 'order',
  `min_order_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `promotions`
--

INSERT INTO `promotions` (`id`, `title`, `code`, `description`, `discount_percent`, `apply_type`, `min_order_amount`, `start_date`, `end_date`, `status`) VALUES
(2, 'Mua 1 Gà Tặng 1 Gà', 'KM26781', 'Chỉ áp dụng vào thứ 6 hàng tuần.', 50, 'order', 100000.00, '2025-03-15', '2025-03-15', 'active'),
(5, 'Quốc khánh 2-9', 'KMDLDT0209', 'Mừng 80 năm ngày quốc khánh 2-9 cửa hàng sẽ giảm toàn bộ 50% toàn bộ đơn hàng trên 200k tối đa 100k', 50, 'order', 200000.00, '2025-09-01', '2025-09-30', 'active'),
(6, 'Ưu đãi tháng 9 Gà rán vàTokbokki', 'KMGA12', 'Giảm giá đặc biệt cho các món gà và món Hàn Quốc. Nhanh tay đặt ngay!', 20, 'food', 0.00, '2025-09-01', '2025-09-15', 'active');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `promotion_foods`
--

CREATE TABLE `promotion_foods` (
  `id` int(11) NOT NULL,
  `promotion_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `promotion_foods`
--

INSERT INTO `promotion_foods` (`id`, `promotion_id`, `food_id`) VALUES
(6, 6, 3),
(7, 6, 1),
(8, 6, 11),
(9, 6, 2),
(10, 6, 12),
(11, 6, 69),
(12, 6, 45);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `food_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `reply` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `reviews`
--

INSERT INTO `reviews` (`id`, `order_id`, `user_id`, `food_id`, `rating`, `comment`, `reply`, `created_at`, `updated_at`, `status`) VALUES
(6, 2, 105, 71, 4, 'Món ăn ngon nhưng tôi thấy hơi mặn', NULL, '2025-09-12 02:03:07', '2025-09-12 02:06:31', 'pending'),
(7, 2, 105, 69, 3, 'Gà cay quá, sẽ không mua lại', NULL, '2025-09-12 02:05:24', '2025-09-12 02:05:24', 'pending'),
(8, 2, 105, 12, 5, 'Gà sốt hành ngon quá trời, sẽ ủng hộ lại nhiều', 'Xin chân thành cảm ơn', '2025-09-12 02:06:31', '2025-09-12 06:17:19', 'approved');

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
-- Cấu trúc bảng cho bảng `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `hire_date` date DEFAULT curdate(),
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `staff`
--

INSERT INTO `staff` (`staff_id`, `user_id`, `full_name`, `phone`, `address`, `hire_date`, `status`) VALUES
(1, 106, 'Nguyễn Thị Trang', '0345213310', 'Cầu Giấy, Hà Nội', '2025-08-06', 'active');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `staff_permissions`
--

CREATE TABLE `staff_permissions` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `role` enum('customer','admin','staff') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL,
  `status` enum('active','inactive','banned') DEFAULT 'active',
  `total_spent` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`user_id`, `name`, `gender`, `dob`, `email`, `password`, `phone`, `address`, `membership`, `role`, `created_at`, `last_login`, `status`, `total_spent`) VALUES
(100, 'Admin', NULL, NULL, 'admin@gmail.com', '$2y$10$rEYzRhRj7NxuW/NfLAVL3uyy90LLxEl4dn.E7Sj3AJNNkJBtoJtj.', '0345315505', 'HN', '', 'admin', '0000-00-00 00:00:00', NULL, 'active', 0.00),
(105, 'Dương Thanh Dịu', 'female', '2004-11-19', 'diuhd@gmail.com', '$2y$10$JN2x6nHc9oG0YrkY/PF8d.4zvR6HT8gco6WWol3SqogFulXgrz/dm', '0336697915', 'Mai Dịch, Cầu Giấy, Hà Nội', 'Thường', 'customer', '2025-09-05 15:00:04', NULL, 'active', 0.00),
(106, '', NULL, NULL, 'trang@gmail.com', '$2y$10$tzT6p/AMkT6v9fGjq079ouq9fvdN/v.6y1boJcqRBORsMIzc0n9B6', NULL, NULL, 'Thường', 'staff', '2025-09-07 13:38:38', NULL, 'active', 0.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user_permissions`
--

CREATE TABLE `user_permissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `user_permissions`
--

INSERT INTO `user_permissions` (`id`, `user_id`, `permission_id`) VALUES
(1, 106, 1),
(2, 106, 2),
(3, 106, 3),
(4, 106, 4),
(5, 106, 5),
(6, 106, 7),
(7, 106, 8);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `admin_notifications`
--
ALTER TABLE `admin_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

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
-- Chỉ mục cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `orders_ibfk_1` (`user_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `food_id` (`food_id`);

--
-- Chỉ mục cho bảng `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`permission_id`);

--
-- Chỉ mục cho bảng `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD UNIQUE KEY `code_2` (`code`);

--
-- Chỉ mục cho bảng `promotion_foods`
--
ALTER TABLE `promotion_foods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `promotion_id` (`promotion_id`),
  ADD KEY `food_id` (`food_id`);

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
-- Chỉ mục cho bảng `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `staff_permissions`
--
ALTER TABLE `staff_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_id` (`staff_id`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `admin_notifications`
--
ALTER TABLE `admin_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `delivery_order`
--
ALTER TABLE `delivery_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `foods`
--
ALTER TABLE `foods`
  MODIFY `food_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT cho bảng `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT cho bảng `permissions`
--
ALTER TABLE `permissions`
  MODIFY `permission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `promotion_foods`
--
ALTER TABLE `promotion_foods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `shippers`
--
ALTER TABLE `shippers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `staff_permissions`
--
ALTER TABLE `staff_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT cho bảng `user_permissions`
--
ALTER TABLE `user_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `admin_notifications`
--
ALTER TABLE `admin_notifications`
  ADD CONSTRAINT `admin_notifications_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `foods` (`food_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `delivery_order`
--
ALTER TABLE `delivery_order`
  ADD CONSTRAINT `delivery_order_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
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
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `foods` (`food_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `promotion_foods`
--
ALTER TABLE `promotion_foods`
  ADD CONSTRAINT `promotion_foods_ibfk_1` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `promotion_foods_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `foods` (`food_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `staff_permissions`
--
ALTER TABLE `staff_permissions`
  ADD CONSTRAINT `staff_permissions_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `staff_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`permission_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD CONSTRAINT `user_permissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`permission_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
