-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 06, 2026 at 04:37 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ads`
--

-- --------------------------------------------------------

--
-- Table structure for table `ads`
--

CREATE TABLE `ads` (
  `aid` int(11) NOT NULL,
  `ads_title` varchar(100) DEFAULT NULL,
  `ads_img` varchar(200) DEFAULT NULL,
  `featured_img` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` int(100) DEFAULT NULL,
  `ads_date` date DEFAULT NULL,
  `deactive_date` date DEFAULT NULL,
  `cat_id` int(11) DEFAULT NULL,
  `subcat_id` int(11) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `custom_info` text DEFAULT NULL,
  `users` int(10) DEFAULT NULL,
  `ad_state` tinyint(4) DEFAULT NULL,
  `ad_city` tinyint(4) DEFAULT NULL,
  `price_type` tinyint(4) DEFAULT 0,
  `ads_status` int(2) DEFAULT 1,
  `approve` tinyint(4) DEFAULT NULL,
  `hide_by_admin` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ads`
--

INSERT INTO `ads` (`aid`, `ads_title`, `ads_img`, `featured_img`, `description`, `price`, `ads_date`, `deactive_date`, `cat_id`, `subcat_id`, `brand_id`, `custom_info`, `users`, `ad_state`, `ad_city`, `price_type`, `ads_status`, `approve`, `hide_by_admin`) VALUES
(12, 'A32', '1783281863289_WhatsApp Image 2026-06-18 at 3.25.20 AM (1).jpeg,1783281869849_WhatsApp Image 2026-06-18 at 3.25.20 AM.jpeg,', '1783281863289_WhatsApp Image 2026-06-18 at 3.25.20 AM (1).jpeg', 'waxbdan ma isticmalin', 123, '2026-07-05', NULL, 24, 1, 1, '', 15, 1, 1, 0, 1, 1, 0),
(13, 'bythn', '1783304466204_py.jpg,', '1783304466204_py.jpg', 'wa nadiif', 3, '2026-07-06', NULL, 23, 15, NULL, '', 16, 1, 7, 0, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_banner`
--

CREATE TABLE `tbl_banner` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `descr` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `align` varchar(10) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_banner`
--

INSERT INTO `tbl_banner` (`id`, `title`, `descr`, `image`, `align`, `status`) VALUES
(7, 'Reimagine Digital Experience 15', 'Reimagine Digital Experience 1', '1766123896-dd077f60-Thrift-Store.jpg', 'left', 1),
(8, 'Reimagine Digital Experience 2', 'Reimagine Digital Experience 2', '1766123945-c8dd3dc7-jacket-section.jpg', 'left', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_brand`
--

