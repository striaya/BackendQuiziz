-- Web Tech Studio Database
-- LKS Nasional XXXII Web Technologies

CREATE DATABASE IF NOT EXISTS wtid_academy;
USE wtid_academy;

-- Users table
CREATE TABLE IF NOT EXISTS `wtid_academy_users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) DEFAULT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Administrators table
CREATE TABLE IF NOT EXISTS `wtid_academy_administrators` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Personal access tokens (Sanctum)
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Courses table
CREATE TABLE IF NOT EXISTS `wtid_academy_courses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text,
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Enrollments table
CREATE TABLE IF NOT EXISTS `wtid_academy_enrollments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `course_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `enrollments_user_id_foreign` (`user_id`),
  KEY `enrollments_course_id_foreign` (`course_id`),
  CONSTRAINT `enrollments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `wtid_academy_courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enrollments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `wtid_academy_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sets table
CREATE TABLE IF NOT EXISTS `wtid_academy_sets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `order` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sets_course_id_foreign` (`course_id`),
  CONSTRAINT `sets_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `wtid_academy_courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Lessons table
CREATE TABLE IF NOT EXISTS `wtid_academy_lessons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `set_id` bigint unsigned NOT NULL,
  `name` text NOT NULL,
  `order` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lessons_set_id_foreign` (`set_id`),
  CONSTRAINT `lessons_set_id_foreign` FOREIGN KEY (`set_id`) REFERENCES `wtid_academy_sets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Lesson contents table
CREATE TABLE IF NOT EXISTS `wtid_academy_lesson_contents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lesson_id` bigint unsigned NOT NULL,
  `type` enum('learn','quiz') NOT NULL,
  `content` text NOT NULL,
  `order` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lesson_contents_lesson_id_foreign` (`lesson_id`),
  CONSTRAINT `lesson_contents_lesson_id_foreign` FOREIGN KEY (`lesson_id`) REFERENCES `wtid_academy_lessons` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Options table
CREATE TABLE IF NOT EXISTS `wtid_academy_options` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lesson_content_id` bigint unsigned NOT NULL,
  `option_text` text NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `options_lesson_content_id_foreign` (`lesson_content_id`),
  CONSTRAINT `options_lesson_content_id_foreign` FOREIGN KEY (`lesson_content_id`) REFERENCES `wtid_academy_lesson_contents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Completed Lessons table
CREATE TABLE IF NOT EXISTS `wtid_academy_completed_lessons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `lesson_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `completed_lessons_user_id_foreign` (`user_id`),
  KEY `completed_lessons_lesson_id_foreign` (`lesson_id`),
  CONSTRAINT `completed_lessons_lesson_id_foreign` FOREIGN KEY (`lesson_id`) REFERENCES `wtid_academy_lessons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `completed_lessons_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `wtid_academy_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed admin account (password: admin123)
INSERT INTO `wtid_academy_administrators` (`username`, `password`, `created_at`, `updated_at`) VALUES
('admin', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW());

-- Seed sample published courses
INSERT INTO `wtid_academy_courses` (`name`, `slug`, `description`, `is_published`, `created_at`, `updated_at`) VALUES
('Web Dev Fundamentals', 'web-dev-fundamentals', 'Grasp the core technologies of HTML, CSS and JavaScript to build modern web pages.', 1, NOW(), NOW()),
('JavaScript Mastery', 'javascript-mastery', 'Deep dive into JavaScript from basics to advanced concepts including ES6+.', 1, NOW(), NOW()),
('React for Beginners', 'react-for-beginners', 'Learn React from scratch and build dynamic single page applications.', 1, NOW(), NOW());

-- Seed sets for course 1
INSERT INTO `wtid_academy_sets` (`course_id`, `name`, `order`, `created_at`, `updated_at`) VALUES
(1, 'HTML Basics', 0, NOW(), NOW()),
(1, 'CSS Fundamentals', 1, NOW(), NOW()),
(1, 'JavaScript Intro', 2, NOW(), NOW());

-- Seed lessons for set 1
INSERT INTO `wtid_academy_lessons` (`set_id`, `name`, `order`, `created_at`, `updated_at`) VALUES
(1, 'Introduction to HTML', 0, NOW(), NOW()),
(1, 'HTML Elements & Tags', 1, NOW(), NOW()),
(2, 'Introduction to CSS', 0, NOW(), NOW()),
(2, 'CSS Selectors', 1, NOW(), NOW()),
(3, 'Introduction to JavaScript', 0, NOW(), NOW());

-- Seed lesson contents for lesson 1
INSERT INTO `wtid_academy_lesson_contents` (`lesson_id`, `type`, `content`, `order`, `created_at`, `updated_at`) VALUES
(1, 'learn', 'HTML stands for HyperText Markup Language. It is the standard markup language for creating Web pages. HTML describes the structure of a Web page using a series of elements.', 0, NOW(), NOW()),
(1, 'quiz', 'What does HTML stand for?', 1, NOW(), NOW()),
(1, 'learn', 'HTML elements are represented by tags. HTML tags label pieces of content such as "heading", "paragraph", "table", and so on. Browsers do not display the HTML tags, but use them to render the content of the page.', 2, NOW(), NOW()),
(1, 'quiz', 'Which tag is used to create a hyperlink in HTML?', 3, NOW(), NOW());

-- Seed options for quiz 1 (lesson_content_id = 2)
INSERT INTO `wtid_academy_options` (`lesson_content_id`, `option_text`, `is_correct`, `created_at`, `updated_at`) VALUES
(2, 'Hyper Text Markup Language', 1, NOW(), NOW()),
(2, 'Home Tool Markup Language', 0, NOW(), NOW()),
(2, 'Hyper Transfer Markup Language', 0, NOW(), NOW()),
(2, 'Hyperlink and Text Markup Language', 0, NOW(), NOW());

-- Seed options for quiz 2 (lesson_content_id = 4)
INSERT INTO `wtid_academy_options` (`lesson_content_id`, `option_text`, `is_correct`, `created_at`, `updated_at`) VALUES
(4, '<a>', 1, NOW(), NOW()),
(4, '<link>', 0, NOW(), NOW()),
(4, '<href>', 0, NOW(), NOW()),
(4, '<url>', 0, NOW(), NOW());

-- Seed contents for lesson 2
INSERT INTO `wtid_academy_lesson_contents` (`lesson_id`, `type`, `content`, `order`, `created_at`, `updated_at`) VALUES
(2, 'learn', 'HTML elements are the building blocks of HTML pages. With HTML constructs, images and other objects such as interactive forms may be embedded into the rendered page.', 0, NOW(), NOW()),
(2, 'quiz', 'Which HTML element defines the title of a document?', 1, NOW(), NOW());

INSERT INTO `wtid_academy_options` (`lesson_content_id`, `option_text`, `is_correct`, `created_at`, `updated_at`) VALUES
(6, '<title>', 1, NOW(), NOW()),
(6, '<head>', 0, NOW(), NOW()),
(6, '<meta>', 0, NOW(), NOW()),
(6, '<header>', 0, NOW(), NOW());
