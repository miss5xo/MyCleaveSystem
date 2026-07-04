-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 25, 2024 at 01:49 AM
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
-- Database: `mycleave`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(15) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `dob` varchar(15) DEFAULT NULL,
  `password` varchar(75) NOT NULL,
  `dp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `gender`, `dob`, `password`, `dp`) VALUES
(12, 'admin', 'admin@gmail.com', 'Male', '1998-02-02', 'admin', '673d2ac0def0d7.51617758rocket.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `id` int(15) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `dob` varchar(255) DEFAULT NULL,
  `password` varchar(75) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `guardian_name` varchar(255) NOT NULL,
  `guardian_phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `dp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`id`, `name`, `email`, `gender`, `dob`, `password`, `phone`, `guardian_name`, `guardian_phone`, `address`, `dp`) VALUES
(49, 'PUTERI INTAN NUR SALIHA BINTI NAZRI', 'puteri@gmail.com', 'Perempuan', '', '1234', '1234567890', 'NAZRI BIN ABDUL RAZAK', '12345677890', 'TAMAN PERUMAHAN SETIA AWAM, SEMENTA, KLANG, SELANGOR', ''),
(50, 'AHMAD NABIL BIN RAZAK', 'nabil@gmail.com', 'Lelaki', '', '1234', '9876542310', 'RAZAK BIN MOHD SAIFUL SALAM', '09452376541', 'KONDO ALUMINIUM, BANDAR SITI PERMATA, RAWANG, SELANGOR', ''),
(51, 'NOR SHAMIMI NAJIHAH BINTI MOHD HISHAM', 'mimi@gmail.com', 'Perempuan', '', '1234', '1234567890', 'HISHAM BIN MOHAMAD', '0987654321', 'NO 39,JALAN SP 8/22,BANDAR SAUJANA PUTRA,42610,KUALA LANGAT,SELANGOR', ''),
(52, 'NURAISYA ALIA BINTI BURHANUDDIN', 'raisya@gmail.com', 'Perempuan', '', 'abcd', '0193151324', 'BURHANUDDIN BIN MOHAMED', '01237654218', 'D-G-04, PANGSAPURI ANGGERIK, PERSIARAN PRIMA UTAMA, PUCHONG.', ''),
(53, 'AIMAN BIN MOHAMMAD', 'aiman@gmail.com', 'Lelaki', '', '1234', '1234567890', 'MOHAMMAD BIN ABDUL SALEH FATIM', '6789054321', 'TAMAN BATU PERMATA BARU, RAWANG, SELANGOR', ''),
(54, 'AMIR HANAFIAH BIN MOHD ZAKRIMUDDIN', 'han@gmail.com', 'Lelaki', '', '1234', '1234567890', 'ZAKRIMUDDIN BIN MOHD ZIKRI', '0987654321', 'TAMAN PUCHONG PERDANA, TAMAN MAS, 47150, PUCHONG, SELANGOR', ''),
(56, 'SYAKILA AMANI BINTI MOHD FAIRUS', 'groot@gmail.com', 'Perempuan', '', '1234', '1234567890', 'MOHD FAIRUS BIN MOHAMMAD YUSOF', '0165421478', 'NO 4, TAMAN SAUJANA PUTRA, BANDAR SAUJANA, PUCHONG, SELANGOR', '673d41c1ade5c0.99455692rocket2.jpg'),
(58, 'ADAM HARIS BIN MOHAMED', 'adam@gmail.com', 'Lelaki', '', 'adam', '1234567890', 'MOHAMED BIN SAMSUDIN', '0193151320', 'KAMPUNG JAWA,KLANG,SELANGOR', ''),
(59, 'ALMAIZAH BINTI AHMAD', 'almaizah@gmail.com', 'Perempuan', '', '1234', '1234567890', 'MOHD FAIRUS BIN MOHAMMAD YUSOF', '0165421478', 'NO 4, TAMAN SAUJANA PUTRA, BANDAR SAUJANA, PUCHONG, SELANGOR', ''),
(60, 'MOHD SYAMIL AFIFI BIN MOHD FAIRUS', 'syamil@gmail.com', 'Lelaki', '', '123', '0178913456', 'MOHD FAIRUS BIN MOHAMMAD YUSOF', '34560098765', 'TAMAN SENTOSA,41200,KLANG,SELANGOR', ''),
(62, 'IMAN AFIFAH BINTI AZRULKHAKIM', 'iman@gmail.com', 'Perempuan', '', '1234', '0123456789', 'AZRULHAKIM BIN AYOB', '0123456789', 'KAPAR,SELANGOR', '');

-- --------------------------------------------------------

--
-- Table structure for table `emp_leave`
--

CREATE TABLE `emp_leave` (
  `id` int(11) NOT NULL,
  `reason` varchar(500) NOT NULL,
  `start_date` varchar(24) NOT NULL,
  `last_date` varchar(20) NOT NULL,
  `email` varchar(30) NOT NULL,
  `status` varchar(20) NOT NULL,
  `uploaded_file` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emp_leave`
