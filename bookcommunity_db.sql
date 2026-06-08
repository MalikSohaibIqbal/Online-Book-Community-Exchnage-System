-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 27, 2025 at 04:27 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookcommunity_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `book_clubs`
--

CREATE TABLE `book_clubs` (
  `club_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `book_clubs`
--

INSERT INTO `book_clubs` (`club_id`, `name`, `description`, `created_at`) VALUES
(2, 'Fiction Lovers', 'Share and talk about your favorite fiction novels.', '2025-10-26 17:16:39'),
(3, 'Self-Help & Motivational', 'Books to inspire and improve yourself.', '2025-10-26 17:16:39'),
(4, 'Poetry Corner', 'A place for poets and poetry lovers.', '2025-10-26 17:16:39'),
(5, 'Cookbook Club', 'Share recipes and cooking experiences from books.', '2025-10-26 17:16:39');

-- --------------------------------------------------------

--
-- Table structure for table `book_tbl`
--

CREATE TABLE `book_tbl` (
  `book_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `genre` varchar(100) NOT NULL,
  `book_condition` varchar(50) NOT NULL,
  `book_image` varchar(255) DEFAULT NULL,
  `status` enum('Available','Lent Out') DEFAULT 'Available',
  `location` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `book_tbl`
--

INSERT INTO `book_tbl` (`book_id`, `user_id`, `title`, `author`, `genre`, `book_condition`, `book_image`, `status`, `location`, `created_at`) VALUES
(1, 3, 'God & Nature', 'James Hilton', 'Science', 'Old', 'uploads/1756845597_1752110590_david-emrich-uH03NpIt-JQ-unsplash.jpg', 'Available', 'Multan', '2025-09-02 20:39:57'),
(2, 6, 'Jannat k  Pattay', 'Nimra Ahmad', 'Science', 'Good', 'uploads/1761528877_2957.jpeg', 'Available', 'Attock', '2025-09-02 20:56:25'),
(3, 3, 'Khud sy Khuda Tak', 'Muhammad Nasir Iftekhar.', 'Motivational / Self-Help  ', 'New', 'uploads/1761529183_9941.webp', 'Available', 'Lahore, Pakistan', '2025-10-25 23:21:00'),
(4, 8, 'Kamiyabi', 'Qasim Ali Shah', 'Motivational', 'Old', 'uploads/1761529003_4516.jpg', 'Available', 'Islamabad ', '2025-10-26 04:04:29'),
(5, 3, 'Peer-e-Kamil', 'Umera Ahmed', 'Fiction', 'Good', 'uploads/1761528785_4262.webp', 'Available', 'Lahore', '2025-10-27 01:25:50'),
(6, 3, 'Mushaf', 'Nimra Ahmed', 'Spiritual', 'New', 'uploads/1761528812_3972.jpg', 'Available', 'Karachi', '2025-10-27 01:25:50'),
(7, 3, 'Raja Gidh', 'Bano Qudsia', 'Philosophy', 'Old', 'uploads/1761528749_7538.jpg', 'Available', 'Islamabad', '2025-10-27 01:25:50'),
(10, 8, 'Bin Roye Ansoo', 'Farhat Ishtiaq', 'Romantic', 'New', 'uploads/1761528735_2659.jpg', 'Available', 'Multan', '2025-10-27 01:25:50'),
(13, 3, 'Mirat-ul-Uroos', 'Deputy Nazir Ahmed', 'Classic', 'Good', 'uploads/1761528769_8638.webp', 'Available', 'Peshawar', '2025-10-27 01:25:50'),
(14, 8, 'Amar Bail', 'Umera Ahmed', 'Drama', 'New', 'uploads/1761528691_9311.jpg', 'Available', 'Quetta', '2025-10-27 01:25:50');

-- --------------------------------------------------------

--
-- Table structure for table `club_members`
--

CREATE TABLE `club_members` (
  `member_id` int(11) NOT NULL,
  `club_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `club_members`
--

INSERT INTO `club_members` (`member_id`, `club_id`, `user_id`, `joined_at`) VALUES
(3, 2, 8, '2025-10-26 17:19:21'),
(4, 5, 8, '2025-10-26 17:20:03'),
(5, 3, 8, '2025-10-26 17:23:26'),
(6, 4, 8, '2025-10-26 17:23:31'),
(10, 3, 3, '2025-10-26 17:34:09');

-- --------------------------------------------------------

--
-- Table structure for table `club_posts`
--

CREATE TABLE `club_posts` (
  `post_id` int(11) NOT NULL,
  `club_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `feedback_tbl`
--

CREATE TABLE `feedback_tbl` (
  `feedback_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `given_by` int(11) NOT NULL,
  `given_to` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comments` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `feedback_tbl`
--

INSERT INTO `feedback_tbl` (`feedback_id`, `request_id`, `given_by`, `given_to`, `rating`, `comments`, `created_at`) VALUES
(1, 8, 8, 8, 5, 'good', '2025-10-26 03:40:35');

-- --------------------------------------------------------

--
-- Table structure for table `messages_tbl`
--

CREATE TABLE `messages_tbl` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `notification_tbl`
--

CREATE TABLE `notification_tbl` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `notification_tbl`
--

INSERT INTO `notification_tbl` (`notification_id`, `user_id`, `sender_id`, `message`, `link`, `is_read`, `created_at`) VALUES
(1, 8, 8, '⭐ You received new feedback on a completed request!', 'feedback.php', 0, '2025-10-26 03:43:50'),
(2, 8, 8, '✅ Your book request was accepted!', 'book-requests.php', 0, '2025-10-26 03:44:30'),
(3, 8, 8, '📦 The owner marked the book as borrowed.', 'book-requests.php', 0, '2025-10-26 03:53:15');

-- --------------------------------------------------------

--
-- Table structure for table `request_tbl`
--

CREATE TABLE `request_tbl` (
  `request_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `request_type` varchar(50) DEFAULT NULL,
  `requested_days` int(11) DEFAULT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `status` enum('Pending','Accepted','Rejected','Borrowed','Returned','Completed') DEFAULT 'Pending',
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `accepted_at` timestamp NULL DEFAULT NULL,
  `borrowed_at` timestamp NULL DEFAULT NULL,
  `returned_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `request_tbl`
--

INSERT INTO `request_tbl` (`request_id`, `book_id`, `request_type`, `requested_days`, `sender_id`, `receiver_id`, `status`, `requested_at`, `accepted_at`, `borrowed_at`, `returned_at`, `completed_at`) VALUES
(7, 1, 'Borrow', 29, 8, 8, 'Completed', '2025-10-26 02:40:48', '2025-10-26 11:44:29', '2025-10-26 11:53:15', '2025-10-26 11:54:00', '2025-10-26 11:54:06'),
(8, 2, 'Swap', 20, 8, 8, 'Completed', '2025-10-26 03:04:28', '2025-10-26 11:23:35', '2025-10-26 11:23:38', '2025-10-26 11:33:21', '2025-10-26 11:33:23');

-- --------------------------------------------------------

--
-- Table structure for table `user_tbl`
--

CREATE TABLE `user_tbl` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_tbl`
--

INSERT INTO `user_tbl` (`id`, `name`, `email`, `password`, `role`, `phone`, `address`, `created_at`) VALUES
(3, 'Sohaib Iqbal', 'user@gmail.com', 'ee11cbb19052e40b07aac0ca060c23ee', 'user', '03000000000', 'Islamabad', '2025-09-01 18:36:31'),
(6, 'Zohan book', 'zohan@gmail.com', '4c19371d57ce43579bdd16deb792fa03', 'user', '12345', 'Lahore', '2025-09-02 20:55:05'),
(7, 'System Admin 123', 'admin@gmail.com', '21232f297a57a5a743894a0e4a801fc3', 'admin', '1122233', 'Peshawar', '2025-09-02 23:26:00'),
(8, 'Diya Shezadi', 'diya@gmail.commm', '436e97532fa8c80ca6e94a8435781b5a', 'user', '03015401809', 'Attock', '2025-10-25 18:52:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `book_clubs`
--
ALTER TABLE `book_clubs`
  ADD PRIMARY KEY (`club_id`);

--
-- Indexes for table `book_tbl`
--
ALTER TABLE `book_tbl`
  ADD PRIMARY KEY (`book_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `club_members`
--
ALTER TABLE `club_members`
  ADD PRIMARY KEY (`member_id`),
  ADD UNIQUE KEY `club_user_unique` (`club_id`,`user_id`),
  ADD KEY `fk_user` (`user_id`);

--
-- Indexes for table `club_posts`
--
ALTER TABLE `club_posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `club_id` (`club_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `feedback_tbl`
--
ALTER TABLE `feedback_tbl`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `request_id` (`request_id`);

--
-- Indexes for table `messages_tbl`
--
ALTER TABLE `messages_tbl`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `notification_tbl`
--
ALTER TABLE `notification_tbl`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `sender_id` (`sender_id`);

--
-- Indexes for table `request_tbl`
--
ALTER TABLE `request_tbl`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `user_tbl`
--
ALTER TABLE `user_tbl`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `book_clubs`
--
ALTER TABLE `book_clubs`
  MODIFY `club_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `book_tbl`
--
ALTER TABLE `book_tbl`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `club_members`
--
ALTER TABLE `club_members`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `club_posts`
--
ALTER TABLE `club_posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `feedback_tbl`
--
ALTER TABLE `feedback_tbl`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `messages_tbl`
--
ALTER TABLE `messages_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notification_tbl`
--
ALTER TABLE `notification_tbl`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `request_tbl`
--
ALTER TABLE `request_tbl`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_tbl`
--
ALTER TABLE `user_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `book_tbl`
--
ALTER TABLE `book_tbl`
  ADD CONSTRAINT `book_tbl_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tbl` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `club_members`
--
ALTER TABLE `club_members`
  ADD CONSTRAINT `fk_club` FOREIGN KEY (`club_id`) REFERENCES `book_clubs` (`club_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `user_tbl` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `club_posts`
--
ALTER TABLE `club_posts`
  ADD CONSTRAINT `club_posts_ibfk_1` FOREIGN KEY (`club_id`) REFERENCES `book_clubs` (`club_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `club_posts_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user_tbl` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback_tbl`
--
ALTER TABLE `feedback_tbl`
  ADD CONSTRAINT `feedback_tbl_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `request_tbl` (`request_id`) ON DELETE CASCADE;

--
-- Constraints for table `notification_tbl`
--
ALTER TABLE `notification_tbl`
  ADD CONSTRAINT `notification_tbl_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tbl` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notification_tbl_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `user_tbl` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `request_tbl`
--
ALTER TABLE `request_tbl`
  ADD CONSTRAINT `fk_request_book` FOREIGN KEY (`book_id`) REFERENCES `book_tbl` (`book_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_request_receiver` FOREIGN KEY (`receiver_id`) REFERENCES `user_tbl` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_request_sender` FOREIGN KEY (`sender_id`) REFERENCES `user_tbl` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
