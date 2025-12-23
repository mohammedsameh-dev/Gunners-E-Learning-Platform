-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2025 at 08:34 PM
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
-- Database: `courses_platform`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `content`, `user_id`, `course_id`, `created_at`) VALUES
(2, 'The course is useful but we need more practical examples.', 3, 2, '2025-12-05 19:04:15'),
(3, 'Very comprehensive content, I learned a lot from this.', 4, 3, '2025-12-05 19:04:15'),
(4, 'The audio quality is a bit low in some videos, please fix it.', 5, 1, '2025-12-05 19:04:15'),
(6, 'Finally, I understood how Databases work with PHP.', 3, 1, '2025-12-05 19:04:15'),
(97, 'The course content is exactly what I was looking for.', 8, 1, '2025-12-06 22:41:10'),
(98, 'Great instructor, very clear voice and explanations.', 9, 2, '2025-12-06 22:41:10'),
(99, 'I think the audio quality could be improved in section 3.', 10, 3, '2025-12-06 22:41:10'),
(100, 'Perfect course for beginners, highly recommended.', 11, 1, '2025-12-06 22:41:10'),
(101, 'The final project was challenging but very rewarding.', 12, 4, '2025-12-06 22:41:10'),
(103, 'The pace of the videos is a bit too fast for me.', 14, 2, '2025-12-06 22:41:10'),
(104, 'Amazing! learned a lot of new skills.', 15, 3, '2025-12-06 22:41:10'),
(105, 'Not bad, but I expected more deep details.', 16, 1, '2025-12-06 22:41:10'),
(106, 'Please update the source code files, links are broken.', 17, 4, '2025-12-06 22:41:10'),
(107, 'One of the best courses I have taken so far.', 28, 2, '2025-12-06 22:41:10'),
(108, 'Thank you for the quick support in the Q&A section.', 29, 1, '2025-12-06 22:41:10'),
(112, 'Sound is not clear in video number 5.', 8, 2, '2025-12-06 22:41:10'),
(113, 'Simple, direct, and straight to the point.', 9, 3, '2025-12-06 22:41:10'),
(114, 'I needed more focus on the backend part.', 10, 4, '2025-12-06 22:41:10'),
(115, 'Is there a certificate after completing this?', 11, 1, '2025-12-06 22:41:10'),
(116, 'Great effort, looking forward to the next level.', 12, 2, '2025-12-06 22:41:10'),
(118, 'Explained very well, thanks instructor!', 14, 4, '2025-12-06 22:41:10'),
(119, 'Clear and concise explanations.', 15, 1, '2025-12-06 22:41:10'),
(120, 'Theoretical part is too long, need more coding.', 16, 2, '2025-12-06 22:41:10'),
(121, 'Thanks for sharing your experience with us.', 17, 3, '2025-12-06 22:41:10'),
(122, 'This course saved me a lot of time learning self-study.', 28, 4, '2025-12-06 22:41:10'),
(123, 'I suggest adding captions to the videos.', 29, 1, '2025-12-06 22:41:10'),
(127, 'زي الزفت', 6, 2, '2025-12-08 16:47:12'),
(128, 'ااااااااااااااااااااااااااااا', 6, 2, '2025-12-08 16:48:18'),
(129, 'للللللللللاسفعغ35غ24ع356غ45غ45', 6, 2, '2025-12-08 17:23:34'),
(130, '8888888888888888', 6, 4, '2025-12-08 17:23:50'),
(131, 'عظيم عظيم', 28, 5, '2025-12-08 17:32:49');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `mentor_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `title`, `description`, `image`, `price`, `mentor_id`, `created_at`) VALUES
(1, 'Full Stack Web Development', 'Learn PHP, MySQL, and Modern Frontend.', 'FullStack.webp', 2500.00, 1, '2025-12-05 17:31:05'),
(2, 'UI/UX Design Fundamentals', 'Master Figma and Adobe XD.', 'Fundamentals-of-Solid-UIUX.webp', 1800.00, 2, '2025-12-05 17:31:05'),
(3, 'Data Science with Python', 'Analyze data and build ML models.', 'Data Science with Python.webp', 3000.00, 6, '2025-12-05 17:31:05'),
(4, 'Advanced Laravel Framework', 'Deep dive into Laravel architecture.', 'Advanced Laravel Framework.webp', 2200.00, 1, '2025-12-05 17:31:05'),
(5, 'LINQ', 'LINQ to write Database Queries but using C# instead of SQL', 'Linq.webp', 170.00, 7, '2025-12-06 01:44:21');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `enrollment_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `enrollment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`enrollment_id`, `user_id`, `course_id`, `enrollment_date`) VALUES
(2, 6, 4, '2025-12-07 22:45:10'),
(4, 6, 2, '2025-12-08 01:32:04'),
(6, 28, 5, '2025-12-08 02:03:22'),
(7, 28, 1, '2025-12-08 02:03:25'),
(8, 28, 2, '2025-12-08 18:32:35');

-- --------------------------------------------------------

--
-- Table structure for table `mentors`
--

CREATE TABLE `mentors` (
  `mentor_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `linkedin_link` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `job_title` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mentors`
--

INSERT INTO `mentors` (`mentor_id`, `name`, `email`, `linkedin_link`, `phone`, `image`, `created_at`, `job_title`) VALUES
(1, 'Mohamed Sameh', 'sameh@gmail.com', 'https://www.linkedin.com/in/mohammed-sameh-dev', '010169662696', 'Sameh.jpg', '2025-12-04 16:51:34', 'Frontend developer'),
(2, 'Mohamed Gamal', 'gamal@gmail.com', 'https://www.linkedin.com/in/mohamed-gamal-1b9393329/', '01064644911', 'Gamal.jpg', '2025-12-05 17:31:05', 'Backend .Net'),
(4, 'Mohamed Ehab', 'ehab@gmail.com', 'https://www.linkedin.com/in/mohamed-ehab-3743ba2a3', '01029275556', 'Ehab.jpg', '2025-12-04 17:00:02', 'Backend Node.js'),
(5, 'Mohamed Sayed', 'sayed@gmail.com', 'https://www.linkedin.com/in/mohamed-sayed-0347b4310/', '01125698995', 'Sayed.jpg', '2025-12-04 18:54:56', 'Flutter developer'),
(6, 'Mohamed Ali', 'ali@gmail.com', 'https://www.linkedin.com/in/mohammed-ali-537422306', '01029494749', 'Ali.jpg', '2025-12-04 19:12:37', 'Full stack .Net'),
(7, 'Mohamed Badawy', 'mobadawy015@gmail.com', 'https://www.linkedin.com/in/mohamed-badawy-9038002bb/', '01025998949', 'Badawy.jpg', '2025-12-04 19:14:06', 'Backend .Net');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `role` enum('student','admin') DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `phone`, `image`, `role`, `created_at`) VALUES
(1, 'Super Admin', 'admin@courses.com', 'admin1234', '01000000000', 'Admin.png', 'admin', '2025-11-27 13:20:57'),
(3, 'Mona Sayed', 'mona@test.com', '$2y$10$Tu5AFnOmRSbtk92jFiJq0u0qwxYvqhwgMpji8.9Pr9eHiIa0ZcGGe', '0120000002', '1765146595_mahila.png', 'student', '2025-12-05 17:31:05'),
(4, 'Ibrahim Adel', 'hema@test.com', '$2y$10$Tu5AFnOmRSbtk92jFiJq0u0qwxYvqhwgMpji8.9Pr9eHiIa0ZcGGe', '0150000003', NULL, 'student', '2025-12-05 17:31:05'),
(5, 'Khaled Yasser', 'khaled@web.com', '$2y$10$Tu5AFnOmRSbtk92jFiJq0u0qwxYvqhwgMpji8.9Pr9eHiIa0ZcGGe', '0100000004', '1765144841_mDOY7h.jpg', 'student', '2025-12-05 17:31:05'),
(6, 'aya ayman', 'aya@gmail.com', '66666666', '01270905569', '1765146595_mahila.png', 'student', '2025-12-05 21:56:40'),
(8, 'Sarah Connor', 'sarah@test.com', '123456', '01099988877', '1765147951_twitter-99.png', 'student', '2025-12-06 22:36:49'),
(9, 'John Doe', 'john.d@web.com', '123456', '01122334455', '1765144841_mDOY7h.jpg', 'student', '2025-12-06 22:36:49'),
(10, 'Emily Blunt', 'emily@design.com', '123456', '01233445566', '1765146595_mahila.png', 'student', '2025-12-06 22:36:49'),
(11, 'Mike Ross', 'mike.r@law.com', '123456', '01555667788', '1765144841_mDOY7h.jpg', 'student', '2025-12-06 22:36:49'),
(12, 'Rachel Green', 'rachel@fashion.com', '123456', '01012312312', NULL, 'student', '2025-12-06 22:36:49'),
(14, 'Dwight Schrute', 'dwight@office.com', '123456', '01122223333', NULL, 'student', '2025-12-06 22:38:12'),
(15, 'Jim Halpert', 'jim@office.com', '123456', '01233334444', NULL, 'student', '2025-12-06 22:38:12'),
(16, 'Pam Beesly', 'pam@office.com', '123456', '01544445555', NULL, 'student', '2025-12-06 22:38:12'),
(17, 'Ryan Howard', 'ryan@office.com', '123456', '01055556666', NULL, 'student', '2025-12-06 22:38:12'),
(28, 'Michael Scott', 'michael66@office.com', '123456', '01011112222', NULL, 'student', '2025-12-06 22:39:15'),
(29, 'Dwight Schrute', 'dwight66@office.com', '123456', '01122223333', NULL, 'student', '2025-12-06 22:39:15'),
(33, 'mohammed saaed', 'saaed@gmail.com', '$2y$10$oMwfFBn3cn/QFqfQf4Ezl.FZKswoyahLiWA9Utl1RU/fqYegeQIUW', NULL, '1765144841_mDOY7h.jpg', 'student', '2025-12-07 17:49:38'),
(34, 'saaed', 'saaed50@gmail.com', '12345678', '011121258', '1765144841_mDOY7h.jpg', 'student', '2025-12-07 22:00:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `mentor_id` (`mentor_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `mentors`
--
ALTER TABLE `mentors`
  ADD PRIMARY KEY (`mentor_id`),
  ADD UNIQUE KEY `email` (`email`);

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
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `mentors`
--
ALTER TABLE `mentors`
  MODIFY `mentor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`mentor_id`) REFERENCES `mentors` (`mentor_id`) ON DELETE SET NULL;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
