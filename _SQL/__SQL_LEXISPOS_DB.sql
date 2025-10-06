-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 30, 2025 at 10:38 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lounge`
--

-- --------------------------------------------------------

--
-- Table structure for table `auth`
--

CREATE TABLE `auth` (
  `id` int(11) NOT NULL,
  `product_id` varchar(50) DEFAULT NULL,
  `tracking_no` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `auth_by` int(11) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `sub_category` varchar(50) DEFAULT '',
  `received` tinyint(4) DEFAULT 0,
  `qty` int(11) DEFAULT 0,
  `voided_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bad_items`
--

CREATE TABLE `bad_items` (
  `id` int(11) NOT NULL,
  `item` int(11) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `remark` text DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `day_no` int(11) DEFAULT NULL,
  `date` varchar(200) DEFAULT NULL,
  `user` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bar_seen_report`
--

CREATE TABLE `bar_seen_report` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `tracking_no` varchar(100) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bar_served_report`
--

CREATE TABLE `bar_served_report` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `tracking_no` varchar(100) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bill`
--

CREATE TABLE `bill` (
  `id` int(11) NOT NULL,
  `table_no` int(11) DEFAULT NULL,
  `tracking_code` varchar(100) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `user_id` int(12) DEFAULT NULL,
  `c_printed` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `broadcast`
--

CREATE TABLE `broadcast` (
  `id` int(11) NOT NULL,
  `message` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `receiver` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `business_day`
--

CREATE TABLE `business_day` (
  `id` int(11) NOT NULL,
  `business_date` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `business_day`
--

INSERT INTO `business_day` (`id`, `business_date`) VALUES
(1, '2025-05-18');

-- --------------------------------------------------------

--
-- Table structure for table `business_expenses`
--

CREATE TABLE `business_expenses` (
  `id` int(11) NOT NULL,
  `reason` text DEFAULT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `money_from` varchar(100) DEFAULT NULL,
  `money_to` varchar(100) DEFAULT NULL,
  `date_only` varchar(100) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cash`
--

CREATE TABLE `cash` (
  `id` int(11) NOT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `change_remaining` decimal(20,2) DEFAULT NULL,
  `tracking_no` varchar(50) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `complementary`
--

CREATE TABLE `complementary` (
  `id` int(11) NOT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `tracking_no` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `given_to` varchar(50) DEFAULT NULL,
  `given_phone` varchar(50) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers_table`
--

CREATE TABLE `customers_table` (
  `id` int(11) NOT NULL,
  `table_no` varchar(100) DEFAULT NULL,
  `assigned_to` varchar(100) DEFAULT 'Nobody',
  `in_use` varchar(20) DEFAULT '0',
  `tracking_no` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `customers_table`
--

INSERT INTO `customers_table` (`id`, `table_no`, `assigned_to`, `in_use`, `tracking_no`) VALUES
(1, '1', 'nobody', '0', NULL),
(2, '2', 'nobody', '0', NULL),
(3, '3', 'nobody', '0', NULL),
(4, '4', 'nobody', '0', NULL),
(5, '5', 'nobody', '0', NULL),
(6, '6', 'nobody', '0', NULL),
(7, '7', 'nobody', '0', NULL),
(8, '8', 'nobody', '0', NULL),
(9, '9', 'nobody', '0', NULL),
(10, '10', 'nobody', '0', NULL),
(11, '11', 'nobody', '0', NULL),
(12, '12', 'nobody', '0', NULL),
(13, '13', 'nobody', '0', NULL),
(14, '14', 'nobody', '0', NULL),
(15, '15', 'nobody', '0', NULL),
(16, '16', 'nobody', '0', NULL),
(17, '17', 'nobody', '0', NULL),
(18, '18', 'nobody', '0', NULL),
(19, '19', 'nobody', '0', NULL),
(20, '20', 'nobody', '0', NULL),
(21, '21', 'nobody', '0', NULL),
(22, '22', 'nobody', '0', NULL),
(23, '23', 'nobody', '0', NULL),
(24, '24', 'nobody', '0', NULL),
(25, '25', 'nobody', '0', NULL),
(26, '26', 'nobody', '0', NULL),
(27, '27', 'nobody', '0', NULL),
(28, '28', 'nobody', '0', NULL),
(29, '29', 'nobody', '0', NULL),
(30, '30', 'nobody', '0', NULL),
(31, '31', 'nobody', '0', NULL),
(32, '32', 'nobody', '0', NULL),
(33, '33', 'nobody', '0', NULL),
(34, '34', 'nobody', '0', NULL),
(35, '35', 'nobody', '0', NULL),
(36, '36', 'nobody', '0', NULL),
(37, '37', 'nobody', '0', NULL),
(38, '38', 'nobody', '0', NULL),
(39, '39', 'nobody', '0', NULL),
(40, '40', 'nobody', '0', NULL),
(41, '41', 'nobody', '0', NULL),
(42, '42', 'nobody', '0', NULL),
(43, '43', 'nobody', '0', NULL),
(44, '44', 'nobody', '0', NULL),
(45, '45', 'nobody', '0', NULL),
(46, '46', 'nobody', '0', NULL),
(47, '47', 'nobody', '0', NULL),
(48, '48', 'nobody', '0', NULL),
(49, '49', 'nobody', '0', NULL),
(50, '50', 'nobody', '0', NULL),
(51, '51', 'nobody', '0', NULL),
(52, '52', 'nobody', '0', NULL),
(53, '53', 'nobody', '0', NULL),
(54, '54', 'nobody', '0', NULL),
(55, '55', 'nobody', '0', NULL),
(56, '56', 'nobody', '0', NULL),
(57, '57', 'nobody', '0', NULL),
(58, '58', 'nobody', '0', NULL),
(59, '59', 'nobody', '0', NULL),
(60, '60', 'nobody', '0', NULL),
(61, '61', 'nobody', '0', NULL),
(62, '62', 'nobody', '0', NULL),
(63, '63', 'nobody', '0', NULL),
(64, '64', 'nobody', '0', NULL),
(65, '65', 'nobody', '0', NULL),
(66, '66', 'nobody', '0', NULL),
(67, '67', 'nobody', '0', NULL),
(68, '68', 'nobody', '0', NULL),
(69, '69', 'nobody', '0', NULL),
(70, '70', 'nobody', '0', NULL),
(71, '71', 'nobody', '0', NULL),
(72, '72', 'nobody', '0', NULL),
(73, '73', 'nobody', '0', NULL),
(74, '74', 'nobody', '0', NULL),
(75, '75', 'nobody', '0', NULL),
(76, '76', 'nobody', '0', NULL),
(77, '77', 'nobody', '0', NULL),
(78, '78', 'nobody', '0', NULL),
(79, '79', 'nobody', '0', NULL),
(80, '80', 'nobody', '0', NULL),
(81, '81', 'nobody', '0', NULL),
(82, '82', 'nobody', '0', NULL),
(83, '83', 'nobody', '0', NULL),
(84, '84', 'nobody', '0', NULL),
(85, '85', 'nobody', '0', NULL),
(86, '86', 'nobody', '0', NULL),
(87, '87', 'nobody', '0', NULL),
(88, '88', 'nobody', '0', NULL),
(89, '89', 'nobody', '0', NULL),
(90, '90', 'nobody', '0', NULL),
(91, '91', 'nobody', '0', NULL),
(92, '92', 'nobody', '0', NULL),
(93, '93', 'nobody', '0', NULL),
(94, '94', 'nobody', '0', NULL),
(95, '95', 'nobody', '0', NULL),
(96, '96', 'nobody', '0', NULL),
(97, '97', 'nobody', '0', NULL),
(98, '98', 'nobody', '0', NULL),
(99, '99', 'nobody', '0', NULL),
(100, '100', 'nobody', '0', NULL),
(101, '101', 'nobody', '0', NULL),
(102, '102', 'nobody', '0', NULL),
(104, '104', 'nobody', '0', NULL),
(105, '105', 'nobody', '0', NULL),
(106, '106', 'nobody', '0', NULL),
(107, '107', 'nobody', '0', NULL),
(108, '108', 'nobody', '0', NULL),
(109, '109', 'nobody', '0', NULL),
(110, '110', 'nobody', '0', NULL),
(111, '111', 'nobody', '0', NULL),
(112, '112', 'nobody', '0', NULL),
(113, '113', 'nobody', '0', NULL),
(114, '114', 'nobody', '0', NULL),
(115, '115', 'nobody', '0', NULL),
(116, '116', 'nobody', '0', NULL),
(117, '117', 'nobody', '0', NULL),
(118, '118', 'nobody', '0', NULL),
(119, '119', 'nobody', '0', NULL),
(120, '120', 'nobody', '0', NULL),
(121, '121', 'nobody', '0', NULL),
(122, '122', 'nobody', '0', NULL),
(123, '123', 'nobody', '0', NULL),
(124, '124', 'nobody', '0', NULL),
(125, '125', 'nobody', '0', NULL),
(126, '126', 'nobody', '0', NULL),
(127, '127', 'nobody', '0', NULL),
(128, '128', 'nobody', '0', NULL),
(129, '129', 'nobody', '0', NULL),
(130, '130', 'nobody', '0', NULL),
(131, '131', 'nobody', '0', NULL),
(132, '132', 'nobody', '0', NULL),
(133, '133', 'nobody', '0', NULL),
(134, '134', 'nobody', '0', NULL),
(135, '135', 'nobody', '0', NULL),
(136, '136', 'nobody', '0', NULL),
(137, '137', 'nobody', '0', NULL),
(138, '138', 'nobody', '0', NULL),
(139, '139', 'nobody', '0', NULL),
(140, '140', 'nobody', '0', NULL),
(141, '141', 'nobody', '0', NULL),
(142, '142', 'nobody', '0', NULL),
(143, '143', 'nobody', '0', NULL),
(144, '144', 'nobody', '0', NULL),
(145, '145', 'nobody', '0', NULL),
(146, '146', 'nobody', '0', NULL),
(147, '147', 'nobody', '0', NULL),
(148, '148', 'nobody', '0', NULL),
(149, '149', 'nobody', '0', NULL),
(150, '150', 'nobody', '0', NULL),
(151, '151', 'nobody', '0', NULL),
(152, '152', 'nobody', '0', NULL),
(153, '153', 'nobody', '0', NULL),
(154, '154', 'nobody', '0', NULL),
(155, '155', 'nobody', '0', NULL),
(156, '156', 'nobody', '0', NULL),
(157, '157', 'nobody', '0', NULL),
(158, '158', 'nobody', '0', NULL),
(159, '159', 'nobody', '0', NULL),
(160, '160', 'nobody', '0', NULL),
(161, '161', 'nobody', '0', NULL),
(162, '162', 'nobody', '0', NULL),
(163, '163', 'nobody', '0', NULL),
(164, '164', 'nobody', '0', NULL),
(165, '165', 'nobody', '0', NULL),
(166, '166', 'nobody', '0', NULL),
(167, '167', 'nobody', '0', NULL),
(168, '168', 'nobody', '0', NULL),
(169, '169', 'nobody', '0', NULL),
(170, '170', 'nobody', '0', NULL),
(171, '171', 'nobody', '0', NULL),
(172, '172', 'nobody', '0', NULL),
(173, '173', 'nobody', '0', NULL),
(174, '174', 'nobody', '0', NULL),
(175, '175', 'nobody', '0', NULL),
(176, '176', 'nobody', '0', NULL),
(177, '177', 'nobody', '0', NULL),
(178, '178', 'nobody', '0', NULL),
(179, '179', 'nobody', '0', NULL),
(180, '180', 'nobody', '0', NULL),
(181, '181', 'nobody', '0', NULL),
(182, '182', 'nobody', '0', NULL),
(183, '183', 'nobody', '0', NULL),
(184, '184', 'nobody', '0', NULL),
(185, '185', 'nobody', '0', NULL),
(186, '186', 'nobody', '0', NULL),
(187, '187', 'nobody', '0', NULL),
(188, '188', 'nobody', '0', NULL),
(189, '189', 'nobody', '0', NULL),
(190, '190', 'nobody', '0', NULL),
(191, '191', 'nobody', '0', NULL),
(192, '192', 'nobody', '0', NULL),
(193, '193', 'nobody', '0', NULL),
(194, '194', 'nobody', '0', NULL),
(195, '195', 'nobody', '0', NULL),
(196, '196', 'nobody', '0', NULL),
(197, '197', 'nobody', '0', NULL),
(198, '198', 'nobody', '0', NULL),
(199, '199', 'nobody', '0', NULL),
(200, '200', 'nobody', '0', NULL),
(201, '201', 'nobody', '0', NULL),
(202, '202', 'nobody', '0', NULL),
(203, '203', 'nobody', '0', NULL),
(204, '204', 'nobody', '0', NULL),
(205, '205', 'nobody', '0', NULL),
(206, '206', 'nobody', '0', NULL),
(207, '207', 'nobody', '0', NULL),
(208, '208', 'nobody', '0', NULL),
(209, '209', 'nobody', '0', NULL),
(210, '210', 'nobody', '0', NULL),
(211, '211', 'nobody', '0', NULL),
(212, '212', 'nobody', '0', NULL),
(213, '213', 'nobody', '0', NULL),
(214, '214', 'nobody', '0', NULL),
(215, '215', 'nobody', '0', NULL),
(216, '216', 'nobody', '0', NULL),
(217, '217', 'nobody', '0', NULL),
(218, '218', 'nobody', '0', NULL),
(219, '219', 'nobody', '0', NULL),
(220, '220', 'nobody', '0', NULL),
(221, '221', 'nobody', '0', NULL),
(222, '222', 'nobody', '0', NULL),
(223, '223', 'nobody', '0', NULL),
(224, '224', 'nobody', '0', NULL),
(225, '225', 'nobody', '0', NULL),
(226, '226', 'nobody', '0', NULL),
(227, '227', 'nobody', '0', NULL),
(228, '228', 'nobody', '0', NULL),
(229, '229', 'nobody', '0', NULL),
(230, '230', 'nobody', '0', NULL),
(231, '231', 'nobody', '0', NULL),
(232, '232', 'nobody', '0', NULL),
(233, '233', 'nobody', '0', NULL),
(234, '234', 'nobody', '0', NULL),
(235, '235', 'nobody', '0', NULL),
(236, '236', 'nobody', '0', NULL),
(237, '237', 'nobody', '0', NULL),
(238, '238', 'nobody', '0', NULL),
(239, '239', 'nobody', '0', NULL),
(240, '240', 'nobody', '0', NULL),
(241, '241', 'nobody', '0', NULL),
(242, '242', 'nobody', '0', NULL),
(243, '243', 'nobody', '0', NULL),
(244, '244', 'nobody', '0', NULL),
(245, '245', 'nobody', '0', NULL),
(246, '246', 'nobody', '0', NULL),
(247, '247', 'nobody', '0', NULL),
(248, '248', 'nobody', '0', NULL),
(249, '249', 'nobody', '0', NULL),
(250, '250', 'nobody', '0', NULL),
(251, '251', 'nobody', '0', NULL),
(252, '252', 'nobody', '0', NULL),
(253, '253', 'nobody', '0', NULL),
(254, '254', 'nobody', '0', NULL),
(255, '255', 'nobody', '0', NULL),
(256, '256', 'nobody', '0', NULL),
(257, '257', 'nobody', '0', NULL),
(258, '258', 'nobody', '0', NULL),
(259, '259', 'nobody', '0', NULL),
(260, '260', 'nobody', '0', NULL),
(261, '261', 'nobody', '0', NULL),
(262, '262', 'nobody', '0', NULL),
(263, '263', 'nobody', '0', NULL),
(264, '264', 'nobody', '0', NULL),
(265, '265', 'nobody', '0', NULL),
(266, '266', 'nobody', '0', NULL),
(267, '267', 'nobody', '0', NULL),
(268, '268', 'nobody', '0', NULL),
(269, '269', 'nobody', '0', NULL),
(270, '270', 'nobody', '0', NULL),
(271, '271', 'nobody', '0', NULL),
(272, '272', 'nobody', '0', NULL),
(273, '273', 'nobody', '0', NULL),
(274, '274', 'nobody', '0', NULL),
(275, '275', 'nobody', '0', NULL),
(276, '276', 'nobody', '0', NULL),
(277, '277', 'nobody', '0', NULL),
(278, '278', 'nobody', '0', NULL),
(279, '279', 'nobody', '0', NULL),
(280, '280', 'nobody', '0', NULL),
(281, '281', 'nobody', '0', NULL),
(282, '282', 'nobody', '0', NULL),
(283, '283', 'nobody', '0', NULL),
(284, '284', 'nobody', '0', NULL),
(285, '285', 'nobody', '0', NULL),
(286, '286', 'nobody', '0', NULL),
(287, '287', 'nobody', '0', NULL),
(288, '288', 'nobody', '0', NULL),
(289, '289', 'nobody', '0', NULL),
(290, '290', 'nobody', '0', NULL),
(291, '291', 'nobody', '0', NULL),
(292, '292', 'nobody', '0', NULL),
(293, '293', 'nobody', '0', NULL),
(294, '294', 'nobody', '0', NULL),
(295, '295', 'nobody', '0', NULL),
(296, '296', 'nobody', '0', NULL),
(297, '297', 'nobody', '0', NULL),
(298, '298', 'nobody', '0', NULL),
(299, '299', 'nobody', '0', NULL),
(300, '300', 'nobody', '0', NULL),
(301, '301', 'nobody', '0', NULL),
(302, '302', 'nobody', '0', NULL),
(303, '303', 'nobody', '0', NULL),
(304, '304', 'nobody', '0', NULL),
(305, '305', 'nobody', '0', NULL),
(306, '306', 'nobody', '0', NULL),
(307, '307', 'nobody', '0', NULL),
(308, '308', 'nobody', '0', NULL),
(309, '309', 'nobody', '0', NULL),
(310, '310', 'nobody', '0', NULL),
(311, '311', 'nobody', '0', NULL),
(312, '312', 'nobody', '0', NULL),
(313, '313', 'nobody', '0', NULL),
(314, '314', 'nobody', '0', NULL),
(315, '315', 'nobody', '0', NULL),
(316, '316', 'nobody', '0', NULL),
(317, '317', 'nobody', '0', NULL),
(318, '318', 'nobody', '0', NULL),
(319, '319', 'nobody', '0', NULL),
(320, '320', 'nobody', '0', NULL),
(321, '321', 'nobody', '0', NULL),
(322, '322', 'nobody', '0', NULL),
(323, '323', 'nobody', '0', NULL),
(324, '324', 'nobody', '0', NULL),
(325, '325', 'nobody', '0', NULL),
(326, '326', 'nobody', '0', NULL),
(327, '327', 'nobody', '0', NULL),
(328, '328', 'nobody', '0', NULL),
(329, '329', 'nobody', '0', NULL),
(330, '330', 'nobody', '0', NULL),
(331, '331', 'nobody', '0', NULL),
(332, '332', 'nobody', '0', NULL),
(333, '333', 'nobody', '0', NULL),
(334, '334', 'nobody', '0', NULL),
(335, '335', 'nobody', '0', NULL),
(336, '336', 'nobody', '0', NULL),
(337, '337', 'nobody', '0', NULL),
(338, '338', 'nobody', '0', NULL),
(339, '339', 'nobody', '0', NULL),
(340, '340', 'nobody', '0', NULL),
(341, '341', 'nobody', '0', NULL),
(342, '342', 'nobody', '0', NULL),
(343, '343', 'nobody', '0', NULL),
(344, '344', 'nobody', '0', NULL),
(345, '345', 'nobody', '0', NULL),
(346, '346', 'nobody', '0', NULL),
(347, '347', 'nobody', '0', NULL),
(348, '348', 'nobody', '0', NULL),
(349, '349', 'nobody', '0', NULL),
(350, '350', 'nobody', '0', NULL),
(351, '351', 'nobody', '0', NULL),
(352, '352', 'nobody', '0', NULL),
(353, '353', 'nobody', '0', NULL),
(354, '354', 'nobody', '0', NULL),
(355, '355', 'nobody', '0', NULL),
(356, '356', 'nobody', '0', NULL),
(357, '357', 'nobody', '0', NULL),
(358, '358', 'nobody', '0', NULL),
(359, '359', 'nobody', '0', NULL),
(360, '360', 'nobody', '0', NULL),
(361, '361', 'nobody', '0', NULL),
(362, '362', 'nobody', '0', NULL),
(363, '363', 'nobody', '0', NULL),
(364, '364', 'nobody', '0', NULL),
(365, '365', 'nobody', '0', NULL),
(366, '366', 'nobody', '0', NULL),
(367, '367', 'nobody', '0', NULL),
(368, '368', 'nobody', '0', NULL),
(369, '369', 'nobody', '0', NULL),
(370, '370', 'nobody', '0', NULL),
(371, '371', 'nobody', '0', NULL),
(372, '372', 'nobody', '0', NULL),
(373, '373', 'nobody', '0', NULL),
(374, '374', 'nobody', '0', NULL),
(375, '375', 'nobody', '0', NULL),
(376, '376', 'nobody', '0', NULL),
(377, '377', 'nobody', '0', NULL),
(378, '378', 'nobody', '0', NULL),
(379, '379', 'nobody', '0', NULL),
(380, '380', 'nobody', '0', NULL),
(381, '381', 'nobody', '0', NULL),
(382, '382', 'nobody', '0', NULL),
(383, '383', 'nobody', '0', NULL),
(384, '384', 'nobody', '0', NULL),
(385, '385', 'nobody', '0', NULL),
(386, '386', 'nobody', '0', NULL),
(387, '387', 'nobody', '0', NULL),
(388, '388', 'nobody', '0', NULL),
(389, '389', 'nobody', '0', NULL),
(390, '390', 'nobody', '0', NULL),
(391, '391', 'nobody', '0', NULL),
(392, '392', 'nobody', '0', NULL),
(393, '393', 'nobody', '0', NULL),
(394, '394', 'nobody', '0', NULL),
(395, '395', 'nobody', '0', NULL),
(396, '396', 'nobody', '0', NULL),
(397, '397', 'nobody', '0', NULL),
(398, '398', 'nobody', '0', NULL),
(399, '399', 'nobody', '0', NULL),
(400, '400', 'nobody', '0', NULL),
(401, '401', 'nobody', '0', NULL),
(402, '402', 'nobody', '0', NULL),
(403, '403', 'nobody', '0', NULL),
(404, '404', 'nobody', '0', NULL),
(405, '405', 'nobody', '0', NULL),
(406, '406', 'nobody', '0', NULL),
(407, '407', 'nobody', '0', NULL),
(408, '408', 'nobody', '0', NULL),
(409, '409', 'nobody', '0', NULL),
(410, '410', 'nobody', '0', NULL),
(411, '411', 'nobody', '0', NULL),
(412, '412', 'nobody', '0', NULL),
(413, '413', 'nobody', '0', NULL),
(414, '414', 'nobody', '0', NULL),
(415, '415', 'nobody', '0', NULL),
(416, '416', 'nobody', '0', NULL),
(417, '417', 'nobody', '0', NULL),
(418, '418', 'nobody', '0', NULL),
(419, '419', 'nobody', '0', NULL),
(420, '420', 'nobody', '0', NULL),
(421, '421', 'nobody', '0', NULL),
(422, '422', 'nobody', '0', NULL),
(423, '423', 'nobody', '0', NULL),
(424, '424', 'nobody', '0', NULL),
(425, '425', 'nobody', '0', NULL),
(426, '426', 'nobody', '0', NULL),
(427, '427', 'nobody', '0', NULL),
(428, '428', 'nobody', '0', NULL),
(429, '429', 'nobody', '0', NULL),
(430, '430', 'nobody', '0', NULL),
(431, '431', 'nobody', '0', NULL),
(432, '432', 'nobody', '0', NULL),
(433, '433', 'nobody', '0', NULL),
(434, '434', 'nobody', '0', NULL),
(435, '435', 'nobody', '0', NULL),
(436, '436', 'nobody', '0', NULL),
(437, '437', 'nobody', '0', NULL),
(438, '438', 'nobody', '0', NULL),
(439, '439', 'nobody', '0', NULL),
(440, '440', 'nobody', '0', NULL),
(441, '441', 'nobody', '0', NULL),
(442, '442', 'nobody', '0', NULL),
(443, '443', 'nobody', '0', NULL),
(444, '444', 'nobody', '0', NULL),
(445, '445', 'nobody', '0', NULL),
(446, '446', 'nobody', '0', NULL),
(447, '447', 'nobody', '0', NULL),
(448, '448', 'nobody', '0', NULL),
(449, '449', 'nobody', '0', NULL),
(450, '450', 'nobody', '0', NULL),
(451, '451', 'nobody', '0', NULL),
(452, '452', 'nobody', '0', NULL),
(453, '453', 'nobody', '0', NULL),
(454, '454', 'nobody', '0', NULL),
(455, '455', 'nobody', '0', NULL),
(456, '456', 'nobody', '0', NULL),
(457, '457', 'nobody', '0', NULL),
(458, '458', 'nobody', '0', NULL),
(459, '459', 'nobody', '0', NULL),
(460, '460', 'nobody', '0', NULL),
(461, '461', 'nobody', '0', NULL),
(462, '462', 'nobody', '0', NULL),
(463, '463', 'nobody', '0', NULL),
(464, '464', 'nobody', '0', NULL),
(465, '465', 'nobody', '0', NULL),
(466, '466', 'nobody', '0', NULL),
(467, '467', 'nobody', '0', NULL),
(468, '468', 'nobody', '0', NULL),
(469, '469', 'nobody', '0', NULL),
(470, '470', 'nobody', '0', NULL),
(471, '471', 'nobody', '0', NULL),
(472, '472', 'nobody', '0', NULL),
(473, '473', 'nobody', '0', NULL),
(474, '474', 'nobody', '0', NULL),
(475, '475', 'nobody', '0', NULL),
(476, '476', 'nobody', '0', NULL),
(477, '477', 'nobody', '0', NULL),
(478, '478', 'nobody', '0', NULL),
(479, '479', 'nobody', '0', NULL),
(480, '480', 'nobody', '0', NULL),
(481, '481', 'nobody', '0', NULL),
(482, '482', 'nobody', '0', NULL),
(483, '483', 'nobody', '0', NULL),
(484, '484', 'nobody', '0', NULL),
(485, '485', 'nobody', '0', NULL),
(486, '486', 'nobody', '0', NULL),
(487, '487', 'nobody', '0', NULL),
(488, '488', 'nobody', '0', NULL),
(489, '489', 'nobody', '0', NULL),
(490, '490', 'nobody', '0', NULL),
(491, '491', 'nobody', '0', NULL),
(492, '492', 'nobody', '0', NULL),
(493, '493', 'nobody', '0', NULL),
(494, '494', 'nobody', '0', NULL),
(495, '495', 'nobody', '0', NULL),
(496, '496', 'nobody', '0', NULL),
(497, '497', 'nobody', '0', NULL),
(498, '498', 'nobody', '0', NULL),
(499, '499', 'nobody', '0', NULL),
(500, '500', 'nobody', '0', NULL),
(501, '501', 'nobody', '0', NULL),
(502, '502', 'nobody', '0', NULL),
(503, '503', 'nobody', '0', NULL),
(504, '504', 'nobody', '0', NULL),
(505, '505', 'nobody', '0', NULL),
(506, '506', 'nobody', '0', NULL),
(507, '507', 'nobody', '0', NULL),
(508, '508', 'nobody', '0', NULL),
(509, '509', 'nobody', '0', NULL),
(510, '510', 'nobody', '0', NULL),
(511, '511', 'nobody', '0', NULL),
(512, '512', 'nobody', '0', NULL),
(513, '513', 'nobody', '0', NULL),
(514, '514', 'nobody', '0', NULL),
(515, '515', 'nobody', '0', NULL),
(516, '516', 'nobody', '0', NULL),
(517, '517', 'nobody', '0', NULL),
(518, '518', 'nobody', '0', NULL),
(519, '519', 'nobody', '0', NULL),
(520, '520', 'nobody', '0', NULL),
(521, '521', 'nobody', '0', NULL),
(522, '522', 'nobody', '0', NULL),
(523, '523', 'nobody', '0', NULL),
(524, '524', 'nobody', '0', NULL),
(525, '525', 'nobody', '0', NULL),
(526, '526', 'nobody', '0', NULL),
(527, '527', 'nobody', '0', NULL),
(528, '528', 'nobody', '0', NULL),
(529, '529', 'nobody', '0', NULL),
(530, '530', 'nobody', '0', NULL),
(531, '531', 'nobody', '0', NULL),
(532, '532', 'nobody', '0', NULL),
(533, '533', 'nobody', '0', NULL),
(534, '534', 'nobody', '0', NULL),
(535, '535', 'nobody', '0', NULL),
(536, '536', 'nobody', '0', NULL),
(537, '537', 'nobody', '0', NULL),
(538, '538', 'nobody', '0', NULL),
(539, '539', 'nobody', '0', NULL),
(540, '540', 'nobody', '0', NULL),
(541, '541', 'nobody', '0', NULL),
(542, '542', 'nobody', '0', NULL),
(543, '543', 'nobody', '0', NULL),
(544, '544', 'nobody', '0', NULL),
(545, '545', 'nobody', '0', NULL),
(546, '546', 'nobody', '0', NULL),
(547, '547', 'nobody', '0', NULL),
(548, '548', 'nobody', '0', NULL),
(549, '549', 'nobody', '0', NULL),
(550, '550', 'nobody', '0', NULL),
(551, '551', 'nobody', '0', NULL),
(552, '552', 'nobody', '0', NULL),
(553, '553', 'nobody', '0', NULL),
(554, '554', 'nobody', '0', NULL),
(555, '555', 'nobody', '0', NULL),
(556, '556', 'nobody', '0', NULL),
(557, '557', 'nobody', '0', NULL),
(558, '558', 'nobody', '0', NULL),
(559, '559', 'nobody', '0', NULL),
(560, '560', 'nobody', '0', NULL),
(561, '561', 'nobody', '0', NULL),
(562, '562', 'nobody', '0', NULL),
(563, '563', 'nobody', '0', NULL),
(564, '564', 'nobody', '0', NULL),
(565, '565', 'nobody', '0', NULL),
(566, '566', 'nobody', '0', NULL),
(567, '567', 'nobody', '0', NULL),
(568, '568', 'nobody', '0', NULL),
(569, '569', 'nobody', '0', NULL),
(570, '570', 'nobody', '0', NULL),
(571, '571', 'nobody', '0', NULL),
(572, '572', 'nobody', '0', NULL),
(573, '573', 'nobody', '0', NULL),
(574, '574', 'nobody', '0', NULL),
(575, '575', 'nobody', '0', NULL),
(576, '576', 'nobody', '0', NULL),
(577, '577', 'nobody', '0', NULL),
(578, '578', 'nobody', '0', NULL),
(579, '579', 'nobody', '0', NULL),
(580, '580', 'nobody', '0', NULL),
(581, '581', 'nobody', '0', NULL),
(582, '582', 'nobody', '0', NULL),
(583, '583', 'nobody', '0', NULL),
(584, '584', 'nobody', '0', NULL),
(585, '585', 'nobody', '0', NULL),
(586, '586', 'nobody', '0', NULL),
(587, '587', 'nobody', '0', NULL),
(588, '588', 'nobody', '0', NULL),
(589, '589', 'nobody', '0', NULL),
(590, '590', 'nobody', '0', NULL),
(591, '591', 'nobody', '0', NULL),
(592, '592', 'nobody', '0', NULL),
(593, '593', 'nobody', '0', NULL),
(594, '594', 'nobody', '0', NULL),
(595, '595', 'nobody', '0', NULL),
(596, '596', 'nobody', '0', NULL),
(597, '597', 'nobody', '0', NULL),
(598, '598', 'nobody', '0', NULL),
(599, '599', 'nobody', '0', NULL),
(600, '600', 'nobody', '0', NULL),
(601, '601', 'nobody', '0', NULL),
(602, '602', 'nobody', '0', NULL),
(603, '603', 'nobody', '0', NULL),
(604, '604', 'nobody', '0', NULL),
(605, '605', 'nobody', '0', NULL),
(606, '606', 'nobody', '0', NULL),
(607, '607', 'nobody', '0', NULL),
(608, '608', 'nobody', '0', NULL),
(609, '609', 'nobody', '0', NULL),
(610, '610', 'nobody', '0', NULL),
(611, '611', 'nobody', '0', NULL),
(612, '612', 'nobody', '0', NULL),
(613, '613', 'nobody', '0', NULL),
(614, '614', 'nobody', '0', NULL),
(615, '615', 'nobody', '0', NULL),
(616, '616', 'nobody', '0', NULL),
(617, '617', 'nobody', '0', NULL),
(618, '618', 'nobody', '0', NULL),
(619, '619', 'nobody', '0', NULL),
(620, '620', 'nobody', '0', NULL),
(621, '621', 'nobody', '0', NULL),
(622, '622', 'nobody', '0', NULL),
(623, '623', 'nobody', '0', NULL),
(624, '624', 'nobody', '0', NULL),
(625, '625', 'nobody', '0', NULL),
(626, '626', 'nobody', '0', NULL),
(627, '627', 'nobody', '0', NULL),
(628, '628', 'nobody', '0', NULL),
(629, '629', 'nobody', '0', NULL),
(630, '630', 'nobody', '0', NULL),
(631, '631', 'nobody', '0', NULL),
(632, '632', 'nobody', '0', NULL),
(633, '633', 'nobody', '0', NULL),
(634, '634', 'nobody', '0', NULL),
(635, '635', 'nobody', '0', NULL),
(636, '636', 'nobody', '0', NULL),
(637, '637', 'nobody', '0', NULL),
(638, '638', 'nobody', '0', NULL),
(639, '639', 'nobody', '0', NULL),
(640, '640', 'nobody', '0', NULL),
(641, '641', 'nobody', '0', NULL),
(642, '642', 'nobody', '0', NULL),
(643, '643', 'nobody', '0', NULL),
(644, '644', 'nobody', '0', NULL),
(645, '645', 'nobody', '0', NULL),
(646, '646', 'nobody', '0', NULL),
(647, '647', 'nobody', '0', NULL),
(648, '648', 'nobody', '0', NULL),
(649, '649', 'nobody', '0', NULL),
(650, '650', 'nobody', '0', NULL),
(651, '651', 'nobody', '0', NULL),
(652, '652', 'nobody', '0', NULL),
(653, '653', 'nobody', '0', NULL),
(654, '654', 'nobody', '0', NULL),
(655, '655', 'nobody', '0', NULL),
(656, '656', 'nobody', '0', NULL),
(657, '657', 'nobody', '0', NULL),
(658, '658', 'nobody', '0', NULL),
(659, '659', 'nobody', '0', NULL),
(660, '660', 'nobody', '0', NULL),
(661, '661', 'nobody', '0', NULL),
(662, '662', 'nobody', '0', NULL),
(663, '663', 'nobody', '0', NULL),
(664, '664', 'nobody', '0', NULL),
(665, '665', 'nobody', '0', NULL),
(666, '666', 'nobody', '0', NULL),
(667, '667', 'nobody', '0', NULL),
(668, '668', 'nobody', '0', NULL),
(669, '669', 'nobody', '0', NULL),
(670, '670', 'nobody', '0', NULL),
(671, '671', 'nobody', '0', NULL),
(672, '672', 'nobody', '0', NULL),
(673, '673', 'nobody', '0', NULL),
(674, '674', 'nobody', '0', NULL),
(675, '675', 'nobody', '0', NULL),
(676, '676', 'nobody', '0', NULL),
(677, '677', 'nobody', '0', NULL),
(678, '678', 'nobody', '0', NULL),
(679, '679', 'nobody', '0', NULL),
(680, '680', 'nobody', '0', NULL),
(681, '681', 'nobody', '0', NULL),
(682, '682', 'nobody', '0', NULL),
(683, '683', 'nobody', '0', NULL),
(684, '684', 'nobody', '0', NULL),
(685, '685', 'nobody', '0', NULL),
(686, '686', 'nobody', '0', NULL),
(687, '687', 'nobody', '0', NULL),
(688, '688', 'nobody', '0', NULL),
(689, '689', 'nobody', '0', NULL),
(690, '690', 'nobody', '0', NULL),
(691, '691', 'nobody', '0', NULL),
(692, '692', 'nobody', '0', NULL),
(693, '693', 'nobody', '0', NULL),
(694, '694', 'nobody', '0', NULL),
(695, '695', 'nobody', '0', NULL),
(696, '696', 'nobody', '0', NULL),
(697, '697', 'nobody', '0', NULL),
(698, '698', 'nobody', '0', NULL),
(699, '699', 'nobody', '0', NULL),
(700, '700', 'nobody', '0', NULL),
(701, '701', 'nobody', '0', NULL),
(702, '702', 'nobody', '0', NULL),
(703, '703', 'nobody', '0', NULL),
(704, '704', 'nobody', '0', NULL),
(705, '705', 'nobody', '0', NULL),
(706, '706', 'nobody', '0', NULL),
(707, '707', 'nobody', '0', NULL),
(708, '708', 'nobody', '0', NULL),
(709, '709', 'nobody', '0', NULL),
(710, '710', 'nobody', '0', NULL),
(711, '711', 'nobody', '0', NULL),
(712, '712', 'nobody', '0', NULL),
(713, '713', 'nobody', '0', NULL),
(714, '714', 'nobody', '0', NULL),
(715, '715', 'nobody', '0', NULL),
(716, '716', 'nobody', '0', NULL),
(717, '717', 'nobody', '0', NULL),
(718, '718', 'nobody', '0', NULL),
(719, '719', 'nobody', '0', NULL),
(720, '720', 'nobody', '0', NULL),
(721, '721', 'nobody', '0', NULL),
(722, '722', 'nobody', '0', NULL),
(723, '723', 'nobody', '0', NULL),
(724, '724', 'nobody', '0', NULL),
(725, '725', 'nobody', '0', NULL),
(726, '726', 'nobody', '0', NULL),
(727, '727', 'nobody', '0', NULL),
(728, '728', 'nobody', '0', NULL),
(729, '729', 'nobody', '0', NULL),
(730, '730', 'nobody', '0', NULL),
(731, '731', 'nobody', '0', NULL),
(732, '732', 'nobody', '0', NULL),
(733, '733', 'nobody', '0', NULL),
(734, '734', 'nobody', '0', NULL),
(735, '735', 'nobody', '0', NULL),
(736, '736', 'nobody', '0', NULL),
(737, '737', 'nobody', '0', NULL),
(738, '738', 'nobody', '0', NULL),
(739, '739', 'nobody', '0', NULL),
(740, '740', 'nobody', '0', NULL),
(741, '741', 'nobody', '0', NULL),
(742, '742', 'nobody', '0', NULL),
(743, '743', 'nobody', '0', NULL),
(744, '744', 'nobody', '0', NULL),
(745, '745', 'nobody', '0', NULL),
(746, '746', 'nobody', '0', NULL),
(747, '747', 'nobody', '0', NULL),
(748, '748', 'nobody', '0', NULL),
(749, '749', 'nobody', '0', NULL),
(750, '750', 'nobody', '0', NULL),
(751, '751', 'nobody', '0', NULL),
(752, '752', 'nobody', '0', NULL),
(753, '753', 'nobody', '0', NULL),
(754, '754', 'nobody', '0', NULL),
(755, '755', 'nobody', '0', NULL),
(756, '756', 'nobody', '0', NULL),
(757, '757', 'nobody', '0', NULL),
(758, '758', 'nobody', '0', NULL),
(759, '759', 'nobody', '0', NULL),
(760, '760', 'nobody', '0', NULL),
(761, '761', 'nobody', '0', NULL),
(762, '762', 'nobody', '0', NULL),
(763, '763', 'nobody', '0', NULL),
(764, '764', 'nobody', '0', NULL),
(765, '765', 'nobody', '0', NULL),
(766, '766', 'nobody', '0', NULL),
(767, '767', 'nobody', '0', NULL),
(768, '768', 'nobody', '0', NULL),
(769, '769', 'nobody', '0', NULL),
(770, '770', 'nobody', '0', NULL),
(771, '771', 'nobody', '0', NULL),
(772, '772', 'nobody', '0', NULL),
(773, '773', 'nobody', '0', NULL),
(774, '774', 'nobody', '0', NULL),
(775, '775', 'nobody', '0', NULL),
(776, '776', 'nobody', '0', NULL),
(777, '777', 'nobody', '0', NULL),
(778, '778', 'nobody', '0', NULL),
(779, '779', 'nobody', '0', NULL),
(780, '780', 'nobody', '0', NULL),
(781, '781', 'nobody', '0', NULL),
(782, '782', 'nobody', '0', NULL),
(783, '783', 'nobody', '0', NULL),
(784, '784', 'nobody', '0', NULL),
(785, '785', 'nobody', '0', NULL),
(786, '786', 'nobody', '0', NULL),
(787, '787', 'nobody', '0', NULL),
(788, '788', 'nobody', '0', NULL),
(789, '789', 'nobody', '0', NULL),
(790, '790', 'nobody', '0', NULL),
(791, '791', 'nobody', '0', NULL),
(792, '792', 'nobody', '0', NULL),
(793, '793', 'nobody', '0', NULL),
(794, '794', 'nobody', '0', NULL),
(795, '795', 'nobody', '0', NULL),
(796, '796', 'nobody', '0', NULL),
(797, '797', 'nobody', '0', NULL),
(798, '798', 'nobody', '0', NULL),
(799, '799', 'nobody', '0', NULL),
(800, '800', 'nobody', '0', NULL),
(801, '801', 'nobody', '0', NULL),
(802, '802', 'nobody', '0', NULL),
(803, '803', 'nobody', '0', NULL),
(804, '804', 'nobody', '0', NULL),
(805, '805', 'nobody', '0', NULL),
(806, '806', 'nobody', '0', NULL),
(807, '807', 'nobody', '0', NULL),
(808, '808', 'nobody', '0', NULL),
(809, '809', 'nobody', '0', NULL),
(810, '810', 'nobody', '0', NULL),
(811, '811', 'nobody', '0', NULL),
(812, '812', 'nobody', '0', NULL),
(813, '813', 'nobody', '0', NULL),
(814, '814', 'nobody', '0', NULL),
(815, '815', 'nobody', '0', NULL),
(816, '816', 'nobody', '0', NULL),
(817, '817', 'nobody', '0', NULL),
(818, '818', 'nobody', '0', NULL),
(819, '819', 'nobody', '0', NULL),
(820, '820', 'nobody', '0', NULL),
(821, '821', 'nobody', '0', NULL),
(822, '822', 'nobody', '0', NULL),
(823, '823', 'nobody', '0', NULL),
(824, '824', 'nobody', '0', NULL),
(825, '825', 'nobody', '0', NULL),
(826, '826', 'nobody', '0', NULL),
(827, '827', 'nobody', '0', NULL),
(828, '828', 'nobody', '0', NULL),
(829, '829', 'nobody', '0', NULL),
(830, '830', 'nobody', '0', NULL),
(831, '831', 'nobody', '0', NULL),
(832, '832', 'nobody', '0', NULL),
(833, '833', 'nobody', '0', NULL),
(834, '834', 'nobody', '0', NULL),
(835, '835', 'nobody', '0', NULL),
(836, '836', 'nobody', '0', NULL),
(837, '837', 'nobody', '0', NULL),
(838, '838', 'nobody', '0', NULL),
(839, '839', 'nobody', '0', NULL),
(840, '840', 'nobody', '0', NULL),
(841, '841', 'nobody', '0', NULL),
(842, '842', 'nobody', '0', NULL),
(843, '843', 'nobody', '0', NULL),
(844, '844', 'nobody', '0', NULL),
(845, '845', 'nobody', '0', NULL),
(846, '846', 'nobody', '0', NULL),
(847, '847', 'nobody', '0', NULL),
(848, '848', 'nobody', '0', NULL),
(849, '849', 'nobody', '0', NULL),
(850, '850', 'nobody', '0', NULL),
(851, '851', 'nobody', '0', NULL),
(852, '852', 'nobody', '0', NULL),
(853, '853', 'nobody', '0', NULL),
(854, '854', 'nobody', '0', NULL),
(855, '855', 'nobody', '0', NULL),
(856, '856', 'nobody', '0', NULL),
(857, '857', 'nobody', '0', NULL),
(858, '858', 'nobody', '0', NULL),
(859, '859', 'nobody', '0', NULL),
(860, '860', 'nobody', '0', NULL),
(861, '861', 'nobody', '0', NULL),
(862, '862', 'nobody', '0', NULL),
(863, '863', 'nobody', '0', NULL),
(864, '864', 'nobody', '0', NULL),
(865, '865', 'nobody', '0', NULL),
(866, '866', 'nobody', '0', NULL),
(867, '867', 'nobody', '0', NULL),
(868, '868', 'nobody', '0', NULL),
(869, '869', 'nobody', '0', NULL),
(870, '870', 'nobody', '0', NULL),
(871, '871', 'nobody', '0', NULL),
(872, '872', 'nobody', '0', NULL),
(873, '873', 'nobody', '0', NULL),
(874, '874', 'nobody', '0', NULL),
(875, '875', 'nobody', '0', NULL),
(876, '876', 'nobody', '0', NULL),
(877, '877', 'nobody', '0', NULL),
(878, '878', 'nobody', '0', NULL),
(879, '879', 'nobody', '0', NULL),
(880, '880', 'nobody', '0', NULL),
(881, '881', 'nobody', '0', NULL),
(882, '882', 'nobody', '0', NULL),
(883, '883', 'nobody', '0', NULL),
(884, '884', 'nobody', '0', NULL),
(885, '885', 'nobody', '0', NULL),
(886, '886', 'nobody', '0', NULL),
(887, '887', 'nobody', '0', NULL),
(888, '888', 'nobody', '0', NULL),
(889, '889', 'nobody', '0', NULL),
(890, '890', 'nobody', '0', NULL),
(891, '891', 'nobody', '0', NULL),
(892, '892', 'nobody', '0', NULL),
(893, '893', 'nobody', '0', NULL),
(894, '894', 'nobody', '0', NULL),
(895, '895', 'nobody', '0', NULL),
(896, '896', 'nobody', '0', NULL),
(897, '897', 'nobody', '0', NULL),
(898, '898', 'nobody', '0', NULL),
(899, '899', 'nobody', '0', NULL),
(900, '900', 'nobody', '0', NULL),
(901, '901', 'nobody', '0', NULL),
(902, '902', 'nobody', '0', NULL),
(903, '903', 'nobody', '0', NULL),
(904, '904', 'nobody', '0', NULL),
(905, '905', 'nobody', '0', NULL),
(906, '906', 'nobody', '0', NULL),
(907, '907', 'nobody', '0', NULL),
(908, '908', 'nobody', '0', NULL),
(909, '909', 'nobody', '0', NULL),
(910, '910', 'nobody', '0', NULL),
(911, '911', 'nobody', '0', NULL),
(912, '912', 'nobody', '0', NULL),
(913, '913', 'nobody', '0', NULL),
(914, '914', 'nobody', '0', NULL),
(915, '915', 'nobody', '0', NULL),
(916, '916', 'nobody', '0', NULL),
(917, '917', 'nobody', '0', NULL),
(918, '918', 'nobody', '0', NULL),
(919, '919', 'nobody', '0', NULL),
(920, '920', 'nobody', '0', NULL),
(921, '921', 'nobody', '0', NULL),
(922, '922', 'nobody', '0', NULL),
(923, '923', 'nobody', '0', NULL),
(924, '924', 'nobody', '0', NULL),
(925, '925', 'nobody', '0', NULL),
(926, '926', 'nobody', '0', NULL),
(927, '927', 'nobody', '0', NULL),
(928, '928', 'nobody', '0', NULL),
(929, '929', 'nobody', '0', NULL),
(930, '930', 'nobody', '0', NULL),
(931, '931', 'nobody', '0', NULL),
(932, '932', 'nobody', '0', NULL),
(933, '933', 'nobody', '0', NULL),
(934, '934', 'nobody', '0', NULL),
(935, '935', 'nobody', '0', NULL),
(936, '936', 'nobody', '0', NULL),
(937, '937', 'nobody', '0', NULL),
(938, '938', 'nobody', '0', NULL),
(939, '939', 'nobody', '0', NULL),
(940, '940', 'nobody', '0', NULL),
(941, '941', 'nobody', '0', NULL),
(942, '942', 'nobody', '0', NULL),
(943, '943', 'nobody', '0', NULL),
(944, '944', 'nobody', '0', NULL),
(945, '945', 'nobody', '0', NULL),
(946, '946', 'nobody', '0', NULL),
(947, '947', 'nobody', '0', NULL),
(948, '948', 'nobody', '0', NULL),
(949, '949', 'nobody', '0', NULL),
(950, '950', 'nobody', '0', NULL),
(951, '951', 'nobody', '0', NULL),
(952, '952', 'nobody', '0', NULL),
(953, '953', 'nobody', '0', NULL),
(954, '954', 'nobody', '0', NULL),
(955, '955', 'nobody', '0', NULL),
(956, '956', 'nobody', '0', NULL),
(957, '957', 'nobody', '0', NULL),
(958, '958', 'nobody', '0', NULL),
(959, '959', 'nobody', '0', NULL),
(960, '960', 'nobody', '0', NULL),
(961, '961', 'nobody', '0', NULL),
(962, '962', 'nobody', '0', NULL),
(963, '963', 'nobody', '0', NULL),
(964, '964', 'nobody', '0', NULL),
(965, '965', 'nobody', '0', NULL),
(966, '966', 'nobody', '0', NULL),
(967, '967', 'nobody', '0', NULL),
(968, '968', 'nobody', '0', NULL),
(969, '969', 'nobody', '0', NULL),
(970, '970', 'nobody', '0', NULL),
(971, '971', 'nobody', '0', NULL),
(972, '972', 'nobody', '0', NULL),
(973, '973', 'nobody', '0', NULL),
(974, '974', 'nobody', '0', NULL),
(975, '975', 'nobody', '0', NULL),
(976, '976', 'nobody', '0', NULL),
(977, '977', 'nobody', '0', NULL),
(978, '978', 'nobody', '0', NULL),
(979, '979', 'nobody', '0', NULL),
(980, '980', 'nobody', '0', NULL),
(981, '981', 'nobody', '0', NULL),
(982, '982', 'nobody', '0', NULL),
(983, '983', 'nobody', '0', NULL),
(984, '984', 'nobody', '0', NULL),
(985, '985', 'nobody', '0', NULL),
(986, '986', 'nobody', '0', NULL),
(987, '987', 'nobody', '0', NULL),
(988, '988', 'nobody', '0', NULL),
(989, '989', 'nobody', '0', NULL),
(990, '990', 'nobody', '0', NULL),
(991, '991', 'nobody', '0', NULL),
(992, '992', 'nobody', '0', NULL),
(993, '993', 'nobody', '0', NULL),
(994, '994', 'nobody', '0', NULL),
(995, '995', 'nobody', '0', NULL),
(996, '996', 'nobody', '0', NULL),
(997, '997', 'nobody', '0', NULL),
(998, '998', 'nobody', '0', NULL),
(999, '999', 'nobody', '0', NULL),
(1000, '1000', 'nobody', '0', NULL),
(1001, '1001', 'nobody', '0', NULL),
(1002, '1002', 'nobody', '0', NULL),
(1003, '1003', 'nobody', '0', NULL),
(1004, '1004', 'nobody', '0', NULL),
(1005, '1005', 'nobody', '0', NULL),
(1006, '1006', 'nobody', '0', NULL),
(1007, '1007', 'nobody', '0', NULL),
(1008, '1008', 'nobody', '0', NULL),
(1009, '1009', 'nobody', '0', NULL),
(1010, '1010', 'nobody', '0', NULL),
(1011, '1011', 'nobody', '0', NULL),
(1012, '1012', 'nobody', '0', NULL),
(1013, '1013', 'nobody', '0', NULL),
(1014, '1014', 'nobody', '0', NULL),
(1015, '1015', 'nobody', '0', NULL),
(1016, '1016', 'nobody', '0', NULL),
(1017, '1017', 'nobody', '0', NULL),
(1018, '1018', 'nobody', '0', NULL),
(1019, '1019', 'nobody', '0', NULL),
(1020, '1020', 'nobody', '0', NULL),
(1021, '1021', 'nobody', '0', NULL),
(1022, '1022', 'nobody', '0', NULL),
(1023, '1023', 'nobody', '0', NULL),
(1024, '1024', 'nobody', '0', NULL),
(1025, '1025', 'nobody', '0', NULL),
(1026, '1026', 'nobody', '0', NULL),
(1027, '1027', 'nobody', '0', NULL),
(1028, '1028', 'nobody', '0', NULL),
(1029, '1029', 'nobody', '0', NULL),
(1030, '1030', 'nobody', '0', NULL),
(1031, '1031', 'nobody', '0', NULL),
(1032, '1032', 'nobody', '0', NULL),
(1033, '1033', 'nobody', '0', NULL),
(1034, '1034', 'nobody', '0', NULL),
(1035, '1035', 'nobody', '0', NULL),
(1036, '1036', 'nobody', '0', NULL),
(1037, '1037', 'nobody', '0', NULL),
(1038, '1038', 'nobody', '0', NULL),
(1039, '1039', 'nobody', '0', NULL),
(1040, '1040', 'nobody', '0', NULL),
(1041, '1041', 'nobody', '0', NULL),
(1042, '1042', 'nobody', '0', NULL),
(1043, '1043', 'nobody', '0', NULL),
(1044, '1044', 'nobody', '0', NULL),
(1045, '1045', 'nobody', '0', NULL),
(1046, '1046', 'nobody', '0', NULL),
(1047, '1047', 'nobody', '0', NULL),
(1048, '1048', 'nobody', '0', NULL),
(1049, '1049', 'nobody', '0', NULL),
(1050, '1050', 'nobody', '0', NULL),
(1051, '1051', 'nobody', '0', NULL),
(1052, '1052', 'nobody', '0', NULL),
(1053, '1053', 'nobody', '0', NULL),
(1054, '1054', 'nobody', '0', NULL),
(1055, '1055', 'nobody', '0', NULL),
(1056, '1056', 'nobody', '0', NULL),
(1057, '1057', 'nobody', '0', NULL),
(1058, '1058', 'nobody', '0', NULL),
(1059, '1059', 'nobody', '0', NULL),
(1060, '1060', 'nobody', '0', NULL),
(1061, '1061', 'nobody', '0', NULL),
(1062, '1062', 'nobody', '0', NULL),
(1063, '1063', 'nobody', '0', NULL),
(1064, '1064', 'nobody', '0', NULL),
(1065, '1065', 'nobody', '0', NULL),
(1066, '1066', 'nobody', '0', NULL),
(1067, '1067', 'nobody', '0', NULL),
(1068, '1068', 'nobody', '0', NULL),
(1069, '1069', 'nobody', '0', NULL),
(1070, '1070', 'nobody', '0', NULL),
(1071, '1071', 'nobody', '0', NULL),
(1072, '1072', 'nobody', '0', NULL),
(1073, '1073', 'nobody', '0', NULL),
(1074, '1074', 'nobody', '0', NULL),
(1075, '1075', 'nobody', '0', NULL),
(1076, '1076', 'nobody', '0', NULL),
(1077, '1077', 'nobody', '0', NULL),
(1078, '1078', 'nobody', '0', NULL),
(1079, '1079', 'nobody', '0', NULL),
(1080, '1080', 'nobody', '0', NULL),
(1081, '1081', 'nobody', '0', NULL),
(1082, '1082', 'nobody', '0', NULL),
(1083, '1083', 'nobody', '0', NULL),
(1084, '1084', 'nobody', '0', NULL),
(1085, '1085', 'nobody', '0', NULL),
(1086, '1086', 'nobody', '0', NULL),
(1087, '1087', 'nobody', '0', NULL),
(1088, '1088', 'nobody', '0', NULL),
(1089, '1089', 'nobody', '0', NULL),
(1090, '1090', 'nobody', '0', NULL),
(1091, '1091', 'nobody', '0', NULL),
(1092, '1092', 'nobody', '0', NULL),
(1093, '1093', 'nobody', '0', NULL),
(1094, '1094', 'nobody', '0', NULL),
(1095, '1095', 'nobody', '0', NULL),
(1096, '1096', 'nobody', '0', NULL),
(1097, '1097', 'nobody', '0', NULL),
(1098, '1098', 'nobody', '0', NULL),
(1099, '1099', 'nobody', '0', NULL),
(1100, '1100', 'nobody', '0', NULL),
(1101, '1101', 'nobody', '0', NULL),
(1102, '1102', 'nobody', '0', NULL),
(1103, '1103', 'nobody', '0', NULL),
(1104, '1104', 'nobody', '0', NULL),
(1105, '1105', 'nobody', '0', NULL),
(1106, '1106', 'nobody', '0', NULL),
(1107, '1107', 'nobody', '0', NULL),
(1108, '1108', 'nobody', '0', NULL),
(1109, '1109', 'nobody', '0', NULL),
(1110, '1110', 'nobody', '0', NULL),
(1111, '1111', 'nobody', '0', NULL),
(1112, '1112', 'nobody', '0', NULL),
(1113, '1113', 'nobody', '0', NULL),
(1114, '1114', 'nobody', '0', NULL),
(1115, '1115', 'nobody', '0', NULL),
(1116, '1116', 'nobody', '0', NULL),
(1117, '1117', 'nobody', '0', NULL),
(1118, '1118', 'nobody', '0', NULL),
(1119, '1119', 'nobody', '0', NULL),
(1120, '1120', 'nobody', '0', NULL),
(1121, '1121', 'nobody', '0', NULL),
(1122, '1122', 'nobody', '0', NULL),
(1123, '1123', 'nobody', '0', NULL),
(1124, '1124', 'nobody', '0', NULL),
(1125, '1125', 'nobody', '0', NULL),
(1126, '1126', 'nobody', '0', NULL),
(1127, '1127', 'nobody', '0', NULL),
(1128, '1128', 'nobody', '0', NULL),
(1129, '1129', 'nobody', '0', NULL),
(1130, '1130', 'nobody', '0', NULL),
(1131, '1131', 'nobody', '0', NULL),
(1132, '1132', 'nobody', '0', NULL),
(1133, '1133', 'nobody', '0', NULL),
(1134, '1134', 'nobody', '0', NULL),
(1135, '1135', 'nobody', '0', NULL),
(1136, '1136', 'nobody', '0', NULL),
(1137, '1137', 'nobody', '0', NULL),
(1138, '1138', 'nobody', '0', NULL),
(1139, '1139', 'nobody', '0', NULL),
(1140, '1140', 'nobody', '0', NULL),
(1141, '1141', 'nobody', '0', NULL),
(1142, '1142', 'nobody', '0', NULL),
(1143, '1143', 'nobody', '0', NULL),
(1144, '1144', 'nobody', '0', NULL),
(1145, '1145', 'nobody', '0', NULL),
(1146, '1146', 'nobody', '0', NULL),
(1147, '1147', 'nobody', '0', NULL),
(1148, '1148', 'nobody', '0', NULL),
(1149, '1149', 'nobody', '0', NULL),
(1150, '1150', 'nobody', '0', NULL),
(1151, '1151', 'nobody', '0', NULL),
(1152, '1152', 'nobody', '0', NULL),
(1153, '1153', 'nobody', '0', NULL),
(1154, '1154', 'nobody', '0', NULL),
(1155, '1155', 'nobody', '0', NULL),
(1156, '1156', 'nobody', '0', NULL),
(1157, '1157', 'nobody', '0', NULL),
(1158, '1158', 'nobody', '0', NULL),
(1159, '1159', 'nobody', '0', NULL),
(1160, '1160', 'nobody', '0', NULL),
(1161, '1161', 'nobody', '0', NULL),
(1162, '1162', 'nobody', '0', NULL),
(1163, '1163', 'nobody', '0', NULL),
(1164, '1164', 'nobody', '0', NULL),
(1165, '1165', 'nobody', '0', NULL),
(1166, '1166', 'nobody', '0', NULL),
(1167, '1167', 'nobody', '0', NULL),
(1168, '1168', 'nobody', '0', NULL),
(1169, '1169', 'nobody', '0', NULL),
(1170, '1170', 'nobody', '0', NULL),
(1171, '1171', 'nobody', '0', NULL),
(1172, '1172', 'nobody', '0', NULL),
(1173, '1173', 'nobody', '0', NULL),
(1174, '1174', 'nobody', '0', NULL),
(1175, '1175', 'nobody', '0', NULL),
(1176, '1176', 'nobody', '0', NULL),
(1177, '1177', 'nobody', '0', NULL),
(1178, '1178', 'nobody', '0', NULL),
(1179, '1179', 'nobody', '0', NULL),
(1180, '1180', 'nobody', '0', NULL),
(1181, '1181', 'nobody', '0', NULL),
(1182, '1182', 'nobody', '0', NULL),
(1183, '1183', 'nobody', '0', NULL),
(1184, '1184', 'nobody', '0', NULL),
(1185, '1185', 'nobody', '0', NULL),
(1186, '1186', 'nobody', '0', NULL),
(1187, '1187', 'nobody', '0', NULL),
(1188, '1188', 'nobody', '0', NULL),
(1189, '1189', 'nobody', '0', NULL),
(1190, '1190', 'nobody', '0', NULL),
(1191, '1191', 'nobody', '0', NULL),
(1192, '1192', 'nobody', '0', NULL),
(1193, '1193', 'nobody', '0', NULL),
(1194, '1194', 'nobody', '0', NULL),
(1195, '1195', 'nobody', '0', NULL),
(1196, '1196', 'nobody', '0', NULL),
(1197, '1197', 'nobody', '0', NULL),
(1198, '1198', 'nobody', '0', NULL),
(1199, '1199', 'nobody', '0', NULL),
(1200, '1200', 'nobody', '0', NULL),
(1201, '1201', 'nobody', '0', NULL),
(1202, '1202', 'nobody', '0', NULL),
(1203, '1203', 'nobody', '0', NULL),
(1204, '1204', 'nobody', '0', NULL),
(1205, '1205', 'nobody', '0', NULL),
(1206, '1206', 'nobody', '0', NULL),
(1207, '1207', 'nobody', '0', NULL),
(1208, '1208', 'nobody', '0', NULL),
(1209, '1209', 'nobody', '0', NULL),
(1210, '1210', 'nobody', '0', NULL),
(1211, '1211', 'nobody', '0', NULL),
(1212, '1212', 'nobody', '0', NULL),
(1213, '1213', 'nobody', '0', NULL),
(1214, '1214', 'nobody', '0', NULL),
(1215, '1215', 'nobody', '0', NULL),
(1216, '1216', 'nobody', '0', NULL),
(1217, '1217', 'nobody', '0', NULL),
(1218, '1218', 'nobody', '0', NULL),
(1219, '1219', 'nobody', '0', NULL),
(1220, '1220', 'nobody', '0', NULL),
(1221, '1221', 'nobody', '0', NULL),
(1222, '1222', 'nobody', '0', NULL),
(1223, '1223', 'nobody', '0', NULL),
(1224, '1224', 'nobody', '0', NULL),
(1225, '1225', 'nobody', '0', NULL),
(1226, '1226', 'nobody', '0', NULL),
(1227, '1227', 'nobody', '0', NULL),
(1228, '1228', 'nobody', '0', NULL),
(1229, '1229', 'nobody', '0', NULL),
(1230, '1230', 'nobody', '0', NULL),
(1231, '1231', 'nobody', '0', NULL),
(1232, '1232', 'nobody', '0', NULL),
(1233, '1233', 'nobody', '0', NULL),
(1234, '1234', 'nobody', '0', NULL),
(1235, '1235', 'nobody', '0', NULL),
(1236, '1236', 'nobody', '0', NULL),
(1237, '1237', 'nobody', '0', NULL),
(1238, '1238', 'nobody', '0', NULL),
(1239, '1239', 'nobody', '0', NULL),
(1240, '1240', 'nobody', '0', NULL),
(1241, '1241', 'nobody', '0', NULL),
(1242, '1242', 'nobody', '0', NULL),
(1243, '1243', 'nobody', '0', NULL),
(1244, '1244', 'nobody', '0', NULL),
(1245, '1245', 'nobody', '0', NULL),
(1246, '1246', 'nobody', '0', NULL),
(1247, '1247', 'nobody', '0', NULL),
(1248, '1248', 'nobody', '0', NULL),
(1249, '1249', 'nobody', '0', NULL),
(1250, '1250', 'nobody', '0', NULL),
(1251, '1251', 'nobody', '0', NULL),
(1252, '1252', 'nobody', '0', NULL),
(1253, '1253', 'nobody', '0', NULL),
(1254, '1254', 'nobody', '0', NULL),
(1255, '1255', 'nobody', '0', NULL),
(1256, '1256', 'nobody', '0', NULL),
(1257, '1257', 'nobody', '0', NULL),
(1258, '1258', 'nobody', '0', NULL),
(1259, '1259', 'nobody', '0', NULL),
(1260, '1260', 'nobody', '0', NULL),
(1261, '1261', 'nobody', '0', NULL),
(1262, '1262', 'nobody', '0', NULL),
(1263, '1263', 'nobody', '0', NULL),
(1264, '1264', 'nobody', '0', NULL),
(1265, '1265', 'nobody', '0', NULL),
(1266, '1266', 'nobody', '0', NULL),
(1267, '1267', 'nobody', '0', NULL),
(1268, '1268', 'nobody', '0', NULL),
(1269, '1269', 'nobody', '0', NULL),
(1270, '1270', 'nobody', '0', NULL),
(1271, '1271', 'nobody', '0', NULL),
(1272, '1272', 'nobody', '0', NULL),
(1273, '1273', 'nobody', '0', NULL),
(1274, '1274', 'nobody', '0', NULL),
(1275, '1275', 'nobody', '0', NULL),
(1276, '1276', 'nobody', '0', NULL),
(1277, '1277', 'nobody', '0', NULL),
(1278, '1278', 'nobody', '0', NULL),
(1279, '1279', 'nobody', '0', NULL),
(1280, '1280', 'nobody', '0', NULL),
(1281, '1281', 'nobody', '0', NULL),
(1282, '1282', 'nobody', '0', NULL),
(1283, '1283', 'nobody', '0', NULL),
(1284, '1284', 'nobody', '0', NULL),
(1285, '1285', 'nobody', '0', NULL),
(1286, '1286', 'nobody', '0', NULL),
(1287, '1287', 'nobody', '0', NULL),
(1288, '1288', 'nobody', '0', NULL),
(1289, '1289', 'nobody', '0', NULL),
(1290, '1290', 'nobody', '0', NULL),
(1291, '1291', 'nobody', '0', NULL),
(1292, '1292', 'nobody', '0', NULL),
(1293, '1293', 'nobody', '0', NULL),
(1294, '1294', 'nobody', '0', NULL),
(1295, '1295', 'nobody', '0', NULL),
(1296, '1296', 'nobody', '0', NULL),
(1297, '1297', 'nobody', '0', NULL),
(1298, '1298', 'nobody', '0', NULL),
(1299, '1299', 'nobody', '0', NULL),
(1300, '1300', 'nobody', '0', NULL),
(1301, '1301', 'nobody', '0', NULL),
(1302, '1302', 'nobody', '0', NULL),
(1303, '1303', 'nobody', '0', NULL),
(1304, '1304', 'nobody', '0', NULL),
(1305, '1305', 'nobody', '0', NULL),
(1306, '1306', 'nobody', '0', NULL),
(1307, '1307', 'nobody', '0', NULL),
(1308, '1308', 'nobody', '0', NULL),
(1309, '1309', 'nobody', '0', NULL),
(1310, '1310', 'nobody', '0', NULL),
(1311, '1311', 'nobody', '0', NULL),
(1312, '1312', 'nobody', '0', NULL),
(1313, '1313', 'nobody', '0', NULL),
(1314, '1314', 'nobody', '0', NULL),
(1315, '1315', 'nobody', '0', NULL),
(1316, '1316', 'nobody', '0', NULL),
(1317, '1317', 'nobody', '0', NULL),
(1318, '1318', 'nobody', '0', NULL),
(1319, '1319', 'nobody', '0', NULL),
(1320, '1320', 'nobody', '0', NULL),
(1321, '1321', 'nobody', '0', NULL),
(1322, '1322', 'nobody', '0', NULL),
(1323, '1323', 'nobody', '0', NULL),
(1324, '1324', 'nobody', '0', NULL),
(1325, '1325', 'nobody', '0', NULL),
(1326, '1326', 'nobody', '0', NULL),
(1327, '1327', 'nobody', '0', NULL),
(1328, '1328', 'nobody', '0', NULL),
(1329, '1329', 'nobody', '0', NULL),
(1330, '1330', 'nobody', '0', NULL),
(1331, '1331', 'nobody', '0', NULL),
(1332, '1332', 'nobody', '0', NULL),
(1333, '1333', 'nobody', '0', NULL),
(1334, '1334', 'nobody', '0', NULL),
(1335, '1335', 'nobody', '0', NULL),
(1336, '1336', 'nobody', '0', NULL),
(1337, '1337', 'nobody', '0', NULL),
(1338, '1338', 'nobody', '0', NULL),
(1339, '1339', 'nobody', '0', NULL),
(1340, '1340', 'nobody', '0', NULL),
(1341, '1341', 'nobody', '0', NULL),
(1342, '1342', 'nobody', '0', NULL),
(1343, '1343', 'nobody', '0', NULL),
(1344, '1344', 'nobody', '0', NULL),
(1345, '1345', 'nobody', '0', NULL),
(1346, '1346', 'nobody', '0', NULL),
(1347, '1347', 'nobody', '0', NULL),
(1348, '1348', 'nobody', '0', NULL),
(1349, '1349', 'nobody', '0', NULL),
(1350, '1350', 'nobody', '0', NULL),
(1351, '1351', 'nobody', '0', NULL),
(1352, '1352', 'nobody', '0', NULL),
(1353, '1353', 'nobody', '0', NULL),
(1354, '1354', 'nobody', '0', NULL),
(1355, '1355', 'nobody', '0', NULL),
(1356, '1356', 'nobody', '0', NULL),
(1357, '1357', 'nobody', '0', NULL),
(1358, '1358', 'nobody', '0', NULL),
(1359, '1359', 'nobody', '0', NULL),
(1360, '1360', 'nobody', '0', NULL),
(1361, '1361', 'nobody', '0', NULL),
(1362, '1362', 'nobody', '0', NULL),
(1363, '1363', 'nobody', '0', NULL),
(1364, '1364', 'nobody', '0', NULL),
(1365, '1365', 'nobody', '0', NULL),
(1366, '1366', 'nobody', '0', NULL),
(1367, '1367', 'nobody', '0', NULL),
(1368, '1368', 'nobody', '0', NULL),
(1369, '1369', 'nobody', '0', NULL),
(1370, '1370', 'nobody', '0', NULL),
(1371, '1371', 'nobody', '0', NULL),
(1372, '1372', 'nobody', '0', NULL),
(1373, '1373', 'nobody', '0', NULL),
(1374, '1374', 'nobody', '0', NULL),
(1375, '1375', 'nobody', '0', NULL),
(1376, '1376', 'nobody', '0', NULL),
(1377, '1377', 'nobody', '0', NULL),
(1378, '1378', 'nobody', '0', NULL),
(1379, '1379', 'nobody', '0', NULL),
(1380, '1380', 'nobody', '0', NULL),
(1381, '1381', 'nobody', '0', NULL),
(1382, '1382', 'nobody', '0', NULL),
(1383, '1383', 'nobody', '0', NULL),
(1384, '1384', 'nobody', '0', NULL),
(1385, '1385', 'nobody', '0', NULL),
(1386, '1386', 'nobody', '0', NULL),
(1387, '1387', 'nobody', '0', NULL),
(1388, '1388', 'nobody', '0', NULL),
(1389, '1389', 'nobody', '0', NULL),
(1390, '1390', 'nobody', '0', NULL),
(1391, '1391', 'nobody', '0', NULL),
(1392, '1392', 'nobody', '0', NULL),
(1393, '1393', 'nobody', '0', NULL),
(1394, '1394', 'nobody', '0', NULL),
(1395, '1395', 'nobody', '0', NULL),
(1396, '1396', 'nobody', '0', NULL),
(1397, '1397', 'nobody', '0', NULL),
(1398, '1398', 'nobody', '0', NULL),
(1399, '1399', 'nobody', '0', NULL),
(1400, '1400', 'nobody', '0', NULL),
(1401, '1401', 'nobody', '0', NULL),
(1402, '1402', 'nobody', '0', NULL),
(1403, '1403', 'nobody', '0', NULL),
(1404, '1404', 'nobody', '0', NULL),
(1405, '1405', 'nobody', '0', NULL),
(1406, '1406', 'nobody', '0', NULL),
(1407, '1407', 'nobody', '0', NULL),
(1408, '1408', 'nobody', '0', NULL),
(1409, '1409', 'nobody', '0', NULL),
(1410, '1410', 'nobody', '0', NULL),
(1411, '1411', 'nobody', '0', NULL),
(1412, '1412', 'nobody', '0', NULL),
(1413, '1413', 'nobody', '0', NULL),
(1414, '1414', 'nobody', '0', NULL),
(1415, '1415', 'nobody', '0', NULL),
(1416, '1416', 'nobody', '0', NULL),
(1417, '1417', 'nobody', '0', NULL),
(1418, '1418', 'nobody', '0', NULL),
(1419, '1419', 'nobody', '0', NULL),
(1420, '1420', 'nobody', '0', NULL),
(1421, '1421', 'nobody', '0', NULL),
(1422, '1422', 'nobody', '0', NULL),
(1423, '1423', 'nobody', '0', NULL),
(1424, '1424', 'nobody', '0', NULL),
(1425, '1425', 'nobody', '0', NULL),
(1426, '1426', 'nobody', '0', NULL),
(1427, '1427', 'nobody', '0', NULL),
(1428, '1428', 'nobody', '0', NULL),
(1429, '1429', 'nobody', '0', NULL),
(1430, '1430', 'nobody', '0', NULL),
(1431, '1431', 'nobody', '0', NULL),
(1432, '1432', 'nobody', '0', NULL),
(1433, '1433', 'nobody', '0', NULL),
(1434, '1434', 'nobody', '0', NULL),
(1435, '1435', 'nobody', '0', NULL),
(1436, '1436', 'nobody', '0', NULL),
(1437, '1437', 'nobody', '0', NULL),
(1438, '1438', 'nobody', '0', NULL),
(1439, '1439', 'nobody', '0', NULL),
(1440, '1440', 'nobody', '0', NULL),
(1441, '1441', 'nobody', '0', NULL),
(1442, '1442', 'nobody', '0', NULL),
(1443, '1443', 'nobody', '0', NULL),
(1444, '1444', 'nobody', '0', NULL),
(1445, '1445', 'nobody', '0', NULL),
(1446, '1446', 'nobody', '0', NULL),
(1447, '1447', 'nobody', '0', NULL),
(1448, '1448', 'nobody', '0', NULL),
(1449, '1449', 'nobody', '0', NULL),
(1450, '1450', 'nobody', '0', NULL),
(1451, '1451', 'nobody', '0', NULL),
(1452, '1452', 'nobody', '0', NULL),
(1453, '1453', 'nobody', '0', NULL),
(1454, '1454', 'nobody', '0', NULL),
(1455, '1455', 'nobody', '0', NULL),
(1456, '1456', 'nobody', '0', NULL),
(1457, '1457', 'nobody', '0', NULL),
(1458, '1458', 'nobody', '0', NULL),
(1459, '1459', 'nobody', '0', NULL),
(1460, '1460', 'nobody', '0', NULL),
(1461, '1461', 'nobody', '0', NULL),
(1462, '1462', 'nobody', '0', NULL),
(1463, '1463', 'nobody', '0', NULL),
(1464, '1464', 'nobody', '0', NULL),
(1465, '1465', 'nobody', '0', NULL),
(1466, '1466', 'nobody', '0', NULL),
(1467, '1467', 'nobody', '0', NULL),
(1468, '1468', 'nobody', '0', NULL),
(1469, '1469', 'nobody', '0', NULL),
(1470, '1470', 'nobody', '0', NULL),
(1471, '1471', 'nobody', '0', NULL),
(1472, '1472', 'nobody', '0', NULL),
(1473, '1473', 'nobody', '0', NULL),
(1474, '1474', 'nobody', '0', NULL),
(1475, '1475', 'nobody', '0', NULL),
(1476, '1476', 'nobody', '0', NULL),
(1477, '1477', 'nobody', '0', NULL),
(1478, '1478', 'nobody', '0', NULL),
(1479, '1479', 'nobody', '0', NULL),
(1480, '1480', 'nobody', '0', NULL),
(1481, '1481', 'nobody', '0', NULL),
(1482, '1482', 'nobody', '0', NULL),
(1483, '1483', 'nobody', '0', NULL),
(1484, '1484', 'nobody', '0', NULL),
(1485, '1485', 'nobody', '0', NULL),
(1486, '1486', 'nobody', '0', NULL),
(1487, '1487', 'nobody', '0', NULL),
(1488, '1488', 'nobody', '0', NULL),
(1489, '1489', 'nobody', '0', NULL),
(1490, '1490', 'nobody', '0', NULL);
INSERT INTO `customers_table` (`id`, `table_no`, `assigned_to`, `in_use`, `tracking_no`) VALUES
(1491, '1491', 'nobody', '0', NULL),
(1492, '1492', 'nobody', '0', NULL),
(1493, '1493', 'nobody', '0', NULL),
(1494, '1494', 'nobody', '0', NULL),
(1495, '1495', 'nobody', '0', NULL),
(1496, '1496', 'nobody', '0', NULL),
(1497, '1497', 'nobody', '0', NULL),
(1498, '1498', 'nobody', '0', NULL),
(1499, '1499', 'nobody', '0', NULL),
(1500, '1500', 'nobody', '0', NULL),
(1501, '1501', 'nobody', '0', NULL),
(1502, '1502', 'nobody', '0', NULL),
(1503, '1503', 'nobody', '0', NULL),
(1504, '1504', 'nobody', '0', NULL),
(1505, '1505', 'nobody', '0', NULL),
(1506, '1506', 'nobody', '0', NULL),
(1507, '1507', 'nobody', '0', NULL),
(1508, '1508', 'nobody', '0', NULL),
(1509, '1509', 'nobody', '0', NULL),
(1510, '1510', 'nobody', '0', NULL),
(1511, '1511', 'nobody', '0', NULL),
(1512, '1512', 'nobody', '0', NULL),
(1513, '1513', 'nobody', '0', NULL),
(1514, '1514', 'nobody', '0', NULL),
(1515, '1515', 'nobody', '0', NULL),
(1516, '1516', 'nobody', '0', NULL),
(1517, '1517', 'nobody', '0', NULL),
(1518, '1518', 'nobody', '0', NULL),
(1519, '1519', 'nobody', '0', NULL),
(1520, '1520', 'nobody', '0', NULL),
(1521, '1521', 'nobody', '0', NULL),
(1522, '1522', 'nobody', '0', NULL),
(1523, '1523', 'nobody', '0', NULL),
(1524, '1524', 'nobody', '0', NULL),
(1525, '1525', 'nobody', '0', NULL),
(1526, '1526', 'nobody', '0', NULL),
(1527, '1527', 'nobody', '0', NULL),
(1528, '1528', 'nobody', '0', NULL),
(1529, '1529', 'nobody', '0', NULL),
(1530, '1530', 'nobody', '0', NULL),
(1531, '1531', 'nobody', '0', NULL),
(1532, '1532', 'nobody', '0', NULL),
(1533, '1533', 'nobody', '0', NULL),
(1534, '1534', 'nobody', '0', NULL),
(1535, '1535', 'nobody', '0', NULL),
(1536, '1536', 'nobody', '0', NULL),
(1537, '1537', 'nobody', '0', NULL),
(1538, '1538', 'nobody', '0', NULL),
(1539, '1539', 'nobody', '0', NULL),
(1540, '1540', 'nobody', '0', NULL),
(1541, '1541', 'nobody', '0', NULL),
(1542, '1542', 'nobody', '0', NULL),
(1543, '1543', 'nobody', '0', NULL),
(1544, '1544', 'nobody', '0', NULL),
(1545, '1545', 'nobody', '0', NULL),
(1546, '1546', 'nobody', '0', NULL),
(1547, '1547', 'nobody', '0', NULL),
(1548, '1548', 'nobody', '0', NULL),
(1549, '1549', 'nobody', '0', NULL),
(1550, '1550', 'nobody', '0', NULL),
(1551, '1551', 'nobody', '0', NULL),
(1552, '1552', 'nobody', '0', NULL),
(1553, '1553', 'nobody', '0', NULL),
(1554, '1554', 'nobody', '0', NULL),
(1555, '1555', 'nobody', '0', NULL),
(1556, '1556', 'nobody', '0', NULL),
(1557, '1557', 'nobody', '0', NULL),
(1558, '1558', 'nobody', '0', NULL),
(1559, '1559', 'nobody', '0', NULL),
(1560, '1560', 'nobody', '0', NULL),
(1561, '1561', 'nobody', '0', NULL),
(1562, '1562', 'nobody', '0', NULL),
(1563, '1563', 'nobody', '0', NULL),
(1564, '1564', 'nobody', '0', NULL),
(1565, '1565', 'nobody', '0', NULL),
(1566, '1566', 'nobody', '0', NULL),
(1567, '1567', 'nobody', '0', NULL),
(1568, '1568', 'nobody', '0', NULL),
(1569, '1569', 'nobody', '0', NULL),
(1570, '1570', 'nobody', '0', NULL),
(1571, '1571', 'nobody', '0', NULL),
(1572, '1572', 'nobody', '0', NULL),
(1573, '1573', 'nobody', '0', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `debt`
--

CREATE TABLE `debt` (
  `id` int(11) NOT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `tracking_no` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `given_to` varchar(50) DEFAULT NULL,
  `given_phone` varchar(50) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `amount_paid` decimal(20,2) DEFAULT NULL,
  `cleared` int(11) DEFAULT 0,
  `date_cleared` varchar(20) DEFAULT NULL,
  `time_cleared` varchar(20) DEFAULT NULL,
  `cleared_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `host` varchar(250) NOT NULL DEFAULT 'localhost',
  `username` varchar(250) NOT NULL,
  `database` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  `store_update` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `discount`
--

CREATE TABLE `discount` (
  `id` int(11) NOT NULL,
  `user_id` varchar(100) DEFAULT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `tracking_no` varchar(100) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `waiter_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kitchen_seved_report`
--

CREATE TABLE `kitchen_seved_report` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `tracking_no` varchar(100) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int(11) NOT NULL,
  `sender` varchar(100) DEFAULT NULL,
  `receiver` varchar(100) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `date` varchar(100) DEFAULT NULL,
  `message_read` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `phone_numbers`
--

CREATE TABLE `phone_numbers` (
  `id` int(11) NOT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pos`
--

CREATE TABLE `pos` (
  `id` int(11) NOT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `tracking_no` varchar(50) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `privs`
--

CREATE TABLE `privs` (
  `id` int(11) NOT NULL,
  `user` varchar(30) DEFAULT NULL,
  `dashboard` tinyint(4) DEFAULT 0,
  `waiter_sales` tinyint(4) DEFAULT 0,
  `bar_sales` tinyint(4) DEFAULT 0,
  `kitchen_sales` tinyint(4) DEFAULT 0,
  `sales_analysis` tinyint(4) DEFAULT 0,
  `business_expenses` tinyint(4) DEFAULT 0,
  `voided_items` tinyint(4) DEFAULT 0,
  `sales_by_item` tinyint(4) DEFAULT 0,
  `store_open_close` tinyint(4) DEFAULT 0,
  `store_inflow` tinyint(4) DEFAULT 0,
  `store_outflow` tinyint(4) DEFAULT 0,
  `store_level` tinyint(4) DEFAULT 0,
  `table_tracking` tinyint(4) DEFAULT 0,
  `table_tracking_history` tinyint(4) DEFAULT 0,
  `category` tinyint(4) DEFAULT 0,
  `sub_category` tinyint(4) DEFAULT 0,
  `shop` tinyint(4) DEFAULT 0,
  `store` tinyint(4) DEFAULT 0,
  `bill` tinyint(4) DEFAULT 0,
  `receipt` tinyint(4) DEFAULT 0,
  `receive_cash` tinyint(4) DEFAULT 0,
  `debtors` tinyint(4) DEFAULT 0,
  `new_expenses` tinyint(4) DEFAULT 0,
  `all_expenses` tinyint(4) DEFAULT 0,
  `create_user` tinyint(4) DEFAULT 0,
  `config_app` tinyint(4) DEFAULT 0,
  `end_day` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `privs`
--

INSERT INTO `privs` (`id`, `user`, `dashboard`, `waiter_sales`, `bar_sales`, `kitchen_sales`, `sales_analysis`, `business_expenses`, `voided_items`, `sales_by_item`, `store_open_close`, `store_inflow`, `store_outflow`, `store_level`, `table_tracking`, `table_tracking_history`, `category`, `sub_category`, `shop`, `store`, `bill`, `receipt`, `receive_cash`, `debtors`, `new_expenses`, `all_expenses`, `create_user`, `config_app`, `end_day`) VALUES
(1, 'Admin', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(2, 'Supervisor', 1, 1, 0, 0, 1, 0, 1, 1, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 1, 1, 0, 1, 0, 0, 1, 0, 1),
(3, 'Manager', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 0, 1),
(4, 'Store', 1, 0, 0, 0, 0, 0, 0, 0, 1, 1, 1, 1, 1, 0, 1, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(5, 'Bar Man', 0, 0, 1, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(6, 'Kitchen', 0, 0, 0, 1, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(7, 'Cashier', 1, 1, 1, 0, 1, 0, 0, 1, 1, 1, 1, 1, 0, 0, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 0, 1),
(8, 'Cocktail Bar', 0, 0, 1, 1, 1, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(10, 'Superadmin', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `receipt`
--

CREATE TABLE `receipt` (
  `id` int(11) NOT NULL,
  `tracking_code` varchar(50) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `total_amount` decimal(20,2) DEFAULT NULL,
  `amount_paid` decimal(20,2) DEFAULT NULL,
  `user_id` int(12) DEFAULT NULL,
  `c_printed` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `received_cash`
--

CREATE TABLE `received_cash` (
  `id` int(11) NOT NULL,
  `user_id` varchar(100) DEFAULT NULL,
  `table_no` int(11) DEFAULT NULL,
  `tracking_no` varchar(255) DEFAULT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `remarks`
--

CREATE TABLE `remarks` (
  `id` int(11) NOT NULL,
  `tracking_no` varchar(100) DEFAULT NULL,
  `remarks` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shop`
--

CREATE TABLE `shop` (
  `id` int(11) NOT NULL,
  `id_number` varchar(20) DEFAULT '0001',
  `stock_in` int(11) DEFAULT NULL,
  `subcat_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shop_close`
--

CREATE TABLE `shop_close` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `balance` int(11) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shop_open`
--

CREATE TABLE `shop_open` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `balance` int(11) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `company_name` varchar(200) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `company_address` varchar(200) DEFAULT NULL,
  `owner_name` varchar(100) DEFAULT NULL,
  `license_key` varchar(100) DEFAULT NULL,
  `send_sms` tinyint(4) DEFAULT 0,
  `vat` decimal(20,2) DEFAULT NULL,
  `consumer_tax` decimal(20,2) NOT NULL,
  `service_charge` decimal(20,2) NOT NULL,
  `service_charge_type` varchar(250) NOT NULL DEFAULT 'amount',
  `logo` varchar(255) DEFAULT NULL,
  `void_a` int(11) DEFAULT 0,
  `void_b` int(11) DEFAULT 0,
  `selling_point` varchar(20) DEFAULT NULL,
  `docket` int(11) DEFAULT 0,
  `payment_aggregator` varchar(255) DEFAULT NULL,
  `tax` int(11) DEFAULT 0,
  `department_name` varchar(250) DEFAULT NULL,
  `waiter_price` tinyint(4) NOT NULL DEFAULT 0,
  `barcode` tinyint(4) NOT NULL DEFAULT 0,
  `happy_hour` int(11) DEFAULT 0,
  `hh_start_time` time DEFAULT NULL,
  `hh_end_time` time DEFAULT NULL,
  `hh_status` int(11) NOT NULL DEFAULT 0,
  `waiter_biometric` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `company_name`, `phone`, `company_address`, `owner_name`, `license_key`, `send_sms`, `vat`, `consumer_tax`, `service_charge`, `service_charge_type`, `logo`, `void_a`, `void_b`, `selling_point`, `docket`, `payment_aggregator`, `tax`, `department_name`, `waiter_price`, `barcode`, `happy_hour`, `hh_start_time`, `hh_end_time`, `hh_status`) VALUES
(1, 'Above Lifestyle Lounge', '9069643950', 'Lekki', 'OSI', '12356788434565', 1, 0.00, 0.00, 0.00, 'amount', 'noimage.png', 26, 22, 'store', 1, 'waiter', 0, 'LOUNGE', 0, 1, 1, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `store`
--

CREATE TABLE `store` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `id_number` varchar(20) DEFAULT '0001',
  `selling_price` decimal(20,2) DEFAULT NULL,
  `cost_price` decimal(20,2) DEFAULT NULL,
  `hh_price` decimal(20,2) DEFAULT NULL,
  `barcode_image` text DEFAULT NULL,
  `re_order` int(11) DEFAULT NULL,
  `stock_in` int(11) DEFAULT NULL,
  `cat_id` int(11) DEFAULT NULL,
  `subcat_id` int(11) DEFAULT NULL,
  `file` varchar(255) DEFAULT 'noimage.png',
  `expires_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `store_close`
--

CREATE TABLE `store_close` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `balance` int(11) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `store_delete`
--

CREATE TABLE `store_delete` (
  `id` int(11) NOT NULL,
  `id_number` varchar(50) DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `price` decimal(20,2) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `store_inflow`
--

CREATE TABLE `store_inflow` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `destination` varchar(50) DEFAULT '',
  `before_qty` int(11) DEFAULT 0,
  `after_qty` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `store_open`
--

CREATE TABLE `store_open` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `balance` int(11) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `store_outflow`
--

CREATE TABLE `store_outflow` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `destination` varchar(50) DEFAULT '',
  `before_qty` int(11) DEFAULT 0,
  `after_qty` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_category`
--

CREATE TABLE `sub_category` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `cat_id` tinyint(10) DEFAULT NULL,
  `color` varchar(20) DEFAULT 'purple'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `temp_cash`
--

CREATE TABLE `temp_cash` (
  `id` int(11) NOT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `tracking_no` varchar(50) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `temp_pos`
--

CREATE TABLE `temp_pos` (
  `id` int(11) NOT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `tracking_no` varchar(50) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `temp_req`
--

CREATE TABLE `temp_req` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty_requested` int(11) DEFAULT NULL,
  `qty_release` int(11) DEFAULT NULL,
  `sent` int(11) DEFAULT 0,
  `status` int(11) DEFAULT 0,
  `user_id` int(11) DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `serial` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `temp_transactions`
--

CREATE TABLE `temp_transactions` (
  `id` int(11) NOT NULL,
  `product_id` varchar(100) DEFAULT NULL,
  `qty_sold` float DEFAULT NULL,
  `total_amount` decimal(20,2) DEFAULT NULL,
  `sold_by` varchar(50) DEFAULT NULL,
  `tracking_no` varchar(100) DEFAULT NULL,
  `table_no` int(11) DEFAULT NULL,
  `seen` tinyint(4) DEFAULT 0,
  `served` tinyint(4) DEFAULT 0,
  `sent` tinyint(4) DEFAULT 0,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `profit` decimal(20,2) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `voided` int(11) DEFAULT 0,
  `consumption` decimal(65,0) DEFAULT 0,
  `vat` decimal(65,0) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `temp_transfer`
--

CREATE TABLE `temp_transfer` (
  `id` int(11) NOT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `tracking_no` varchar(50) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tip_report`
--

CREATE TABLE `tip_report` (
  `id` int(11) NOT NULL,
  `tracking_code` varchar(100) DEFAULT NULL,
  `date` varchar(10) DEFAULT NULL,
  `time_only` varchar(10) DEFAULT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `waiter_name` varchar(50) DEFAULT NULL,
  `day_no` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `product_id` varchar(100) DEFAULT NULL,
  `qty_sold` float DEFAULT NULL,
  `total_amount` decimal(20,2) DEFAULT NULL,
  `sold_by` varchar(50) DEFAULT NULL,
  `tracking_no` varchar(100) DEFAULT NULL,
  `table_no` int(11) DEFAULT NULL,
  `seen` tinyint(4) DEFAULT 0,
  `served` tinyint(4) DEFAULT 0,
  `sent` tinyint(4) DEFAULT 0,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `profit` decimal(20,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transfer`
--

CREATE TABLE `transfer` (
  `id` int(11) NOT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `tracking_no` varchar(50) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transfer_report`
--

CREATE TABLE `transfer_report` (
  `id` int(11) NOT NULL,
  `product_id` varchar(50) DEFAULT NULL,
  `tracking_no` varchar(50) DEFAULT NULL,
  `sender_table` int(11) DEFAULT NULL,
  `receiver_table` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `waiter_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `hashed_password` text DEFAULT NULL,
  `rank` varchar(100) DEFAULT NULL,
  `status` tinyint(4) DEFAULT NULL,
  `file` varchar(255) DEFAULT 'noimage.png',
  `indexfinger` text DEFAULT NULL,
  `middlefinger` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `hashed_password`, `rank`, `status`, `file`, `indexfinger`, `middlefinger`) VALUES
(1, 'Super Admin', 'superadmin', '$2y$10$NU.gWjItn2enbLG7M7LgJuaINQKoldCc6a9515.3uzkh.mH3ARA2S', 'Superadmin', 0, 'noimage.png', NULL, NULL),
(2, 'LexisPOS', 'gm', '$2y$10$OaN.I8SdWSMXA1CNRiOVOeeywa/DZtNJUGsd7POAXawWUAbb9IA3W', 'Admin', 0, 'noimage.png', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vat_service_charges`
--

CREATE TABLE `vat_service_charges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tracking_no` varchar(250) NOT NULL,
  `vat` decimal(20,2) DEFAULT NULL,
  `consumer_tax` decimal(20,2) DEFAULT NULL,
  `service_charge` decimal(20,2) DEFAULT NULL,
  `service_type` varchar(250) NOT NULL DEFAULT 'amount',
  `type` enum('successful','debit','complementary','') NOT NULL DEFAULT 'successful',
  `user_id` bigint(20) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `void`
--

CREATE TABLE `void` (
  `id` int(11) NOT NULL,
  `product_id` varchar(50) DEFAULT NULL,
  `tracking_no` varchar(50) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `date_only` varchar(20) DEFAULT NULL,
  `time_only` varchar(20) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `waiter_id` int(11) DEFAULT NULL,
  `customer_name` varchar(200) NOT NULL,
  `customer_mobile` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auth`
--
ALTER TABLE `auth`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bad_items`
--
ALTER TABLE `bad_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bar_seen_report`
--
ALTER TABLE `bar_seen_report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bar_served_report`
--
ALTER TABLE `bar_served_report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bill`
--
ALTER TABLE `bill`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `broadcast`
--
ALTER TABLE `broadcast`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `business_day`
--
ALTER TABLE `business_day`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `business_expenses`
--
ALTER TABLE `business_expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cash`
--
ALTER TABLE `cash`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tracking_no` (`tracking_no`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stock_uq` (`name`),
  ADD KEY `ind_name` (`name`),
  ADD KEY `ind_category_name` (`name`);

--
-- Indexes for table `complementary`
--
ALTER TABLE `complementary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers_table`
--
ALTER TABLE `customers_table`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uc_tracking` (`tracking_no`);

--
-- Indexes for table `debt`
--
ALTER TABLE `debt`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `discount`
--
ALTER TABLE `discount`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kitchen_seved_report`
--
ALTER TABLE `kitchen_seved_report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `phone_numbers`
--
ALTER TABLE `phone_numbers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pos`
--
ALTER TABLE `pos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tracking_no` (`tracking_no`),
  ADD UNIQUE KEY `tracking_no_2` (`tracking_no`);

--
-- Indexes for table `privs`
--
ALTER TABLE `privs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `receipt`
--
ALTER TABLE `receipt`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tracking_code` (`tracking_code`),
  ADD UNIQUE KEY `UQ_RECEIPT` (`tracking_code`);

--
-- Indexes for table `received_cash`
--
ALTER TABLE `received_cash`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `remarks`
--
ALTER TABLE `remarks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shop`
--
ALTER TABLE `shop`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shop_close`
--
ALTER TABLE `shop_close`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shop_open`
--
ALTER TABLE `shop_open`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store`
--
ALTER TABLE `store`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store_close`
--
ALTER TABLE `store_close`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store_delete`
--
ALTER TABLE `store_delete`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store_inflow`
--
ALTER TABLE `store_inflow`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store_open`
--
ALTER TABLE `store_open`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store_outflow`
--
ALTER TABLE `store_outflow`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_category`
--
ALTER TABLE `sub_category`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stock_uq` (`name`),
  ADD KEY `ind_category_name` (`cat_id`),
  ADD KEY `cat_id` (`cat_id`);

--
-- Indexes for table `temp_cash`
--
ALTER TABLE `temp_cash`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `temp_pos`
--
ALTER TABLE `temp_pos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `temp_req`
--
ALTER TABLE `temp_req`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `temp_transactions`
--
ALTER TABLE `temp_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `temp_transfer`
--
ALTER TABLE `temp_transfer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tip_report`
--
ALTER TABLE `tip_report`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tracking_code` (`tracking_code`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transfer`
--
ALTER TABLE `transfer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tracking_no` (`tracking_no`),
  ADD UNIQUE KEY `tracking_no_2` (`tracking_no`);

--
-- Indexes for table `transfer_report`
--
ALTER TABLE `transfer_report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vat_service_charges`
--
ALTER TABLE `vat_service_charges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `void`
--
ALTER TABLE `void`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auth`
--
ALTER TABLE `auth`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bad_items`
--
ALTER TABLE `bad_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bar_seen_report`
--
ALTER TABLE `bar_seen_report`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bar_served_report`
--
ALTER TABLE `bar_served_report`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bill`
--
ALTER TABLE `bill`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `broadcast`
--
ALTER TABLE `broadcast`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `business_day`
--
ALTER TABLE `business_day`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `business_expenses`
--
ALTER TABLE `business_expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cash`
--
ALTER TABLE `cash`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `complementary`
--
ALTER TABLE `complementary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers_table`
--
ALTER TABLE `customers_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1574;

--
-- AUTO_INCREMENT for table `debt`
--
ALTER TABLE `debt`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `discount`
--
ALTER TABLE `discount`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kitchen_seved_report`
--
ALTER TABLE `kitchen_seved_report`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phone_numbers`
--
ALTER TABLE `phone_numbers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pos`
--
ALTER TABLE `pos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `privs`
--
ALTER TABLE `privs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `receipt`
--
ALTER TABLE `receipt`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `received_cash`
--
ALTER TABLE `received_cash`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `remarks`
--
ALTER TABLE `remarks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shop`
--
ALTER TABLE `shop`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shop_close`
--
ALTER TABLE `shop_close`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shop_open`
--
ALTER TABLE `shop_open`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `store`
--
ALTER TABLE `store`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `store_close`
--
ALTER TABLE `store_close`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `store_delete`
--
ALTER TABLE `store_delete`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `store_inflow`
--
ALTER TABLE `store_inflow`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `store_open`
--
ALTER TABLE `store_open`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `store_outflow`
--
ALTER TABLE `store_outflow`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_category`
--
ALTER TABLE `sub_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `temp_cash`
--
ALTER TABLE `temp_cash`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `temp_pos`
--
ALTER TABLE `temp_pos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `temp_req`
--
ALTER TABLE `temp_req`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `temp_transactions`
--
ALTER TABLE `temp_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `temp_transfer`
--
ALTER TABLE `temp_transfer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tip_report`
--
ALTER TABLE `tip_report`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transfer`
--
ALTER TABLE `transfer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transfer_report`
--
ALTER TABLE `transfer_report`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vat_service_charges`
--
ALTER TABLE `vat_service_charges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `void`
--
ALTER TABLE `void`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
