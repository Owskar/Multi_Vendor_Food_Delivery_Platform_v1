-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 19, 2025 at 08:13 AM
-- Server version: 8.0.43
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `food_delivery`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `address_id` int NOT NULL,
  `user_id` int NOT NULL,
  `address_line` varchar(255) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`address_id`, `user_id`, `address_line`, `city`, `state`, `zip_code`, `latitude`, `longitude`) VALUES
(1, 12, '580, Main Street', 'Mumbai', 'Maharashtra', '412323', NULL, NULL),
(2, 17, 'Peth Vadgaon 4116112, Kolhapur, Maharashtra', 'Kolhapur', 'Maharashtra', '416112', NULL, NULL),
(3, 21, '5960 W 85th Pl', 'Los Angeles', 'California(CA)', '90045', NULL, NULL),
(4, 21, '10869 Leitner Creek', 'Bonita Springs', 'Florida(FL)', '34135', NULL, NULL),
(5, 21, '871 Haunani Pl', 'Wailuku', 'Hawaii(HI)', '96793', NULL, NULL),
(6, 17, 'Near Sai Hotel, Vathar tarf Vagaon', 'Kolhapur', 'Maharashtra', '416141', NULL, NULL),
(7, 19, 'Peth Vadgaon 4116112, Kolhapur, Maharashtra', 'Kolhapur', 'Maharashtra', '400001', NULL, NULL),
(8, 12, 'Tandulwadi 4116112, Kolhapur, Maharashtra', 'Kolhapur', 'Maharashtra', '400001', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `description`) VALUES
(1, 'Pizza', 'All types of pizzas'),
(2, 'Burger', 'Chicken & Veg burgers'),
(3, 'Snacks & Breakfast', 'French fries, onion rings, rolls'),
(4, 'Salad', 'Fresh salads'),
(5, 'Dessert', 'Brownies, ice creams'),
(6, 'Beverages', 'Cold drinks, juices'),
(7, 'South Indian', 'Dosa,Idli,Vada,Sambar,Biryani'),
(8, 'Rice', 'Rice,Veg & Non-veg Biryani,pulaow'),
(9, 'Indian Breads', 'Roti, naan'),
(10, 'Curries', 'Butter chicken, chole bhature'),
(11, 'Sandwiches', 'All types of sandwiches,toast'),
(12, 'Soup', 'All types of soup');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `coupon_id` int NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_percent` decimal(5,2) NOT NULL,
  `valid_from` date NOT NULL,
  `valid_to` date NOT NULL,
  `max_usage` int DEFAULT '100'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_assignments`
--

