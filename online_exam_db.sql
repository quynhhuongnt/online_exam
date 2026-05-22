-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 22, 2026 lúc 09:06 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `online_exam_db`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `exams`
--

CREATE TABLE `exams` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `duration` int(11) NOT NULL DEFAULT 30,
  `total_questions` int(11) DEFAULT 0,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `exam_attempts`
--

CREATE TABLE `exam_attempts` (
  `id` int(11) NOT NULL,
  `exam_id` int(11) DEFAULT NULL,
  `student_id` int(11) NOT NULL,
  `start_time` datetime DEFAULT current_timestamp(),
  `submit_time` datetime DEFAULT NULL,
  `score` float DEFAULT 0,
  `correct_count` int(11) DEFAULT 0,
  `wrong_count` int(11) DEFAULT 0,
  `exam_title_snapshot` varchar(255) DEFAULT NULL,
  `subject_snapshot` varchar(255) DEFAULT NULL,
  `duration_snapshot` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `exam_attempts`
--

INSERT INTO `exam_attempts` (`id`, `exam_id`, `student_id`, `start_time`, `submit_time`, `score`, `correct_count`, `wrong_count`, `exam_title_snapshot`, `subject_snapshot`, `duration_snapshot`) VALUES
(12, NULL, 3, '2026-05-22 02:28:58', '2026-05-22 02:29:08', 1, 1, 1, NULL, NULL, 0),
(13, NULL, 3, '2026-05-22 12:10:31', '2026-05-22 12:11:08', 1, 1, 2, NULL, NULL, 0),
(15, NULL, 3, '2026-05-22 12:47:14', '2026-05-22 12:47:42', 3, 3, 1, NULL, NULL, 0),
(16, NULL, 3, '2026-05-22 12:47:51', '2026-05-22 12:48:03', 2, 2, 1, NULL, NULL, 0),
(17, NULL, 3, '2026-05-22 12:59:57', NULL, 0, 0, 0, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `exam_questions`
--

CREATE TABLE `exam_questions` (
  `id` int(11) NOT NULL,
  `exam_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `fill_answers`
--

CREATE TABLE `fill_answers` (
  `id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `correct_answer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `fill_answers`
--

INSERT INTO `fill_answers` (`id`, `question_id`, `correct_answer`) VALUES
(1, 7, 'Merge & Center');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `matching_pairs`
--

CREATE TABLE `matching_pairs` (
  `id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `left_item` text DEFAULT NULL,
  `right_item` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `matching_pairs`
--

INSERT INTO `matching_pairs` (`id`, `question_id`, `left_item`, `right_item`) VALUES
(1, 8, 'VLOOKUP', 'Hàm tìm kiếm dữ liệu theo chiều dọc (cột) và trả về giá trị ở hàng tương ứng.'),
(2, 8, 'Mail Merge', 'Tính năng trộn thư, giúp tạo hàng loạt văn bản giống nhau nhưng khác thông tin cá nhân.'),
(3, 8, 'Track Changes', 'Công cụ theo dõi và ghi lại mọi chỉnh sửa (thêm, xóa, sửa) của người dùng trên file Word.'),
(4, 8, 'AutoFill', 'Chức năng tự động điền dữ liệu theo chuỗi hoặc sao chép công thức khi kéo chuột.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `options`
--

CREATE TABLE `options` (
  `id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `option_text` text NOT NULL,
  `is_correct` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `options`
--

INSERT INTO `options` (`id`, `question_id`, `option_text`, `is_correct`) VALUES
(5, 5, 'Ram', 0),
(6, 5, 'Rom', 0),
(7, 5, 'Router', 1),
(8, 5, 'CPU', 0),
(9, 6, 'Ctrl + B', 1),
(10, 6, 'Ctrl + Shift + B', 1),
(11, 6, 'Ctrl + I', 0),
(12, 6, 'Ctrl + [', 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `question_type` enum('single_choice','multiple_choice','fill_blank','matching') NOT NULL,
  `correct_answer` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `level` enum('easy','medium','hard') DEFAULT 'easy',
  `score` float DEFAULT 1,
  `deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `questions`
--

INSERT INTO `questions` (`id`, `teacher_id`, `subject_id`, `question_text`, `question_type`, `correct_answer`, `created_at`, `level`, `score`, `deleted`) VALUES
(5, 5, 3, 'Thiết bị nào sau đây dùng để kết nối mạng?', 'single_choice', '', '2026-05-21 15:29:27', 'easy', 1, 0),
(6, 5, 3, 'Trong Microsoft Word, những tổ hợp phím nào sau đây hỗ trợ bạn thay đổi định dạng chữ thành chữ in đậm?', 'multiple_choice', '', '2026-05-21 15:32:52', 'medium', 1.5, 0),
(7, 5, 3, 'Trong Microsoft Excel, tên của chức năng dùng để gộp nhiều ô tính lại thành một ô duy nhất và căn giữa văn bản trong ô đó là gì?', 'fill_blank', '', '2026-05-21 15:33:57', 'hard', 2, 0),
(8, 5, 3, 'Ghép các tính năng/thuật ngữ ở Cột bên trái với định nghĩa/công dụng đúng ở Cột bên phải.', 'matching', '', '2026-05-21 15:37:05', 'hard', 1.5, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `student_answers`
--

CREATE TABLE `student_answers` (
  `id` int(11) NOT NULL,
  `attempt_id` int(11) NOT NULL,
  `question_id` int(11) DEFAULT NULL,
  `answer_text` text DEFAULT NULL,
  `answer_json` longtext DEFAULT NULL,
  `answer` text DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT 0,
  `correct_answer_snapshot` longtext DEFAULT NULL,
  `question_snapshot` longtext DEFAULT NULL,
  `score_snapshot` float DEFAULT 0,
  `question_type_snapshot` varchar(50) DEFAULT NULL,
  `options_snapshot` longtext DEFAULT NULL,
  `matching_snapshot` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `student_answers`
--

INSERT INTO `student_answers` (`id`, `attempt_id`, `question_id`, `answer_text`, `answer_json`, `answer`, `is_correct`, `correct_answer_snapshot`, `question_snapshot`, `score_snapshot`, `question_type_snapshot`, `options_snapshot`, `matching_snapshot`) VALUES
(11, 12, NULL, NULL, NULL, '16', 1, NULL, NULL, 0, NULL, NULL, NULL),
(14, 13, NULL, NULL, NULL, '[]', 0, NULL, NULL, 0, NULL, NULL, NULL),
(15, 13, NULL, NULL, NULL, '[17,18]', 0, NULL, NULL, 0, NULL, NULL, NULL),
(16, 13, NULL, NULL, NULL, '16', 1, NULL, NULL, 0, NULL, NULL, NULL),
(21, 15, NULL, NULL, NULL, '3', 1, '3', '{\"question_text\":\"số chẵn là số chia hết cho.....\",\"question_type\":\"fill_blank\",\"score\":\"1\",\"level\":\"easy\"}', 1, NULL, NULL, NULL),
(22, 15, NULL, NULL, NULL, '[]', 0, '[{\"left\":\"2+4\",\"right\":\"15\"},{\"left\":\"3*5\",\"right\":\"3\"},{\"left\":\"6+3\",\"right\":\"6\"},{\"left\":\"7-4\",\"right\":\"9\"}]', '{\"question_text\":\"Hoàn thiện phép tính\",\"question_type\":\"matching\",\"score\":\"1\",\"level\":\"easy\",\"pairs\":[{\"left\":\"2+4\",\"right\":\"15\"},{\"left\":\"3*5\",\"right\":\"3\"},{\"left\":\"6+3\",\"right\":\"6\"},{\"left\":\"7-4\",\"right\":\"9\"}]}', 1, NULL, NULL, NULL),
(23, 15, NULL, NULL, NULL, '[17,18,20]', 1, '[17,18,20]', '{\"question_text\":\"chọn các số nguyên tố\",\"question_type\":\"multiple_choice\",\"score\":\"1\",\"level\":\"easy\",\"options\":[{\"id\":\"17\",\"text\":\"2\",\"is_correct\":\"1\"},{\"id\":\"18\",\"text\":\"7\",\"is_correct\":\"1\"},{\"id\":\"19\",\"text\":\"33\",\"is_correct\":\"0\"},{\"id\":\"20\",\"text\":\"59\",\"is_correct\":\"1\"}]}', 1, NULL, NULL, NULL),
(24, 15, NULL, NULL, NULL, '16', 1, '16', '{\"question_text\":\"2x2\",\"question_type\":\"single_choice\",\"score\":\"1\",\"level\":\"easy\",\"options\":[{\"id\":\"13\",\"text\":\"1\",\"is_correct\":\"0\"},{\"id\":\"14\",\"text\":\"2\",\"is_correct\":\"0\"},{\"id\":\"15\",\"text\":\"3\",\"is_correct\":\"0\"},{\"id\":\"16\",\"text\":\"4\",\"is_correct\":\"1\"}]}', 1, NULL, NULL, NULL),
(25, 16, NULL, NULL, NULL, '2', 0, '3', '{\"question_text\":\"số chẵn là số chia hết cho.....\",\"question_type\":\"fill_blank\",\"score\":\"1\",\"level\":\"easy\"}', 1, NULL, NULL, NULL),
(26, 16, NULL, NULL, NULL, '[17,18,20]', 1, '[17,18,20]', '{\"question_text\":\"chọn các số nguyên tố\",\"question_type\":\"multiple_choice\",\"score\":\"1\",\"level\":\"easy\",\"options\":[{\"id\":\"17\",\"text\":\"2\",\"is_correct\":\"1\"},{\"id\":\"18\",\"text\":\"7\",\"is_correct\":\"1\"},{\"id\":\"19\",\"text\":\"33\",\"is_correct\":\"0\"},{\"id\":\"20\",\"text\":\"59\",\"is_correct\":\"1\"}]}', 1, NULL, NULL, NULL),
(27, 16, NULL, NULL, NULL, '16', 1, '16', '{\"question_text\":\"2x2\",\"question_type\":\"single_choice\",\"score\":\"1\",\"level\":\"easy\",\"options\":[{\"id\":\"13\",\"text\":\"1\",\"is_correct\":\"0\"},{\"id\":\"14\",\"text\":\"2\",\"is_correct\":\"0\"},{\"id\":\"15\",\"text\":\"3\",\"is_correct\":\"0\"},{\"id\":\"16\",\"text\":\"4\",\"is_correct\":\"1\"}]}', 1, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `subjects`
--

INSERT INTO `subjects` (`id`, `subject_name`, `description`, `created_at`, `deleted`) VALUES
(3, 'Ngữ Văn', 'Môn lập trình', '2026-05-20 16:50:10', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teacher','student') NOT NULL DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','active','blocked') DEFAULT 'pending',
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expire` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `created_at`, `status`, `reset_token`, `reset_expire`) VALUES
(1, 'Administrator', 'admin@gmail.com', '$2y$10$uNwv/CJI7VZ0viVD8iB6Qu/0.1Wfot96jWYaUkSEVVRTjLlMaX1PC', 'admin', '2026-05-20 16:50:10', 'active', NULL, NULL),
(2, 'Nguyễn Văn Giáo', 'teacher@gmail.com', '$2y$10$.sNn2NBldcQMxwoy3N1NC.7FXXNvfJVOKjo693cKyHMCAjAKM8iT2', 'teacher', '2026-05-20 16:50:10', 'active', NULL, NULL),
(3, 'Lê Văn Học', 'student@gmail.com', '$2y$10$Tk.BetSpudGap52umvVp/OTkx1E/5CUuB/AC7IPsNdTQncriuPX9y', 'student', '2026-05-20 16:50:10', 'active', NULL, NULL),
(4, 'Nguyên Đức Phúc', 'phuc3@gmail.com', '$2y$10$KN0r9WCMirvS6ZSlaZhYruxKr9BGTWQnKMExZv9fm2f4DV/gEvJN6', 'student', '2026-05-20 17:09:28', 'pending', NULL, NULL),
(5, 'le thi xuan', 'phuc4@gmail.com', '$2y$10$9Bmdsze8jVvwrHFj60oAs.GRbdI8orQyYeyaoofmCfpHA9Wd1iwXS', 'teacher', '2026-05-20 17:15:30', 'pending', NULL, NULL),
(6, 'Ngô Hương', 'huong204@gmail.com', '$2y$10$xfPEQLcdAYF7Txd1SEMZcOaz8ldhvAVf0h56zn6YzKG.Zbk4cTOA.', 'student', '2026-05-22 03:13:48', 'blocked', NULL, NULL),
(7, 'hương', 'huong111@gmail.com', '$2y$10$0kCkJYRr7QwB9OM20I.ecOmUW4XKqO5caWnj6M7WCYdirxvWIv1VW', 'student', '2026-05-22 03:41:03', 'pending', NULL, NULL);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Chỉ mục cho bảng `exam_attempts`
--
ALTER TABLE `exam_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_id` (`exam_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Chỉ mục cho bảng `exam_questions`
--
ALTER TABLE `exam_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_id` (`exam_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Chỉ mục cho bảng `fill_answers`
--
ALTER TABLE `fill_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_id` (`question_id`);

--
-- Chỉ mục cho bảng `matching_pairs`
--
ALTER TABLE `matching_pairs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_id` (`question_id`);

--
-- Chỉ mục cho bảng `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_id` (`question_id`);

--
-- Chỉ mục cho bảng `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Chỉ mục cho bảng `student_answers`
--
ALTER TABLE `student_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attempt_id` (`attempt_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Chỉ mục cho bảng `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `exams`
--
ALTER TABLE `exams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT cho bảng `exam_attempts`
--
ALTER TABLE `exam_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT cho bảng `exam_questions`
--
ALTER TABLE `exam_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT cho bảng `fill_answers`
--
ALTER TABLE `fill_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `matching_pairs`
--
ALTER TABLE `matching_pairs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `options`
--
ALTER TABLE `options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT cho bảng `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `student_answers`
--
ALTER TABLE `student_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT cho bảng `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `exams`
--
ALTER TABLE `exams`
  ADD CONSTRAINT `exams_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exams_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `exam_attempts`
--
ALTER TABLE `exam_attempts`
  ADD CONSTRAINT `exam_attempts_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_exam_attempts_exam` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `exam_questions`
--
ALTER TABLE `exam_questions`
  ADD CONSTRAINT `exam_questions_ibfk_1` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_questions_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `fill_answers`
--
ALTER TABLE `fill_answers`
  ADD CONSTRAINT `fill_answers_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `matching_pairs`
--
ALTER TABLE `matching_pairs`
  ADD CONSTRAINT `matching_pairs_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `options`
--
ALTER TABLE `options`
  ADD CONSTRAINT `options_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `questions_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `student_answers`
--
ALTER TABLE `student_answers`
  ADD CONSTRAINT `fk_student_answers_question` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `student_answers_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `exam_attempts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