--

INSERT INTO `emp_leave` (`id`, `reason`, `start_date`, `last_date`, `email`, `status`, `uploaded_file`) VALUES
(82, 'Emergency', '2024-11-11', '2024-11-12', 'raisya@gmail.com', 'Accepted', ''),
(86, 'demam', '2024-11-12', '2024-11-13', 'mimi@gmail.com', 'Accepted', ''),
(88, 'sakit lutut', '2024-11-16', '2024-11-16', 'mimi@gmail.com', 'Canceled', ''),
(91, 'DEMAM', '2024-11-15', '2024-11-17', 'raisya@gmail.com', 'Accepted', ''),
(92, 'BALIK KAMPUNG', '2024-11-17', '2024-11-23', 'nabil@gmail.com', 'Canceled', ''),
(94, 'demam', '2024-11-13', '2024-11-14', 'groot@gmail.com', 'Canceled', ''),
(95, 'kecemasan', '2024-11-15', '2024-11-16', 'almaizah@gmail.com', 'pending', ''),
(96, 'DEMAM', '2024-11-16', '2024-11-16', 'groot@gmail.com', 'pending', ''),
(97, 'DEMAM', '2024-11-19', '2024-11-20', 'umie@gmail.com', 'pending', ''),
(98, 'DEMAM', '2024-11-21', '2024-11-21', 'adam@gmail.com', 'pending', ''),
(99, 'DEMAM', '2024-11-24', '2024-11-24', 'almaizah@gmail.com', 'pending', ''),
(100, 'DEMAM', '2024-11-17', '2024-11-17', 'groot@gmail.com', 'Canceled', ''),
(101, 'BATUK', '2024-11-19', '2024-11-19', 'groot@gmail.com', 'pending', ''),
(107, 'SELSEMA', '2024-11-20', '2024-11-20', 'groot@gmail.com', 'pending', ''),
(108, 'DEMAM', '2024-11-26', '2024-11-26', 'raisya@gmail.com', 'Accepted', '');

-- --------------------------------------------------------

--
-- Table structure for table `leave_history`
--

CREATE TABLE `leave_history` (
  `leave_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `employee_name` varchar(255) NOT NULL,
  `leave_type` varchar(50) NOT NULL,
  `leave_start` date NOT NULL,
  `leave_end` date NOT NULL,
  `leave_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `leave_history`
--

INSERT INTO `leave_history` (`leave_id`, `employee_id`, `employee_name`, `leave_type`, `leave_start`, `leave_end`, `leave_status`) VALUES
(77, 30, 'SYAKILA AMANI BINTI MOHD FAIRUS', 'Vacation', '2024-11-10', '2024-11-11', 'Accepted'),
(82, 31, 'NURAISYA ALIA BINTI BURHANUDDIN', 'Emergency', '2024-11-11', '2024-11-12', 'Accepted'),
(86, 32, 'NOR SHAMIMI NAJIHAH BINTI MOHD HISHAM', 'demam', '2024-11-12', '2024-11-13', 'Accepted'),
(87, 32, 'NOR SHAMIMI NAJIHAH BINTI MOHD HISHAM', 'sakit', '2024-11-17', '2024-11-17', 'Canceled'),
(88, 32, 'NOR SHAMIMI NAJIHAH BINTI MOHD HISHAM', 'sakit lutut', '2024-11-16', '2024-11-16', 'Canceled'),
(89, 47, 'NURAISYA ALIA BINTI BURHANUDDIN', 'demam', '2024-11-13', '2024-11-14', 'Accepted'),
(91, 52, 'NURAISYA ALIA BINTI BURHANUDDIN', 'DEMAM', '2024-11-15', '2024-11-17', 'Accepted'),
(92, 50, 'AHMAD NABIL BIN RAZAK', 'BALIK KAMPUNG', '2024-11-17', '2024-11-23', 'Canceled'),
(94, 56, 'SYAKILA AMANI BINTI MOHD FAIRUS', 'demam', '2024-11-13', '2024-11-14', 'Canceled'),
(100, 56, 'SYAKILA AMANI BINTI MOHD FAIRUS', 'DEMAM', '2024-11-17', '2024-11-17', 'Canceled'),
(108, 52, 'NURAISYA ALIA BINTI BURHANUDDIN', 'DEMAM', '2024-11-26', '2024-11-26', 'Accepted');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emp_leave`
--
ALTER TABLE `emp_leave`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_history`
--
ALTER TABLE `leave_history`
  ADD PRIMARY KEY (`leave_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `emp_leave`
--
ALTER TABLE `emp_leave`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `leave_history`
--
ALTER TABLE `leave_history`
  MODIFY `leave_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
