-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 07:57 PM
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
-- Database: `project2`
--

-- --------------------------------------------------------

--
-- Table structure for table `eoi`
--

CREATE TABLE `eoi` (
  `EOInumber` int(11) NOT NULL,
  `jobref` char(5) NOT NULL,
  `firstname` varchar(20) NOT NULL,
  `lastname` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(10) NOT NULL,
  `address` varchar(40) NOT NULL,
  `suburb` varchar(40) NOT NULL,
  `state` char(3) NOT NULL,
  `postcode` char(4) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `skills` varchar(255) DEFAULT NULL,
  `otherskills` text DEFAULT NULL,
  `status` enum('New','Current','Final') NOT NULL DEFAULT 'New'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `job_ref` char(5) NOT NULL,
  `title` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `tagline` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `salary_min` int(11) NOT NULL,
  `salary_max` int(11) NOT NULL,
  `reports_to` varchar(100) NOT NULL,
  `responsibilities` text NOT NULL,
  `essential_reqs` text NOT NULL,
  `preferable_reqs` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`job_ref`, `title`, `category`, `tagline`, `description`, `salary_min`, `salary_max`, `reports_to`, `responsibilities`, `essential_reqs`, `preferable_reqs`) VALUES
('FED01', 'Front-End Web Developer', 'DEVELOPMENT', 'Build accessible and responsive web experiences.', 'As a Front-End Web Developer, you will build and update websites for our clients using HTML and CSS. The websites must be easy to use and work well on both computers and mobile phones.', 75000, 90000, 'Lead Front-End Developer', 'Create web pages using HTML5 and CSS3\nMake sure all pages follow accessibility guidelines\nTest websites on different browsers and devices\nWork with the team and update tasks in Jira', 'Good knowledge of HTML and CSS\nExperience using Git and GitHub\nBasic understanding of web accessibility', 'A degree in Information Technology\nSome experience with JavaScript'),
('UXD02', 'UX/UI Designer', 'DESIGN & USER EXPERIENCE', 'Design intuitive, inclusive and engaging digital experiences.', 'As a UX/UI Designer, you will design the layout and look of our websites. You will make sure our designs are clear, simple and accessible for all users.', 80000, 95000, 'Design Manager', 'Create wireframes and designs using Figma\nTalk to users to understand what they need\nWork with developers to build the designs', 'A portfolio of design projects\nExperience using Figma or a similar tool', 'Basic knowledge of HTML and CSS\nExperience designing for mobile devices');

-- --------------------------------------------------------

--
-- Table structure for table `student_contributions`
--

CREATE TABLE `student_contributions` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `project1_contribution` text NOT NULL,
  `project2_contribution` text NOT NULL,
  `student_quote` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_contributions`
--

INSERT INTO `student_contributions` (`id`, `student_id`, `student_name`, `project1_contribution`, `project2_contribution`, `student_quote`) VALUES
(1, 106377140, 'Văn Gia Thụy', 'Responsible for developing the Footer and the Home Page.', 'Responsible for common header, nav, and footer includes, and this current section :).', '\"Thà muộn còn hơn không :).\" -> Translation: Better late than never!'),
(2, 106396530, 'Phạm Phước Văn', 'Responsible for developing the Jobs Page.', 'Responsible for jobs.php page and its search bar.', '\"Ăn là hạnh phúc.\" -> Translation: Eating is happiness.'),
(3, 105953248, 'Trần Thị Thùy Linh', 'Responsible for developing the Apply Page.', 'Responsible for apply.php, and process_eoi.php.', '\"Tự lo, tự vui.\" -> Translation: Self-care? Self-joy.'),
(4, 104977470, 'Đông Thanh Gia Nguyên', 'Responsible for developing the About Page.', 'Responsible for login/logout system and manage.php page.', '\"Chịu thôi chứ sao giờ.\" -> Translation: It is what it is.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `pwd` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `pwd`) VALUES
(1, 'admin', '$2y$12$sqbdNhGJOjZcHHDxYFFXvu/02Prv4Lan8LkkfclBo69zw4jBfqZyW');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `eoi`
--
ALTER TABLE `eoi`
  ADD PRIMARY KEY (`EOInumber`),
  ADD KEY `fk_eoi_jobref` (`jobref`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_ref`);

--
-- Indexes for table `student_contributions`
--
ALTER TABLE `student_contributions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `eoi`
--
ALTER TABLE `eoi`
  MODIFY `EOInumber` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_contributions`
--
ALTER TABLE `student_contributions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `eoi`
--
ALTER TABLE `eoi`
  ADD CONSTRAINT `fk_eoi_jobref` FOREIGN KEY (`jobref`) REFERENCES `jobs` (`job_ref`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
