-- phpMyAdmin SQL Dump
-- version 5.1.1deb5ubuntu1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 10, 2023 at 11:29 AM
-- Server version: 10.6.12-MariaDB-0ubuntu0.22.04.1
-- PHP Version: 8.1.2-1ubuntu2.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `onboarding`
--

-- --------------------------------------------------------

--
-- Table structure for table `image_profile`
--

CREATE TABLE `image_profile` (
  `piId` int(11) NOT NULL,
  `profile_img` varchar(255) NOT NULL,
  `piuserId` varchar(255) DEFAULT NULL,
  `date_upload_img` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `image_profile`
--

INSERT INTO `image_profile` (`piId`, `profile_img`, `piuserId`, `date_upload_img`) VALUES
(1, 'Remya_Photo_PassportSize.jpg', '10', '20/06/2023'),
(2, 'Remya.jpg', '10', '20/06/2023');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_activity_status`
--

CREATE TABLE `tbl_activity_status` (
  `idas` int(11) NOT NULL,
  `pidas` int(11) NOT NULL,
  `date_activity` varchar(255) DEFAULT NULL,
  `comment_activity` varchar(255) DEFAULT NULL,
  `due_date` varchar(255) DEFAULT NULL,
  `activity_status` int(11) DEFAULT NULL COMMENT '1-in progress,\r\n2 - no started,\r\n3 - completed, 4-on hold',
  `percent` varchar(255) DEFAULT NULL,
  `close_date` varchar(255) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_approval`
--

CREATE TABLE `tbl_approval` (
  `idApp` int(11) NOT NULL,
  `pIdP` int(11) DEFAULT NULL,
  `userIdP` int(11) DEFAULT NULL,
  `app1` int(11) DEFAULT NULL,
  `app1_name` varchar(255) DEFAULT NULL,
  `date_approval1` varchar(255) DEFAULT NULL,
  `app2` int(11) DEFAULT NULL,
  `app2_name` varchar(255) DEFAULT NULL,
  `date_approval2` varchar(255) DEFAULT NULL,
  `acknowledge` int(11) DEFAULT NULL,
  `ack_name` varchar(255) DEFAULT NULL,
  `ack_date` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_approval`
--

INSERT INTO `tbl_approval` (`idApp`, `pIdP`, `userIdP`, `app1`, `app1_name`, `date_approval1`, `app2`, `app2_name`, `date_approval2`, `acknowledge`, `ack_name`, `ack_date`) VALUES
(3, 3, 5, 1, 'Ng Shi Kai (Sky)', '20/06/2023, 12:03PM', 1, 'Harshad Mohamed Unny', '20/06/2023, 12:05PM', 1, 'Remya  Sivan ', '20/06/2023, 12:06PM'),
(5, 5, 1, 1, 'Ng Shi Kai (Sky)', '21/06/2023, 04:05PM', 1, 'Harshad Mohamed Unny', '21/06/2023, 04:05PM', 1, 'Remya  Sivan ', '21/06/2023, 04:05PM'),
(6, 6, 1, 1, 'Ng Shi Kai (Sky)', '21/06/2023, 04:33PM', 1, 'Harshad Mohamed Unny', '21/06/2023, 04:34PM', 1, 'Remya  Sivan ', '21/06/2023, 04:34PM'),
(7, 7, 1, 1, 'Ng Shi Kai (Sky)', '22/06/2023, 09:30AM', 1, 'Harshad Mohamed Unny', '22/06/2023, 09:30AM', 1, 'Remya  Sivan ', '22/06/2023, 09:30AM'),
(8, 8, 1, 1, 'Ng Shi Kai (Sky)', '22/06/2023, 09:43AM', 1, 'Harshad Mohamed Unny', '22/06/2023, 09:43AM', 1, 'Remya  Sivan ', '22/06/2023, 09:44AM'),
(9, 9, 1, 1, 'Ng Shi Kai (Sky)', '22/06/2023, 09:49AM', 1, 'Harshad Mohamed Unny', '22/06/2023, 09:49AM', 1, 'Remya  Sivan ', '22/06/2023, 09:49AM'),
(10, 10, 1, 1, 'Ng Shi Kai (Sky)', '22/06/2023, 09:54AM', 1, 'Harshad Mohamed Unny', '22/06/2023, 09:54AM', 1, 'Remya  Sivan ', '22/06/2023, 09:54AM'),
(11, 11, 1, 1, 'Ng Shi Kai (Sky)', '22/06/2023, 11:12AM', 1, 'Harshad Mohamed Unny', '22/06/2023, 11:12AM', 1, 'Remya  Sivan ', '22/06/2023, 11:12AM'),
(12, 12, 1, 1, 'Ng Shi Kai (Sky)', '22/06/2023, 11:56AM', 1, 'Harshad Mohamed Unny', '22/06/2023, 11:56AM', 1, 'Remya  Sivan ', '22/06/2023, 11:56AM'),
(13, 13, 1, 1, 'Ng Shi Kai (Sky)', '22/06/2023, 12:03PM', 1, 'Harshad Mohamed Unny', '22/06/2023, 12:03PM', 1, 'Remya  Sivan ', '22/06/2023, 12:03PM'),
(14, 14, 1, 1, 'Ng Shi Kai (Sky)', '22/06/2023, 01:58PM', 1, 'Harshad Mohamed Unny', '22/06/2023, 01:58PM', 1, 'Remya  Sivan ', '22/06/2023, 01:58PM'),
(15, 15, 1, 1, 'Ng Shi Kai (Sky)', '22/06/2023, 02:15PM', 1, 'Harshad Mohamed Unny', '22/06/2023, 02:16PM', 1, 'Remya  Sivan ', '22/06/2023, 02:16PM'),
(16, 16, 1, 1, 'Ng Shi Kai (Sky)', '22/06/2023, 02:34PM', 1, 'Harshad Mohamed Unny', '22/06/2023, 02:34PM', 1, 'Remya  Sivan ', '22/06/2023, 02:35PM'),
(17, 17, 1, 1, 'Ng Shi Kai (Sky)', '23/06/2023, 11:34AM', 1, 'Harshad Mohamed Unny', '23/06/2023, 11:35AM', 1, 'Remya  Sivan ', '23/06/2023, 11:35AM'),
(18, 18, 1, 1, 'Ng Shi Kai (Sky)', '23/06/2023, 11:40AM', 1, 'Harshad Mohamed Unny', '23/06/2023, 11:40AM', 1, 'Remya  Sivan ', '23/06/2023, 11:40AM'),
(20, 20, 1, 1, 'Ng Shi Kai (Sky)', '23/06/2023, 02:52PM', 1, 'Harshad Mohamed Unny', '23/06/2023, 02:52PM', 1, 'Remya  Sivan ', '23/06/2023, 02:52PM'),
(21, 21, 1, 1, 'Ng Shi Kai (Sky)', '23/06/2023, 02:53PM', 1, 'Harshad Mohamed Unny', '23/06/2023, 02:54PM', 1, 'Remya  Sivan ', '23/06/2023, 02:54PM'),
(23, 23, 1, 1, 'Ng Shi Kai (Sky)', '23/06/2023, 02:55PM', 1, 'Harshad Mohamed Unny', '23/06/2023, 02:55PM', 1, 'Remya  Sivan ', '23/06/2023, 02:55PM'),
(24, 24, 1, 1, 'Ng Shi Kai (Sky)', '23/06/2023, 02:56PM', 1, 'Harshad Mohamed Unny', '23/06/2023, 02:56PM', 1, 'Remya  Sivan ', '23/06/2023, 02:57PM'),
(25, 25, 1, 1, 'Ng Shi Kai (Sky)', '23/06/2023, 02:58PM', 1, 'Harshad Mohamed Unny', '23/06/2023, 02:58PM', 1, 'Remya  Sivan ', '23/06/2023, 02:58PM'),
(26, 26, 1, 1, 'Ng Shi Kai (Sky)', '23/06/2023, 03:27PM', 1, 'Harshad Mohamed Unny', '23/06/2023, 03:28PM', 1, 'Remya  Sivan ', '23/06/2023, 03:28PM'),
(27, 27, 1, 1, 'Ng Shi Kai (Sky)', '23/06/2023, 03:36PM', 1, 'Harshad Mohamed Unny', '23/06/2023, 03:37PM', 1, 'Remya  Sivan ', '23/06/2023, 03:37PM'),
(28, 28, 1, 1, 'Ng Shi Kai (Sky)', '23/06/2023, 04:01PM', 1, 'Harshad Mohamed Unny', '23/06/2023, 04:02PM', 1, 'Remya  Sivan ', '23/06/2023, 04:02PM'),
(30, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_approval_request`
--

CREATE TABLE `tbl_approval_request` (
  `id_ar` int(11) NOT NULL,
  `pid_ar` int(11) NOT NULL,
  `date_ar` varchar(255) NOT NULL,
  `userid_ar` varchar(255) NOT NULL,
  `desc_ar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_approval_request`
--

INSERT INTO `tbl_approval_request` (`id_ar`, `pid_ar`, `date_ar`, `userid_ar`, `desc_ar`) VALUES
(3, 3, '20/06/2023, 12:03PM', '7', '8'),
(4, 3, '20/06/2023, 12:05PM', '9', '2'),
(5, 3, '20/06/2023, 12:06PM', '10', '3'),
(6, 3, '20/06/2023, 12:06PM', '10', '3'),
(7, 5, '21/06/2023, 04:05PM', '7', '8'),
(8, 5, '21/06/2023, 04:05PM', '9', '2'),
(9, 5, '21/06/2023, 04:05PM', '10', '3'),
(10, 6, '21/06/2023, 04:33PM', '7', '8'),
(11, 6, '21/06/2023, 04:34PM', '9', '2'),
(12, 6, '21/06/2023, 04:34PM', '10', '3'),
(13, 7, '22/06/2023, 09:30AM', '7', '8'),
(14, 7, '22/06/2023, 09:30AM', '9', '2'),
(15, 7, '22/06/2023, 09:30AM', '10', '3'),
(16, 8, '22/06/2023, 09:43AM', '7', '8'),
(17, 8, '22/06/2023, 09:43AM', '9', '2'),
(18, 8, '22/06/2023, 09:44AM', '10', '3'),
(19, 9, '22/06/2023, 09:49AM', '7', '8'),
(20, 9, '22/06/2023, 09:49AM', '9', '2'),
(21, 9, '22/06/2023, 09:49AM', '10', '3'),
(22, 10, '22/06/2023, 09:54AM', '7', '8'),
(23, 10, '22/06/2023, 09:54AM', '9', '2'),
(24, 10, '22/06/2023, 09:54AM', '10', '3'),
(25, 11, '22/06/2023, 11:12AM', '7', '8'),
(26, 11, '22/06/2023, 11:12AM', '9', '2'),
(27, 11, '22/06/2023, 11:12AM', '10', '3'),
(28, 12, '22/06/2023, 11:56AM', '7', '8'),
(29, 12, '22/06/2023, 11:56AM', '9', '2'),
(30, 12, '22/06/2023, 11:56AM', '10', '3'),
(31, 13, '22/06/2023, 12:03PM', '7', '8'),
(32, 13, '22/06/2023, 12:03PM', '9', '2'),
(33, 13, '22/06/2023, 12:03PM', '10', '3'),
(34, 14, '22/06/2023, 01:58PM', '7', '8'),
(35, 14, '22/06/2023, 01:58PM', '9', '2'),
(36, 14, '22/06/2023, 01:58PM', '10', '3'),
(37, 15, '22/06/2023, 02:15PM', '7', '8'),
(38, 15, '22/06/2023, 02:16PM', '9', '2'),
(39, 15, '22/06/2023, 02:16PM', '10', '3'),
(40, 16, '22/06/2023, 02:34PM', '7', '8'),
(41, 16, '22/06/2023, 02:34PM', '9', '2'),
(42, 16, '22/06/2023, 02:35PM', '10', '3'),
(43, 17, '23/06/2023, 11:34AM', '7', '8'),
(44, 17, '23/06/2023, 11:35AM', '9', '2'),
(45, 17, '23/06/2023, 11:35AM', '10', '3'),
(46, 18, '23/06/2023, 11:40AM', '7', '8'),
(47, 18, '23/06/2023, 11:40AM', '9', '2'),
(48, 18, '23/06/2023, 11:40AM', '10', '3'),
(52, 20, '23/06/2023, 02:52PM', '7', '8'),
(53, 20, '23/06/2023, 02:52PM', '9', '2'),
(54, 20, '23/06/2023, 02:52PM', '10', '3'),
(55, 21, '23/06/2023, 02:53PM', '7', '8'),
(56, 21, '23/06/2023, 02:54PM', '9', '2'),
(57, 21, '23/06/2023, 02:54PM', '10', '3'),
(58, 23, '23/06/2023, 02:55PM', '7', '8'),
(59, 23, '23/06/2023, 02:55PM', '9', '2'),
(60, 23, '23/06/2023, 02:55PM', '10', '3'),
(61, 24, '23/06/2023, 02:56PM', '7', '8'),
(62, 24, '23/06/2023, 02:56PM', '9', '2'),
(63, 24, '23/06/2023, 02:57PM', '10', '3'),
(64, 25, '23/06/2023, 02:58PM', '7', '8'),
(65, 25, '23/06/2023, 02:58PM', '9', '2'),
(66, 25, '23/06/2023, 02:58PM', '10', '3'),
(67, 26, '23/06/2023, 03:27PM', '7', '8'),
(68, 26, '23/06/2023, 03:28PM', '9', '2'),
(69, 26, '23/06/2023, 03:28PM', '10', '3'),
(70, 27, '23/06/2023, 03:36PM', '7', '8'),
(71, 27, '23/06/2023, 03:37PM', '9', '2'),
(72, 27, '23/06/2023, 03:37PM', '10', '3'),
(73, 28, '23/06/2023, 04:01PM', '7', '8'),
(74, 28, '23/06/2023, 04:02PM', '9', '2'),
(75, 28, '23/06/2023, 04:02PM', '10', '3');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `cId` int(11) NOT NULL,
  `category_name` varchar(255) DEFAULT NULL,
  `category_description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`cId`, `category_name`, `category_description`) VALUES
(2, 'Preventive Maintenance', ''),
(3, 'Services', ''),
(44, 'Corrective Maintenance ', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_company`
--

CREATE TABLE `tbl_company` (
  `c_id` int(11) NOT NULL,
  `c_name` varchar(255) NOT NULL,
  `company_img` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_company`
--

INSERT INTO `tbl_company` (`c_id`, `c_name`, `company_img`) VALUES
(1, 'Fronix Sdn Bhd', 'fronix_logo.png'),
(2, 'Intra Logyc Sdn Bhd ', 'intralogyc_logo.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_email_notification`
--

CREATE TABLE `tbl_email_notification` (
  `ntyemail_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `statusproject` varchar(255) NOT NULL,
  `statusemail` varchar(255) NOT NULL,
  `pid_email` int(11) NOT NULL,
  `redirect_link` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_email_notification`
--

INSERT INTO `tbl_email_notification` (`ntyemail_id`, `email`, `statusproject`, `statusemail`, `pid_email`, `redirect_link`) VALUES
(32, 'hello@intralogyc.com', '1', '1', 3, NULL),
(33, 'sky@fronix.com.my', '1', '1', 3, NULL),
(34, 'christy@fronix.com.my', '1', '1', 3, NULL),
(35, 'harshad@fronix.com.my', '1', '1', 3, NULL),
(36, 'remya@fronix.com.my', '1', '1', 3, NULL),
(37, 'chithra@fronix.com.my', '1', '1', 3, NULL),
(38, 'syahiiroh@fronix.com.my', '1', '1', 3, NULL),
(39, 'elteo@fronix.com.my', '1', '1', 3, NULL),
(40, 'hello@intralogyc.com', '8', '1', 3, NULL),
(41, 'sky@fronix.com.my', '8', '1', 3, NULL),
(42, 'christy@fronix.com.my', '8', '1', 3, NULL),
(43, 'harshad@fronix.com.my', '8', '1', 3, NULL),
(44, 'remya@fronix.com.my', '8', '1', 3, NULL),
(45, 'chithra@fronix.com.my', '8', '1', 3, NULL),
(46, 'syahiiroh@fronix.com.my', '8', '1', 3, NULL),
(47, 'elteo@fronix.com.my', '8', '1', 3, NULL),
(48, 'hello@intralogyc.com', '2', '1', 3, NULL),
(49, 'sky@fronix.com.my', '2', '1', 3, NULL),
(50, 'christy@fronix.com.my', '2', '1', 3, NULL),
(51, 'harshad@fronix.com.my', '2', '1', 3, NULL),
(52, 'remya@fronix.com.my', '2', '1', 3, NULL),
(53, 'chithra@fronix.com.my', '2', '1', 3, NULL),
(54, 'syahiiroh@fronix.com.my', '2', '1', 3, NULL),
(55, 'elteo@fronix.com.my', '2', '1', 3, NULL),
(56, 'hello@intralogyc.com', '3', '1', 3, NULL),
(57, 'sky@fronix.com.my', '3', '1', 3, NULL),
(58, 'christy@fronix.com.my', '3', '1', 3, NULL),
(59, 'harshad@fronix.com.my', '3', '1', 3, NULL),
(60, 'remya@fronix.com.my', '3', '1', 3, NULL),
(61, 'chithra@fronix.com.my', '3', '1', 3, NULL),
(62, 'syahiiroh@fronix.com.my', '3', '1', 3, NULL),
(63, 'elteo@fronix.com.my', '3', '1', 3, NULL),
(64, 'hello@intralogyc.com', '3', '1', 3, NULL),
(65, 'sky@fronix.com.my', '3', '1', 3, NULL),
(66, 'christy@fronix.com.my', '3', '1', 3, NULL),
(67, 'harshad@fronix.com.my', '3', '1', 3, NULL),
(68, 'remya@fronix.com.my', '3', '1', 3, NULL),
(69, 'chithra@fronix.com.my', '3', '1', 3, NULL),
(70, 'syahiiroh@fronix.com.my', '3', '1', 3, NULL),
(71, 'elteo@fronix.com.my', '3', '1', 3, NULL),
(72, 'hello@intralogyc.com', '3', '1', 3, NULL),
(73, 'sky@fronix.com.my', '3', '1', 3, NULL),
(74, 'christy@fronix.com.my', '3', '1', 3, NULL),
(75, 'harshad@fronix.com.my', '3', '1', 3, NULL),
(76, 'remya@fronix.com.my', '3', '1', 3, NULL),
(77, 'chithra@fronix.com.my', '3', '1', 3, NULL),
(78, 'syahiiroh@fronix.com.my', '3', '1', 3, NULL),
(79, 'elteo@fronix.com.my', '3', '1', 3, NULL),
(80, 'hello@intralogyc.com', '4', '1', 3, NULL),
(81, 'sky@fronix.com.my', '4', '1', 3, NULL),
(82, 'christy@fronix.com.my', '4', '1', 3, NULL),
(83, 'harshad@fronix.com.my', '4', '1', 3, NULL),
(84, 'remya@fronix.com.my', '4', '1', 3, NULL),
(85, 'chithra@fronix.com.my', '4', '1', 3, NULL),
(86, 'syahiiroh@fronix.com.my', '4', '1', 3, NULL),
(87, 'elteo@fronix.com.my', '4', '1', 3, NULL),
(88, 'hello@intralogyc.com', '4', '1', 3, NULL),
(89, 'sky@fronix.com.my', '4', '1', 3, NULL),
(90, 'christy@fronix.com.my', '4', '1', 3, NULL),
(91, 'harshad@fronix.com.my', '4', '1', 3, NULL),
(92, 'remya@fronix.com.my', '4', '1', 3, NULL),
(93, 'chithra@fronix.com.my', '4', '1', 3, NULL),
(94, 'syahiiroh@fronix.com.my', '4', '1', 3, NULL),
(95, 'elteo@fronix.com.my', '4', '1', 3, NULL),
(96, 'hello@intralogyc.com', '4', '1', 3, NULL),
(97, 'sky@fronix.com.my', '4', '1', 3, NULL),
(98, 'christy@fronix.com.my', '4', '1', 3, NULL),
(99, 'harshad@fronix.com.my', '4', '1', 3, NULL),
(100, 'remya@fronix.com.my', '4', '1', 3, NULL),
(101, 'chithra@fronix.com.my', '4', '1', 3, NULL),
(102, 'syahiiroh@fronix.com.my', '4', '1', 3, NULL),
(103, 'elteo@fronix.com.my', '4', '1', 3, NULL),
(104, 'hello@intralogyc.com', '4', '1', 1, NULL),
(105, 'sky@fronix.com.my', '4', '1', 1, NULL),
(106, 'christy@fronix.com.my', '4', '1', 1, NULL),
(107, 'harshad@fronix.com.my', '4', '1', 1, NULL),
(108, 'remya@fronix.com.my', '4', '1', 1, NULL),
(109, 'chithra@fronix.com.my', '4', '1', 1, NULL),
(110, 'syahiiroh@fronix.com.my', '4', '1', 1, NULL),
(111, 'hello@intralogyc.com', '8', '1', 5, NULL),
(112, '1sky@fronix.com.my', '8', '1', 5, NULL),
(113, '1christy@fronix.com.my', '8', '1', 5, NULL),
(114, '1harshad@fronix.com.my', '8', '1', 5, NULL),
(115, '1remya@fronix.com.my', '8', '1', 5, NULL),
(116, '1chithra@fronix.com.my', '8', '1', 5, NULL),
(117, '1syahiiroh@fronix.com.my', '8', '1', 5, NULL),
(118, 'hello@intralogyc.com', '2', '1', 5, NULL),
(119, '1sky@fronix.com.my', '2', '1', 5, NULL),
(120, '1christy@fronix.com.my', '2', '1', 5, NULL),
(121, '1harshad@fronix.com.my', '2', '1', 5, NULL),
(122, '1remya@fronix.com.my', '2', '1', 5, NULL),
(123, '1chithra@fronix.com.my', '2', '1', 5, NULL),
(124, '1syahiiroh@fronix.com.my', '2', '1', 5, NULL),
(125, 'hello@intralogyc.com', '3', '1', 5, NULL),
(126, '1sky@fronix.com.my', '3', '1', 5, NULL),
(127, '1christy@fronix.com.my', '3', '1', 5, NULL),
(128, '1harshad@fronix.com.my', '3', '1', 5, NULL),
(129, '1remya@fronix.com.my', '3', '1', 5, NULL),
(130, '1chithra@fronix.com.my', '3', '1', 5, NULL),
(131, '1syahiiroh@fronix.com.my', '3', '1', 5, NULL),
(132, 'hello@intralogyc.com', '4', '1', 5, NULL),
(133, '1sky@fronix.com.my', '4', '1', 5, NULL),
(134, '1christy@fronix.com.my', '4', '1', 5, NULL),
(135, '1harshad@fronix.com.my', '4', '1', 5, NULL),
(136, '1remya@fronix.com.my', '4', '1', 5, NULL),
(137, '1chithra@fronix.com.my', '4', '1', 5, NULL),
(138, '1syahiiroh@fronix.com.my', '4', '1', 5, NULL),
(139, 'hello@intralogyc.com', '4', '1', 5, NULL),
(140, 'hello@intralogyc.com', '1', '1', 6, NULL),
(141, '1sky@fronix.com.my', '1', '1', 6, NULL),
(142, '1christy@fronix.com.my', '1', '1', 6, NULL),
(143, '1harshad@fronix.com.my', '1', '1', 6, NULL),
(144, '1remya@fronix.com.my', '1', '1', 6, NULL),
(145, '1chithra@fronix.com.my', '1', '1', 6, NULL),
(146, '1syahiiroh@fronix.com.my', '1', '1', 6, NULL),
(147, 'hello@intralogyc.com', '8', '1', 6, NULL),
(148, '1sky@fronix.com.my', '8', '1', 6, NULL),
(149, '1christy@fronix.com.my', '8', '1', 6, NULL),
(150, '1harshad@fronix.com.my', '8', '1', 6, NULL),
(151, '1remya@fronix.com.my', '8', '1', 6, NULL),
(152, '1chithra@fronix.com.my', '8', '1', 6, NULL),
(153, '1syahiiroh@fronix.com.my', '8', '1', 6, NULL),
(154, 'hello@intralogyc.com', '2', '1', 6, NULL),
(155, '1sky@fronix.com.my', '2', '1', 6, NULL),
(156, '1christy@fronix.com.my', '2', '1', 6, NULL),
(157, '1harshad@fronix.com.my', '2', '1', 6, NULL),
(158, '1remya@fronix.com.my', '2', '1', 6, NULL),
(159, '1chithra@fronix.com.my', '2', '1', 6, NULL),
(160, '1syahiiroh@fronix.com.my', '2', '1', 6, NULL),
(161, 'hello@intralogyc.com', '3', '1', 6, NULL),
(162, '1sky@fronix.com.my', '3', '1', 6, NULL),
(163, '1christy@fronix.com.my', '3', '1', 6, NULL),
(164, '1harshad@fronix.com.my', '3', '1', 6, NULL),
(165, '1remya@fronix.com.my', '3', '1', 6, NULL),
(166, '1chithra@fronix.com.my', '3', '1', 6, NULL),
(167, '1syahiiroh@fronix.com.my', '3', '1', 6, NULL),
(168, 'hello@intralogyc.com', '4', '1', 6, NULL),
(169, '1sky@fronix.com.my', '4', '1', 6, NULL),
(170, '1christy@fronix.com.my', '4', '1', 6, NULL),
(171, '1harshad@fronix.com.my', '4', '1', 6, NULL),
(172, '1remya@fronix.com.my', '4', '1', 6, NULL),
(173, '1chithra@fronix.com.my', '4', '1', 6, NULL),
(174, '1syahiiroh@fronix.com.my', '4', '1', 6, NULL),
(175, 'hello@intralogyc.com', '4', '1', 6, NULL),
(176, 'hello@intralogyc.com', '1', '1', 7, NULL),
(177, '1sky@fronix.com.my', '1', '1', 7, NULL),
(178, '1christy@fronix.com.my', '1', '1', 7, NULL),
(179, '1harshad@fronix.com.my', '1', '1', 7, NULL),
(180, '1remya@fronix.com.my', '1', '1', 7, NULL),
(181, '1chithra@fronix.com.my', '1', '1', 7, NULL),
(182, '1syahiiroh@fronix.com.my', '1', '1', 7, NULL),
(183, 'hello@intralogyc.com', '8', '1', 7, NULL),
(184, '1sky@fronix.com.my', '8', '1', 7, NULL),
(185, '1christy@fronix.com.my', '8', '1', 7, NULL),
(186, '1harshad@fronix.com.my', '8', '1', 7, NULL),
(187, '1remya@fronix.com.my', '8', '1', 7, NULL),
(188, '1chithra@fronix.com.my', '8', '1', 7, NULL),
(189, '1syahiiroh@fronix.com.my', '8', '1', 7, NULL),
(190, 'hello@intralogyc.com', '2', '1', 7, NULL),
(191, '1sky@fronix.com.my', '2', '1', 7, NULL),
(192, '1christy@fronix.com.my', '2', '1', 7, NULL),
(193, '1harshad@fronix.com.my', '2', '1', 7, NULL),
(194, '1remya@fronix.com.my', '2', '1', 7, NULL),
(195, '1chithra@fronix.com.my', '2', '1', 7, NULL),
(196, '1syahiiroh@fronix.com.my', '2', '1', 7, NULL),
(197, 'hello@intralogyc.com', '3', '1', 7, NULL),
(198, '1sky@fronix.com.my', '3', '1', 7, NULL),
(199, '1christy@fronix.com.my', '3', '1', 7, NULL),
(200, '1harshad@fronix.com.my', '3', '1', 7, NULL),
(201, '1remya@fronix.com.my', '3', '1', 7, NULL),
(202, '1chithra@fronix.com.my', '3', '1', 7, NULL),
(203, '1syahiiroh@fronix.com.my', '3', '1', 7, NULL),
(204, 'hello@intralogyc.com', '4', '1', 7, NULL),
(205, '1sky@fronix.com.my', '4', '1', 7, NULL),
(206, '1christy@fronix.com.my', '4', '1', 7, NULL),
(207, '1harshad@fronix.com.my', '4', '1', 7, NULL),
(208, '1remya@fronix.com.my', '4', '1', 7, NULL),
(209, '1chithra@fronix.com.my', '4', '1', 7, NULL),
(210, '1syahiiroh@fronix.com.my', '4', '1', 7, NULL),
(211, 'hello@intralogyc.com', '4', '1', 7, NULL),
(212, 'hello@intralogyc.com', '1', '1', 8, NULL),
(213, '1sky@fronix.com.my', '1', '1', 8, NULL),
(214, '1christy@fronix.com.my', '1', '1', 8, NULL),
(215, '1harshad@fronix.com.my', '1', '1', 8, NULL),
(216, '1remya@fronix.com.my', '1', '1', 8, NULL),
(217, '1chithra@fronix.com.my', '1', '1', 8, NULL),
(218, '1syahiiroh@fronix.com.my', '1', '1', 8, NULL),
(219, 'hello@intralogyc.com', '8', '1', 8, NULL),
(220, '1sky@fronix.com.my', '8', '1', 8, NULL),
(221, '1christy@fronix.com.my', '8', '1', 8, NULL),
(222, '1harshad@fronix.com.my', '8', '1', 8, NULL),
(223, '1remya@fronix.com.my', '8', '1', 8, NULL),
(224, '1chithra@fronix.com.my', '8', '1', 8, NULL),
(225, '1syahiiroh@fronix.com.my', '8', '1', 8, NULL),
(226, 'hello@intralogyc.com', '2', '1', 8, NULL),
(227, '1sky@fronix.com.my', '2', '1', 8, NULL),
(228, '1christy@fronix.com.my', '2', '1', 8, NULL),
(229, '1harshad@fronix.com.my', '2', '1', 8, NULL),
(230, '1remya@fronix.com.my', '2', '1', 8, NULL),
(231, '1chithra@fronix.com.my', '2', '1', 8, NULL),
(232, '1syahiiroh@fronix.com.my', '2', '1', 8, NULL),
(233, 'hello@intralogyc.com', '3', '1', 8, NULL),
(234, '1sky@fronix.com.my', '3', '1', 8, NULL),
(235, '1christy@fronix.com.my', '3', '1', 8, NULL),
(236, '1harshad@fronix.com.my', '3', '1', 8, NULL),
(237, '1remya@fronix.com.my', '3', '1', 8, NULL),
(238, '1chithra@fronix.com.my', '3', '1', 8, NULL),
(239, '1syahiiroh@fronix.com.my', '3', '1', 8, NULL),
(240, 'hello@intralogyc.com', '4', '1', 8, NULL),
(241, '1sky@fronix.com.my', '4', '1', 8, NULL),
(242, '1christy@fronix.com.my', '4', '1', 8, NULL),
(243, '1harshad@fronix.com.my', '4', '1', 8, NULL),
(244, '1remya@fronix.com.my', '4', '1', 8, NULL),
(245, '1chithra@fronix.com.my', '4', '1', 8, NULL),
(246, '1syahiiroh@fronix.com.my', '4', '1', 8, NULL),
(247, 'hello@intralogyc.com', '4', '1', 8, NULL),
(248, 'hello@intralogyc.com', '1', '1', 9, NULL),
(249, '1sky@fronix.com.my', '1', '1', 9, NULL),
(250, '1christy@fronix.com.my', '1', '1', 9, NULL),
(251, '1harshad@fronix.com.my', '1', '1', 9, NULL),
(252, '1remya@fronix.com.my', '1', '1', 9, NULL),
(253, '1chithra@fronix.com.my', '1', '1', 9, NULL),
(254, '1syahiiroh@fronix.com.my', '1', '1', 9, NULL),
(255, 'hello@intralogyc.com', '8', '1', 9, NULL),
(256, '1sky@fronix.com.my', '8', '1', 9, NULL),
(257, '1christy@fronix.com.my', '8', '1', 9, NULL),
(258, '1harshad@fronix.com.my', '8', '1', 9, NULL),
(259, '1remya@fronix.com.my', '8', '1', 9, NULL),
(260, '1chithra@fronix.com.my', '8', '1', 9, NULL),
(261, '1syahiiroh@fronix.com.my', '8', '1', 9, NULL),
(262, 'hello@intralogyc.com', '2', '1', 9, NULL),
(263, '1sky@fronix.com.my', '2', '1', 9, NULL),
(264, '1christy@fronix.com.my', '2', '1', 9, NULL),
(265, '1harshad@fronix.com.my', '2', '1', 9, NULL),
(266, '1remya@fronix.com.my', '2', '1', 9, NULL),
(267, '1chithra@fronix.com.my', '2', '1', 9, NULL),
(268, '1syahiiroh@fronix.com.my', '2', '1', 9, NULL),
(269, 'hello@intralogyc.com', '3', '1', 9, NULL),
(270, '1sky@fronix.com.my', '3', '1', 9, NULL),
(271, '1christy@fronix.com.my', '3', '1', 9, NULL),
(272, '1harshad@fronix.com.my', '3', '1', 9, NULL),
(273, '1remya@fronix.com.my', '3', '1', 9, NULL),
(274, '1chithra@fronix.com.my', '3', '1', 9, NULL),
(275, '1syahiiroh@fronix.com.my', '3', '1', 9, NULL),
(276, 'hello@intralogyc.com', '4', '1', 9, NULL),
(277, '1sky@fronix.com.my', '4', '1', 9, NULL),
(278, '1christy@fronix.com.my', '4', '1', 9, NULL),
(279, '1harshad@fronix.com.my', '4', '1', 9, NULL),
(280, '1remya@fronix.com.my', '4', '1', 9, NULL),
(281, '1chithra@fronix.com.my', '4', '1', 9, NULL),
(282, '1syahiiroh@fronix.com.my', '4', '1', 9, NULL),
(283, 'hello@intralogyc.com', '4', '1', 9, NULL),
(284, 'hello@intralogyc.com', '1', '1', 10, NULL),
(285, '1sky@fronix.com.my', '1', '1', 10, NULL),
(286, '1christy@fronix.com.my', '1', '1', 10, NULL),
(287, '1harshad@fronix.com.my', '1', '1', 10, NULL),
(288, '1remya@fronix.com.my', '1', '1', 10, NULL),
(289, '1chithra@fronix.com.my', '1', '1', 10, NULL),
(290, '1syahiiroh@fronix.com.my', '1', '1', 10, NULL),
(291, 'hello@intralogyc.com', '8', '1', 10, NULL),
(292, '1sky@fronix.com.my', '8', '1', 10, NULL),
(293, '1christy@fronix.com.my', '8', '1', 10, NULL),
(294, '1harshad@fronix.com.my', '8', '1', 10, NULL),
(295, '1remya@fronix.com.my', '8', '1', 10, NULL),
(296, '1chithra@fronix.com.my', '8', '1', 10, NULL),
(297, '1syahiiroh@fronix.com.my', '8', '1', 10, NULL),
(298, 'hello@intralogyc.com', '2', '1', 10, NULL),
(299, '1sky@fronix.com.my', '2', '1', 10, NULL),
(300, '1christy@fronix.com.my', '2', '1', 10, NULL),
(301, '1harshad@fronix.com.my', '2', '1', 10, NULL),
(302, '1remya@fronix.com.my', '2', '1', 10, NULL),
(303, '1chithra@fronix.com.my', '2', '1', 10, NULL),
(304, '1syahiiroh@fronix.com.my', '2', '1', 10, NULL),
(305, 'hello@intralogyc.com', '3', '1', 10, NULL),
(306, '1sky@fronix.com.my', '3', '1', 10, NULL),
(307, '1christy@fronix.com.my', '3', '1', 10, NULL),
(308, '1harshad@fronix.com.my', '3', '1', 10, NULL),
(309, '1remya@fronix.com.my', '3', '1', 10, NULL),
(310, '1chithra@fronix.com.my', '3', '1', 10, NULL),
(311, '1syahiiroh@fronix.com.my', '3', '1', 10, NULL),
(312, 'hello@intralogyc.com', '4', '1', 10, NULL),
(313, '1sky@fronix.com.my', '4', '1', 10, NULL),
(314, '1christy@fronix.com.my', '4', '1', 10, NULL),
(315, '1harshad@fronix.com.my', '4', '1', 10, NULL),
(316, '1remya@fronix.com.my', '4', '1', 10, NULL),
(317, '1chithra@fronix.com.my', '4', '1', 10, NULL),
(318, '1syahiiroh@fronix.com.my', '4', '1', 10, NULL),
(319, 'hello@intralogyc.com', '4', '1', 10, NULL),
(320, 'hello@intralogyc.com', '1', '1', 11, NULL),
(321, '1sky@fronix.com.my', '1', '1', 11, NULL),
(322, '1christy@fronix.com.my', '1', '1', 11, NULL),
(323, '1harshad@fronix.com.my', '1', '1', 11, NULL),
(324, '1remya@fronix.com.my', '1', '1', 11, NULL),
(325, '1chithra@fronix.com.my', '1', '1', 11, NULL),
(326, '1syahiiroh@fronix.com.my', '1', '1', 11, NULL),
(327, 'hello@intralogyc.com', '8', '1', 11, NULL),
(328, '1sky@fronix.com.my', '8', '1', 11, NULL),
(329, '1christy@fronix.com.my', '8', '1', 11, NULL),
(330, '1harshad@fronix.com.my', '8', '1', 11, NULL),
(331, '1remya@fronix.com.my', '8', '1', 11, NULL),
(332, '1chithra@fronix.com.my', '8', '1', 11, NULL),
(333, '1syahiiroh@fronix.com.my', '8', '1', 11, NULL),
(334, 'hello@intralogyc.com', '2', '1', 11, NULL),
(335, '1sky@fronix.com.my', '2', '1', 11, NULL),
(336, '1christy@fronix.com.my', '2', '1', 11, NULL),
(337, '1harshad@fronix.com.my', '2', '1', 11, NULL),
(338, '1remya@fronix.com.my', '2', '1', 11, NULL),
(339, '1chithra@fronix.com.my', '2', '1', 11, NULL),
(340, '1syahiiroh@fronix.com.my', '2', '1', 11, NULL),
(341, 'hello@intralogyc.com', '3', '1', 11, NULL),
(342, '1sky@fronix.com.my', '3', '1', 11, NULL),
(343, '1christy@fronix.com.my', '3', '1', 11, NULL),
(344, '1harshad@fronix.com.my', '3', '1', 11, NULL),
(345, '1remya@fronix.com.my', '3', '1', 11, NULL),
(346, '1chithra@fronix.com.my', '3', '1', 11, NULL),
(347, '1syahiiroh@fronix.com.my', '3', '1', 11, NULL),
(348, 'hello@intralogyc.com', '4', '1', 11, NULL),
(349, '1sky@fronix.com.my', '4', '1', 11, NULL),
(350, '1christy@fronix.com.my', '4', '1', 11, NULL),
(351, '1harshad@fronix.com.my', '4', '1', 11, NULL),
(352, '1remya@fronix.com.my', '4', '1', 11, NULL),
(353, '1chithra@fronix.com.my', '4', '1', 11, NULL),
(354, '1syahiiroh@fronix.com.my', '4', '1', 11, NULL),
(355, 'hello@intralogyc.com', '4', '1', 11, NULL),
(356, 'hello@intralogyc.com', '1', '1', 12, NULL),
(357, '1sky@fronix.com.my', '1', '1', 12, NULL),
(358, '1christy@fronix.com.my', '1', '1', 12, NULL),
(359, '1harshad@fronix.com.my', '1', '1', 12, NULL),
(360, '1remya@fronix.com.my', '1', '1', 12, NULL),
(361, '1chithra@fronix.com.my', '1', '1', 12, NULL),
(362, '1syahiiroh@fronix.com.my', '1', '1', 12, NULL),
(363, 'hello@intralogyc.com', '8', '1', 12, NULL),
(364, '1sky@fronix.com.my', '8', '1', 12, NULL),
(365, '1christy@fronix.com.my', '8', '1', 12, NULL),
(366, '1harshad@fronix.com.my', '8', '1', 12, NULL),
(367, '1remya@fronix.com.my', '8', '1', 12, NULL),
(368, '1chithra@fronix.com.my', '8', '1', 12, NULL),
(369, '1syahiiroh@fronix.com.my', '8', '1', 12, NULL),
(370, 'hello@intralogyc.com', '2', '1', 12, NULL),
(371, '1sky@fronix.com.my', '2', '1', 12, NULL),
(372, '1christy@fronix.com.my', '2', '1', 12, NULL),
(373, '1harshad@fronix.com.my', '2', '1', 12, NULL),
(374, '1remya@fronix.com.my', '2', '1', 12, NULL),
(375, '1chithra@fronix.com.my', '2', '1', 12, NULL),
(376, '1syahiiroh@fronix.com.my', '2', '1', 12, NULL),
(377, 'hello@intralogyc.com', '3', '1', 12, NULL),
(378, '1sky@fronix.com.my', '3', '1', 12, NULL),
(379, '1christy@fronix.com.my', '3', '1', 12, NULL),
(380, '1harshad@fronix.com.my', '3', '1', 12, NULL),
(381, '1remya@fronix.com.my', '3', '1', 12, NULL),
(382, '1chithra@fronix.com.my', '3', '1', 12, NULL),
(383, '1syahiiroh@fronix.com.my', '3', '1', 12, NULL),
(384, 'hello@intralogyc.com', '4', '1', 12, NULL),
(385, '1sky@fronix.com.my', '4', '1', 12, NULL),
(386, '1christy@fronix.com.my', '4', '1', 12, NULL),
(387, '1harshad@fronix.com.my', '4', '1', 12, NULL),
(388, '1remya@fronix.com.my', '4', '1', 12, NULL),
(389, '1chithra@fronix.com.my', '4', '1', 12, NULL),
(390, '1syahiiroh@fronix.com.my', '4', '1', 12, NULL),
(391, 'hello@intralogyc.com', '4', '1', 12, NULL),
(392, 'hello@intralogyc.com', '1', '1', 13, NULL),
(393, '1sky@fronix.com.my', '1', '1', 13, NULL),
(394, '1christy@fronix.com.my', '1', '1', 13, NULL),
(395, '1harshad@fronix.com.my', '1', '1', 13, NULL),
(396, '1remya@fronix.com.my', '1', '1', 13, NULL),
(397, '1chithra@fronix.com.my', '1', '1', 13, NULL),
(398, '1syahiiroh@fronix.com.my', '1', '1', 13, NULL),
(399, 'hello@intralogyc.com', '8', '1', 13, NULL),
(400, '1sky@fronix.com.my', '8', '1', 13, NULL),
(401, '1christy@fronix.com.my', '8', '1', 13, NULL),
(402, '1harshad@fronix.com.my', '8', '1', 13, NULL),
(403, '1remya@fronix.com.my', '8', '1', 13, NULL),
(404, '1chithra@fronix.com.my', '8', '1', 13, NULL),
(405, '1syahiiroh@fronix.com.my', '8', '1', 13, NULL),
(406, 'hello@intralogyc.com', '2', '1', 13, NULL),
(407, '1sky@fronix.com.my', '2', '1', 13, NULL),
(408, '1christy@fronix.com.my', '2', '1', 13, NULL),
(409, '1harshad@fronix.com.my', '2', '1', 13, NULL),
(410, '1remya@fronix.com.my', '2', '1', 13, NULL),
(411, '1chithra@fronix.com.my', '2', '1', 13, NULL),
(412, '1syahiiroh@fronix.com.my', '2', '1', 13, NULL),
(413, 'hello@intralogyc.com', '3', '1', 13, NULL),
(414, '1sky@fronix.com.my', '3', '1', 13, NULL),
(415, '1christy@fronix.com.my', '3', '1', 13, NULL),
(416, '1harshad@fronix.com.my', '3', '1', 13, NULL),
(417, '1remya@fronix.com.my', '3', '1', 13, NULL),
(418, '1chithra@fronix.com.my', '3', '1', 13, NULL),
(419, '1syahiiroh@fronix.com.my', '3', '1', 13, NULL),
(420, 'hello@intralogyc.com', '4', '1', 13, NULL),
(421, '1sky@fronix.com.my', '4', '1', 13, NULL),
(422, '1christy@fronix.com.my', '4', '1', 13, NULL),
(423, '1harshad@fronix.com.my', '4', '1', 13, NULL),
(424, '1remya@fronix.com.my', '4', '1', 13, NULL),
(425, '1chithra@fronix.com.my', '4', '1', 13, NULL),
(426, '1syahiiroh@fronix.com.my', '4', '1', 13, NULL),
(427, 'hello@intralogyc.com', '4', '1', 13, NULL),
(428, 'hello@intralogyc.com', '1', '1', 14, NULL),
(429, '1sky@fronix.com.my', '1', '1', 14, NULL),
(430, '1christy@fronix.com.my', '1', '1', 14, NULL),
(431, '1harshad@fronix.com.my', '1', '1', 14, NULL),
(432, '1remya@fronix.com.my', '1', '1', 14, NULL),
(433, '1chithra@fronix.com.my', '1', '1', 14, NULL),
(434, '1syahiiroh@fronix.com.my', '1', '1', 14, NULL),
(435, 'hello@intralogyc.com', '8', '1', 14, NULL),
(436, '1sky@fronix.com.my', '8', '1', 14, NULL),
(437, '1christy@fronix.com.my', '8', '1', 14, NULL),
(438, '1harshad@fronix.com.my', '8', '1', 14, NULL),
(439, '1remya@fronix.com.my', '8', '1', 14, NULL),
(440, '1chithra@fronix.com.my', '8', '1', 14, NULL),
(441, '1syahiiroh@fronix.com.my', '8', '1', 14, NULL),
(442, 'hello@intralogyc.com', '2', '1', 14, NULL),
(443, '1sky@fronix.com.my', '2', '1', 14, NULL),
(444, '1christy@fronix.com.my', '2', '1', 14, NULL),
(445, '1harshad@fronix.com.my', '2', '1', 14, NULL),
(446, '1remya@fronix.com.my', '2', '1', 14, NULL),
(447, '1chithra@fronix.com.my', '2', '1', 14, NULL),
(448, '1syahiiroh@fronix.com.my', '2', '1', 14, NULL),
(449, 'hello@intralogyc.com', '3', '1', 14, NULL),
(450, '1sky@fronix.com.my', '3', '1', 14, NULL),
(451, '1christy@fronix.com.my', '3', '1', 14, NULL),
(452, '1harshad@fronix.com.my', '3', '1', 14, NULL),
(453, '1remya@fronix.com.my', '3', '1', 14, NULL),
(454, '1chithra@fronix.com.my', '3', '1', 14, NULL),
(455, '1syahiiroh@fronix.com.my', '3', '1', 14, NULL),
(456, 'hello@intralogyc.com', '4', '1', 14, NULL),
(457, '1sky@fronix.com.my', '4', '1', 14, NULL),
(458, '1christy@fronix.com.my', '4', '1', 14, NULL),
(459, '1harshad@fronix.com.my', '4', '1', 14, NULL),
(460, '1remya@fronix.com.my', '4', '1', 14, NULL),
(461, '1chithra@fronix.com.my', '4', '1', 14, NULL),
(462, '1syahiiroh@fronix.com.my', '4', '1', 14, NULL),
(463, 'hello@intralogyc.com', '4', '1', 14, NULL),
(464, 'hello@intralogyc.com', '1', '1', 15, NULL),
(465, '1sky@fronix.com.my', '1', '1', 15, NULL),
(466, '1christy@fronix.com.my', '1', '1', 15, NULL),
(467, '1harshad@fronix.com.my', '1', '1', 15, NULL),
(468, '1remya@fronix.com.my', '1', '1', 15, NULL),
(469, '1chithra@fronix.com.my', '1', '1', 15, NULL),
(470, '1syahiiroh@fronix.com.my', '1', '1', 15, NULL),
(471, 'hello@intralogyc.com', '8', '1', 15, NULL),
(472, '1sky@fronix.com.my', '8', '1', 15, NULL),
(473, '1christy@fronix.com.my', '8', '1', 15, NULL),
(474, '1harshad@fronix.com.my', '8', '1', 15, NULL),
(475, '1remya@fronix.com.my', '8', '1', 15, NULL),
(476, '1chithra@fronix.com.my', '8', '1', 15, NULL),
(477, '1syahiiroh@fronix.com.my', '8', '1', 15, NULL),
(478, 'hello@intralogyc.com', '2', '1', 15, NULL),
(479, '1sky@fronix.com.my', '2', '1', 15, NULL),
(480, '1christy@fronix.com.my', '2', '1', 15, NULL),
(481, '1harshad@fronix.com.my', '2', '1', 15, NULL),
(482, '1remya@fronix.com.my', '2', '1', 15, NULL),
(483, '1chithra@fronix.com.my', '2', '1', 15, NULL),
(484, '1syahiiroh@fronix.com.my', '2', '1', 15, NULL),
(485, 'hello@intralogyc.com', '3', '1', 15, NULL),
(486, '1sky@fronix.com.my', '3', '1', 15, NULL),
(487, '1christy@fronix.com.my', '3', '1', 15, NULL),
(488, '1harshad@fronix.com.my', '3', '1', 15, NULL),
(489, '1remya@fronix.com.my', '3', '1', 15, NULL),
(490, '1chithra@fronix.com.my', '3', '1', 15, NULL),
(491, '1syahiiroh@fronix.com.my', '3', '1', 15, NULL),
(492, 'hello@intralogyc.com', '4', '1', 15, NULL),
(493, '1sky@fronix.com.my', '4', '1', 15, NULL),
(494, '1christy@fronix.com.my', '4', '1', 15, NULL),
(495, '1harshad@fronix.com.my', '4', '1', 15, NULL),
(496, '1remya@fronix.com.my', '4', '1', 15, NULL),
(497, '1chithra@fronix.com.my', '4', '1', 15, NULL),
(498, '1syahiiroh@fronix.com.my', '4', '1', 15, NULL),
(499, 'hello@intralogyc.com', '4', '1', 15, NULL),
(500, 'hello@intralogyc.com', '1', '1', 16, NULL),
(501, '1sky@fronix.com.my', '1', '1', 16, NULL),
(502, '1christy@fronix.com.my', '1', '1', 16, NULL),
(503, '1harshad@fronix.com.my', '1', '1', 16, NULL),
(504, '1remya@fronix.com.my', '1', '1', 16, NULL),
(505, '1chithra@fronix.com.my', '1', '1', 16, NULL),
(506, '1syahiiroh@fronix.com.my', '1', '1', 16, NULL),
(507, 'hello@intralogyc.com', '8', '1', 16, NULL),
(508, '1sky@fronix.com.my', '8', '1', 16, NULL),
(509, '1christy@fronix.com.my', '8', '1', 16, NULL),
(510, '1harshad@fronix.com.my', '8', '1', 16, NULL),
(511, '1remya@fronix.com.my', '8', '1', 16, NULL),
(512, '1chithra@fronix.com.my', '8', '1', 16, NULL),
(513, '1syahiiroh@fronix.com.my', '8', '1', 16, NULL),
(514, 'hello@intralogyc.com', '2', '1', 16, NULL),
(515, '1sky@fronix.com.my', '2', '1', 16, NULL),
(516, '1christy@fronix.com.my', '2', '1', 16, NULL),
(517, '1harshad@fronix.com.my', '2', '1', 16, NULL),
(518, '1remya@fronix.com.my', '2', '1', 16, NULL),
(519, '1chithra@fronix.com.my', '2', '1', 16, NULL),
(520, '1syahiiroh@fronix.com.my', '2', '1', 16, NULL),
(521, 'hello@intralogyc.com', '3', '1', 16, NULL),
(522, '1sky@fronix.com.my', '3', '1', 16, NULL),
(523, '1christy@fronix.com.my', '3', '1', 16, NULL),
(524, '1harshad@fronix.com.my', '3', '1', 16, NULL),
(525, '1remya@fronix.com.my', '3', '1', 16, NULL),
(526, '1chithra@fronix.com.my', '3', '1', 16, NULL),
(527, '1syahiiroh@fronix.com.my', '3', '1', 16, NULL),
(528, 'hello@intralogyc.com', '4', '1', 16, NULL),
(529, '1sky@fronix.com.my', '4', '1', 16, NULL),
(530, '1christy@fronix.com.my', '4', '1', 16, NULL),
(531, '1harshad@fronix.com.my', '4', '1', 16, NULL),
(532, '1remya@fronix.com.my', '4', '1', 16, NULL),
(533, '1chithra@fronix.com.my', '4', '1', 16, NULL),
(534, '1syahiiroh@fronix.com.my', '4', '1', 16, NULL),
(535, 'hello@intralogyc.com', '4', '1', 16, NULL),
(536, 'hello@intralogyc.com', '1', '1', 17, NULL),
(537, 'sky@fronix.com.my', '1', '1', 17, NULL),
(538, 'christy@fronix.com.my', '1', '1', 17, NULL),
(539, 'harshad@fronix.com.my', '1', '1', 17, NULL),
(540, 'remya@fronix.com.my', '1', '1', 17, NULL),
(541, 'chithra@fronix.com.my', '1', '1', 17, NULL),
(542, 'syahiiroh@fronix.com.my', '1', '1', 17, NULL),
(543, 'hello@intralogyc.com', '8', '1', 17, NULL),
(544, 'sky@fronix.com.my', '8', '1', 17, NULL),
(545, 'christy@fronix.com.my', '8', '1', 17, NULL),
(546, 'harshad@fronix.com.my', '8', '1', 17, NULL),
(547, 'remya@fronix.com.my', '8', '1', 17, NULL),
(548, 'chithra@fronix.com.my', '8', '1', 17, NULL),
(549, 'syahiiroh@fronix.com.my', '8', '1', 17, NULL),
(550, 'hello@intralogyc.com', '2', '1', 17, NULL),
(551, 'sky@fronix.com.my', '2', '1', 17, NULL),
(552, 'christy@fronix.com.my', '2', '1', 17, NULL),
(553, 'harshad@fronix.com.my', '2', '1', 17, NULL),
(554, 'remya@fronix.com.my', '2', '1', 17, NULL),
(555, 'chithra@fronix.com.my', '2', '1', 17, NULL),
(556, 'syahiiroh@fronix.com.my', '2', '1', 17, NULL),
(557, 'hello@intralogyc.com', '3', '1', 17, NULL),
(558, 'sky@fronix.com.my', '3', '1', 17, NULL),
(559, 'christy@fronix.com.my', '3', '1', 17, NULL),
(560, 'harshad@fronix.com.my', '3', '1', 17, NULL),
(561, 'remya@fronix.com.my', '3', '1', 17, NULL),
(562, 'chithra@fronix.com.my', '3', '1', 17, NULL),
(563, 'syahiiroh@fronix.com.my', '3', '1', 17, NULL),
(564, 'hello@intralogyc.com', '4', '1', 17, NULL),
(565, 'sky@fronix.com.my', '4', '1', 17, NULL),
(566, 'christy@fronix.com.my', '4', '1', 17, NULL),
(567, 'harshad@fronix.com.my', '4', '1', 17, NULL),
(568, 'remya@fronix.com.my', '4', '1', 17, NULL),
(569, 'chithra@fronix.com.my', '4', '1', 17, NULL),
(570, 'syahiiroh@fronix.com.my', '4', '1', 17, NULL),
(571, 'hello@intralogyc.com', '4', '1', 17, NULL),
(572, 'hello@intralogyc.com', '1', '1', 18, NULL),
(573, 'sky@fronix.com.my', '1', '1', 18, NULL),
(574, 'christy@fronix.com.my', '1', '1', 18, NULL),
(575, 'harshad@fronix.com.my', '1', '1', 18, NULL),
(576, 'remya@fronix.com.my', '1', '1', 18, NULL),
(577, 'chithra@fronix.com.my', '1', '1', 18, NULL),
(578, 'syahiiroh@fronix.com.my', '1', '1', 18, NULL),
(579, 'hello@intralogyc.com', '8', '1', 18, NULL),
(580, 'sky@fronix.com.my', '8', '1', 18, NULL),
(581, 'christy@fronix.com.my', '8', '1', 18, NULL),
(582, 'harshad@fronix.com.my', '8', '1', 18, NULL),
(583, 'remya@fronix.com.my', '8', '1', 18, NULL),
(584, 'chithra@fronix.com.my', '8', '1', 18, NULL),
(585, 'syahiiroh@fronix.com.my', '8', '1', 18, NULL),
(586, 'hello@intralogyc.com', '2', '1', 18, NULL),
(587, 'sky@fronix.com.my', '2', '1', 18, NULL),
(588, 'christy@fronix.com.my', '2', '1', 18, NULL),
(589, 'harshad@fronix.com.my', '2', '1', 18, NULL),
(590, 'remya@fronix.com.my', '2', '1', 18, NULL),
(591, 'chithra@fronix.com.my', '2', '1', 18, NULL),
(592, 'syahiiroh@fronix.com.my', '2', '1', 18, NULL),
(593, 'hello@intralogyc.com', '3', '1', 18, NULL),
(594, 'sky@fronix.com.my', '3', '1', 18, NULL),
(595, 'christy@fronix.com.my', '3', '1', 18, NULL),
(596, 'harshad@fronix.com.my', '3', '1', 18, NULL),
(597, 'remya@fronix.com.my', '3', '1', 18, NULL),
(598, 'chithra@fronix.com.my', '3', '1', 18, NULL),
(599, 'syahiiroh@fronix.com.my', '3', '1', 18, NULL),
(600, 'hello@intralogyc.com', '4', '1', 18, NULL),
(601, 'sky@fronix.com.my', '4', '1', 18, NULL),
(602, 'christy@fronix.com.my', '4', '1', 18, NULL),
(603, 'harshad@fronix.com.my', '4', '1', 18, NULL),
(604, 'remya@fronix.com.my', '4', '1', 18, NULL),
(605, 'chithra@fronix.com.my', '4', '1', 18, NULL),
(606, 'syahiiroh@fronix.com.my', '4', '1', 18, NULL),
(607, 'hello@intralogyc.com', '4', '1', 18, NULL),
(615, 'hello@intralogyc.com', '1', '1', 20, NULL),
(616, 'sky@fronix.com.my', '1', '1', 20, NULL),
(617, 'christy@fronix.com.my', '1', '1', 20, NULL),
(618, 'harshad@fronix.com.my', '1', '1', 20, NULL),
(619, 'remya@fronix.com.my', '1', '1', 20, NULL),
(620, 'chithra@fronix.com.my', '1', '1', 20, NULL),
(621, 'syahiiroh@fronix.com.my', '1', '1', 20, NULL),
(622, 'hello@intralogyc.com', '1', '1', 21, NULL),
(623, 'sky@fronix.com.my', '1', '1', 21, NULL),
(624, 'christy@fronix.com.my', '1', '1', 21, NULL),
(625, 'harshad@fronix.com.my', '1', '1', 21, NULL),
(626, 'remya@fronix.com.my', '1', '1', 21, NULL),
(627, 'chithra@fronix.com.my', '1', '1', 21, NULL),
(628, 'syahiiroh@fronix.com.my', '1', '1', 21, NULL),
(636, 'hello@intralogyc.com', '1', '1', 23, NULL),
(637, 'sky@fronix.com.my', '1', '1', 23, NULL),
(638, 'christy@fronix.com.my', '1', '1', 23, NULL),
(639, 'harshad@fronix.com.my', '1', '1', 23, NULL),
(640, 'remya@fronix.com.my', '1', '1', 23, NULL),
(641, 'chithra@fronix.com.my', '1', '1', 23, NULL),
(642, 'syahiiroh@fronix.com.my', '1', '1', 23, NULL),
(643, 'hello@intralogyc.com', '1', '1', 24, NULL),
(644, 'sky@fronix.com.my', '1', '1', 24, NULL),
(645, 'christy@fronix.com.my', '1', '1', 24, NULL),
(646, 'harshad@fronix.com.my', '1', '1', 24, NULL),
(647, 'remya@fronix.com.my', '1', '1', 24, NULL),
(648, 'chithra@fronix.com.my', '1', '1', 24, NULL),
(649, 'syahiiroh@fronix.com.my', '1', '1', 24, NULL),
(650, 'hello@intralogyc.com', '1', '1', 25, NULL),
(651, 'sky@fronix.com.my', '1', '1', 25, NULL),
(652, 'christy@fronix.com.my', '1', '1', 25, NULL),
(653, 'harshad@fronix.com.my', '1', '1', 25, NULL),
(654, 'remya@fronix.com.my', '1', '1', 25, NULL),
(655, 'chithra@fronix.com.my', '1', '1', 25, NULL),
(656, 'syahiiroh@fronix.com.my', '1', '1', 25, NULL),
(686, 'hello@intralogyc.com', '8', '1', 20, NULL),
(687, 'sky@fronix.com.my', '8', '1', 20, NULL),
(688, 'christy@fronix.com.my', '8', '1', 20, NULL),
(689, 'harshad@fronix.com.my', '8', '1', 20, NULL),
(690, 'remya@fronix.com.my', '8', '1', 20, NULL),
(691, 'chithra@fronix.com.my', '8', '1', 20, NULL),
(692, 'syahiiroh@fronix.com.my', '8', '1', 20, NULL),
(693, 'hello@intralogyc.com', '2', '1', 20, NULL),
(694, 'sky@fronix.com.my', '2', '1', 20, NULL),
(695, 'christy@fronix.com.my', '2', '1', 20, NULL),
(696, 'harshad@fronix.com.my', '2', '1', 20, NULL),
(697, 'remya@fronix.com.my', '2', '1', 20, NULL),
(698, 'chithra@fronix.com.my', '2', '1', 20, NULL),
(699, 'syahiiroh@fronix.com.my', '2', '1', 20, NULL),
(700, 'hello@intralogyc.com', '3', '1', 20, NULL),
(701, 'sky@fronix.com.my', '3', '1', 20, NULL),
(702, 'christy@fronix.com.my', '3', '1', 20, NULL),
(703, 'harshad@fronix.com.my', '3', '1', 20, NULL),
(704, 'remya@fronix.com.my', '3', '1', 20, NULL),
(705, 'chithra@fronix.com.my', '3', '1', 20, NULL),
(706, 'syahiiroh@fronix.com.my', '3', '1', 20, NULL),
(707, 'hello@intralogyc.com', '4', '1', 20, NULL),
(708, 'sky@fronix.com.my', '4', '1', 20, NULL),
(709, 'christy@fronix.com.my', '4', '1', 20, NULL),
(710, 'harshad@fronix.com.my', '4', '1', 20, NULL),
(711, 'remya@fronix.com.my', '4', '1', 20, NULL),
(712, 'chithra@fronix.com.my', '4', '1', 20, NULL),
(713, 'syahiiroh@fronix.com.my', '4', '1', 20, NULL),
(714, 'hello@intralogyc.com', '4', '1', 20, NULL),
(715, 'hello@intralogyc.com', '8', '1', 21, NULL),
(716, 'sky@fronix.com.my', '8', '1', 21, NULL),
(717, 'christy@fronix.com.my', '8', '1', 21, NULL),
(718, 'harshad@fronix.com.my', '8', '1', 21, NULL),
(719, 'remya@fronix.com.my', '8', '1', 21, NULL),
(720, 'chithra@fronix.com.my', '8', '1', 21, NULL),
(721, 'syahiiroh@fronix.com.my', '8', '1', 21, NULL),
(722, 'hello@intralogyc.com', '2', '1', 21, NULL),
(723, 'sky@fronix.com.my', '2', '1', 21, NULL),
(724, 'christy@fronix.com.my', '2', '1', 21, NULL),
(725, 'harshad@fronix.com.my', '2', '1', 21, NULL),
(726, 'remya@fronix.com.my', '2', '1', 21, NULL),
(727, 'chithra@fronix.com.my', '2', '1', 21, NULL),
(728, 'syahiiroh@fronix.com.my', '2', '1', 21, NULL),
(729, 'hello@intralogyc.com', '3', '1', 21, NULL),
(730, 'sky@fronix.com.my', '3', '1', 21, NULL),
(731, 'christy@fronix.com.my', '3', '1', 21, NULL),
(732, 'harshad@fronix.com.my', '3', '1', 21, NULL),
(733, 'remya@fronix.com.my', '3', '1', 21, NULL),
(734, 'chithra@fronix.com.my', '3', '1', 21, NULL),
(735, 'syahiiroh@fronix.com.my', '3', '1', 21, NULL),
(736, 'hello@intralogyc.com', '4', '1', 21, NULL),
(737, 'sky@fronix.com.my', '4', '1', 21, NULL),
(738, 'christy@fronix.com.my', '4', '1', 21, NULL),
(739, 'harshad@fronix.com.my', '4', '1', 21, NULL),
(740, 'remya@fronix.com.my', '4', '1', 21, NULL),
(741, 'chithra@fronix.com.my', '4', '1', 21, NULL),
(742, 'syahiiroh@fronix.com.my', '4', '1', 21, NULL),
(743, 'hello@intralogyc.com', '4', '1', 21, NULL),
(744, 'hello@intralogyc.com', '8', '1', 23, NULL),
(745, 'sky@fronix.com.my', '8', '1', 23, NULL),
(746, 'christy@fronix.com.my', '8', '1', 23, NULL),
(747, 'harshad@fronix.com.my', '8', '1', 23, NULL),
(748, 'remya@fronix.com.my', '8', '1', 23, NULL),
(749, 'chithra@fronix.com.my', '8', '1', 23, NULL),
(750, 'syahiiroh@fronix.com.my', '8', '1', 23, NULL),
(751, 'hello@intralogyc.com', '2', '1', 23, NULL),
(752, 'sky@fronix.com.my', '2', '1', 23, NULL),
(753, 'christy@fronix.com.my', '2', '1', 23, NULL),
(754, 'harshad@fronix.com.my', '2', '1', 23, NULL),
(755, 'remya@fronix.com.my', '2', '1', 23, NULL),
(756, 'chithra@fronix.com.my', '2', '1', 23, NULL),
(757, 'syahiiroh@fronix.com.my', '2', '1', 23, NULL),
(758, 'hello@intralogyc.com', '3', '1', 23, NULL),
(759, 'sky@fronix.com.my', '3', '1', 23, NULL),
(760, 'christy@fronix.com.my', '3', '1', 23, NULL),
(761, 'harshad@fronix.com.my', '3', '1', 23, NULL),
(762, 'remya@fronix.com.my', '3', '1', 23, NULL),
(763, 'chithra@fronix.com.my', '3', '1', 23, NULL),
(764, 'syahiiroh@fronix.com.my', '3', '1', 23, NULL),
(765, 'hello@intralogyc.com', '4', '1', 23, NULL),
(766, 'sky@fronix.com.my', '4', '1', 23, NULL),
(767, 'christy@fronix.com.my', '4', '1', 23, NULL),
(768, 'harshad@fronix.com.my', '4', '1', 23, NULL),
(769, 'remya@fronix.com.my', '4', '1', 23, NULL),
(770, 'chithra@fronix.com.my', '4', '1', 23, NULL),
(771, 'syahiiroh@fronix.com.my', '4', '1', 23, NULL),
(772, 'hello@intralogyc.com', '4', '1', 23, NULL),
(773, 'hello@intralogyc.com', '8', '1', 24, NULL),
(774, 'sky@fronix.com.my', '8', '1', 24, NULL),
(775, 'christy@fronix.com.my', '8', '1', 24, NULL),
(776, 'harshad@fronix.com.my', '8', '1', 24, NULL),
(777, 'remya@fronix.com.my', '8', '1', 24, NULL),
(778, 'chithra@fronix.com.my', '8', '1', 24, NULL),
(779, 'syahiiroh@fronix.com.my', '8', '1', 24, NULL),
(780, 'hello@intralogyc.com', '2', '1', 24, NULL),
(781, 'sky@fronix.com.my', '2', '1', 24, NULL),
(782, 'christy@fronix.com.my', '2', '1', 24, NULL),
(783, 'harshad@fronix.com.my', '2', '1', 24, NULL),
(784, 'remya@fronix.com.my', '2', '1', 24, NULL),
(785, 'chithra@fronix.com.my', '2', '1', 24, NULL),
(786, 'syahiiroh@fronix.com.my', '2', '1', 24, NULL),
(787, 'hello@intralogyc.com', '3', '1', 24, NULL),
(788, 'sky@fronix.com.my', '3', '1', 24, NULL),
(789, 'christy@fronix.com.my', '3', '1', 24, NULL),
(790, 'harshad@fronix.com.my', '3', '1', 24, NULL),
(791, 'remya@fronix.com.my', '3', '1', 24, NULL),
(792, 'chithra@fronix.com.my', '3', '1', 24, NULL),
(793, 'syahiiroh@fronix.com.my', '3', '1', 24, NULL),
(794, 'hello@intralogyc.com', '4', '1', 24, NULL),
(795, 'sky@fronix.com.my', '4', '1', 24, NULL),
(796, 'christy@fronix.com.my', '4', '1', 24, NULL),
(797, 'harshad@fronix.com.my', '4', '1', 24, NULL),
(798, 'remya@fronix.com.my', '4', '1', 24, NULL),
(799, 'chithra@fronix.com.my', '4', '1', 24, NULL),
(800, 'syahiiroh@fronix.com.my', '4', '1', 24, NULL),
(801, 'hello@intralogyc.com', '4', '1', 24, NULL),
(802, 'hello@intralogyc.com', '8', '1', 25, NULL),
(803, 'sky@fronix.com.my', '8', '1', 25, NULL),
(804, 'christy@fronix.com.my', '8', '1', 25, NULL),
(805, 'harshad@fronix.com.my', '8', '1', 25, NULL),
(806, 'remya@fronix.com.my', '8', '1', 25, NULL),
(807, 'chithra@fronix.com.my', '8', '1', 25, NULL),
(808, 'syahiiroh@fronix.com.my', '8', '1', 25, NULL),
(809, 'hello@intralogyc.com', '2', '1', 25, NULL),
(810, 'sky@fronix.com.my', '2', '1', 25, NULL),
(811, 'christy@fronix.com.my', '2', '1', 25, NULL),
(812, 'harshad@fronix.com.my', '2', '1', 25, NULL),
(813, 'remya@fronix.com.my', '2', '1', 25, NULL),
(814, 'chithra@fronix.com.my', '2', '1', 25, NULL),
(815, 'syahiiroh@fronix.com.my', '2', '1', 25, NULL),
(816, 'hello@intralogyc.com', '3', '1', 25, NULL),
(817, 'sky@fronix.com.my', '3', '1', 25, NULL),
(818, 'christy@fronix.com.my', '3', '1', 25, NULL),
(819, 'harshad@fronix.com.my', '3', '1', 25, NULL),
(820, 'remya@fronix.com.my', '3', '1', 25, NULL),
(821, 'chithra@fronix.com.my', '3', '1', 25, NULL),
(822, 'syahiiroh@fronix.com.my', '3', '1', 25, NULL),
(823, 'hello@intralogyc.com', '4', '1', 25, NULL),
(824, 'sky@fronix.com.my', '4', '1', 25, NULL),
(825, 'christy@fronix.com.my', '4', '1', 25, NULL),
(826, 'harshad@fronix.com.my', '4', '1', 25, NULL),
(827, 'remya@fronix.com.my', '4', '1', 25, NULL),
(828, 'chithra@fronix.com.my', '4', '1', 25, NULL),
(829, 'syahiiroh@fronix.com.my', '4', '1', 25, NULL),
(830, 'hello@intralogyc.com', '4', '1', 25, NULL),
(831, 'hello@intralogyc.com', '1', '1', 26, NULL),
(832, 'sky@fronix.com.my', '1', '1', 26, NULL),
(833, 'christy@fronix.com.my', '1', '1', 26, NULL),
(834, 'harshad@fronix.com.my', '1', '1', 26, NULL),
(835, 'remya@fronix.com.my', '1', '1', 26, NULL),
(836, 'chithra@fronix.com.my', '1', '1', 26, NULL),
(837, 'syahiiroh@fronix.com.my', '1', '1', 26, NULL),
(838, 'hello@intralogyc.com', '8', '1', 26, NULL),
(839, 'sky@fronix.com.my', '8', '1', 26, NULL),
(840, 'christy@fronix.com.my', '8', '1', 26, NULL),
(841, 'harshad@fronix.com.my', '8', '1', 26, NULL),
(842, 'remya@fronix.com.my', '8', '1', 26, NULL),
(843, 'chithra@fronix.com.my', '8', '1', 26, NULL),
(844, 'syahiiroh@fronix.com.my', '8', '1', 26, NULL),
(845, 'hello@intralogyc.com', '2', '1', 26, NULL),
(846, 'sky@fronix.com.my', '2', '1', 26, NULL),
(847, 'christy@fronix.com.my', '2', '1', 26, NULL),
(848, 'harshad@fronix.com.my', '2', '1', 26, NULL),
(849, 'remya@fronix.com.my', '2', '1', 26, NULL),
(850, 'chithra@fronix.com.my', '2', '1', 26, NULL),
(851, 'syahiiroh@fronix.com.my', '2', '1', 26, NULL),
(852, 'hello@intralogyc.com', '3', '1', 26, NULL),
(853, 'sky@fronix.com.my', '3', '1', 26, NULL),
(854, 'christy@fronix.com.my', '3', '1', 26, NULL),
(855, 'harshad@fronix.com.my', '3', '1', 26, NULL),
(856, 'remya@fronix.com.my', '3', '1', 26, NULL),
(857, 'chithra@fronix.com.my', '3', '1', 26, NULL),
(858, 'syahiiroh@fronix.com.my', '3', '1', 26, NULL),
(859, 'hello@intralogyc.com', '4', '1', 26, NULL),
(860, 'sky@fronix.com.my', '4', '1', 26, NULL),
(861, 'christy@fronix.com.my', '4', '1', 26, NULL),
(862, 'harshad@fronix.com.my', '4', '1', 26, NULL),
(863, 'remya@fronix.com.my', '4', '1', 26, NULL),
(864, 'chithra@fronix.com.my', '4', '1', 26, NULL),
(865, 'syahiiroh@fronix.com.my', '4', '1', 26, NULL),
(866, 'hello@intralogyc.com', '4', '1', 26, NULL),
(867, 'hello@intralogyc.com', '1', '1', 27, NULL),
(868, 'sky@fronix.com.my', '1', '1', 27, NULL),
(869, 'christy@fronix.com.my', '1', '1', 27, NULL),
(870, 'harshad@fronix.com.my', '1', '1', 27, NULL),
(871, 'remya@fronix.com.my', '1', '1', 27, NULL),
(872, 'chithra@fronix.com.my', '1', '1', 27, NULL),
(873, 'syahiiroh@fronix.com.my', '1', '1', 27, NULL),
(874, 'hello@intralogyc.com', '8', '1', 27, NULL),
(875, 'sky@fronix.com.my', '8', '1', 27, NULL),
(876, 'christy@fronix.com.my', '8', '1', 27, NULL),
(877, 'harshad@fronix.com.my', '8', '1', 27, NULL),
(878, 'remya@fronix.com.my', '8', '1', 27, NULL),
(879, 'chithra@fronix.com.my', '8', '1', 27, NULL),
(880, 'syahiiroh@fronix.com.my', '8', '1', 27, NULL),
(881, 'hello@intralogyc.com', '2', '1', 27, NULL),
(882, 'sky@fronix.com.my', '2', '1', 27, NULL),
(883, 'christy@fronix.com.my', '2', '1', 27, NULL),
(884, 'harshad@fronix.com.my', '2', '1', 27, NULL),
(885, 'remya@fronix.com.my', '2', '1', 27, NULL),
(886, 'chithra@fronix.com.my', '2', '1', 27, NULL),
(887, 'syahiiroh@fronix.com.my', '2', '1', 27, NULL),
(888, 'hello@intralogyc.com', '3', '1', 27, NULL),
(889, 'sky@fronix.com.my', '3', '1', 27, NULL),
(890, 'christy@fronix.com.my', '3', '1', 27, NULL),
(891, 'harshad@fronix.com.my', '3', '1', 27, NULL),
(892, 'remya@fronix.com.my', '3', '1', 27, NULL),
(893, 'chithra@fronix.com.my', '3', '1', 27, NULL),
(894, 'syahiiroh@fronix.com.my', '3', '1', 27, NULL),
(895, 'hello@intralogyc.com', '4', '1', 27, NULL),
(896, 'sky@fronix.com.my', '4', '1', 27, NULL),
(897, 'christy@fronix.com.my', '4', '1', 27, NULL),
(898, 'harshad@fronix.com.my', '4', '1', 27, NULL),
(899, 'remya@fronix.com.my', '4', '1', 27, NULL),
(900, 'chithra@fronix.com.my', '4', '1', 27, NULL),
(901, 'syahiiroh@fronix.com.my', '4', '1', 27, NULL),
(902, 'hello@intralogyc.com', '4', '1', 27, NULL),
(903, 'hello@intralogyc.com', '1', '1', 28, NULL),
(904, 'sky@fronix.com.my', '1', '1', 28, NULL),
(905, 'christy@fronix.com.my', '1', '1', 28, NULL),
(906, 'harshad@fronix.com.my', '1', '1', 28, NULL),
(907, 'remya@fronix.com.my', '1', '1', 28, NULL),
(908, 'chithra@fronix.com.my', '1', '1', 28, NULL),
(909, 'syahiiroh@fronix.com.my', '1', '1', 28, NULL),
(910, 'hello@intralogyc.com', '8', '1', 28, NULL),
(911, 'sky@fronix.com.my', '8', '1', 28, NULL),
(912, 'christy@fronix.com.my', '8', '1', 28, NULL),
(913, 'harshad@fronix.com.my', '8', '1', 28, NULL),
(914, 'remya@fronix.com.my', '8', '1', 28, NULL),
(915, 'chithra@fronix.com.my', '8', '1', 28, NULL),
(916, 'syahiiroh@fronix.com.my', '8', '1', 28, NULL),
(917, 'hello@intralogyc.com', '2', '1', 28, NULL),
(918, 'sky@fronix.com.my', '2', '1', 28, NULL),
(919, 'christy@fronix.com.my', '2', '1', 28, NULL),
(920, 'harshad@fronix.com.my', '2', '1', 28, NULL),
(921, 'remya@fronix.com.my', '2', '1', 28, NULL),
(922, 'chithra@fronix.com.my', '2', '1', 28, NULL),
(923, 'syahiiroh@fronix.com.my', '2', '1', 28, NULL),
(924, 'hello@intralogyc.com', '3', '1', 28, NULL),
(925, 'sky@fronix.com.my', '3', '1', 28, NULL),
(926, 'christy@fronix.com.my', '3', '1', 28, NULL),
(927, 'harshad@fronix.com.my', '3', '1', 28, NULL),
(928, 'remya@fronix.com.my', '3', '1', 28, NULL),
(929, 'chithra@fronix.com.my', '3', '1', 28, NULL),
(930, 'syahiiroh@fronix.com.my', '3', '1', 28, NULL),
(931, 'hello@intralogyc.com', '4', '1', 28, NULL),
(932, 'sky@fronix.com.my', '4', '1', 28, NULL),
(933, 'christy@fronix.com.my', '4', '1', 28, NULL),
(934, 'harshad@fronix.com.my', '4', '1', 28, NULL),
(935, 'remya@fronix.com.my', '4', '1', 28, NULL),
(936, 'chithra@fronix.com.my', '4', '1', 28, NULL),
(937, 'syahiiroh@fronix.com.my', '4', '1', 28, NULL),
(938, 'hello@intralogyc.com', '4', '1', 28, NULL),
(975, 'hello@intralogyc.com', '1', '1', 30, NULL),
(976, 'sky@fronix.com.my', '1', '1', 30, NULL),
(977, 'christy@fronix.com.my', '1', '1', 30, NULL),
(978, 'harshad@fronix.com.my', '1', '1', 30, NULL),
(979, 'remya@fronix.com.my', '1', '1', 30, NULL),
(980, 'chithra@fronix.com.my', '1', '1', 30, NULL),
(981, 'syahiiroh@fronix.com.my', '1', '1', 30, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_email_setting`
--

CREATE TABLE `tbl_email_setting` (
  `email_id` int(11) NOT NULL,
  `smtp_server` varchar(255) NOT NULL,
  `smtp_username` varchar(255) NOT NULL,
  `smtp_password` varchar(255) NOT NULL,
  `smtp_secure` varchar(255) DEFAULT NULL,
  `port` varchar(255) DEFAULT NULL,
  `last_updated` varchar(255) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL COMMENT '1-success\r\n0-fail',
  `statusemailset` int(11) DEFAULT NULL COMMENT '1-active, 0-inactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_email_setting`
--

INSERT INTO `tbl_email_setting` (`email_id`, `smtp_server`, `smtp_username`, `smtp_password`, `smtp_secure`, `port`, `last_updated`, `token`, `statusemailset`) VALUES
(1, 'smtppro34.mschosting.com', 'no-reply@intralogyc.com', 'Myg$0c@9990999', 'starttls', '587', '06/07/2023, 10:53PM', '99793b1204671297c1fec35ed3150561', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_end_user`
--

CREATE TABLE `tbl_end_user` (
  `end_user_id` int(11) NOT NULL,
  `customer_code` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_end_user`
--

INSERT INTO `tbl_end_user` (`end_user_id`, `customer_code`, `company_name`) VALUES
(2, '000', 'NILL'),
(6, '101', 'BH REALITY SDN BHD'),
(7, '102', 'ALTERAXIS SDN BHD'),
(8, '104', 'BESTA CORPORATION SDN BHD'),
(9, '105', 'CLOUDPOINT SOLUTIONS SDN BHD'),
(10, '106', 'DMX PACKET SDN BHD'),
(11, '107', 'DTL ENGINEERING SDN BHD'),
(12, '108', 'FEDERATION OF MALAYSIA MANUFACTURERS'),
(13, '109', 'HONGLEONG BANK BERHAD'),
(14, '111', 'ISENTE SDN BHD'),
(15, '112', 'LINKAXIA NETWORKS SDN BHD'),
(16, '113', 'MAYORA MALAYSIA SDN BHD'),
(17, '114', 'MINFY TECHNOLOGIES SDN BHD'),
(18, '115 ', 'NTT MALAYSIA SOLUTIONS SDN BHD'),
(19, '116 ', 'OPENSOFT TECHNOLOGIES SDN BHD'),
(20, '119 ', 'VEOLIA WATER TECHNOLOGIES SDN BHD'),
(21, '120 ', 'VEOLIA WATER (DUNGUN) SDN BHD'),
(22, '121 ', 'VEOLIA WATER (MALAYSIA) HOLDING SDN BHD'),
(23, '122 ', 'HONGLEONG ASSURANCE BERHAD'),
(24, '123 ', 'SKY-SHINE CORPORATION'),
(25, '124 ', 'MEASAT SATELLITE SYSTEMS SDN BHD'),
(26, '125 ', 'IDEAL CONSULTING SDN BHD'),
(27, '126 ', 'BH BUILDERS SDN BHD'),
(28, '128 ', 'COLGATE-PALMOLIVE'),
(29, '129 ', 'SYARIKAT TAKAFUL MALAYSIA KELUARGA BERHAD'),
(30, '130 ', 'INTELECTUAL PROPERTY CORPORATION OF MALAYSIA (MYIPO)'),
(31, '131 ', 'BRIDGENET SOLUTIONS SDN BHD'),
(32, '132 ', 'FGV PRODATA SYSTEMS SDN BHD'),
(33, '133 ', 'HUMAN RESOURCE DEVELOPMENT CORPORATION'),
(34, '134 ', 'FIRE CFD SDN BHD'),
(35, '135 ', 'MAJLIS BANDARAYA PETALING JAYA'),
(36, '136 ', 'DIALOG GROUP BERHAD'),
(37, '137 ', 'AGENSI ANTIDADAH KEBANGSAAN'),
(38, '138 ', 'WANDOTNET SERVICES'),
(40, '139', ' ELECTROLUX HOME APPLIANCES SDN BHD'),
(41, '140', 'BEANZ SDN BHD'),
(42, 'EU-001', 'JABATAN WAKAF, ZAKAT DAN HAJI'),
(43, 'EU-002', 'UITM TECHNOVENTURE'),
(44, 'EU-003', 'MINISTRY OF DOMESTIC TRADE AND CONSUMER AFFAIRS  (MyKPDNHEP)'),
(47, 'EU-004', 'NATIONAL ANTI-FINANCIAL CRIME CENTRE (NFCC)'),
(50, 'EU-005', 'JABATAN PERKHIDMATAN VETERINAR'),
(51, 'EU-006', 'MINISTRY OF INTERNATIONAL TRADE AND INDUSTRY (MITI)'),
(52, 'EU-007', 'MINISTRY OF DEFENCE MALAYSIA (MinDef)'),
(53, 'EU-008', 'JABATAN UKUR DAN PEMETAAN MALAYSIA (JUPEM)'),
(54, 'EU-009', 'TENAGA NASIONAL BERHAD'),
(55, '141', 'DEPARTMENT OF STATISTICS MALAYSIA (DOSM)'),
(56, '601', 'STATWORKS SDN BHD'),
(57, '602 ', 'HRDCORP'),
(58, '603 ', 'CLOUDPOINT SOLUTIONS SDN BHD'),
(59, '604', ' ISHANTECH SDN BHD'),
(60, '605 ', 'BIIT CONSULTING SDN BHD'),
(74, '603 ', 'CLOUDPOINT SOLUTIONS SDN BHD');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_form_file`
--

CREATE TABLE `tbl_form_file` (
  `idff` int(11) NOT NULL,
  `received_date` varchar(255) DEFAULT NULL,
  `form_file` varchar(255) DEFAULT NULL,
  `description_file` varchar(255) DEFAULT NULL,
  `pIdf` int(11) DEFAULT NULL,
  `app1_file` int(11) DEFAULT NULL,
  `app1_file_name` varchar(255) DEFAULT NULL,
  `app1_file_date` varchar(255) DEFAULT NULL,
  `app2_file` int(11) DEFAULT NULL,
  `app2_file_name` varchar(255) DEFAULT NULL,
  `app2_file_date` varchar(255) DEFAULT NULL,
  `status_email` int(11) DEFAULT NULL COMMENT '0- failed, 1-success'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_form_file`
--

INSERT INTO `tbl_form_file` (`idff`, `received_date`, `form_file`, `description_file`, `pIdf`, `app1_file`, `app1_file_name`, `app1_file_date`, `app2_file`, `app2_file_name`, `app2_file_date`, `status_email`) VALUES
(2, '2023-06-21', 'FRONIX_20230621183940.pdf', 'Sign-Off', 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, '2023-06-23', '1. Preventive Maintenance 1_15052023-BH Reality.pdf', '', 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, '2023-06-23', '1. Hardware Delivery_09062022.pdf', '', 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, '2023-06-23', '2. Mounting And Power Up 3 Servers_08062022.pdf', '', 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, '2023-06-23', '3. Monitoring Cabling And Testing_10062022.pdf', '', 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, '2023-06-23', '4. Configure alb01 And asp01_18062022.pdf', '', 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, '2023-06-23', '5. Enabling Port_22062022.pdf', '', 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(9, '2023-06-23', '6. Troubleshooting_30062022.pdf', '', 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, '2023-06-23', '7. Bring Out ASP02 Physical Box_23112022.pdf', '', 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(11, '2023-06-23', '8. Adobe Acrobat URL Whitlist_29032023.pdf', '', 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(12, '2023-06-23', '9. Monitoring and Troubleshooting_07042023.pdf', '', 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(13, '2023-06-23', '1. Preventive Maintenance 2_16052023.pdf', '', 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(14, '2023-06-23', '1. JAWHAR Sign-Off Monthly Healthcheck_251022.pdf', '', 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(15, '2023-06-23', '2. Monthly HealthCheck_231122.pdf', '', 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(16, '2023-06-23', '3. Monthly Health Check_24032023.pdf', '', 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(17, '2023-06-23', '4. PM 1 and Monthly Health Check_18042023.pdf', '', 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(18, '2023-06-23', '5. OST PM 1 and Monthly Health Check_18042023.pdf', '', 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(19, '2023-06-23', '6. Monthly Health Check_22052023.pdf', '', 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(20, '2023-06-23', '1. Mounting One Server_23092022.pdf', '', 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(21, '2023-06-23', '2. HealthCheck_28092022.pdf', '', 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(22, '2023-06-23', '3. User Acceptance Test (UAT)_22032023.pdf', '', 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(23, '2023-06-23', 'Measat_Configuration&Installation5Galera_211022.pdf', '', 13, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(24, '2023-06-23', '1HARDW~1.PDF', '', 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(25, '2023-06-23', '2. Replace HDD_23052023.pdf', '', 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(26, '2023-06-23', '3.HDD Faulty_24052023.pdf', '', 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(27, '2023-06-23', '1. Configure Router and AP_21062023.pdf', '', 20, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(28, '2023-06-26', 'Sign Off Training.pdf', '', 25, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(29, '2023-06-26', '1. Sign off - Ideal Consulting- 12-9-2022.pdf', '', 27, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(30, '2023-06-26', '2. UPS Installation - Change IP_08062023.pdf', '', 27, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(31, '2023-06-30', '1. Configuring 23 AP_26062023.pdf', '', 23, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(32, '2023-06-30', '7. Monthly Health Check_23062023.pdf', '', 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ldap_setting`
--

CREATE TABLE `tbl_ldap_setting` (
  `id` int(11) NOT NULL,
  `setting_name` varchar(255) NOT NULL,
  `setting_value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_ldap_setting`
--

INSERT INTO `tbl_ldap_setting` (`id`, `setting_name`, `setting_value`) VALUES
(1, 'LDAP_USERNAME', 'administrator@intralogyc.com'),
(2, 'LDAP_PASSWORD', 'Fsb!30330'),
(3, 'LDAP_SERVER', '10.10.10.31:389'),
(4, 'LDAP_BASEDN', 'CN=Users,DC=intralogyc,DC=com');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_notification`
--

CREATE TABLE `tbl_notification` (
  `ntyid` int(11) NOT NULL,
  `ntyuserid` int(11) DEFAULT NULL COMMENT 'who created project',
  `ntypid` int(11) DEFAULT NULL,
  `ntytitle` varchar(255) DEFAULT NULL COMMENT '1-new project, 8-approval 1, 2- approval 2, 3-acknowledge, 0-rejected, 4-in progress, 5-completed, 7-on hold, 6-invoice,\r\n9-resubmit',
  `ntyemail` varchar(255) DEFAULT NULL COMMENT 'receive notification',
  `ntystatus` int(11) DEFAULT NULL,
  `date_clear` varchar(255) DEFAULT NULL,
  `send_email_status` int(11) DEFAULT NULL,
  `emailnty` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_notification`
--

INSERT INTO `tbl_notification` (`ntyid`, `ntyuserid`, `ntypid`, `ntytitle`, `ntyemail`, `ntystatus`, `date_clear`, `send_email_status`, `emailnty`) VALUES
(33, 5, 3, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(34, 5, 3, '1', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(35, 5, 3, '1', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(36, 5, 3, '1', '9', 1, '20/06/2023, 12:24PM', 1, 'harshad@fronix.com.my'),
(37, 5, 3, '1', '10', 1, '20/06/2023, 12:51PM', 1, 'remya@fronix.com.my'),
(38, 5, 3, '1', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(39, 5, 3, '1', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(40, 5, 3, '1', '5', 0, NULL, 1, 'sales user'),
(41, 5, 3, '8', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(42, 5, 3, '8', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(43, 5, 3, '8', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(44, 5, 3, '8', '9', 1, '20/06/2023, 12:24PM', 1, 'harshad@fronix.com.my'),
(45, 5, 3, '8', '10', 1, '20/06/2023, 12:51PM', 1, 'remya@fronix.com.my'),
(46, 5, 3, '8', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(47, 5, 3, '8', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(48, 5, 3, '8', '5', 0, NULL, 1, 'user approval project'),
(49, 5, 3, '2', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(50, 5, 3, '2', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(51, 5, 3, '2', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(52, 5, 3, '2', '9', 1, '20/06/2023, 12:24PM', 1, 'harshad@fronix.com.my'),
(53, 5, 3, '2', '10', 1, '20/06/2023, 12:51PM', 1, 'remya@fronix.com.my'),
(54, 5, 3, '2', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(55, 5, 3, '2', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(56, 5, 3, '2', '5', 0, NULL, 1, 'user approval project'),
(57, 5, 3, '3', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(58, 5, 3, '3', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(59, 5, 3, '3', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(60, 5, 3, '3', '9', 1, '20/06/2023, 12:24PM', 1, 'harshad@fronix.com.my'),
(61, 5, 3, '3', '10', 1, '20/06/2023, 12:51PM', 1, 'remya@fronix.com.my'),
(62, 5, 3, '3', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(63, 5, 3, '3', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(64, 5, 3, '3', '5', 0, NULL, 1, 'user approval project'),
(65, 5, 3, '3', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(66, 5, 3, '3', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(67, 5, 3, '3', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(68, 5, 3, '3', '9', 1, '20/06/2023, 12:24PM', 1, 'harshad@fronix.com.my'),
(69, 5, 3, '3', '10', 1, '20/06/2023, 12:51PM', 1, 'remya@fronix.com.my'),
(70, 5, 3, '3', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(71, 5, 3, '3', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(72, 5, 3, '3', '5', 0, NULL, 1, 'user approval project'),
(73, 5, 3, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(74, 5, 3, '4', '7', 0, NULL, 1, NULL),
(75, 5, 3, '4', '8', 0, NULL, 1, NULL),
(76, 5, 3, '4', '9', 1, '20/06/2023, 12:24PM', 1, NULL),
(77, 5, 3, '4', '10', 1, '20/06/2023, 12:51PM', 1, NULL),
(78, 5, 3, '4', '11', 0, NULL, 1, NULL),
(79, 5, 3, '4', '12', 0, NULL, 1, NULL),
(80, 5, 3, '4', '5', 0, NULL, 1, 'sales user'),
(81, 5, 3, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(82, 5, 3, '4', '7', 0, NULL, 1, NULL),
(83, 5, 3, '4', '8', 0, NULL, 1, NULL),
(84, 5, 3, '4', '9', 1, '20/06/2023, 12:24PM', 1, NULL),
(85, 5, 3, '4', '10', 1, '20/06/2023, 12:51PM', 1, NULL),
(86, 5, 3, '4', '11', 0, NULL, 1, NULL),
(87, 5, 3, '4', '12', 0, NULL, 1, NULL),
(88, 5, 3, '4', '5', 0, NULL, 1, 'sales user'),
(89, 3, 1, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(90, 3, 1, '4', '7', 0, NULL, 1, NULL),
(91, 3, 1, '4', '8', 0, NULL, 1, NULL),
(92, 3, 1, '4', '9', 0, NULL, 1, NULL),
(93, 3, 1, '4', '10', 0, NULL, 1, NULL),
(94, 3, 1, '4', '11', 0, NULL, 1, NULL),
(95, 3, 1, '4', '12', 0, NULL, 1, NULL),
(96, 3, 1, '4', '3', 0, NULL, 1, 'sales user'),
(105, 1, 5, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(106, 1, 5, '1', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(107, 1, 5, '1', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(108, 1, 5, '1', '9', 0, NULL, 1, 'harshad@fronix.com.my'),
(109, 1, 5, '1', '10', 0, NULL, 1, 'remya@fronix.com.my'),
(110, 1, 5, '1', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(111, 1, 5, '1', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(112, 1, 5, '1', '', 0, NULL, 1, 'other role'),
(113, 1, 5, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(114, 1, 5, '8', '7', 0, NULL, 1, NULL),
(115, 1, 5, '8', '8', 0, NULL, 1, NULL),
(116, 1, 5, '8', '9', 0, NULL, 1, NULL),
(117, 1, 5, '8', '10', 0, NULL, 1, NULL),
(118, 1, 5, '8', '11', 0, NULL, 1, NULL),
(119, 1, 5, '8', '12', 0, NULL, 1, NULL),
(120, 0, 5, '8', '0', 0, NULL, 1, 'other user approval project'),
(121, 1, 5, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(122, 1, 5, '2', '7', 0, NULL, 1, NULL),
(123, 1, 5, '2', '8', 0, NULL, 1, NULL),
(124, 1, 5, '2', '9', 0, NULL, 1, NULL),
(125, 1, 5, '2', '10', 0, NULL, 1, NULL),
(126, 1, 5, '2', '11', 0, NULL, 1, NULL),
(127, 1, 5, '2', '12', 0, NULL, 1, NULL),
(128, 0, 5, '2', '0', 0, NULL, 1, 'other user approval project'),
(129, 1, 5, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(130, 1, 5, '3', '7', 0, NULL, 1, NULL),
(131, 1, 5, '3', '8', 0, NULL, 1, NULL),
(132, 1, 5, '3', '9', 0, NULL, 1, NULL),
(133, 1, 5, '3', '10', 0, NULL, 1, NULL),
(134, 1, 5, '3', '11', 0, NULL, 1, NULL),
(135, 1, 5, '3', '12', 0, NULL, 1, NULL),
(136, 0, 5, '3', '0', 0, NULL, 1, 'other user approval project'),
(137, 1, 5, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(138, 1, 5, '4', '7', 0, NULL, 1, NULL),
(139, 1, 5, '4', '8', 0, NULL, 1, NULL),
(140, 1, 5, '4', '9', 0, NULL, 1, NULL),
(141, 1, 5, '4', '10', 0, NULL, 1, NULL),
(142, 1, 5, '4', '11', 0, NULL, 1, NULL),
(143, 1, 5, '4', '12', 0, NULL, 1, NULL),
(144, 1, 5, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(145, 1, 6, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(146, 1, 6, '1', '7', 0, NULL, 1, '1sky@fronix.com.my'),
(147, 1, 6, '1', '8', 0, NULL, 1, '1christy@fronix.com.my'),
(148, 1, 6, '1', '9', 0, NULL, 1, '1harshad@fronix.com.my'),
(149, 1, 6, '1', '10', 0, NULL, 1, '1remya@fronix.com.my'),
(150, 1, 6, '1', '11', 0, NULL, 1, '1chithra@fronix.com.my'),
(151, 1, 6, '1', '12', 0, NULL, 1, '1syahiiroh@fronix.com.my'),
(152, 1, 6, '1', '', 0, NULL, 1, 'other role'),
(153, 1, 6, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(154, 1, 6, '8', '7', 0, NULL, 1, NULL),
(155, 1, 6, '8', '8', 0, NULL, 1, NULL),
(156, 1, 6, '8', '9', 0, NULL, 1, NULL),
(157, 1, 6, '8', '10', 0, NULL, 1, NULL),
(158, 1, 6, '8', '11', 0, NULL, 1, NULL),
(159, 1, 6, '8', '12', 0, NULL, 1, NULL),
(160, 0, 6, '8', '0', 0, NULL, 1, 'other user approval project'),
(161, 1, 6, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(162, 1, 6, '2', '7', 0, NULL, 1, NULL),
(163, 1, 6, '2', '8', 0, NULL, 1, NULL),
(164, 1, 6, '2', '9', 0, NULL, 1, NULL),
(165, 1, 6, '2', '10', 0, NULL, 1, NULL),
(166, 1, 6, '2', '11', 0, NULL, 1, NULL),
(167, 1, 6, '2', '12', 0, NULL, 1, NULL),
(168, 0, 6, '2', '0', 0, NULL, 1, 'other user approval project'),
(169, 1, 6, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(170, 1, 6, '3', '7', 0, NULL, 1, NULL),
(171, 1, 6, '3', '8', 0, NULL, 1, NULL),
(172, 1, 6, '3', '9', 0, NULL, 1, NULL),
(173, 1, 6, '3', '10', 0, NULL, 1, NULL),
(174, 1, 6, '3', '11', 0, NULL, 1, NULL),
(175, 1, 6, '3', '12', 0, NULL, 1, NULL),
(176, 0, 6, '3', '0', 0, NULL, 1, 'other user approval project'),
(177, 1, 6, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(178, 1, 6, '4', '7', 0, NULL, 1, NULL),
(179, 1, 6, '4', '8', 0, NULL, 1, NULL),
(180, 1, 6, '4', '9', 0, NULL, 1, NULL),
(181, 1, 6, '4', '10', 0, NULL, 1, NULL),
(182, 1, 6, '4', '11', 0, NULL, 1, NULL),
(183, 1, 6, '4', '12', 0, NULL, 1, NULL),
(184, 1, 6, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(185, 1, 7, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(186, 1, 7, '1', '7', 0, NULL, 1, '1sky@fronix.com.my'),
(187, 1, 7, '1', '8', 0, NULL, 1, '1christy@fronix.com.my'),
(188, 1, 7, '1', '9', 0, NULL, 1, '1harshad@fronix.com.my'),
(189, 1, 7, '1', '10', 0, NULL, 1, '1remya@fronix.com.my'),
(190, 1, 7, '1', '11', 0, NULL, 1, '1chithra@fronix.com.my'),
(191, 1, 7, '1', '12', 0, NULL, 1, '1syahiiroh@fronix.com.my'),
(192, 0, 7, '0', '0', 0, NULL, 0, 'user'),
(193, 1, 7, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(194, 1, 7, '8', '7', 0, NULL, 1, NULL),
(195, 1, 7, '8', '8', 0, NULL, 1, NULL),
(196, 1, 7, '8', '9', 0, NULL, 1, NULL),
(197, 1, 7, '8', '10', 0, NULL, 1, NULL),
(198, 1, 7, '8', '11', 0, NULL, 1, NULL),
(199, 1, 7, '8', '12', 0, NULL, 1, NULL),
(200, 0, 7, '8', '0', 0, NULL, 1, 'other user approval project'),
(201, 1, 7, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(202, 1, 7, '2', '7', 0, NULL, 1, NULL),
(203, 1, 7, '2', '8', 0, NULL, 1, NULL),
(204, 1, 7, '2', '9', 0, NULL, 1, NULL),
(205, 1, 7, '2', '10', 0, NULL, 1, NULL),
(206, 1, 7, '2', '11', 0, NULL, 1, NULL),
(207, 1, 7, '2', '12', 0, NULL, 1, NULL),
(208, 0, 7, '2', '0', 0, NULL, 1, 'other user approval project'),
(209, 1, 7, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(210, 1, 7, '3', '7', 0, NULL, 1, NULL),
(211, 1, 7, '3', '8', 0, NULL, 1, NULL),
(212, 1, 7, '3', '9', 0, NULL, 1, NULL),
(213, 1, 7, '3', '10', 0, NULL, 1, NULL),
(214, 1, 7, '3', '11', 0, NULL, 1, NULL),
(215, 1, 7, '3', '12', 0, NULL, 1, NULL),
(216, 0, 7, '3', '0', 0, NULL, 1, 'other user approval project'),
(217, 1, 7, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(218, 1, 7, '4', '7', 0, NULL, 1, NULL),
(219, 1, 7, '4', '8', 0, NULL, 1, NULL),
(220, 1, 7, '4', '9', 0, NULL, 1, NULL),
(221, 1, 7, '4', '10', 0, NULL, 1, NULL),
(222, 1, 7, '4', '11', 0, NULL, 1, NULL),
(223, 1, 7, '4', '12', 0, NULL, 1, NULL),
(224, 1, 7, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(225, 1, 8, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(226, 1, 8, '1', '7', 0, NULL, 1, '1sky@fronix.com.my'),
(227, 1, 8, '1', '8', 0, NULL, 1, '1christy@fronix.com.my'),
(228, 1, 8, '1', '9', 0, NULL, 1, '1harshad@fronix.com.my'),
(229, 1, 8, '1', '10', 0, NULL, 1, '1remya@fronix.com.my'),
(230, 1, 8, '1', '11', 0, NULL, 1, '1chithra@fronix.com.my'),
(231, 1, 8, '1', '12', 0, NULL, 1, '1syahiiroh@fronix.com.my'),
(232, 0, 8, '0', '0', 0, NULL, 0, 'user'),
(233, 1, 8, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(234, 1, 8, '8', '7', 0, NULL, 1, NULL),
(235, 1, 8, '8', '8', 0, NULL, 1, NULL),
(236, 1, 8, '8', '9', 0, NULL, 1, NULL),
(237, 1, 8, '8', '10', 0, NULL, 1, NULL),
(238, 1, 8, '8', '11', 0, NULL, 1, NULL),
(239, 1, 8, '8', '12', 0, NULL, 1, NULL),
(240, 0, 8, '8', '0', 0, NULL, 1, 'other user approval project'),
(241, 1, 8, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(242, 1, 8, '2', '7', 0, NULL, 1, NULL),
(243, 1, 8, '2', '8', 0, NULL, 1, NULL),
(244, 1, 8, '2', '9', 0, NULL, 1, NULL),
(245, 1, 8, '2', '10', 0, NULL, 1, NULL),
(246, 1, 8, '2', '11', 0, NULL, 1, NULL),
(247, 1, 8, '2', '12', 0, NULL, 1, NULL),
(248, 0, 8, '2', '0', 0, NULL, 1, 'other user approval project'),
(249, 1, 8, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(250, 1, 8, '3', '7', 0, NULL, 1, NULL),
(251, 1, 8, '3', '8', 0, NULL, 1, NULL),
(252, 1, 8, '3', '9', 0, NULL, 1, NULL),
(253, 1, 8, '3', '10', 0, NULL, 1, NULL),
(254, 1, 8, '3', '11', 0, NULL, 1, NULL),
(255, 1, 8, '3', '12', 0, NULL, 1, NULL),
(256, 0, 8, '3', '0', 0, NULL, 1, 'other user approval project'),
(257, 1, 8, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(258, 1, 8, '4', '7', 0, NULL, 1, NULL),
(259, 1, 8, '4', '8', 0, NULL, 1, NULL),
(260, 1, 8, '4', '9', 0, NULL, 1, NULL),
(261, 1, 8, '4', '10', 0, NULL, 1, NULL),
(262, 1, 8, '4', '11', 0, NULL, 1, NULL),
(263, 1, 8, '4', '12', 0, NULL, 1, NULL),
(264, 1, 8, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(265, 1, 9, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(266, 1, 9, '1', '7', 0, NULL, 1, '1sky@fronix.com.my'),
(267, 1, 9, '1', '8', 0, NULL, 1, '1christy@fronix.com.my'),
(268, 1, 9, '1', '9', 0, NULL, 1, '1harshad@fronix.com.my'),
(269, 1, 9, '1', '10', 0, NULL, 1, '1remya@fronix.com.my'),
(270, 1, 9, '1', '11', 0, NULL, 1, '1chithra@fronix.com.my'),
(271, 1, 9, '1', '12', 0, NULL, 1, '1syahiiroh@fronix.com.my'),
(272, 0, 9, '0', '0', 0, NULL, 0, 'user'),
(273, 1, 9, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(274, 1, 9, '8', '7', 0, NULL, 1, NULL),
(275, 1, 9, '8', '8', 0, NULL, 1, NULL),
(276, 1, 9, '8', '9', 0, NULL, 1, NULL),
(277, 1, 9, '8', '10', 0, NULL, 1, NULL),
(278, 1, 9, '8', '11', 0, NULL, 1, NULL),
(279, 1, 9, '8', '12', 0, NULL, 1, NULL),
(280, 0, 9, '8', '0', 0, NULL, 1, 'other user approval project'),
(281, 1, 9, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(282, 1, 9, '2', '7', 0, NULL, 1, NULL),
(283, 1, 9, '2', '8', 0, NULL, 1, NULL),
(284, 1, 9, '2', '9', 0, NULL, 1, NULL),
(285, 1, 9, '2', '10', 0, NULL, 1, NULL),
(286, 1, 9, '2', '11', 0, NULL, 1, NULL),
(287, 1, 9, '2', '12', 0, NULL, 1, NULL),
(288, 0, 9, '2', '0', 0, NULL, 1, 'other user approval project'),
(289, 1, 9, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(290, 1, 9, '3', '7', 0, NULL, 1, NULL),
(291, 1, 9, '3', '8', 0, NULL, 1, NULL),
(292, 1, 9, '3', '9', 0, NULL, 1, NULL),
(293, 1, 9, '3', '10', 0, NULL, 1, NULL),
(294, 1, 9, '3', '11', 0, NULL, 1, NULL),
(295, 1, 9, '3', '12', 0, NULL, 1, NULL),
(296, 0, 9, '3', '0', 0, NULL, 1, 'other user approval project'),
(297, 1, 9, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(298, 1, 9, '4', '7', 0, NULL, 1, NULL),
(299, 1, 9, '4', '8', 0, NULL, 1, NULL),
(300, 1, 9, '4', '9', 0, NULL, 1, NULL),
(301, 1, 9, '4', '10', 0, NULL, 1, NULL),
(302, 1, 9, '4', '11', 0, NULL, 1, NULL),
(303, 1, 9, '4', '12', 0, NULL, 1, NULL),
(304, 1, 9, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(305, 1, 10, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(306, 1, 10, '1', '7', 0, NULL, 1, '1sky@fronix.com.my'),
(307, 1, 10, '1', '8', 0, NULL, 1, '1christy@fronix.com.my'),
(308, 1, 10, '1', '9', 0, NULL, 1, '1harshad@fronix.com.my'),
(309, 1, 10, '1', '10', 0, NULL, 1, '1remya@fronix.com.my'),
(310, 1, 10, '1', '11', 0, NULL, 1, '1chithra@fronix.com.my'),
(311, 1, 10, '1', '12', 0, NULL, 1, '1syahiiroh@fronix.com.my'),
(312, 0, 10, '0', '0', 0, NULL, 0, 'user'),
(313, 1, 10, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(314, 1, 10, '8', '7', 0, NULL, 1, NULL),
(315, 1, 10, '8', '8', 0, NULL, 1, NULL),
(316, 1, 10, '8', '9', 0, NULL, 1, NULL),
(317, 1, 10, '8', '10', 0, NULL, 1, NULL),
(318, 1, 10, '8', '11', 0, NULL, 1, NULL),
(319, 1, 10, '8', '12', 0, NULL, 1, NULL),
(320, 0, 10, '8', '0', 0, NULL, 1, 'other user approval project'),
(321, 1, 10, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(322, 1, 10, '2', '7', 0, NULL, 1, NULL),
(323, 1, 10, '2', '8', 0, NULL, 1, NULL),
(324, 1, 10, '2', '9', 0, NULL, 1, NULL),
(325, 1, 10, '2', '10', 0, NULL, 1, NULL),
(326, 1, 10, '2', '11', 0, NULL, 1, NULL),
(327, 1, 10, '2', '12', 0, NULL, 1, NULL),
(328, 0, 10, '2', '0', 0, NULL, 1, 'other user approval project'),
(329, 1, 10, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(330, 1, 10, '3', '7', 0, NULL, 1, NULL),
(331, 1, 10, '3', '8', 0, NULL, 1, NULL),
(332, 1, 10, '3', '9', 0, NULL, 1, NULL),
(333, 1, 10, '3', '10', 0, NULL, 1, NULL),
(334, 1, 10, '3', '11', 0, NULL, 1, NULL),
(335, 1, 10, '3', '12', 0, NULL, 1, NULL),
(336, 0, 10, '3', '0', 0, NULL, 1, 'other user approval project'),
(337, 1, 10, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(338, 1, 10, '4', '7', 0, NULL, 1, NULL),
(339, 1, 10, '4', '8', 0, NULL, 1, NULL),
(340, 1, 10, '4', '9', 0, NULL, 1, NULL),
(341, 1, 10, '4', '10', 0, NULL, 1, NULL),
(342, 1, 10, '4', '11', 0, NULL, 1, NULL),
(343, 1, 10, '4', '12', 0, NULL, 1, NULL),
(344, 1, 10, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(345, 1, 11, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(346, 1, 11, '1', '7', 0, NULL, 1, '1sky@fronix.com.my'),
(347, 1, 11, '1', '8', 0, NULL, 1, '1christy@fronix.com.my'),
(348, 1, 11, '1', '9', 0, NULL, 1, '1harshad@fronix.com.my'),
(349, 1, 11, '1', '10', 0, NULL, 1, '1remya@fronix.com.my'),
(350, 1, 11, '1', '11', 0, NULL, 1, '1chithra@fronix.com.my'),
(351, 1, 11, '1', '12', 0, NULL, 1, '1syahiiroh@fronix.com.my'),
(352, 1, 11, '1', '', 0, NULL, 1, 'other role'),
(353, 1, 11, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(354, 1, 11, '8', '7', 0, NULL, 1, NULL),
(355, 1, 11, '8', '8', 0, NULL, 1, NULL),
(356, 1, 11, '8', '9', 0, NULL, 1, NULL),
(357, 1, 11, '8', '10', 0, NULL, 1, NULL),
(358, 1, 11, '8', '11', 0, NULL, 1, NULL),
(359, 1, 11, '8', '12', 0, NULL, 1, NULL),
(360, 0, 11, '8', '0', 0, NULL, 1, 'other user approval project'),
(361, 1, 11, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(362, 1, 11, '2', '7', 0, NULL, 1, NULL),
(363, 1, 11, '2', '8', 0, NULL, 1, NULL),
(364, 1, 11, '2', '9', 0, NULL, 1, NULL),
(365, 1, 11, '2', '10', 0, NULL, 1, NULL),
(366, 1, 11, '2', '11', 0, NULL, 1, NULL),
(367, 1, 11, '2', '12', 0, NULL, 1, NULL),
(368, 0, 11, '2', '0', 0, NULL, 1, 'other user approval project'),
(369, 1, 11, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(370, 1, 11, '3', '7', 0, NULL, 1, NULL),
(371, 1, 11, '3', '8', 0, NULL, 1, NULL),
(372, 1, 11, '3', '9', 0, NULL, 1, NULL),
(373, 1, 11, '3', '10', 0, NULL, 1, NULL),
(374, 1, 11, '3', '11', 0, NULL, 1, NULL),
(375, 1, 11, '3', '12', 0, NULL, 1, NULL),
(376, 0, 11, '3', '0', 0, NULL, 1, 'other user approval project'),
(377, 1, 11, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(378, 1, 11, '4', '7', 0, NULL, 1, NULL),
(379, 1, 11, '4', '8', 0, NULL, 1, NULL),
(380, 1, 11, '4', '9', 0, NULL, 1, NULL),
(381, 1, 11, '4', '10', 0, NULL, 1, NULL),
(382, 1, 11, '4', '11', 0, NULL, 1, NULL),
(383, 1, 11, '4', '12', 0, NULL, 1, NULL),
(384, 1, 11, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(385, 1, 12, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(386, 1, 12, '1', '7', 0, NULL, 1, '1sky@fronix.com.my'),
(387, 1, 12, '1', '8', 0, NULL, 1, '1christy@fronix.com.my'),
(388, 1, 12, '1', '9', 0, NULL, 1, '1harshad@fronix.com.my'),
(389, 1, 12, '1', '10', 0, NULL, 1, '1remya@fronix.com.my'),
(390, 1, 12, '1', '11', 0, NULL, 1, '1chithra@fronix.com.my'),
(391, 1, 12, '1', '12', 0, NULL, 1, '1syahiiroh@fronix.com.my'),
(392, 0, 12, '0', '0', 0, NULL, 0, 'user'),
(393, 1, 12, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(394, 1, 12, '8', '7', 0, NULL, 1, NULL),
(395, 1, 12, '8', '8', 0, NULL, 1, NULL),
(396, 1, 12, '8', '9', 0, NULL, 1, NULL),
(397, 1, 12, '8', '10', 0, NULL, 1, NULL),
(398, 1, 12, '8', '11', 0, NULL, 1, NULL),
(399, 1, 12, '8', '12', 0, NULL, 1, NULL),
(400, 0, 12, '8', '0', 0, NULL, 1, 'other user approval project'),
(401, 1, 12, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(402, 1, 12, '2', '7', 0, NULL, 1, NULL),
(403, 1, 12, '2', '8', 0, NULL, 1, NULL),
(404, 1, 12, '2', '9', 0, NULL, 1, NULL),
(405, 1, 12, '2', '10', 0, NULL, 1, NULL),
(406, 1, 12, '2', '11', 0, NULL, 1, NULL),
(407, 1, 12, '2', '12', 0, NULL, 1, NULL),
(408, 0, 12, '2', '0', 0, NULL, 1, 'other user approval project'),
(409, 1, 12, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(410, 1, 12, '3', '7', 0, NULL, 1, NULL),
(411, 1, 12, '3', '8', 0, NULL, 1, NULL),
(412, 1, 12, '3', '9', 0, NULL, 1, NULL),
(413, 1, 12, '3', '10', 0, NULL, 1, NULL),
(414, 1, 12, '3', '11', 0, NULL, 1, NULL),
(415, 1, 12, '3', '12', 0, NULL, 1, NULL),
(416, 0, 12, '3', '0', 0, NULL, 1, 'other user approval project'),
(417, 1, 12, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(418, 1, 12, '4', '7', 0, NULL, 1, NULL),
(419, 1, 12, '4', '8', 0, NULL, 1, NULL),
(420, 1, 12, '4', '9', 0, NULL, 1, NULL),
(421, 1, 12, '4', '10', 0, NULL, 1, NULL),
(422, 1, 12, '4', '11', 0, NULL, 1, NULL),
(423, 1, 12, '4', '12', 0, NULL, 1, NULL),
(424, 1, 12, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(425, 1, 13, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(426, 1, 13, '1', '7', 0, NULL, 1, '1sky@fronix.com.my'),
(427, 1, 13, '1', '8', 0, NULL, 1, '1christy@fronix.com.my'),
(428, 1, 13, '1', '9', 0, NULL, 1, '1harshad@fronix.com.my'),
(429, 1, 13, '1', '10', 0, NULL, 1, '1remya@fronix.com.my'),
(430, 1, 13, '1', '11', 0, NULL, 1, '1chithra@fronix.com.my'),
(431, 1, 13, '1', '12', 0, NULL, 1, '1syahiiroh@fronix.com.my'),
(432, 0, 13, '0', '0', 0, NULL, 0, 'user'),
(433, 1, 13, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(434, 1, 13, '8', '7', 0, NULL, 1, NULL),
(435, 1, 13, '8', '8', 0, NULL, 1, NULL),
(436, 1, 13, '8', '9', 0, NULL, 1, NULL),
(437, 1, 13, '8', '10', 0, NULL, 1, NULL),
(438, 1, 13, '8', '11', 0, NULL, 1, NULL),
(439, 1, 13, '8', '12', 0, NULL, 1, NULL),
(440, 0, 13, '8', '0', 0, NULL, 1, 'other user approval project'),
(441, 1, 13, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(442, 1, 13, '2', '7', 0, NULL, 1, NULL),
(443, 1, 13, '2', '8', 0, NULL, 1, NULL),
(444, 1, 13, '2', '9', 0, NULL, 1, NULL),
(445, 1, 13, '2', '10', 0, NULL, 1, NULL),
(446, 1, 13, '2', '11', 0, NULL, 1, NULL),
(447, 1, 13, '2', '12', 0, NULL, 1, NULL),
(448, 0, 13, '2', '0', 0, NULL, 1, 'other user approval project'),
(449, 1, 13, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(450, 1, 13, '3', '7', 0, NULL, 1, NULL),
(451, 1, 13, '3', '8', 0, NULL, 1, NULL),
(452, 1, 13, '3', '9', 0, NULL, 1, NULL),
(453, 1, 13, '3', '10', 0, NULL, 1, NULL),
(454, 1, 13, '3', '11', 0, NULL, 1, NULL),
(455, 1, 13, '3', '12', 0, NULL, 1, NULL),
(456, 0, 13, '3', '0', 0, NULL, 1, 'other user approval project'),
(457, 1, 13, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(458, 1, 13, '4', '7', 0, NULL, 1, NULL),
(459, 1, 13, '4', '8', 0, NULL, 1, NULL),
(460, 1, 13, '4', '9', 0, NULL, 1, NULL),
(461, 1, 13, '4', '10', 0, NULL, 1, NULL),
(462, 1, 13, '4', '11', 0, NULL, 1, NULL),
(463, 1, 13, '4', '12', 0, NULL, 1, NULL),
(464, 1, 13, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(465, 1, 14, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(466, 1, 14, '1', '7', 0, NULL, 1, '1sky@fronix.com.my'),
(467, 1, 14, '1', '8', 0, NULL, 1, '1christy@fronix.com.my'),
(468, 1, 14, '1', '9', 0, NULL, 1, '1harshad@fronix.com.my'),
(469, 1, 14, '1', '10', 0, NULL, 1, '1remya@fronix.com.my'),
(470, 1, 14, '1', '11', 0, NULL, 1, '1chithra@fronix.com.my'),
(471, 1, 14, '1', '12', 0, NULL, 1, '1syahiiroh@fronix.com.my'),
(472, 0, 14, '0', '0', 0, NULL, 0, 'user'),
(473, 1, 14, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(474, 1, 14, '8', '7', 0, NULL, 1, NULL),
(475, 1, 14, '8', '8', 0, NULL, 1, NULL),
(476, 1, 14, '8', '9', 0, NULL, 1, NULL),
(477, 1, 14, '8', '10', 0, NULL, 1, NULL),
(478, 1, 14, '8', '11', 0, NULL, 1, NULL),
(479, 1, 14, '8', '12', 0, NULL, 1, NULL),
(480, 0, 14, '8', '0', 0, NULL, 1, 'other user approval project'),
(481, 1, 14, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(482, 1, 14, '2', '7', 0, NULL, 1, NULL),
(483, 1, 14, '2', '8', 0, NULL, 1, NULL),
(484, 1, 14, '2', '9', 0, NULL, 1, NULL),
(485, 1, 14, '2', '10', 0, NULL, 1, NULL),
(486, 1, 14, '2', '11', 0, NULL, 1, NULL),
(487, 1, 14, '2', '12', 0, NULL, 1, NULL),
(488, 0, 14, '2', '0', 0, NULL, 1, 'other user approval project'),
(489, 1, 14, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(490, 1, 14, '3', '7', 0, NULL, 1, NULL),
(491, 1, 14, '3', '8', 0, NULL, 1, NULL),
(492, 1, 14, '3', '9', 0, NULL, 1, NULL),
(493, 1, 14, '3', '10', 0, NULL, 1, NULL),
(494, 1, 14, '3', '11', 0, NULL, 1, NULL),
(495, 1, 14, '3', '12', 0, NULL, 1, NULL),
(496, 0, 14, '3', '0', 0, NULL, 1, 'other user approval project'),
(497, 1, 14, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(498, 1, 14, '4', '7', 0, NULL, 1, NULL),
(499, 1, 14, '4', '8', 0, NULL, 1, NULL),
(500, 1, 14, '4', '9', 0, NULL, 1, NULL),
(501, 1, 14, '4', '10', 0, NULL, 1, NULL),
(502, 1, 14, '4', '11', 0, NULL, 1, NULL),
(503, 1, 14, '4', '12', 0, NULL, 1, NULL),
(504, 1, 14, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(505, 1, 15, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(506, 1, 15, '1', '7', 0, NULL, 1, '1sky@fronix.com.my'),
(507, 1, 15, '1', '8', 0, NULL, 1, '1christy@fronix.com.my'),
(508, 1, 15, '1', '9', 0, NULL, 1, '1harshad@fronix.com.my'),
(509, 1, 15, '1', '10', 0, NULL, 1, '1remya@fronix.com.my'),
(510, 1, 15, '1', '11', 0, NULL, 1, '1chithra@fronix.com.my'),
(511, 1, 15, '1', '12', 0, NULL, 1, '1syahiiroh@fronix.com.my'),
(512, 0, 15, '0', '0', 0, NULL, 0, 'user'),
(513, 1, 15, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(514, 1, 15, '8', '7', 0, NULL, 1, NULL),
(515, 1, 15, '8', '8', 0, NULL, 1, NULL),
(516, 1, 15, '8', '9', 0, NULL, 1, NULL),
(517, 1, 15, '8', '10', 0, NULL, 1, NULL),
(518, 1, 15, '8', '11', 0, NULL, 1, NULL),
(519, 1, 15, '8', '12', 0, NULL, 1, NULL),
(520, 0, 15, '8', '0', 0, NULL, 1, 'other user approval project'),
(521, 1, 15, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(522, 1, 15, '2', '7', 0, NULL, 1, NULL),
(523, 1, 15, '2', '8', 0, NULL, 1, NULL),
(524, 1, 15, '2', '9', 0, NULL, 1, NULL),
(525, 1, 15, '2', '10', 0, NULL, 1, NULL),
(526, 1, 15, '2', '11', 0, NULL, 1, NULL),
(527, 1, 15, '2', '12', 0, NULL, 1, NULL),
(528, 0, 15, '2', '0', 0, NULL, 1, 'other user approval project'),
(529, 1, 15, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(530, 1, 15, '3', '7', 0, NULL, 1, NULL),
(531, 1, 15, '3', '8', 0, NULL, 1, NULL),
(532, 1, 15, '3', '9', 0, NULL, 1, NULL),
(533, 1, 15, '3', '10', 0, NULL, 1, NULL),
(534, 1, 15, '3', '11', 0, NULL, 1, NULL),
(535, 1, 15, '3', '12', 0, NULL, 1, NULL),
(536, 0, 15, '3', '0', 0, NULL, 1, 'other user approval project'),
(537, 1, 15, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(538, 1, 15, '4', '7', 0, NULL, 1, NULL),
(539, 1, 15, '4', '8', 0, NULL, 1, NULL),
(540, 1, 15, '4', '9', 0, NULL, 1, NULL),
(541, 1, 15, '4', '10', 0, NULL, 1, NULL),
(542, 1, 15, '4', '11', 0, NULL, 1, NULL),
(543, 1, 15, '4', '12', 0, NULL, 1, NULL),
(544, 1, 15, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(545, 1, 16, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(546, 1, 16, '1', '7', 0, NULL, 1, '1sky@fronix.com.my'),
(547, 1, 16, '1', '8', 0, NULL, 1, '1christy@fronix.com.my'),
(548, 1, 16, '1', '9', 0, NULL, 1, '1harshad@fronix.com.my'),
(549, 1, 16, '1', '10', 0, NULL, 1, '1remya@fronix.com.my'),
(550, 1, 16, '1', '11', 0, NULL, 1, '1chithra@fronix.com.my'),
(551, 1, 16, '1', '12', 0, NULL, 1, '1syahiiroh@fronix.com.my'),
(552, 0, 16, '0', '0', 0, NULL, 0, 'user'),
(553, 1, 16, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(554, 1, 16, '8', '7', 0, NULL, 1, NULL),
(555, 1, 16, '8', '8', 0, NULL, 1, NULL),
(556, 1, 16, '8', '9', 0, NULL, 1, NULL),
(557, 1, 16, '8', '10', 0, NULL, 1, NULL),
(558, 1, 16, '8', '11', 0, NULL, 1, NULL),
(559, 1, 16, '8', '12', 0, NULL, 1, NULL),
(560, 0, 16, '8', '0', 0, NULL, 1, 'other user approval project'),
(561, 1, 16, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(562, 1, 16, '2', '7', 0, NULL, 1, NULL),
(563, 1, 16, '2', '8', 0, NULL, 1, NULL),
(564, 1, 16, '2', '9', 0, NULL, 1, NULL),
(565, 1, 16, '2', '10', 0, NULL, 1, NULL),
(566, 1, 16, '2', '11', 0, NULL, 1, NULL),
(567, 1, 16, '2', '12', 0, NULL, 1, NULL),
(568, 0, 16, '2', '0', 0, NULL, 1, 'other user approval project'),
(569, 1, 16, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(570, 1, 16, '3', '7', 0, NULL, 1, NULL),
(571, 1, 16, '3', '8', 0, NULL, 1, NULL),
(572, 1, 16, '3', '9', 0, NULL, 1, NULL),
(573, 1, 16, '3', '10', 0, NULL, 1, NULL),
(574, 1, 16, '3', '11', 0, NULL, 1, NULL),
(575, 1, 16, '3', '12', 0, NULL, 1, NULL),
(576, 0, 16, '3', '0', 0, NULL, 1, 'other user approval project'),
(577, 1, 16, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(578, 1, 16, '4', '7', 0, NULL, 1, NULL),
(579, 1, 16, '4', '8', 0, NULL, 1, NULL),
(580, 1, 16, '4', '9', 0, NULL, 1, NULL),
(581, 1, 16, '4', '10', 0, NULL, 1, NULL),
(582, 1, 16, '4', '11', 0, NULL, 1, NULL),
(583, 1, 16, '4', '12', 0, NULL, 1, NULL),
(584, 1, 16, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(585, 1, 17, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(586, 1, 17, '1', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(587, 1, 17, '1', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(588, 1, 17, '1', '9', 0, NULL, 1, 'harshad@fronix.com.my'),
(589, 1, 17, '1', '10', 0, NULL, 1, 'remya@fronix.com.my'),
(590, 1, 17, '1', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(591, 1, 17, '1', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(592, 0, 17, '0', '0', 0, NULL, 0, 'user'),
(593, 1, 17, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(594, 1, 17, '8', '7', 0, NULL, 1, NULL),
(595, 1, 17, '8', '8', 0, NULL, 1, NULL),
(596, 1, 17, '8', '9', 0, NULL, 1, NULL),
(597, 1, 17, '8', '10', 0, NULL, 1, NULL),
(598, 1, 17, '8', '11', 0, NULL, 1, NULL),
(599, 1, 17, '8', '12', 0, NULL, 1, NULL),
(600, 0, 17, '8', '0', 0, NULL, 1, 'other user approval project'),
(601, 1, 17, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(602, 1, 17, '2', '7', 0, NULL, 1, NULL),
(603, 1, 17, '2', '8', 0, NULL, 1, NULL),
(604, 1, 17, '2', '9', 0, NULL, 1, NULL),
(605, 1, 17, '2', '10', 0, NULL, 1, NULL),
(606, 1, 17, '2', '11', 0, NULL, 1, NULL),
(607, 1, 17, '2', '12', 0, NULL, 1, NULL),
(608, 0, 17, '2', '0', 0, NULL, 1, 'other user approval project'),
(609, 1, 17, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(610, 1, 17, '3', '7', 0, NULL, 1, NULL),
(611, 1, 17, '3', '8', 0, NULL, 1, NULL),
(612, 1, 17, '3', '9', 0, NULL, 1, NULL),
(613, 1, 17, '3', '10', 0, NULL, 1, NULL),
(614, 1, 17, '3', '11', 0, NULL, 1, NULL),
(615, 1, 17, '3', '12', 0, NULL, 1, NULL),
(616, 0, 17, '3', '0', 0, NULL, 1, 'other user approval project'),
(617, 1, 17, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(618, 1, 17, '4', '7', 0, NULL, 1, NULL),
(619, 1, 17, '4', '8', 0, NULL, 1, NULL),
(620, 1, 17, '4', '9', 0, NULL, 1, NULL),
(621, 1, 17, '4', '10', 0, NULL, 1, NULL),
(622, 1, 17, '4', '11', 0, NULL, 1, NULL),
(623, 1, 17, '4', '12', 0, NULL, 1, NULL),
(624, 1, 17, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(625, 1, 18, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(626, 1, 18, '1', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(627, 1, 18, '1', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(628, 1, 18, '1', '9', 0, NULL, 1, 'harshad@fronix.com.my'),
(629, 1, 18, '1', '10', 0, NULL, 1, 'remya@fronix.com.my'),
(630, 1, 18, '1', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(631, 1, 18, '1', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(632, 0, 18, '0', '0', 0, NULL, 0, 'user'),
(633, 1, 18, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(634, 1, 18, '8', '7', 0, NULL, 1, NULL),
(635, 1, 18, '8', '8', 0, NULL, 1, NULL),
(636, 1, 18, '8', '9', 0, NULL, 1, NULL),
(637, 1, 18, '8', '10', 0, NULL, 1, NULL),
(638, 1, 18, '8', '11', 0, NULL, 1, NULL),
(639, 1, 18, '8', '12', 0, NULL, 1, NULL),
(640, 0, 18, '8', '0', 0, NULL, 1, 'other user approval project'),
(641, 1, 18, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(642, 1, 18, '2', '7', 0, NULL, 1, NULL),
(643, 1, 18, '2', '8', 0, NULL, 1, NULL),
(644, 1, 18, '2', '9', 0, NULL, 1, NULL),
(645, 1, 18, '2', '10', 0, NULL, 1, NULL),
(646, 1, 18, '2', '11', 0, NULL, 1, NULL),
(647, 1, 18, '2', '12', 0, NULL, 1, NULL),
(648, 0, 18, '2', '0', 0, NULL, 1, 'other user approval project'),
(649, 1, 18, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(650, 1, 18, '3', '7', 0, NULL, 1, NULL),
(651, 1, 18, '3', '8', 0, NULL, 1, NULL),
(652, 1, 18, '3', '9', 0, NULL, 1, NULL),
(653, 1, 18, '3', '10', 0, NULL, 1, NULL),
(654, 1, 18, '3', '11', 0, NULL, 1, NULL),
(655, 1, 18, '3', '12', 0, NULL, 1, NULL),
(656, 0, 18, '3', '0', 0, NULL, 1, 'other user approval project'),
(657, 1, 18, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(658, 1, 18, '4', '7', 0, NULL, 1, NULL),
(659, 1, 18, '4', '8', 0, NULL, 1, NULL),
(660, 1, 18, '4', '9', 0, NULL, 1, NULL),
(661, 1, 18, '4', '10', 0, NULL, 1, NULL),
(662, 1, 18, '4', '11', 0, NULL, 1, NULL),
(663, 1, 18, '4', '12', 0, NULL, 1, NULL),
(664, 1, 18, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(673, 1, 20, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(674, 1, 20, '1', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(675, 1, 20, '1', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(676, 1, 20, '1', '9', 0, NULL, 1, 'harshad@fronix.com.my'),
(677, 1, 20, '1', '10', 0, NULL, 1, 'remya@fronix.com.my'),
(678, 1, 20, '1', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(679, 1, 20, '1', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(680, 0, 20, '0', '0', 0, NULL, 0, 'user'),
(681, 1, 21, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(682, 1, 21, '1', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(683, 1, 21, '1', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(684, 1, 21, '1', '9', 0, NULL, 1, 'harshad@fronix.com.my'),
(685, 1, 21, '1', '10', 0, NULL, 1, 'remya@fronix.com.my'),
(686, 1, 21, '1', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(687, 1, 21, '1', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(688, 0, 21, '0', '0', 0, NULL, 0, 'user'),
(697, 1, 23, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(698, 1, 23, '1', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(699, 1, 23, '1', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(700, 1, 23, '1', '9', 0, NULL, 1, 'harshad@fronix.com.my'),
(701, 1, 23, '1', '10', 0, NULL, 1, 'remya@fronix.com.my'),
(702, 1, 23, '1', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(703, 1, 23, '1', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(704, 0, 23, '0', '0', 0, NULL, 0, 'user'),
(705, 1, 24, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(706, 1, 24, '1', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(707, 1, 24, '1', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(708, 1, 24, '1', '9', 0, NULL, 1, 'harshad@fronix.com.my'),
(709, 1, 24, '1', '10', 0, NULL, 1, 'remya@fronix.com.my'),
(710, 1, 24, '1', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(711, 1, 24, '1', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(712, 0, 24, '0', '0', 0, NULL, 0, 'user'),
(713, 1, 25, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(714, 1, 25, '1', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(715, 1, 25, '1', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(716, 1, 25, '1', '9', 0, NULL, 1, 'harshad@fronix.com.my'),
(717, 1, 25, '1', '10', 0, NULL, 1, 'remya@fronix.com.my'),
(718, 1, 25, '1', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(719, 1, 25, '1', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(720, 0, 25, '0', '0', 0, NULL, 0, 'user'),
(753, 1, 20, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(754, 1, 20, '8', '7', 0, NULL, 1, NULL),
(755, 1, 20, '8', '8', 0, NULL, 1, NULL),
(756, 1, 20, '8', '9', 0, NULL, 1, NULL),
(757, 1, 20, '8', '10', 0, NULL, 1, NULL),
(758, 1, 20, '8', '11', 0, NULL, 1, NULL),
(759, 1, 20, '8', '12', 0, NULL, 1, NULL),
(760, 0, 20, '8', '0', 0, NULL, 1, 'other user approval project'),
(761, 1, 20, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(762, 1, 20, '2', '7', 0, NULL, 1, NULL),
(763, 1, 20, '2', '8', 0, NULL, 1, NULL),
(764, 1, 20, '2', '9', 0, NULL, 1, NULL),
(765, 1, 20, '2', '10', 0, NULL, 1, NULL),
(766, 1, 20, '2', '11', 0, NULL, 1, NULL),
(767, 1, 20, '2', '12', 0, NULL, 1, NULL),
(768, 0, 20, '2', '0', 0, NULL, 1, 'other user approval project'),
(769, 1, 20, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(770, 1, 20, '3', '7', 0, NULL, 1, NULL),
(771, 1, 20, '3', '8', 0, NULL, 1, NULL),
(772, 1, 20, '3', '9', 0, NULL, 1, NULL),
(773, 1, 20, '3', '10', 0, NULL, 1, NULL),
(774, 1, 20, '3', '11', 0, NULL, 1, NULL),
(775, 1, 20, '3', '12', 0, NULL, 1, NULL),
(776, 0, 20, '3', '0', 0, NULL, 1, 'other user approval project'),
(777, 1, 20, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(778, 1, 20, '4', '7', 0, NULL, 1, NULL),
(779, 1, 20, '4', '8', 0, NULL, 1, NULL),
(780, 1, 20, '4', '9', 0, NULL, 1, NULL),
(781, 1, 20, '4', '10', 0, NULL, 1, NULL),
(782, 1, 20, '4', '11', 0, NULL, 1, NULL),
(783, 1, 20, '4', '12', 0, NULL, 1, NULL),
(784, 1, 20, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(785, 1, 21, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(786, 1, 21, '8', '7', 0, NULL, 1, NULL),
(787, 1, 21, '8', '8', 0, NULL, 1, NULL),
(788, 1, 21, '8', '9', 0, NULL, 1, NULL),
(789, 1, 21, '8', '10', 0, NULL, 1, NULL),
(790, 1, 21, '8', '11', 0, NULL, 1, NULL),
(791, 1, 21, '8', '12', 0, NULL, 1, NULL),
(792, 0, 21, '8', '0', 0, NULL, 1, 'other user approval project'),
(793, 1, 21, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(794, 1, 21, '2', '7', 0, NULL, 1, NULL),
(795, 1, 21, '2', '8', 0, NULL, 1, NULL),
(796, 1, 21, '2', '9', 0, NULL, 1, NULL),
(797, 1, 21, '2', '10', 0, NULL, 1, NULL),
(798, 1, 21, '2', '11', 0, NULL, 1, NULL),
(799, 1, 21, '2', '12', 0, NULL, 1, NULL),
(800, 0, 21, '2', '0', 0, NULL, 1, 'other user approval project'),
(801, 1, 21, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(802, 1, 21, '3', '7', 0, NULL, 1, NULL),
(803, 1, 21, '3', '8', 0, NULL, 1, NULL),
(804, 1, 21, '3', '9', 0, NULL, 1, NULL),
(805, 1, 21, '3', '10', 0, NULL, 1, NULL),
(806, 1, 21, '3', '11', 0, NULL, 1, NULL),
(807, 1, 21, '3', '12', 0, NULL, 1, NULL),
(808, 0, 21, '3', '0', 0, NULL, 1, 'other user approval project'),
(809, 1, 21, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(810, 1, 21, '4', '7', 0, NULL, 1, NULL),
(811, 1, 21, '4', '8', 0, NULL, 1, NULL),
(812, 1, 21, '4', '9', 0, NULL, 1, NULL),
(813, 1, 21, '4', '10', 0, NULL, 1, NULL),
(814, 1, 21, '4', '11', 0, NULL, 1, NULL),
(815, 1, 21, '4', '12', 0, NULL, 1, NULL),
(816, 1, 21, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(817, 1, 23, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(818, 1, 23, '8', '7', 0, NULL, 1, NULL),
(819, 1, 23, '8', '8', 0, NULL, 1, NULL),
(820, 1, 23, '8', '9', 0, NULL, 1, NULL),
(821, 1, 23, '8', '10', 0, NULL, 1, NULL),
(822, 1, 23, '8', '11', 0, NULL, 1, NULL),
(823, 1, 23, '8', '12', 0, NULL, 1, NULL),
(824, 0, 23, '8', '0', 0, NULL, 1, 'other user approval project'),
(825, 1, 23, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(826, 1, 23, '2', '7', 0, NULL, 1, NULL),
(827, 1, 23, '2', '8', 0, NULL, 1, NULL),
(828, 1, 23, '2', '9', 0, NULL, 1, NULL),
(829, 1, 23, '2', '10', 0, NULL, 1, NULL),
(830, 1, 23, '2', '11', 0, NULL, 1, NULL),
(831, 1, 23, '2', '12', 0, NULL, 1, NULL),
(832, 0, 23, '2', '0', 0, NULL, 1, 'other user approval project'),
(833, 1, 23, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(834, 1, 23, '3', '7', 0, NULL, 1, NULL),
(835, 1, 23, '3', '8', 0, NULL, 1, NULL),
(836, 1, 23, '3', '9', 0, NULL, 1, NULL),
(837, 1, 23, '3', '10', 0, NULL, 1, NULL),
(838, 1, 23, '3', '11', 0, NULL, 1, NULL),
(839, 1, 23, '3', '12', 0, NULL, 1, NULL),
(840, 0, 23, '3', '0', 0, NULL, 1, 'other user approval project'),
(841, 1, 23, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(842, 1, 23, '4', '7', 0, NULL, 1, NULL),
(843, 1, 23, '4', '8', 0, NULL, 1, NULL),
(844, 1, 23, '4', '9', 0, NULL, 1, NULL),
(845, 1, 23, '4', '10', 0, NULL, 1, NULL),
(846, 1, 23, '4', '11', 0, NULL, 1, NULL),
(847, 1, 23, '4', '12', 0, NULL, 1, NULL),
(848, 1, 23, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(849, 1, 24, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(850, 1, 24, '8', '7', 0, NULL, 1, NULL),
(851, 1, 24, '8', '8', 0, NULL, 1, NULL),
(852, 1, 24, '8', '9', 0, NULL, 1, NULL),
(853, 1, 24, '8', '10', 0, NULL, 1, NULL),
(854, 1, 24, '8', '11', 0, NULL, 1, NULL),
(855, 1, 24, '8', '12', 0, NULL, 1, NULL),
(856, 0, 24, '8', '0', 0, NULL, 1, 'other user approval project'),
(857, 1, 24, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(858, 1, 24, '2', '7', 0, NULL, 1, NULL),
(859, 1, 24, '2', '8', 0, NULL, 1, NULL),
(860, 1, 24, '2', '9', 0, NULL, 1, NULL),
(861, 1, 24, '2', '10', 0, NULL, 1, NULL),
(862, 1, 24, '2', '11', 0, NULL, 1, NULL),
(863, 1, 24, '2', '12', 0, NULL, 1, NULL),
(864, 0, 24, '2', '0', 0, NULL, 1, 'other user approval project'),
(865, 1, 24, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(866, 1, 24, '3', '7', 0, NULL, 1, NULL),
(867, 1, 24, '3', '8', 0, NULL, 1, NULL),
(868, 1, 24, '3', '9', 0, NULL, 1, NULL),
(869, 1, 24, '3', '10', 0, NULL, 1, NULL),
(870, 1, 24, '3', '11', 0, NULL, 1, NULL),
(871, 1, 24, '3', '12', 0, NULL, 1, NULL),
(872, 0, 24, '3', '0', 0, NULL, 1, 'other user approval project'),
(873, 1, 24, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(874, 1, 24, '4', '7', 0, NULL, 1, NULL),
(875, 1, 24, '4', '8', 0, NULL, 1, NULL),
(876, 1, 24, '4', '9', 0, NULL, 1, NULL),
(877, 1, 24, '4', '10', 0, NULL, 1, NULL),
(878, 1, 24, '4', '11', 0, NULL, 1, NULL),
(879, 1, 24, '4', '12', 0, NULL, 1, NULL),
(880, 1, 24, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(881, 1, 25, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(882, 1, 25, '8', '7', 0, NULL, 1, NULL),
(883, 1, 25, '8', '8', 0, NULL, 1, NULL),
(884, 1, 25, '8', '9', 0, NULL, 1, NULL),
(885, 1, 25, '8', '10', 0, NULL, 1, NULL),
(886, 1, 25, '8', '11', 0, NULL, 1, NULL),
(887, 1, 25, '8', '12', 0, NULL, 1, NULL),
(888, 0, 25, '8', '0', 0, NULL, 1, 'other user approval project'),
(889, 1, 25, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(890, 1, 25, '2', '7', 0, NULL, 1, NULL),
(891, 1, 25, '2', '8', 0, NULL, 1, NULL),
(892, 1, 25, '2', '9', 0, NULL, 1, NULL),
(893, 1, 25, '2', '10', 0, NULL, 1, NULL),
(894, 1, 25, '2', '11', 0, NULL, 1, NULL),
(895, 1, 25, '2', '12', 0, NULL, 1, NULL),
(896, 0, 25, '2', '0', 0, NULL, 1, 'other user approval project'),
(897, 1, 25, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(898, 1, 25, '3', '7', 0, NULL, 1, NULL),
(899, 1, 25, '3', '8', 0, NULL, 1, NULL),
(900, 1, 25, '3', '9', 0, NULL, 1, NULL),
(901, 1, 25, '3', '10', 0, NULL, 1, NULL),
(902, 1, 25, '3', '11', 0, NULL, 1, NULL),
(903, 1, 25, '3', '12', 0, NULL, 1, NULL),
(904, 0, 25, '3', '0', 0, NULL, 1, 'other user approval project'),
(905, 1, 25, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(906, 1, 25, '4', '7', 0, NULL, 1, NULL),
(907, 1, 25, '4', '8', 0, NULL, 1, NULL),
(908, 1, 25, '4', '9', 0, NULL, 1, NULL),
(909, 1, 25, '4', '10', 0, NULL, 1, NULL),
(910, 1, 25, '4', '11', 0, NULL, 1, NULL),
(911, 1, 25, '4', '12', 0, NULL, 1, NULL),
(912, 1, 25, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(913, 1, 26, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(914, 1, 26, '1', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(915, 1, 26, '1', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(916, 1, 26, '1', '9', 0, NULL, 1, 'harshad@fronix.com.my'),
(917, 1, 26, '1', '10', 0, NULL, 1, 'remya@fronix.com.my'),
(918, 1, 26, '1', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(919, 1, 26, '1', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(920, 0, 26, '0', '0', 0, NULL, 0, 'user'),
(921, 1, 26, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(922, 1, 26, '8', '7', 0, NULL, 1, NULL),
(923, 1, 26, '8', '8', 0, NULL, 1, NULL),
(924, 1, 26, '8', '9', 0, NULL, 1, NULL),
(925, 1, 26, '8', '10', 0, NULL, 1, NULL),
(926, 1, 26, '8', '11', 0, NULL, 1, NULL),
(927, 1, 26, '8', '12', 0, NULL, 1, NULL),
(928, 0, 26, '8', '0', 0, NULL, 1, 'other user approval project'),
(929, 1, 26, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(930, 1, 26, '2', '7', 0, NULL, 1, NULL),
(931, 1, 26, '2', '8', 0, NULL, 1, NULL),
(932, 1, 26, '2', '9', 0, NULL, 1, NULL),
(933, 1, 26, '2', '10', 0, NULL, 1, NULL),
(934, 1, 26, '2', '11', 0, NULL, 1, NULL),
(935, 1, 26, '2', '12', 0, NULL, 1, NULL),
(936, 0, 26, '2', '0', 0, NULL, 1, 'other user approval project'),
(937, 1, 26, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(938, 1, 26, '3', '7', 0, NULL, 1, NULL),
(939, 1, 26, '3', '8', 0, NULL, 1, NULL),
(940, 1, 26, '3', '9', 0, NULL, 1, NULL),
(941, 1, 26, '3', '10', 0, NULL, 1, NULL),
(942, 1, 26, '3', '11', 0, NULL, 1, NULL),
(943, 1, 26, '3', '12', 0, NULL, 1, NULL),
(944, 0, 26, '3', '0', 0, NULL, 1, 'other user approval project'),
(945, 1, 26, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(946, 1, 26, '4', '7', 0, NULL, 1, NULL),
(947, 1, 26, '4', '8', 0, NULL, 1, NULL),
(948, 1, 26, '4', '9', 0, NULL, 1, NULL),
(949, 1, 26, '4', '10', 0, NULL, 1, NULL),
(950, 1, 26, '4', '11', 0, NULL, 1, NULL),
(951, 1, 26, '4', '12', 0, NULL, 1, NULL),
(952, 1, 26, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(953, 1, 27, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(954, 1, 27, '1', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(955, 1, 27, '1', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(956, 1, 27, '1', '9', 0, NULL, 1, 'harshad@fronix.com.my'),
(957, 1, 27, '1', '10', 0, NULL, 1, 'remya@fronix.com.my'),
(958, 1, 27, '1', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(959, 1, 27, '1', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(960, 0, 27, '0', '0', 0, NULL, 0, 'user'),
(961, 1, 27, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(962, 1, 27, '8', '7', 0, NULL, 1, NULL),
(963, 1, 27, '8', '8', 0, NULL, 1, NULL),
(964, 1, 27, '8', '9', 0, NULL, 1, NULL),
(965, 1, 27, '8', '10', 0, NULL, 1, NULL),
(966, 1, 27, '8', '11', 0, NULL, 1, NULL),
(967, 1, 27, '8', '12', 0, NULL, 1, NULL),
(968, 0, 27, '8', '0', 0, NULL, 1, 'other user approval project'),
(969, 1, 27, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(970, 1, 27, '2', '7', 0, NULL, 1, NULL),
(971, 1, 27, '2', '8', 0, NULL, 1, NULL),
(972, 1, 27, '2', '9', 0, NULL, 1, NULL),
(973, 1, 27, '2', '10', 0, NULL, 1, NULL),
(974, 1, 27, '2', '11', 0, NULL, 1, NULL),
(975, 1, 27, '2', '12', 0, NULL, 1, NULL),
(976, 0, 27, '2', '0', 0, NULL, 1, 'other user approval project'),
(977, 1, 27, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(978, 1, 27, '3', '7', 0, NULL, 1, NULL),
(979, 1, 27, '3', '8', 0, NULL, 1, NULL),
(980, 1, 27, '3', '9', 0, NULL, 1, NULL),
(981, 1, 27, '3', '10', 0, NULL, 1, NULL),
(982, 1, 27, '3', '11', 0, NULL, 1, NULL),
(983, 1, 27, '3', '12', 0, NULL, 1, NULL),
(984, 0, 27, '3', '0', 0, NULL, 1, 'other user approval project'),
(985, 1, 27, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(986, 1, 27, '4', '7', 0, NULL, 1, NULL),
(987, 1, 27, '4', '8', 0, NULL, 1, NULL),
(988, 1, 27, '4', '9', 0, NULL, 1, NULL),
(989, 1, 27, '4', '10', 0, NULL, 1, NULL),
(990, 1, 27, '4', '11', 0, NULL, 1, NULL),
(991, 1, 27, '4', '12', 0, NULL, 1, NULL),
(992, 1, 27, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(993, 1, 28, '1', '1', 1, '28/06/2023, 05:21PM', 1, 'hello@intralogyc.com'),
(994, 1, 28, '1', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(995, 1, 28, '1', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(996, 1, 28, '1', '9', 0, NULL, 1, 'harshad@fronix.com.my'),
(997, 1, 28, '1', '10', 0, NULL, 1, 'remya@fronix.com.my'),
(998, 1, 28, '1', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(999, 1, 28, '1', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(1000, 0, 28, '0', '0', 0, NULL, 0, 'user'),
(1001, 1, 28, '8', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(1002, 1, 28, '8', '7', 0, NULL, 1, NULL),
(1003, 1, 28, '8', '8', 0, NULL, 1, NULL),
(1004, 1, 28, '8', '9', 0, NULL, 1, NULL),
(1005, 1, 28, '8', '10', 0, NULL, 1, NULL),
(1006, 1, 28, '8', '11', 0, NULL, 1, NULL),
(1007, 1, 28, '8', '12', 0, NULL, 1, NULL),
(1008, 0, 28, '8', '0', 0, NULL, 1, 'other user approval project'),
(1009, 1, 28, '2', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(1010, 1, 28, '2', '7', 0, NULL, 1, NULL),
(1011, 1, 28, '2', '8', 0, NULL, 1, NULL),
(1012, 1, 28, '2', '9', 0, NULL, 1, NULL),
(1013, 1, 28, '2', '10', 0, NULL, 1, NULL),
(1014, 1, 28, '2', '11', 0, NULL, 1, NULL),
(1015, 1, 28, '2', '12', 0, NULL, 1, NULL),
(1016, 0, 28, '2', '0', 0, NULL, 1, 'other user approval project'),
(1017, 1, 28, '3', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(1018, 1, 28, '3', '7', 0, NULL, 1, NULL),
(1019, 1, 28, '3', '8', 0, NULL, 1, NULL),
(1020, 1, 28, '3', '9', 0, NULL, 1, NULL),
(1021, 1, 28, '3', '10', 0, NULL, 1, NULL),
(1022, 1, 28, '3', '11', 0, NULL, 1, NULL),
(1023, 1, 28, '3', '12', 0, NULL, 1, NULL),
(1024, 0, 28, '3', '0', 0, NULL, 1, 'other user approval project'),
(1025, 1, 28, '4', '1', 1, '28/06/2023, 05:21PM', 1, NULL),
(1026, 1, 28, '4', '7', 0, NULL, 1, NULL),
(1027, 1, 28, '4', '8', 0, NULL, 1, NULL),
(1028, 1, 28, '4', '9', 0, NULL, 1, NULL),
(1029, 1, 28, '4', '10', 0, NULL, 1, NULL),
(1030, 1, 28, '4', '11', 0, NULL, 1, NULL),
(1031, 1, 28, '4', '12', 0, NULL, 1, NULL),
(1032, 1, 28, '4', '1', 1, '28/06/2023, 05:21PM', 1, 'sales user'),
(1073, 1, 30, '1', '1', 0, NULL, 1, 'hello@intralogyc.com'),
(1074, 1, 30, '1', '7', 0, NULL, 1, 'sky@fronix.com.my'),
(1075, 1, 30, '1', '8', 0, NULL, 1, 'christy@fronix.com.my'),
(1076, 1, 30, '1', '9', 0, NULL, 1, 'harshad@fronix.com.my'),
(1077, 1, 30, '1', '10', 0, NULL, 1, 'remya@fronix.com.my'),
(1078, 1, 30, '1', '11', 0, NULL, 1, 'chithra@fronix.com.my'),
(1079, 1, 30, '1', '12', 0, NULL, 1, 'syahiiroh@fronix.com.my'),
(1080, 0, 30, '0', '0', 0, NULL, 0, 'user');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_permission`
--

CREATE TABLE `tbl_permission` (
  `permission_id` int(11) NOT NULL,
  `permission_role` int(11) DEFAULT NULL,
  `permission_name` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_permission`
--

INSERT INTO `tbl_permission` (`permission_id`, `permission_role`, `permission_name`) VALUES
(1, 1, 1),
(3, 1, 1),
(6, 1, 1),
(9, 1, 5),
(10, 1, 6),
(11, 1, 1),
(14, 1, 4),
(15, 1, 5),
(16, 1, 6),
(18, 1, 1),
(20, 1, 4),
(21, 1, 5),
(22, 1, 6),
(24, 1, 1),
(27, 1, 4),
(28, 1, 5),
(29, 1, 6),
(31, 2, 1),
(32, 2, 4),
(33, 2, 5),
(34, 2, 6),
(35, 3, 1),
(36, 3, 4),
(37, 3, 5),
(38, 3, 6),
(39, 4, 1),
(40, 4, 4),
(41, 4, 5),
(42, 4, 6),
(43, 5, 1),
(44, 5, 4),
(45, 5, 5),
(46, 5, 6),
(47, 6, 1),
(48, 6, 4),
(49, 6, 5),
(50, 6, 6),
(51, 1, 1),
(54, 1, 4),
(55, 1, 5),
(56, 1, 6),
(58, 1, 1),
(60, 1, 4),
(61, 1, 5),
(62, 1, 6),
(63, 1, 1),
(66, 1, 4),
(67, 1, 5),
(68, 1, 6),
(69, 1, 7),
(70, 1, 1),
(72, 1, 4),
(73, 1, 5),
(74, 1, 6),
(75, 1, 7),
(76, 1, 1),
(77, 1, 2),
(79, 1, 4),
(80, 1, 5),
(81, 1, 6),
(82, 1, 7),
(83, 1, 1),
(84, 1, 2),
(85, 1, 4),
(86, 1, 5),
(87, 1, 6),
(88, 1, 7),
(89, 1, 1),
(90, 1, 2),
(91, 1, 3),
(92, 1, 4),
(93, 1, 5),
(94, 1, 6),
(95, 1, 7),
(100, 2, 1),
(101, 2, 3),
(102, 2, 4),
(103, 2, 5),
(104, 2, 6),
(105, 5, 1),
(106, 5, 3),
(107, 5, 4),
(108, 5, 5),
(109, 5, 6);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_person_in_charge`
--

CREATE TABLE `tbl_person_in_charge` (
  `pic_id` int(11) NOT NULL,
  `pid_pic` int(11) NOT NULL,
  `mid_pic` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_person_in_charge`
--

INSERT INTO `tbl_person_in_charge` (`pic_id`, `pid_pic`, `mid_pic`) VALUES
(2, 27, 2),
(3, 25, 2),
(4, 28, 2),
(5, 5, 2),
(6, 18, 2),
(7, 3, 2),
(8, 3, 12),
(10, 30, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pic_user`
--

CREATE TABLE `tbl_pic_user` (
  `pic_user_id` int(11) NOT NULL,
  `emp_id` varchar(255) DEFAULT NULL,
  `emp_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_pic_user`
--

INSERT INTO `tbl_pic_user` (`pic_user_id`, `emp_id`, `emp_name`) VALUES
(2, 'FSB0011', 'Remya Sivan'),
(3, 'FSB0006', 'Harshad Mohamedunny'),
(5, 'FSB0001', 'Haidel Aizim Bin Abdul Aziz'),
(6, 'FSB0002', 'Ng Shi Kai (Sky)'),
(7, 'FSB0005', 'Chithra Sivan Pillai'),
(8, 'FSB0013', 'Chan Sai Mun (Simon)'),
(9, 'FSB0017', 'Mohamed Azham Bin Abdul Wahab'),
(10, 'FSB0019', 'Teo Eng Lim'),
(11, 'FSB0020', 'Muhammad Aidid Farhan Bin Mohd Sofian'),
(12, 'FSB0021', 'Abdul Afiq Bin Abdullah'),
(13, 'ILSB0004', 'Wong Po Meng (Christy)'),
(14, 'FSB0022', 'Syahiiroh Binti Che Ali'),
(15, 'FSB0025', 'Krishna Raj A/L Naraina'),
(16, 'FSB0027', 'Ilangkhumanan A/L Thirunavokkarasu'),
(17, 'ILSB0009', 'Sathiyaramanaidu A/L Ramamoorthy'),
(18, 'ILSB0010', 'Amiruddin Bin Mohd Azman'),
(19, 'FSB0031', 'Muhammad Talhah Bin Mohamed Nasir'),
(20, 'FSB0032', 'Aravin A/L Velu'),
(21, 'ILSB0011', 'Farzana Binti Johari'),
(22, 'FSB0036', 'Shalini A/P Ravichandran'),
(23, 'FSB0038', 'Irmi Haslinda Binti Abu Hassan'),
(24, 'ILSB0013', 'Mithiran A/L Sivakumar'),
(25, 'ILSB0014', 'Harikumar A/L Subramaniam '),
(26, 'FSB0041', 'Nur Farihah Binti Abdul Malek'),
(27, 'FSB0042', 'Ithzani Bin Ithnain'),
(28, 'FSB0043', 'Muhamad Firdaus Bin Lahmuddin'),
(29, 'ILSB0015', 'Shree Nithi A/P Thanga Raju'),
(30, 'FSB0044', 'Mathan A/L Narthan'),
(31, 'FSB0045', 'Wan Mohd Faiz Bin Wan Zakaria'),
(32, 'FSB0046', 'Ahmad Aiman Bin Rozhan'),
(33, 'ILSB0016', 'Nantini A/P Suppiah'),
(34, 'FSB0048', 'Amirah Binti Masri');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project`
--

CREATE TABLE `tbl_project` (
  `pId` int(11) NOT NULL,
  `userIdPJ` int(11) DEFAULT NULL,
  `date_project` varchar(255) DEFAULT NULL,
  `project_name` varchar(255) DEFAULT NULL,
  `categoryId` int(11) DEFAULT NULL,
  `job_scope` varchar(1000) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `partner` varchar(255) DEFAULT NULL,
  `end_user` varchar(255) DEFAULT NULL,
  `project_manager` int(11) DEFAULT NULL,
  `pic` int(11) DEFAULT NULL,
  `statusP` int(11) DEFAULT NULL COMMENT '1- New, 2-approved,3-acknowledge, 4-In progress, 5-completed, 6-invoice, 0-cancel, 7-onhold',
  `rejected_name` varchar(255) DEFAULT NULL,
  `rejected_date` varchar(255) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `completed_name` varchar(255) DEFAULT NULL,
  `completed_date` varchar(255) DEFAULT NULL,
  `poc` varchar(255) DEFAULT NULL,
  `project_code` varchar(255) DEFAULT NULL,
  `project_value` varchar(255) DEFAULT NULL,
  `updated_status` int(11) DEFAULT NULL,
  `end_user_contact` varchar(255) DEFAULT NULL,
  `contact_number` varchar(255) DEFAULT NULL,
  `start_date` varchar(255) DEFAULT NULL,
  `end_date` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_project`
--

INSERT INTO `tbl_project` (`pId`, `userIdPJ`, `date_project`, `project_name`, `categoryId`, `job_scope`, `company`, `partner`, `end_user`, `project_manager`, `pic`, `statusP`, `rejected_name`, `rejected_date`, `reason`, `completed_name`, `completed_date`, `poc`, `project_code`, `project_value`, `updated_status`, `end_user_contact`, `contact_number`, `start_date`, `end_date`) VALUES
(3, 5, '20/06/2023, 11:57AM', 'CLOUD HOSTING FOR FMM', 3, 'Cloud Hosting for Twelve (12) Months', '1', '2', '12', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '108-2302', '123', 4, '', NULL, NULL, NULL),
(5, 5, '21/06/2023, 02:42PM', 'SERVER MAINTENANCE', 2, 'Preventive Maintenance for all the equipment below :\r\n1. Server 1 - HPDL380P Gen 8 - SN : 6CU4161WC8\r\n2. Server 2 - HPDL380P Gen 8 - SN : 6CU4161WC6\r\n3. Server 3 - HP Proliant ML150 - SN : 7PCL7N2\r\n4. Firewall - FortiGate201E - SN : FG201ETK19904362\r\n5. Synology - Synology NAS - SN : 2290RWR1KJ843', '1', '2', '6', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '101 - 2301', '01', 4, 'Gunalan, 018-2996888, gunalan.nvillu@asianpac.com.my', NULL, NULL, NULL),
(6, 1, '21/06/2023, 03:35PM', 'MITI MIGRATION ', 3, 'Phase 1: Server Network Verification - NAM & IDM\r\nPhase 2: Install IDM components in new IDM servers (PDSA)\r\nPhase 3: Patch New IDM PDSA servers\r\nPhase 4: NAM Reinstallation in New Servers\r\nPhase 5: PDSA IDM Server Decommission\r\nPhase 6: NAM & IDM Environment Verification', '1', '19', '51', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '116 - 2301', '723820.00', 4, '', NULL, NULL, NULL),
(7, 1, '22/06/2023, 09:09AM', 'ARTICA PROXY', 2, '', '1', '2', '13', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '109-2201', '03', 4, '', NULL, NULL, NULL),
(8, 1, '22/06/2023, 09:42AM', 'CISCO DUO', 3, '', '1', '18', '54', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '115-2101', '04', 4, '', NULL, NULL, NULL),
(9, 1, '22/06/2023, 09:44AM', 'INFRASTRUCTURE AND SECURITY', 2, '', '1', '19', '47', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '116-2108', '05', 4, '', NULL, NULL, NULL),
(10, 1, '22/06/2023, 09:50AM', 'MYIPO - SPHI', 2, '', '1', '19', '30', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '116-2106', '06', 4, '', NULL, NULL, NULL),
(11, 1, '22/06/2023, 10:20AM', 'JAWHAR - PM', 2, '1. Preventive Maintenance for all the equipment below :\r\na) CISCO WS-C3850-48T-S - SN : FCW1915D02P\r\n\r\nb) Level 8 Switches Stack\r\n- CISCO WS-C2960X-48TD-L - SN : FCW1913B47K\r\n- CISCO WS-C2960X-48TD-L SN : FCW1913B47G\r\n- CISCO WS-C2960X-24PD-L - SN : FCW1912B0A7\r\n\r\nc) Level 9 Switches Stack\r\n- CISCO WS-C2960X-48TD-L - SN : FCW1913B47P\r\n- CISCO WS-C2960X-48TD-L - SN : FOC1913S49C\r\n- CISCO WS-C2960X-48TD-L -SN : FOC1913S49D\r\n- CISCO WS-C2960X-24PD-L - SN : FCW1912B0AD\r\n\r\nd) CISCO AIR CT2504-25-K9Z - SN : PSZ19171JCQ\r\n\r\ne) Acess Points\r\n- JAWHAR-L9- AP3 - SN : FGL1916X9JX\r\n- JAWHAR-L9-AP1 - SN : FTX1919R07B\r\n- JAWHAR-L9-AP2 - SN : FTX1919R07B\r\n- JAWHAR-L9-AP4 - SN : FGL1916X9JH\r\n\r\n2. Monthly HealthCheck for equipment below :\r\na) CISCO Core Switch - SN : FCW1915D02P\r\nb) CISCO Level 8 Stacked Switches\r\nc) CISCO LEVEL 9 Stacked Switches\r\nd) CISCO Controller and Access Points', '1', '19', '42', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '116-2101', '07', 4, '', NULL, NULL, NULL),
(12, 1, '22/06/2023, 11:55AM', 'ARTICA PROXY', 2, '', '1', '2', '23', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '122-2201', '07', 4, '', NULL, NULL, NULL),
(13, 1, '22/06/2023, 11:58AM', 'DB CLUSTERING AND OBSERVIUM', 3, '', '1', '2', '25', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '124-2201', '08', 4, '', NULL, NULL, NULL),
(14, 1, '22/06/2023, 12:14PM', 'MYIPO IPOJ - PM', 2, '', '1', '19', '30', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '116-2107', '08', 4, '', NULL, NULL, NULL),
(15, 1, '22/06/2023, 01:59PM', 'MANAGED SECURITY SERVICES', 3, '1. Subcribe Managed Security Services Audit Trail and File Intergrity Monitoring for FGV Prodata Systems Sdn Bhd for One (1) Year.\r\n2. Manage Services – Manage Engine Log Analyzer from 01 January 2023 until 31 December 2023.\r\n3. Manage Services Audit Log Trail & FIM\r\n', '1', '2', '32', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '132-2201', '09', 4, '', NULL, NULL, NULL),
(16, 1, '22/06/2023, 02:29PM', 'SERVER CONFIGURATION', 3, '1. Professional Services to Install and configure MS SQL Clustering\r\n2. Support and Maintenance for One (1) Year\r\n', '1', '2', '32', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '132-2301', '09', 4, '', NULL, NULL, NULL),
(17, 1, '23/06/2023, 11:30AM', 'MAINTENANCE AND SWITCHES FOR FIREWALL', 3, '', '1', '2', '37', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '137-2301', '10', 4, '', NULL, NULL, NULL),
(18, 8, '23/06/2023, 11:36AM', 'PRTG INSTALLATION AND CONFIGURATION SERVICES', 3, '1. Plan, design and install PRTG network monitoring services on the Windows server.\n2. Create monitoring template for Windows, Linux and Network Devices.\n3. Create SNMP string and add monitoring parameters.\n4. Install agents on server, endpoints and network devices (up to 100 devices).\n5. Configure the monitoring dashboard.\n6. Create alerts and notification. \n7. Create threshold and other payments.\n8. Configure SMTP and email parameters.\n9. Create auto discovery policy for other network. \n10.Testing and commissioning. \n11. Admistrative briefing. \nStandby support for three (3) days ', '1', '2', '38', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '138-2301', '11', 4, '', NULL, NULL, NULL),
(20, 1, '23/06/2023, 11:50AM', 'CONFIGURE ROUTER AND AP', 3, '1. Configure Router and AP in DPO Lab', '1', '2', '40', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '139-2301', '13', 4, '', NULL, NULL, NULL),
(21, 1, '23/06/2023, 12:14PM', 'PM - ORACLE', 3, '', '1', '2', '55', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '141-2301', '14', 4, '', NULL, NULL, NULL),
(23, 1, '23/06/2023, 02:21PM', 'SETUP AND INSTALLATION AP', 3, '', '1', '2', '41', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '140-2301', '16', 4, '', NULL, NULL, NULL),
(24, 1, '23/06/2023, 02:34PM', 'AD SERVER PM', 2, '', '1', '2', '35', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '135-2301', '18', 4, '', NULL, NULL, NULL),
(25, 1, '23/06/2023, 02:43PM', 'HELPDESK AND ASSET MANAGEMENT SYSTEM', 2, '', '2', '2', '56', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '601-2201', '19', 4, '', NULL, NULL, NULL),
(26, 1, '23/06/2023, 03:20PM', 'CLOUD HOSTING FOR AIM DATA CENTER - CYBERJAYA', 2, '', '1', '2', '26', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '125-2301', '123', 4, '', NULL, NULL, NULL),
(27, 5, '23/06/2023, 03:29PM', 'UPS INSTALLATION', 2, '', '1', '2', '26', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '125-2201', '123', 4, '', NULL, NULL, NULL),
(28, 9, '23/06/2023, 03:59PM', 'ARTICA RENEWAL', 2, '', '1', '2', '23', 0, NULL, 4, NULL, NULL, NULL, NULL, NULL, '0', '122-2301', '123', 4, '', NULL, NULL, NULL),
(30, 1, '03/07/2023, 09:59AM', 'FREERADIUS SUPPORT AND MAINTENANCE', 3, 'Support and Maintenance for 10.5 Months', '2', '74', '13', 0, NULL, 1, NULL, NULL, NULL, NULL, NULL, '0', '603-2301', '123', 1, 'Lee Kok Lee, 03-27771778, kllee@hlbb.hongleong.com.my', '', '2023-02-21', '2023-12-31');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project_manager`
--

CREATE TABLE `tbl_project_manager` (
  `pm_id` int(11) NOT NULL,
  `pm_pid` int(11) DEFAULT NULL,
  `pm_pic` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_project_manager`
--

INSERT INTO `tbl_project_manager` (`pm_id`, `pm_pid`, `pm_pic`) VALUES
(1, 27, 2),
(2, 28, 3),
(3, 25, 3),
(4, 5, 3),
(5, 18, 3),
(6, 3, 3),
(7, 29, 3),
(8, 30, 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_order`
--

CREATE TABLE `tbl_purchase_order` (
  `poId` int(11) NOT NULL,
  `userIdPO` int(11) DEFAULT NULL,
  `pIdPO` int(11) DEFAULT NULL,
  `purchaseOrder` varchar(255) DEFAULT NULL,
  `uploaded_on` varchar(255) DEFAULT NULL,
  `statusPO` int(11) DEFAULT NULL COMMENT '1-submited, 0-rejected'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_purchase_order`
--

INSERT INTO `tbl_purchase_order` (`poId`, `userIdPO`, `pIdPO`, `purchaseOrder`, `uploaded_on`, `statusPO`) VALUES
(1, 5, 3, 'PO - Fronix (16-6-23).pdf', '2023-06-20 11:59:09', 1),
(2, 1, 7, 'PO_300000002145007_HLBMY_PO_000085666_0.pdf', '2023-06-23 15:06:18', 1),
(3, 1, 16, 'Purchase Order 4300038431 - FGV - FRONIX.pdf', '2023-06-23 16:24:37', 1),
(4, 1, 20, 'PO 8028686 WIFI ROUTER SETTING DPO LAB.pdf', '2023-06-30 10:22:24', 1),
(5, 1, 23, 'TBCPO290110-010_Redacted.pdf', '2023-06-30 10:25:01', 1),
(6, 8, 18, 'WSPO23-007  Fronix.pdf', '2023-06-30 11:30:15', 1),
(7, 1, 30, 'P04193.pdf', '2023-07-03 11:21:41', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_role`
--

CREATE TABLE `tbl_role` (
  `id_role` int(11) NOT NULL,
  `rolename` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_role`
--

INSERT INTO `tbl_role` (`id_role`, `rolename`) VALUES
(0, ''),
(1, 'Admin'),
(2, 'Sales User'),
(3, 'Approval 1'),
(4, 'Approval 2'),
(5, 'SDM'),
(6, 'HR / Finance');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sidebar`
--

CREATE TABLE `tbl_sidebar` (
  `sidebar_id` int(11) NOT NULL,
  `sidebar_name` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_sidebar`
--

INSERT INTO `tbl_sidebar` (`sidebar_id`, `sidebar_name`, `icon`, `link`) VALUES
(1, 'Dashboard', 'fa-tachometer', 'index.php'),
(2, 'Users', 'fa-user', NULL),
(3, 'Project Setting', 'fa-windows', NULL),
(4, 'Project Management', 'fa-folder', NULL),
(5, 'User Reports', 'fa-bar-chart', 'user-report.php'),
(6, 'Status Report', 'fa-pie-chart', 'status-report.php'),
(7, 'System Setting', 'fa-cog', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `idm` int(11) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `firstname` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `company_name` int(11) DEFAULT NULL,
  `role` int(11) DEFAULT NULL COMMENT '1- admin,\r\n2 - sales user,\r\n3, approval 1,\r\n4- approval2,\r\n5- sdm/ack,\r\n6- hr/finance',
  `verify_token` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL COMMENT '1- Active,\r\n0- Inactive',
  `last_login` varchar(255) DEFAULT NULL,
  `status_email` int(11) DEFAULT NULL,
  `status_acc` int(11) DEFAULT NULL COMMENT '1-Login, 0-Logout'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`idm`, `email`, `password`, `firstname`, `lastname`, `mobile`, `position`, `company_name`, `role`, `verify_token`, `status`, `last_login`, `status_email`, `status_acc`) VALUES
(0, '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(1, 'hello@intralogyc.com', '$2y$10$aWwG0oJjxH9mG/hfSCsOIOAcQkQO44IeuZAkxEqTjEs1ZjVLvXsJ.', 'Super', 'Admin', '0199652976', 'Administrator', 1, 1, NULL, 1, '10/07/2023, 09:00AM', NULL, 1),
(5, 'elteo@fronix.com.my', '$2y$10$mYIrKw9wmCCOuZdgsEumxu0bbTv80UKNvuHxC5bTuAZMp92u/UgzS', 'Teo ', 'Eng Lim', '0126565972', 'Senior Sales Manager', 1, 2, 'f7d4f14cd61ed9caeda1514244946fca', 1, '22/06/2023, 07:34PM', NULL, 0),
(6, 'simon@fronix.com.my', '$2y$10$M2zlrKxojAydI0pnF6cVGejvDr5ZPqpgGCWRExmctxguXbzO6VLNe', 'Chan ', 'Sai Mun (Simon)', '0122738134', 'Product Director', 1, 2, 'ee1be369cdc298e09bbbc055ceba8e1d', 1, '20/06/2023, 11:36AM', NULL, 0),
(7, 'sky@fronix.com.my', '$2y$10$YnIZ9Lj6xXtbBgPTDyHb5OUw1786Y2GXfqD91uCDfwbdVEoyh3ASy', 'Ng', 'Shi Kai (Sky)', '0129001618', 'Deputy Managing Director', 1, 3, '8cf31edff5bcc42f4c5229bc0e7c137f', 1, '21/06/2023, 12:56PM', NULL, 0),
(8, 'christy@fronix.com.my', '$2y$10$fQ3oHZrB3mSEU4/89vxl/uHHi5TfTa4MAfkPnWti5uEh.GshgvfH2', 'Wong ', 'Po Meng (Christy)', '0126750657', 'Sales Director', 1, 3, '93177c173fb1708cbeb3040c11d1aef7', 1, '20/06/2023, 11:40AM', NULL, 1),
(9, 'harshad@fronix.com.my', '$2y$10$0ni.7ju7f9GlzmZT/oFAGO5DX1dhU/HkPR3LTOVuErmK9m02l.ypa', 'Harshad', 'Mohamed Unny', '01112230330', 'Technical Director', 1, 4, '08bec503fe157b46a6ce4cf0b88ae403', 1, '20/06/2023, 12:20PM', NULL, 1),
(10, 'remya@fronix.com.my', '$2y$10$2zZoBsHghLP3liGK3uVNj.nleAX2Bo/dU0ltHioO8FBmY1viapVry', 'Remya ', 'Sivan ', '0122212433', 'Service Delivery Manager', 1, 5, '79c9382444b3bbd6864bf120db9c56fc', 1, '28/06/2023, 10:12PM', NULL, 0),
(11, 'chithra@fronix.com.my', '$2y$10$WfjjeUpuyoSzQ9rkUgqXu.P39cwUG3JjIXWkLy.soJkZi8eCaDv8O', 'Chithra ', 'Sivan Pillai', '0176823860', 'HR & Admin Executive', 1, 6, '833c3921485dbe9a770dc047c01c9fc1', 1, '20/06/2023, 12:07PM', NULL, 0),
(12, 'syahiiroh@fronix.com.my', '$2y$10$5/Dj6ECTclvALVxyt3.ZM.YF./WbxStwChiq87Or8CgekthfEDw/6', 'Syahiiroh', 'Che Ali', '0128025022', 'Project Coordinator', 1, 6, '1341b504599c8dbe9f3e7997f418dd97', 1, '20/06/2023, 11:29AM', NULL, 0),
(13, 'haidel@fronix.com.my', '$2y$10$N1ayT2cTNPxWR8/pcxoMm.FrFUqBZRLYDvvOfeVjwGTrVUE3Rbxem', 'Haidel Aizim', 'Abdul Aziz', '0192193642', 'Managing Director', 1, 2, '1634698a3ad32f5dfcfb5245411ce5c4', 1, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `image_profile`
--
ALTER TABLE `image_profile`
  ADD PRIMARY KEY (`piId`);

--
-- Indexes for table `tbl_activity_status`
--
ALTER TABLE `tbl_activity_status`
  ADD PRIMARY KEY (`idas`);

--
-- Indexes for table `tbl_approval`
--
ALTER TABLE `tbl_approval`
  ADD PRIMARY KEY (`idApp`);

--
-- Indexes for table `tbl_approval_request`
--
ALTER TABLE `tbl_approval_request`
  ADD PRIMARY KEY (`id_ar`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`cId`);

--
-- Indexes for table `tbl_company`
--
ALTER TABLE `tbl_company`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `tbl_email_notification`
--
ALTER TABLE `tbl_email_notification`
  ADD PRIMARY KEY (`ntyemail_id`);

--
-- Indexes for table `tbl_email_setting`
--
ALTER TABLE `tbl_email_setting`
  ADD PRIMARY KEY (`email_id`);

--
-- Indexes for table `tbl_end_user`
--
ALTER TABLE `tbl_end_user`
  ADD PRIMARY KEY (`end_user_id`);

--
-- Indexes for table `tbl_form_file`
--
ALTER TABLE `tbl_form_file`
  ADD PRIMARY KEY (`idff`);

--
-- Indexes for table `tbl_ldap_setting`
--
ALTER TABLE `tbl_ldap_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_notification`
--
ALTER TABLE `tbl_notification`
  ADD PRIMARY KEY (`ntyid`);

--
-- Indexes for table `tbl_permission`
--
ALTER TABLE `tbl_permission`
  ADD PRIMARY KEY (`permission_id`);

--
-- Indexes for table `tbl_person_in_charge`
--
ALTER TABLE `tbl_person_in_charge`
  ADD PRIMARY KEY (`pic_id`);

--
-- Indexes for table `tbl_pic_user`
--
ALTER TABLE `tbl_pic_user`
  ADD PRIMARY KEY (`pic_user_id`);

--
-- Indexes for table `tbl_project`
--
ALTER TABLE `tbl_project`
  ADD PRIMARY KEY (`pId`);

--
-- Indexes for table `tbl_project_manager`
--
ALTER TABLE `tbl_project_manager`
  ADD PRIMARY KEY (`pm_id`);

--
-- Indexes for table `tbl_purchase_order`
--
ALTER TABLE `tbl_purchase_order`
  ADD PRIMARY KEY (`poId`);

--
-- Indexes for table `tbl_role`
--
ALTER TABLE `tbl_role`
  ADD PRIMARY KEY (`id_role`);

--
-- Indexes for table `tbl_sidebar`
--
ALTER TABLE `tbl_sidebar`
  ADD PRIMARY KEY (`sidebar_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`idm`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `image_profile`
--
ALTER TABLE `image_profile`
  MODIFY `piId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_activity_status`
--
ALTER TABLE `tbl_activity_status`
  MODIFY `idas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_approval`
--
ALTER TABLE `tbl_approval`
  MODIFY `idApp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tbl_approval_request`
--
ALTER TABLE `tbl_approval_request`
  MODIFY `id_ar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `cId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `tbl_company`
--
ALTER TABLE `tbl_company`
  MODIFY `c_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_email_notification`
--
ALTER TABLE `tbl_email_notification`
  MODIFY `ntyemail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=982;

--
-- AUTO_INCREMENT for table `tbl_email_setting`
--
ALTER TABLE `tbl_email_setting`
  MODIFY `email_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_end_user`
--
ALTER TABLE `tbl_end_user`
  MODIFY `end_user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `tbl_form_file`
--
ALTER TABLE `tbl_form_file`
  MODIFY `idff` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `tbl_ldap_setting`
--
ALTER TABLE `tbl_ldap_setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_notification`
--
ALTER TABLE `tbl_notification`
  MODIFY `ntyid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1081;

--
-- AUTO_INCREMENT for table `tbl_permission`
--
ALTER TABLE `tbl_permission`
  MODIFY `permission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `tbl_person_in_charge`
--
ALTER TABLE `tbl_person_in_charge`
  MODIFY `pic_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_pic_user`
--
ALTER TABLE `tbl_pic_user`
  MODIFY `pic_user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `tbl_project`
--
ALTER TABLE `tbl_project`
  MODIFY `pId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tbl_project_manager`
--
ALTER TABLE `tbl_project_manager`
  MODIFY `pm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_purchase_order`
--
ALTER TABLE `tbl_purchase_order`
  MODIFY `poId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_role`
--
ALTER TABLE `tbl_role`
  MODIFY `id_role` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `tbl_sidebar`
--
ALTER TABLE `tbl_sidebar`
  MODIFY `sidebar_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `idm` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
