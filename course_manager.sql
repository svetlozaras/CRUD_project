-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 02, 2027 at 01:01 PM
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
-- Database: `course_manager`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `instructor` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `credits` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `instructor`, `description`, `credits`, `created_at`) VALUES
(1, 'Web Technology', 'Dr. Kim Smith', 'Web technology is the set of protocols, languages, tools, and infrastructure used to build, host, and deliver websites and web applications over the Internet. At its core, it connects browsers (clients) to servers using standards like HTTP/HTTPS, DNS, HTML, CSS, and JavaScript.', 6, '2026-12-29 13:07:08'),
(2, 'PHP Basics', 'Dr. John Denver', 'PHP basics are the foundational tags, syntax rules, data types, and control structures used in PHP (Hypertext Preprocessor). PHP is a server-side scripting language that runs code on a web server and sends the generated output (usually HTML or JSON) to the browser.', 7, '2026-12-29 13:09:35'),
(3, 'Artificial Intelligence', 'Dr. Peter Cooper', 'Artificial intelligence (AI) is the capability of computer systems to perform tasks that usually require human intelligence—like learning, reasoning, problem-solving, perception, and decision-making. Founded as a formal research field in 1956, it draws on computer science, math, engineering, and data science to build systems that improve from data rather than relying solely on rigid, hand-coded rules.', 7, '2026-12-29 13:12:06'),
(4, 'Network Protocols', 'Dr. Maria Johnson', 'Network protocols are agreed-upon rules that tell devices how to format, address, send, receive, and verify data across a network, so different hardware and software can talk to each other. Most modern networks rely on the TCP/IP suite (often mapped against the conceptual OSI model) to split those jobs into layers.', 5, '2026-12-29 13:14:16'),
(5, 'Hardware', 'Dr. Sam Smith', 'Hardware refers to the physical, tangible parts of a computer system—anything you can see, touch, or plug in—that handle input, processing, storage, output, and networking. Five common examples of computer hardware are the CPU, motherboard, RAM, monitor, and keyboard.', 5, '2026-12-29 13:20:35'),
(10, 'Operating Systems', 'Dr. Savana Whitmore', 'An operating system (OS) is core system software that acts as the middleman between your computer\'s hardware, your apps, and you—allocating CPU time, memory, storage, and devices so everything can run smoothly.', 4, '2026-12-29 14:19:27');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(3, 'Kim Smith', 'kim@gmail.com', 'Hello, how are you?', '2026-12-29 13:26:45'),
(8, 'Maria Johnson', 'maria@gmail.com', 'Hi, what are you doing?', '2027-01-02 11:00:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(4, 'Kim Smith', 'kim@gmail.com', '$2y$12$OXgSWqj6Gcc.gZW8vRFbl.5lVLddNjvshBEqcUbRiJdk.SSKkvWaG', '2026-12-29 13:27:44'),
(6, 'Jim', 'jim@yahoo.com', '$2y$12$zgx/a6wSMNdUwnV8ms40DebD2dUMpKI3c/2NLISCkUu2AE9y5k8j6', '2026-12-29 15:28:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