CREATE TABLE `delivery_assignments` (
  `assignment_id` int NOT NULL,
  `order_id` int NOT NULL,
  `partner_id` int NOT NULL,
  `assigned_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `delivery_status` enum('assigned','picked_up','delivered') DEFAULT 'assigned'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_partners`
--

CREATE TABLE `delivery_partners` (
  `partner_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `vehicle_type` varchar(50) DEFAULT NULL,
  `status` enum('available','busy','offline') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `item_id` int NOT NULL,
  `restaurant_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(2000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `category` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `rating` decimal(2,1) DEFAULT '0.0',
  `is_veg` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`item_id`, `restaurant_id`, `name`, `description`, `price`, `image_url`, `category`, `created_at`, `rating`, `is_veg`) VALUES
(1, 3, 'Chocolate Brownie', 'Rich chocolate brownie with ice cream.', 129.00, 'chocolate_brownie.jpg', 5, '2025-09-26 06:30:00', 4.5, 1),
(2, 3, 'Chocolate Cake', 'Soft chocolate cake with frosting.', 149.00, 'chocolate_cake.jpg', 5, '2025-09-26 06:30:00', 3.8, 1),
(3, 3, 'Ice Cream Scoop', 'Vanilla, chocolate, or strawberry scoop.', 99.00, 'ice_cream_scoop.jpg', 5, '2025-09-26 06:30:00', 4.9, 1),
(4, 3, 'Mango Lassi', 'Refreshing mango yogurt drink with cardamom.', 99.00, 'mango_lassi.jpg', 6, '2025-09-26 06:30:00', 4.5, 1),
(5, 3, 'Cold Coffee', 'Chilled coffee with milk and ice cream.', 129.00, 'cold_coffee.jpg', 6, '2025-09-26 06:30:00', 4.3, 1),
(6, 4, 'Masala Dosa', 'Crispy dosa filled with spiced potato masala.', 149.00, 'masala_dosa.jpg', 7, '2025-09-26 06:30:00', 4.8, 1),
(7, 4, 'Idli Sambar', 'Steamed rice cakes served with sambar and chutney.', 99.00, 'idli_sambar.jpg', 7, '2025-09-26 06:30:00', 4.5, 1),
(8, 14, 'Vada Pav', 'Spicy potato fritter in a bun.', 25.00, 'vada_pav.jpg', 3, '2025-09-26 06:30:00', 4.7, 1),
(9, 14, 'Pav Bhaji', 'Spiced vegetable mash served with buttered bread.', 100.00, 'pav_bhaji.jpg', 3, '2025-09-26 06:30:00', 5.0, 1),
(10, 5, 'Chicken Biryani', 'Aromatic basmati rice with tender chicken pieces and spices.', 349.00, 'chicken_biryani.jpg', 8, '2025-09-26 06:30:00', 4.1, 0),
(11, 5, 'Veg Biryani', 'Basmati rice cooked with mixed vegetables and spices.', 299.00, 'veg_biryani.jpg', 8, '2025-09-26 06:30:00', 4.9, 1),
(12, 5, 'Paneer Butter Masala', 'Soft paneer cubes in creamy tomato gravy.', 249.00, 'paneer_butter_masala.jpg', 9, '2025-09-26 06:30:00', 4.5, 1),
(13, 5, 'Dal Tadka', 'Yellow lentils tempered with ghee and spices.', 179.00, 'dal_tadka.jpg', 9, '2025-09-26 06:30:00', 4.2, 1),
(14, 6, 'Roti', 'Whole wheat flatbread, perfect with curries.', 25.00, 'roti.jpg', 9, '2025-09-26 06:30:00', 4.0, 1),
(15, 6, 'Naan', 'Soft Indian flatbread baked in tandoor.', 35.00, 'naan.jpg', 9, '2025-09-26 06:30:00', 4.5, 1),
(16, 6, 'Butter Chicken', 'Tender chicken in rich buttery tomato sauce.', 349.00, 'butter_chicken.jpg', 10, '2025-09-26 06:30:00', 3.9, 0),
(17, 14, 'Chole Bhature', 'Spicy chickpeas served with fried bread.', 199.00, 'chole_bhature.jpg', 10, '2025-09-26 06:30:00', 4.5, 1),
(18, 7, 'Fish Curry', 'Fish cooked in flavorful coconut curry.', 329.00, 'fish_curry.jpg', 10, '2025-09-26 06:30:00', 4.2, 0),
(19, 6, 'Paneer Tikka', 'Grilled paneer cubes marinated in spices.', 219.00, 'paneer_tikka.jpg', 10, '2025-09-26 06:30:00', 4.0, 1),
(20, 6, 'Chicken Tikka', 'Grilled chicken chunks marinated with yogurt and spices.', 249.00, 'chicken_tikka.jpg', 10, '2025-09-26 06:30:00', 4.5, 0),
(21, 14, 'Spring Rolls', 'Vegetable rolls deep fried to crisp.', 129.00, 'spring_rolls.jpg', 3, '2025-09-26 06:30:00', 4.9, 1),
(22, 14, 'Veg Momos', 'Steamed dumplings filled with vegetables.', 119.00, 'veg_momos.jpg', 3, '2025-09-26 06:30:00', 4.8, 1),
(23, 14, 'Chicken Momos', 'Steamed dumplings filled with chicken.', 149.00, 'chicken_momos.jpg', 3, '2025-09-26 06:30:00', 4.2, 0),
(24, 14, 'Pizza Slice', 'Single slice of your favorite pizza.', 25.00, 'pizza_slice.jpg', 1, '2025-09-26 06:30:00', 4.0, 1),
(25, 14, 'Cold Drink', 'Coca Cola,Refreshing and Delicious Taste', 49.00, 'cold_drink.jpg', 6, '2025-09-26 06:30:00', 4.5, 1),
(26, 15, 'Lemonade', 'Freshly squeezed lemonade.', 59.00, 'lemonade.jpg', 6, '2025-09-26 06:30:00', 4.0, 1),
(27, 8, 'Veg Sandwich', 'Fresh vegetables with cheese in bread slices.', 129.00, 'veg_sandwich.jpg', 11, '2025-09-26 06:30:00', 4.8, 1),
(28, 8, 'Grilled Sandwich', 'Grilled sandwich with vegetables and cheese.', 149.00, 'grilled_sandwich.jpg', 11, '2025-09-26 06:30:00', 4.2, 1),
(29, 8, 'Paneer Sandwich', 'Grilled sandwich with spiced paneer filling.', 159.00, 'paneer_sandwich.jpg', 11, '2025-09-26 06:30:00', 4.8, 1),
(30, 8, 'Chicken Sandwich', 'Grilled chicken sandwich with lettuce and mayo.', 179.00, 'chicken_sandwich.jpg', 11, '2025-09-26 06:30:00', 4.5, 0),
(31, 9, 'Veg Pasta', 'Pasta with tomato and mixed vegetables.', 199.00, 'veg_pasta.jpg', 1, '2025-09-26 06:30:00', 4.9, 1),
(32, 9, 'Chicken Pasta', 'Pasta tossed with chicken and creamy sauce.', 249.00, 'chicken_pasta.jpg', 1, '2025-09-26 06:30:00', 4.8, 0),
(33, 14, 'Garlic Bread', 'Baked bread with garlic butter.', 99.00, 'garlic_bread.jpg', 3, '2025-09-26 06:30:00', 4.2, 1),
(34, 14, 'Cheese Garlic Bread', 'Baked bread with garlic butter and melted cheese.', 129.00, 'cheese_garlic_bread.jpg', 3, '2025-09-26 06:30:00', 4.0, 1),
(35, 14, 'Masala Maggi', 'Instant noodles with spicy masala flavor.', 79.00, 'masala_maggi.jpg', 3, '2025-09-26 06:30:00', 4.5, 1),
(36, 10, 'Paneer Wrap', 'Wrap filled with paneer and veggies.', 149.00, 'paneer_wrap.jpg', 3, '2025-09-26 06:30:00', 4.0, 1),
(37, 10, 'Chicken Wrap', 'Wrap filled with grilled chicken and veggies.', 169.00, 'chicken_wrap.jpg', 3, '2025-09-26 06:30:00', 4.8, 0),
(38, 10, 'Veg Soup', 'Hot vegetable soup with herbs.', 99.00, 'veg_soup.jpg', 12, '2025-09-26 06:30:00', 4.2, 1),
(39, 10, 'Chicken Soup', 'Hot chicken soup with spices.', 129.00, 'chicken_soup.jpg', 12, '2025-09-26 06:30:00', 4.8, 0),
(40, 15, 'Fruit Salad', 'Fresh seasonal fruits in a bowl.', 149.00, 'fruit_salad.jpg', 4, '2025-09-26 06:30:00', 4.5, 1),
(41, 11, 'Margherita Pizza', 'Classic cheese and tomato pizza with fresh basil.', 299.00, 'margherita_pizza.jpg', 1, '2025-09-28 17:57:09', 4.1, 1),
(42, 11, 'Pepperoni Pizza', 'Pizza topped with pepperoni slices and cheese.', 395.00, 'pepperoni_pizza.jpg', 1, '2025-09-28 17:58:05', 4.5, 1),
(43, 11, 'Veggie Pizza', 'Loaded with bell peppers, onions, and olives', 329.00, 'veggie_pizza.jpg', 1, '2025-09-30 13:26:28', 4.3, 1),
(44, 1, 'Veg Burger', 'Crispy veggie patty with lettuce and cheese', 149.00, 'veg_burgur.jpg', 2, '2025-09-30 13:29:38', 5.0, 1),
(45, 1, 'French Fries', 'Golden fried potato sticks with salt.', 99.00, 'french_fries.jpg', 3, '2025-09-30 16:17:53', 4.0, 1),
(46, 15, 'Avocado Toast', 'Whole grain toast topped with avocado and seeds', 150.00, 'avocado_toast.jpg', 11, '2025-10-01 15:33:35', 5.0, 1),
(47, 15, 'Quinoa Salad', 'Protein-rich quinoa with veggies and olive oil', 180.00, 'quinoa_salad.jpg', 4, '2025-10-01 15:38:42', 4.0, 1),
(48, 15, 'Beetroot Juice', 'Mixed fresh beetroot and a touch of lemon', 50.00, 'beetroot_juice.jpg', 6, '2025-10-01 15:44:23', 4.0, 1),
(49, 15, 'Buddha Bowl', 'Brown rice, roasted veggies, chickpeas & tahini', 120.00, 'buddha_bowel.jpg', 8, '2025-10-02 04:46:11', 5.0, 1),
(50, 15, 'Greek Salad', 'Refreshing blend of tomatoes, crisp cucumbers, and tangy feta cheese.', 230.00, 'greek_salad.jpg', 4, '2025-10-02 04:47:54', 5.0, 1),
(51, 3, 'Orange Cake', 'Fresh orange juice and zest, it\'s soft, tender, and packed with vibrant flavor.', 150.00, 'orange_cake.jpg', 5, '2025-10-02 04:50:25', 4.0, 1),
(52, 5, 'Vegetable Biryani', 'Indian dish with spiced basmati rice and a thick, fragrant vegetable gravy.', 199.00, 'vegetable_biryani.jpg', 8, '2025-10-02 04:54:54', 5.0, 1),
(56, 16, 'Puran Poli', 'A traditional Indian sweet flatbread stuffed with a sweet, spiced lentil filling', 35.00, 'puranpoli.png', 9, '2025-10-07 09:38:02', 5.0, 1),
(57, 16, 'Varan Bhaat', 'Comforting Maharashtrian dish consisting of simple, mild lentil stew (varan) served with steamed rice (bhaat), often finished with a dollop of ghee.', 40.00, 'varan_bhaat.png', 8, '2025-10-07 09:47:40', 5.0, 1),
(58, 16, 'Maha Naived Thali', 'complete meal consisting of a variety of small dishes, served on a round metal platter or sometimes a banana leaf.', 250.00, 'maha_thali.jpeg', 9, '2025-10-07 09:53:08', 5.0, 1),
(60, 16, 'Modak', 'Indian sweet dumpling consisting of a steamed rice flour outer layer and a sweet coconut-jaggery filling.', 45.00, 'modak.png', 5, '2025-10-07 11:23:03', 5.0, 1),
(61, 16, 'Kothimbir Vadi', 'flavorful Maharashtrian snack made from spiced gram flour and fresh coriander, which is steamed and then typically fried until crispy.', 40.00, 'kothimbir_vadi.png', 3, '2025-10-07 13:27:23', 4.8, 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int NOT NULL,
  `user_id` int NOT NULL,
  `type` enum('order','promo','system') NOT NULL,
  `message` text NOT NULL,
  `status` enum('sent','read') DEFAULT 'sent',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `restaurant_id` int NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','preparing','out_for_delivery','delivered','cancelled') DEFAULT 'pending',
  `payment_method` enum('card','upi','net_banking','cod') DEFAULT 'cod',
  `order_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `delivery_time` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `restaurant_id`, `total_amount`, `status`, `payment_method`, `order_time`, `delivery_time`) VALUES
(5, 3, 1, 278.00, 'pending', 'cod', '2025-10-05 15:48:18', NULL),
(6, 3, 8, 149.00, 'pending', 'cod', '2025-10-05 15:49:54', NULL),
(7, 12, 4, 219.00, 'pending', 'cod', '2025-10-05 16:39:25', NULL),
(8, 12, 3, 25.00, 'pending', 'cod', '2025-10-05 16:39:25', NULL),
(63, 21, 15, 420.00, 'pending', 'cod', '2025-10-07 06:52:42', NULL),
(76, 17, 3, 149.00, 'pending', 'upi', '2025-10-07 08:23:07', NULL),
(77, 17, 16, 85.00, 'pending', 'cod', '2025-10-07 16:13:03', NULL),
(78, 19, 1, 99.00, 'pending', 'cod', '2025-10-08 08:26:48', NULL),
(82, 20, 15, 150.00, 'pending', 'cod', '2025-10-16 07:57:23', NULL),
(83, 17, 15, 50.00, 'pending', 'card', '2025-10-19 05:19:44', NULL),
(84, 19, 15, 580.00, 'pending', 'cod', '2025-10-19 05:44:56', NULL),
(85, 12, 15, 559.00, 'pending', 'cod', '2025-10-19 05:46:58', NULL),
(86, 17, 16, 325.00, 'pending', 'cod', '2025-10-19 05:52:32', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int NOT NULL,
  `order_id` int NOT NULL,
  `item_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `item_id`, `quantity`, `price`) VALUES
(1, 5, 2, 1, 149.00),
(2, 5, 1, 1, 129.00),
(3, 6, 40, 1, 149.00),
(4, 7, 19, 1, 219.00),
(5, 8, 14, 1, 25.00),
(68, 63, 49, 1, 120.00),
(69, 63, 46, 2, 150.00),
(83, 76, 2, 1, 149.00),
(84, 77, 60, 1, 45.00),
(85, 77, 61, 1, 40.00),
(86, 78, 45, 1, 99.00),
(91, 82, 46, 1, 150.00),
(92, 83, 48, 1, 50.00),
(93, 84, 49, 1, 120.00),
(94, 84, 48, 1, 50.00),
(95, 84, 50, 1, 230.00),
(96, 84, 47, 1, 180.00),
(97, 85, 50, 1, 230.00),
(98, 85, 47, 1, 180.00),
(99, 85, 40, 1, 149.00),
(100, 86, 61, 1, 40.00),
(101, 86, 58, 1, 250.00),
(102, 86, 56, 1, 35.00);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int NOT NULL,
  `order_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('success','failed','refunded') DEFAULT 'success',
  `transaction_id` varchar(100) DEFAULT NULL,
  `payment_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `customer_id`, `amount`, `status`, `transaction_id`, `payment_date`) VALUES
(1, 5, 3, 278.00, 'success', NULL, '2025-10-05 15:48:18'),
(2, 6, 3, 149.00, 'success', NULL, '2025-10-05 15:49:54'),
(3, 7, 12, 219.00, 'success', NULL, '2025-10-05 16:39:25'),
(4, 8, 12, 25.00, 'success', NULL, '2025-10-05 16:39:25'),
(58, 63, 21, 420.00, 'success', NULL, '2025-10-07 06:52:42'),
(71, 76, 17, 149.00, 'success', NULL, '2025-10-07 08:23:07'),
(72, 77, 17, 85.00, 'success', NULL, '2025-10-07 16:13:03'),
(73, 78, 19, 99.00, 'success', NULL, '2025-10-08 08:26:48'),
(77, 82, 20, 150.00, 'success', NULL, '2025-10-16 07:57:23'),
(78, 83, 17, 50.00, 'success', NULL, '2025-10-19 05:19:44'),
(79, 84, 19, 580.00, 'success', NULL, '2025-10-19 05:44:56'),
(80, 85, 12, 559.00, 'success', NULL, '2025-10-19 05:46:58'),
(81, 86, 17, 325.00, 'success', NULL, '2025-10-19 05:52:32');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `promo_id` int NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text,
  `image_url` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `restaurants`
--

CREATE TABLE `restaurants` (
  `restaurant_id` int NOT NULL,
  `user_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `subscription_plan` int DEFAULT NULL,
  `status` enum('pending','active','suspended') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restaurants`
--

INSERT INTO `restaurants` (`restaurant_id`, `user_id`, `name`, `address`, `contact`, `subscription_plan`, `status`, `created_at`) VALUES
(1, 2, 'Burger Corner', '45 Park Avenue', '2345678901', 2, 'active', '2025-09-26 06:40:00'),
(2, 3, 'Salad Station', '78 Market Street', '3456789012', 1, 'active', '2025-09-26 06:50:00'),
(3, 4, 'Dessert Delight', '56 Baker Street', '4567890123', 2, 'active', '2025-09-26 07:00:00'),
(4, 5, 'Dosa Point', '12 South Street', '5678901234', 1, 'active', '2025-09-26 07:10:00'),
(5, 6, 'Biryani House', '34 East Street', '6789012345', 2, 'active', '2025-09-26 07:20:00'),
(6, 7, 'Indian Tandoor', '90 West Street', '7890123456', 1, 'active', '2025-09-26 07:30:00'),
(7, 8, 'Rice & Curry', '23 North Street', '8901234567', 2, 'active', '2025-09-26 07:40:00'),
(8, 9, 'Sandwich Shack', '67 Central Street', '9012345678', 1, 'active', '2025-09-26 07:50:00'),
(9, 10, 'Pasta Palace', '89 Hill Street', '0123456789', 2, 'active', '2025-09-26 08:00:00'),
(10, 11, 'Wrap & Soup', '11 River Road', '1234509876', 1, 'active', '2025-09-26 08:10:00'),
(11, 1, 'Test Restaurant', '123 Main St', '9876543210', 1, 'active', '2025-09-27 13:04:54'),
(12, 1, 'Pizza Palace', '123 Main St', '9876543210', 1, 'active', '2025-09-26 06:30:00'),
(13, 2, 'Burger Hub', '456 Market Rd', '9876543211', 1, 'active', '2025-09-26 06:30:00'),
(14, 3, 'Snack Corner', '789 Food Lane', '9876543212', 1, 'active', '2025-09-26 06:30:00'),
(15, 18, 'Healthy Bowl', '101 Wellness Ave', '9876543213', 1, 'active', '2025-09-26 06:30:00'),
(16, 19, 'Veg Vishwa', '501 Narayan Peth', '7304220932', 1, 'active', '2025-10-04 05:40:02'),
(18, 23, 'Kalyani\'s Kitchen', '455 Takala Naka', '9997887907', 1, 'active', '2025-10-13 15:28:46');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int NOT NULL,
  `user_id` int NOT NULL,
  `restaurant_id` int NOT NULL,
  `rating` tinyint NOT NULL,
  `comment` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `plan_id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration` int NOT NULL COMMENT 'Duration in months',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`plan_id`, `name`, `price`, `duration`, `created_at`) VALUES
(1, 'Basic', 499.00, 1, '2025-09-26 06:30:00'),
(2, 'Standard', 999.00, 3, '2025-09-26 06:30:00'),
(3, 'Premium', 1499.00, 6, '2025-09-26 06:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `support_requests`
--

CREATE TABLE `support_requests` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `order_id` int DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('Pending','In Progress','Resolved') DEFAULT 'Pending',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `temp_restaurants`
--

CREATE TABLE `temp_restaurants` (
  `restaurant_id` int NOT NULL DEFAULT '0',
  `user_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `subscription_plan` int DEFAULT NULL,
  `status` enum('pending','active','suspended') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `temp_restaurants`
--

INSERT INTO `temp_restaurants` (`restaurant_id`, `user_id`, `name`, `address`, `contact`, `subscription_plan`, `status`, `created_at`) VALUES
(4, 2, 'Burger Corner', '45 Park Avenue', '2345678901', 2, 'active', '2025-09-26 06:40:00'),
(5, 3, 'Salad Station', '78 Market Street', '3456789012', 1, 'active', '2025-09-26 06:50:00'),
(6, 4, 'Dessert Delight', '56 Baker Street', '4567890123', 2, 'active', '2025-09-26 07:00:00'),
(7, 5, 'Dosa Point', '12 South Street', '5678901234', 1, 'active', '2025-09-26 07:10:00'),
(8, 6, 'Biryani House', '34 East Street', '6789012345', 2, 'active', '2025-09-26 07:20:00'),
(9, 7, 'Indian Tandoor', '90 West Street', '7890123456', 1, 'active', '2025-09-26 07:30:00'),
(10, 8, 'Rice & Curry', '23 North Street', '8901234567', 2, 'active', '2025-09-26 07:40:00'),
(11, 9, 'Sandwich Shack', '67 Central Street', '9012345678', 1, 'active', '2025-09-26 07:50:00'),
(12, 10, 'Pasta Palace', '89 Hill Street', '0123456789', 2, 'active', '2025-09-26 08:00:00'),
(13, 11, 'Wrap & Soup', '11 River Road', '1234509876', 1, 'active', '2025-09-26 08:10:00'),
(16, 1, 'Test Restaurant', '123 Main St', '9876543210', 1, 'active', '2025-09-27 13:04:54'),
(17, 1, 'Pizza Palace', '123 Main St', '9876543210', 1, 'active', '2025-09-26 06:30:00'),
(18, 2, 'Burger Hub', '456 Market Rd', '9876543211', 1, 'active', '2025-09-26 06:30:00'),
(19, 3, 'Snack Corner', '789 Food Lane', '9876543212', 1, 'active', '2025-09-26 06:30:00'),
(20, 4, 'Healthy Bowl', '101 Wellness Ave', '9876543213', 1, 'active', '2025-09-26 06:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('customer','restaurant_owner','admin') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `phone`, `role`, `created_at`, `reset_token`, `token_expiry`) VALUES
(1, 'Pepar Stark', 'owner1@example.com', '$2y$10$/yJLYip5PfHWyH1.LYOIEO6hRmZihVPmJjMepRiqoZMNOZC2e.TRG', '9876543210', 'restaurant_owner', '2025-09-26 06:30:00', NULL, NULL),
(2, 'Dolly Bug', 'owner2@example.com', '$2y$10$gaN62OPWQ25NPgd5aV/dxuDsv7T0sRC0cLLyepip75DPVlKvPKZi.', '8261030000', 'restaurant_owner', '2025-09-26 06:30:00', NULL, NULL),
(3, 'Sandy Salad', 'owner3@example.com', '$2y$10$fLjkE3Yoku4uhyKDTDau/uAreJmvK77X8UMpXfoY.1X2X2KFKnbV.', '9876543212', 'restaurant_owner', '2025-09-26 06:30:00', NULL, NULL),
(4, 'Devid H. Dessert', 'owner4@example.com', '$2y$10$FIVY37GpM.e6/0lamacF1uRv5cPGrE9k5zOtnCthvWAVa/Uq2ifcq', '9876543213', 'restaurant_owner', '2025-09-26 06:30:00', NULL, NULL),
(5, 'Krishnan Shetty, Dosa', 'owner5@example.com', '$2y$10$VfbyeefDNVD2YnkGcIoNc.8oa0FZjgXec/MZbRWokCXEm2ANB..pi', '9876543214', 'restaurant_owner', '2025-09-26 06:30:00', NULL, NULL),
(6, 'Sama Khan Biryani', 'owner6@example.com', 'password123', '9876543215', 'restaurant_owner', '2025-09-26 06:30:00', NULL, NULL),
(7, 'Vijay Indian Tandoor', 'owner7@example.com', 'password123', '9876543216', 'restaurant_owner', '2025-09-26 06:30:00', NULL, NULL),
(8, 'Adesh Patel Rice and Curry', 'owner8@example.com', 'password123', '9876543217', 'restaurant_owner', '2025-09-26 06:30:00', NULL, NULL),
(9, 'Soni Sandwich', 'owner9@example.com', 'password123', '9876543218', 'restaurant_owner', '2025-09-26 06:30:00', NULL, NULL),
(10, 'Poul Pasta', 'owner10@example.com', 'password123', '9876543219', 'restaurant_owner', '2025-09-26 06:30:00', NULL, NULL),
(11, 'Hema Wrap Soup', 'owner11@example.com', 'password123', '9876543220', 'restaurant_owner', '2025-09-26 06:30:00', NULL, NULL),
(12, 'Rasu', 'customer1@example.com', '$2y$10$F6WfjdRirCM6wPDzp2whZO4QQPaWKWNGTbTMjWHzdTXDEM6Q7XLO2', '9876543221', 'customer', '2025-09-26 06:30:00', NULL, NULL),
(13, 'Manasi', 'manasi@example.com', 'password123', '9876543222', 'customer', '2025-09-26 06:30:00', NULL, NULL),
(16, 'Test User', 'testuser@example.com', '$2y$10$NSc0CKr6FRqmWl01QrvIAOrjiDNCCzaLlA/xHXDbq1mF5LamHdtrO', '9999999999', 'customer', '2025-09-26 18:12:09', NULL, NULL),
(17, 'Ayurvedi', 'ayurvediganbavale@gmail.com', '$2y$10$Vqh2xmcaNZM7wwant3uOdOXYt2xvEkO8DgaFHMBYJHfS0rWWdpLr6', '2106105536', 'customer', '2025-10-01 11:03:55', 'ec4a8ed1c54a5f9b03506f902fc29df1bc9383477ee6d61ba0be22e0bb35176e73b99c32a3461d489998f9ceb5290229baa4', '2025-10-08 07:39:23'),
(18, 'Ayushree', 'ayushree09@gmail.com', '$2y$10$psTdH6X4qPgXd0j.QoLoTuCirPRBG6apa1pL8FWflx8JNGvVnAvo6', '2323232323', 'restaurant_owner', '2025-10-01 13:01:29', NULL, NULL),
(19, 'AyuG', 'ayurvedi2255@gmail.com', '$2y$10$Jd1Sd1BpDcklzKvbma27tuuvJXL0lbP.hx9PmJ10bzfRQ8AYmZupK', '9940551212', 'restaurant_owner', '2025-10-04 05:34:28', NULL, NULL),
(20, 'Ayura', 'ayusgnb@gmail.com', '$2y$10$8EvWRV.KPdabikb9h9Q9I.NMO2YAexXoEIIZnY89uqUP0VkIeYtVu', '9867452311', 'admin', '2025-10-04 07:13:04', NULL, NULL),
(21, 'Morgan', 'morganstark9420@gmail.com', '$2y$10$7isUgvfu8uSVEc4cpK/EzuRJsJQIV2tqk1lyc4UNh2wWW3V7Rlkeq', '9970954141', 'customer', '2025-10-07 06:42:55', NULL, NULL),
(23, 'Kalyani G', 'kalyani123@gmail.com', '$2y$10$8yNH5QRCgD99iM50zenQLeJRoiSGQqnSnNs4gVbKkH9L/u.5TEC3q', '9997887907', 'restaurant_owner', '2025-10-13 15:27:12', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`address_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`coupon_id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `delivery_assignments`
--
ALTER TABLE `delivery_assignments`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `partner_id` (`partner_id`);

--
-- Indexes for table `delivery_partners`
--
ALTER TABLE `delivery_partners`
  ADD PRIMARY KEY (`partner_id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `restaurant_id` (`restaurant_id`),
  ADD KEY `category` (`category`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`promo_id`);

--
-- Indexes for table `restaurants`
--
ALTER TABLE `restaurants`
  ADD PRIMARY KEY (`restaurant_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `subscription_plan` (`subscription_plan`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`plan_id`);

--
-- Indexes for table `support_requests`
--
ALTER TABLE `support_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_reset_token` (`reset_token`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `address_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `coupon_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_assignments`
--
ALTER TABLE `delivery_assignments`
  MODIFY `assignment_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_partners`
--
ALTER TABLE `delivery_partners`
  MODIFY `partner_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `promo_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `restaurants`
--
ALTER TABLE `restaurants`
  MODIFY `restaurant_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `plan_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `support_requests`
--
ALTER TABLE `support_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `delivery_assignments`
--
ALTER TABLE `delivery_assignments`
  ADD CONSTRAINT `delivery_assignments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `delivery_assignments_ibfk_2` FOREIGN KEY (`partner_id`) REFERENCES `delivery_partners` (`partner_id`) ON DELETE CASCADE;

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`restaurant_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `menu_items_ibfk_2` FOREIGN KEY (`category`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`restaurant_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `menu_items` (`item_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `restaurants`
--
ALTER TABLE `restaurants`
  ADD CONSTRAINT `restaurants_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `restaurants_ibfk_2` FOREIGN KEY (`subscription_plan`) REFERENCES `subscriptions` (`plan_id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`restaurant_id`) ON DELETE CASCADE;

--
-- Constraints for table `support_requests`
--
ALTER TABLE `support_requests`
  ADD CONSTRAINT `support_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `support_requests_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;