CREATE TABLE `tbl_brand` (
  `bid` int(11) NOT NULL,
  `bname` varchar(20) DEFAULT NULL,
  `bcat` int(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_brand`
--

INSERT INTO `tbl_brand` (`bid`, `bname`, `bcat`) VALUES
(1, 'Samsung', 1),
(2, 'Mi', 1),
(3, 'Lenovo', 6),
(4, 'iPhone', 1),
(5, 'Vivo', 1),
(6, 'Oppo', 1),
(7, 'Honda', 16),
(8, 'Hyundai', 16),
(9, 'Toyota', 16),
(10, 'Cars', 16),
(11, 'Maruti Suzuki', 16),
(12, 'Acer', 6),
(13, 'Apple', 6);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `cid` int(11) NOT NULL,
  `cat_name` varchar(100) DEFAULT NULL,
  `cat_img` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`cid`, `cat_name`, `cat_img`) VALUES
(19, 'Electronics', '1635763923PngItem2474633.png'),
(20, 'Cars', '1635763946910602979bda92b9f88144d313f52725.png'),
(21, 'Furniture', '1635765515fff.png'),
(22, 'Fashion', '1635764498PngItem306363.png'),
(23, 'Books', '1635764691book-transparent-background-1155036359433bem9zcgx.png'),
(24, 'Mobiles', '17833039831776948435Tfano.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_city`
--

CREATE TABLE `tbl_city` (
  `city_id` int(11) NOT NULL,
  `state_id` int(9) DEFAULT NULL,
  `city_name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_city`
--

INSERT INTO `tbl_city` (`city_id`, `state_id`, `city_name`) VALUES
(7, 1, 'hodan'),
(8, 1, 'waaberi'),
(9, 1, 'dharkenley'),
(10, 1, 'warta nabada'),
(11, 1, 'dayniile'),
(12, 1, 'yaqshiid'),
(13, 1, 'Darusalaam'),
(14, 1, 'kaxda');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_conversations`
--

CREATE TABLE `tbl_conversations` (
  `id` int(11) NOT NULL,
  `user1` int(11) NOT NULL,
  `user2` int(11) NOT NULL,
  `last_message_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_conversation_messages`
--

CREATE TABLE `tbl_conversation_messages` (
  `id` int(11) NOT NULL,
  `conversation_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_conversation_messages`
--

INSERT INTO `tbl_conversation_messages` (`id`, `conversation_id`, `sender_id`, `message`, `created_at`, `is_read`) VALUES
(1, 1, 14, 'hello is this available?', '2025-12-19 00:00:00', 1),
(2, 1, 14, 'hello is this available?', '2025-12-19 00:00:00', 1),
(3, 1, 14, 'hello', '2025-12-19 00:00:00', 1),
(4, 2, 13, 'hello', '2025-12-19 00:00:00', 1),
(5, 1, 14, 'HI', '2025-12-19 00:00:00', 1),
(6, 1, 14, 'ths is ia test', '2025-12-19 15:04:09', 1),
(7, 1, 13, 'hey', '2025-12-19 15:18:20', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_custom_fields`
--

CREATE TABLE `tbl_custom_fields` (
  `cfid` int(11) NOT NULL,
  `cf_name` varchar(50) NOT NULL,
  `cf_type` varchar(50) NOT NULL,
  `cf_options` text DEFAULT NULL,
  `cf_length` varchar(50) DEFAULT NULL,
  `cf_default` varchar(50) DEFAULT NULL,
  `cf_required` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_custom_fields`
--

INSERT INTO `tbl_custom_fields` (`cfid`, `cf_name`, `cf_type`, `cf_options`, `cf_length`, `cf_default`, `cf_required`) VALUES
(21, 'Km driven', 'text', '', '', '', 1),
(20, 'Modal', 'text', '', '', '', 1),
(22, 'Fuel Type', 'select', 'Petrol,Diesel,electric,CNG,', '', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_featured_ads`
--

CREATE TABLE `tbl_featured_ads` (
  `id` int(11) NOT NULL,
  `post` int(11) NOT NULL,
  `package` int(11) NOT NULL,
  `from_date` varchar(100) NOT NULL,
  `to_date` varchar(100) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_featured_ads`
--

INSERT INTO `tbl_featured_ads` (`id`, `post`, `package`, `from_date`, `to_date`, `status`) VALUES
(1, 11, 2, '2022-02-22', '2022-03-09', 0),
(2, 9, 2, '2022-02-22', '2022-03-09', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_follower`
--

CREATE TABLE `tbl_follower` (
  `srno` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `follower` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_following`
--

CREATE TABLE `tbl_following` (
  `srno` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `following` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_messages`
--

CREATE TABLE `tbl_messages` (
  `s_no` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `m_date` varchar(50) DEFAULT NULL,
  `migrated` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_messages`
--

INSERT INTO `tbl_messages` (`s_no`, `post_id`, `user_id`, `message`, `m_date`, `migrated`) VALUES
(21, 9, 9, 'hello', NULL, 0),
(22, 9, 9, 'hello', NULL, 0),
(23, 9, 9, 'hello user', '2022-03-11', 0),
(24, 11, 14, 'hello is this available?', '2025-12-19', 1),
(25, 11, 14, 'hello', '2025-12-19', 1),
(26, 2, 13, 'hello', '2025-12-19', 1),
(27, 11, 14, 'HI', '2025-12-19', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_messages_backup_20251219_075809`
--

CREATE TABLE `tbl_messages_backup_20251219_075809` (
  `s_no` int(11) NOT NULL DEFAULT 0,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `m_date` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_messages_backup_20251219_075809`
--

INSERT INTO `tbl_messages_backup_20251219_075809` (`s_no`, `post_id`, `user_id`, `message`, `m_date`) VALUES
(21, 9, 9, 'hello', NULL),
(22, 9, 9, 'hello', NULL),
(23, 9, 9, 'hello user', '2022-03-11'),
(24, 11, 14, 'hello is this available?', '2025-12-19'),
(25, 11, 14, 'hello', '2025-12-19'),
(26, 2, 13, 'hello', '2025-12-19'),
(27, 11, 14, 'HI', '2025-12-19');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_messages_backup_20251219_075823`
--

CREATE TABLE `tbl_messages_backup_20251219_075823` (
  `s_no` int(11) NOT NULL DEFAULT 0,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `m_date` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `migrated` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_messages_backup_20251219_075823`
--

INSERT INTO `tbl_messages_backup_20251219_075823` (`s_no`, `post_id`, `user_id`, `message`, `m_date`, `migrated`) VALUES
(21, 9, 9, 'hello', NULL, 0),
(22, 9, 9, 'hello', NULL, 0),
(23, 9, 9, 'hello user', '2022-03-11', 0),
(24, 11, 14, 'hello is this available?', '2025-12-19', 0),
(25, 11, 14, 'hello', '2025-12-19', 0),
(26, 2, 13, 'hello', '2025-12-19', 0),
(27, 11, 14, 'HI', '2025-12-19', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_messages_backup_20251219_075833`
--

CREATE TABLE `tbl_messages_backup_20251219_075833` (
  `s_no` int(11) NOT NULL DEFAULT 0,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `m_date` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `migrated` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_messages_backup_20251219_075833`
--

INSERT INTO `tbl_messages_backup_20251219_075833` (`s_no`, `post_id`, `user_id`, `message`, `m_date`, `migrated`) VALUES
(21, 9, 9, 'hello', NULL, 0),
(22, 9, 9, 'hello', NULL, 0),
(23, 9, 9, 'hello user', '2022-03-11', 0),
(24, 11, 14, 'hello is this available?', '2025-12-19', 1),
(25, 11, 14, 'hello', '2025-12-19', 1),
(26, 2, 13, 'hello', '2025-12-19', 1),
(27, 11, 14, 'HI', '2025-12-19', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_package`
--

CREATE TABLE `tbl_package` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `duration` int(11) NOT NULL,
  `status` tinyint(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_package`
--

INSERT INTO `tbl_package` (`id`, `title`, `price`, `duration`, `status`) VALUES
(2, 'Weekly', 10, 7, 1),
(3, 'Monthly', 15, 30, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payments`
--

CREATE TABLE `tbl_payments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `txn_id` varchar(255) NOT NULL,
  `payment_gross` varchar(255) NOT NULL,
  `payment_status` varchar(100) NOT NULL,
  `date` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_payments`
--

INSERT INTO `tbl_payments` (`id`, `post_id`, `txn_id`, `payment_gross`, `payment_status`, `date`) VALUES
(2, 11, '6c6b6de3b19b4f929c9152197a4c6138', '15', 'credit', '2022-02-22'),
(3, 9, 'bb7dac6af99b4b3aa7ed4f1f40b9ce24', '15', 'credit', '2022-02-22'),
(4, 9, 'f0df788652c04c679d11d27d6e1cf091', '15', 'credit', '2022-02-22'),
(5, 9, '7630091ede654f42a92c8f948bcb1e8a', '10', 'credit', '2022-02-22'),
(6, 11, '2f916f5ef94f4038b3b311402ae59e81', '10', 'credit', '2022-02-22'),
(7, 9, 'fa5aca77c4524c8aacbfadf013426d53', '10', 'credit', '2022-03-11');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller_reviews`
--

CREATE TABLE `tbl_seller_reviews` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `rating` tinyint(1) NOT NULL DEFAULT 0,
  `comment` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_seller_reviews`
--

INSERT INTO `tbl_seller_reviews` (`id`, `seller_id`, `buyer_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 13, 5, 'sdfsf', '2025-12-19 14:31:50'),
(2, 13, 14, 5, 'good', '2025-12-19 14:33:04');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_settings`
--

CREATE TABLE `tbl_settings` (
  `id` int(11) NOT NULL,
  `site_logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `site_name` varchar(255) NOT NULL,
  `site_title` varchar(255) NOT NULL,
  `site_desc` text NOT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `cur_format` varchar(10) DEFAULT NULL,
  `approve_ad` tinyint(4) DEFAULT NULL,
  `footer_text` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_settings`
--

INSERT INTO `tbl_settings` (`id`, `site_logo`, `favicon`, `site_name`, `site_title`, `site_desc`, `facebook_url`, `twitter_url`, `instagram_url`, `cur_format`, `approve_ad`, `footer_text`) VALUES
(1, '17833037001766072244copilot20251218233537.png', '1759058287screenshot2025-09-28191652.png', 'ReTool', 'ReTool', 'ReTool : just', 'www.facebook.com', 'www.twitter.com', 'www.instagram.com', '$', 0, 'Copyright 2026. ReTool');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_state`
--

CREATE TABLE `tbl_state` (
  `state_id` int(11) NOT NULL,
  `state_name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_state`
--

INSERT INTO `tbl_state` (`state_id`, `state_name`) VALUES
(1, 'Banadir');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `sid` int(11) NOT NULL,
  `subcat_name` varchar(100) DEFAULT NULL,
  `cat_id` int(11) DEFAULT NULL,
  `cus_fields` varchar(255) DEFAULT NULL,
  `show_in_header` tinyint(4) NOT NULL DEFAULT 0,
  `show_in_footer` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`sid`, `subcat_name`, `cat_id`, `cus_fields`, `show_in_header`, `show_in_footer`) VALUES
(1, 'Mobile Phones', 24, '', 1, 0),
(2, 'Accessories', 19, '', 0, 0),
(3, 'Tablets', 24, '', 0, 0),
(4, 'Cameras', 19, '', 0, 0),
(5, 'fridges', 19, '', 0, 0),
(6, 'Computers & Laptops', 19, '', 0, 0),
(7, 'ACs', 19, '', 0, 0),
(8, 'Washing Machines', 19, '', 0, 0),
(9, 'Sofa & Dining', 21, '', 1, 0),
(10, 'Beds & Wardrobes', 21, '', 0, 0),
(11, 'Kids Furniture', 21, '', 0, 0),
(12, 'Men', 22, '', 0, 0),
(13, 'women', 22, '', 0, 0),
(14, 'Kids', 22, '', 0, 0),
(15, 'Books', 23, '', 0, 0),
(16, 'Cars', 20, '21,20,22', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ui_login`
--

CREATE TABLE `tbl_ui_login` (
  `id` int(11) NOT NULL,
  `uname` varchar(100) DEFAULT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `pass` varchar(100) DEFAULT NULL,
  `phone` varchar(12) DEFAULT NULL,
  `fav` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `state_id` int(5) DEFAULT NULL,
  `city_id` int(5) DEFAULT NULL,
  `aboutme` text DEFAULT NULL,
  `join_date` varchar(50) DEFAULT NULL,
  `profile_img` varchar(200) DEFAULT NULL,
  `show_phone` tinyint(4) NOT NULL DEFAULT 1,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_ui_login`
--

INSERT INTO `tbl_ui_login` (`id`, `uname`, `student_id`, `pass`, `phone`, `fav`, `email`, `state_id`, `city_id`, `aboutme`, `join_date`, `profile_img`, `show_phone`, `status`, `is_verified`) VALUES
(15, 'kolka', 'STD-1001', '81dc9bdb52d04dc20036dbd8313ed055', '0617655355', NULL, 'kk@hmail.com', 1, 1, NULL, '2026-07-05', NULL, 1, 1, 1),
(16, 'deexey', 'STD-1002', '81dc9bdb52d04dc20036dbd8313ed055', '0613333435', NULL, 'dd@gmail.com', 1, 13, NULL, '2026-07-06', NULL, 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id` int(11) NOT NULL,
  `uname` varchar(100) DEFAULT NULL,
  `pass` varchar(100) DEFAULT NULL,
  `phone` varchar(10) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id`, `uname`, `pass`, `phone`, `email`) VALUES
(7, 'admin', '81dc9bdb52d04dc20036dbd8313ed055', '9999999999', 'admin@admin.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ads`
--
ALTER TABLE `ads`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `tbl_banner`
--
ALTER TABLE `tbl_banner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  ADD PRIMARY KEY (`bid`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `tbl_city`
--
ALTER TABLE `tbl_city`
  ADD PRIMARY KEY (`city_id`);

--
-- Indexes for table `tbl_conversations`
--
ALTER TABLE `tbl_conversations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_pair` (`user1`,`user2`);

--
-- Indexes for table `tbl_conversation_messages`
--
ALTER TABLE `tbl_conversation_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conv_idx` (`conversation_id`),
  ADD KEY `sender_idx` (`sender_id`);

--
-- Indexes for table `tbl_custom_fields`
--
ALTER TABLE `tbl_custom_fields`
  ADD PRIMARY KEY (`cfid`);

--
-- Indexes for table `tbl_featured_ads`
--
ALTER TABLE `tbl_featured_ads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_follower`
--
ALTER TABLE `tbl_follower`
  ADD PRIMARY KEY (`srno`);

--
-- Indexes for table `tbl_following`
--
ALTER TABLE `tbl_following`
  ADD PRIMARY KEY (`srno`);

--
-- Indexes for table `tbl_messages`
--
ALTER TABLE `tbl_messages`
  ADD PRIMARY KEY (`s_no`);

--
-- Indexes for table `tbl_package`
--
ALTER TABLE `tbl_package`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_payments`
--
ALTER TABLE `tbl_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_seller_reviews`
--
ALTER TABLE `tbl_seller_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seller_buyer_unique` (`seller_id`,`buyer_id`),
  ADD KEY `seller_idx` (`seller_id`);

--
-- Indexes for table `tbl_settings`
--
ALTER TABLE `tbl_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_state`
--
ALTER TABLE `tbl_state`
  ADD PRIMARY KEY (`state_id`);

--
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`sid`);

--
-- Indexes for table `tbl_ui_login`
--
ALTER TABLE `tbl_ui_login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ads`
--
ALTER TABLE `ads`
  MODIFY `aid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_banner`
--
ALTER TABLE `tbl_banner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  MODIFY `bid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `cid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tbl_city`
--
ALTER TABLE `tbl_city`
  MODIFY `city_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_conversations`
--
ALTER TABLE `tbl_conversations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_conversation_messages`
--
ALTER TABLE `tbl_conversation_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_custom_fields`
--
ALTER TABLE `tbl_custom_fields`
  MODIFY `cfid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tbl_featured_ads`
--
ALTER TABLE `tbl_featured_ads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_follower`
--
ALTER TABLE `tbl_follower`
  MODIFY `srno` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_following`
--
ALTER TABLE `tbl_following`
  MODIFY `srno` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_messages`
--
ALTER TABLE `tbl_messages`
  MODIFY `s_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tbl_package`
--
ALTER TABLE `tbl_package`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_payments`
--
ALTER TABLE `tbl_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_seller_reviews`
--
ALTER TABLE `tbl_seller_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_settings`
--
ALTER TABLE `tbl_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_state`
--
ALTER TABLE `tbl_state`
  MODIFY `state_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `sid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_ui_login`
--
ALTER TABLE `tbl_ui_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

DELIMITER $$
--
-- Events
--
CREATE DEFINER=`root`@`localhost` EVENT `feature_disable` ON SCHEDULE EVERY 1 DAY STARTS '2025-09-29 00:00:00' ON COMPLETION NOT PRESERVE ENABLE DO UPDATE ads JOIN tbl_featured_ads ON tbl_featured_ads.post = ads.aid SET ads.price_type="0" WHERE tbl_featured_ads.to_date <= TIMESTAMP(CURRENT_DATE)$$

DELIMITER ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
