-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 09, 2025 at 09:30 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rentease`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `admin_email` varchar(50) DEFAULT NULL,
  `passwords` varchar(255) NOT NULL,
  `profile_pic` varchar(150) DEFAULT 'profile.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_email`, `passwords`, `profile_pic`) VALUES
(1, 'admin@gmail.com', '$2y$10$adpHPivx9yDQOZa0AfKfl.sLFVsQb/7XHVT2C3tMWbzjSoEPiVSeW', 'female-profile.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `appartment`
--

CREATE TABLE `appartment` (
  `appart_id` int(11) NOT NULL,
  `owner_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `sqft` int(11) DEFAULT NULL,
  `available_date` varchar(20) DEFAULT NULL,
  `short_des` varchar(500) DEFAULT NULL,
  `lift_facility` varchar(10) DEFAULT NULL,
  `bedroom_num` int(11) DEFAULT NULL,
  `bathroom_num` int(11) DEFAULT NULL,
  `total_room` int(11) DEFAULT NULL,
  `whom_to_rent` varchar(100) DEFAULT NULL,
  `floor_no` int(11) DEFAULT NULL,
  `is_booked` tinyint(1) DEFAULT 0,
  `approval_status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appartment`
--

INSERT INTO `appartment` (`appart_id`, `owner_id`, `title`, `price`, `sqft`, `available_date`, `short_des`, `lift_facility`, `bedroom_num`, `bathroom_num`, `total_room`, `whom_to_rent`, `floor_no`, `is_booked`, `approval_status`) VALUES
(1, 1, 'শান্তনীড়', 12000, 1000, '2025-10-01', 'A house in Sylhet', 'Yes', 3, 2, 5, 'Family', 6, 0, 'approved'),
(2, 1, 'স্বপ্নপুরী', 20000, 1600, '2025-09-01', 'A ', 'Yes', 3, 1, 4, 'Family', 2, 0, 'approved'),
(3, 1, 'পদ্মালয়া', 30000, 1500, '2025-08-01', 'B', 'Yes', 3, 3, 5, 'Family', 4, 0, 'approved'),
(4, 1, 'ছায়াবীথি ', 25000, 1200, '2025-07-01', 'C', 'Yes', 2, 2, 3, 'Bachelor', 6, 0, 'pending'),
(5, 1, 'মায়া কুঞ্জ', 15000, 1099, '2025-06-01', 'D', 'No', 2, 2, 3, 'Family', 1, 0, 'pending'),
(6, 1, 'স্নিগ্ধ নীড়', 18000, 1000, '2025-05-01', 'E', 'No', 2, 2, 3, 'Bachelor', 2, 0, 'pending');

-- --------------------------------------------------------



-- --------------------------------------------------------

--
-- Table structure for table `conversation`
--

CREATE TABLE `conversation` (
  `conversation_id` int(11) NOT NULL,
  `from_` int(11) NOT NULL,
  `to_` int(11) NOT NULL,
  `message` varchar(1000) NOT NULL,
  `send_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `conversation`
--

INSERT INTO `conversation` (`conversation_id`, `from_`, `to_`, `message`, `send_at`) VALUES
(1, 2, 1, 'Hi, I am Sorna', '2025-09-16 17:38:23');

-- --------------------------------------------------------

--
-- Table structure for table `image`
--

CREATE TABLE `image` (
  `appart_id` int(11) DEFAULT NULL,
  `title_img` varchar(100) DEFAULT NULL,
  `bedroom_img` varchar(100) DEFAULT NULL,
  `bathroom_img` varchar(100) DEFAULT NULL,
  `kitchen_img` varchar(100) DEFAULT NULL,
  `extra_img` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `image`
--

INSERT INTO `image` (`appart_id`, `title_img`, `bedroom_img`, `bathroom_img`, `kitchen_img`, `extra_img`) VALUES
(1, 'property-3.jpg', 'family.jpg', 'ManageRental.jpg', 'bachelor.jpg', '_b391ae04-0a2d-4554-9513-86f5fc079187.jpeg'),
(2, '16.jpg', '3.jpeg', '4.jpg', '5.jpg', '6.jpg'),
(3, 'new.jpg', '7.jpeg', '8.jpeg', '10.jpeg', '11.jpeg'),
(4, '3.jpg', '3.jpeg', '5.jpeg', '3.jpeg', '4.jpg'),
(5, 'property-5.jpg', '12.jpeg', '4.jpeg', '4.jpg', '2.jpeg'),
(6, '6.jpg', '5.jpg', '5.jpeg', '6.jpeg', '8.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `location`
--

CREATE TABLE `location` (
  `appart_id` int(11) DEFAULT NULL,
  `division` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `thana` varchar(100) DEFAULT NULL,
  `ward_no` int(11) DEFAULT NULL,
  `house_no` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `location`
--

INSERT INTO `location` (`appart_id`, `division`, `district`, `thana`, `ward_no`, `house_no`, `address`) VALUES
(1, 'Sylhet', 'Sylhet', 'Shubid Bazar', 50, '02/A', 'Londoni Road, Sylhet'),
(2, 'Sylhet', 'Sylhet', 'Amborkhana', 45, '3/B', 'Mojumdhari, Sylhet'),
(3, 'Sylhet', 'Sylhet', 'Shahporan', 46, '2/C', 'Nipoban, Sylhet'),
(4, 'Sylhet', 'Sylhet', 'Shibgonj', 47, '4/A', 'Shenpara, Sylhet'),
(5, 'Sylhet', 'Sylhet', 'Tilagor', 50, '4/B', 'Shaplabag, Sylhet'),
(6, 'Sylhet', 'Sylhet', 'Zindabazar', 48, '4/C', 'Kazi Elias, Sylhet');

-- --------------------------------------------------------

--
-- Table structure for table `owner`
--

CREATE TABLE `owner` (
  `owner_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `phone_num` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `owner`
--

INSERT INTO `owner` (`owner_id`, `user_id`, `username`, `phone_num`) VALUES
(1, 1, 'Sumaiya', 01771516911);

-- --------------------------------------------------------



-- --------------------------------------------------------

--
-- Table structure for table `resident`
--

CREATE TABLE `resident` (
  `resident_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `phone_num` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resident`
--

INSERT INTO `resident` (`resident_id`, `user_id`, `username`, `phone_num`) VALUES
(1, 2, 'Sorna', 01709322236);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `passwords` varchar(255) NOT NULL,
  `account_type` varchar(10) NOT NULL,
  `profile_pic` varchar(150) DEFAULT 'profile.png',
  `verification_token` VARCHAR(64),
  `is_verified` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `passwords`, `account_type`, `profile_pic`, `verification_token`, `is_verified`, `created_at`) VALUES
(1, 'sumaiya@gmail.com', '$2y$10$gyZVJrCuiUfaUFQQ9uEy1OqYPP/uVuIc9y9AiqdwMlk/wWgpuWVgC', 'Owner', 'female-profile.jpg', 'abc123tokenvalue1', 1, '2023-10-01 12:00:00'),
(2, 'sorna@gmail.com', '$2y$10$LSor2HOwdYzkPtqLzb7bBuVUBc6rtPqXQzp4Qu5BGUEtNk6/zOhy.', 'Resident', 'female-profile.jpg', 'xyz456tokenvalue2', 0, '2023-10-05 14:30:00');


--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `appartment`
--
ALTER TABLE `appartment`
  ADD PRIMARY KEY (`appart_id`),
  ADD KEY `owner_id` (`owner_id`);



--
-- Indexes for table `conversation`
--
ALTER TABLE `conversation`
  ADD PRIMARY KEY (`conversation_id`);

--
-- Indexes for table `image`
--
ALTER TABLE `image`
  ADD KEY `appart_id` (`appart_id`);

--
-- Indexes for table `location`
--
ALTER TABLE `location`
  ADD KEY `appart_id` (`appart_id`);

--
-- Indexes for table `owner`
--
ALTER TABLE `owner`
  ADD PRIMARY KEY (`owner_id`),
  ADD KEY `user_id` (`user_id`);



--
-- Indexes for table `resident`
--
ALTER TABLE `resident`
  ADD PRIMARY KEY (`resident_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `appartment`
--
ALTER TABLE `appartment`
  MODIFY `appart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;



--
-- AUTO_INCREMENT for table `conversation`
--
ALTER TABLE `conversation`
  MODIFY `conversation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `owner`
--
ALTER TABLE `owner`
  MODIFY `owner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;



--
-- AUTO_INCREMENT for table `resident`
--
ALTER TABLE `resident`
  MODIFY `resident_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appartment`
--
ALTER TABLE `appartment`
  ADD CONSTRAINT `appartment_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `owner` (`owner_id`);

--
-- Constraints for table `image`
--
ALTER TABLE `image`
  ADD CONSTRAINT `image_ibfk_1` FOREIGN KEY (`appart_id`) REFERENCES `appartment` (`appart_id`);

--
-- Constraints for table `location`
--
ALTER TABLE `location`
  ADD CONSTRAINT `location_ibfk_1` FOREIGN KEY (`appart_id`) REFERENCES `appartment` (`appart_id`);

--
-- Constraints for table `owner`
--
ALTER TABLE `owner`
  ADD CONSTRAINT `owner_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `resident`
--
ALTER TABLE `resident`
  ADD CONSTRAINT `resident_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
