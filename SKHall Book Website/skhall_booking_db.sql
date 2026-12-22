-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2026 at 12:47 AM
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
-- Database: `skhall_booking_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `password`) VALUES
(1, 'Azizul.admin', '1234'),
(2, 'Mastura.admin', '123'),
(3, 'Farah.admin', '123'),
(4, 'Atikah.admin', '123');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `hall_id` int(11) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `decline_reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `paid_amount` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `hall_id`, `start_date`, `end_date`, `total_price`, `status`, `decline_reason`, `created_at`, `paid_amount`) VALUES
(5, 1, 1, '2026-01-14', '2026-01-28', 9750.00, 'Pending', NULL, '2026-01-24 14:20:25', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `halls`
--

CREATE TABLE `halls` (
  `hall_id` int(11) NOT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `hall_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `latitude` decimal(23,20) DEFAULT NULL,
  `longitude` decimal(24,20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `halls`
--

INSERT INTO `halls` (`hall_id`, `vendor_id`, `hall_name`, `description`, `address`, `price_per_day`, `latitude`, `longitude`) VALUES
(1, 1, 'Beemat Ngepek Dendang Hall', NULL, 'W6VW+GP, Kampung Laka, 16450 Ketereh, Kelantan', 650.00, 5.94384023663841350000, 102.24680611927397000000),
(2, 2, 'Grandara Hall', 'GRANDARA HALL\r\nBERTARAF 5 ⭐⭐⭐⭐⭐\r\nWE REALIZED YOUR DREAMS', 'GRANDARA HALL DEPAN SK PENDEK, PT 1047, Lorong Pengkalan Penambang, 15100 Kota Bharu, Kelantan', 800.00, 6.06035424984861800000, 102.22055504082493000000),
(3, 3, 'Tunjong Dirgahayu Event & Hall', 'DSH Tunjong which is located just in front of Mydin Mall Tunjong in Kota Bharu, Kelantan is a multipurpose hall for those who seek something different. Our offerings extend beyond just space; we provide comprehensive catering packages, exquisite bridal setups, vibrant decorations, and more to elevate your corporate gatherings and happenings to the next level', 'Depan Mydin Mall Tunjong, Jalan Kuala Krai, 16010 Kota Bahru, Kelantan', 1000.00, 6.06958200000000000000, 102.23724600000000000000),
(4, 4, 'Dewan AD Banquet & Catering', '', 'LOT 164-A,KAMPUNG SERI SENTOSA,BERIS KUBUR BESAR, 16050, Kelantan', 7600.00, 6.07952813356198100000, 102.34088693692546000000),
(6, 5, 'Sam Sweet Garden', 'The venue is known for its \"garden in a hall\" aesthetic, offering a blend of air-conditioned indoor comfort and scenic outdoor spaces.', 'Sam Sweet Gardens Lot 3858 Lorong Tali Air, Jalan Hospital, Bandar Kota Bharu, 15200 Kota Bharu, Kelantan', 20500.00, 6.12093123418029000000, 102.26823835887537000000),
(7, 1, 'DEWAN BEEMAT NGEPEK 1', '', 'Dewan Beemat Ngepek Lot1108 A Tingkat Bawah Kampung BK Jalan Ketereh Kok Lanas Ketereh, Barat, Kota Bharu, Kelantan', 3000.00, 5.94376780381898600000, 102.24679057168662000000),
(8, 1, 'DEWAN BEEMAT NGEPEK 3', '', 'Lot 1074, Kampung Kemudi, 16300 Bachok, Kelantan', 4500.00, 6.04601730186859000000, 102.39462131715920000000),
(9, 1, 'DEWAN ABE MAT NGEPEK 2', '', 'DEWAN ABE MAT, NGEPEK 2, 15100 Pasir Mas, Kelantan', 4000.00, 6.03467519177389100000, 102.15518398062156000000),
(10, 1, 'DEWAN BEEMAT NGEPEK 5', '', 'K.BHARU, LOT 4000 KAMPUNG BANGGOL PETAI, JALAN K.KRAI, 18500 Machang, Kelantan', 2300.00, 5.79073231970055500000, 102.21559726288478000000);

-- --------------------------------------------------------

--
-- Table structure for table `hall_images`
--

CREATE TABLE `hall_images` (
  `image_id` int(11) NOT NULL,
  `hall_id` int(11) DEFAULT NULL,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hall_images`
--

INSERT INTO `hall_images` (`image_id`, `hall_id`, `image_path`) VALUES
(1, 1, 'https://lh3.googleusercontent.com/gps-cs-s/AG0ilSyeWvvO58F9VYFRWwl5nriM5kalNFnaLAl-FEPUKY-8QE8ycYnwJIydTqtMM4kGk549v6pH27L6AFetm0A0VJgRB-9Q4ICPVF9fYjWIz2Qqz15mOs8TmM8oSGi97qEOOBIx7LH4=s1024-v1'),
(2, 1, 'https://lh3.googleusercontent.com/gps-cs-s/AG0ilSzf9_jAnTFx3IgZjm9Xys6NgP9MoHqREvipp1lMNFX1q3pDwdThinzUqpWtkyAd2_P1EsCmyfZ8nGjdQSSRr3tGRV_D8tBMh3kVQ_alE0jDxWqmGOzTu26WwGD1QIDLdaGKPyi51Q=s1024-v1'),
(3, 1, 'https://lh3.googleusercontent.com/gps-cs-s/AG0ilSyD7MW0exK_ChT3liWzkb6-NSZQChSLRh3_skjZf6ntEuO0XSlSombxw3JJouqrdBRytUmcVd4ZAlkArhMLS1egZxqVT0RPt703qDDlru7Zx-pYu4i_8syVH3CVQIBwPx80G-XBVQ=s1024-v1'),
(4, 1, 'https://lh3.googleusercontent.com/gps-cs-s/AG0ilSxXGAnqUP0SHiDHQMAlx1EybayCVvDNIe4C-xq1AdRulghsnH2OGffLyfUu47in3mozCzzsmBT-c6cKQaURuBNxri6eBdoOG-4SdG0G0yIUp53xmu_whDZlsK8YCkHv4ad5fi-Lpw=s1024-v1'),
(5, 1, 'https://lh3.googleusercontent.com/gps-cs-s/AG0ilSxdos_rUnV_OLWu2hYWE6E92qO87BkhpPcqzl1IZpyaMtieMXSpd5-x0cdE6Uv6SL2XSWHSmusVm9T11xlmWRm2JK3SAYRsPMFShYr-NVeaqEuxzdbFiQSmMvpVvkpGugNJbfna=s448-k-no'),
(6, 1, 'https://lh3.googleusercontent.com/gps-cs-s/AG0ilSx4DotuVDdoI5aZmrMwwS3nmjntA9WUoGwjcgJ5-K1RM67Ys3JIIJxsrYD6DsW3aCLX2kov9CYwzatsA-C4HNHAwuDXcOViuj32k2e_vOoFIo5FTvaseQZm7WfxB2GicJxDWbYq=s523-k-no'),
(7, 2, 'https://lh3.googleusercontent.com/gps-cs-s/AG0ilSwE9LhTO1ZcfI_0n46KSnpMzCJ20LJn4m2MxpaSVzvaXL1OiTwwZXu5mnUUBE2ptoqIMTy2kYZ4_nkSIPiy5aQgfM0D9myEBprH837K4j5mjMJOILKJTUN-GpLcd2CVaMD0Iq_NPawT9AOx=s507-k-no'),
(8, 2, 'https://lh3.googleusercontent.com/gps-cs-s/AG0ilSw1fjLGNClb6uFFTJ1kjHzepgt_1ZxDYFivNw1yNNUflSRyfjSEaYwJ7koeVGjDeQcbwzb8CarC-gJ-Ir4MyR6U3VZGJdhGh-WQuIJ2M1x2XsGBD8YLZYkvcxPTIwXq4EHa8K_B8wYU1i-m=s525-k-no'),
(10, 4, 'https://lh3.googleusercontent.com/geougc-cs/ABOP9pumkdD4jkhO6mWeXdv4hg81Wzi1JZAaYu7HoawQSx3eGTNA4URmFNeT0TpZLACCp5JjTadHuY5vKR-UvkU4Rd7BjwCMSaFblWngDxexHEcAgCQx8BLPxnUDXx5ZT8ovrVVD4wtBdg=w375-h563-p'),
(11, 4, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAwerXdkcM_nILtpvmNU9KVlEc0WwgAvq_r7qXXiSnv6BrvJHP8PgwaUqBivF14C0WOjgmenYdo3HnHRiDysPx4M3ThFu9-e4Uxilmh6TgDLlH3iNM8iFegtVNBbte1azk-XaOl2s9=s1024-v1'),
(12, 4, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAwepv-aA7gat9EFU8sR-CWWBBJkPKs2h4BOc03H82RyF9LkEESAbyMl5BYaR9q4bNuRr6pv6oY2yEnzuRpcu6W7Wkbu6BuEvtbEJu02oHQB-qk0vFtekN5UOXC6u8va6xqF7sJDcJ=w224-h398-k-no'),
(13, 4, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAweoWCBedx2vA0H0lb7orrZfCFsgmEvo6H3pPxGRKiaEcg7g1A_zoeWvIPsCFX_jlPoP1awIOMHv6mkyg5uFVTLWPVqIyo8LaZr1Rhemn5IE71L9_2oi7nlAWxJbqCRLjU5rTpfZHDA=s525-k-no'),
(14, 4, 'https://lh3.googleusercontent.com/geougc-cs/ABOP9psLybryBtsBeq3KI3vX8RpnKUHDXbqzh-wXfDQGAzrlIkIJsWgJQInm3gyjdJE4942dxJTCGcIjB2WnWUU9I8KZ6YPFQ0BdRDW-O0l6l7dZZczs-dTFTLCHmTQvm-OjQrzO9F3D=w375-h281-p'),
(15, 6, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAwepSETRR_4FQV15w5easQU8EdOqG1fK4DiqrvW4pGJHaed6FaZIb4UQp2aYeCIjzblU3Gd5O6fDI-EXKmAu0SYT79PJsnLUP_JHl71XmAxTzOWsRRPONPJZl_6WgXMotpr76dcgF=s450-k-no'),
(16, 6, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAwerkakhUa2f-zL5wwE6zfFp4aFUK4YjgWiEkzmdFL-6FIoTk91E-6xj-j8NvogOESn1bgKPJLJK4jQltmxANmnYavqDa9WysXQ6XCoYRDFkXGvywpmQmH4Q1jsMcTpk6SNsA_eptP20EoGI=s450-k-no'),
(17, 6, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAwerBRfrPxQ-L7o6bowWuDU0J6RO9YdD8flwus-icsfK3biMyV_ngJs4wK10t79mBLP4sZG5FYRLqpF5_pyZmFGtTO5y7HGUZnr3G2YUzjLKh0W3AkAfgigm6ovp6HUyM5utQqdpIyA=w529-h298-k-no'),
(18, 6, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAwepL7TblxD5_DDOlWzkTYjo_sJWegQGwdZfJvRWS35EZM9PcYOn0vWyX5R0ctiLUhFNSxU9ZTu05k6n-t-uiCSngUYr1944RyE4Fv8EFfbiwxgS2wJhVEtn_MU6i-k3MMUM02N6In8tWfG_y=w397-h298-k-no'),
(19, 6, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAwepDnBovustpNA-LiYSwzNWxqlBbu69PFh2vLhSoAZzxBO05QzTHLFGyqqTNlrWqWlQerrbFt5NqlbD9G4LnZ18aIIi1CwTCA-m3h8R_rRi3uLXAkLB3TchGSg2NwJktklCeGFU=s450-k-no'),
(20, 8, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAweqfXfR-UbONLqEmG1UnUw_rdTGdhVs_dGG0LoEdFner71a9AJnfCIvaGAcakazhzB3Km3DjdcW8MkXqCBIw_yOIlJC5N1nj2cggbdu6PXLPMI1UlZxlug-HrCjyka_S4aXvmJo=s2048-v1'),
(21, 8, 'https://lh3.googleusercontent.com/geougc-cs/ABOP9pvGxEY4jj_uA4fB6H173917uWUrE3nKeSktyS4_6d2QRRPGmOsjFrTwhxbgdOvYtwUV6Dz_cQFbhGJ370QPxoHRsZhR5lvcg9pxFDnx5zTIRQn3R07qBhMGFGcchiX3DFITtdBJ=w375-h281-p'),
(22, 8, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAweoVpLqNLCheRdVhaPybUc4svj660d8XJF2Mj-6YJoQMu8QjLrFYXvsqxJ-bBFen_C7eU0bzG88rp1HozcYY2hnqCUNhtcZMlG2nFJJuFCMmkPgBapMpVX8Mezw-3l6E9yEKLXvj=w203-h270-k-no'),
(23, 8, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAwepCEO3TilqnJuv017dbYrn-aw-ddwas_7kHOs3JZRGyOjXfXoOZGaqlcPus7CNP-JjThN2lVbiu9RbphgTtK80IDYFpHSfAq56PvHXFhtpODkitOfQ1OW739WaOmA2nfhHhVgehQw=s450-k-no'),
(24, 9, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAweqRDZj1x4MhjAl8i8LfVe25WDiqkLRhZJ7oeWL_TWhD7r2TWejhIxdfeRsMaght3bLDhQJIu_C15UcApRUArexH_FNUi8hPqG97GyDmdy72w9GxsRg9Y2C2OlfreR1mwiLbXaV_=w408-h544-k-no'),
(25, 9, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAwerGoXoqDisydCLWfwHj-EvI_R0NGYQtJGtiTShq7XLqOhiAYDCruuiqGiDhYXsjg0KQzLy2jFJHrOp_-JMGCJbSCk7eBFhBpt1FuS48YlCq3-ghRDkFNRZjDHJagTa6U5wj6BuiJw=s450-k-no'),
(26, 9, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAweqF0Eob1uJ8b8N7o3ThmwLsSrtV7orEIv_kCaFwGZaZqkomzadww8NnR7kPSfh1LxW8e-vr-2qf1rlYk_7c5IHuqxNXaRhIITx7wi6Nu8zri34_zXoiEIyi4y1adBl8tb9gfK6AWA=w224-h398-k-no'),
(27, 9, 'https://lh3.googleusercontent.com/gps-cs-s/AHVAwerx9tZGxjVDU8BdTseenVSTbEY7zQe25JFs9RveixcyUdRQ5wz8NvD8PvwpZpboEEkDspIXLlXxavntIDNlo-H2jfN8O9zhygPaLQZl8r9d5mxECcgQwsR6qklllkauQ2Rp2eA3Zw=w397-h298-k-no'),
(28, 3, 'https://dshgroup.my/wp-content/uploads/2023/09/DSH-Kota-Bharu-Image-Gallery-3.jpg'),
(29, 3, 'https://dshgroup.my/wp-content/uploads/2023/09/DSH-Kota-Bharu-Image-Gallery-2.jpg'),
(30, 3, 'https://dshgroup.my/wp-content/uploads/2023/09/DSH-Kota-Bharu-Image-Gallery-1.jpg'),
(31, 3, 'https://dshgroup.my/wp-content/uploads/2023/09/DSH-Kota-Bharu-Image-Gallery-7.jpg'),
(32, 3, 'https://dshgroup.my/wp-content/uploads/2023/09/DSH-Kota-Bharu-Image-Gallery-6.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_date` datetime NOT NULL DEFAULT current_timestamp(),
  `payment_type` varchar(30) NOT NULL,
  `amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `phone_number`, `profile_image`) VALUES
(1, 'Zeluas', '123', 'zeluas@gmail.com', '0123456789', '../Image (Global)/Uploads/1769632185_black-guy-whtie-and-black.gif');

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `vendor_id` int(11) NOT NULL,
  `company_name` varchar(100) NOT NULL,
  `owner_name` varchar(100) DEFAULT NULL,
  `phone_number` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`vendor_id`, `company_name`, `owner_name`, `phone_number`) VALUES
(1, 'Abe Mat Ngepek', 'Hamidi Nadzir (Abe Mat)', '0175363979'),
(2, 'Grandara Hall', 'Muhammad Fazli', '0167670795'),
(3, 'DSH Group', 'Yusri', '0145043268'),
(4, 'AD Banquet & Catering', 'Puan Dah', '0199369757'),
(5, 'Sam Sweet Garden', 'Kak Sam', '018-908 7747');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `hall_id` (`hall_id`);

--
-- Indexes for table `halls`
--
ALTER TABLE `halls`
  ADD PRIMARY KEY (`hall_id`),
  ADD KEY `vendor_id` (`vendor_id`);

--
-- Indexes for table `hall_images`
--
ALTER TABLE `hall_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `hall_id` (`hall_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`vendor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `halls`
--
ALTER TABLE `halls`
  MODIFY `hall_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `hall_images`
--
ALTER TABLE `hall_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `vendor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`hall_id`) REFERENCES `halls` (`hall_id`);

--
-- Constraints for table `halls`
--
ALTER TABLE `halls`
  ADD CONSTRAINT `halls_ibfk_1` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`vendor_id`);

--
-- Constraints for table `hall_images`
--
ALTER TABLE `hall_images`
  ADD CONSTRAINT `hall_images_ibfk_1` FOREIGN KEY (`hall_id`) REFERENCES `halls` (`hall_id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
