-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2026 at 10:31 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project_management_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `budget_types`
--

CREATE TABLE `budget_types` (
  `budget_type` varchar(50) NOT NULL COMMENT 'รหัสประเภทงบประมาณ',
  `budget_name` varchar(255) NOT NULL COMMENT 'ชื่อประเภทงบประมาณ (เช่น งบดำเนินงาน, งบลงทุน)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางประเภทงบประมาณ';

--
-- Dumping data for table `budget_types`
--

INSERT INTO `budget_types` (`budget_type`, `budget_name`) VALUES
('BGT2569001', 'งบดำเนินงาน'),
('BGT2569002', 'งบลงทุน'),
('BGT2569003', 'งบรายจ่ายอื่น');

-- --------------------------------------------------------

--
-- Table structure for table `committee_positions`
--

CREATE TABLE `committee_positions` (
  `committee_id` varchar(50) NOT NULL COMMENT 'รหัสตำแหน่งกรรมการ',
  `committee_name` varchar(100) NOT NULL COMMENT 'ชื่อตำแหน่ง (เช่น ประธานกรรมการ, กรรมการ, กรรมการและเลขานุการ)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางตำแหน่งกรรมการ';

--
-- Dumping data for table `committee_positions`
--

INSERT INTO `committee_positions` (`committee_id`, `committee_name`) VALUES
('CMP2569001', 'ประธานคณะกรรมการ'),
('CMP2569002', 'กรรมการ'),
('CMP2569003', 'กรรมการและเลขานุการ');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `company_id` varchar(50) NOT NULL COMMENT 'รหัสผู้ประกอบการ / เลขประจำตัวผู้เสียภาษี',
  `company_name` varchar(255) NOT NULL COMMENT 'ชื่อผู้ประกอบการ/นิติบุคคล',
  `address` text DEFAULT NULL COMMENT 'ที่อยู่',
  `contact_phone` varchar(50) DEFAULT NULL COMMENT 'เบอร์โทรศัพท์'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางผู้ประกอบการ/ผู้รับจ้าง';

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`company_id`, `company_name`, `address`, `contact_phone`) VALUES
('KCM2569001', 'บริษัท โอเพ่น เทคโนโลยี่ จำกัด (มหาชน)', NULL, NULL),
('KCM2569002', 'บริษัท ไอ ที บี ที คอร์ปอเรชั่น จำกัด', NULL, NULL),
('KCM2569003', 'บริษัท ไซเท็ม คอร์ปอเรชั่น จำกัด', NULL, NULL),
('KCM2569004', 'บริษัท แปดสองเก้า โซลูชั่น จำกัด', NULL, NULL),
('KCM2569005', 'บริษัท อินโนวา ซอฟต์แวร์ จำกัด', NULL, NULL),
('KCM2569006', 'บริษัท บุ๊คโดส จำกัด', NULL, NULL),
('KCM2569007', 'บริษัท ดิจิตอล สกรีน เพลย์ จำกัด', NULL, NULL),
('KCM2569008', 'บริษัท ยูไนเต็ด อินฟอร์เมชั่น ไฮเวย์ จำกัด', NULL, NULL),
('KCM2569009', 'บริษัท โทรคมนาคมแห่งชาติ จำกัด (มหาชน)', NULL, NULL),
('KCM2569010', 'บริษัท เอ็กซ์เซล ลิงค์ จำกัด', NULL, NULL),
('KCM2569011', 'บริษัท โปรเทคนิคอล อินโฟ เซอร์วิส จำกัด', NULL, NULL),
('KCM2569012', 'บริษัท เอ็มเวิร์ค กรุ๊ป จำกัด', NULL, NULL),
('KCM2569013', 'บริษัท บลู โซลูชั่น จำกัด (มหาชน)', NULL, NULL),
('KCM2569014', 'บริษัท วอยซ์เทล จำกัด', NULL, NULL),
('KCM2569015', 'บริษัท เอ็นอีซี คอร์ปอเรชั่น (ประเทศไทย) จำกัด', NULL, NULL),
('KCM2569016', 'บริษัท ไพร์ม โซลูชั่น แอนด์ เซอร์วิส จำกัด', NULL, NULL),
('KCM2569017', 'บริษัท อินเตอร์เนชั่นแนล เน็ตเวิร์ค ซิสเต็ม จำกัด (มหาชน)', NULL, NULL),
('KCM2569018', 'บริษัท เฟิร์ส วัน ซิสเต็ม จำกัด', NULL, NULL),
('KCM2569019', 'บริษัท ซอฟต์ เอส คิว จำกัด', NULL, NULL),
('KCM2569020', 'บริษัท เวสเทิร์น กรุ๊ป (ประเทศไทย) จำกัด', NULL, NULL),
('KCM2569021', 'บริษัท ยูไนเต็ด อินฟอร์เมชั่น ไฮเวย์ จำกัด', NULL, NULL),
('KCM2569022', 'บริษัท โทรคมนาคมแห่งชาติ จำกัด (มหาชน)', NULL, NULL),
('KCM2569023', 'บริษัท ไอทีฟอร์เวิร์ด จำกัด', NULL, NULL),
('KCM2569024', 'บริษัท เมทิส แมเนจเมนท์ จำกัด', NULL, NULL),
('KCM2569025', 'บริษัท บีทามส์ โซลูชั่น จำกัด', NULL, NULL),
('KCM2569026', 'บริษัท เค เอส ซี คอมเมอร์เชียล อินเตอร์เนต จำกัด', NULL, NULL),
('KCM2569027', 'บริษัท จีเนียส-ทรี จำกัด', NULL, NULL),
('KCM2569028', 'บริษัท แนส คอมพ์ เอ็ดดูเคท จำกัด', NULL, NULL),
('KCM2569029', 'มหาวิทยาลัยธรรมศาสตร์', NULL, NULL),
('KCM2569030', 'มหาวิทยาลัยศิลปากร', NULL, NULL),
('KCM2569031', 'บริษัท ดีทรัซ จำกัด', NULL, NULL),
('KCM2569032', 'บริษัท ล็อกซเล่ย์ อีโวลูชั่น เทคโนโลยี จำกัด', NULL, NULL),
('KCM2569033', 'บริษัท เอเชี่ยน อินเทลลีเจนท์ อินฟอร์เมชั้น เทคโนโลยี จำกัด', NULL, NULL),
('KCM2569034', 'บริษัท ไซท์ เพรพพราเรชั่น แมเนจเมนท์ จำกัด', NULL, NULL),
('KCM2569035', 'บริษัท ไทรแองเกิ้ล ซอฟท์ จำกัด', NULL, NULL),
('KCM2569036', 'บริษัท ทีโอที จำกัด (มหาชน)', NULL, NULL),
('KCM2569037', 'บริษัท แอดวานซ์ ดิจิทอล ซินเนอร์ยี่ จำกัด', NULL, NULL),
('KCM2569038', 'บริษัท จีไอเอส จำกัด', NULL, NULL),
('KCM2569039', 'บริษัท พีพลัส วิชั่น จำกัด', NULL, NULL),
('KCM2569040', 'บริษัท เมโทรโปรเพสชั่นแนล โปรดักส์ จำกัด', NULL, NULL),
('KCM2569041', 'บริษัท เอ็นทีที โซลูชั่น (ประเทศไทย) จำกัด', NULL, NULL),
('KCM2569042', 'บริษัท เจนเทน โกลบอล เน็ทเวิร์ค จำกัด', NULL, NULL),
('KCM2569043', 'บริษัท ไมโคร ซิสเต็ม คอร์เปอร์เรชั่น จำกัด', NULL, NULL),
('KCM2569044', 'บริษัท ฟาสเตอร์ ไอพี จำกัด', NULL, NULL),
('KCM2569045', 'บริษัท ซินเนอร์รี่ คอร์ปอเรชั่น (ประเทศไทย)', NULL, NULL),
('KCM2569046', 'บริษัท เอพีที เอ็นเตอร์ไพรส์ จำกัด', NULL, NULL),
('KCM2569047', 'บริษัท อินไซท์ส โซลูชั่น จำกัด', NULL, NULL),
('KCM2569048', 'บริษัท ซีโบร ซิสเต็ม จำกัด', NULL, NULL),
('KCM2569049', 'บริษัท ไอเทค ซิสเท๊มส์ จำกัด', NULL, NULL),
('KCM2569050', 'บริษัท เอซิส คอมพิวเตอร์ จำกัด', NULL, NULL),
('KCM2569051', 'บริษัท ดาต้าคอมเอเชีย จำกัด', NULL, NULL),
('KCM2569052', 'โอนให้หน่วยงานดำเนินการเอง', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contracts`
--

CREATE TABLE `contracts` (
  `contract_no` varchar(100) NOT NULL COMMENT 'เลขที่สัญญา',
  `project_id` varchar(50) NOT NULL COMMENT 'รหัสโครงการ',
  `contract_round` int(11) NOT NULL DEFAULT 1 COMMENT 'ทำสัญญารอบที่',
  `company_id` varchar(50) NOT NULL COMMENT 'ผู้รับจ้าง/คู่สัญญา',
  `contract_amount` decimal(15,2) NOT NULL COMMENT 'วงเงินตามสัญญา',
  `signed_date` date DEFAULT NULL COMMENT 'วันลงนามสัญญา',
  `start_date` date DEFAULT NULL COMMENT 'วันที่เริ่มต้นสัญญา',
  `end_date` date DEFAULT NULL COMMENT 'วันที่สิ้นสุดสัญญา',
  `contract_duration` varchar(100) DEFAULT NULL COMMENT 'ระยะเวลาตามสัญญา',
  `warranty_period` varchar(100) DEFAULT NULL COMMENT 'ระยะเวลารับประกันผลงาน',
  `payment_phases` int(11) NOT NULL DEFAULT 1 COMMENT 'จำนวนงวดงาน/เงิน',
  `remaining_budget` decimal(15,2) DEFAULT NULL COMMENT 'งบคงเหลือหลังลงนามสัญญา',
  `notes` text DEFAULT NULL COMMENT 'หมายเหตุ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางข้อมูลสัญญาและการจัดจ้าง';

--
-- Dumping data for table `contracts`
--

INSERT INTO `contracts` (`contract_no`, `project_id`, `contract_round`, `company_id`, `contract_amount`, `signed_date`, `start_date`, `end_date`, `contract_duration`, `warranty_period`, `payment_phases`, `remaining_budget`, `notes`) VALUES
('13/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000241', 1, 'KCM2569012', 1065000.00, '2025-10-20', '2025-10-01', '2026-09-30', NULL, NULL, 4, 0.00, NULL),
('14/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000238', 1, 'KCM2569012', 1800000.00, '2025-10-20', '2025-10-01', '2026-09-30', NULL, NULL, 4, 0.00, NULL),
('15/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000237', 1, 'KCM2569012', 1320000.00, '2025-10-20', '2025-10-01', '2026-09-30', NULL, NULL, 4, 0.00, NULL),
('16/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000239', 1, 'KCM2569012', 810000.00, '2025-10-20', '2025-10-01', '2026-09-30', NULL, NULL, 4, 0.00, NULL),
('17/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000195', 1, 'KCM2569004', 888000.00, '2025-10-20', '2025-10-01', '2026-09-30', NULL, NULL, 12, 12000.00, NULL),
('18/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000192', 1, 'KCM2569001', 1486800.00, '2025-10-20', '2025-10-01', '2026-09-30', NULL, NULL, 12, 3200.00, NULL),
('19/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000235', 1, 'KCM2569001', 1866000.00, '2025-10-20', '2025-10-01', '2026-09-30', NULL, NULL, 12, 1134000.00, NULL),
('2/2569\r\n ลว. 16 ต.ค. 68', 'PRJIMP000191', 1, 'KCM2569026', 18256939.00, '2025-10-16', '2025-10-01', '2026-09-30', NULL, NULL, 12, 8031661.00, NULL),
('2/2569\r\nลว 6 ม.ค. 69', 'PRJIMP000233', 1, 'KCM2569048', 7178000.00, '2026-01-06', '2026-01-07', '2026-06-05', NULL, NULL, 2, 721000.00, NULL),
('21/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000250', 1, 'KCM2569031', 224700.00, '2025-10-21', '2025-10-01', '2026-09-30', NULL, NULL, 4, 0.00, NULL),
('22/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000252', 1, 'KCM2569049', 48150.00, '2025-10-21', '2025-10-01', '2026-09-30', NULL, NULL, 3, 0.00, NULL),
('23/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000236', 1, 'KCM2569011', 600000.00, '2025-10-21', '2025-10-01', '2026-03-31', NULL, NULL, 2, 0.00, NULL),
('26/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000251', 1, 'KCM2569014', 109150.00, '2025-10-21', '2025-10-01', '2026-09-30', NULL, NULL, 4, 0.00, NULL),
('27/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000196', 1, 'KCM2569005', 179000.00, '2025-10-22', '2025-10-01', '2026-09-30', NULL, NULL, 3, 0.00, NULL),
('28/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000240', 1, 'KCM2569013', 971000.00, '2025-10-22', '2025-10-01', '2026-09-30', NULL, NULL, 4, 0.00, NULL),
('29/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000197', 1, 'KCM2569006', 275000.00, '2025-10-22', '2025-10-01', '2026-09-30', NULL, NULL, 4, 0.00, NULL),
('3/2569\r\nลว. 8 ม.ค. 69', 'PRJIMP000232', 1, 'KCM2569017', 10753500.00, '2026-01-08', '2026-01-09', '2026-05-08', NULL, NULL, 2, 42800.00, NULL),
('30/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000198', 1, 'KCM2569007', 481500.00, '2025-10-22', '2025-10-01', '2026-09-30', NULL, NULL, 4, 0.00, NULL),
('33/2569\r\nลว. 25 พ.ย. 68', 'PRJIMP000193', 1, 'KCM2569051', 1082000.00, '2025-11-25', '2025-12-01', '2026-09-30', NULL, NULL, 10, 218000.00, 'ถ้าลดจากขออนุมัติดำเนินการ \r\n (ครั้งที่ 2 : 1,083,300 บาท) \r\n ลดลงไป 1,300 บาท'),
('36/2569\r\nลว. 8 ธ.ค. 68', 'PRJIMP000234', 1, 'KCM2569044', 1300000.00, '2025-12-08', '2025-12-09', '2026-08-05', NULL, NULL, 3, 55600.00, NULL),
('37/2569\r\nลว. 22 ธ.ค. 68', 'PRJIMP000254', 1, 'KCM2569012', 5800000.00, '2025-12-22', '2025-12-23', '2026-09-18', NULL, NULL, 3, 100000.00, NULL),
('38/2569\r\nลว. 26 ธ.ค. 68', 'PRJIMP000242', 1, 'KCM2569012', 1612500.00, '2025-12-26', '2026-01-01', '2026-09-30', NULL, NULL, 3, 0.00, NULL),
('4/2569\r\nลว 18 ธ.ค. 68', 'PRJIMP000257', 1, 'KCM2569018', 4785000.00, '2025-12-18', '2025-12-19', '2026-01-17', NULL, NULL, 1, 24500.00, NULL),
('40/2569\r\nลว. 28 ม.ค. 69', 'PRJIMP000253', 1, 'KCM2569025', 6945000.00, '2026-01-15', '2026-01-29', '2026-09-25', NULL, NULL, 3, 1205000.00, NULL),
('41/2569\r\nลว. 28 ม.ค. 69', 'PRJIMP000255', 1, 'KCM2569025', 4125000.00, '2026-01-28', '2026-01-29', '2026-08-26', NULL, NULL, 3, 875000.00, NULL),
('5/2569\r\nลว 22 ธ.ค. 68', 'PRJIMP000258', 1, 'KCM2569004', 870829.00, '2025-12-22', '2025-12-13', '2026-02-20', NULL, NULL, 1, 406571.00, NULL),
('8/2569\r\n ลว. 17 ต.ค. 68', 'PRJIMP000194', 1, 'KCM2569003', 3190000.00, '2025-10-17', '2025-10-01', '2026-09-30', NULL, NULL, 4, 20000.00, NULL),
('9/2569\r\n ลว. 17 ต.ค. 68', 'PRJIMP000256', 1, 'KCM2569016', 33400000.00, '2025-10-17', '2025-10-01', '2026-09-30', NULL, NULL, 12, 200000.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employees_id` varchar(50) NOT NULL COMMENT 'รหัสบุคลากร',
  `first_name` varchar(100) NOT NULL COMMENT 'ชื่อ',
  `last_name` varchar(100) NOT NULL COMMENT 'นามสกุล',
  `resp_group_id` varchar(50) DEFAULT NULL COMMENT 'รหัสกลุ่มงานที่สังกัด'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางข้อมูลบุคลากร';

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employees_id`, `first_name`, `last_name`, `resp_group_id`) VALUES
('EPY2569001', 'นางเดือนเพ็ญ', 'กรองมาลัย', 'RSG2569001'),
('EPY2569002', 'นางสาวนิศาชล', 'ศศานนท์', 'RSG2569002'),
('EPY2569003', 'นางเมตติยา', 'มหารมณ์', 'RSG2569003'),
('EPY2569004', 'นางสาววิไลวัลย์', 'โพนสัย', 'RSG2569004'),
('EPY2569005', 'นางรุ่งทิพย์', 'กลางคาร', 'RSG2569005'),
('EPY2569006', 'นายนพดล', 'จันทรวาณิชย์กุล', 'RSG2569006'),
('EPY2569007', 'นายสมเจตน์', 'ศรีนคร', 'RSG2569007'),
('EPY2569008', 'นางสาวรพิชณ์ตา', 'ประเทศ', 'RSG2569004'),
('EPY2569009', 'นางนิตยา', 'ประสงค์สุข', 'RSG2569007'),
('EPY2569010', 'นายสุเทพ', 'คล้ายสถาพร', 'RSG2569005'),
('EPY2569011', 'นางสาวสุวคนธ์', 'เจียรณัย', 'RSG2569003'),
('EPY2569012', 'นางสาวปุญชรัสมิ์', 'สว่างประเสริฐ', 'RSG2569007'),
('EPY2569013', 'นางนัทธินี', 'ธีรพรวงษ์งามดี', 'RSG2569005'),
('EPY2569014', 'นางสาวกัญญ์พิดา', 'นพอมรพิทักษ์', 'RSG2569004'),
('EPY2569015', 'นายภาณุพันธ์', 'เชื้อแถว', 'RSG2569003'),
('EPY2569016', 'นางสาวนริศรา', 'กาฬมาตย์', 'RSG2569003'),
('EPY2569017', 'นางสาวไพลิน', 'พิพัฒน์กุลชีวิน', 'RSG2569006'),
('EPY2569018', 'นางสาวณาตยา', 'เที่ยงตรง', 'RSG2569006'),
('EPY2569019', 'นางสาวกนกวรรณ', 'ตันบุรินทร์ทิพย์', 'RSG2569007'),
('EPY2569020', 'นางสาวณัฏฐ์ชุดา', 'พิยะ', 'RSG2569005'),
('EPY2569021', 'นายคณิน', 'โยธานัก', 'RSG2569004'),
('EPY2569022', 'นายสุระ', 'เกียรติวิทยากุล', 'RSG2569006'),
('EPY2569023', 'นางสาวอาภาสินี', 'มหารัตนวงศ์', 'RSG2569007'),
('EPY2569024', 'นายซารีฟ', 'มะนุง', 'RSG2569005'),
('EPY2569025', 'นายคณพล', 'จันทร์สงเคราะห์', 'RSG2569008'),
('EPY2569026', 'นายสุทธิชัย', 'บุริมจิตต์', 'RSG2569008'),
('EPY2569027', 'นางภัททิยา', 'วะระทรัพย์', 'RSG2569009'),
('EPY2569028', 'นายสำเนา', 'พันธุ์โสม', 'RSG2569008'),
('EPY2569029', 'นางเนตรนภา', 'ศรีอำไพ', 'RSG2569008'),
('EPY2569030', 'นายชาติชาย', 'จันฤาไชย', 'RSG2569008'),
('EPY2569031', 'นางสาวทัศนีย์', 'ปะโมนะกัง', 'RSG2569009'),
('EPY2569032', 'นางสาวฐิติยา', 'ศรีทิพย์', 'RSG2569006'),
('EPY2569033', 'นางสาวอังค์วรา', 'วงษาไชย', 'RSG2569006'),
('EPY2569034', 'นายธนาวุฒิ', 'นาคสังข์', 'RSG2569004'),
('EPY2569035', 'นายธีระ', 'สุวรรณสุขโรจน์', 'RSG2569009'),
('EPY2569036', 'นางสาวธรณ์ธันย์', 'บุญมีสง่า', 'RSG2569008'),
('EPY2569037', 'นายจีรศักดิ์', 'อ่ำตระกูล', 'RSG2569010'),
('EPY2569038', 'นางสาววิรงรอง', 'เนียมถนอม', 'RSG2569010'),
('EPY2569039', 'นางสาวศิริลักษณ์', 'รุ่งเรืองกุลดิษฐ์', 'RSG2569010'),
('EPY2569040', 'นางสาวอำภาพร', 'ใจป้อ', 'RSG2569010'),
('EPY2569041', 'นางสาวจาริณีย์', 'เพชรเล็ก', 'RSG2569010'),
('EPY2569042', 'นางสาวพัชมณ', 'สุฤทธิ์', 'RSG2569010'),
('EPY2569043', 'นางสาวมาลินี', 'เชยเอี่ยม', 'RSG2569010'),
('EPY2569044', 'นางสาวจารุวรรณ', 'รุ่งสอาด', 'RSG2569010'),
('EPY2569045', 'นางสาวอรชุมา', 'เรืองไทย', 'RSG2569010'),
('EPY2569046', 'นางสาวธันยรัศม์', 'สุวรรณศรี', 'RSG2569010'),
('EPY2569047', 'นางสาวปิยากร', 'นาคอมร', 'RSG2569011'),
('EPY2569048', 'นางสาววัฒนมน', 'สินธพานนท์', 'RSG2569011'),
('EPY2569049', 'นางจุฑารัตน์', 'ชมภูรัตน์', 'RSG2569012'),
('EPY2569050', 'นางสาววรวีย์', 'จิตคง', 'RSG2569012'),
('EPY2569051', 'นางสาวกานต์รวี', 'เดชน้อย', 'RSG2569012'),
('EPY2569052', 'นายวัชรินทร์', 'วงค์เตปิน', 'RSG2569012'),
('EPY2569053', 'นางสาวอินทร์ธิดา', 'จารุจันทร์', 'RSG2569012'),
('EPY2569054', 'นางสาวสุพรรษา', 'ไกรสถิตย์', 'RSG2569013'),
('EPY2569055', 'นางสาวพรรณวรัชญ์', 'ยมสวัสดิ์', 'RSG2569013'),
('EPY2569056', 'นางสาวเกษราภรณ์', 'เซ่งสีส่ง', 'RSG2569013'),
('EPY2569057', 'นางสาวชุติมาศ', 'มนูรัตนปกรณ์', 'RSG2569013'),
('EPY2569058', 'นางสาวศิริพร', 'ปานศิลา', 'RSG2569013'),
('EPY2569059', 'นางพรรณพิไล', 'โพนทองถิ่น', 'RSG2569014'),
('EPY2569060', 'นางสาวรุ่งทิพย์', 'ดอกแย้ม', 'RSG2569014'),
('EPY2569061', 'นายสหภาพ', 'เสริฐผล', 'RSG2569015'),
('EPY2569062', 'นายชัยรัตน์', 'บุญส่ง', 'RSG2569016'),
('EPY2569063', 'นางสาวนภาพร', 'ธรธรรม', 'RSG2569016'),
('EPY2569064', 'นางศิริภา', 'กุลดิลก', 'RSG2569016'),
('EPY2569065', 'นางสาวจารุนันท์', 'เนติวิเชียร', 'RSG2569016'),
('EPY2569066', 'นางสายสุดา', 'พานย้อย', 'RSG2569016'),
('EPY2569067', 'นางชญานิศ', 'พูนวรรณกุล', 'RSG2569016'),
('EPY2569068', 'นางสาวยุวดี', 'จันทร์ประสิทธิ์', 'RSG2569016'),
('EPY2569069', 'นางอมรศิริ', 'บัวเงิน', 'RSG2569016'),
('EPY2569070', 'นางสาวอิงค์สนิษฐา', 'ผดุงศิลป์', 'RSG2569016'),
('EPY2569071', 'นายชยพล', 'เรืองเพ็ง', 'RSG2569016'),
('EPY2569072', 'นายวรกิจ', 'อิทธิวันทยะกูล', 'RSG2569016'),
('EPY2569073', 'นายทรงพล', 'สังข์รุ่ง', 'RSG2569016'),
('EPY2569074', 'นางสาวฐิติมนต์', 'วิทูภาสกาญจน์', 'RSG2569017'),
('EPY2569075', 'นายลือชา', 'ชูเชิด', 'RSG2569017'),
('EPY2569076', 'นายอภิชัย', 'เพียรพานิชย์', 'RSG2569018'),
('EPY2569077', 'นายธรรมศักดิ์', 'สุขวิสุทธิ์', 'RSG2569018'),
('EPY2569078', 'นายบัณฑิต', 'แก้วงอก', 'RSG2569019'),
('EPY2569079', 'นายณัฐพงษ์', 'พินทอง', 'RSG2569019'),
('EPY2569080', 'นางสาวธีรชญาน์', 'และมาน', 'RSG2569020'),
('EPY2569081', 'นายกิตติภัททิก์', 'จิตรโรจนรักษ์', 'RSG2569020'),
('EPY2569082', 'นางปานรดา', 'คุวานนท์', 'RSG2569020'),
('EPY2569083', 'นายณัฏฐกิตติ์', 'มหามิตร', 'RSG2569005'),
('EPY2569084', 'นายธีรพงษ์', 'โสจรัญรัตนกุล', 'RSG2569005'),
('EPY2569085', 'นางสาวคัมภีรดา', 'ภู่ทอง', 'RSG2569021'),
('EPY2569086', 'นายประมวล', 'ยิ่งยง', 'RSG2569021'),
('EPY2569087', 'นายทสณ์พสิษฐ์', 'โรจนพฤกษ์', 'RSG2569021'),
('EPY2569088', 'นายณัฐวุฒิ', 'สุคนธบารมี', 'RSG2569022'),
('EPY2569089', 'นางสาวทิพย์เกษม', 'เมฆจรูญ', 'RSG2569022');

-- --------------------------------------------------------

--
-- Table structure for table `group_project`
--

CREATE TABLE `group_project` (
  `project_group_id` varchar(50) NOT NULL COMMENT 'รหัสกลุ่มโครงการ',
  `project_group_name` varchar(255) NOT NULL COMMENT 'ชื่อกลุ่มโครงการ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางกลุ่มโครงการ';

--
-- Dumping data for table `group_project`
--

INSERT INTO `group_project` (`project_group_id`, `project_group_name`) VALUES
('GPD2569001', 'ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)'),
('GPD2569002', 'ค่าสาธารณูปโภค (ค่าบริการสื่อสารและโทรคมนาคม)'),
('GPD2569003', 'ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)'),
('GPD2569004', 'จ้างที่ปรึกษา'),
('GPD2569005', 'ค่าครุภัณฑ์ (ครุภัณฑ์โฆษณาและเผยแพร่)'),
('GPD2569006', 'งบอื่น'),
('GPD2569007', 'ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (โครงการบริหารจัดการระบบบูรณาการสารสนเทศและฐานข้อมูล (Cloud และ DR Site) และเช่าใช้บริการซอฟต์แวร์สำหรับการปฏิบัติงาน)'),
('GPD2569008', 'เช่า'),
('GPD2569009', 'ไม่ได้อยู่ในรายการจัดสรร');

-- --------------------------------------------------------

--
-- Table structure for table `imple_methods`
--

CREATE TABLE `imple_methods` (
  `imple_method_id` varchar(50) NOT NULL COMMENT 'รหัสวิธีดำเนินการ',
  `imple_method_name` varchar(255) NOT NULL COMMENT 'ชื่อวิธีดำเนินการ (เช่น e-Bidding, เฉพาะเจาะจง)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางวิธีดำเนินการจัดซื้อจัดจ้าง';

--
-- Dumping data for table `imple_methods`
--

INSERT INTO `imple_methods` (`imple_method_id`, `imple_method_name`) VALUES
('IMP2569001', 'e-bidding'),
('IMP2569002', 'คัดเลือก'),
('IMP2569003', 'เฉพาะเจาะจง (ข)'),
('IMP2569004', 'เฉพาะเจาะจง (ค)'),
('IMP2569005', 'ประกาศเชิญชวนทั่วไป'),
('IMP2569006', '-');

-- --------------------------------------------------------

--
-- Table structure for table `procurement_plans`
--

CREATE TABLE `procurement_plans` (
  `procurement_id` int(11) NOT NULL,
  `project_id` varchar(50) NOT NULL COMMENT 'รหัสโครงการ',
  `fiscal_year_committee` int(11) DEFAULT NULL COMMENT 'คณะกรรมการปีงบประมาณ',
  `approval_in_principle_letter` varchar(100) DEFAULT NULL COMMENT 'เลขที่หนังสืออนุมัติหลักการ',
  `draft_approval_and_committee_letter` varchar(100) DEFAULT NULL COMMENT 'หนังสืออนุมัติหลักการ + แต่งตั้ง คกก. (ร่าง)',
  `draft_approval_letter` varchar(100) DEFAULT NULL COMMENT 'หนังสือเห็นชอบ (ร่าง)',
  `procurement_approval_letter` varchar(100) DEFAULT NULL COMMENT 'หนังสืออนุมัติจ้าง',
  `draft_announcement_start_date` date DEFAULT NULL COMMENT 'เผยแพร่ร่างประกาศฯ วันที่เริ่ม',
  `draft_announcement_end_date` date DEFAULT NULL COMMENT 'เผยแพร่ร่างประกาศฯ วันที่สิ้นสุด',
  `commenter` text DEFAULT NULL COMMENT 'ผู้แสดงความคิดเห็น',
  `feedback_report` text DEFAULT NULL COMMENT 'รายงานผลแสดงความคิดเห็น',
  `submission_date` date DEFAULT NULL COMMENT 'วันยื่นข้อเสนอ',
  `proposed_contract_amount` decimal(15,2) DEFAULT NULL COMMENT 'วงเงินที่จะลงนามในสัญญา',
  `appellant` text DEFAULT NULL COMMENT 'ผู้ยื่นอุทธรณ์',
  `tor_drafting_committee_ref` varchar(255) DEFAULT NULL COMMENT 'แหล่งอ้างอิงคำสั่งแต่งตั้งคณะกรรมการร่าง (TOR)',
  `evaluation_committee_ref` varchar(255) DEFAULT NULL COMMENT 'แหล่งอ้างอิงคำสั่งแต่งตั้งคณะกรรมการพิจารณาผล',
  `inspection_committee_ref` varchar(255) DEFAULT NULL COMMENT 'แหล่งอ้างอิงคำสั่งแต่งตั้งคณะกรรมการตรวจรับ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางกระบวนการจัดซื้อจัดจ้าง';

--
-- Dumping data for table `procurement_plans`
--

INSERT INTO `procurement_plans` (`procurement_id`, `project_id`, `fiscal_year_committee`, `approval_in_principle_letter`, `draft_approval_and_committee_letter`, `draft_approval_letter`, `procurement_approval_letter`, `draft_announcement_start_date`, `draft_announcement_end_date`, `commenter`, `feedback_report`, `submission_date`, `proposed_contract_amount`, `appellant`, `tor_drafting_committee_ref`, `evaluation_committee_ref`, `inspection_committee_ref`) VALUES
(1, 'PRJIMP000190', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1204\r\n ลว. 24 ก.ค. 68', 'ที่ พณ 0204/1254\r\n ลว. 1 ส.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1329\r\n ลว. 8 ส.ค. 68', '2025-08-15', '2025-08-20', 'ไม่มีข้อวิจารณ์', '-', '2025-08-29', 3399600.00, '11/9/68 -\r\n19/9/68', 'https://ictcdrive.moc.go.th/s/5YeqNG47WJQZYX9', 'https://ictcdrive.moc.go.th/s/W3M47MyYp27Q5cx', 'https://ictcdrive.moc.go.th/s/W3M47MyYp27Q5cx'),
(2, 'PRJIMP000191', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1203\r\n ลว. 24 ก.ค. 68', 'ที่ พณ 0204/1310\r\n ลว. 6 ส.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1371\r\n ลว. 14 ส.ค. 68', '2025-08-19', '2025-08-22', 'ไม่มีข้อวิจารณ์', '-', '2025-09-11', 18256939.00, '24/9/68 -\r\n3/10/68', 'https://ictcdrive.moc.go.th/s/L7X6gKNpJiry68G', 'https://ictcdrive.moc.go.th/s/kMtr8C26T9rxEi7', 'https://ictcdrive.moc.go.th/s/kMtr8C26T9rxEi7'),
(3, 'PRJIMP000192', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1201\r\n ลว. 24 ก.ค. 68', 'ที่ พณ 0204/1323\r\n ลว. 8 ส.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1398\r\n ลว. 15 ส.ค. 68', '2025-08-19', '2025-08-22', 'ไม่มีข้อวิจารณ์', '-', '2025-09-02', 1486800.00, '12/9/68 -\r\n22/9/68', NULL, 'https://ictcdrive.moc.go.th/s/mQQfDntkPHW9CZn', 'https://ictcdrive.moc.go.th/s/mQQfDntkPHW9CZn'),
(4, 'PRJIMP000193', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1950\r\n ลว. 21 ต.ค. 68\r\n ดำเนินการ 1,083,300 บาท (ระยะเวลา 10 เดือน)', 'ที่ พณ 0204/1989\r\n ลว. 30 ต.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/2014\r\n ลว. 3 พ.ย. 68', NULL, NULL, '-', '-', '2025-11-13', 1082000.00, '22/9/68 -\r\n30/9/68', NULL, 'https://ictcdrive.moc.go.th/s/m2PgxX6692q4fN6', 'https://ictcdrive.moc.go.th/s/m2PgxX6692q4fN6'),
(5, 'PRJIMP000194', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1199\r\n ลว. 24 ก.ค. 68', 'ที่ พณ 0204/1370\r\n ลว. 14 ส.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1414\r\n ลว. 20 ส.ค. 68', '2025-08-21', '2025-08-26', 'ไม่มีข้อวิจารณ์', '-', '2025-09-04', 3190000.00, '17/9/68 -\r\n25/9/68', 'https://ictcdrive.moc.go.th/s/pkyrZdpbF4gxcBM', 'https://ictcdrive.moc.go.th/s/3QwwpqfTBT4TySX', 'https://ictcdrive.moc.go.th/s/3QwwpqfTBT4TySX'),
(6, 'PRJIMP000195', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1198\r\n ลว. 24 ก.ค. 68', 'ที่ พณ 0204/1279\r\n ลว. 5 ส.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1345\r\n ลว. 13 ส.ค. 68', '2025-08-14', '2025-08-19', 'ไม่มีข้อวิจารณ์', '-', '2025-08-27', 888000.00, '8/9/68 -\r\n16/9/68', NULL, 'https://ictcdrive.moc.go.th/s/kQF7cg24JxANRbc', 'https://ictcdrive.moc.go.th/s/kQF7cg24JxANRbc'),
(7, 'PRJIMP000196', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วน\r\n ที่ พณ 0204/1235\r\n ลว. 31 ก.ค. 68', 'ที่ พณ 0204/1420\r\n ลว. 20 ส.ค. 68', 'ที่ พณ 0204/1501\r\n ลว. 29 ส.ค. 68', NULL, NULL, '-', '-', NULL, 179000.00, '-', 'https://ictcdrive.moc.go.th/s/Mc3ek6rQ8Zk2Xoo', '-', 'https://ictcdrive.moc.go.th/s/QzN3ojqkwwo3AsY'),
(8, 'PRJIMP000197', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วน\r\n ที่ พณ 0204/1236\r\n ลว. 31 ก.ค. 68', 'ที่ พณ 0204/1351\r\n ลว. 13 ส.ค. 68', 'ที่ พณ 0204/1449\r\n ลว. 22 ส.ค. 68', NULL, NULL, '-', '-', NULL, 275000.00, '-', 'https://ictcdrive.moc.go.th/s/ci9j7qkaLNrjWmg', '-', 'https://ictcdrive.moc.go.th/s/FxaWHPzXQFt2dtQ'),
(9, 'PRJIMP000198', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วน\r\n ที่ พณ 0204/1237\r\n ลว. 31 ก.ค. 68', 'ที่ พณ 0204/1349\r\n ลว. 13 ส.ค. 68', 'ที่ พณ 0204/1448\r\n ลว. 22 ส.ค. 68', NULL, NULL, '-', '-', NULL, 481500.00, '-', 'https://ictcdrive.moc.go.th/s/WfQGBiK86QMpyDT', '-', 'https://ictcdrive.moc.go.th/s/WAAPwonXygJZkaw'),
(10, 'PRJIMP000230', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ที่ พณ 0204/1280\r\n ลว. 5 ส.ค. 68', 'ที่ พณ 0204/1591\r\n ลว. 9 ก.ย. 68', 'ที่ พณ 0204/1700\r\n ลว. 19 ก.ย. 68', '2025-09-26', '2025-10-01', 'มีผู้วิจารณ์ร่าง', 'ไม่ปรับปรุง', '2025-11-19', 14112313.35, '15/12/68 -  \r\n23/12/68', 'https://ictcdrive.moc.go.th/s/nHKAWkJrCAwfqSF', 'https://ictcdrive.moc.go.th/s/p88ATj2RD3S53yz', 'https://ictcdrive.moc.go.th/s/p88ATj2RD3S53yz'),
(11, 'PRJIMP000231', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ที่ พณ 0204/1280\r\n ลว. 5 ส.ค. 68', 'ที่ พณ 0204/1591\r\n ลว. 9 ก.ย. 68', 'ที่ พณ 0204/1700\r\n ลว. 19 ก.ย. 68', '2025-09-26', '2025-10-01', 'มีผู้วิจารณ์ร่าง', 'ไม่ปรับปรุง', '2025-11-19', 14112313.35, '15/12/68 -  \r\n23/12/68', 'https://ictcdrive.moc.go.th/s/nHKAWkJrCAwfqSF', 'https://ictcdrive.moc.go.th/s/p88ATj2RD3S53yz', 'https://ictcdrive.moc.go.th/s/p88ATj2RD3S53yz'),
(12, 'PRJIMP000232', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ที่ พณ 0204/1281\r\n ลว. 5 ส.ค. 68', 'ที่ พณ 0204/1554\r\n ลว. 4 ก.ย. 68', 'ที่ พณ 0204/1699\r\n ลว. 19 ก.ย. 68', '2025-10-31', '2025-11-05', 'ไม่มีข้อวิจารณ์', '-', '2025-11-25', 10753500.00, '16/12/68 -\r\n24/12/68', NULL, 'https://ictcdrive.moc.go.th/s/Q5EoWcsAj5wXxZo', 'https://ictcdrive.moc.go.th/s/Q5EoWcsAj5wXxZo'),
(13, 'PRJIMP000233', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ที่ พณ 0204/1282\r\n ลว. 5 ส.ค. 68', 'ที่ พณ 0204/1590\r\n ลว. 9 ก.ย. 68', 'ที่ พณ 0204/1710\r\n ลว. 19 ก.ย. 68', '2025-09-26', '2025-10-01', 'มีผู้วิจารณ์ร่าง', 'ไม่ปรับปรุง', '2025-11-17', 7178000.00, '4/12/68 -\r\n16/12/68', 'https://ictcdrive.moc.go.th/s/sjaCB9X7PN7BKsA', 'https://ictcdrive.moc.go.th/s/yPTNNiC3N3rAKij', 'https://ictcdrive.moc.go.th/s/yPTNNiC3N3rAKij'),
(14, 'PRJIMP000234', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ที่ พณ 0204/1384\r\n ลว. 14 ส.ค. 68', 'ที่ พณ 0204/1739\r\n ลว. 23 ก.ย. 68', 'ที่ พณ 0204/1789\r\n ลว. 29 ก.ย. 68', '2025-10-15', '2025-10-22', '-', '-', '2025-10-24', 1300000.00, '19/11/68 -\r\n27/11/68', 'https://ictcdrive.moc.go.th/s/6gpqLjKqmHRBXLt', 'https://ictcdrive.moc.go.th/s/zGjKedzdnBztJim', 'https://ictcdrive.moc.go.th/s/zGjKedzdnBztJim'),
(15, 'PRJIMP000235', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1197\r\n ลว. 24 ก.ค. 68', 'ที่ พณ 0204/1320\r\n ลว. 7 ส.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1373\r\n ลว. 14 ส.ค. 68', '2025-08-19', '2025-08-22', '-', '-', '2025-09-02', 1866000.00, '17/9/68 -\r\n25/9/68', 'https://ictcdrive.moc.go.th/s/q6CzfiNQWPCjZAx', 'https://ictcdrive.moc.go.th/s/6WLtCJXoYws2xR2', 'https://ictcdrive.moc.go.th/s/6WLtCJXoYws2xR2'),
(16, 'PRJIMP000236', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1230\r\n ลว. 31 ก.ค. 68', 'ที่ พณ 0204/1312\r\n ลว. 7 ส.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1396\r\n ลว. 15 ส.ค. 68', NULL, NULL, '-', '-', NULL, 600000.00, '-', 'https://ictcdrive.moc.go.th/s/xpJ6HCC8ScMzBmQ', 'https://ictcdrive.moc.go.th/s/C5x3P4n3n8TpFtd', 'https://ictcdrive.moc.go.th/s/C5x3P4n3n8TpFtd'),
(17, 'PRJIMP000237', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1231\r\n ลว. 31 ก.ค. 68', 'ที่ พณ 0204/1314\r\n ลว. 7 ส.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1400\r\n ลว. 18 ส.ค. 68', NULL, NULL, '-', '-', NULL, 1320000.00, '-', 'https://ictcdrive.moc.go.th/s/9RSXBKbXxRFRiDk', 'https://ictcdrive.moc.go.th/s/dGkJ2PoQYZSaSeY', 'https://ictcdrive.moc.go.th/s/dGkJ2PoQYZSaSeY'),
(18, 'PRJIMP000238', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1232\r\n ลว. 31 ก.ค. 68', 'ที่ พณ 0204/1346\r\n ลว. 13 ส.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1428\r\n ลว. 21 ส.ค. 68', NULL, NULL, '-', '-', NULL, 1800000.00, '-', 'https://ictcdrive.moc.go.th/s/tRyZMS7ekpsDWR5', 'https://ictcdrive.moc.go.th/s/iHDywfCBko3BRFP', 'https://ictcdrive.moc.go.th/s/iHDywfCBko3BRFP'),
(19, 'PRJIMP000239', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1234\r\n ลว. 31 ก.ค. 68', 'ที่ พณ 0204/1352\r\n ลว. 13 ส.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1429\r\n ลว. 21 ส.ค. 68', NULL, NULL, '-', '-', NULL, 810000.00, '-', 'https://ictcdrive.moc.go.th/s/ZNe78CD4WDKsXJx', 'https://ictcdrive.moc.go.th/s/ndn2yxMtegRZzSd', 'https://ictcdrive.moc.go.th/s/ndn2yxMtegRZzSd'),
(20, 'PRJIMP000240', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1241\r\n ลว. 31 ก.ค. 68', 'ที่ พณ 0204/1408\r\n ลว. 19 ส.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1470\r\n ลว. 26 ส.ค. 68', NULL, NULL, '-', '-', NULL, 971000.00, '-', 'https://ictcdrive.moc.go.th/s/RGwNcyL87gywP9S', 'https://ictcdrive.moc.go.th/s/fwGRy8s9xfPz5b7', 'https://ictcdrive.moc.go.th/s/fwGRy8s9xfPz5b7'),
(21, 'PRJIMP000241', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1233\r\n ลว. 31 ก.ค. 68', 'ที่ พณ 0204/1419\r\n ลว. 20 ส.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1469\r\n ลว. 26 ส.ค. 68', NULL, NULL, '-', '-', NULL, 1065000.00, '-', 'https://ictcdrive.moc.go.th/s/S4BeJaoHzi6bpdw', 'https://ictcdrive.moc.go.th/s/4HcHfc8H8jQjFis', 'https://ictcdrive.moc.go.th/s/4HcHfc8H8jQjFis'),
(22, 'PRJIMP000242', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วน\r\n ที่ พณ 0204/2008\r\n ลว. 3 พ.ย. 68', 'ที่ พณ 0204/.......\r\n ลว. 12 พ.ย. 68', '-', NULL, NULL, '-', '-', NULL, 1612500.00, '-', 'https://ictcdrive.moc.go.th/s/ZHe43xwfHDqFgPW', NULL, NULL),
(23, 'PRJIMP000250', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วน\r\n ที่ พณ 0204/1238\r\n ลว. 31 ก.ค. 68', 'ที่ พณ 0204/1313\r\n ลว. 7 ส.ค. 68', 'ที่ พณ 0204/1415\r\n ลว. 20 ส.ค. 68', NULL, NULL, '-', '-', NULL, 224700.00, '-', 'https://ictcdrive.moc.go.th/s/WPG3tMJs9EyBbTA', '-', 'https://ictcdrive.moc.go.th/s/aTg65sAmLCQtD3E'),
(24, 'PRJIMP000251', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วน\r\n ที่ พณ 0204/1239\r\n ลว. 31 ก.ค. 68', 'ที่ พณ 0204/1348\r\n ลว. 13 ส.ค. 68', 'ที่ พณ 0204/1447\r\n ลว. 22 ส.ค. 68', NULL, NULL, '-', '-', NULL, 109150.00, '-', 'https://ictcdrive.moc.go.th/s/FCfTzWzS2qaNomP', '-', 'https://ictcdrive.moc.go.th/s/PQoo9TWDreJixyY'),
(25, 'PRJIMP000252', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วน\r\n ที่ พณ 0204/1240\r\n ลว. 31 ก.ค. 68', 'ที่ พณ 0204/1350\r\n ลว. 13 ส.ค. 68', 'ที่ พณ 0204/1446\r\n ลว. 22 ส.ค. 68', NULL, NULL, '-', '-', NULL, 48150.00, '-', 'https://ictcdrive.moc.go.th/s/WHHcZkR2SPd7Rz9', '-', 'https://ictcdrive.moc.go.th/s/jZn2BxWRb5cbnQm'),
(26, 'PRJIMP000253', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ที่ พณ 0204/1283\r\n ลว. 5 ส.ค. 68', 'ที่ พณ 0204/2058\r\n ลว. 11 พ.ย. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/2102\r\n ลว. 18 พ.ย. 68', '2025-11-21', '2025-11-26', '-', '-', '2025-12-16', 6945000.00, '9 ม.ค. 69 -\r\n19 ม.ค. 69', 'https://ictcdrive.moc.go.th/s/Y4s7pWfeRHs7fGL', 'https://ictcdrive.moc.go.th/s/xmLagg5n2jtxP5W', 'https://ictcdrive.moc.go.th/s/xmLagg5n2jtxP5W'),
(27, 'PRJIMP000254', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ที่ พณ 0204/1284\r\n ลว. 5 ส.ค. 68', 'ที่ พณ 0204/1738\r\n ลว. 23 ก.ย. 68', 'ที่ พณ 0204/1800\r\n ลว. 29 ก.ย. 68', '2025-10-31', '2025-11-05', '-', '-', '2025-11-21', 5800000.00, '9 ธ.ค. 68 -\r\n18 ธ.ค. 68', 'https://ictcdrive.moc.go.th/s/EAt7TXoTyDfmXCJ', 'https://ictcdrive.moc.go.th/s/DBxMT7NmQEqSBjR', 'https://ictcdrive.moc.go.th/s/DBxMT7NmQEqSBjR'),
(28, 'PRJIMP000255', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ที่ พณ 0204/1285\r\n ลว. 5 ส.ค. 68', 'ที่ พณ 0204/1954\r\n ลว. 22 ก.ย. 68', 'ที่ พณ 0204/1988\r\n ลว. 30 ก.ย. 68', '2025-11-05', '2025-11-10', 'มีผู้วิจารณ์ร่าง', 'ไม่ปรับปรุง', '2025-12-18', NULL, '14 ม.ค. 2569 -\r\n23 ม.ค. 2569', 'https://ictcdrive.moc.go.th/s/SebpzGsCpwxazen', 'https://ictcdrive.moc.go.th/s/643jkiQaCAwZdx5', 'https://ictcdrive.moc.go.th/s/643jkiQaCAwZdx5'),
(29, 'PRJIMP000256', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1202\r\n ลว. 24 ก.ค. 68', 'ที่ พณ 0204/1253\r\n ลว. 1 ส.ค. 68', 'ด่วนที่สุด \r\n ที่ พณ 0204/1333\r\n ลว. 8 ส.ค. 68', '2025-08-15', '2025-08-20', '-', '-', '2025-09-09', 33400000.00, '19 ก.ย. 68 -\r\n29 ก.ย. 68', 'https://ictcdrive.moc.go.th/s/CMFCkNs72ndJsTa', 'https://ictcdrive.moc.go.th/s/CArWiMY5CXt8fke', 'https://ictcdrive.moc.go.th/s/CArWiMY5CXt8fke'),
(30, 'PRJIMP000257', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ที่ พณ 0204/1276\r\n ลว. 5 ส.ค. 68', 'ที่ พณ 0204/1528\r\n ลว. 2 ก.ย. 68', 'ที่ พณ 0204/1601\r\n ลว. 10 ก.ย. 68', '2025-09-17', '2025-09-22', '-', '-', '2025-10-01', 4785000.00, '21 ต.ค. 68 -\r\n30 ต.ค. 68', 'https://ictcdrive.moc.go.th/s/QePT4antERd8ZQy', 'https://ictcdrive.moc.go.th/s/G2JkmayRktTpZM2', 'https://ictcdrive.moc.go.th/s/G2JkmayRktTpZM2'),
(31, 'PRJIMP000258', 2569, 'ด่วนที่สุด \r\n ที่ พณ 0204/1179\r\n ลว. 23 ก.ค. 68', 'ที่ พณ 0204/1286\r\n ลว. 5 ส.ค. 68', 'ที่ พณ 0204/1531\r\n ลว. 2 ก.ย. 68', 'ที่ พณ 0204/1602\r\n ลว. 10 ก.ย. 68', '2025-09-18', '2025-09-23', '-', '-', '2025-10-02', 870829.00, '15 ต.ค. 68 -\r\n24 ต.ค. 68', 'https://ictcdrive.moc.go.th/s/s5f6rG9JT47HC49', 'https://ictcdrive.moc.go.th/s/eFXFXSsywLn3Yyq', 'https://ictcdrive.moc.go.th/s/eFXFXSsywLn3Yyq'),
(32, 'PRJIMP000259', 2569, '-', '-', '-', '-', NULL, NULL, '-', '-', NULL, NULL, '-', NULL, NULL, NULL),
(33, 'PRJIMP000260', 2569, '-', '-', '-', '-', NULL, NULL, '-', '-', NULL, NULL, '-', NULL, NULL, NULL),
(34, 'PRJIMP000261', 2569, '-', '-', '-', '-', NULL, NULL, '-', '-', NULL, 0.00, '-', '-', '-', '-'),
(35, 'PRJIMP000262', 2569, '-', '-', '-', '-', NULL, NULL, '-', '-', NULL, 0.00, '-', '-', '-', '-'),
(36, 'PRJIMP000263', 2569, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL),
(37, 'PRJIMP000264', 2569, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(38, 'PRJIMP000153', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1488000.00, NULL, NULL, NULL, NULL),
(39, 'PRJIMP000154', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 995000.00, NULL, NULL, NULL, NULL),
(40, 'PRJIMP000155', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2800000.00, NULL, NULL, NULL, NULL),
(41, 'PRJIMP000156', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 600000.00, NULL, NULL, NULL, NULL),
(42, 'PRJIMP000157', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 514900.00, NULL, NULL, NULL, NULL),
(43, 'PRJIMP000158', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 275000.00, NULL, NULL, NULL, NULL),
(44, 'PRJIMP000159', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 481500.00, NULL, NULL, NULL, NULL),
(45, 'PRJIMP000160', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 22511542.00, NULL, NULL, NULL, NULL),
(46, 'PRJIMP000161', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 22511542.00, NULL, NULL, NULL, NULL),
(47, 'PRJIMP000162', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 22511542.00, NULL, NULL, NULL, NULL),
(48, 'PRJIMP000163', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3400000.00, NULL, NULL, NULL, NULL),
(49, 'PRJIMP000164', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3400000.00, NULL, NULL, NULL, NULL),
(50, 'PRJIMP000166', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5370000.00, NULL, NULL, NULL, NULL),
(51, 'PRJIMP000165', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5370000.00, NULL, NULL, NULL, NULL),
(52, 'PRJIMP000167', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8453000.00, NULL, NULL, NULL, NULL),
(53, 'PRJIMP000168', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4878000.00, NULL, NULL, NULL, NULL),
(54, 'PRJIMP000169', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1032550.00, NULL, NULL, NULL, NULL),
(55, 'PRJIMP000170', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 930000.00, NULL, NULL, NULL, NULL),
(56, 'PRJIMP000171', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2266800.00, NULL, NULL, NULL, NULL),
(57, 'PRJIMP000172', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2000000.00, NULL, NULL, NULL, NULL),
(58, 'PRJIMP000173', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1200000.00, NULL, NULL, NULL, NULL),
(59, 'PRJIMP000174', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1320000.00, NULL, NULL, NULL, NULL),
(60, 'PRJIMP000175', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1800000.00, NULL, NULL, NULL, NULL),
(61, 'PRJIMP000176', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 742500.00, NULL, NULL, NULL, NULL),
(62, 'PRJIMP000177', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 971000.00, NULL, NULL, NULL, NULL),
(63, 'PRJIMP000178', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 109150.00, NULL, NULL, NULL, NULL),
(64, 'PRJIMP000179', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 48150.00, NULL, NULL, NULL, NULL),
(65, 'PRJIMP000180', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 266250.00, NULL, NULL, NULL, NULL),
(66, 'PRJIMP000181', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 33985000.00, NULL, NULL, NULL, NULL),
(67, 'PRJIMP000182', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 33985000.00, NULL, NULL, NULL, NULL),
(68, 'PRJIMP000183', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8000000.00, NULL, NULL, NULL, NULL),
(69, 'PRJIMP000184', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4910000.00, NULL, NULL, NULL, NULL),
(70, 'PRJIMP000186', 2568, '-', '-', '-', '-', NULL, NULL, '-', '-', NULL, 1032550.00, '-', '-', '-', '-'),
(71, 'PRJIMP000187', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(72, 'PRJIMP000188', 2568, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(73, 'PRJIMP000265', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1549\r\nลว. 17 ส.ค. 69', 'ที่ พณ \r\n0204/1623\r\nลว. 25 ส.ค. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1698\r\nลว. 31 ส.ค. 69', NULL, '2026-09-04', NULL, NULL, '1969-09-15', 3000000.00, NULL, 'https://ictcdrive.moc.go.th/s/eY6rEj8NXm8LeFc', NULL, NULL),
(74, 'PRJIMP000266', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1548\r\nลว. 17 ส.ค. 69', 'ที่ พณ \r\n0204/1632\r\nลว. 25 ส.ค. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1722\r\nลว. 2 ก.ย. 69', NULL, '2026-09-08', NULL, NULL, '1969-09-17', NULL, NULL, 'https://ictcdrive.moc.go.th/s/ySXZgcNR7fiYaR6', 'https://ictcdrive.moc.go.th/s/Wjfb3LXTwfXByCF', NULL),
(75, 'PRJIMP000267', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1547\r\nลว. 17 ส.ค. 69', 'ที่ พณ \r\n0204/1664\r\nลว. 27 ส.ค. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1700\r\nลว. 1 ก.ย. 69', NULL, '2026-09-08', NULL, NULL, '1969-09-17', 1300000.00, NULL, 'https://ictcdrive.moc.go.th/s/Ao54MgJBq2Tyo6M', 'https://ictcdrive.moc.go.th/s/p5kQ9RxiSzS82Lg', NULL),
(76, 'PRJIMP000268', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1546\r\nลว. 17 ส.ค. 69', 'ที่ พณ \r\n0204/1657\r\nลว. 26 ส.ค. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1735\r\nลว. 3 ก.ย. 69', NULL, '2026-09-08', NULL, NULL, '1969-09-17', 898000.00, NULL, 'https://ictcdrive.moc.go.th/s/rLLPA6ex8XDdFCr', 'https://ictcdrive.moc.go.th/s/xo5MCgLMzAbXre6', NULL),
(77, 'PRJIMP000269', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1636\r\nลว. 26 ส.ค. 69', 'ที่ พณ \r\n0204/1702\r\nลว. 1 ก.ย. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1744\r\nลว. 4 ก.ย. 69', NULL, NULL, NULL, NULL, NULL, 481500.00, NULL, NULL, NULL, NULL),
(78, 'PRJIMP000270', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1638\r\nลว. 26 ส.ค. 69', 'ด่วน\r\nที่ พณ 0201/2464\r\nลว. 3 ก.ย. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1806\r\nลว. 9 ก.ย. 69', NULL, NULL, NULL, NULL, NULL, 275000.00, NULL, NULL, NULL, NULL),
(79, 'PRJIMP000271', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1639\r\nลว. 26 ส.ค. 69', 'ที่ พณ \r\n0204/1742\r\nลว. 3 ก.ย. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1804\r\nลว. 9 ก.ย. 69', NULL, NULL, NULL, NULL, NULL, 229000.00, NULL, NULL, NULL, NULL),
(80, 'PRJIMP000272', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1640\r\nลว. 26 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1995\r\nลว. 29 ก.ย. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/2005\r\nลว. 30 ก.ย. 69', NULL, NULL, NULL, NULL, NULL, 203900.00, NULL, NULL, NULL, NULL),
(81, 'PRJIMP000273', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1759\r\nลว. 4 ก.ย. 69', 'ที่ พณ \r\n0204/1927\r\nลว. 22 ก.ย. 69', 'ด่วน \r\nที่ พณ 0204/1993\r\nลว. 25 ก.ย. 69', NULL, '2026-10-05', NULL, NULL, '1969-10-15', NULL, NULL, 'https://ictcdrive.moc.go.th/s/JoGrkKZHFdm4QPR', NULL, NULL),
(82, 'PRJIMP000276', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วนที่สุด\r\nที่ พณ 0204/1551\r\nลว. 17 ส.ค. 69', 'ที่ พณ\r\n0204/1610\r\nลว. 24 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1673\r\nลว. 28 ส.ค. 69', NULL, '2026-09-02', NULL, NULL, '1969-09-28', 3116666.00, NULL, 'https://ictcdrive.moc.go.th/s/dDngJodmXRkymPa', 'https://ictcdrive.moc.go.th/s/8tn5GiXJDLfXNpB', NULL),
(83, 'PRJIMP000277', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'https://ictcdrive.moc.go.th/s/oDmCsmNMqszg4rm', NULL, NULL),
(84, 'PRJIMP000278', 2570, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'https://ictcdrive.moc.go.th/s/oDmCsmNMqszg4rm', NULL, NULL),
(85, 'PRJIMP000279', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1777\r\nลว. 8 ก.ย. 69', 'ที่ พณ \r\n0204/1925\r\nลว. 22 ก.ย. 69', 'ด่วน\r\nที่ พณ 0204/2006\r\nลว. 30 ก.ย. 69', NULL, '2026-10-08', NULL, NULL, '1969-11-02', NULL, NULL, 'https://ictcdrive.moc.go.th/s/FN8gKD7BKmDqJKa', NULL, NULL),
(86, 'PRJIMP000280', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ที่ พณ \r\n0204/1771\r\nลว. 7 ก.ย. 69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'https://ictcdrive.moc.go.th/s/Km8z7xmPpwKmojC', NULL, NULL),
(87, 'PRJIMP000281', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(88, 'PRJIMP000282', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1545\r\nลว. 17 ส.ค. 69', 'ที่ พณ 0204/1666\r\nลว. 28 ส.ค. 69', 'ด่วนที่สุด\r\nที่ พณ 0204/1703\r\nลว. 1 ก.ย. 69', NULL, '2026-09-08', NULL, NULL, '1969-09-17', 2180000.00, NULL, 'https://ictcdrive.moc.go.th/s/qrCao5WNi47KsR4', 'https://ictcdrive.moc.go.th/s/d653MkNNqTLsQoL', NULL),
(89, 'PRJIMP000283', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วนที่สุด\r\nที่ พณ 0204/1576\r\nลว. 18 ส.ค. 69', 'ที่ พณ 0204/1642\r\nลว. 26 ส.ค. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1699\r\nลว. 31 ส.ค. 69', NULL, NULL, NULL, NULL, NULL, 2000000.00, NULL, 'https://ictcdrive.moc.go.th/s/yZAbPrsknZsawCx', NULL, NULL),
(90, 'PRJIMP000284', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1606\r\nลว. 24 ส.ค. 69', 'ที่ พณ 0225/2135\r\nลว. 3 ก.ย. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1808\r\nลว. 9 ก.ย. 69', NULL, NULL, NULL, NULL, NULL, 1200000.00, NULL, 'https://ictcdrive.moc.go.th/s/DiwYtWJgz7dGCRj', NULL, NULL),
(91, 'PRJIMP000285', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วนที่สุด\r\nที่ พณ 0204/1572\r\nลว. 18 ส.ค. 69', 'ที่ พณ 0204/1630\r\nลว. 25 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1690\r\nลว. 31 ส.ค. 69', NULL, NULL, NULL, NULL, NULL, 1080000.00, NULL, NULL, NULL, NULL),
(92, 'PRJIMP000286', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วนที่สุด\r\nที่ พณ 0204/1573\r\nลว. 18 ส.ค. 69', 'ที่ พณ 0204/1648\r\nลว. 26 ส.ค. 69', 'ด่วนที่สุด\r\nที่ พณ 0204/1720\r\nลว. 2 ก.ย. 69', NULL, NULL, NULL, NULL, NULL, 1065000.00, NULL, 'https://ictcdrive.moc.go.th/s/tdKi7zPRf5KebqD', NULL, NULL),
(93, 'PRJIMP000287', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วนที่สุด\r\nที่ พณ 0204/1574\r\nลว. 18 ส.ค. 69', 'ที่ พณ 0204/1622\r\nลว. 25 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1691\r\nลว. 31 ส.ค. 69', NULL, NULL, NULL, NULL, NULL, 971000.00, NULL, 'https://ictcdrive.moc.go.th/s/onWrLDWwnT7kKkT', NULL, NULL),
(94, 'PRJIMP000288', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วนที่สุด\r\nที่ พณ 0204/1575\r\nลว. 18 ส.ค. 69', 'ที่ พณ 0204/1644\r\nลว. 26 ส.ค. 69', 'ด่วนที่สุด\r\nที่ พณ 0204/1721\r\nลว. 2 ก.ย. 69', NULL, NULL, NULL, NULL, NULL, 810000.00, NULL, NULL, NULL, NULL),
(95, 'PRJIMP000289', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1641\r\nลว. 26 ส.ค. 69', 'ที่ พณ 0201/2465\r\nลว. 3 ก.ย. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1807\r\nลว. 9 ก.ย. 69', NULL, NULL, NULL, NULL, NULL, 477600.00, NULL, NULL, NULL, NULL),
(96, 'PRJIMP000290', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1643\r\nลว. 26 ส.ค. 69', 'ที่ พณ 0204/1706\r\nลว. 1 ก.ย. 69', 'ด่วน\r\nที่ พณ 0204/1736\r\nลว. 3 ก.ย. 69', NULL, NULL, NULL, NULL, NULL, 224700.00, NULL, 'https://ictcdrive.moc.go.th/s/6NQFM9wxApWiYE8', NULL, NULL),
(97, 'PRJIMP000291', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1650\r\nลว. 26 ส.ค. 69', 'ที่ พณ 0201/2466\r\nลว. 3 ก.ย. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1809\r\nลว. 9 ก.ย. 69', NULL, NULL, NULL, NULL, NULL, 109150.00, NULL, NULL, NULL, NULL),
(98, 'PRJIMP000292', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1649\r\nลว. 26 ส.ค. 69', 'ด่วน\r\nที่ พณ 0201/2446\r\nลว. 2 ก.ย. 69', 'ด่วนที่สุด \r\nที่ พณ 0204/1805\r\nลว. 9 ก.ย. 69', NULL, NULL, NULL, NULL, NULL, 48150.00, NULL, NULL, NULL, NULL),
(99, 'PRJIMP000293', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(100, 'PRJIMP000294', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(101, 'PRJIMP000295', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(102, 'PRJIMP000296', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', 'ด่วนที่สุด\r\nที่ พณ 0204/1550\r\nลว. 17 ส.ค. 69', 'ที่ พณ 0204/1621\r\nลว. 25 ส.ค. 69', 'ด่วน\r\nที่ พณ 0204/1662\r\nลว. 27 ส.ค. 69', NULL, '2026-09-02', NULL, NULL, '1969-09-22', 33540000.00, NULL, 'https://ictcdrive.moc.go.th/s/PxZgqysPy4fD65P', NULL, NULL),
(103, 'PRJIMP000297', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(104, 'PRJIMP000298', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(105, 'PRJIMP000299', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(106, 'PRJIMP000300', 2570, 'ด่วนที่สุด \r\nที่ พณ 0204/1514\r\nลว. 11 ส.ค. 69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `project_id` varchar(50) NOT NULL COMMENT 'รหัสโครงการ (Project ID)',
  `project_name` varchar(500) NOT NULL COMMENT 'ชื่อโครงการ',
  `fiscal_year` int(11) NOT NULL COMMENT 'ปีงบประมาณ',
  `project_group_id` varchar(50) DEFAULT NULL COMMENT 'รหัสกลุ่มโครงการ',
  `plan_id` varchar(50) DEFAULT NULL COMMENT 'รหัสแผนงาน',
  `budget_type` varchar(50) DEFAULT NULL COMMENT 'รหัสประเภทงบประมาณ',
  `budget_source` varchar(255) DEFAULT NULL COMMENT 'แหล่งที่มาของงบประมาณ',
  `resp_group_id` varchar(50) DEFAULT NULL COMMENT 'กลุ่มผู้รับผิดชอบโครงการ',
  `imple_method_id` varchar(50) DEFAULT NULL COMMENT 'วิธีดำเนินการจัดซื้อจัดจ้าง',
  `budget_request` decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'คำของบประมาณ (บาท)',
  `allocated_budget` decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'งบประมาณที่ได้รับจัดสรร (บาท)',
  `status_id` varchar(50) DEFAULT NULL COMMENT 'สถานะโครงการปัจจุบัน',
  `notes` text DEFAULT NULL COMMENT 'หมายเหตุ',
  `created_at` timestamp NULL DEFAULT current_timestamp() COMMENT 'วันที่สร้างระเบียน',
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'วันที่ปรับปรุงล่าสุด'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางข้อมูลโครงการและงบประมาณ (OPS Budget)';

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`project_id`, `project_name`, `fiscal_year`, `project_group_id`, `plan_id`, `budget_type`, `budget_source`, `resp_group_id`, `imple_method_id`, `budget_request`, `allocated_budget`, `status_id`, `notes`, `created_at`, `updated_at`) VALUES
('PRJIMP000001', 'จ้างบำรุงรักษาเครื่องคอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569002', 978666.67, 978666.67, 'STP2569013', NULL, '2026-11-13 08:07:09', '2026-11-23 03:30:53'),
('PRJIMP000002', 'จ้างบำรุงรักษาระบบเครือข่ายสารสนเทศของกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569002', 597036.67, 597036.67, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:26:45'),
('PRJIMP000003', 'จ้างบำรุงรักษาอุปกรณ์สนับสนุนศูนย์ข้อมูลและเครือข่ายคอมพิวเตอร์ (Data Center) ของกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569003', 164443.33, 164443.33, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000004', 'จ้างบำรุงรักษาอุปกรณ์นำเสนอข้อมูลศูนย์ปฏิบัติการกระทรวงพาณิชย์ (MOC Operation Room)', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569002', 602624.00, 602624.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000005', 'จ้างบำรุงรักษาระบบห้องสมุดอิเล็กทรอนิกส์ (e-Library)', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569003', 175613.33, 175613.33, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000006', 'จ้างบำรุงรักษาระบบบริหารจัดการบุคลากรและรายงานผลการปฏิบัติงานสำนักงานปลัดกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569003', 315266.67, 315266.67, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000007', 'จ้างบำรุงรักษาระบบบริหารจัดการเรียนรู้ด้วยตนเอง (e-Learning) พร้อมระบบห้องเรียนเสมือน (Virtual Class Room)', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569003', 451333.33, 451333.33, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000008', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2567, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569004', 2242720.00, 3400000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000009', 'จ้างที่ปรึกษาด้านเทคโนโลยีสารสนเทศและด้านระบบรักษาความปลอดภัยตามนโยบายภาครัฐ', 2567, 'GPD2569004', 'PNW2569001', 'BGT2569003', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569005', 1000000.00, 1000000.00, 'STP2569016', 'หมายเหตุต้นฉบับ: ผศ. (เลขาโครงการ)', '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000010', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2567, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569004', 16596130.92, 26752200.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000011', 'จ้างบำรุงรักษาระบบบริหารจัดการบุคลากรและรายงานผลการปฏิบัติงานสำนักงานปลัดกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569003', 157633.33, 157633.33, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000012', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2567, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569001', 1121360.00, 0.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000013', 'จ้างบำรุงรักษาอุปกรณ์นำเสนอข้อมูลศูนย์ปฏิบัติการกระทรวงพาณิชย์ (MOC Operation Room)', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569003', 301312.00, 301312.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000014', 'จ้างบำรุงรักษาเครื่องคอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569003', 489333.33, 489333.33, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000015', 'จ้างบำรุงรักษาระบบเครือข่ายสารสนเทศของกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569003', 250000.00, 250000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000016', 'จ้างบำรุงรักษาอุปกรณ์สนับสนุนศูนย์ข้อมูลและเครือข่ายคอมพิวเตอร์ (Data Center) ของกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569001', 1000000.00, 1000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000017', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2567, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569004', 8298065.00, 0.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000018', 'จ้างบำรุงรักษาระบบห้องสมุดอิเล็กทรอนิกส์ (e-Library)', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569003', 87806.67, 87806.67, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000019', 'จ้างบำรุงรักษาระบบบริหารจัดการเรียนรู้ด้วยตนเอง (e-Learning) พร้อมระบบห้องเรียนเสมือน (Virtual Class Room)', 2567, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569003', 225666.67, 225666.67, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000020', 'จ้างบำรุงรักษาระบบคอมพิวเตอร์และเครือข่ายของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569002', 804936.00, 804936.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000021', 'จ้างบำรุงรักษาระบบคอมพิวเตอร์และเครือข่ายของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569004', 349500.00, 349500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000022', 'จ้างบำรุงรักษาระบบสารบรรณอิเล็กทรอนิกส์ของกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569004', 1000000.00, 1000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000023', 'จ้างบำรุงรักษาระบบสารบรรณอิเล็กทรอนิกส์ของกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569003', 333333.33, 333333.33, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000024', 'จ้างบำรุงรักษาระบบสารบรรณอิเล็กทรอนิกส์ของกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569004', 666666.67, 666666.67, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000025', 'จ้างบำรุงรักษาระบบชำระเงินกลางของกระทรวงพาณิชย์ (MOC e-Payment)', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569004', 600000.00, 600000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000026', 'จ้างบำรุงรักษาระบบชำระเงินกลางของกระทรวงพาณิชย์ (MOC e-Payment)', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569003', 200000.00, 200000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000027', 'จ้างบำรุงรักษาระบบชำระเงินกลางของกระทรวงพาณิชย์ (MOC e-Payment)', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569003', 400000.00, 400000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000028', 'จ้างบำรุงรักษาระบบบริการอิเล็กทรอนิกส์ของกระทรวงพาณิชย์ (MOC e-Service)', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569004', 880000.00, 880000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000029', 'จ้างบำรุงรักษาระบบบริการอิเล็กทรอนิกส์ของกระทรวงพาณิชย์ (MOC e-Service)', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569003', 440000.00, 440000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000030', 'จ้างบำรุงรักษาระบบมาตรฐานข้อมูลกระทรวงพาณิชย์และระบบข้อมูลเปิดเผยของกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569004', 500000.00, 500000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000031', 'จ้างบำรุงรักษาระบบศูนย์บริการข้อมูล (Call Center) ของสำนักงานปลัดกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569003', 72766.67, 72766.67, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000032', 'จ้างบำรุงรักษาระบบศูนย์บริการข้อมูล (Call Center) ของสำนักงานปลัดกระทรวงพาณิชย์', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569003', 36383.33, 36383.33, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000033', 'จ้างบำรุงรักษาเครื่องคอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์', 2563, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569003', 495000.00, 495000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000034', 'จ้างบำรุงรักษาระบบเครือข่ายสารสนเทศของกระทรวงพาณิชย์', 2563, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569001', 1282000.00, 1282000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000035', 'จ้างบำรุงรักษาอุปกรณ์สนับสนุนศูนย์ข้อมูลและเครือข่ายคอมพิวเตอร์ (Data Center) ของกระทรวงพาณิชย์', 2563, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569003', 499800.00, 499800.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000036', 'จ้างบำรุงรักษาอุปกรณ์นำเสนอข้อมูลศูนย์ปฏิบัติการกระทรวงพาณิชย์ (MOC Operation Room)', 2563, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569003', 499000.00, 499000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000037', 'จ้างบำรุงรักษาอุปกรณ์นำเสนอข้อมูลศูนย์ปฏิบัติการกระทรวงพาณิชย์ (MOC Operation Room)', 2563, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569001', 499000.00, 499000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000038', 'จ้างบำรุงรักษาระบบรายงานผลการปฏิบัติงานของสำนักงานปลัดกระทรวงพาณิชย์', 2563, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569003', 37500.00, 37500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000039', 'จ้างบำรุงรักษาระบบบริหารจัดการบุคลากรของสำนักงานปลัดกระทรวงพาณิชย์', 2563, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569003', 74583.33, 74583.33, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000040', 'จ้างบำรุงรักษาเครื่องบันทึกเวลาการทำงานเข้า-ออก โครงการ One Roof และส่วนกลาง', 2563, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569003', 205500.00, 205500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000041', 'จ้างบำรุงรักษาเครื่องบันทึกเวลาการทำงานเข้า-ออก โครงการ One Roof และส่วนกลาง', 2563, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569003', 205500.00, 205500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000042', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2563, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569004', 6725000.00, 6725000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000043', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2563, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569001', 20275000.00, 20275000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000044', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2563, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569004', 837008.00, 837008.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000045', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2563, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569001', 2562992.00, 2562992.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000046', 'จ้างบำรุงรักษาระบบคอมพิวเตอร์และเครือข่ายของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2563, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569001', 1350000.00, 1350000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000047', 'จ้างบำรุงรักษาระบบคอมพิวเตอร์และเครือข่ายของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2563, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569001', 1524000.00, 1524000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000048', 'จ้างบำรุงรักษาระบบสารบรรณอิเล็กทรอนิกส์ของกระทรวงพาณิชย์', 2563, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569004', 1000000.00, 1000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000049', 'จ้างบำรุงรักษาระบบบริการอิเล็กทรอนิกส์ของกระทรวงพาณิชย์ (MOC e-Service)', 2563, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569004', 724200.00, 724200.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000050', 'จ้างบำรุงรักษาระบบบริการอิเล็กทรอนิกส์ของกระทรวงพาณิชย์ (MOC e-Service)', 2563, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569004', 0.00, 724200.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000051', 'จ้างบำรุงรักษาระบบศูนย์บริการข้อมูล (Call Center) ของสำนักงานปลัดกระทรวงพาณิชย์', 2563, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569003', 100000.00, 100000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000052', 'จ้างบำรุงรักษาระบบศูนย์บริการข้อมูล (Call Center) ของสำนักงานปลัดกระทรวงพาณิชย์', 2563, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569003', 100000.00, 100000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000053', 'บำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล(Cloud และ DR Site)', 2563, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569002', 6020000.00, 6020000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000054', 'บำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล(Cloud และ DR Site)', 2563, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2563', NULL, 'IMP2569001', 18100789.00, 18100789.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000055', 'จ้างบำรุงรักษาเครื่องคอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 297000.00, 297000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000056', 'จ้างบำรุงรักษาเครื่องคอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569001', 1246800.00, 1246800.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000057', 'จ้างบำรุงรักษาระบบเครือข่ายสารสนเทศของกระทรวงพาณิชย์', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 496934.00, 496934.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000058', 'จ้างบำรุงรักษาระบบเครือข่ายสารสนเทศของกระทรวงพาณิชย์', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569001', 1503066.00, 1503066.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000059', 'จ้างบำรุงรักษาเว็บไซต์ของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 46750.00, 46750.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000060', 'จ้างบำรุงรักษาเว็บไซต์ของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 140250.00, 140250.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000061', 'จ้างบำรุงรักษาอุปกรณ์สนับสนุนศูนย์ข้อมูลและเครือข่ายคอมพิวเตอร์ (Data Center) ของกระทรวงพาณิชย์', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 175000.00, 175000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000062', 'จ้างบำรุงรักษาอุปกรณ์สนับสนุนศูนย์ข้อมูลและเครือข่ายคอมพิวเตอร์ (Data Center) ของกระทรวงพาณิชย์', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 175000.00, 175000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000063', 'จ้างบำรุงรักษาอุปกรณ์สนับสนุนศูนย์ข้อมูลและเครือข่ายคอมพิวเตอร์ (Data Center) ของกระทรวงพาณิชย์', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 350000.00, 350000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000064', 'จ้างบำรุงรักษาเครื่องบันทึกเวลาการทำงานเข้า-ออก โครงการ One Roof และส่วนกลาง', 2564, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 54494.00, 54494.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000065', 'จ้างบำรุงรักษาเครื่องบันทึกเวลาการทำงานเข้า-ออก โครงการ One Roof และส่วนกลาง', 2564, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 351106.00, 351106.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000066', 'จ้างบำรุงรักษาอุปกรณ์นำเสนอข้อมูลศูนย์ปฏิบัติการกระทรวงพาณิชย์ (MOC Operation Room)', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 291000.00, 291000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000067', 'จ้างบำรุงรักษาอุปกรณ์นำเสนอข้อมูลศูนย์ปฏิบัติการกระทรวงพาณิชย์ (MOC Operation Room)', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569001', 909000.00, 909000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000068', 'จ้างบำรุงรักษาระบบห้องสมุดอิเล็กทรอนิกส์ (e-Library)', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 68750.00, 68750.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000069', 'จ้างบำรุงรักษาระบบห้องสมุดอิเล็กทรอนิกส์ (e-Library)', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 206250.00, 206250.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000070', 'จ้างบำรุงรักษาโปรแกรมระบบบริหารทรัพยากรบุคคลสำนักงานปลัดกระทรวงพาณิชย์', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 46500.00, 46500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000071', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2564, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569004', 4505556.00, 4505556.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000072', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2564, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569004', 2252778.00, 2252778.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000073', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2564, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569001', 20241666.00, 20241666.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000074', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2564, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 469944.00, 469944.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000075', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2564, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 234972.00, 234972.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000076', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2564, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569001', 2695084.00, 2695084.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000077', 'จ้างบำรุงรักษาระบบคอมพิวเตอร์และเครือข่ายของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2564, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569004', 700000.00, 700000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000078', 'จ้างบำรุงรักษาระบบคอมพิวเตอร์และเครือข่ายของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2564, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569001', 1780400.00, 1780400.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000079', 'จ้างบำรุงรักษาระบบสารบรรณอิเล็กทรอนิกส์ของกระทรวงพาณิชย์', 2564, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569004', 523256.00, 523256.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000080', 'จ้างบำรุงรักษาระบบสารบรรณอิเล็กทรอนิกส์ของกระทรวงพาณิชย์', 2564, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569004', 1701744.00, 1701744.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000081', 'จ้างบำรุงรักษาระบบบริการอิเล็กทรอนิกส์ของกระทรวงพาณิชย์ (MOC e-Service)', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 374566.00, 374566.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000082', 'จ้างบำรุงรักษาระบบบริการอิเล็กทรอนิกส์ของกระทรวงพาณิชย์ (MOC e-Service)', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569004', 1069634.00, 1069634.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000083', 'จ้างบำรุงรักษาระบบศูนย์บริการข้อมูล (Call Center) ของสำนักงานปลัดกระทรวงพาณิชย์', 2564, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 50000.00, 50000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000084', 'จ้างบำรุงรักษาระบบศูนย์บริการข้อมูล (Call Center) ของสำนักงานปลัดกระทรวงพาณิชย์', 2564, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569003', 150000.00, 150000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000085', 'บำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล(Cloud และ DR Site)', 2564, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569004', 4804717.00, 4804717.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000086', 'บำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล(Cloud และ DR Site)', 2564, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569004', 2820000.00, 2820000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000087', 'บำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล(Cloud และ DR Site)', 2564, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2564', NULL, 'IMP2569001', 21203583.00, 21203583.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000088', 'จ้างบำรุงรักษาเครื่องคอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 250000.00, 250000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000089', 'จ้างบำรุงรักษาเครื่องคอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569001', 1250000.00, 1250000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000090', 'จ้างบำรุงรักษาระบบเครือข่ายสารสนเทศของกระทรวงพาณิชย์', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 266117.00, 266117.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000091', 'จ้างบำรุงรักษาระบบเครือข่ายสารสนเทศของกระทรวงพาณิชย์', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569001', 1330585.00, 1330585.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000092', 'จ้างบำรุงรักษาอุปกรณ์สนับสนุนศูนย์ข้อมูลและเครือข่ายคอมพิวเตอร์ (Data Center) ของกระทรวงพาณิชย์', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 246665.00, 246665.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000093', 'จ้างบำรุงรักษาอุปกรณ์นำเสนอข้อมูลศูนย์ปฏิบัติการกระทรวงพาณิชย์ \r\n(MOC Operation Room)', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 180000.00, 180000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000094', 'จ้างบำรุงรักษาอุปกรณ์นำเสนอข้อมูลศูนย์ปฏิบัติการกระทรวงพาณิชย์ \r\n(MOC Operation Room)', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569001', 900000.00, 900000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000095', 'จ้างบำรุงรักษาเครื่องบันทึกเวลาการทำงานเข้า-ออก โครงการ One Roof และส่วนกลาง', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 78000.00, 78000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000096', 'จ้างบำรุงรักษาระบบบริหารจัดการบุคลากรของสำนักงานปลัดกระทรวงพาณิชย์', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 179000.00, 179000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000097', 'จ้างบำรุงรักษาเว็บไซต์ของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 187000.00, 187000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000098', 'จ้างบำรุงรักษาระบบบริหารจัดการเรียนรู้ด้วยตนเอง (e-Learning) พร้อมระบบห้องเรียนเสมือน (Virtual Class Room)', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 338644.00, 338644.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000099', 'จ้างบำรุงรักษาระบบบริหารจัดการเรียนรู้ด้วยตนเอง (e-Learning) พร้อมระบบห้องเรียนเสมือน (Virtual Class Room)', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 338644.00, 338644.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000100', 'โปรแกรมระบบบริหารทรัพยากรบุคคลสำนักงานปลัดกระทรวงพาณิชย์', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 23250.00, 23250.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000101', 'จ้างบำรุงรักษาระบบบันทึกการดำเนินการต่อข้อร้องเรียน', 2565, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 58743.00, 58743.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000102', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2565, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569004', 4282222.00, 4282222.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000103', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2565, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569001', 22717778.00, 22717778.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000104', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2565, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569004', 549000.00, 549000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000105', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2565, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569001', 2851000.00, 2851000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000106', 'จ้างบำรุงรักษาระบบคอมพิวเตอร์และเครือข่ายของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2565, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 331000.00, 331000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000107', 'จ้างบำรุงรักษาระบบคอมพิวเตอร์และเครือข่ายของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2565, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569001', 2057566.00, 2057566.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000108', 'จ้างบำรุงรักษาระบบสารบรรณอิเล็กทรอนิกส์ของกระทรวงพาณิชย์', 2565, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569004', 2000000.00, 2000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000109', 'จ้างบำรุงรักษาระบบศูนย์บริการข้อมูล (Call Center) ของสำนักงานปลัดกระทรวงพาณิชย์', 2565, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 109140.00, 109140.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000110', 'จ้างบำรุงรักษาระบบตอบรับอัตโนมัติของสายด่วน 1203', 2565, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 48150.00, 48150.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000111', 'จ้างบำรุงรักษาระบบห้องสมุดอิเล็กทรอนิกส์ (e-Library)', 2565, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 137500.00, 137500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000112', 'จ้างบำรุงรักษาระบบห้องสมุดอิเล็กทรอนิกส์ (e-Library)', 2565, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569003', 125920.00, 125920.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000113', 'บำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล(Cloud และ DR Site)', 2565, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569004', 4804717.00, 4804717.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000114', 'บำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล(Cloud และ DR Site)', 2565, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2565', NULL, 'IMP2569001', 24023583.00, 24023583.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000115', 'จ้างบำรุงรักษาเครื่องคอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์', 2566, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569001', 1107000.00, 1107000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000116', 'จ้างบำรุงรักษาระบบเครือข่ายสารสนเทศของกระทรวงพาณิชย์', 2566, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569001', 1006498.00, 1006498.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000117', 'จ้างบำรุงรักษาอุปกรณ์สนับสนุนศูนย์ข้อมูลและเครือข่ายคอมพิวเตอร์ (Data Center) ของกระทรวงพาณิชย์', 2566, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569003', 246665.00, 246665.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000118', 'จ้างบำรุงรักษาเว็บไซต์ของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2566, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569003', 187000.00, 187000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000119', 'จ้างบำรุงรักษาอุปกรณ์นำเสนอข้อมูลศูนย์ปฏิบัติการกระทรวงพาณิชย์ (MOC Operation Room)', 2566, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569001', 904917.00, 904917.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000120', 'จ้างบำรุงรักษาระบบบริหารจัดการบุคลากรและรายงานผลการปฏิบัติงานสำนักงานปลัดกระทรวงพาณิชย์', 2566, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569003', 514900.00, 514900.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000121', 'จ้างบำรุงรักษาระบบห้องสมุดอิเล็กทรอนิกส์ (e-Library)', 2566, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569003', 263420.00, 263420.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000122', 'จ้างบำรุงรักษาระบบบริหารจัดการเรียนรู้ด้วยตนเอง (e-Learning) พร้อมระบบห้องเรียนเสมือน (Virtual Class Room)', 2566, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569004', 677300.00, 677300.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000123', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2566, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569004', 4494000.00, 4494000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000124', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2566, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569001', 22506000.00, 22506000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000125', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2566, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569001', 3400000.00, 3400000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000126', 'ค่าสาธารณูปโภคอื่นๆ', 2566, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569006', 4600000.00, 4600000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000127', 'จ้างบำรุงรักษาระบบคอมพิวเตอร์และเครือข่ายของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2566, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569001', 1321000.00, 1321000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000128', 'จ้างบำรุงรักษาระบบสารบรรณอิเล็กทรอนิกส์ของกระทรวงพาณิชย์', 2566, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569004', 2000000.00, 2000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000129', 'จ้างบำรุงรักษาระบบชำระเงินกลางของกระทรวงพาณิชย์ (MOC e-Payment)', 2566, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569004', 600000.00, 600000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000130', 'จ้างบำรุงรักษาระบบบริการอิเล็กทรอนิกส์ของกระทรวงพาณิชย์ (MOC e-Service)', 2566, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569004', 1100000.00, 1100000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000131', 'จ้างบำรุงรักษาระบบศูนย์บริการข้อมูล (Call Center) ของสำนักงานปลัดกระทรวงพาณิชย์', 2566, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569003', 109150.00, 109150.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000132', 'จ้างบำรุงรักษาระบบตอบรับอัตโนมัติของสายด่วน 1203', 2566, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569003', 48150.00, 48150.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000133', 'จ้างบำรุงรักษาโปรแกรมระบบบริหารจัดการบุคคลากร', 2566, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569006', 46500.00, 46500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000134', 'จ้างบำรุงรักษาระบบบันทึกการดำเนินการต่อข้อร้องเรียน', 2566, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569003', 61900.00, 61900.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000135', 'จ้างบำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล (CLOUD และ DR Site)', 2566, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2566', NULL, 'IMP2569001', 28750000.00, 28750000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000136', 'จ้างบำรุงรักษาระบบตอบรับอัตโนมัติของสายด่วน 1203', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569003', 32100.00, 32100.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000137', 'จ้างบำรุงรักษาระบบตอบรับอัตโนมัติของสายด่วน 1203', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569003', 16050.00, 16050.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000138', 'จ้างบำรุงรักษาระบบบริหารข้อมูลสินค้าเกษตรและตลาดดิจิทัลเพื่อการบริการประชาชน (Platform เกษตรผลิต พาณิชย์ตลาด) ผ่าน Mobile Application', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569004', 650000.00, 650000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000139', 'จ้างบำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล (CLOUD และ DR Site)', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569004', 19164666.00, 19164666.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000140', 'จ้างบำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล (CLOUD และ DR Site)', 2567, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569001', 12000000.00, 12000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000141', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์ (ส่วนกลาง)', 2567, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569001', 2463500.00, 2463500.00, 'STP2569016', 'หมายเหตุต้นฉบับ: เป็นทั้งแผนพื้นฐาน 2,132,500และแผนยุทธศาสตร์ 8,757,500', '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000142', 'ซื้อลิขสิทธิ์คอมพิวเตอร์ของสำนักงานปลัดกระทรวงพาณิชย์', 2567, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569001', 12230100.00, 11579600.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000143', 'ปรับปรุงระบบบริหารจัดการควบคุมและป้องกันการเข้าถึงระบบเทคโนโลยีสารสนเทศและเครือข่าย สป.', 2567, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569002', 7184000.00, 7184000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000144', 'พัฒนาและปรับปรุงระบบรายงานการปฏิบัติงาน สป.', 2567, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569001', 2000000.00, 2000000.00, 'STP2569016', 'หมายเหตุต้นฉบับ: ผศ. (เลขาโครงการ)', '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000145', 'ซื้อครุภัณฑ์กล้องโทรทัศน์วงจรปิดสำนักงานพาณิชย์จังหวัด', 2567, 'GPD2569005', 'PNW2569002', 'BGT2569002', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569001', 6779200.00, 6779200.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000146', 'พัฒนาระบบบริหารจัดการการรับเรื่องร้องเรียนหรือร้องทุกข์ของ สป.', 2567, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569001', 4103000.00, 4103000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000147', 'จ้างที่ปรึกษาด้านเทคโนโลยีสารสนเทศและด้านระบบรักษาความปลอดภัยตามนโยบายภาครัฐ', 2567, 'GPD2569004', 'PNW2569001', 'BGT2569003', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569005', 500000.00, 500000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000148', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์สำนักงานปลัดกระทรวงพาณิชย์ (สำนักงานพาณิชย์ในต่างประเทศ)', 2567, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569006', 544500.00, 544500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000149', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์ (ส่วนภูมิภาค)', 2567, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569001', 10491300.00, 10491300.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000150', 'ซื้อพร้อมติดตั้งระบบโสตทัศนูปกรณ์ห้องศูนย์ปฏิบัติการกระทรวงพาณิชย์ 1', 2567, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบประมาณรายจ่ายประจำปี พ.ศ. งบของปี 2567 (2)', NULL, 'IMP2569001', 5544800.00, 5544800.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000151', 'รายการอื่นๆที่มีความจำเป็น', 2567, 'GPD2569006', 'PNW2569001', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569006', 58716.00, 58716.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000152', 'รายการอื่นๆที่มีความจำเป็น', 2567, 'GPD2569006', 'PNW2569002', 'BGT2569001', 'งบประมาณรายจ่ายประจำปี พ.ศ. 2566 ไปพลางก่อน (1)', NULL, 'IMP2569006', 62130.66, 62130.66, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000153', 'จ้างบำรุงรักษาเครื่องคอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์', 2568, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569001', 1490000.00, 1490000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000154', 'จ้างบำรุงรักษาระบบเครือข่ายสารสนเทศของกระทรวงพาณิชย์', 2568, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569001', 1750500.00, 1000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000155', 'จ้างบำรุงรักษาอุปกรณ์สนับสนุนศูนย์ข้อมูลและเครือข่ายคอมพิวเตอร์ (Data Center) ของกระทรวงพาณิชย์', 2568, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569001', 3210000.00, 2800000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000156', 'จ้างบำรุงรักษาอุปกรณ์นำเสนอข้อมูลศูนย์ปฏิบัติการกระทรวงพาณิชย์ (MOC Operation Room)', 2568, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569001', 904000.00, 602624.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000157', 'จ้างบำรุงรักษาระบบบริหารจัดการบุคลากรและรายงานผลการปฏิบัติงานสำนักงานปลัดกระทรวงพาณิชย์', 2568, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569004', 514900.00, 514900.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000158', 'จ้างบำรุงรักษาระบบห้องสมุดอิเล็กทรอนิกส์ (e-Library)', 2568, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569003', 275000.00, 275000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000159', 'จ้างบำรุงรักษาระบบบริหารจัดการเรียนรู้ด้วยตนเอง (e-Learning) พร้อมระบบห้องเรียนเสมือน (Virtual Class Room)', 2568, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569003', 677300.00, 481500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000160', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2568, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569001', 0.00, 17191887.50, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000161', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2568, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569004', 31000000.00, 4947680.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000162', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2568, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569002', 0.00, 4149032.50, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000163', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2568, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569004', 0.00, 2839320.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000164', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2568, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569004', 4000000.00, 560680.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000165', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์ (ส่วนภูมิภาค)', 2568, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2568', NULL, 'IMP2569001', 3213900.00, 3213900.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000166', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์ (ส่วนกลาง)', 2568, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2568', NULL, 'IMP2569001', 2843500.00, 2843500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000167', 'ซื้อลิขสิทธิ์คอมพิวเตอร์ของสำนักงานปลัดกระทรวงพาณิชย์', 2568, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2568', NULL, 'IMP2569001', 12869700.00, 12869700.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000168', 'ซื้อทดแทนระบบโสตทัศนูปกรณ์ห้องศูนย์ปฏิบัติการกระทรวงพาณิชย์ 1 พร้อมติดตั้ง', 2568, 'GPD2569005', 'PNW2569001', 'BGT2569002', 'งบของปี 2568', NULL, 'IMP2569001', 5544800.00, 5544800.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000169', 'จ้างที่ปรึกษาด้านเทคโนโลยีสารสนเทศและด้านระบบรักษาความปลอดภัยตามนโยบายภาครัฐ', 2568, 'GPD2569004', 'PNW2569001', 'BGT2569003', 'งบของปี 2568', NULL, 'IMP2569005', 1500000.00, 1370000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000170', 'จ้างที่ปรึกษาด้านการรักษาความมั่นคงปลอดภัยด้านระบบสารสนเทศ ของสำนักงานปลัดกระทรวง พาณิชย์ เพื่อขอการรับรองตามมาตรฐาน ISO/IEC 27001:2022', 2568, 'GPD2569004', 'PNW2569001', 'BGT2569003', 'งบของปี 2568', NULL, 'IMP2569005', 1500000.00, 1230000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000171', 'จ้างบำรุงรักษาระบบคอมพิวเตอร์และเครือข่ายของสำนักงานพาณิชย์จังหวัด 76 จังหวัด', 2568, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569001', 3190000.00, 3000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000172', 'จ้างบำรุงรักษาระบบสารบรรณอิเล็กทรอนิกส์ของกระทรวงพาณิชย์', 2568, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569004', 2000000.00, 2000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000173', 'จ้างบำรุงรักษาระบบชำระเงินกลางของกระทรวงพาณิชย์ (MOC e-Payment)', 2568, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569004', 1200000.00, 1200000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000174', 'จ้างบำรุงรักษาระบบบริการอิเล็กทรอนิกส์ของกระทรวงพาณิชย์ (MOC e-Service)', 2568, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569004', 1320000.00, 1320000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000175', 'จ้างบำรุงรักษาระบบบริหารข้อมูลสินค้าเกษตรและตลาดดิจิทัลเพื่อการบริการประชาชน (Platform เกษตรผลิต พาณิชย์ตลาด) ผ่าน Mobile Application', 2568, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569004', 1800000.00, 1800000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000176', 'จ้างบำรุงรักษาระบบสารสนเทศสนับสนุนการเชื่อมโยงข้อมูลและติดตามประเมินผลการตรวจราชการของกระทรวงพาณิชย์ (MOC e-Inspection)', 2568, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569004', 810000.00, 810000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000177', 'จ้างบำรุงรักษาระบบมาตรฐานข้อมูลกระทรวงพาณิชย์และระบบข้อมูลเปิดเผยของกระทรวงพาณิชย์', 2568, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569004', 971000.00, 971000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000178', 'จ้างบำรุงรักษาระบบศูนย์บริการข้อมูล (Call Center) ของสำนักงานปลัดกระทรวงพาณิชย์', 2568, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569003', 109150.00, 109150.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000179', 'จ้างบำรุงรักษาระบบตอบรับอัตโนมัติของสายด่วน 1203', 2568, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569003', 48150.00, 48150.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000180', 'จ้างบำรุงรักษาระบบข้อมูลสถิติการค้าระหว่างประเทศของไทย', 2568, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569003', 560000.00, 266250.00, 'STP2569016', 'หมายเหตุต้นฉบับ: 3 เดือน : ช่วงเดือนกรกฎาคม 2568 ถึงเดือนกันยายน 2568', '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000181', 'จ้างบำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล (CLOUD และ DR Site)', 2568, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569001', 46412300.00, 28015000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000182', 'จ้างบำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล (CLOUD และ DR Site)', 2568, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569001', 0.00, 5985000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000183', 'พัฒนาระบบติดตามประเมินผลสัมฤทธิ์การดำเนินงานของสำนักงานพาณิชย์จังหวัด', 2568, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2568', NULL, 'IMP2569001', 8580700.00, 8580700.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28');
INSERT INTO `projects` (`project_id`, `project_name`, `fiscal_year`, `project_group_id`, `plan_id`, `budget_type`, `budget_source`, `resp_group_id`, `imple_method_id`, `budget_request`, `allocated_budget`, `status_id`, `notes`, `created_at`, `updated_at`) VALUES
('PRJIMP000184', 'พัฒนาระบบจองคิวออนไลน์ศูนย์บริการประชาชนของสำนักงานพาณิชย์จังหวัด', 2568, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2568', NULL, 'IMP2569001', 5800000.00, 5800000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000185', 'อุปกรณ์ประชุมสำหรับระบบออนไลน์ สำนักงานพาณิชย์ในต่างประเทศ ณ กรุงวอชิงตัน', 2568, 'GPD2569005', 'PNW2569001', 'BGT2569002', 'งบของปี 2568', NULL, 'IMP2569006', 122800.00, 108500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000186', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์สำนักงานปลัดกระทรวงพาณิชย์ (สำนักงานพาณิชย์ในต่างประเทศ)', 2568, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2568', NULL, 'IMP2569006', 1545900.00, 1313400.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000187', 'รายการอื่นๆที่มีความจำเป็น', 2568, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569006', 0.00, 228276.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000188', 'รายการอื่นๆที่มีความจำเป็น', 2568, 'GPD2569006', 'PNW2569002', 'BGT2569001', 'งบของปี 2568', NULL, 'IMP2569006', 0.00, 70150.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000189', 'ปรับปรุงการจัดเก็บสายสัญญาณและจัดซื้อตู้ Rack ของสำนักงานพาณิชย์จังหวัด', 2568, 'GPD2569003', 'PNW2569002', 'BGT2569001', 'ไม่ได้รับจัดสรร', NULL, NULL, 7594800.00, 0.00, 'STP2569001', NULL, '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000190', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2569, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569001', 4000000.00, 3400000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000191', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2569, 'GPD2569002', 'PNW2569001', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569001', 31000000.00, 26288600.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000192', 'จ้างบำรุงรักษาเครื่องคอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์', 2569, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569001', 1490000.00, 1490000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000193', 'จ้างบำรุงรักษาระบบเครือข่ายสารสนเทศของกระทรวงพาณิชย์', 2569, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569001', 1300000.00, 1300000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000194', 'จ้างบำรุงรักษาอุปกรณ์สนับสนุนศูนย์ข้อมูลและเครือข่ายคอมพิวเตอร์ (Data Center) ของกระทรวงพาณิชย์', 2569, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569001', 3210000.00, 3210000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000195', 'จ้างบำรุงรักษาอุปกรณ์นำเสนอข้อมูลศูนย์ปฏิบัติการกระทรวงพาณิชย์ (MOC Operation Room)', 2569, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569001', 900000.00, 900000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000196', 'จ้างบำรุงรักษาระบบบริหารจัดการบุคคลากรสำนักงานปลัดกระทรวงพาณิชย์', 2569, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569003', 179000.00, 179000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000197', 'จ้างบำรุงรักษาระบบห้องสมุดอิเล็กทรอนิกส์ (e-Library)', 2569, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569003', 275000.00, 275000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000198', 'จ้างบำรุงรักษาระบบบริหารจัดการการเรียนรู้ด้วยตนเอง (e-Learning) พร้อมระบบห้องเรียนเสมือน (Virtual Class Room)', 2569, 'GPD2569001', 'PNW2569001', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569003', 481500.00, 481500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000199', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์ส่วนกลางและส่วนภูมิภาค', 2563, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2563', NULL, 'IMP2569002', 0.00, 16648700.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000200', 'ซื้อลิขสิทธิ์ระบบคอมพิวเตอร์ของสำนักงานปลัดกระทรวงพาณิชย์', 2563, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2563', NULL, 'IMP2569001', 5286200.00, 5286200.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000201', 'ซื้ออุปกรณ์เพื่อเพิ่มประสิทธิภาพระบบ Cloud และ DR Site', 2563, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2563', NULL, 'IMP2569001', 34881400.00, 34881400.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000202', 'จ้างพัฒนาระบบบริหารกิจกรรมและฐานข้อมูล Big Dataผู้รับบริการกระทรวงพาณิชย์ (ปี 1)', 2563, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2563', NULL, 'IMP2569002', 21500000.00, 3750000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000203', 'จ้างพัฒนาระบบบันทึกการดำเนินการต่อข้อร้องเรียน', 2563, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2563', NULL, 'IMP2569001', 0.00, 700000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000204', 'จ้างปรับปรุงห้องศูนย์ข้อมูลและเครือข่าย (Data Center)ของกระทรวงพาณิชย์และห้องปฏิบัติงานศูนย์ทคโนโลยีสารสนเทศและการสื่อสาร', 2563, 'GPD2569001', 'PNW2569001', 'BGT2569002', 'งบของปี 2563', NULL, 'IMP2569001', 0.00, 43292000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000205', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์เพื่อสนับสนุนระบบการประชุมทางไกลของสำนักงานพาณิชย์จังหวัด', 2564, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2564', NULL, 'IMP2569001', 0.00, 8073000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000206', 'ซื้อลิขสิทธิ์ระบบคอมพิวเตอร์ของสำนักงานปลัดกระทรวงพาณิชย์', 2564, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2564', NULL, 'IMP2569001', 3540000.00, 3540000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000207', 'จ้างปรับปรุงระบบบริการอิเล็กทรอนิกส์ของกระทรวงพาณิชย์ (MOC e-Service) ในรูปแบบเบ็ดเสร็จ ณ จุดเดียว Online One Stop Service)', 2564, 'GPD2569001', 'PNW2569002', 'BGT2569002', 'งบของปี 2564', NULL, 'IMP2569001', 13822800.00, 13822800.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000208', 'จ้างพัฒนาระบบบริหารกิจกรรมและฐานข้อมูล Big Dataผู้รับบริการกระทรวงพาณิชย์ (ปี 2)', 2564, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2564', NULL, 'IMP2569002', 0.00, 6000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000209', 'จ้างปรับปรุงห้องศูนย์ข้อมูลและเครือข่าย (Data Center)ของกระทรวงพาณิชย์และห้องปฏิบัติงานศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร', 2564, 'GPD2569001', 'PNW2569001', 'BGT2569002', 'งบของปี 2564', NULL, NULL, 0.00, 0.00, 'STP2569001', NULL, '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000210', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์ส่วนภูมิภาค', 2565, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2565', NULL, 'IMP2569001', 0.00, 2055600.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000211', 'ซื้อลิขสิทธิ์ระบบคอมพิวเตอร์ของสำนักงานปลัดกระทรวงพาณิชย์', 2565, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2565', NULL, 'IMP2569001', 0.00, 10136700.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000212', 'ซื้ออุปกรณ์เพิ่มประสิทธิภาพระบบสำรองข้อมูลของ Private Cloud และ DR Site', 2565, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2565', NULL, 'IMP2569001', 0.00, 24000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000213', 'ซื้ออุปกรณ์เครือข่ายของสำนักงานปลัดกระทรวงพาณิชย์', 2565, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2565', NULL, 'IMP2569001', 0.00, 7948100.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000214', 'จ้างพัฒนาระบบบริหารกิจกรรมและฐานข้อมูล Big Dataผู้รับบริการกระทรวงพาณิชย์ (ปี 3)', 2565, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2565', NULL, 'IMP2569002', 0.00, 9597900.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000215', 'ซื้อโปรแกรมระบบสารสนเทศภูมิศาสตร์', 2565, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2565', NULL, 'IMP2569001', 0.00, 907000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000216', 'ซื้ออุปกรณ์สนับสนุนการถ่ายภาพและเสียงนอกสถานที่ของสำนักงานพาณิชย์จังหวัด', 2565, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2565', NULL, 'IMP2569001', 0.00, 3880800.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000217', 'จ้างพัฒนาระบบบริหารข้อมูลสินค้าเกษตรและตลาดดิจิทัลเพื่อการบริการประชาชน (Plaform เกษตรผลิตพาณิชย์ตลาด) ผ่าน Mobile Applicaion', 2565, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2565', NULL, 'IMP2569001', 0.00, 18309200.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000218', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์ (ส่วนกลาง)', 2566, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2566', NULL, 'IMP2569001', 5475400.00, 5475400.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000219', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์สำนักงานปลัดกระทรวงพาณิชย์ (สำนักงานพาณิชย์ในต่างประเทศ)', 2566, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2566', NULL, 'IMP2569006', 1494800.00, 1494800.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000220', 'ซื้อครุภัณฑ์กล้องโทรทัศน์วงจรปิดสำนักงานพาณิชย์ในต่างประเทศ', 2566, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2566', NULL, 'IMP2569006', 1056000.00, 1056000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000221', 'ซื้ออุปกรณ์ป้องกันและตรวจจับการบุกรุก (Intrusion Prevention System)', 2566, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2566', NULL, 'IMP2569001', 4000000.00, 4000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000222', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์ (ส่วนภูมิภาค)', 2566, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2566', NULL, 'IMP2569001', 32141200.00, 32141200.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000223', 'ซื้อครุภัณฑ์กล้องโทรทัศน์วงจรปิดสำนักงานพาณิชย์จังหวัด', 2566, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2566', NULL, 'IMP2569006', 498800.00, 498800.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000224', 'พัฒนาระบบข้อมูลสถิติการค้าระหว่างประเทศของไทย', 2566, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2566', NULL, 'IMP2569001', 7340400.00, 7340400.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000225', 'พัฒนาระบบสารสนเทศสนับสนุนการเชื่อมโยงข้อมูลและการติดตามประเมินผลการตรวจราชการของกระทรวงพาณิชย์ (MOC e-Inspection)', 2566, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2566', NULL, 'IMP2569001', 5964600.00, 5964600.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000226', 'ลิขสิทธิ์อุปกรณ์ป้องกนความปลอดภัย (Firewall)', 2566, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2566', NULL, 'IMP2569001', 2782000.00, 2782000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000227', 'ซื้อลิขสิทธิ์คอมพิวเตอร์ของสำนักงานปลัดกระทรวงพาณิชย์', 2566, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2566', NULL, 'IMP2569001', 7208200.00, 7208200.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000228', 'พัฒนาระบบบริหารศูนย์บริการประชาชนกระทรวงพาณิชย์ (MOC Service Center) ตามแนวทางมาตรฐานการให้บริการของศูนย์ราชการสะดวก (GECC)ฯ', 2566, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2566', NULL, 'IMP2569001', 1443300.00, 1443300.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000229', 'พัฒนาระบบบริหารกิจกรรมและฐานข้อมูล Big Data ผู้รับบริการกระทรวงพาณิชย์ (2566)', 2566, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2566', NULL, 'IMP2569002', 2152100.00, 2152100.00, 'STP2569016', 'หมายเหตุต้นฉบับ: พัฒนาระบบบริหารกิจกรรมและฐานข้อมูล Big Data ผู้รับบริการกระทรวงพาณิชย์\r\n(4 ปี วงเงินตามสัญญา 21,500,000 บาท ผูกพันงบประมาณ\r\nปี 2563 = 3,750,000 บาท / ปี 2564 = 6,000,000 บาท\r\nปี 2565 = 9,597,900 บาท / ปี 2566 = 2,152,100 บาท)', '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000230', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์ (ส่วนกลาง)', 2569, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2569', NULL, 'IMP2569001', 2678400.00, 2678400.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000231', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์ (ส่วนภูมิภาค)', 2569, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2569', NULL, 'IMP2569001', 13817000.00, 13817000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000232', 'ลิขสิทธิ์คอมพิวเตอร์สำนักงานปลัดกระทรวงพาณิชย์', 2569, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2569', NULL, 'IMP2569001', 10796300.00, 10796300.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000233', 'ซื้อทดแทนระบบโสตทัศนูปกรณ์ห้องโสมสวลี พร้อมติดตั้ง', 2569, 'GPD2569005', 'PNW2569001', 'BGT2569002', 'งบของปี 2569', NULL, 'IMP2569001', 8399000.00, 7899000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000234', 'จ้างที่ปรึกษาด้านเทคโนโลยีสารสนเทศและด้านระบบรักษาความปลอดภัยตามนโยบายภาครัฐ', 2569, 'GPD2569004', 'PNW2569001', 'BGT2569003', 'งบของปี 2569', NULL, 'IMP2569005', 1500000.00, 1355600.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000235', 'จ้างบำรุงรักษาระบบคอมพิวเตอร์และเครือข่ายสำนักงานพาณิชย์จังหวัด 76  จังหวัด', 2569, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569001', 3000000.00, 3000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000236', 'จ้างบำรุงรักษาระบบชำระเงินกลางของกระทรวงพาณิชย์ (MOC e-Payment)', 2569, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569004', 600000.00, 600000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000237', 'จ้างบำรุงรักษาระบบบริการอิเล็กทรอนิกส์ของกระทรวงพาณิชย์ (MOC e-Service)', 2569, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569004', 1320000.00, 1320000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000238', 'จ้างบำรุงรักษาระบบบริหารข้อมูลสินค้าเกษตรและตลาดดิจิทัลเพื่อการบริการประชาชน (Platform เกษตรผลิต พาณิชย์ตลาด) ผ่าน Mobile Application', 2569, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569004', 1800000.00, 1800000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000239', 'จ้างบำรุงรักษาระบบสารสนเทศสนับสนุนการเชื่อมโยงข้อมูลและติดตามประเมินผลการตรวจราชการของกระทรวงพาณิชย์ (MOC e-Inspection)', 2569, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569004', 810000.00, 810000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000240', 'จ้างบำรุงรักษาระบบมาตรฐานข้อมูลกระทรวงพาณิชย์และระบบข้อมูลเปิดเผยของกระทรวงพาณิชย์', 2569, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569004', 971000.00, 971000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000241', 'จ้างบำรุงรักษาระบบข้อมูลสถิติการค้าระหว่างประเทศของไทย', 2569, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569004', 1065000.00, 1065000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000242', 'จ้างบำรุงรักษาระบบบริหารกิจกรรมและฐานข้อมูล Big Data ผู้รับบริการกระทรวงพาณิชย์', 2569, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569004', 1612500.00, 1612500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000243', 'จ้างที่ปรึกษาด้านเทคโนโลยีสารสนเทศและด้านระบบรักษาความปลอดภัยตามนโยบายภาครัฐ', 2563, 'GPD2569004', 'PNW2569001', 'BGT2569003', 'งบของปี 2563', NULL, 'IMP2569005', 2000000.00, 2000000.00, 'STP2569016', 'หมายเหตุต้นฉบับ: ผศ. (เลขาโครงการ)', '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000244', 'จ้างที่ปรึกษาด้านเทคโนโลยีสารสนเทศและด้านระบบรักษาความปลอดภัยตามนโยบายภาครัฐ', 2564, 'GPD2569004', 'PNW2569001', 'BGT2569003', 'งบของปี 2564', NULL, 'IMP2569005', 1500000.00, 1500000.00, 'STP2569016', 'หมายเหตุต้นฉบับ: ผศ. (เลขาโครงการ)', '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000245', 'จ้างที่ปรึกษาด้านเทคโนโลยีสารสนเทศและด้านระบบรักษาความปลอดภัยตามนโยบายภาครัฐ', 2565, 'GPD2569004', 'PNW2569001', 'BGT2569003', 'งบของปี 2565', NULL, 'IMP2569005', 1500000.00, 1500000.00, 'STP2569016', 'หมายเหตุต้นฉบับ: ผศ. (เลขาโครงการ)', '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000246', 'จ้างที่ปรึกษาด้านการรักษาความมั่นคงปลอดภัยด้านระบบสารสนเทศของ สป.เพื่อขอการรับรองตามมาตรฐาน ISO/IEC 27001:2013', 2565, 'GPD2569004', 'PNW2569001', 'BGT2569003', 'งบของปี 2565', NULL, 'IMP2569005', 1500000.00, 1500000.00, 'STP2569016', 'หมายเหตุต้นฉบับ: พค. (เลขาโครงการ)', '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000247', 'จ้างที่ปรึกษาด้านเทคโนโลยีสารสนเทศและด้านระบบรักษาความปลอดภัยตามนโยบายภาครัฐ', 2566, 'GPD2569004', 'PNW2569001', 'BGT2569003', 'งบของปี 2566', NULL, 'IMP2569005', 1500000.00, 1500000.00, 'STP2569016', 'หมายเหตุต้นฉบับ: ผศ. (เลขาโครงการ)', '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000248', 'จ้างที่ปรึกษาศึกษาข้อมูลบริหารการจัดการองค์กรและบริการในรูปแบบบูรณาการและจัดทำนโยบายคุ้มครองข้อมูลส่วนบุคคลฯ', 2566, 'GPD2569004', 'PNW2569001', 'BGT2569003', 'งบของปี 2566', NULL, 'IMP2569005', 5000000.00, 5000000.00, 'STP2569016', 'หมายเหตุต้นฉบับ: พร. (เลขาโครงการ)', '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000249', 'ค่าใช้จ่ายในการเดินทางไปราชการต่างประเทศชั่วคราว', 2566, 'GPD2569006', 'PNW2569002', 'BGT2569003', 'งบของปี 2566', NULL, 'IMP2569006', 88200.00, 88200.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000250', 'จ้างบำรุงรักษาระบบบริหารศูนย์บริการประชาชนกระทรวงพาณิชย์ (MOC Service Center) ตามแนวทางมาตรฐานการให้บริการของศูนย์ราชการสะดวก(Government Easy Center : GECC) ของสำนักงานปลัดกระทรวงพาณิชย์และสำนักงานพาณิชย์จังหวัด', 2569, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569003', 224700.00, 224700.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000251', 'จ้างบำรุงรักษาระบบศูนย์บริการข้อมูล (Call Center) ของสำนักงานปลัดกระทรวงพาณิชย์', 2569, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569003', 109150.00, 109150.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000252', 'จ้างบำรุงรักษาระบบตอบรับอัตโนมัติของสายด่วน 1203', 2569, 'GPD2569001', 'PNW2569002', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569003', 48150.00, 48150.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000253', 'พัฒนาแอปพลิเคชันสำหรับบริการประชาชน ผุ้ประกอบการและเจ้าหน้าที่ของกระทรวงพาณิชย์ (Super App)', 2569, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2569', NULL, 'IMP2569001', 8250000.00, 8150000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000254', 'เพิ่มประสิทธิภาพระบบบริการอิเล็กทรอนิกส์ของกระทรวงพาณิชย์ (MOC e-Service)ในรูปแบบเบ็ดเสร็จ ณ จุดเดียว (Online One Stop Service)', 2569, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2569', NULL, 'IMP2569001', 6000000.00, 5900000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000255', 'พัฒนาระบบบริหารจัดการพิกัดศุลกากรและการจัดการโครงสร้างสินค้าของกระทรวงพาณิชย์', 2569, 'GPD2569003', 'PNW2569002', 'BGT2569002', 'งบของปี 2569', NULL, 'IMP2569001', 5000000.00, 5000000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000256', 'จ้างบำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล (CLOUD และ DR Site)', 2569, 'GPD2569001', 'PNW2569003', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569001', 33600000.00, 33600000.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000257', 'เช่าลิขสิทธิ์ระบบตรวจจับการโจมตีและตอบสนองต่อภัยคุกคามทางไซเบอร์', 2569, 'GPD2569008', 'PNW2569003', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569001', 4809500.00, 4809500.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000258', 'เช่าลิขสิทธิ์โปรแกรมสำหรับรองรับการปฏิบัติงาน', 2569, 'GPD2569008', 'PNW2569003', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569001', 1277400.00, 1277400.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000259', 'จ้างบำรุงรักษาระบบรายงานผลการปฏิบัติงานปลัดกระทรวงพาณิชย์', 2569, 'GPD2569009', 'PNW2569001', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569006', 102000.00, 0.00, 'STP2569016', 'หมายเหตุต้นฉบับ: ยังไม่ดำเนินการ เนื่องจากจะเสร็จสิ้นสิงหาคม 2568 รับประกัน 1 ปี = สิงหาคม 2569', '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000260', 'จ้างบำรุงรักษาระบบการบริหารจัดการรับเรื่องร้องเรียนหรือร้องทุกข์ของกระทรวงพาณิชย์', 2569, 'GPD2569009', 'PNW2569002', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569006', 149250.00, 0.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000261', 'ค่าลิขสิทธิ์และเช่าโปรแกรมของคณะผู้แทนถาวรไทยประจำองค์การค้าโลกและองค์การทรัพย์สินทางปัญญาโลก', 2569, 'GPD2569003', 'PNW2569001', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569006', 1695800.00, 355600.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000262', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์สำนักงานปลัดกระทรวงพาณิชย์ (สำนักงานพาณิชย์ในต่างประเทศ)', 2569, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'งบของปี 2569', NULL, 'IMP2569006', 341600.00, 341600.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000263', 'ค่าใช้จ่ายในการเดินทางไปต่างประเทศ', 2569, 'GPD2569006', 'PNW2569001', 'BGT2569003', 'งบของปี 2569', NULL, 'IMP2569006', 88200.00, 88200.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000264', 'รายการอื่นๆที่มีความจำเป็น', 2569, 'GPD2569006', 'PNW2569002', 'BGT2569001', 'งบของปี 2569', NULL, 'IMP2569006', 50.00, 224100.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28'),
('PRJIMP000265', 'จ้างบำรุงรักษาอุปกรณ์สนับสนุนศูนย์ข้อมูลและเครือข่ายคอมพิวเตอร์ (Data Center) ของกระทรวงพาณิชย์', 2570, 'GPD2569001', 'PNW2569001', 'BGT2569001', NULL, NULL, 'IMP2569001', 0.00, 3000000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000266', 'จ้างบำรุงรักษาเครื่องคอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์', 2570, 'GPD2569001', 'PNW2569001', 'BGT2569001', NULL, NULL, 'IMP2569001', 0.00, 1490000.00, 'STP2569001', NULL, '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000267', 'จ้างบำรุงรักษาระบบเครือข่ายสารสนเทศของกระทรวงพาณิชย์', 2570, 'GPD2569001', 'PNW2569001', 'BGT2569001', NULL, NULL, 'IMP2569001', 0.00, 1300000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000268', 'จ้างบำรุงรักษาอุปกรณ์นำเสนอข้อมูลศูนย์ปฏิบัติการกระทรวงพาณิชย์ (MOC Operation Room)', 2570, 'GPD2569001', 'PNW2569001', 'BGT2569001', NULL, NULL, 'IMP2569001', 0.00, 900000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000269', 'จ้างบำรุงรักษาระบบบริหารจัดการการเรียนรู้ด้วยตนเอง (e-Learning) พร้อมระบบห้องเรียนเสมือน (Virtual Class Room)', 2570, 'GPD2569001', 'PNW2569001', 'BGT2569001', NULL, NULL, 'IMP2569003', 0.00, 481500.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000270', 'จ้างบำรุงรักษาระบบห้องสมุดอิเล็กทรอนิกส์ (e-Library)', 2570, 'GPD2569001', 'PNW2569001', 'BGT2569001', NULL, NULL, 'IMP2569003', 0.00, 275000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000271', 'จ้างบำรุงรักษาระบบบริหารจัดการบุคลากรสำนักงานปลัดกระทรวงพาณิชย์', 2570, 'GPD2569001', 'PNW2569001', 'BGT2569001', NULL, NULL, 'IMP2569003', 0.00, 229000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000272', 'จ้างบำรุงรักษาระบบรายงานผลการปฏิบัติงาน\r\nสำนักงานปลัดกระทรวงพาณิชย์', 2570, 'GPD2569001', 'PNW2569001', 'BGT2569001', NULL, NULL, 'IMP2569003', 0.00, 203900.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000273', 'จ้างทดสอบเจาะระบบและตรวจสอบช่องโหว่ระบบงานสารสนเทศของสำนักงานปลัดกระทรวงพาณิชย์', 2570, 'GPD2569001', 'PNW2569001', 'BGT2569001', NULL, NULL, 'IMP2569001', 0.00, 1192000.00, 'STP2569001', NULL, '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000274', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2570, 'GPD2569002', 'PNW2569001', 'BGT2569001', NULL, NULL, 'IMP2569004', 0.00, 26288600.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000275', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของ พณ. (ISP)', 2570, 'GPD2569002', 'PNW2569001', 'BGT2569001', NULL, NULL, 'IMP2569001', 0.00, 26288600.00, 'STP2569001', 'หมายเหตุต้นฉบับ: ดำเนินการเช่ารอบ 10 เดือน ด้วยวิธี e-bidding', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000276', 'เช่าประชุมทางไกล (Web Conference /Video Streaming) ของ สป.', 2570, 'GPD2569002', 'PNW2569001', 'BGT2569001', NULL, NULL, 'IMP2569002', 0.00, 3400000.00, 'STP2569001', NULL, '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000277', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์ (ส่วนกลาง)', 2570, 'GPD2569003', 'PNW2569001', 'BGT2569002', NULL, NULL, 'IMP2569001', 0.00, 1667000.00, 'STP2569001', NULL, '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000278', 'ซื้อครุภัณฑ์คอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์ (ภูมิภาค)', 2570, 'GPD2569003', 'PNW2569002', 'BGT2569002', NULL, NULL, 'IMP2569001', 0.00, 32319000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: อยู่ระหว่างการจัดทำ (ร่าง) TOR', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000279', 'ซื้อลิขสิทธิ์คอมพิวเตอร์สำนักงานปลัดกระทรวงพาณิชย์', 2570, 'GPD2569003', 'PNW2569001', 'BGT2569002', NULL, NULL, 'IMP2569001', 0.00, 10593000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: อยูู่่ระหว่างการประกาศเชิญชวน', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000280', 'จ้างที่ปรึกษาด้านเทคโนโลยีสารสนเทศและด้านระบบรักษาความปลอดภัยตามนโยบายภาครัฐ', 2570, 'GPD2569004', 'PNW2569001', 'BGT2569003', NULL, NULL, 'IMP2569005', 0.00, 1021700.00, 'STP2569001', 'หมายเหตุต้นฉบับ: อยูู่่ระหว่างการประกาศเชิญชวน', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000281', 'ค่าใช้จ่ายในการเดินทางไปราชการต่างประเทศชั่วคราว', 2570, 'GPD2569006', 'PNW2569001', 'BGT2569003', NULL, NULL, NULL, 0.00, 88200.00, 'STP2569001', NULL, '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000282', 'จ้างบำรุงรักษาระบบคอมพิวเตอร์และเครือข่ายสำนักงานพาณิชย์จังหวัด 76  จังหวัด', 2570, 'GPD2569001', 'PNW2569002', 'BGT2569001', NULL, NULL, 'IMP2569001', 0.00, 2181500.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000283', 'จ้างบำรุงรักษาระบบบริหารกิจกรรมและฐานข้อมูล Big Data ผู้รับบริการกระทรวงพาณิชย์', 2570, 'GPD2569001', 'PNW2569002', 'BGT2569001', NULL, NULL, 'IMP2569004', 0.00, 2000000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000284', 'จ้างบำรุงรักษาระบบติดตามประเมินผลสัมฤทธิ์การดำเนินงานของสำนักงานพาณิชย์จังหวัด', 2570, 'GPD2569001', 'PNW2569002', 'BGT2569001', NULL, NULL, 'IMP2569004', 0.00, 1200000.00, 'STP2569001', NULL, '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000285', 'จ้างบำรุงรักษาระบบบริหารข้อมูลสินค้าเกษตรและตลาดดิจิทัลเพื่อการบริการประชาชน (Platform เกษตรผลิต พาณิชย์ตลาด) ผ่าน Mobile Application', 2570, 'GPD2569001', 'PNW2569002', 'BGT2569001', NULL, NULL, 'IMP2569004', 0.00, 1080000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000286', 'จ้างบำรุงรักษาระบบข้อมูลสถิติการค้าระหว่างประเทศของไทย', 2570, 'GPD2569001', 'PNW2569002', 'BGT2569001', NULL, NULL, 'IMP2569004', 0.00, 1065000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000287', 'จ้างบำรุงรักษาระบบมาตรฐานข้อมูลกระทรวงพาณิชย์และระบบข้อมูลเปิดเผยของกระทรวงพาณิชย์', 2570, 'GPD2569001', 'PNW2569002', 'BGT2569001', NULL, NULL, 'IMP2569004', 0.00, 971000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000288', 'จ้างบำรุงรักษาระบบสารสนเทศสนับสนุนการเชื่อมโยงข้อมูลและติดตามประเมินผลการตรวจราชการของกระทรวงพาณิชย์ (MOC e-Inspection)', 2570, 'GPD2569001', 'PNW2569002', 'BGT2569001', NULL, NULL, 'IMP2569004', 0.00, 810000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000289', 'จ้างบำรุงรักษาระบบการบริหารจัดการรับเรื่องร้องเรียนหรือร้องทุกข์ของกระทรวงพาณิชย์', 2570, 'GPD2569001', 'PNW2569002', 'BGT2569001', NULL, NULL, 'IMP2569003', 0.00, 477600.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000290', 'ระบบบริหารศูนย์บริการประชาชนกระทรวงพาณิชย์ (MOC Service Center) ตามแนวทางมาตรฐานการให้บริการของศูนย์ราชการสะดวก (Government Easy Contact Center : GECC) ของสำนักงานปลัด\r\nกระทรวงพาณิชย์และสำนักงานพาณิชย์จังหวัด', 2570, 'GPD2569001', 'PNW2569002', 'BGT2569001', NULL, NULL, 'IMP2569003', 0.00, 224700.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000291', 'ระบบศูนย์บริการข้อมูล (Call Center) \r\nของสำนักงานปลัดกระทรวงพาณิชย์', 2570, 'GPD2569001', 'PNW2569002', 'BGT2569001', NULL, NULL, 'IMP2569003', 0.00, 109150.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000292', 'ระบบตอบรับอัตโนมัติของสายด่วน 1203', 2570, 'GPD2569001', 'PNW2569002', 'BGT2569001', NULL, NULL, 'IMP2569003', 0.00, 48150.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000293', 'ระบบจองคิวออนไลน์ศูนย์บริการประชาชนของสำนักงานพาณิชย์จังหวัด', 2570, NULL, 'PNW2569002', 'BGT2569001', NULL, NULL, 'IMP2569003', 0.00, 295000.00, 'STP2569001', NULL, '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000294', 'ระบบ Mobile Application (MOC GO)', 2570, NULL, 'PNW2569002', 'BGT2569001', NULL, NULL, 'IMP2569003', 0.00, 60000.00, 'STP2569001', NULL, '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000295', 'รายการอื่น ๆ ที่มีความจำเป็น', 2570, NULL, 'PNW2569002', 'BGT2569001', NULL, NULL, NULL, 0.00, 1980000.00, 'STP2569001', NULL, '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000296', 'จ้างบำรุงรักษาระบบบูรณาการสารสนเทศและฐานข้อมูล (CLOUD และ DR Site)', 2570, 'GPD2569001', 'PNW2569003', 'BGT2569001', NULL, NULL, 'IMP2569001', 0.00, 33600000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: รอเอกสารสัญญาจ้างจากพัสดุ', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000297', 'จ้างจัดหา Public Cloud ของสำนักงานปลัดกระทรวงพาณิชย์', 2570, NULL, 'PNW2569003', 'BGT2569001', NULL, NULL, 'IMP2569001', 0.00, 22008800.00, 'STP2569001', 'หมายเหตุต้นฉบับ: อยูู่่ระหว่างการแต่งตั้ง คกก. จัดทำ (ร่าง) TOR', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000298', 'พาณิชย์อัจฉริยะ (SMART MOC+)', 2570, NULL, 'PNW2569003', 'BGT2569002', NULL, NULL, 'IMP2569001', 0.00, 36000000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: อยูู่่ระหว่างการแต่งตั้ง คกก. จัดทำ (ร่าง) TOR', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000299', 'ยกระดับพัฒนาศูนย์บริการประชาชน กระทรวงพาณิชย์ (MOC Service Center) ด้วยปัญญาประดิษฐ์ (Artificial Intelligence : AI))', 2570, NULL, 'PNW2569003', 'BGT2569002', NULL, NULL, 'IMP2569001', 0.00, 11960000.00, 'STP2569001', 'หมายเหตุต้นฉบับ: อยู่ระหว่างการจัดทำ (ร่าง) TOR', '2026-11-13 08:07:09', '2026-11-23 03:34:34'),
('PRJIMP000300', 'ครุภัณฑ์คอมพิวเตอร์และอุปกรณ์สำนักงานปลัดกระทรวงพาณิชย์ (สำนักงานพาณิชย์ในต่างประเทศ ณ คณะผู้แทนถาวรไทยประจำองค์การการค้างโลกและองค์การทรัพย์สินทางปัญญาโลก) ***(โอนเงินไปให้หน่วยดำเนินการเอง)***', 2570, 'GPD2569003', 'PNW2569001', 'BGT2569002', 'โอนให้หน่วยงานดำเนินการเอง', NULL, 'IMP2569006', 0.00, 1185200.00, 'STP2569016', NULL, '2026-11-13 08:07:09', '2026-11-23 03:29:28');

-- --------------------------------------------------------

--
-- Table structure for table `project_committees`
--

CREATE TABLE `project_committees` (
  `id` int(11) NOT NULL,
  `project_id` varchar(50) NOT NULL COMMENT 'รหัสโครงการ',
  `committee_type` enum('TOR','EVALUATION','INSPECTION') NOT NULL COMMENT 'ประเภท (TOR, พิจารณาผล, ตรวจรับ)',
  `employee_id` varchar(50) NOT NULL COMMENT 'รหัสบุคลากร',
  `committee_id` varchar(50) NOT NULL COMMENT 'รหัสตำแหน่งในชุดกรรมการ',
  `appointment_order_no` varchar(100) DEFAULT NULL COMMENT 'เลขที่คำสั่งแต่งตั้ง',
  `notes` varchar(255) DEFAULT NULL COMMENT 'หมายเหตุ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางการแต่งตั้งคณะกรรมการโครงการ';

--
-- Dumping data for table `project_committees`
--

INSERT INTO `project_committees` (`id`, `project_id`, `committee_type`, `employee_id`, `committee_id`, `appointment_order_no`, `notes`) VALUES
(1, 'PRJIMP000190', 'TOR', 'EPY2569004', 'CMP2569001', NULL, NULL),
(2, 'PRJIMP000190', 'TOR', 'EPY2569008', 'CMP2569002', NULL, NULL),
(3, 'PRJIMP000190', 'TOR', 'EPY2569027', 'CMP2569002', NULL, NULL),
(4, 'PRJIMP000190', 'TOR', 'EPY2569028', 'CMP2569002', NULL, NULL),
(5, 'PRJIMP000190', 'TOR', 'EPY2569034', 'CMP2569003', NULL, NULL),
(6, 'PRJIMP000190', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(7, 'PRJIMP000190', 'EVALUATION', 'EPY2569008', 'CMP2569002', NULL, NULL),
(8, 'PRJIMP000190', 'EVALUATION', 'EPY2569017', 'CMP2569002', NULL, NULL),
(9, 'PRJIMP000190', 'EVALUATION', 'EPY2569028', 'CMP2569002', NULL, NULL),
(10, 'PRJIMP000190', 'EVALUATION', 'EPY2569014', 'CMP2569003', NULL, NULL),
(11, 'PRJIMP000190', 'INSPECTION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(12, 'PRJIMP000190', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(13, 'PRJIMP000190', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(14, 'PRJIMP000190', 'INSPECTION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(15, 'PRJIMP000190', 'INSPECTION', 'EPY2569034', 'CMP2569003', NULL, NULL),
(16, 'PRJIMP000191', 'TOR', 'EPY2569002', 'CMP2569001', NULL, NULL),
(17, 'PRJIMP000191', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(18, 'PRJIMP000191', 'TOR', 'EPY2569005', 'CMP2569002', NULL, NULL),
(19, 'PRJIMP000191', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(20, 'PRJIMP000191', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(21, 'PRJIMP000191', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(22, 'PRJIMP000191', 'TOR', 'EPY2569016', 'CMP2569002', NULL, NULL),
(23, 'PRJIMP000191', 'TOR', 'EPY2569030', 'CMP2569002', NULL, NULL),
(24, 'PRJIMP000191', 'TOR', 'EPY2569024', 'CMP2569003', NULL, NULL),
(25, 'PRJIMP000191', 'EVALUATION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(26, 'PRJIMP000191', 'EVALUATION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(27, 'PRJIMP000191', 'EVALUATION', 'EPY2569008', 'CMP2569002', NULL, NULL),
(28, 'PRJIMP000191', 'EVALUATION', 'EPY2569009', 'CMP2569002', NULL, NULL),
(29, 'PRJIMP000191', 'EVALUATION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(30, 'PRJIMP000191', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(31, 'PRJIMP000191', 'EVALUATION', 'EPY2569028', 'CMP2569002', NULL, NULL),
(32, 'PRJIMP000191', 'EVALUATION', 'EPY2569024', 'CMP2569002', NULL, NULL),
(33, 'PRJIMP000191', 'EVALUATION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(34, 'PRJIMP000191', 'INSPECTION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(35, 'PRJIMP000191', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(36, 'PRJIMP000191', 'INSPECTION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(37, 'PRJIMP000191', 'INSPECTION', 'EPY2569006', 'CMP2569002', NULL, NULL),
(38, 'PRJIMP000191', 'INSPECTION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(39, 'PRJIMP000191', 'INSPECTION', 'EPY2569023', 'CMP2569002', NULL, NULL),
(40, 'PRJIMP000191', 'INSPECTION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(41, 'PRJIMP000191', 'INSPECTION', 'EPY2569034', 'CMP2569002', NULL, NULL),
(42, 'PRJIMP000191', 'INSPECTION', 'EPY2569020', 'CMP2569003', NULL, NULL),
(43, 'PRJIMP000192', 'TOR', 'EPY2569025', 'CMP2569001', NULL, NULL),
(44, 'PRJIMP000192', 'TOR', 'EPY2569020', 'CMP2569002', NULL, NULL),
(45, 'PRJIMP000192', 'TOR', 'EPY2569028', 'CMP2569003', NULL, NULL),
(46, 'PRJIMP000192', 'EVALUATION', 'EPY2569003', 'CMP2569001', NULL, NULL),
(47, 'PRJIMP000192', 'EVALUATION', 'EPY2569034', 'CMP2569002', NULL, NULL),
(48, 'PRJIMP000192', 'EVALUATION', 'EPY2569026', 'CMP2569003', NULL, NULL),
(49, 'PRJIMP000192', 'INSPECTION', 'EPY2569025', 'CMP2569001', NULL, NULL),
(50, 'PRJIMP000192', 'INSPECTION', 'EPY2569020', 'CMP2569002', NULL, NULL),
(51, 'PRJIMP000192', 'INSPECTION', 'EPY2569028', 'CMP2569003', NULL, NULL),
(52, 'PRJIMP000193', 'TOR', 'EPY2569005', 'CMP2569001', NULL, NULL),
(53, 'PRJIMP000193', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(54, 'PRJIMP000193', 'TOR', 'EPY2569013', 'CMP2569003', NULL, NULL),
(55, 'PRJIMP000193', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(56, 'PRJIMP000193', 'EVALUATION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(57, 'PRJIMP000193', 'EVALUATION', 'EPY2569020', 'CMP2569003', NULL, NULL),
(58, 'PRJIMP000193', 'INSPECTION', 'EPY2569005', 'CMP2569001', NULL, NULL),
(59, 'PRJIMP000193', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(60, 'PRJIMP000193', 'INSPECTION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(61, 'PRJIMP000194', 'TOR', 'EPY2569005', 'CMP2569001', NULL, NULL),
(62, 'PRJIMP000194', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(63, 'PRJIMP000194', 'TOR', 'EPY2569012', 'CMP2569002', NULL, NULL),
(64, 'PRJIMP000194', 'TOR', 'EPY2569017', 'CMP2569002', NULL, NULL),
(65, 'PRJIMP000194', 'TOR', 'EPY2569013', 'CMP2569003', NULL, NULL),
(66, 'PRJIMP000194', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(67, 'PRJIMP000194', 'EVALUATION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(68, 'PRJIMP000194', 'EVALUATION', 'EPY2569023', 'CMP2569002', NULL, NULL),
(69, 'PRJIMP000194', 'EVALUATION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(70, 'PRJIMP000194', 'EVALUATION', 'EPY2569020', 'CMP2569003', NULL, NULL),
(71, 'PRJIMP000194', 'INSPECTION', 'EPY2569005', 'CMP2569001', NULL, NULL),
(72, 'PRJIMP000194', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(73, 'PRJIMP000194', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(74, 'PRJIMP000194', 'INSPECTION', 'EPY2569017', 'CMP2569002', NULL, NULL),
(75, 'PRJIMP000194', 'INSPECTION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(76, 'PRJIMP000195', 'TOR', 'EPY2569004', 'CMP2569001', NULL, NULL),
(77, 'PRJIMP000195', 'TOR', 'EPY2569031', 'CMP2569002', NULL, NULL),
(78, 'PRJIMP000195', 'TOR', 'EPY2569021', 'CMP2569003', NULL, NULL),
(79, 'PRJIMP000195', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(80, 'PRJIMP000195', 'EVALUATION', 'EPY2569028', 'CMP2569002', NULL, NULL),
(81, 'PRJIMP000195', 'EVALUATION', 'EPY2569034', 'CMP2569003', NULL, NULL),
(82, 'PRJIMP000195', 'INSPECTION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(83, 'PRJIMP000195', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(84, 'PRJIMP000195', 'INSPECTION', 'EPY2569021', 'CMP2569003', NULL, NULL),
(85, 'PRJIMP000196', 'TOR', 'EPY2569006', 'CMP2569001', NULL, NULL),
(86, 'PRJIMP000196', 'INSPECTION', 'EPY2569049', 'CMP2569001', NULL, NULL),
(87, 'PRJIMP000196', 'INSPECTION', 'EPY2569050', 'CMP2569002', NULL, NULL),
(88, 'PRJIMP000196', 'INSPECTION', 'EPY2569051', 'CMP2569002', NULL, NULL),
(89, 'PRJIMP000196', 'INSPECTION', 'EPY2569017', 'CMP2569002', NULL, NULL),
(90, 'PRJIMP000196', 'INSPECTION', 'EPY2569022', 'CMP2569003', NULL, NULL),
(91, 'PRJIMP000197', 'TOR', 'EPY2569007', 'CMP2569001', NULL, NULL),
(92, 'PRJIMP000197', 'INSPECTION', 'EPY2569040', 'CMP2569001', NULL, NULL),
(93, 'PRJIMP000197', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(94, 'PRJIMP000197', 'INSPECTION', 'EPY2569046', 'CMP2569003', NULL, NULL),
(95, 'PRJIMP000198', 'TOR', 'EPY2569007', 'CMP2569001', NULL, NULL),
(96, 'PRJIMP000198', 'INSPECTION', 'EPY2569047', 'CMP2569001', NULL, NULL),
(97, 'PRJIMP000198', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(98, 'PRJIMP000198', 'INSPECTION', 'EPY2569048', 'CMP2569003', NULL, NULL),
(99, 'PRJIMP000230', 'TOR', 'EPY2569001', 'CMP2569001', NULL, NULL),
(100, 'PRJIMP000231', 'TOR', 'EPY2569001', 'CMP2569001', NULL, NULL),
(101, 'PRJIMP000230', 'TOR', 'EPY2569003', 'CMP2569002', NULL, NULL),
(102, 'PRJIMP000231', 'TOR', 'EPY2569003', 'CMP2569002', NULL, NULL),
(103, 'PRJIMP000230', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(104, 'PRJIMP000231', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(105, 'PRJIMP000230', 'TOR', 'EPY2569005', 'CMP2569002', NULL, NULL),
(106, 'PRJIMP000231', 'TOR', 'EPY2569005', 'CMP2569002', NULL, NULL),
(107, 'PRJIMP000230', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(108, 'PRJIMP000231', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(109, 'PRJIMP000230', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(110, 'PRJIMP000231', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(111, 'PRJIMP000230', 'TOR', 'EPY2569018', 'CMP2569002', NULL, NULL),
(112, 'PRJIMP000231', 'TOR', 'EPY2569018', 'CMP2569002', NULL, NULL),
(113, 'PRJIMP000230', 'TOR', 'EPY2569028', 'CMP2569002', NULL, NULL),
(114, 'PRJIMP000231', 'TOR', 'EPY2569028', 'CMP2569002', NULL, NULL),
(115, 'PRJIMP000230', 'TOR', 'EPY2569030', 'CMP2569003', NULL, NULL),
(116, 'PRJIMP000231', 'TOR', 'EPY2569030', 'CMP2569003', NULL, NULL),
(117, 'PRJIMP000230', 'EVALUATION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(118, 'PRJIMP000231', 'EVALUATION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(119, 'PRJIMP000230', 'EVALUATION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(120, 'PRJIMP000231', 'EVALUATION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(121, 'PRJIMP000230', 'EVALUATION', 'EPY2569009', 'CMP2569002', NULL, NULL),
(122, 'PRJIMP000231', 'EVALUATION', 'EPY2569009', 'CMP2569002', NULL, NULL),
(123, 'PRJIMP000230', 'EVALUATION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(124, 'PRJIMP000231', 'EVALUATION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(125, 'PRJIMP000230', 'EVALUATION', 'EPY2569008', 'CMP2569002', NULL, NULL),
(126, 'PRJIMP000231', 'EVALUATION', 'EPY2569008', 'CMP2569002', NULL, NULL),
(127, 'PRJIMP000230', 'EVALUATION', 'EPY2569024', 'CMP2569002', NULL, NULL),
(128, 'PRJIMP000231', 'EVALUATION', 'EPY2569024', 'CMP2569002', NULL, NULL),
(129, 'PRJIMP000230', 'EVALUATION', 'EPY2569031', 'CMP2569002', NULL, NULL),
(130, 'PRJIMP000231', 'EVALUATION', 'EPY2569031', 'CMP2569002', NULL, NULL),
(131, 'PRJIMP000230', 'EVALUATION', 'EPY2569034', 'CMP2569002', NULL, NULL),
(132, 'PRJIMP000231', 'EVALUATION', 'EPY2569034', 'CMP2569002', NULL, NULL),
(133, 'PRJIMP000230', 'EVALUATION', 'EPY2569022', 'CMP2569003', NULL, NULL),
(134, 'PRJIMP000231', 'EVALUATION', 'EPY2569022', 'CMP2569003', NULL, NULL),
(135, 'PRJIMP000230', 'INSPECTION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(136, 'PRJIMP000231', 'INSPECTION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(137, 'PRJIMP000230', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(138, 'PRJIMP000231', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(139, 'PRJIMP000230', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(140, 'PRJIMP000231', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(141, 'PRJIMP000230', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(142, 'PRJIMP000231', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(143, 'PRJIMP000230', 'INSPECTION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(144, 'PRJIMP000231', 'INSPECTION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(145, 'PRJIMP000230', 'INSPECTION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(146, 'PRJIMP000231', 'INSPECTION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(147, 'PRJIMP000230', 'INSPECTION', 'EPY2569020', 'CMP2569002', NULL, NULL),
(148, 'PRJIMP000231', 'INSPECTION', 'EPY2569020', 'CMP2569002', NULL, NULL),
(149, 'PRJIMP000230', 'INSPECTION', 'EPY2569028', 'CMP2569002', NULL, NULL),
(150, 'PRJIMP000231', 'INSPECTION', 'EPY2569028', 'CMP2569002', NULL, NULL),
(151, 'PRJIMP000230', 'INSPECTION', 'EPY2569030', 'CMP2569003', NULL, NULL),
(152, 'PRJIMP000231', 'INSPECTION', 'EPY2569030', 'CMP2569003', NULL, NULL),
(153, 'PRJIMP000232', 'TOR', 'EPY2569002', 'CMP2569001', NULL, NULL),
(154, 'PRJIMP000232', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(155, 'PRJIMP000232', 'TOR', 'EPY2569005', 'CMP2569002', NULL, NULL),
(156, 'PRJIMP000232', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(157, 'PRJIMP000232', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(158, 'PRJIMP000232', 'TOR', 'EPY2569016', 'CMP2569002', NULL, NULL),
(159, 'PRJIMP000232', 'TOR', 'EPY2569013', 'CMP2569002', NULL, NULL),
(160, 'PRJIMP000232', 'TOR', 'EPY2569030', 'CMP2569002', NULL, NULL),
(161, 'PRJIMP000232', 'TOR', 'EPY2569020', 'CMP2569003', NULL, NULL),
(162, 'PRJIMP000232', 'EVALUATION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(163, 'PRJIMP000232', 'EVALUATION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(164, 'PRJIMP000232', 'EVALUATION', 'EPY2569009', 'CMP2569002', NULL, NULL),
(165, 'PRJIMP000232', 'EVALUATION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(166, 'PRJIMP000232', 'EVALUATION', 'EPY2569014', 'CMP2569002', NULL, NULL),
(167, 'PRJIMP000232', 'EVALUATION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(168, 'PRJIMP000232', 'EVALUATION', 'EPY2569017', 'CMP2569002', NULL, NULL),
(169, 'PRJIMP000232', 'EVALUATION', 'EPY2569028', 'CMP2569002', NULL, NULL),
(170, 'PRJIMP000232', 'EVALUATION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(171, 'PRJIMP000232', 'INSPECTION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(172, 'PRJIMP000232', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(173, 'PRJIMP000232', 'INSPECTION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(174, 'PRJIMP000232', 'INSPECTION', 'EPY2569006', 'CMP2569002', NULL, NULL),
(175, 'PRJIMP000232', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(176, 'PRJIMP000232', 'INSPECTION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(177, 'PRJIMP000232', 'INSPECTION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(178, 'PRJIMP000232', 'INSPECTION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(179, 'PRJIMP000232', 'INSPECTION', 'EPY2569020', 'CMP2569003', NULL, NULL),
(180, 'PRJIMP000233', 'TOR', 'EPY2569002', 'CMP2569001', NULL, NULL),
(181, 'PRJIMP000233', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(182, 'PRJIMP000233', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(183, 'PRJIMP000233', 'TOR', 'EPY2569018', 'CMP2569002', NULL, NULL),
(184, 'PRJIMP000233', 'TOR', 'EPY2569020', 'CMP2569002', NULL, NULL),
(185, 'PRJIMP000233', 'TOR', 'EPY2569030', 'CMP2569002', NULL, NULL),
(186, 'PRJIMP000233', 'TOR', 'EPY2569034', 'CMP2569003', NULL, NULL),
(187, 'PRJIMP000233', 'EVALUATION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(188, 'PRJIMP000233', 'EVALUATION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(189, 'PRJIMP000233', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(190, 'PRJIMP000233', 'EVALUATION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(191, 'PRJIMP000233', 'EVALUATION', 'EPY2569031', 'CMP2569002', NULL, NULL),
(192, 'PRJIMP000233', 'EVALUATION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(193, 'PRJIMP000233', 'EVALUATION', 'EPY2569021', 'CMP2569003', NULL, NULL),
(194, 'PRJIMP000233', 'INSPECTION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(195, 'PRJIMP000233', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(196, 'PRJIMP000233', 'INSPECTION', 'EPY2569006', 'CMP2569002', NULL, NULL),
(197, 'PRJIMP000233', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(198, 'PRJIMP000233', 'INSPECTION', 'EPY2569008', 'CMP2569002', NULL, NULL),
(199, 'PRJIMP000233', 'INSPECTION', 'EPY2569020', 'CMP2569002', NULL, NULL),
(200, 'PRJIMP000233', 'INSPECTION', 'EPY2569034', 'CMP2569003', NULL, NULL),
(201, 'PRJIMP000234', 'TOR', 'EPY2569002', 'CMP2569001', NULL, NULL),
(202, 'PRJIMP000234', 'TOR', 'EPY2569003', 'CMP2569002', NULL, NULL),
(203, 'PRJIMP000234', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(204, 'PRJIMP000234', 'TOR', 'EPY2569005', 'CMP2569002', NULL, NULL),
(205, 'PRJIMP000234', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(206, 'PRJIMP000234', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(207, 'PRJIMP000234', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(208, 'PRJIMP000234', 'TOR', 'EPY2569027', 'CMP2569002', NULL, NULL),
(209, 'PRJIMP000234', 'TOR', 'EPY2569018', 'CMP2569003', NULL, NULL),
(210, 'PRJIMP000234', 'EVALUATION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(211, 'PRJIMP000234', 'EVALUATION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(212, 'PRJIMP000234', 'EVALUATION', 'EPY2569014', 'CMP2569002', NULL, NULL),
(213, 'PRJIMP000234', 'EVALUATION', 'EPY2569020', 'CMP2569002', NULL, NULL),
(214, 'PRJIMP000234', 'EVALUATION', 'EPY2569017', 'CMP2569003', NULL, NULL),
(215, 'PRJIMP000234', 'INSPECTION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(216, 'PRJIMP000234', 'INSPECTION', 'EPY2569003', 'CMP2569002', NULL, NULL),
(217, 'PRJIMP000234', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(218, 'PRJIMP000234', 'INSPECTION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(219, 'PRJIMP000234', 'INSPECTION', 'EPY2569006', 'CMP2569002', NULL, NULL),
(220, 'PRJIMP000234', 'INSPECTION', 'EPY2569007', 'CMP2569002', NULL, NULL),
(221, 'PRJIMP000234', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(222, 'PRJIMP000234', 'INSPECTION', 'EPY2569027', 'CMP2569002', NULL, NULL),
(223, 'PRJIMP000234', 'INSPECTION', 'EPY2569018', 'CMP2569003', NULL, NULL),
(224, 'PRJIMP000235', 'TOR', 'EPY2569025', 'CMP2569001', NULL, NULL),
(225, 'PRJIMP000235', 'TOR', 'EPY2569014', 'CMP2569002', NULL, NULL),
(226, 'PRJIMP000235', 'TOR', 'EPY2569015', 'CMP2569002', NULL, NULL),
(227, 'PRJIMP000235', 'TOR', 'EPY2569023', 'CMP2569002', NULL, NULL),
(228, 'PRJIMP000235', 'TOR', 'EPY2569030', 'CMP2569003', NULL, NULL),
(229, 'PRJIMP000235', 'EVALUATION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(230, 'PRJIMP000235', 'EVALUATION', 'EPY2569014', 'CMP2569002', NULL, NULL),
(231, 'PRJIMP000235', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(232, 'PRJIMP000235', 'EVALUATION', 'EPY2569031', 'CMP2569002', NULL, NULL),
(233, 'PRJIMP000235', 'EVALUATION', 'EPY2569026', 'CMP2569003', NULL, NULL),
(234, 'PRJIMP000235', 'INSPECTION', 'EPY2569025', 'CMP2569001', NULL, NULL),
(235, 'PRJIMP000235', 'INSPECTION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(236, 'PRJIMP000235', 'INSPECTION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(237, 'PRJIMP000235', 'INSPECTION', 'EPY2569034', 'CMP2569002', NULL, NULL),
(238, 'PRJIMP000235', 'INSPECTION', 'EPY2569030', 'CMP2569003', NULL, NULL),
(239, 'PRJIMP000236', 'TOR', 'EPY2569004', 'CMP2569001', NULL, NULL),
(240, 'PRJIMP000236', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(241, 'PRJIMP000236', 'EVALUATION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(242, 'PRJIMP000236', 'EVALUATION', 'EPY2569008', 'CMP2569003', NULL, NULL),
(243, 'PRJIMP000236', 'INSPECTION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(244, 'PRJIMP000236', 'INSPECTION', 'EPY2569017', 'CMP2569002', NULL, NULL),
(245, 'PRJIMP000236', 'INSPECTION', 'EPY2569014', 'CMP2569003', NULL, NULL),
(246, 'PRJIMP000237', 'TOR', 'EPY2569007', 'CMP2569001', NULL, NULL),
(247, 'PRJIMP000237', 'TOR', 'EPY2569015', 'CMP2569002', NULL, NULL),
(248, 'PRJIMP000237', 'TOR', 'EPY2569009', 'CMP2569003', NULL, NULL),
(249, 'PRJIMP000237', 'EVALUATION', 'EPY2569003', 'CMP2569001', NULL, NULL),
(250, 'PRJIMP000237', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(251, 'PRJIMP000237', 'EVALUATION', 'EPY2569019', 'CMP2569003', NULL, NULL),
(252, 'PRJIMP000237', 'INSPECTION', 'EPY2569007', 'CMP2569001', NULL, NULL),
(253, 'PRJIMP000237', 'INSPECTION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(254, 'PRJIMP000237', 'INSPECTION', 'EPY2569009', 'CMP2569003', NULL, NULL),
(255, 'PRJIMP000238', 'TOR', 'EPY2569007', 'CMP2569001', NULL, NULL),
(256, 'PRJIMP000238', 'TOR', 'EPY2569015', 'CMP2569002', NULL, NULL),
(257, 'PRJIMP000238', 'TOR', 'EPY2569009', 'CMP2569003', NULL, NULL),
(258, 'PRJIMP000238', 'EVALUATION', 'EPY2569003', 'CMP2569001', NULL, NULL),
(259, 'PRJIMP000238', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(260, 'PRJIMP000238', 'EVALUATION', 'EPY2569019', 'CMP2569003', NULL, NULL),
(261, 'PRJIMP000238', 'INSPECTION', 'EPY2569007', 'CMP2569001', NULL, NULL),
(262, 'PRJIMP000238', 'INSPECTION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(263, 'PRJIMP000238', 'INSPECTION', 'EPY2569009', 'CMP2569003', NULL, NULL),
(264, 'PRJIMP000239', 'TOR', 'EPY2569007', 'CMP2569001', NULL, NULL),
(265, 'PRJIMP000239', 'TOR', 'EPY2569058', 'CMP2569002', NULL, NULL),
(266, 'PRJIMP000239', 'TOR', 'EPY2569012', 'CMP2569003', NULL, NULL),
(267, 'PRJIMP000239', 'EVALUATION', 'EPY2569054', 'CMP2569001', NULL, NULL),
(268, 'PRJIMP000239', 'EVALUATION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(269, 'PRJIMP000239', 'EVALUATION', 'EPY2569056', 'CMP2569003', NULL, NULL),
(270, 'PRJIMP000239', 'INSPECTION', 'EPY2569055', 'CMP2569001', NULL, NULL),
(271, 'PRJIMP000239', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(272, 'PRJIMP000239', 'INSPECTION', 'EPY2569057', 'CMP2569003', NULL, NULL),
(273, 'PRJIMP000240', 'TOR', 'EPY2569003', 'CMP2569001', NULL, NULL),
(274, 'PRJIMP000240', 'TOR', 'EPY2569019', 'CMP2569002', NULL, NULL),
(275, 'PRJIMP000240', 'TOR', 'EPY2569016', 'CMP2569003', NULL, NULL),
(276, 'PRJIMP000240', 'EVALUATION', 'EPY2569007', 'CMP2569001', NULL, NULL),
(277, 'PRJIMP000240', 'EVALUATION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(278, 'PRJIMP000240', 'EVALUATION', 'EPY2569015', 'CMP2569003', NULL, NULL),
(279, 'PRJIMP000240', 'INSPECTION', 'EPY2569003', 'CMP2569001', NULL, NULL),
(280, 'PRJIMP000240', 'INSPECTION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(281, 'PRJIMP000240', 'INSPECTION', 'EPY2569016', 'CMP2569003', NULL, NULL),
(282, 'PRJIMP000241', 'TOR', 'EPY2569003', 'CMP2569001', NULL, NULL),
(283, 'PRJIMP000241', 'TOR', 'EPY2569023', 'CMP2569002', NULL, NULL),
(284, 'PRJIMP000241', 'TOR', 'EPY2569016', 'CMP2569003', NULL, NULL),
(285, 'PRJIMP000241', 'EVALUATION', 'EPY2569007', 'CMP2569001', NULL, NULL),
(286, 'PRJIMP000241', 'EVALUATION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(287, 'PRJIMP000241', 'EVALUATION', 'EPY2569015', 'CMP2569003', NULL, NULL),
(288, 'PRJIMP000241', 'INSPECTION', 'EPY2569003', 'CMP2569001', NULL, NULL),
(289, 'PRJIMP000241', 'INSPECTION', 'EPY2569023', 'CMP2569002', NULL, NULL),
(290, 'PRJIMP000241', 'INSPECTION', 'EPY2569016', 'CMP2569003', NULL, NULL),
(291, 'PRJIMP000242', 'TOR', 'EPY2569004', 'CMP2569001', NULL, NULL),
(292, 'PRJIMP000242', 'TOR', 'EPY2569018', 'CMP2569002', NULL, NULL),
(293, 'PRJIMP000242', 'TOR', 'EPY2569021', 'CMP2569003', NULL, NULL),
(294, 'PRJIMP000242', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(295, 'PRJIMP000242', 'EVALUATION', 'EPY2569026', 'CMP2569002', NULL, NULL),
(296, 'PRJIMP000242', 'EVALUATION', 'EPY2569014', 'CMP2569003', NULL, NULL),
(297, 'PRJIMP000242', 'INSPECTION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(298, 'PRJIMP000242', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(299, 'PRJIMP000242', 'INSPECTION', 'EPY2569021', 'CMP2569003', NULL, NULL),
(300, 'PRJIMP000250', 'TOR', 'EPY2569008', 'CMP2569001', NULL, NULL),
(301, 'PRJIMP000250', 'INSPECTION', 'EPY2569008', 'CMP2569001', NULL, NULL),
(302, 'PRJIMP000250', 'INSPECTION', 'EPY2569060', 'CMP2569002', NULL, NULL),
(303, 'PRJIMP000250', 'INSPECTION', 'EPY2569014', 'CMP2569003', NULL, NULL),
(304, 'PRJIMP000251', 'TOR', 'EPY2569007', 'CMP2569001', NULL, NULL),
(305, 'PRJIMP000251', 'INSPECTION', 'EPY2569040', 'CMP2569001', NULL, NULL),
(306, 'PRJIMP000251', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(307, 'PRJIMP000251', 'INSPECTION', 'EPY2569044', 'CMP2569003', NULL, NULL),
(308, 'PRJIMP000252', 'TOR', 'EPY2569007', 'CMP2569001', NULL, NULL),
(309, 'PRJIMP000252', 'INSPECTION', 'EPY2569040', 'CMP2569001', NULL, NULL),
(310, 'PRJIMP000252', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(311, 'PRJIMP000252', 'INSPECTION', 'EPY2569043', 'CMP2569003', NULL, NULL),
(312, 'PRJIMP000253', 'TOR', 'EPY2569002', 'CMP2569001', NULL, NULL),
(313, 'PRJIMP000253', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(314, 'PRJIMP000253', 'TOR', 'EPY2569008', 'CMP2569002', NULL, NULL),
(315, 'PRJIMP000253', 'TOR', 'EPY2569009', 'CMP2569002', NULL, NULL),
(316, 'PRJIMP000253', 'TOR', 'EPY2569016', 'CMP2569002', NULL, NULL),
(317, 'PRJIMP000253', 'TOR', 'EPY2569019', 'CMP2569002', NULL, NULL),
(318, 'PRJIMP000253', 'TOR', 'EPY2569022', 'CMP2569002', NULL, NULL),
(319, 'PRJIMP000253', 'TOR', 'EPY2569024', 'CMP2569002', NULL, NULL),
(320, 'PRJIMP000253', 'TOR', 'EPY2569023', 'CMP2569003', NULL, NULL),
(321, 'PRJIMP000253', 'EVALUATION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(322, 'PRJIMP000253', 'EVALUATION', 'EPY2569003', 'CMP2569002', NULL, NULL),
(323, 'PRJIMP000253', 'EVALUATION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(324, 'PRJIMP000253', 'EVALUATION', 'EPY2569006', 'CMP2569002', NULL, NULL),
(325, 'PRJIMP000253', 'EVALUATION', 'EPY2569021', 'CMP2569002', NULL, NULL),
(326, 'PRJIMP000253', 'EVALUATION', 'EPY2569028', 'CMP2569002', NULL, NULL),
(327, 'PRJIMP000253', 'EVALUATION', 'EPY2569012', 'CMP2569003', NULL, NULL),
(328, 'PRJIMP000253', 'INSPECTION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(329, 'PRJIMP000253', 'INSPECTION', 'EPY2569007', 'CMP2569002', NULL, NULL),
(330, 'PRJIMP000253', 'INSPECTION', 'EPY2569008', 'CMP2569002', NULL, NULL),
(331, 'PRJIMP000253', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(332, 'PRJIMP000253', 'INSPECTION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(333, 'PRJIMP000253', 'INSPECTION', 'EPY2569022', 'CMP2569002', NULL, NULL),
(334, 'PRJIMP000253', 'INSPECTION', 'EPY2569023', 'CMP2569003', NULL, NULL),
(335, 'PRJIMP000254', 'TOR', 'EPY2569001', 'CMP2569001', NULL, NULL),
(336, 'PRJIMP000254', 'TOR', 'EPY2569003', 'CMP2569002', NULL, NULL),
(337, 'PRJIMP000254', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(338, 'PRJIMP000254', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(339, 'PRJIMP000254', 'TOR', 'EPY2569016', 'CMP2569002', NULL, NULL),
(340, 'PRJIMP000254', 'TOR', 'EPY2569023', 'CMP2569002', NULL, NULL),
(341, 'PRJIMP000254', 'TOR', 'EPY2569009', 'CMP2569003', NULL, NULL),
(342, 'PRJIMP000254', 'EVALUATION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(343, 'PRJIMP000254', 'EVALUATION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(344, 'PRJIMP000254', 'EVALUATION', 'EPY2569008', 'CMP2569002', NULL, NULL),
(345, 'PRJIMP000254', 'EVALUATION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(346, 'PRJIMP000254', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(347, 'PRJIMP000254', 'EVALUATION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(348, 'PRJIMP000254', 'EVALUATION', 'EPY2569012', 'CMP2569003', NULL, NULL),
(349, 'PRJIMP000254', 'INSPECTION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(350, 'PRJIMP000254', 'INSPECTION', 'EPY2569003', 'CMP2569002', NULL, NULL),
(351, 'PRJIMP000254', 'INSPECTION', 'EPY2569007', 'CMP2569002', NULL, NULL),
(352, 'PRJIMP000254', 'INSPECTION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(353, 'PRJIMP000254', 'INSPECTION', 'EPY2569021', 'CMP2569002', NULL, NULL),
(354, 'PRJIMP000254', 'INSPECTION', 'EPY2569023', 'CMP2569002', NULL, NULL),
(355, 'PRJIMP000254', 'INSPECTION', 'EPY2569009', 'CMP2569003', NULL, NULL),
(356, 'PRJIMP000255', 'TOR', 'EPY2569001', 'CMP2569001', NULL, NULL),
(357, 'PRJIMP000255', 'TOR', 'EPY2569003', 'CMP2569002', NULL, NULL),
(358, 'PRJIMP000255', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(359, 'PRJIMP000255', 'TOR', 'EPY2569014', 'CMP2569002', NULL, NULL),
(360, 'PRJIMP000255', 'TOR', 'EPY2569016', 'CMP2569002', NULL, NULL),
(361, 'PRJIMP000255', 'TOR', 'EPY2569019', 'CMP2569002', NULL, NULL),
(362, 'PRJIMP000255', 'TOR', 'EPY2569015', 'CMP2569003', NULL, NULL),
(363, 'PRJIMP000255', 'EVALUATION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(364, 'PRJIMP000255', 'EVALUATION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(365, 'PRJIMP000255', 'EVALUATION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(366, 'PRJIMP000255', 'EVALUATION', 'EPY2569017', 'CMP2569002', NULL, NULL),
(367, 'PRJIMP000255', 'EVALUATION', 'EPY2569024', 'CMP2569002', NULL, NULL),
(368, 'PRJIMP000255', 'EVALUATION', 'EPY2569031', 'CMP2569002', NULL, NULL),
(369, 'PRJIMP000255', 'EVALUATION', 'EPY2569021', 'CMP2569003', NULL, NULL),
(370, 'PRJIMP000255', 'INSPECTION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(371, 'PRJIMP000255', 'INSPECTION', 'EPY2569003', 'CMP2569002', NULL, NULL),
(372, 'PRJIMP000255', 'INSPECTION', 'EPY2569007', 'CMP2569002', NULL, NULL),
(373, 'PRJIMP000255', 'INSPECTION', 'EPY2569014', 'CMP2569002', NULL, NULL),
(374, 'PRJIMP000255', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(375, 'PRJIMP000255', 'INSPECTION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(376, 'PRJIMP000255', 'INSPECTION', 'EPY2569015', 'CMP2569003', NULL, NULL),
(377, 'PRJIMP000256', 'TOR', 'EPY2569001', 'CMP2569001', NULL, NULL),
(378, 'PRJIMP000256', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(379, 'PRJIMP000256', 'TOR', 'EPY2569005', 'CMP2569002', NULL, NULL),
(380, 'PRJIMP000256', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(381, 'PRJIMP000256', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(382, 'PRJIMP000256', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(383, 'PRJIMP000256', 'TOR', 'EPY2569020', 'CMP2569002', NULL, NULL),
(384, 'PRJIMP000256', 'TOR', 'EPY2569024', 'CMP2569002', NULL, NULL),
(385, 'PRJIMP000256', 'TOR', 'EPY2569013', 'CMP2569003', NULL, NULL),
(386, 'PRJIMP000256', 'EVALUATION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(387, 'PRJIMP000256', 'EVALUATION', 'EPY2569009', 'CMP2569002', NULL, NULL),
(388, 'PRJIMP000256', 'EVALUATION', 'EPY2569008', 'CMP2569002', NULL, NULL),
(389, 'PRJIMP000256', 'EVALUATION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(390, 'PRJIMP000256', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(391, 'PRJIMP000256', 'EVALUATION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(392, 'PRJIMP000256', 'EVALUATION', 'EPY2569021', 'CMP2569002', NULL, NULL),
(393, 'PRJIMP000256', 'EVALUATION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(394, 'PRJIMP000256', 'EVALUATION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(395, 'PRJIMP000256', 'INSPECTION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(396, 'PRJIMP000256', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(397, 'PRJIMP000256', 'INSPECTION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(398, 'PRJIMP000256', 'INSPECTION', 'EPY2569006', 'CMP2569002', NULL, NULL),
(399, 'PRJIMP000256', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(400, 'PRJIMP000256', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(401, 'PRJIMP000256', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(402, 'PRJIMP000256', 'INSPECTION', 'EPY2569017', 'CMP2569002', NULL, NULL),
(403, 'PRJIMP000256', 'INSPECTION', 'EPY2569020', 'CMP2569003', NULL, NULL),
(404, 'PRJIMP000257', 'TOR', 'EPY2569005', 'CMP2569001', NULL, NULL),
(405, 'PRJIMP000257', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(406, 'PRJIMP000257', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(407, 'PRJIMP000257', 'TOR', 'EPY2569030', 'CMP2569002', NULL, NULL),
(408, 'PRJIMP000257', 'TOR', 'EPY2569013', 'CMP2569003', NULL, NULL),
(409, 'PRJIMP000257', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(410, 'PRJIMP000257', 'EVALUATION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(411, 'PRJIMP000257', 'EVALUATION', 'EPY2569017', 'CMP2569002', NULL, NULL),
(412, 'PRJIMP000257', 'EVALUATION', 'EPY2569028', 'CMP2569002', NULL, NULL),
(413, 'PRJIMP000257', 'EVALUATION', 'EPY2569020', 'CMP2569003', NULL, NULL),
(414, 'PRJIMP000257', 'INSPECTION', 'EPY2569005', 'CMP2569001', NULL, NULL),
(415, 'PRJIMP000257', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(416, 'PRJIMP000257', 'INSPECTION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(417, 'PRJIMP000257', 'INSPECTION', 'EPY2569031', 'CMP2569002', NULL, NULL),
(418, 'PRJIMP000257', 'INSPECTION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(419, 'PRJIMP000258', 'TOR', 'EPY2569025', 'CMP2569001', NULL, NULL),
(420, 'PRJIMP000258', 'TOR', 'EPY2569034', 'CMP2569002', NULL, NULL),
(421, 'PRJIMP000258', 'TOR', 'EPY2569030', 'CMP2569003', NULL, NULL),
(422, 'PRJIMP000258', 'EVALUATION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(423, 'PRJIMP000258', 'EVALUATION', 'EPY2569031', 'CMP2569002', NULL, NULL),
(424, 'PRJIMP000258', 'EVALUATION', 'EPY2569028', 'CMP2569003', NULL, NULL),
(425, 'PRJIMP000258', 'INSPECTION', 'EPY2569025', 'CMP2569001', NULL, NULL),
(426, 'PRJIMP000258', 'INSPECTION', 'EPY2569034', 'CMP2569002', NULL, NULL),
(427, 'PRJIMP000258', 'INSPECTION', 'EPY2569030', 'CMP2569003', NULL, NULL),
(428, 'PRJIMP000153', 'TOR', 'EPY2569025', 'CMP2569001', NULL, NULL),
(429, 'PRJIMP000153', 'TOR', 'EPY2569020', 'CMP2569002', NULL, NULL),
(430, 'PRJIMP000153', 'TOR', 'EPY2569028', 'CMP2569003', NULL, NULL),
(431, 'PRJIMP000153', 'EVALUATION', 'EPY2569003', 'CMP2569001', NULL, NULL),
(432, 'PRJIMP000153', 'EVALUATION', 'EPY2569034', 'CMP2569002', NULL, NULL),
(433, 'PRJIMP000153', 'EVALUATION', 'EPY2569029', 'CMP2569003', NULL, NULL),
(434, 'PRJIMP000153', 'INSPECTION', 'EPY2569025', 'CMP2569001', NULL, NULL),
(435, 'PRJIMP000153', 'INSPECTION', 'EPY2569020', 'CMP2569002', NULL, NULL),
(436, 'PRJIMP000153', 'INSPECTION', 'EPY2569028', 'CMP2569003', NULL, NULL),
(437, 'PRJIMP000154', 'TOR', 'EPY2569005', 'CMP2569001', NULL, NULL),
(438, 'PRJIMP000154', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(439, 'PRJIMP000154', 'TOR', 'EPY2569013', 'CMP2569003', NULL, NULL),
(440, 'PRJIMP000154', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(441, 'PRJIMP000154', 'EVALUATION', 'EPY2569061', 'CMP2569002', NULL, NULL),
(442, 'PRJIMP000154', 'EVALUATION', 'EPY2569020', 'CMP2569003', NULL, NULL),
(443, 'PRJIMP000154', 'INSPECTION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(444, 'PRJIMP000154', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(445, 'PRJIMP000154', 'INSPECTION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(446, 'PRJIMP000276', 'TOR', 'EPY2569004', 'CMP2569001', NULL, NULL),
(447, 'PRJIMP000276', 'TOR', 'EPY2569008', 'CMP2569002', NULL, NULL),
(448, 'PRJIMP000276', 'TOR', 'EPY2569031', 'CMP2569002', NULL, NULL),
(449, 'PRJIMP000276', 'TOR', 'EPY2569028', 'CMP2569002', NULL, NULL),
(450, 'PRJIMP000276', 'TOR', 'EPY2569034', 'CMP2569003', NULL, NULL),
(451, 'PRJIMP000276', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(452, 'PRJIMP000276', 'EVALUATION', 'EPY2569008', 'CMP2569002', NULL, NULL),
(453, 'PRJIMP000276', 'EVALUATION', 'EPY2569017', 'CMP2569002', NULL, NULL),
(454, 'PRJIMP000276', 'EVALUATION', 'EPY2569028', 'CMP2569002', NULL, NULL),
(455, 'PRJIMP000276', 'EVALUATION', 'EPY2569014', 'CMP2569003', NULL, NULL),
(456, 'PRJIMP000276', 'INSPECTION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(457, 'PRJIMP000276', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(458, 'PRJIMP000276', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(459, 'PRJIMP000276', 'INSPECTION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(460, 'PRJIMP000276', 'INSPECTION', 'EPY2569034', 'CMP2569003', NULL, NULL),
(461, 'PRJIMP000274', 'TOR', 'EPY2569002', 'CMP2569001', NULL, NULL),
(462, 'PRJIMP000275', 'TOR', 'EPY2569002', 'CMP2569001', NULL, NULL),
(463, 'PRJIMP000274', 'TOR', 'EPY2569034', 'CMP2569002', NULL, NULL),
(464, 'PRJIMP000275', 'TOR', 'EPY2569034', 'CMP2569002', NULL, NULL),
(465, 'PRJIMP000274', 'TOR', 'EPY2569005', 'CMP2569002', NULL, NULL),
(466, 'PRJIMP000275', 'TOR', 'EPY2569005', 'CMP2569002', NULL, NULL),
(467, 'PRJIMP000274', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(468, 'PRJIMP000275', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(469, 'PRJIMP000274', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(470, 'PRJIMP000275', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(471, 'PRJIMP000274', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(472, 'PRJIMP000275', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(473, 'PRJIMP000274', 'TOR', 'EPY2569011', 'CMP2569002', NULL, NULL),
(474, 'PRJIMP000275', 'TOR', 'EPY2569011', 'CMP2569002', NULL, NULL),
(475, 'PRJIMP000274', 'TOR', 'EPY2569030', 'CMP2569002', NULL, NULL),
(476, 'PRJIMP000275', 'TOR', 'EPY2569030', 'CMP2569002', NULL, NULL),
(477, 'PRJIMP000274', 'TOR', 'EPY2569010', 'CMP2569003', NULL, NULL),
(478, 'PRJIMP000275', 'TOR', 'EPY2569010', 'CMP2569003', NULL, NULL),
(479, 'PRJIMP000274', 'EVALUATION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(480, 'PRJIMP000275', 'EVALUATION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(481, 'PRJIMP000274', 'EVALUATION', 'EPY2569020', 'CMP2569002', NULL, NULL),
(482, 'PRJIMP000275', 'EVALUATION', 'EPY2569020', 'CMP2569002', NULL, NULL),
(483, 'PRJIMP000274', 'EVALUATION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(484, 'PRJIMP000275', 'EVALUATION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(485, 'PRJIMP000274', 'EVALUATION', 'EPY2569009', 'CMP2569002', NULL, NULL),
(486, 'PRJIMP000275', 'EVALUATION', 'EPY2569009', 'CMP2569002', NULL, NULL),
(487, 'PRJIMP000274', 'EVALUATION', 'EPY2569011', 'CMP2569002', NULL, NULL),
(488, 'PRJIMP000275', 'EVALUATION', 'EPY2569011', 'CMP2569002', NULL, NULL),
(489, 'PRJIMP000274', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(490, 'PRJIMP000275', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(491, 'PRJIMP000274', 'EVALUATION', 'EPY2569028', 'CMP2569002', NULL, NULL),
(492, 'PRJIMP000275', 'EVALUATION', 'EPY2569028', 'CMP2569002', NULL, NULL),
(493, 'PRJIMP000274', 'EVALUATION', 'EPY2569022', 'CMP2569002', NULL, NULL),
(494, 'PRJIMP000275', 'EVALUATION', 'EPY2569022', 'CMP2569002', NULL, NULL),
(495, 'PRJIMP000274', 'EVALUATION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(496, 'PRJIMP000275', 'EVALUATION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(497, 'PRJIMP000274', 'INSPECTION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(498, 'PRJIMP000275', 'INSPECTION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(499, 'PRJIMP000274', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(500, 'PRJIMP000275', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(501, 'PRJIMP000274', 'INSPECTION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(502, 'PRJIMP000275', 'INSPECTION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(503, 'PRJIMP000274', 'INSPECTION', 'EPY2569006', 'CMP2569002', NULL, NULL),
(504, 'PRJIMP000275', 'INSPECTION', 'EPY2569006', 'CMP2569002', NULL, NULL),
(505, 'PRJIMP000274', 'INSPECTION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(506, 'PRJIMP000275', 'INSPECTION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(507, 'PRJIMP000274', 'INSPECTION', 'EPY2569023', 'CMP2569002', NULL, NULL),
(508, 'PRJIMP000275', 'INSPECTION', 'EPY2569023', 'CMP2569002', NULL, NULL),
(509, 'PRJIMP000274', 'INSPECTION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(510, 'PRJIMP000275', 'INSPECTION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(511, 'PRJIMP000274', 'INSPECTION', 'EPY2569034', 'CMP2569002', NULL, NULL),
(512, 'PRJIMP000275', 'INSPECTION', 'EPY2569034', 'CMP2569002', NULL, NULL),
(513, 'PRJIMP000274', 'INSPECTION', 'EPY2569010', 'CMP2569003', NULL, NULL),
(514, 'PRJIMP000275', 'INSPECTION', 'EPY2569010', 'CMP2569003', NULL, NULL),
(515, 'PRJIMP000273', 'TOR', 'EPY2569005', 'CMP2569001', NULL, NULL),
(516, 'PRJIMP000273', 'TOR', 'EPY2569009', 'CMP2569002', NULL, NULL),
(517, 'PRJIMP000273', 'TOR', 'EPY2569021', 'CMP2569002', NULL, NULL),
(518, 'PRJIMP000273', 'TOR', 'EPY2569010', 'CMP2569002', NULL, NULL),
(519, 'PRJIMP000273', 'TOR', 'EPY2569013', 'CMP2569003', NULL, NULL),
(520, 'PRJIMP000273', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(521, 'PRJIMP000273', 'EVALUATION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(522, 'PRJIMP000273', 'EVALUATION', 'EPY2569034', 'CMP2569002', NULL, NULL),
(523, 'PRJIMP000273', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(524, 'PRJIMP000273', 'EVALUATION', 'EPY2569020', 'CMP2569003', NULL, NULL),
(525, 'PRJIMP000273', 'INSPECTION', 'EPY2569005', 'CMP2569001', NULL, NULL),
(526, 'PRJIMP000273', 'INSPECTION', 'EPY2569007', 'CMP2569002', NULL, NULL),
(527, 'PRJIMP000273', 'INSPECTION', 'EPY2569010', 'CMP2569002', NULL, NULL),
(528, 'PRJIMP000273', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(529, 'PRJIMP000273', 'INSPECTION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(530, 'PRJIMP000265', 'TOR', 'EPY2569005', 'CMP2569001', NULL, NULL),
(531, 'PRJIMP000265', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(532, 'PRJIMP000265', 'TOR', 'EPY2569012', 'CMP2569002', NULL, NULL),
(533, 'PRJIMP000265', 'TOR', 'EPY2569017', 'CMP2569002', NULL, NULL),
(534, 'PRJIMP000265', 'TOR', 'EPY2569013', 'CMP2569003', NULL, NULL),
(535, 'PRJIMP000265', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(536, 'PRJIMP000265', 'EVALUATION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(537, 'PRJIMP000265', 'EVALUATION', 'EPY2569023', 'CMP2569002', NULL, NULL),
(538, 'PRJIMP000265', 'EVALUATION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(539, 'PRJIMP000265', 'EVALUATION', 'EPY2569020', 'CMP2569003', NULL, NULL),
(540, 'PRJIMP000265', 'INSPECTION', 'EPY2569005', 'CMP2569001', NULL, NULL),
(541, 'PRJIMP000265', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(542, 'PRJIMP000265', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(543, 'PRJIMP000265', 'INSPECTION', 'EPY2569017', 'CMP2569002', NULL, NULL),
(544, 'PRJIMP000265', 'INSPECTION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(545, 'PRJIMP000266', 'TOR', 'EPY2569025', 'CMP2569001', NULL, NULL),
(546, 'PRJIMP000266', 'TOR', 'EPY2569020', 'CMP2569002', NULL, NULL),
(547, 'PRJIMP000266', 'TOR', 'EPY2569028', 'CMP2569003', NULL, NULL),
(548, 'PRJIMP000266', 'EVALUATION', 'EPY2569003', 'CMP2569001', NULL, NULL),
(549, 'PRJIMP000266', 'EVALUATION', 'EPY2569034', 'CMP2569002', NULL, NULL),
(550, 'PRJIMP000266', 'EVALUATION', 'EPY2569030', 'CMP2569003', NULL, NULL),
(551, 'PRJIMP000266', 'INSPECTION', 'EPY2569025', 'CMP2569001', NULL, NULL),
(552, 'PRJIMP000266', 'INSPECTION', 'EPY2569020', 'CMP2569002', NULL, NULL),
(553, 'PRJIMP000266', 'INSPECTION', 'EPY2569028', 'CMP2569003', NULL, NULL),
(554, 'PRJIMP000267', 'TOR', 'EPY2569005', 'CMP2569001', NULL, NULL),
(555, 'PRJIMP000267', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(556, 'PRJIMP000267', 'TOR', 'EPY2569013', 'CMP2569003', NULL, NULL),
(557, 'PRJIMP000267', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(558, 'PRJIMP000267', 'EVALUATION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(559, 'PRJIMP000267', 'EVALUATION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(560, 'PRJIMP000267', 'INSPECTION', 'EPY2569005', 'CMP2569001', NULL, NULL),
(561, 'PRJIMP000267', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(562, 'PRJIMP000267', 'INSPECTION', 'EPY2569010', 'CMP2569003', NULL, NULL),
(563, 'PRJIMP000268', 'TOR', 'EPY2569004', 'CMP2569001', NULL, NULL),
(564, 'PRJIMP000268', 'TOR', 'EPY2569031', 'CMP2569002', NULL, NULL),
(565, 'PRJIMP000268', 'TOR', 'EPY2569021', 'CMP2569003', NULL, NULL),
(566, 'PRJIMP000268', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(567, 'PRJIMP000268', 'EVALUATION', 'EPY2569028', 'CMP2569002', NULL, NULL),
(568, 'PRJIMP000268', 'EVALUATION', 'EPY2569034', 'CMP2569003', NULL, NULL),
(569, 'PRJIMP000268', 'INSPECTION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(570, 'PRJIMP000268', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(571, 'PRJIMP000268', 'INSPECTION', 'EPY2569021', 'CMP2569003', NULL, NULL),
(572, 'PRJIMP000269', 'TOR', 'EPY2569007', 'CMP2569001', NULL, NULL),
(573, 'PRJIMP000269', 'INSPECTION', 'EPY2569047', 'CMP2569001', NULL, NULL),
(574, 'PRJIMP000269', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(575, 'PRJIMP000269', 'INSPECTION', 'EPY2569048', 'CMP2569003', NULL, NULL),
(576, 'PRJIMP000270', 'TOR', 'EPY2569041', 'CMP2569001', NULL, NULL),
(577, 'PRJIMP000270', 'TOR', 'EPY2569012', 'CMP2569002', NULL, NULL),
(578, 'PRJIMP000270', 'TOR', 'EPY2569046', 'CMP2569003', NULL, NULL),
(579, 'PRJIMP000270', 'INSPECTION', 'EPY2569041', 'CMP2569001', NULL, NULL),
(580, 'PRJIMP000270', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(581, 'PRJIMP000270', 'INSPECTION', 'EPY2569046', 'CMP2569003', NULL, NULL),
(582, 'PRJIMP000271', 'TOR', 'EPY2569006', 'CMP2569001', NULL, NULL),
(583, 'PRJIMP000271', 'INSPECTION', 'EPY2569049', 'CMP2569001', NULL, NULL),
(584, 'PRJIMP000271', 'INSPECTION', 'EPY2569050', 'CMP2569002', NULL, NULL),
(585, 'PRJIMP000271', 'INSPECTION', 'EPY2569022', 'CMP2569003', NULL, NULL),
(586, 'PRJIMP000272', 'TOR', 'EPY2569006', 'CMP2569001', NULL, NULL),
(587, 'PRJIMP000272', 'INSPECTION', 'EPY2569052', 'CMP2569001', NULL, NULL),
(588, 'PRJIMP000272', 'INSPECTION', 'EPY2569053', 'CMP2569002', NULL, NULL),
(589, 'PRJIMP000272', 'INSPECTION', 'EPY2569022', 'CMP2569003', NULL, NULL),
(590, 'PRJIMP000277', 'TOR', 'EPY2569001', 'CMP2569001', NULL, NULL),
(591, 'PRJIMP000277', 'TOR', 'EPY2569003', 'CMP2569002', NULL, NULL),
(592, 'PRJIMP000277', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(593, 'PRJIMP000277', 'TOR', 'EPY2569005', 'CMP2569002', NULL, NULL),
(594, 'PRJIMP000277', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(595, 'PRJIMP000277', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(596, 'PRJIMP000277', 'TOR', 'EPY2569018', 'CMP2569002', NULL, NULL),
(597, 'PRJIMP000277', 'TOR', 'EPY2569028', 'CMP2569002', NULL, NULL),
(598, 'PRJIMP000277', 'TOR', 'EPY2569030', 'CMP2569003', NULL, NULL),
(599, 'PRJIMP000277', 'EVALUATION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(600, 'PRJIMP000277', 'EVALUATION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(601, 'PRJIMP000277', 'EVALUATION', 'EPY2569021', 'CMP2569002', NULL, NULL),
(602, 'PRJIMP000277', 'EVALUATION', 'EPY2569009', 'CMP2569002', NULL, NULL),
(603, 'PRJIMP000277', 'EVALUATION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(604, 'PRJIMP000277', 'EVALUATION', 'EPY2569010', 'CMP2569002', NULL, NULL),
(605, 'PRJIMP000277', 'EVALUATION', 'EPY2569033', 'CMP2569002', NULL, NULL),
(606, 'PRJIMP000277', 'EVALUATION', 'EPY2569034', 'CMP2569002', NULL, NULL),
(607, 'PRJIMP000277', 'EVALUATION', 'EPY2569028', 'CMP2569003', NULL, NULL),
(608, 'PRJIMP000277', 'INSPECTION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(609, 'PRJIMP000277', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(610, 'PRJIMP000277', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(611, 'PRJIMP000277', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(612, 'PRJIMP000277', 'INSPECTION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(613, 'PRJIMP000277', 'INSPECTION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(614, 'PRJIMP000277', 'INSPECTION', 'EPY2569020', 'CMP2569002', NULL, NULL),
(615, 'PRJIMP000277', 'INSPECTION', 'EPY2569031', 'CMP2569002', NULL, NULL),
(616, 'PRJIMP000277', 'INSPECTION', 'EPY2569030', 'CMP2569003', NULL, NULL),
(617, 'PRJIMP000279', 'TOR', 'EPY2569002', 'CMP2569001', NULL, NULL),
(618, 'PRJIMP000279', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(619, 'PRJIMP000279', 'TOR', 'EPY2569005', 'CMP2569002', NULL, NULL),
(620, 'PRJIMP000279', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(621, 'PRJIMP000279', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(622, 'PRJIMP000279', 'TOR', 'EPY2569010', 'CMP2569002', NULL, NULL),
(623, 'PRJIMP000279', 'TOR', 'EPY2569013', 'CMP2569002', NULL, NULL),
(624, 'PRJIMP000279', 'TOR', 'EPY2569030', 'CMP2569002', NULL, NULL),
(625, 'PRJIMP000279', 'TOR', 'EPY2569020', 'CMP2569003', NULL, NULL),
(626, 'PRJIMP000279', 'EVALUATION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(627, 'PRJIMP000279', 'EVALUATION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(628, 'PRJIMP000279', 'EVALUATION', 'EPY2569009', 'CMP2569002', NULL, NULL),
(629, 'PRJIMP000279', 'EVALUATION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(630, 'PRJIMP000279', 'EVALUATION', 'EPY2569014', 'CMP2569002', NULL, NULL),
(631, 'PRJIMP000279', 'EVALUATION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(632, 'PRJIMP000279', 'EVALUATION', 'EPY2569017', 'CMP2569002', NULL, NULL),
(633, 'PRJIMP000279', 'EVALUATION', 'EPY2569028', 'CMP2569002', NULL, NULL),
(634, 'PRJIMP000279', 'EVALUATION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(635, 'PRJIMP000279', 'INSPECTION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(636, 'PRJIMP000279', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(637, 'PRJIMP000279', 'INSPECTION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(638, 'PRJIMP000279', 'INSPECTION', 'EPY2569006', 'CMP2569002', NULL, NULL),
(639, 'PRJIMP000279', 'INSPECTION', 'EPY2569010', 'CMP2569002', NULL, NULL),
(640, 'PRJIMP000279', 'INSPECTION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(641, 'PRJIMP000279', 'INSPECTION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(642, 'PRJIMP000279', 'INSPECTION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(643, 'PRJIMP000279', 'INSPECTION', 'EPY2569020', 'CMP2569003', NULL, NULL),
(644, 'PRJIMP000280', 'TOR', 'EPY2569002', 'CMP2569001', NULL, NULL),
(645, 'PRJIMP000280', 'TOR', 'EPY2569003', 'CMP2569002', NULL, NULL),
(646, 'PRJIMP000280', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(647, 'PRJIMP000280', 'TOR', 'EPY2569005', 'CMP2569002', NULL, NULL),
(648, 'PRJIMP000280', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(649, 'PRJIMP000280', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(650, 'PRJIMP000280', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(651, 'PRJIMP000280', 'TOR', 'EPY2569031', 'CMP2569002', NULL, NULL),
(652, 'PRJIMP000280', 'TOR', 'EPY2569018', 'CMP2569003', NULL, NULL),
(653, 'PRJIMP000280', 'EVALUATION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(654, 'PRJIMP000280', 'EVALUATION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(655, 'PRJIMP000280', 'EVALUATION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(656, 'PRJIMP000280', 'EVALUATION', 'EPY2569020', 'CMP2569002', NULL, NULL),
(657, 'PRJIMP000280', 'EVALUATION', 'EPY2569017', 'CMP2569003', NULL, NULL),
(658, 'PRJIMP000280', 'INSPECTION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(659, 'PRJIMP000280', 'INSPECTION', 'EPY2569011', 'CMP2569002', NULL, NULL),
(660, 'PRJIMP000280', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(661, 'PRJIMP000280', 'INSPECTION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(662, 'PRJIMP000280', 'INSPECTION', 'EPY2569006', 'CMP2569002', NULL, NULL),
(663, 'PRJIMP000280', 'INSPECTION', 'EPY2569007', 'CMP2569002', NULL, NULL),
(664, 'PRJIMP000280', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(665, 'PRJIMP000280', 'INSPECTION', 'EPY2569031', 'CMP2569002', NULL, NULL),
(666, 'PRJIMP000280', 'INSPECTION', 'EPY2569018', 'CMP2569003', NULL, NULL),
(667, 'PRJIMP000282', 'TOR', 'EPY2569025', 'CMP2569001', NULL, NULL),
(668, 'PRJIMP000282', 'TOR', 'EPY2569014', 'CMP2569002', NULL, NULL),
(669, 'PRJIMP000282', 'TOR', 'EPY2569015', 'CMP2569002', NULL, NULL),
(670, 'PRJIMP000282', 'TOR', 'EPY2569020', 'CMP2569002', NULL, NULL),
(671, 'PRJIMP000282', 'TOR', 'EPY2569030', 'CMP2569003', NULL, NULL),
(672, 'PRJIMP000282', 'EVALUATION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(673, 'PRJIMP000282', 'EVALUATION', 'EPY2569014', 'CMP2569002', NULL, NULL),
(674, 'PRJIMP000282', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(675, 'PRJIMP000282', 'EVALUATION', 'EPY2569031', 'CMP2569002', NULL, NULL),
(676, 'PRJIMP000282', 'EVALUATION', 'EPY2569028', 'CMP2569003', NULL, NULL),
(677, 'PRJIMP000282', 'INSPECTION', 'EPY2569025', 'CMP2569001', NULL, NULL),
(678, 'PRJIMP000282', 'INSPECTION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(679, 'PRJIMP000282', 'INSPECTION', 'EPY2569020', 'CMP2569002', NULL, NULL),
(680, 'PRJIMP000282', 'INSPECTION', 'EPY2569034', 'CMP2569002', NULL, NULL),
(681, 'PRJIMP000282', 'INSPECTION', 'EPY2569030', 'CMP2569003', NULL, NULL),
(682, 'PRJIMP000283', 'TOR', 'EPY2569004', 'CMP2569001', NULL, NULL),
(683, 'PRJIMP000283', 'TOR', 'EPY2569018', 'CMP2569002', NULL, NULL),
(684, 'PRJIMP000283', 'TOR', 'EPY2569021', 'CMP2569003', NULL, NULL),
(685, 'PRJIMP000283', 'EVALUATION', 'EPY2569006', 'CMP2569001', NULL, NULL),
(686, 'PRJIMP000283', 'EVALUATION', 'EPY2569031', 'CMP2569002', NULL, NULL),
(687, 'PRJIMP000283', 'EVALUATION', 'EPY2569014', 'CMP2569003', NULL, NULL);
INSERT INTO `project_committees` (`id`, `project_id`, `committee_type`, `employee_id`, `committee_id`, `appointment_order_no`, `notes`) VALUES
(688, 'PRJIMP000283', 'INSPECTION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(689, 'PRJIMP000283', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(690, 'PRJIMP000283', 'INSPECTION', 'EPY2569021', 'CMP2569003', NULL, NULL),
(691, 'PRJIMP000285', 'TOR', 'EPY2569007', 'CMP2569001', NULL, NULL),
(692, 'PRJIMP000285', 'TOR', 'EPY2569015', 'CMP2569002', NULL, NULL),
(693, 'PRJIMP000285', 'TOR', 'EPY2569009', 'CMP2569003', NULL, NULL),
(694, 'PRJIMP000285', 'EVALUATION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(695, 'PRJIMP000285', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(696, 'PRJIMP000285', 'EVALUATION', 'EPY2569019', 'CMP2569003', NULL, NULL),
(697, 'PRJIMP000285', 'INSPECTION', 'EPY2569007', 'CMP2569001', NULL, NULL),
(698, 'PRJIMP000285', 'INSPECTION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(699, 'PRJIMP000285', 'INSPECTION', 'EPY2569009', 'CMP2569003', NULL, NULL),
(700, 'PRJIMP000284', 'TOR', 'EPY2569063', 'CMP2569001', NULL, NULL),
(701, 'PRJIMP000284', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(702, 'PRJIMP000284', 'TOR', 'EPY2569067', 'CMP2569003', NULL, NULL),
(703, 'PRJIMP000284', 'EVALUATION', 'EPY2569065', 'CMP2569001', NULL, NULL),
(704, 'PRJIMP000284', 'EVALUATION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(705, 'PRJIMP000284', 'EVALUATION', 'EPY2569072', 'CMP2569003', NULL, NULL),
(706, 'PRJIMP000284', 'INSPECTION', 'EPY2569066', 'CMP2569001', NULL, NULL),
(707, 'PRJIMP000284', 'INSPECTION', 'EPY2569009', 'CMP2569002', NULL, NULL),
(708, 'PRJIMP000284', 'INSPECTION', 'EPY2569068', 'CMP2569003', NULL, NULL),
(709, 'PRJIMP000286', 'TOR', 'EPY2569003', 'CMP2569001', NULL, NULL),
(710, 'PRJIMP000286', 'TOR', 'EPY2569023', 'CMP2569002', NULL, NULL),
(711, 'PRJIMP000286', 'TOR', 'EPY2569015', 'CMP2569003', NULL, NULL),
(712, 'PRJIMP000286', 'EVALUATION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(713, 'PRJIMP000286', 'EVALUATION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(714, 'PRJIMP000286', 'EVALUATION', 'EPY2569015', 'CMP2569003', NULL, NULL),
(715, 'PRJIMP000286', 'INSPECTION', 'EPY2569007', 'CMP2569001', NULL, NULL),
(716, 'PRJIMP000286', 'INSPECTION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(717, 'PRJIMP000286', 'INSPECTION', 'EPY2569016', 'CMP2569003', NULL, NULL),
(718, 'PRJIMP000287', 'TOR', 'EPY2569003', 'CMP2569001', NULL, NULL),
(719, 'PRJIMP000287', 'TOR', 'EPY2569019', 'CMP2569002', NULL, NULL),
(720, 'PRJIMP000287', 'TOR', 'EPY2569015', 'CMP2569003', NULL, NULL),
(721, 'PRJIMP000287', 'EVALUATION', 'EPY2569007', 'CMP2569001', NULL, NULL),
(722, 'PRJIMP000287', 'EVALUATION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(723, 'PRJIMP000287', 'EVALUATION', 'EPY2569015', 'CMP2569003', NULL, NULL),
(724, 'PRJIMP000287', 'INSPECTION', 'EPY2569004', 'CMP2569001', NULL, NULL),
(725, 'PRJIMP000287', 'INSPECTION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(726, 'PRJIMP000287', 'INSPECTION', 'EPY2569016', 'CMP2569003', NULL, NULL),
(727, 'PRJIMP000288', 'TOR', 'EPY2569007', 'CMP2569001', NULL, NULL),
(728, 'PRJIMP000288', 'TOR', 'EPY2569058', 'CMP2569002', NULL, NULL),
(729, 'PRJIMP000288', 'TOR', 'EPY2569012', 'CMP2569003', NULL, NULL),
(730, 'PRJIMP000288', 'EVALUATION', 'EPY2569054', 'CMP2569001', NULL, NULL),
(731, 'PRJIMP000288', 'EVALUATION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(732, 'PRJIMP000288', 'EVALUATION', 'EPY2569056', 'CMP2569003', NULL, NULL),
(733, 'PRJIMP000288', 'INSPECTION', 'EPY2569055', 'CMP2569001', NULL, NULL),
(734, 'PRJIMP000288', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(735, 'PRJIMP000288', 'INSPECTION', 'EPY2569057', 'CMP2569003', NULL, NULL),
(736, 'PRJIMP000289', 'TOR', 'EPY2569042', 'CMP2569001', NULL, NULL),
(737, 'PRJIMP000289', 'TOR', 'EPY2569012', 'CMP2569002', NULL, NULL),
(738, 'PRJIMP000289', 'TOR', 'EPY2569044', 'CMP2569003', NULL, NULL),
(739, 'PRJIMP000289', 'INSPECTION', 'EPY2569042', 'CMP2569001', NULL, NULL),
(740, 'PRJIMP000289', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(741, 'PRJIMP000289', 'INSPECTION', 'EPY2569044', 'CMP2569003', NULL, NULL),
(742, 'PRJIMP000293', 'TOR', 'EPY2569064', 'CMP2569001', NULL, NULL),
(743, 'PRJIMP000293', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(744, 'PRJIMP000293', 'TOR', 'EPY2569073', 'CMP2569003', NULL, NULL),
(745, 'PRJIMP000293', 'INSPECTION', 'EPY2569064', 'CMP2569001', NULL, NULL),
(746, 'PRJIMP000293', 'INSPECTION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(747, 'PRJIMP000293', 'INSPECTION', 'EPY2569073', 'CMP2569003', NULL, NULL),
(748, 'PRJIMP000290', 'TOR', 'EPY2569008', 'CMP2569001', NULL, NULL),
(749, 'PRJIMP000290', 'INSPECTION', 'EPY2569059', 'CMP2569001', NULL, NULL),
(750, 'PRJIMP000290', 'INSPECTION', 'EPY2569008', 'CMP2569002', NULL, NULL),
(751, 'PRJIMP000290', 'INSPECTION', 'EPY2569060', 'CMP2569003', NULL, NULL),
(752, 'PRJIMP000291', 'TOR', 'EPY2569042', 'CMP2569001', NULL, NULL),
(753, 'PRJIMP000291', 'TOR', 'EPY2569012', 'CMP2569002', NULL, NULL),
(754, 'PRJIMP000291', 'TOR', 'EPY2569044', 'CMP2569003', NULL, NULL),
(755, 'PRJIMP000291', 'INSPECTION', 'EPY2569042', 'CMP2569001', NULL, NULL),
(756, 'PRJIMP000291', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(757, 'PRJIMP000291', 'INSPECTION', 'EPY2569044', 'CMP2569003', NULL, NULL),
(758, 'PRJIMP000294', 'TOR', 'EPY2569007', 'CMP2569001', NULL, NULL),
(759, 'PRJIMP000294', 'INSPECTION', 'EPY2569007', 'CMP2569001', NULL, NULL),
(760, 'PRJIMP000294', 'INSPECTION', 'EPY2569021', 'CMP2569002', NULL, NULL),
(761, 'PRJIMP000294', 'INSPECTION', 'EPY2569023', 'CMP2569003', NULL, NULL),
(762, 'PRJIMP000292', 'TOR', 'EPY2569041', 'CMP2569001', NULL, NULL),
(763, 'PRJIMP000292', 'INSPECTION', 'EPY2569041', 'CMP2569001', NULL, NULL),
(764, 'PRJIMP000292', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(765, 'PRJIMP000292', 'INSPECTION', 'EPY2569045', 'CMP2569003', NULL, NULL),
(766, 'PRJIMP000296', 'TOR', 'EPY2569001', 'CMP2569001', NULL, NULL),
(767, 'PRJIMP000296', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(768, 'PRJIMP000296', 'TOR', 'EPY2569005', 'CMP2569002', NULL, NULL),
(769, 'PRJIMP000296', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(770, 'PRJIMP000296', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(771, 'PRJIMP000296', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(772, 'PRJIMP000296', 'TOR', 'EPY2569020', 'CMP2569002', NULL, NULL),
(773, 'PRJIMP000296', 'TOR', 'EPY2569010', 'CMP2569002', NULL, NULL),
(774, 'PRJIMP000296', 'TOR', 'EPY2569013', 'CMP2569003', NULL, NULL),
(775, 'PRJIMP000296', 'EVALUATION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(776, 'PRJIMP000296', 'EVALUATION', 'EPY2569010', 'CMP2569002', NULL, NULL),
(777, 'PRJIMP000296', 'EVALUATION', 'EPY2569009', 'CMP2569002', NULL, NULL),
(778, 'PRJIMP000296', 'EVALUATION', 'EPY2569015', 'CMP2569002', NULL, NULL),
(779, 'PRJIMP000296', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(780, 'PRJIMP000296', 'EVALUATION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(781, 'PRJIMP000296', 'EVALUATION', 'EPY2569021', 'CMP2569002', NULL, NULL),
(782, 'PRJIMP000296', 'EVALUATION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(783, 'PRJIMP000296', 'EVALUATION', 'EPY2569013', 'CMP2569003', NULL, NULL),
(784, 'PRJIMP000296', 'INSPECTION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(785, 'PRJIMP000296', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(786, 'PRJIMP000296', 'INSPECTION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(787, 'PRJIMP000296', 'INSPECTION', 'EPY2569006', 'CMP2569002', NULL, NULL),
(788, 'PRJIMP000296', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(789, 'PRJIMP000296', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(790, 'PRJIMP000296', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(791, 'PRJIMP000296', 'INSPECTION', 'EPY2569017', 'CMP2569002', NULL, NULL),
(792, 'PRJIMP000296', 'INSPECTION', 'EPY2569020', 'CMP2569003', NULL, NULL),
(793, 'PRJIMP000297', 'TOR', 'EPY2569001', 'CMP2569001', NULL, NULL),
(794, 'PRJIMP000297', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(795, 'PRJIMP000297', 'TOR', 'EPY2569005', 'CMP2569002', NULL, NULL),
(796, 'PRJIMP000297', 'TOR', 'EPY2569006', 'CMP2569002', NULL, NULL),
(797, 'PRJIMP000297', 'TOR', 'EPY2569025', 'CMP2569002', NULL, NULL),
(798, 'PRJIMP000297', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(799, 'PRJIMP000297', 'TOR', 'EPY2569010', 'CMP2569002', NULL, NULL),
(800, 'PRJIMP000297', 'TOR', 'EPY2569013', 'CMP2569002', NULL, NULL),
(801, 'PRJIMP000297', 'TOR', 'EPY2569020', 'CMP2569003', NULL, NULL),
(802, 'PRJIMP000297', 'EVALUATION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(803, 'PRJIMP000297', 'EVALUATION', 'EPY2569009', 'CMP2569002', NULL, NULL),
(804, 'PRJIMP000297', 'EVALUATION', 'EPY2569011', 'CMP2569002', NULL, NULL),
(805, 'PRJIMP000297', 'EVALUATION', 'EPY2569008', 'CMP2569002', NULL, NULL),
(806, 'PRJIMP000297', 'EVALUATION', 'EPY2569018', 'CMP2569002', NULL, NULL),
(807, 'PRJIMP000297', 'EVALUATION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(808, 'PRJIMP000297', 'EVALUATION', 'EPY2569031', 'CMP2569002', NULL, NULL),
(809, 'PRJIMP000297', 'EVALUATION', 'EPY2569030', 'CMP2569002', NULL, NULL),
(810, 'PRJIMP000297', 'EVALUATION', 'EPY2569010', 'CMP2569003', NULL, NULL),
(811, 'PRJIMP000297', 'INSPECTION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(812, 'PRJIMP000297', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(813, 'PRJIMP000297', 'INSPECTION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(814, 'PRJIMP000297', 'INSPECTION', 'EPY2569006', 'CMP2569002', NULL, NULL),
(815, 'PRJIMP000297', 'INSPECTION', 'EPY2569013', 'CMP2569002', NULL, NULL),
(816, 'PRJIMP000297', 'INSPECTION', 'EPY2569016', 'CMP2569002', NULL, NULL),
(817, 'PRJIMP000297', 'INSPECTION', 'EPY2569025', 'CMP2569002', NULL, NULL),
(818, 'PRJIMP000297', 'INSPECTION', 'EPY2569007', 'CMP2569002', NULL, NULL),
(819, 'PRJIMP000297', 'INSPECTION', 'EPY2569020', 'CMP2569003', NULL, NULL),
(820, 'PRJIMP000298', 'TOR', 'EPY2569002', 'CMP2569001', NULL, NULL),
(821, 'PRJIMP000298', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(822, 'PRJIMP000298', 'TOR', 'EPY2569064', 'CMP2569002', NULL, NULL),
(823, 'PRJIMP000298', 'TOR', 'EPY2569004', 'CMP2569002', NULL, NULL),
(824, 'PRJIMP000298', 'TOR', 'EPY2569008', 'CMP2569002', NULL, NULL),
(825, 'PRJIMP000298', 'TOR', 'EPY2569074', 'CMP2569002', NULL, NULL),
(826, 'PRJIMP000298', 'TOR', 'EPY2569083', 'CMP2569002', NULL, NULL),
(827, 'PRJIMP000298', 'TOR', 'EPY2569076', 'CMP2569002', NULL, NULL),
(828, 'PRJIMP000298', 'TOR', 'EPY2569085', 'CMP2569002', NULL, NULL),
(829, 'PRJIMP000298', 'TOR', 'EPY2569078', 'CMP2569002', NULL, NULL),
(830, 'PRJIMP000298', 'TOR', 'EPY2569080', 'CMP2569002', NULL, NULL),
(831, 'PRJIMP000298', 'TOR', 'EPY2569034', 'CMP2569002', NULL, NULL),
(832, 'PRJIMP000298', 'TOR', 'EPY2569021', 'CMP2569003', NULL, NULL),
(833, 'PRJIMP000298', 'EVALUATION', 'EPY2569062', 'CMP2569001', NULL, NULL),
(834, 'PRJIMP000298', 'EVALUATION', 'EPY2569064', 'CMP2569002', NULL, NULL),
(835, 'PRJIMP000298', 'EVALUATION', 'EPY2569005', 'CMP2569002', NULL, NULL),
(836, 'PRJIMP000298', 'EVALUATION', 'EPY2569007', 'CMP2569002', NULL, NULL),
(837, 'PRJIMP000298', 'EVALUATION', 'EPY2569021', 'CMP2569002', NULL, NULL),
(838, 'PRJIMP000298', 'EVALUATION', 'EPY2569075', 'CMP2569002', NULL, NULL),
(839, 'PRJIMP000298', 'EVALUATION', 'EPY2569084', 'CMP2569002', NULL, NULL),
(840, 'PRJIMP000298', 'EVALUATION', 'EPY2569077', 'CMP2569002', NULL, NULL),
(841, 'PRJIMP000298', 'EVALUATION', 'EPY2569086', 'CMP2569002', NULL, NULL),
(842, 'PRJIMP000298', 'EVALUATION', 'EPY2569078', 'CMP2569002', NULL, NULL),
(843, 'PRJIMP000298', 'EVALUATION', 'EPY2569081', 'CMP2569002', NULL, NULL),
(844, 'PRJIMP000298', 'EVALUATION', 'EPY2569089', 'CMP2569002', NULL, NULL),
(845, 'PRJIMP000298', 'EVALUATION', 'EPY2569069', 'CMP2569003', NULL, NULL),
(846, 'PRJIMP000298', 'INSPECTION', 'EPY2569002', 'CMP2569001', NULL, NULL),
(847, 'PRJIMP000298', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(848, 'PRJIMP000298', 'INSPECTION', 'EPY2569011', 'CMP2569002', NULL, NULL),
(849, 'PRJIMP000298', 'INSPECTION', 'EPY2569066', 'CMP2569002', NULL, NULL),
(850, 'PRJIMP000298', 'INSPECTION', 'EPY2569071', 'CMP2569002', NULL, NULL),
(851, 'PRJIMP000298', 'INSPECTION', 'EPY2569074', 'CMP2569002', NULL, NULL),
(852, 'PRJIMP000298', 'INSPECTION', 'EPY2569083', 'CMP2569002', NULL, NULL),
(853, 'PRJIMP000298', 'INSPECTION', 'EPY2569076', 'CMP2569002', NULL, NULL),
(854, 'PRJIMP000298', 'INSPECTION', 'EPY2569087', 'CMP2569002', NULL, NULL),
(855, 'PRJIMP000298', 'INSPECTION', 'EPY2569088', 'CMP2569002', NULL, NULL),
(856, 'PRJIMP000298', 'INSPECTION', 'EPY2569082', 'CMP2569002', NULL, NULL),
(857, 'PRJIMP000298', 'INSPECTION', 'EPY2569088', 'CMP2569002', NULL, NULL),
(858, 'PRJIMP000298', 'INSPECTION', 'EPY2569008', 'CMP2569003', NULL, NULL),
(859, 'PRJIMP000299', 'TOR', 'EPY2569002', 'CMP2569001', NULL, NULL),
(860, 'PRJIMP000299', 'TOR', 'EPY2569037', 'CMP2569002', NULL, NULL),
(861, 'PRJIMP000299', 'TOR', 'EPY2569007', 'CMP2569002', NULL, NULL),
(862, 'PRJIMP000299', 'TOR', 'EPY2569038', 'CMP2569002', NULL, NULL),
(863, 'PRJIMP000299', 'TOR', 'EPY2569041', 'CMP2569002', NULL, NULL),
(864, 'PRJIMP000299', 'TOR', 'EPY2569014', 'CMP2569002', NULL, NULL),
(865, 'PRJIMP000299', 'TOR', 'EPY2569022', 'CMP2569002', NULL, NULL),
(866, 'PRJIMP000299', 'TOR', 'EPY2569023', 'CMP2569002', NULL, NULL),
(867, 'PRJIMP000299', 'TOR', 'EPY2569012', 'CMP2569003', NULL, NULL),
(868, 'PRJIMP000299', 'EVALUATION', 'EPY2569001', 'CMP2569001', NULL, NULL),
(869, 'PRJIMP000299', 'EVALUATION', 'EPY2569039', 'CMP2569002', NULL, NULL),
(870, 'PRJIMP000299', 'EVALUATION', 'EPY2569009', 'CMP2569002', NULL, NULL),
(871, 'PRJIMP000299', 'EVALUATION', 'EPY2569008', 'CMP2569002', NULL, NULL),
(872, 'PRJIMP000299', 'EVALUATION', 'EPY2569017', 'CMP2569002', NULL, NULL),
(873, 'PRJIMP000299', 'EVALUATION', 'EPY2569019', 'CMP2569002', NULL, NULL),
(874, 'PRJIMP000299', 'EVALUATION', 'EPY2569040', 'CMP2569002', NULL, NULL),
(875, 'PRJIMP000299', 'EVALUATION', 'EPY2569044', 'CMP2569002', NULL, NULL),
(876, 'PRJIMP000299', 'EVALUATION', 'EPY2569041', 'CMP2569003', NULL, NULL),
(877, 'PRJIMP000299', 'INSPECTION', 'EPY2569037', 'CMP2569001', NULL, NULL),
(878, 'PRJIMP000299', 'INSPECTION', 'EPY2569002', 'CMP2569002', NULL, NULL),
(879, 'PRJIMP000299', 'INSPECTION', 'EPY2569004', 'CMP2569002', NULL, NULL),
(880, 'PRJIMP000299', 'INSPECTION', 'EPY2569007', 'CMP2569002', NULL, NULL),
(881, 'PRJIMP000299', 'INSPECTION', 'EPY2569038', 'CMP2569002', NULL, NULL),
(882, 'PRJIMP000299', 'INSPECTION', 'EPY2569045', 'CMP2569002', NULL, NULL),
(883, 'PRJIMP000299', 'INSPECTION', 'EPY2569012', 'CMP2569002', NULL, NULL),
(884, 'PRJIMP000299', 'INSPECTION', 'EPY2569022', 'CMP2569002', NULL, NULL),
(885, 'PRJIMP000299', 'INSPECTION', 'EPY2569042', 'CMP2569003', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `quarters`
--

CREATE TABLE `quarters` (
  `quarter_id` int(11) NOT NULL COMMENT 'รหัสไตรมาส (1-4)',
  `quarter_name` varchar(50) NOT NULL COMMENT 'ชื่อไตรมาส (เช่น ไตรมาส 1, ไตรมาส 2)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางไตรมาส';

--
-- Dumping data for table `quarters`
--

INSERT INTO `quarters` (`quarter_id`, `quarter_name`) VALUES
(1, 'ไตรมาส 1'),
(2, 'ไตรมาส 2'),
(3, 'ไตรมาส 3'),
(4, 'ไตรมาส 4');

-- --------------------------------------------------------

--
-- Table structure for table `residual_budgets`
--

CREATE TABLE `residual_budgets` (
  `residual_id` int(11) NOT NULL,
  `surplus_fiscal_year` int(11) NOT NULL COMMENT 'ปีที่เกิดเงินเหลือจ่าย',
  `project_id` varchar(50) NOT NULL COMMENT 'รหัสโครงการต้นทาง',
  `requested_item` varchar(255) DEFAULT NULL COMMENT 'รายการ/โครงการใหม่ที่ขอใช้เงินเหลือจ่าย',
  `remaining_budget` decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'งบประมาณคงเหลือ',
  `disbursement_from_balance` decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'ผลการเบิกจ่ายจากงบคงเหลือ',
  `justification_reason` text DEFAULT NULL COMMENT 'เหตุผลความจำเป็น',
  `budget_source` varchar(255) DEFAULT NULL COMMENT 'แหล่งงบประมาณต้นทาง',
  `notes` text DEFAULT NULL COMMENT 'หมายเหตุ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางบริหารเงินเหลือจ่าย';

--
-- Dumping data for table `residual_budgets`
--

INSERT INTO `residual_budgets` (`residual_id`, `surplus_fiscal_year`, `project_id`, `requested_item`, `remaining_budget`, `disbursement_from_balance`, `justification_reason`, `budget_source`, `notes`) VALUES
(3, 2566, 'PRJIMP000116', 'เช่าใช้โปรแกรม Canva สำหรับทีม จำนวน 1 ปี', 4000.00, 4000.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบดำเนินงาน'),
(4, 2566, 'PRJIMP000116', 'ค่าบริหารทั่วไป', 106943.00, 106943.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบดำเนินงาน'),
(5, 2566, 'PRJIMP000119', 'ค่าบริหารทั่วไป', 981.00, 981.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบดำเนินงาน'),
(6, 2566, 'PRJIMP000120', 'ค่าบริหารทั่วไป', 42000.00, 42000.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบดำเนินงาน'),
(7, 2566, 'PRJIMP000133', 'ค่าบริหารทั่วไป', 46500.00, 46500.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบดำเนินงาน'),
(8, 2566, 'PRJIMP000122', 'ค่าบริหารทั่วไป', 300.00, 300.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบดำเนินงาน'),
(9, 2566, 'PRJIMP000125', 'โอนเงินคืนบริหารการคลัง', 35920.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าสาธารณูปโภค (ค่าบริการสื่อสารและโทรคมนาคม)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบดำเนินงาน'),
(10, 2566, 'PRJIMP000227', 'ชุดโปรแกรมบริหารจัดการแพตช์', 8275.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน\nหมายเหตุ: บริษัท อินไซท์ส โซลูชั่น จำกัด'),
(11, 2566, 'PRJIMP000227', 'อุปกรณ์ประชุมออนไลน์ห้องประชุมห้องบุณยฤทธิ์รังสรรค์', 73725.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(12, 2566, 'PRJIMP000227', 'อุปกรณ์ประชุมออนไลน์ห้องประชุมห้องบุณยฤทธิ์รังสรรค์', 8200.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(13, 2566, 'PRJIMP000221', 'งานปรับปรุงชุดบานประตูกระจก พร้อมช่องแสง พร้อมติดสติ๊กเกอร์ห้องสมุดกระทรวงพาณิชย์ และศูนย์ข้อมูลข่าวสารของราชการ สำนักงานปลัดกระทรวงพาณิชย์', 85600.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(14, 2566, 'PRJIMP000221', 'เครื่องแสดงบทพูด (Telepromter) จำนวน 1 ชุด', 178800.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(15, 2566, 'PRJIMP000221', 'ซอฟต์แวร์สร้าง e-Book จำนวน 1 ชุด', 24000.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(16, 2566, 'PRJIMP000221', 'จ้างปรับปรุงห้องน้ำและฝ้าเพดานห้องผู้อำนวยการกองกลาง\n (กก. แจ้งยอดการใช้จ่าย = 62,000 บาท แต่ได้มีการใช้จ่ายจริง \n = 58,753.70 บาท) ข้อมูล กบค. แจ้ง ณ วันที่ 25 ส.ค. 66', 58753.70, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(17, 2566, 'PRJIMP000221', 'จ้างบำรุงรักษาเครื่องคอมพิวเตอร์และอุปกรณ์ของสำนักงานปลัดกระทรวงพาณิชย์ (ระยะเวลาดำเนินการ 3 เดือน)', 367000.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน\nวิธีดำเนินการ: เฉพาะเจาะจง (ข)\nเลขที่สัญญา: 56/2566 ลว. 30/06/2566\nระยะเวลาตามสัญญา: 6 เดือน\nวันเริ่มต้น-สิ้นสุด: 1 ก.ค. 66 – 30 ก.ย. 66\nวันที่เริ่ม: 2023-07-01\nวันที่สิ้นสุด: 2023-09-30\nหมายเหตุ: บริษัท โอเพ่น เทคโนโลยี่ จำกัด (มหาชน)'),
(18, 2566, 'PRJIMP000221', 'เครื่องสำรองไฟฟ้า ขนาด 800 VA จำนวน 4 เครื่อง \n สำหรับศูนย์บริการประชาชนของกระทรวงพาณิชย์', 10000.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(19, 2566, 'PRJIMP000221', 'ครุภัณฑ์สำนักงาน จำนวน 4 ชุด ของกองบริหารทรัพยากรบุคคล (โต๊ะทำงาน ตู้ลิ้นชัก และเก้าอี้สำนักงาน จำนวน 4 ชุด)', 48150.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(20, 2566, 'PRJIMP000221', 'ซื้อพร้อมติดตั้งระบบรักษาความปลอดภัยห้องเก็บเอกสาร ของกองบริหารทรัพยากรบุคคล (ห้องเก็บเอกสารห้อง 11304 ชั้น 13)', 21614.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(21, 2566, 'PRJIMP000221', 'อุปกรณ์ประชุมออนไลน์ห้องประชุมห้องบุณยฤทธิ์รังสรรค์', 243075.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(22, 2566, 'PRJIMP000221', 'สายสัญญาณแบบ HDMI ขนาด 20 เมตร จำนวน 2 เส้น', 4700.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(23, 2566, 'PRJIMP000221', 'จัดเก็บข้อมูลทะเบียนประวัติข้าราชการ ของกองบริหารทรัพยากรบุคคล', 229729.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน\nหมายเหตุ: บริษัท เอพีที เอ็นเตอร์ไพรส์ จำกัด'),
(24, 2566, 'PRJIMP000221', 'สแกนเนอร์ สำหรับงานเก็บเอกสารระดับศูนย์บริการ แบบที่ 3 ของกองบริหารการคลัง จำนวน 3 เครื่อง', 99000.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(25, 2566, 'PRJIMP000221', 'ตู้ทำน้ำร้อน - เย็น จำนวน 2 เครื่อง', 20972.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(26, 2566, 'PRJIMP000221', 'โซฟา 3 ที่นั่งบุหนัง ขนาด ลึก 84 x ยาว 205 x สูง 85 ซม. \n จำนวน 1 ตัว', 10272.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(27, 2566, 'PRJIMP000247', 'ปรับปรุงห้องน้ำอาคารกระทรวงพาณิชย์ โครงการระยะที่ 2 \n ชั้น 13', 83329.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: จ้างที่ปรึกษา\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบรายจ่ายอื่น'),
(28, 2566, 'PRJIMP000247', 'ตู้เอกสารบานเปิดเตี้ย แบบมีล้อ \n ขนาด ลึก 60 x กว้าง 80 x สูง 85 ซม. จำนวน 2 ตู้', 11556.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: จ้างที่ปรึกษา\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบรายจ่ายอื่น'),
(29, 2566, 'PRJIMP000247', 'ตู้เอกสารล่างบานเปิดทึบ บนบานเปิดกระจก แบบมีล้อ \n ขนาด ลึก 60 x กว้าง 80 x สูง 165 ซม. จำนวน 2 ตู้', 18190.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: จ้างที่ปรึกษา\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบรายจ่ายอื่น'),
(30, 2566, 'PRJIMP000247', 'จ้างที่ปรึกษาจัดทำแผนด้านการรักษาความมั่นคงปลอดภัยไซเบอร์ของสำนักงานปลัดกระทรวงพาณิชย์', 16925.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: จ้างที่ปรึกษา\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบรายจ่ายอื่น\nวิธีดำเนินการ: เฉพาะเจาะจง (ค)\nเลขที่สัญญา: 64/2566 ลว. 25 ก.ย. 2566\nระยะเวลาตามสัญญา: 3 เดือน\nวันเริ่มต้น-สิ้นสุด: 7 ต.ค. 66 - 4 ม.ค. 67\nวันที่เริ่ม: 2023-10-07\nวันที่สิ้นสุด: 2024-01-04'),
(31, 2566, 'PRJIMP000248', 'ปรับปรุงห้องน้ำอาคารกระทรวงพาณิชย์ โครงการระยะที่ 2 \n ชั้น 13', 728671.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: จ้างที่ปรึกษา\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบรายจ่ายอื่น'),
(32, 2566, 'PRJIMP000248', 'จ้างที่ปรึกษาด้านการรักษาความมั่นคงปลอดภัยด้านระบบสารสนเทศของสำนักงานปลัดกระทรวงพาณิชย์ เพื่อขอรับการรับรองตามมาตรฐาน ISO/IEC 27001:2013', 500000.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: จ้างที่ปรึกษา\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบรายจ่ายอื่น'),
(33, 2566, 'PRJIMP000248', 'พัฒนาทักษะด้านดิจิทัลของบุคลากรด้านเทคโนโลยีสารสนเทศและการสื่อสาร (จากที่ตั้งขอไป = 134,329 บาท ใช้จริง = 32,343.77 บาท คงเหลือคืนเงิน = 101,985.23 บาท)', 32343.77, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: จ้างที่ปรึกษา\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบรายจ่ายอื่น'),
(34, 2566, 'PRJIMP000127', 'แผ่นพับประชาสัมพันธ์ ของกองกลาง', 88000.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน'),
(35, 2566, 'PRJIMP000127', 'ค่าสาย LAN และอุปกรณ์ ของสำนักงานพาณิชย์จังหวัดราชบุรี', 17000.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน'),
(36, 2566, 'PRJIMP000127', 'ค่าติดตั้งระบบอินเทอร์เน็ตของสำนักงานพาณิชย์จังหวัดตาก', 28800.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน'),
(37, 2566, 'PRJIMP000127', 'ค่าเดินสายสัญญาณของสำนักงานพาณิชย์จังหวัดบุรีรัมย์ (สนง.ชั่วคราว - สนง.เดิม)', 181728.80, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน'),
(38, 2566, 'PRJIMP000127', 'จ้างบำรุงรักษาระบบชำระเงินกลางของกระทรวงพาณิชย์ \n (MOC e-Payment\n (ระหว่างวันที่ 1 เมษายน - 30 กันยายน 2566)', 99916.20, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน\nวิธีดำเนินการ: เฉพาะเจาะจง (ค)\nเลขที่สัญญา: 50/2566 ลว. 31/03/2566\nระยะเวลาตามสัญญา: 6 เดือน\nวันเริ่มต้น-สิ้นสุด: 1 เม.ย. 66 – 30 ก.ย. 66\nวันที่เริ่ม: 2023-04-01\nวันที่สิ้นสุด: 2023-09-30'),
(39, 2566, 'PRJIMP000135', 'จ้างบำรุงรักษาระบบชำระเงินกลางของกระทรวงพาณิชย์ \n (MOC e-Payment)\n (ระหว่างวันที่ 1 เมษายน - 30 กันยายน 2566)', 3000.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน\nวิธีดำเนินการ: เฉพาะเจาะจง (ค)\nเลขที่สัญญา: 50/2566 ลว. 31/03/2566\nระยะเวลาตามสัญญา: 6 เดือน\nวันเริ่มต้น-สิ้นสุด: 1 เม.ย. 66 – 30 ก.ย. 66\nวันที่เริ่ม: 2023-04-01\nวันที่สิ้นสุด: 2023-09-30'),
(40, 2566, 'PRJIMP000225', 'จ้างบำรุงรักษาระบบชำระเงินกลางของกระทรวงพาณิชย์ \n (MOC e-Payment)\n (ระหว่างวันที่ 1 เมษายน - 30 กันยายน 2566)', 497083.80, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nวิธีดำเนินการ: เฉพาะเจาะจง (ค)\nเลขที่สัญญา: 50/2566 ลว. 31/03/2566\nระยะเวลาตามสัญญา: 6 เดือน\nวันเริ่มต้น-สิ้นสุด: 1 เม.ย. 66 – 30 ก.ย. 66\nวันที่เริ่ม: 2023-04-01\nวันที่สิ้นสุด: 2023-09-30'),
(41, 2566, 'PRJIMP000225', 'ค่าตอบแทนใช้สอยและวัสดุ ค่าเบี้ยเลี้ยง ค่าเช่าที่พักและค่ายานพาหนะ', 49860.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน'),
(42, 2566, 'PRJIMP000225', 'เดินสายสัญญาณและอุปกรณ์ของสำนักงานพาณิชย์จังหวัดกาญจนบุรี', 17656.20, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน'),
(43, 2566, 'PRJIMP000228', 'จ้างบำรุงรักษาระบบคอมพิวเตอร์และเครือข่ายของสำนักงานพาณิชย์จังหวัด 76 จังหวัด\n (ระหว่างวันที่ 1 - 31 กรกฎาคม 2566)', 100617.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nวิธีดำเนินการ: เฉพาะเจาะจง (ข)\nเลขที่สัญญา: 55/2566 ลว. 30/06/2566\nระยะเวลาตามสัญญา: 1 เดือน\nวันเริ่มต้น-สิ้นสุด: 1 ก.ค. 66 – 31 ก.ค. 66\nวันที่เริ่ม: 2023-07-01\nวันที่สิ้นสุด: 2023-07-31'),
(44, 2566, 'PRJIMP000228', 'เดินสายสัญญาณและอุปกรณ์ของสำนักงานพาณิชย์จังหวัดกาญจนบุรี', 13883.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน'),
(45, 2566, 'PRJIMP000228', '*** เป็นงบผูกพัน ไม่สามารถนำมาใช้ได้ ***', 281900.00, 0.00, NULL, 'เหลือจ่ายปี 2566', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน'),
(46, 2568, 'PRJIMP000167', 'พัฒนาระบบ Mobile App Moc Event สำหรับผู้บริหารและเจ้าหน้าที่ของกระทรวงพาณิชย์', 500000.00, 0.00, 'เพื่อให้ผู้บริหารสามารถเข้าถึงข้อมูลได้อย่างครบถ้วนและเป็นปัจจุบัน มีการแสดงผลข้อมูลที่เข้าใจง่าย และผู้บริหารสามารถเข้าถึงข้อมูลได้ทุกที่ทุกเวลา ผ่านอุปกรณ์เคลื่อนที่ (Mobile Device) ตัดสินใจได้อย่างทันท่วงที', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(47, 2568, 'PRJIMP000167', 'ลิขสิทธิ์ Microsoft SQL Server จำนวน 4 License', 552120.00, 0.00, 'เพื่อเป็นการปิดช่องโหว่ที่อาจจะเกิดขึ้นกับระบบ\n บริหารจัดการฐานข้อมูล ที่ส่งผลต่อความปลอดภัย \n และประสิทธิภาพของระบบฯ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(48, 2568, 'PRJIMP000167', 'โปรแกรมสำเร็จรูปสำหรับการปฏิบัติงาน', 186822.00, 0.00, ' เพื่อเป็นการต่ออายุการใช้งานโปรแกรมสำเร็จรูปสำหรับสนับสนุนการปฏิบัติงานของแต่ละหน่วยงาน ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(49, 2568, 'PRJIMP000167', 'ปรับปรุงความมั่นึคงความปลอดภัยการยืนยันตัวตนด้วย Step up Authentication', 500000.00, 0.00, 'เพื่อเป็นการเพิ่มความมั่นคงปลอดภัย ป้องกันการถูกบุกรุกจากภัยคุกคามทางไซเบอร์ ลดความเสี่ยงจากการถูกขโมยรหัสผ่านได้', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(50, 2568, 'PRJIMP000167', 'โอนเงินคืนบริหารการคลัง', 2307910.00, 0.00, NULL, 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน\nหมายเหตุ: ตามหนังสือ ด่วนที่สุดที่ พณ 0204/677 ลงวันที่ 30 เมษายน 2569'),
(51, 2568, 'PRJIMP000168', 'โอนเงินคืนบริหารการคลัง', 666800.00, 0.00, NULL, 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์โฆษณาและเผยแพร่)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน\nหมายเหตุ: ตามหนังสือ ด่วนที่สุดที่ พณ 0204/677 ลงวันที่ 30 เมษายน 2570'),
(52, 2568, 'PRJIMP000171', 'ติดตั้งระบบเครือข่าย (LAN) ของสำนักพาณิชย์จังหวัดนนทบุรี', 15515.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ+N59:N68', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน\nหมายเหตุ: นบ 0016/3437 \n ลว. 4 ตุลาคม 67'),
(53, 2568, 'PRJIMP000171', 'ติดตั้งระบบเครือข่าย (LAN) ของสำนักพาณิชย์จังหวัดสุพรรณบุรี', 182300.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน\nหมายเหตุ: สพ 0016/1786 \n ลว. 16 ตุลาคม 67'),
(54, 2568, 'PRJIMP000171', 'ติดตั้งระบบเครือข่าย (LAN) ของสำนักพาณิชย์จังหวัดราชบุรี', 113912.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน\nหมายเหตุ: รบ 0016/78 \n ลว. 31 มกราคม 68'),
(55, 2568, 'PRJIMP000171', 'ติดตั้งระบบเครือข่าย (LAN) ของสำนักพาณิชย์จังหวัดนครศรีธรรมราช', 30340.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน\nหมายเหตุ: นศ 0016/63 \n ลว 10 ก.พ. 68'),
(56, 2568, 'PRJIMP000171', 'ติดตั้งระบบเครือข่าย (LAN) ของสำนักพาณิชย์จังหวัดพิษณุโลก', 56800.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน\nหมายเหตุ: พล 0016/93 \n ลว.18 ก.พ. 68'),
(57, 2568, 'PRJIMP000171', 'ติดตั้งอุปกรณ์กระจายสัญญาณ (Acess Point) จำนวน 1 จุด ของสำนักงานพาณิชย์จังหวัดสมุทรสงคราม', 37343.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน\nหมายเหตุ: สส 0016/50106 \n ลว. 28 พ.ย. 67'),
(58, 2568, 'PRJIMP000171', 'ติดตั้งอุปกรณ์กระจายสัญญาณ (Acess Point) จำนวน 2 จุด ของสำนักงานพาณิชย์จังหวัดสระแก้ว', 74686.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน\nหมายเหตุ: สก 0016/94 \n ลว. 18 ก.พ. 68'),
(59, 2568, 'PRJIMP000171', 'ติดตั้งกล้องโทรทัศน์วงจรปิด จำนวน 3 ตัว ของสำนักงานพาณิชย์จังหวัดประจวบคีรีขันธ์(สาขาหัวหิน)', 52250.00, 0.00, 'เพื่อความปลอดภัยของเจ้าหน้าที่ผู้ปฏิบัติงาน ประชาชน หรือผู้มาติดต่อขอรับบริการ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน\nหมายเหตุ: ปข 0016/1354 \n ลว. 30 ส.ค. 67'),
(60, 2568, 'PRJIMP000171', 'เครื่องคอมพิวเตอร์ สำหรับประมวลผล แบบที่ 2 (จอแสดงภาพไม่น้อยกว่า 19 นิ้ว) พร้อมชุดโปรแกรมระบบปฏิบัติการสำหรับเครื่องคอมพิวเตอร์และชุดโปรแกรมจัดการ\nสำนักงานที่มีลิขสิทธิ์ถูกต้องตามกฎหมาย จำนวน 3 ชุด ของสำนักงานพาณิชย์จังหวัดสงขลา', 122100.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน\nหมายเหตุ: สข 0016/50291 \n ลว. 13 ธ.ค. 67'),
(61, 2568, 'PRJIMP000171', 'เครื่องคอมพิวเตอร์โน๊ตบุ๊ค สำหรับงานประมวลผลพร้อมชุดโปรมแกรมระบบปฏิบัติการ\nสำหรับเครื่องคอมพิวเตอร์โน๊ตบุ๊คและชุดโปรแกรมจัดการ\nสำนักงานที่มีลิขสิทธิ์ถูกต้องตามกฎหมาย จำนวน 3 ชุด ของสำนักงานพาณิชย์จังหวัดสงขลา', 32700.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน\nหมายเหตุ: สข 0016/50291 \n ลว. 13 ธ.ค. 67'),
(62, 2568, 'PRJIMP000176', 'จ้างบำรุงรักษาระบบบริหารศูนย์บริการประชาชนกระทรวงพาณิชย์ (Moc Service Center)ตามแนวทางมาตรฐานการให้บริการของศูนย์ราชการสะดวก (Goverment Easy Conact Center : GECC) ของสำนักงานปลัดกระทรวงพาณิชย์', 67500.00, 0.00, 'เพื่อบำรุงรักษาระบบบริหารศูนย์บริการประชาชนฯ \n ให้สามารถใช้งานได้อย่างต่อเนื่อง และมีประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน'),
(63, 2568, 'PRJIMP000176', 'จ้างบำรุงรักษาระบบบริหารศูนย์บริการประชาชนกระทรวงพาณิชย์ (Moc Service Center)ตามแนวทางมาตรฐานการให้บริการของศูนย์ราชการสะดวก (Goverment Easy Conact Center : GECC) ของสำนักงานปลัดกระทรวงพาณิชย์', 48060.00, 0.00, 'เพื่อบำรุงรักษาระบบบริหารศูนย์บริการประชาชนฯ \n ให้สามารถใช้งานได้อย่างต่อเนื่อง และมีประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน'),
(64, 2568, 'PRJIMP000183', '1. เครื่องคอมพิวเตอร์ สำหรับงานประมวลผล แบบที่ 2 (จอแสดงภาพขนาดไม่น้อยกว่า 19 นิ้ว) พร้อมชุดโปรแกรมระบบปฏิบัติการสำหรับเครื่องคอมพิวเตอร์ และชุดโปรแกรมจัดการ\n สำนักงานที่มีลิขสิทธิ์ถูกต้องตามกฎหมาย จำนวน 1 ชุด ของสำนักงานพาณิชย์จังหวัดภูเก็ต', 40700.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nหมายเหตุ: ภก 0016/50114 \n ลว. 6 พ.ย. 67'),
(65, 2568, 'PRJIMP000183', '2. เครื่องพิมพ์ชนิด Dot Matrix Printer แบบแคร่สั้น จำนวน 1 เครื่อง ของสำนักงานพาณิชย์จังหวัดน่าน', 24000.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nหมายเหตุ: นน 0016/50063 \n ลว. 14 พ.ย. 67'),
(66, 2568, 'PRJIMP000183', '3. เครื่องพิมพ์ชนิด Dot Matrix Printer แบบแคร่สั้น จำนวน 2 เครื่อง ของสำนักงานพาณิชย์จังหวัดศรีสะเกษ', 48000.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nหมายเหตุ: ศก 0016/50064 \n ลว. 15 พ.ย. 67'),
(67, 2568, 'PRJIMP000183', '4. เครื่องคอมพิวเตอร์ สำหรับงานประมวลผล แบบที่ 2 (จอแสดงภาพขนาดไม่น้อยกว่า 19 นิ้ว) พร้อมชุดโปรแกรมระบบปฏิบัติการสำหรับเครื่องคอมพิวเตอร์ และชุดโปรแกรมจัดการ\n สำนักงานที่มีลิขสิทธิ์ถูกต้องตามกฎหมาย จำนวน 1 ชุด ของสำนักงานพาณิชย์จังหวัดตรัง', 40700.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nหมายเหตุ: ตง 0016/50087 \n ลว. 18 พ.ย. 67'),
(68, 2568, 'PRJIMP000183', '5. เครื่องคอมพิวเตอร์ สำหรับงานประมวลผล แบบที่ 2 (จอแสดงภาพขนาดไม่น้อยกว่า 19 นิ้ว) พร้อมชุดโปรแกรมระบบปฏิบัติการสำหรับเครื่องคอมพิวเตอร์ และชุดโปรแกรมจัดการ\n สำนักงานที่มีลิขสิทธิ์ถูกต้องตามกฎหมาย จำนวน 1 ชุด ของสำนักงานพาณิชย์จังหวัดยะลา', 40700.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง\n  พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nหมายเหตุ: ยล 0016/50057 \n ลว. 20 พ.ย. 67'),
(69, 2568, 'PRJIMP000183', '6. เครื่องคอมพิวเตอร์ สำหรับงานประมวลผล แบบที่ 2 (จอแสดงภาพขนาดไม่น้อยกว่า 19 นิ้ว) พร้อมชุดโปรแกรมระบบปฏิบัติการสำหรับเครื่องคอมพิวเตอร์ และชุดโปรแกรมจัดการ\n สำนักงานที่มีลิขสิทธิ์ถูกต้องตามกฎหมาย จำนวน 1 ชุด ของสำนักงานพาณิชย์จังหวัดปัตตานี', 40700.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nหมายเหตุ: ปน 0016/50035 \n ลว. 26 พ.ย. 67'),
(70, 2568, 'PRJIMP000183', '7. เครื่องพิมพ์ Multifunction แบบฉีดหมึกพร้อมติดตั้งถังหมึกพิมพ์ (Ink Tank Printer) \n จำนวน 1 เครื่อง ของสำนักงานพาณิชย์จังหวัดสุโขทัย', 8000.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nหมายเหตุ: สท 0016/50247 \n ลว. 19 ธ.ค. 67'),
(71, 2568, 'PRJIMP000183', '8. เครื่องคอมพิวเตอร์ สำหรับงานประมวลผล แบบที่ 2 (จอแสดงภาพขนาดไม่น้อยกว่า 19 นิ้ว) พร้อมชุดโปรแกรมระบบปฏิบัติการสำหรับเครื่องคอมพิวเตอร์ และชุดโปรแกรมจัดการสำนักงานที่มีลิขสิทธิ์ถูกต้องตามกฎหมาย จำนวน 3 ชุด ของสำนักงานพาณิชย์จังหวัดบุรีรัมย์', 122100.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nหมายเหตุ: บร 0016/115 \n ลว. 22 ม.ค. 2568'),
(72, 2568, 'PRJIMP000183', '9. เครื่องคอมพิวเตอร์ สำหรับงานประมวลผล แบบที่ 2 (จอแสดงภาพขนาดไม่น้อยกว่า 19 นิ้ว) พร้อมชุดโปรแกรมระบบปฏิบัติการสำหรับเครื่องคอมพิวเตอร์ และชุดโปรแกรมจัดการสำนักงานที่มีลิขสิทธิ์ถูกต้องตามกฎหมาย จำนวน 1 ชุด ของสำนักงานพาณิชย์จังหวัดพัทลุง', 40700.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nหมายเหตุ: พท 0016/115 \n ลว. 4 ก.พ. 68'),
(73, 2568, 'PRJIMP000183', '10. สแกนเนอร์ สำหรับงานเก็บเอกสารระดับศูนย์บริการ แบบที่ 3 จำนวน 1 เครื่อง ของสำนักงานพาณิชย์จังหวัดประจวบคีรีขันธ์ (สาขาหัวหิน)', 33000.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nหมายเหตุ: ด่วนที่สุด ปข 0016/163 \n ลว. 6 ก.พ. 68'),
(74, 2568, 'PRJIMP000183', '11. เครื่องคอมพิวเตอร์ สำหรับงานประมวลผล แบบที่ 2 (จอแสดงภาพขนาดไม่น้อยกว่า 19 นิ้ว) พร้อมชุดโปรแกรมระบบปฏิบัติการสำหรับเครื่องคอมพิวเตอร์ และชุดโปรแกรมจัดการสำนักงานที่มีลิขสิทธิ์ถูกต้องตามกฎหมาย จำนวน 1 ชุด ของสำนักงานพาณิชย์จังหวัดพิษณุโลก', 40700.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nหมายเหตุ: พล 0016/92 \n ลว. 18 ก.พ. 68'),
(75, 2568, 'PRJIMP000183', '12. สแกนเนอร์ สำหรับงานเก็บเอกสารระดับศูนย์บริการ แบบที่ 3 จำนวน 1 เครื่อง ของสำนักงานพาณิชย์จังหวัดพิษณุโลก', 33000.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nหมายเหตุ: พล 0016/92 \n ลว. 18 ก.พ. 68'),
(76, 2568, 'PRJIMP000183', '13. สแกนเนอร์ สำหรับงานเก็บเอกสารระดับศูนย์บริการ แบบที่ 3 จำนวน 2 เครื่อง \n ของสำนักงานพาณิชย์จังหวัดอุบลราชธานี', 66000.00, 0.00, 'เพื่อให้การปฏิบัติงานของเจ้าหน้าที่มีความต่อเนื่อง \n พร้อมให้บริการประชาชนได้อย่างเต็มประสิทธิภาพ', 'เหลือจ่ายปี 2568', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน\nหมายเหตุ: ด่วนที่สุด อบ 0016/207 \n ลว. 18 ก.พ. 68'),
(77, 2569, 'PRJIMP000191', 'โอนคืนค่าสาธารณูปโภค (ค่าบริการสื่อสารโทรคมนาคม) ให้ กบค.', 8031661.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าสาธารณูปโภค (ค่าบริการสื่อสารและโทรคมนาคม)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบดำเนินงาน'),
(78, 2569, 'PRJIMP000190', 'โอนคืนค่าสาธารณูปโภค (ค่าบริการสื่อสารโทรคมนาคม) ให้ กบค.', 400.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าสาธารณูปโภค (ค่าบริการสื่อสารและโทรคมนาคม)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบดำเนินงาน'),
(79, 2569, 'PRJIMP000192', 'จ้างที่ปรึกษาด้านการรักษาความมั่นคงปลอดภัยด้านระบบสารสนเทศของสำนักงานปลัด\nกระทรวงพาณิชย์ เพื่อต่ออายุการรับรองมาตรฐาน ISO/IEC 27001:2022 ', 3200.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบดำเนินงาน'),
(80, 2569, 'PRJIMP000193', 'จ้างที่ปรึกษาด้านการรักษาความมั่นคงปลอดภัยด้านระบบสารสนเทศของสำนักงานปลัด\nกระทรวงพาณิชย์ เพื่อต่ออายุการรับรองมาตรฐาน ISO/IEC 27001:2022 ', 218000.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบดำเนินงาน'),
(81, 2569, 'PRJIMP000194', 'จ้างที่ปรึกษาด้านการรักษาความมั่นคงปลอดภัยด้านระบบสารสนเทศของสำนักงานปลัด\nกระทรวงพาณิชย์ เพื่อต่ออายุการรับรองมาตรฐาน ISO/IEC 27001:2022 ', 20000.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบดำเนินงาน'),
(82, 2569, 'PRJIMP000195', 'จ้างที่ปรึกษาด้านการรักษาความมั่นคงปลอดภัยด้านระบบสารสนเทศของสำนักงานปลัด\nกระทรวงพาณิชย์ เพื่อต่ออายุการรับรองมาตรฐาน ISO/IEC 27001:2022 ', 12000.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบดำเนินงาน'),
(83, 2569, 'PRJIMP000232', 'อุปกรณ์เพื่อใช้ในการสนับสนุนการให้บริการศูนย์ปฏิบัติการกระทรวงพาณิชย์', 42800.00, 0.00, 'เพื่อเพิ่มประสิทธิภาพในการให้บริการศูนย์ปฏิบัติการกระทรวงพาณิชย์', 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(84, 2569, 'PRJIMP000233', 'จ้างที่ปรึกษาด้านการรักษาความมั่นคงปลอดภัยด้านระบบสารสนเทศของสำนักงานปลัด\nกระทรวงพาณิชย์ เพื่อต่ออายุการรับรองมาตรฐาน ISO/IEC 27001:2022 ', 41200.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์โฆษณาและเผยแพร่)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(85, 2569, 'PRJIMP000233', 'ปรับปรุงระบบบริหารจัดการบุคลากรของกองทรัพยากรบุคคล', 500000.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์โฆษณาและเผยแพร่)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(86, 2569, 'PRJIMP000233', 'อุปกรณ์เพื่อใช้ในการสนับสนุนการให้บริการศูนย์ปฏิบัติการกระทรวงพาณิชย์', 132065.35, 0.00, 'เพื่อเพิ่มประสิทธิภาพในการให้บริการศูนย์ปฏิบัติการกระทรวงพาณิชย์', 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์โฆษณาและเผยแพร่)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(87, 2569, 'PRJIMP000233', 'โอนเงินคืนกองบริหารการคลัง', 12.65, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์โฆษณาและเผยแพร่)\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบลงทุน'),
(88, 2569, 'PRJIMP000234', 'จ้างที่ปรึกษาด้านการรักษาความมั่นคงปลอดภัยด้านระบบสารสนเทศของสำนักงานปลัด\nกระทรวงพาณิชย์ เพื่อต่ออายุการรับรองมาตรฐาน ISO/IEC 27001:2022 ', 55600.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: จ้างที่ปรึกษา\nประเภทแผนงาน: แผนงานพื้นฐาน\nประเภทงบ: งบรายจ่ายอื่น'),
(89, 2569, 'PRJIMP000235', 'ระบบเครือข่าย (LAN) ของสำนักงานพาณิชย์จังหวัดสกลนคร', 136528.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน'),
(90, 2569, 'PRJIMP000235', 'ระบบเครือข่าย (LAN) ของสำนักงานพาณิชย์จังหวัดสุราษฏร์ธานี', 155150.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน'),
(91, 2569, 'PRJIMP000235', 'ครุภัณฑ์คอมพิวเตอร์และอุปกรณ์ของสำนักงานพาณิชย์จังหวัดสงขลา', 483300.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน'),
(92, 2569, 'PRJIMP000235', 'ระบบเครือข่าย (LAN) ของสำนักงานพาณิชย์จังหวัดกำแพงเพชร', 62060.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน'),
(93, 2569, 'PRJIMP000235', 'ระบบเครือข่าย (LAN) ของสำนักงานพาณิชย์จังหวัดสงขลา', 73295.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน'),
(94, 2569, 'PRJIMP000235', 'ระบบเครือข่าย (LAN) พร้อมจัดระเบียบสายสัญญาณ ของสำนักงานพาณิชย์จังหวัดศรีสะเกษ', 219500.00, 0.00, NULL, 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าบำรุงรักษาระบบคอมพิวเตอร์หรือระบบสารสนเทศ (MA)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบดำเนินงาน'),
(95, 2569, 'PRJIMP000254', 'กล้องโทรทัศน์วงจรปิด (CCTV) ของสำนักงานพาณิชย์จังหวัดสมุทรสงคราม', 50825.00, 0.00, 'เพื่อดูแลรักษาความปลอดภัย ทั้งทรัพย์สิน และบุคลากรของสำนักงานฯ', 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน'),
(96, 2569, 'PRJIMP000253', 'จ้างบำรุงรักษาระบบชำระเงินกลางของกระทรวงพาณิชย์ (MOC e-Payment)', 600000.00, 0.00, 'เพื่อบำรุงรักษาระบบให้สามารถใช้งานได้อย่างต่อเนื่อง\nและมีประสิทธิภาพ', 'เหลือจ่ายปี 2569', 'กลุ่มโครงการ: ค่าครุภัณฑ์ (ครุภัณฑ์คอมพิวเตอร์)\nประเภทแผนงาน: แผนงานยุทธศาสตร์ฯ\nประเภทงบ: งบลงทุน');

-- --------------------------------------------------------

--
-- Table structure for table `resp_groups`
--

CREATE TABLE `resp_groups` (
  `resp_group_id` varchar(50) NOT NULL COMMENT 'รหัสกลุ่มผู้รับผิดชอบโครงการ',
  `resp_group_name` varchar(255) NOT NULL COMMENT 'ชื่อกลุ่มงาน/สำนัก/กอง ที่รับผิดชอบ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางกลุ่มผู้รับผิดชอบโครงการ';

--
-- Dumping data for table `resp_groups`
--

INSERT INTO `resp_groups` (`resp_group_id`, `resp_group_name`) VALUES
('RSG2569001', 'ผอ.ศทส.'),
('RSG2569002', 'ผชช.'),
('RSG2569003', 'พบ.'),
('RSG2569004', 'พน.'),
('RSG2569005', 'พค.'),
('RSG2569006', 'ผศ.'),
('RSG2569007', 'พร.'),
('RSG2569008', 'บค.'),
('RSG2569009', 'ธก.'),
('RSG2569010', 'กก.'),
('RSG2569011', 'สจบ.'),
('RSG2569012', 'กบบ.'),
('RSG2569013', 'กตร.'),
('RSG2569014', 'กพร.'),
('RSG2569015', 'กยผ.'),
('RSG2569016', 'กบภ.'),
('RSG2569017', 'คต.'),
('RSG2569018', 'คน.'),
('RSG2569019', 'จร.'),
('RSG2569020', 'ทป.'),
('RSG2569021', 'สค.'),
('RSG2569022', 'สนค.');

-- --------------------------------------------------------

--
-- Table structure for table `returned_budgets`
--

CREATE TABLE `returned_budgets` (
  `return_id` int(11) NOT NULL,
  `returned_fiscal_year` int(11) NOT NULL COMMENT 'ปีงบประมาณที่ส่งคืนคลัง',
  `project_id` varchar(50) NOT NULL COMMENT 'รหัสโครงการ',
  `plan_project_item` varchar(255) DEFAULT NULL COMMENT 'แผนงาน/โครงการ/รายการ',
  `work_plan` varchar(50) DEFAULT NULL COMMENT 'รหัสแผนงาน',
  `budget_type` varchar(50) DEFAULT NULL COMMENT 'ประเภทงบประมาณ',
  `remaining_amount` decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'วงเงินคงเหลือส่งคืนคลัง',
  `surplus_usage_item` text DEFAULT NULL COMMENT 'รายการนำเงินเหลือจ่ายไปใช้ก่อนคืน (ถ้ามี)',
  `spent_amount_thb` decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'วงเงินใช้จ่ายไปแล้ว (บาท)',
  `balance_thb` decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'ยอดคงเหลือสุทธิส่งคืนคลัง (บาท)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางการส่งคืนเงินเหลือจ่ายให้กองคลัง';

--
-- Dumping data for table `returned_budgets`
--

INSERT INTO `returned_budgets` (`return_id`, `returned_fiscal_year`, `project_id`, `plan_project_item`, `work_plan`, `budget_type`, `remaining_amount`, `surplus_usage_item`, `spent_amount_thb`, `balance_thb`) VALUES
(3, 2566, 'PRJIMP000124', 'เช่าวงจรสื่อสัญญาณและเช่าใช้บริการอินเทอร์เน็ตของกระทรวงพาณิชย์ (10 เดือน)', 'แผนงานพื้นฐาน', 'งบดำเนินงาน', 2372989.36, 'คืนเงินงบประมาณรายจ่ายประจำปี พ.ศ. 2566', 0.00, 2372989.36),
(4, 2566, 'PRJIMP000125', 'เช่าระบบประชุมทางไกล (Web Conference/Video Streaming) ของสำนักงานปลัดกระทรวงพาณิชย์ (10 เดือน)', 'แผนงานพื้นฐาน', 'งบดำเนินงาน', 35920.00, 'คืนเงินงบประมาณรายจ่ายประจำปี พ.ศ. 2566', 0.00, 35920.00),
(5, 2566, 'PRJIMP000221', '2.3 อุปกรณ์ป้องกันและตรวจจับการบุกรุก (Intrusion Prevention System)', 'แผนงานพื้นฐาน', 'งบลงทุน', 1410000.00, 'คืนเงินงบประมาณรายจ่ายประจำปี พ.ศ. 2566', 1401665.70, 8334.30),
(6, 2566, 'PRJIMP000248', '3.2 จ้างที่ปรึกษาศึกษาข้อมูลบริหารจัดการองค์กรและบริการในรูปแบบบูรณาการ และจัดทำนโยบายคุ้มครองข้อมูลส่วนบุคคลสำหรับศูนย์ข้อมูลหลักและศูนย์ข้อมูลสำรอง', 'แผนงานพื้นฐาน', 'งบรายจ่ายอื่น', 1363000.00, 'คืนเงินงบประมาณรายจ่ายประจำปี พ.ศ. 2566', 1261014.77, 101985.23),
(7, 2566, 'PRJIMP000224', '2.2 พัฒนาระบบข้อมูลสถิติการค้าระหว่างประเทศของไทย', 'แผนงานยุทธศาสตร์ฯ', 'งบลงทุน', 240400.00, 'คืนเงินงบประมาณรายจ่ายประจำปี พ.ศ. 2566', 215525.26, 24874.74),
(8, 2566, 'PRJIMP000229', '2.5 พัฒนาระบบบริหารกิจกรรมและฐานข้อมูล Big Data ผู้รับบริการกระทรวงพาณิชย์', 'แผนงานยุทธศาสตร์ฯ', 'งบลงทุน', 281900.00, 'คืนเงินงบประมาณรายจ่ายประจำปี พ.ศ. 2566 (เป็นงบผูกพัน ไม่สามารถนำมาใช้ได้)', 0.00, 281900.00);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_code` varchar(50) NOT NULL,
  `role_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_code`, `role_name`, `description`, `created_at`) VALUES
(1, 'admin', 'ผู้ดูแลระบบ', 'จัดการระบบและข้อมูลทั้งหมด', '2026-11-18 04:31:32'),
(2, 'executive', 'ผู้บริหาร', 'ตรวจสอบและติดตามโครงการและงบประมาณ', '2026-11-18 04:31:32'),
(3, 'finance', 'ฝ่ายการเงิน', 'จัดการงบประมาณและข้อมูลการเบิกจ่าย', '2026-11-18 04:31:32'),
(4, 'respgroup', 'กลุ่มผู้รับผิดชอบโครงการ', 'จัดการโครงการที่รับผิดชอบ', '2026-11-18 04:31:32'),
(5, 'committee', 'คณะกรรมการ', 'ตรวจสอบและพิจารณาโครงการ', '2026-11-18 04:31:32'),
(6, 'procurement', 'ฝ่ายพัสดุ', 'จัดการงานจัดซื้อจัดจ้างและสัญญา', '2026-11-18 04:31:32'),
(7, 'user', 'ผู้ใช้งานทั่วไป', 'เข้าถึง Dashboard', '2026-11-18 04:31:32');

-- --------------------------------------------------------

--
-- Table structure for table `status_projects`
--

CREATE TABLE `status_projects` (
  `status_id` varchar(50) NOT NULL COMMENT 'รหัสสถานะโครงการ',
  `project_status` varchar(100) NOT NULL COMMENT 'ชื่อสถานะ (เช่น ตั้งงบ, อยู่ระหว่างประกวดราคา, ดำเนินการ, สิ้นสุด)',
  `status_outcome` varchar(255) DEFAULT NULL COMMENT 'ผลตามสถานะโครงการ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางสถานะโครงการ';

--
-- Dumping data for table `status_projects`
--

INSERT INTO `status_projects` (`status_id`, `project_status`, `status_outcome`) VALUES
('STP2569001', 'ขออนุมัติหลักการ', 'อยู่ระหว่างการเบิกจ่ายงวดที่ 1'),
('STP2569002', 'ขออนุมัติดำเนินการ', 'อยู่ระหว่างการเบิกจ่ายงวดที่ 2'),
('STP2569003', 'แต่งตั้งคณะกรรมการร่าง TOR', 'อยู่ระหว่างการเบิกจ่ายงวดที่ 3'),
('STP2569004', 'ขอความเห็นชอบ TOR', NULL),
('STP2569005', 'เผยแพร่ TOR เพื่อประชาพิจารณ์', NULL),
('STP2569006', 'ขออนุมัติจ้าง/ซื้อ', NULL),
('STP2569007', 'แต่งตั้งคณะกรรมการพิจารณาผล+ตรวจรับ', NULL),
('STP2569008', 'ประกาศประกวดราคาฯ', NULL),
('STP2569009', 'ยื่นข้อเสนอ', NULL),
('STP2569010', 'รายงานผลการพิจารณาฯ', NULL),
('STP2569011', 'รายงานขอจ้าง/ซื้อ', NULL),
('STP2569012', 'ประกาศผู้ชนะราคา', NULL),
('STP2569013', 'รอลงนามสัญญา', NULL),
('STP2569014', 'ลงนามสัญญา', NULL),
('STP2569015', 'ดำเนินการและเบิกจ่าย', NULL),
('STP2569016', 'จบโครงการ', NULL),
('STP2569017', 'โอนให้หน่วยงานดำเนินการเอง', NULL),
('STP2569018', 'อุทธรณ์', NULL),
('STP2569019', '*** ให้ กบค ดำเนินการต่อไป ***', NULL),
('STP2569020', 'อยู่ระหว่างรับประกันผลงาน', NULL),
('STP2569021', '-', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `role_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`, `role_id`) VALUES
(1, 'user', 'user@gmail.com', '$2y$12$NxVuSAtxbjq0U70XrTS2ZOLA3jPPHayFfH1BLCFhPXKdwV2Tr.ES.', '2026-11-18 04:32:58', 7),
(2, 'admin', 'admin@gmail.com', '$2y$12$sVUYwh1POFOU/eMb2zVQleN5eYYvM6IZZ./nOKk7Juuq0dDIzN7p.', '2026-11-18 04:35:38', 1),
(3, 'executive', 'executive@gmail.com', '$2y$12$0a4czLy/XM/Cj0V282SbNetzGSV/PBWvJpBFgWRnBNos8MloZoyFC', '2026-11-18 04:36:34', 2),
(4, 'finance', 'finance@gmail.com', '$2y$12$2xZjk7Nr4nUqbKKXYahzMO9K7C8bduBhQjETgaC296IHTh0W.Otam', '2026-11-18 04:45:56', 3),
(5, 'respgroup', 'respgroup@gmail.com', '$2y$12$6JjGjDNbnUJW0xuf7Za5Ge/A93HtD.8qGmWAOdu1OTy7KuP0IEOg.', '2026-11-18 04:46:18', 4),
(6, 'committee', 'committee@gmail.com', '$2y$12$2Y6BD.ukAsK9PflQcBtk0u6R4IJWyVw4.5bFjNbNGwqM4YGUMMVyW', '2026-11-18 04:46:37', 5),
(7, 'procurement', 'procurement@gmail.com', '$2y$12$70UGJ.MU9s7BM5afgbFtReTqTahVpQQzwyDvIBRtkNrOzI8PNy.KO', '2026-11-18 04:46:57', 6),
(9, 'test1', 'test1@gmail.com', '$2y$12$7GYd5xQc2kl08FIoIJwObuUdChl0xBkExy3Y3h.CrbleVf1L/dgHy', '2026-11-18 07:45:20', 7),
(10, 'test2', 'test2@gmail.com', '$2y$12$I3yenHlRe9Tmxt9gxgKrPOCujeUO9r8kddgwyjPMajJFXvLoiq3/K', '2026-11-20 08:44:12', 7),
(11, 'test3', 'test3@gmail.com', '$2y$12$OBKcgHZE3vhMLiNoJl4dYeaibHPDmpEkQkh0oPLke30U6vxHfcq3.', '2026-11-20 08:45:22', 7),
(12, 'test4', 'test4@gmail.com', '$2y$12$r8jWYY7gFhSxVuX2s/4kaOIEbvzwJq2Q062SCnJnjAHB23t7XuQoO', '2026-11-20 08:46:02', 7),
(13, 'test6', 'test6@gmail.com', '$2y$12$OQbrEIC5P4nCFgsegQfeU.VSa8q0sYeNgX5So5bXVBMJE95SDO6ZO', '2026-11-20 08:47:52', 7),
(14, 'test7', 'test7@gmail.com', '$2y$12$2VPs9dprbjHWL7CwLhPlAee/u18GwlIYVuw5i/3iHHGcAqp8cLF5K', '2026-11-20 08:48:25', 7),
(15, 'test8', 'test8@gmail.com', '$2y$12$WU6ZQMef8EX3GV/R0rKU1OLtQELz2ir6kuPiYa7mWyiPoH.CjPtd2', '2026-11-20 08:48:46', 7);

-- --------------------------------------------------------

--
-- Table structure for table `work_plans`
--

CREATE TABLE `work_plans` (
  `plan_id` varchar(50) NOT NULL COMMENT 'รหัสแผนงาน',
  `plan_name` varchar(255) NOT NULL COMMENT 'ชื่อแผนงาน'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางแผนงาน';

--
-- Dumping data for table `work_plans`
--

INSERT INTO `work_plans` (`plan_id`, `plan_name`) VALUES
('PNW2569001', 'แผนงานพื้นฐาน'),
('PNW2569002', 'แผนงานยุทธศาสตร์ฯ'),
('PNW2569003', 'แผนบูรณาการ');

-- --------------------------------------------------------

--
-- Table structure for table `yearly_disbursements`
--

CREATE TABLE `yearly_disbursements` (
  `disbursement_id` int(11) NOT NULL,
  `contract_no` varchar(100) NOT NULL COMMENT 'เลขที่สัญญา',
  `project_id` varchar(50) NOT NULL COMMENT 'รหัสโครงการ',
  `payout_year` int(11) NOT NULL COMMENT 'ปีงบประมาณที่เบิกจ่าย',
  `annual_expense_round` varchar(50) DEFAULT NULL COMMENT 'รอบรายจ่ายงบประจำปี',
  `period_no` int(11) NOT NULL COMMENT 'งวดที่',
  `month` varchar(20) DEFAULT NULL COMMENT 'เดือนที่เบิกจ่าย',
  `year` int(11) DEFAULT NULL COMMENT 'ปี พ.ศ./ค.ศ.',
  `quarter_id` int(11) DEFAULT NULL COMMENT 'ไตรมาส',
  `plan_amount` decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'วงเงินตามแผนงวดงาน',
  `actual_amount` decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'วงเงินที่เบิกจ่ายจริงตามผลงาน',
  `yearly_budget` decimal(15,2) DEFAULT NULL COMMENT 'กรอบงบประมาณของปีนั้นๆ',
  `contract_disbursement_date` date DEFAULT NULL COMMENT 'วันที่ต้องส่งมอบ/เบิกจ่ายตามสัญญา',
  `payment_submission_date` date DEFAULT NULL COMMENT 'วันส่งเอกสารขอเบิกเงินจริง',
  `is_on_schedule` enum('PENDING','ON_TRACK','DELAYED') NOT NULL DEFAULT 'PENDING' COMMENT 'เป็นไปตามงวดงานหรือไม่',
  `inspection_status` varchar(50) DEFAULT NULL COMMENT 'สถานะการตรวจรับ (เช่น ผ่านการตรวจรับ, อยู่ระหว่างแก้ไข)',
  `notes` text DEFAULT NULL COMMENT 'หมายเหตุ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางการเบิกจ่ายเงินแต่ละงวดงาน/แต่ละปี';

--
-- Dumping data for table `yearly_disbursements`
--

INSERT INTO `yearly_disbursements` (`disbursement_id`, `contract_no`, `project_id`, `payout_year`, `annual_expense_round`, `period_no`, `month`, `year`, `quarter_id`, `plan_amount`, `actual_amount`, `yearly_budget`, `contract_disbursement_date`, `payment_submission_date`, `is_on_schedule`, `inspection_status`, `notes`) VALUES
(14, '18/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000192', 2569, 'รอบที่ 1', 1, 'พฤศจิกายน', 2568, 1, 123900.00, 123900.00, 1490000.00, '2025-11-07', '2025-11-11', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(15, '18/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000192', 2569, 'รอบที่ 1', 2, 'ธันวาคม', 2568, 1, 123900.00, 123900.00, 1490000.00, '2025-12-08', '2025-12-08', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(16, '18/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000192', 2569, 'รอบที่ 1', 3, 'มกราคม', 2569, 2, 123900.00, 123900.00, 1490000.00, '2026-01-08', '2026-01-13', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(17, '18/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000192', 2569, 'รอบที่ 1', 4, 'กุมภาพันธ์', 2569, 2, 123900.00, 123900.00, 1490000.00, '2026-02-06', '2026-02-05', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(18, '18/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000192', 2569, 'รอบที่ 1', 5, 'มีนาคม', 2569, 2, 123900.00, 123900.00, 1490000.00, '2026-03-06', '2026-03-06', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(19, '18/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000192', 2569, 'รอบที่ 1', 6, 'เมษายน', 2569, 3, 123900.00, 123900.00, 1490000.00, '2026-04-07', '2026-04-10', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(20, '18/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000192', 2569, 'รอบที่ 1', 7, 'พฤษภาคม', 2569, 3, 123900.00, 123900.00, 1490000.00, '2026-05-07', '2026-05-08', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(21, '18/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000192', 2569, 'รอบที่ 1', 8, 'มิถุนายน', 2569, 3, 123900.00, 123900.00, 1490000.00, '2026-06-05', '2026-06-08', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(22, '18/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000192', 2569, 'รอบที่ 1', 9, 'กรกฎาคม', 2569, 4, 123900.00, 123900.00, 1490000.00, '2026-07-07', '2026-07-07', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(23, '18/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000192', 2569, 'รอบที่ 1', 10, 'สิงหาคม', 2569, 4, 123900.00, 123900.00, 1490000.00, '2026-08-07', '2026-08-06', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(24, '18/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000192', 2569, 'รอบที่ 1', 11, 'กันยายน', 2569, 4, 123900.00, 123900.00, 1490000.00, '2026-09-07', '2026-09-08', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(25, '18/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000192', 2569, 'รอบที่ 1', 12, 'ตุลาคม', 2569, NULL, 123900.00, 123900.00, 1490000.00, '2026-10-07', '2026-10-05', 'PENDING', 'ผ่านการตรวจรับ', 'ตัดงบประมาณเบิกจ่ายที่ 30 กันยายน 2569'),
(26, '8/2569\r\n ลว. 17 ต.ค. 68', 'PRJIMP000194', 2569, 'รอบที่ 1', 1, 'มกราคม', 2569, 2, 797500.00, 797500.00, 3210000.00, '2026-01-09', '2026-01-16', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(27, '8/2569\r\n ลว. 17 ต.ค. 68', 'PRJIMP000194', 2569, 'รอบที่ 1', 2, 'เมษายน', 2569, 3, 797500.00, 797500.00, 3210000.00, '2026-04-07', '2026-04-17', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(28, '8/2569\r\n ลว. 17 ต.ค. 68', 'PRJIMP000194', 2569, 'รอบที่ 1', 3, 'กรกฎาคม', 2569, 4, 797500.00, 797500.00, 3210000.00, '2026-07-07', '2026-07-06', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(29, '8/2569\r\n ลว. 17 ต.ค. 68', 'PRJIMP000194', 2569, 'รอบที่ 1', 4, 'ตุลาคม', 2569, NULL, 797500.00, 797500.00, 3210000.00, '2026-10-07', '2026-10-07', 'PENDING', 'ผ่านการตรวจรับ', 'ตัดงบประมาณเบิกจ่ายที่ 30 กันยายน 2569'),
(30, '17/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000195', 2569, 'รอบที่ 1', 1, 'พฤศจิกายน', 2568, 1, 74000.00, 74000.00, 900000.00, '2025-11-07', '2025-11-11', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(31, '17/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000195', 2569, 'รอบที่ 1', 2, 'ธันวาคม', 2568, 1, 74000.00, 74000.00, 900000.00, '2025-12-08', '2025-12-11', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(32, '17/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000195', 2569, 'รอบที่ 1', 3, 'มกราคม', 2569, 2, 74000.00, 74000.00, 900000.00, '2026-01-09', '2026-01-13', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(33, '17/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000195', 2569, 'รอบที่ 1', 4, 'กุมภาพันธ์', 2569, 2, 74000.00, 74000.00, 900000.00, '2026-02-06', '2026-02-04', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(34, '17/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000195', 2569, 'รอบที่ 1', 5, 'มีนาคม', 2569, 2, 74000.00, 74000.00, 900000.00, '2026-03-09', '2026-03-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(35, '17/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000195', 2569, 'รอบที่ 1', 6, 'เมษายน', 2569, 3, 74000.00, 74000.00, 900000.00, '2026-04-07', '2026-04-08', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(36, '17/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000195', 2569, 'รอบที่ 1', 7, 'พฤษภาคม', 2569, 3, 74000.00, 74000.00, 900000.00, '2026-05-07', '2026-05-07', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(37, '17/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000195', 2569, 'รอบที่ 1', 8, 'มิถุนายน', 2569, 3, 74000.00, 74000.00, 900000.00, '2026-06-05', '2026-06-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(38, '17/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000195', 2569, 'รอบที่ 1', 9, 'กรกฎาคม', 2569, 4, 74000.00, 74000.00, 900000.00, '2026-07-07', '2026-07-06', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(39, '17/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000195', 2569, 'รอบที่ 1', 10, 'สิงหาคม', 2569, 4, 74000.00, 74000.00, 900000.00, '2026-08-07', '2026-08-05', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(40, '17/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000195', 2569, 'รอบที่ 1', 11, 'กันยายน', 2569, 4, 74000.00, 74000.00, 900000.00, '2026-09-07', '2026-09-04', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(41, '17/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000195', 2569, 'รอบที่ 1', 12, 'ตุลาคม', 2569, NULL, 74000.00, 74000.00, 900000.00, '2026-10-07', '2026-10-06', 'PENDING', 'ผ่านการตรวจรับ', 'ตัดงบประมาณเบิกจ่ายที่ 30 กันยายน 2569'),
(42, '27/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000196', 2569, 'รอบที่ 1', 1, 'กุมภาพันธ์', 2569, 2, 53700.00, 53700.00, 179000.00, '2026-02-06', '2026-02-06', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(43, '27/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000196', 2569, 'รอบที่ 1', 2, 'มิถุนายน', 2569, 3, 53700.00, 53700.00, 179000.00, '2026-06-05', '2026-06-11', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(44, '27/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000196', 2569, 'รอบที่ 1', 3, 'กันยายน', 2569, 4, 71600.00, 71600.00, 179000.00, '2026-10-07', '2026-10-06', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(45, '29/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000197', 2569, 'รอบที่ 1', 1, 'มกราคม', 2569, 2, 68750.00, 68750.00, 275000.00, '2026-01-09', '2026-01-14', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(46, '29/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000197', 2569, 'รอบที่ 1', 2, 'เมษายน', 2569, 3, 68750.00, 68750.00, 275000.00, '2026-04-07', '2026-04-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(47, '29/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000197', 2569, 'รอบที่ 1', 3, 'กรกฎาคม', 2569, 4, 68750.00, 68750.00, 275000.00, '2026-07-07', '2026-07-07', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(48, '29/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000197', 2569, 'รอบที่ 1', 4, 'ตุลาคม', 2569, NULL, 68750.00, 68750.00, 275000.00, '2026-10-07', '2026-10-09', 'PENDING', 'ผ่านการตรวจรับ', 'ตัดงบประมาณเบิกจ่ายที่ 30 กันยายน 2569'),
(49, '3/2569\r\nลว. 8 ม.ค. 69', 'PRJIMP000232', 2569, 'รอบที่ 1', 1, 'มีนาคม', 2569, 2, 9678150.00, 9678150.00, 10796300.00, '2026-03-09', '2026-03-24', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(50, '3/2569\r\nลว. 8 ม.ค. 69', 'PRJIMP000232', 2569, 'รอบที่ 1', 2, 'พฤษภาคม', 2569, 3, 1075350.00, 1075350.00, 10796300.00, '2026-05-08', '2026-05-19', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(51, '2/2569\r\nลว 6 ม.ค. 69', 'PRJIMP000233', 2569, 'รอบที่ 1', 1, 'เมษายน', 2569, 2, 5024600.00, 5024600.00, 7899000.00, '2026-04-06', '2026-04-06', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(52, '2/2569\r\nลว 6 ม.ค. 69', 'PRJIMP000233', 2569, 'รอบที่ 1', 2, 'มิถุนายน', 2569, 3, 2153400.00, 2153400.00, 7899000.00, '2026-06-05', '2026-06-23', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(53, '36/2569\r\nลว. 8 ธ.ค. 68', 'PRJIMP000234', 2569, 'รอบที่ 1', 1, 'มีนาคม', 2569, 2, 390000.00, 390000.00, 1355600.00, '2026-03-08', '2026-03-24', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(54, '36/2569\r\nลว. 8 ธ.ค. 68', 'PRJIMP000234', 2569, 'รอบที่ 1', 2, 'มิถุนายน', 2569, 3, 520000.00, 520000.00, 1355600.00, '2026-06-06', '2026-06-19', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(55, '36/2569\r\nลว. 8 ธ.ค. 68', 'PRJIMP000234', 2569, 'รอบที่ 1', 3, 'สิงหาคม', 2569, 4, 390000.00, 390000.00, 1355600.00, '2026-08-05', '2026-08-13', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(56, '23/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000236', 2569, 'รอบที่ 1', 1, 'มกราคม', 2569, 2, 300000.00, 300000.00, 600000.00, '2026-01-09', '2026-01-07', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(57, '23/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000236', 2569, 'รอบที่ 1', 2, 'เมษายน', 2569, 3, 300000.00, 300000.00, 600000.00, '2026-04-07', '2026-04-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(58, '15/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000237', 2569, 'รอบที่ 1', 1, 'มกราคม', 2569, 2, 330000.00, 330000.00, 1320000.00, '2026-01-09', '2026-01-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(59, '15/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000237', 2569, 'รอบที่ 1', 2, 'เมษายน', 2569, 3, 330000.00, 330000.00, 1320000.00, '2026-04-07', '2026-04-08', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(60, '15/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000237', 2569, 'รอบที่ 1', 3, 'กรกฎาคม', 2569, 4, 330000.00, 330000.00, 1320000.00, '2026-07-07', '2026-08-03', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(61, '15/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000237', 2569, 'รอบที่ 1', 4, 'ตุลาคม', 2569, NULL, 330000.00, 330000.00, 1320000.00, '2026-10-07', '2026-10-06', 'PENDING', 'ผ่านการตรวจรับ', 'ตัดงบประมาณเบิกจ่ายที่ 30 กันยายน 2569'),
(62, '14/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000238', 2569, 'รอบที่ 1', 1, 'มกราคม', 2569, 2, 450000.00, 450000.00, 1800000.00, '2026-01-09', '2026-01-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(63, '14/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000238', 2569, 'รอบที่ 1', 2, 'เมษายน', 2569, 3, 450000.00, 450000.00, 1800000.00, '2026-04-07', '2026-04-08', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(64, '14/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000238', 2569, 'รอบที่ 1', 3, 'กรกฎาคม', 2569, 4, 450000.00, 450000.00, 1800000.00, '2026-07-07', '2026-07-07', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(65, '14/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000238', 2569, 'รอบที่ 1', 4, 'ตุลาคม', 2569, NULL, 450000.00, 450000.00, 1800000.00, '2026-10-07', '2026-10-06', 'PENDING', 'ผ่านการตรวจรับ', 'ตัดงบประมาณเบิกจ่ายที่ 30 กันยายน 2569'),
(66, '16/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000239', 2569, 'รอบที่ 1', 1, 'มกราคม', 2569, 2, 202500.00, 202500.00, 810000.00, '2026-01-09', '2026-01-08', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(67, '16/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000239', 2569, 'รอบที่ 1', 2, 'เมษายน', 2569, 3, 202500.00, 202500.00, 810000.00, '2026-04-07', '2026-04-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(68, '16/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000239', 2569, 'รอบที่ 1', 3, 'กรกฎาคม', 2569, 4, 202500.00, 202500.00, 810000.00, '2026-07-07', '2026-07-10', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(69, '16/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000239', 2569, 'รอบที่ 1', 4, 'ตุลาคม', 2569, NULL, 202500.00, 202500.00, 810000.00, '2026-10-07', '2026-10-05', 'PENDING', 'ผ่านการตรวจรับ', 'ตัดงบประมาณเบิกจ่ายที่ 30 กันยายน 2569'),
(70, '28/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000240', 2569, 'รอบที่ 1', 1, 'มกราคม', 2569, 2, 242750.00, 242750.00, 971000.00, '2026-01-09', '2026-01-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(71, '28/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000240', 2569, 'รอบที่ 1', 2, 'เมษายน', 2569, 3, 242750.00, 242750.00, 971000.00, '2026-04-07', '2026-04-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(72, '28/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000240', 2569, 'รอบที่ 1', 3, 'กรกฎาคม', 2569, 4, 242750.00, 242750.00, 971000.00, '2026-07-07', '2026-07-07', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(73, '28/2569\r\n ลว. 22 ต.ค. 68', 'PRJIMP000240', 2569, 'รอบที่ 1', 4, 'ตุลาคม', 2569, NULL, 242750.00, 242750.00, 971000.00, '2026-10-07', '2026-10-09', 'PENDING', 'ผ่านการตรวจรับ', 'ตัดงบประมาณเบิกจ่ายที่ 30 กันยายน 2569'),
(74, '13/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000241', 2569, 'รอบที่ 1', 1, 'มกราคม', 2569, 2, 266250.00, 266250.00, 1065000.00, '2026-01-09', '2026-01-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(75, '13/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000241', 2569, 'รอบที่ 1', 2, 'เมษายน', 2569, 3, 266250.00, 266250.00, 1065000.00, '2026-04-07', '2026-04-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(76, '13/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000241', 2569, 'รอบที่ 1', 3, 'กรกฎาคม', 2569, 4, 266250.00, 266250.00, 1065000.00, '2026-07-07', '0000-00-00', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(77, '13/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000241', 2569, 'รอบที่ 1', 4, 'ตุลาคม', 2569, NULL, 266250.00, 266250.00, 1065000.00, '2026-10-07', '2026-10-06', 'PENDING', 'ผ่านการตรวจรับ', 'ตัดงบประมาณเบิกจ่ายที่ 30 กันยายน 2569'),
(78, '38/2569\r\nลว. 26 ธ.ค. 68', 'PRJIMP000242', 2569, 'รอบที่ 1', 1, 'เมษายน', 2569, 3, 537500.00, 537500.00, 1612500.00, '2026-04-08', '2026-04-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(79, '38/2569\r\nลว. 26 ธ.ค. 68', 'PRJIMP000242', 2569, 'รอบที่ 1', 2, 'กรกฎาคม', 2569, 4, 537500.00, 537500.00, 1612500.00, '2026-07-07', '2026-07-08', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(80, '38/2569\r\nลว. 26 ธ.ค. 68', 'PRJIMP000242', 2569, 'รอบที่ 1', 3, 'ตุลาคม', 2569, NULL, 537500.00, 537500.00, 1612500.00, '2026-10-07', '2026-10-07', 'PENDING', 'ผ่านการตรวจรับ', 'ตัดงบประมาณเบิกจ่ายที่ 30 กันยายน 2569'),
(81, '21/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000250', 2569, 'รอบที่ 1', 1, 'มกราคม', 2569, 2, 56175.00, 56175.00, 224700.00, '2026-01-09', '2026-01-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(82, '21/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000250', 2569, 'รอบที่ 1', 2, 'เมษายน', 2569, 3, 56175.00, 56175.00, 224700.00, '2026-04-07', '2026-04-08', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(83, '21/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000250', 2569, 'รอบที่ 1', 3, 'กรกฎาคม', 2569, 4, 56175.00, 56175.00, 224700.00, '2026-07-07', '2026-07-08', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(84, '21/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000250', 2569, 'รอบที่ 1', 4, 'ตุลาคม', 2569, NULL, 56175.00, 56175.00, 224700.00, '2026-10-07', '2026-10-06', 'PENDING', 'ผ่านการตรวจรับ', 'ตัดงบประมาณเบิกจ่ายที่ 30 กันยายน 2569'),
(85, '26/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000251', 2569, 'รอบที่ 1', 1, 'มกราคม', 2569, 2, 27287.50, 27287.50, 109150.00, '2026-01-09', '2026-01-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(86, '26/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000251', 2569, 'รอบที่ 1', 2, 'พฤษภาคม', 2569, 2, 27287.50, 27287.50, 109150.00, '2026-05-07', '2026-04-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(87, '26/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000251', 2569, 'รอบที่ 1', 3, 'กรกฎาคม', 2569, 3, 27287.50, 27287.50, 109150.00, '2026-07-07', '2026-07-07', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(88, '26/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000251', 2569, 'รอบที่ 1', 4, 'ตุลาคม', 2569, NULL, 27287.50, 27287.50, 109150.00, '2026-10-07', '2026-10-09', 'PENDING', 'ผ่านการตรวจรับ', 'ตัดงบประมาณเบิกจ่ายที่ 30 กันยายน 2569'),
(89, '22/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000252', 2569, 'รอบที่ 1', 1, 'กุมภาพันธ์', 2569, 2, 16050.00, 16050.00, 48150.00, '2026-02-06', '2026-02-06', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(90, '22/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000252', 2569, 'รอบที่ 1', 2, 'มิถุนายน', 2569, 3, 16050.00, 16050.00, 48150.00, '2026-06-05', '2026-06-08', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(91, '22/2569\r\n ลว. 21 ต.ค. 68', 'PRJIMP000252', 2569, 'รอบที่ 1', 3, 'ตุลาคม', 2569, NULL, 16050.00, 16050.00, 48150.00, '2026-10-07', '2026-10-09', 'PENDING', 'ผ่านการตรวจรับ', 'ตัดงบประมาณเบิกจ่ายที่ 30 กันยายน 2569'),
(92, '40/2569\r\nลว. 28 ม.ค. 69', 'PRJIMP000253', 2569, 'รอบที่ 1', 1, 'กุมภาพันธ์', 2569, 2, 2083500.00, 2083500.00, 8150000.00, '2026-04-28', '2026-05-06', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(93, '40/2569\r\nลว. 28 ม.ค. 69', 'PRJIMP000253', 2569, 'รอบที่ 1', 2, 'สิงหาคม', 2569, 4, 2778000.00, 2778000.00, 8150000.00, '2026-08-26', '2026-09-10', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(94, '40/2569\r\nลว. 28 ม.ค. 69', 'PRJIMP000253', 2569, 'รอบที่ 1', 3, 'กันยายน', 2569, 4, 2083500.00, 2083500.00, 8150000.00, '2026-09-25', '2026-10-05', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(95, '37/2569\r\nลว. 22 ธ.ค. 68', 'PRJIMP000254', 2569, 'รอบที่ 1', 1, 'กุมภาพันธ์', 2569, 2, 1740000.00, 1740000.00, 5900000.00, '2026-02-20', '2026-03-09', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(96, '37/2569\r\nลว. 22 ธ.ค. 68', 'PRJIMP000254', 2569, 'รอบที่ 1', 2, 'สิงหาคม', 2569, 4, 2900000.00, 2900000.00, 5900000.00, '2026-08-19', '2026-08-25', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(97, '37/2569\r\nลว. 22 ธ.ค. 68', 'PRJIMP000254', 2569, 'รอบที่ 1', 3, 'กันยายน', 2569, 4, 1160000.00, 1160000.00, 5900000.00, '2026-09-18', '2026-09-25', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(98, '41/2569\r\nลว. 28 ม.ค. 69', 'PRJIMP000255', 2569, 'รอบที่ 1', 1, 'มีนาคม', 2569, 2, 825000.00, 825000.00, 5000000.00, '2026-03-29', '2026-04-01', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(99, '41/2569\r\nลว. 28 ม.ค. 69', 'PRJIMP000255', 2569, 'รอบที่ 1', 2, 'กรกฎาคม', 2569, 4, 2062500.00, 2062500.00, 5000000.00, '2026-07-27', '2026-08-07', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(100, '41/2569\r\nลว. 28 ม.ค. 69', 'PRJIMP000255', 2569, 'รอบที่ 1', 3, 'สิงหาคม', 2569, 4, 1237500.00, 1237500.00, 5000000.00, '2026-08-26', '2026-09-03', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(101, '4/2569\r\nลว 18 ธ.ค. 68', 'PRJIMP000257', 2569, 'รอบที่ 1', 1, 'มกราคม', 2569, 2, 4809500.00, 4785000.00, 4809500.00, '2026-01-16', '2026-01-26', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(102, '5/2569\r\nลว 22 ธ.ค. 68', 'PRJIMP000258', 2569, NULL, 1, NULL, 2569, 2, 1277400.00, 870829.00, 1277400.00, '2026-02-20', '2026-02-24', 'PENDING', 'ผ่านการตรวจรับ', NULL),
(105, '13/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000241', 2569, '2', 2, '2', 100, 1, 100.00, 100.00, 100.00, '2026-11-27', NULL, 'PENDING', 'อยู่ระหว่างการตรวจรับ', NULL),
(106, '13/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000241', 2569, '4', 4, '1', 100, 1, 1000.00, 1000.00, 10000.00, '2026-11-18', NULL, 'DELAYED', 'อยู่ระหว่างการแก้ไข', NULL),
(107, '13/2569\r\n ลว. 20 ต.ค. 68', 'PRJIMP000241', 202002, '202002', 202002, '12', 202002, 2, 202002.00, 202002.00, 202002.00, '2026-11-21', '2026-11-21', 'ON_TRACK', 'อยู่ระหว่างการตรวจรับ', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `budget_types`
--
ALTER TABLE `budget_types`
  ADD PRIMARY KEY (`budget_type`);

--
-- Indexes for table `committee_positions`
--
ALTER TABLE `committee_positions`
  ADD PRIMARY KEY (`committee_id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`company_id`);

--
-- Indexes for table `contracts`
--
ALTER TABLE `contracts`
  ADD PRIMARY KEY (`contract_no`),
  ADD KEY `idx_contract_project` (`project_id`),
  ADD KEY `fk_contract_company` (`company_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employees_id`),
  ADD KEY `fk_emp_resp_group` (`resp_group_id`);

--
-- Indexes for table `group_project`
--
ALTER TABLE `group_project`
  ADD PRIMARY KEY (`project_group_id`);

--
-- Indexes for table `imple_methods`
--
ALTER TABLE `imple_methods`
  ADD PRIMARY KEY (`imple_method_id`);

--
-- Indexes for table `procurement_plans`
--
ALTER TABLE `procurement_plans`
  ADD PRIMARY KEY (`procurement_id`),
  ADD UNIQUE KEY `uq_procurement_project` (`project_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`project_id`),
  ADD KEY `idx_project_fiscal_year` (`fiscal_year`),
  ADD KEY `fk_prj_group` (`project_group_id`),
  ADD KEY `fk_prj_plan` (`plan_id`),
  ADD KEY `fk_prj_budget_type` (`budget_type`),
  ADD KEY `fk_prj_resp_group` (`resp_group_id`),
  ADD KEY `fk_prj_method` (`imple_method_id`),
  ADD KEY `fk_prj_status` (`status_id`);

--
-- Indexes for table `project_committees`
--
ALTER TABLE `project_committees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_committee_lookup` (`project_id`,`committee_type`),
  ADD KEY `fk_com_employee` (`employee_id`),
  ADD KEY `fk_com_position` (`committee_id`);

--
-- Indexes for table `quarters`
--
ALTER TABLE `quarters`
  ADD PRIMARY KEY (`quarter_id`);

--
-- Indexes for table `residual_budgets`
--
ALTER TABLE `residual_budgets`
  ADD PRIMARY KEY (`residual_id`),
  ADD KEY `fk_res_project` (`project_id`);

--
-- Indexes for table `resp_groups`
--
ALTER TABLE `resp_groups`
  ADD PRIMARY KEY (`resp_group_id`);

--
-- Indexes for table `returned_budgets`
--
ALTER TABLE `returned_budgets`
  ADD PRIMARY KEY (`return_id`),
  ADD KEY `fk_ret_project` (`project_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `role_code` (`role_code`);

--
-- Indexes for table `status_projects`
--
ALTER TABLE `status_projects`
  ADD PRIMARY KEY (`status_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_users_roles` (`role_id`);

--
-- Indexes for table `work_plans`
--
ALTER TABLE `work_plans`
  ADD PRIMARY KEY (`plan_id`);

--
-- Indexes for table `yearly_disbursements`
--
ALTER TABLE `yearly_disbursements`
  ADD PRIMARY KEY (`disbursement_id`),
  ADD KEY `idx_disbursement_period` (`contract_no`,`period_no`),
  ADD KEY `fk_disb_project` (`project_id`),
  ADD KEY `fk_disb_quarter` (`quarter_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `procurement_plans`
--
ALTER TABLE `procurement_plans`
  MODIFY `procurement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `project_committees`
--
ALTER TABLE `project_committees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=897;

--
-- AUTO_INCREMENT for table `residual_budgets`
--
ALTER TABLE `residual_budgets`
  MODIFY `residual_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `returned_budgets`
--
ALTER TABLE `returned_budgets`
  MODIFY `return_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `yearly_disbursements`
--
ALTER TABLE `yearly_disbursements`
  MODIFY `disbursement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `contracts`
--
ALTER TABLE `contracts`
  ADD CONSTRAINT `fk_contract_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`company_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_contract_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `fk_emp_resp_group` FOREIGN KEY (`resp_group_id`) REFERENCES `resp_groups` (`resp_group_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `procurement_plans`
--
ALTER TABLE `procurement_plans`
  ADD CONSTRAINT `fk_proc_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `fk_prj_budget_type` FOREIGN KEY (`budget_type`) REFERENCES `budget_types` (`budget_type`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_prj_group` FOREIGN KEY (`project_group_id`) REFERENCES `group_project` (`project_group_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_prj_method` FOREIGN KEY (`imple_method_id`) REFERENCES `imple_methods` (`imple_method_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_prj_plan` FOREIGN KEY (`plan_id`) REFERENCES `work_plans` (`plan_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_prj_resp_group` FOREIGN KEY (`resp_group_id`) REFERENCES `resp_groups` (`resp_group_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_prj_status` FOREIGN KEY (`status_id`) REFERENCES `status_projects` (`status_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `project_committees`
--
ALTER TABLE `project_committees`
  ADD CONSTRAINT `fk_com_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employees_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_com_position` FOREIGN KEY (`committee_id`) REFERENCES `committee_positions` (`committee_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_com_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `residual_budgets`
--
ALTER TABLE `residual_budgets`
  ADD CONSTRAINT `fk_res_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON UPDATE CASCADE;

--
-- Constraints for table `returned_budgets`
--
ALTER TABLE `returned_budgets`
  ADD CONSTRAINT `fk_ret_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_roles` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);

--
-- Constraints for table `yearly_disbursements`
--
ALTER TABLE `yearly_disbursements`
  ADD CONSTRAINT `fk_disb_contract` FOREIGN KEY (`contract_no`) REFERENCES `contracts` (`contract_no`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_disb_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_disb_quarter` FOREIGN KEY (`quarter_id`) REFERENCES `quarters` (`quarter_id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
