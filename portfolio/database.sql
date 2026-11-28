-- =========================================================
--  NEXUS Portfolio  |  MySQL schema + sample data
--  Import in phpMyAdmin or: mysql -u root -p < database.sql
--  Default admin login ->  username: admin   password: admin123
-- =========================================================

CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS profile;
DROP TABLE IF EXISTS skills;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS timeline;
DROP TABLE IF EXISTS messages;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE profile (
  id INT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  title VARCHAR(150),
  typed_roles VARCHAR(255),
  tagline VARCHAR(255),
  about TEXT,
  email VARCHAR(120),
  phone VARCHAR(30),
  location VARCHAR(100),
  github VARCHAR(255),
  linkedin VARCHAR(255),
  avatar VARCHAR(255),
  resume_file VARCHAR(255),
  resume_downloads INT DEFAULT 0,
  updated_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE skills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  level TINYINT NOT NULL DEFAULT 70,
  category VARCHAR(40) DEFAULT 'Frontend',
  sort_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  description TEXT,
  tech VARCHAR(255),
  image VARCHAR(255),
  live_url VARCHAR(255),
  github_url VARCHAR(255),
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE timeline (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('education','experience','certification') DEFAULT 'education',
  title VARCHAR(150) NOT NULL,
  organization VARCHAR(150),
  period VARCHAR(60),
  details TEXT,
  sort_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  subject VARCHAR(150),
  message TEXT NOT NULL,
  is_read TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- default admin (admin / admin123) ----------
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$0XKwr.YyudXNxJFcL2uji.tiDrYyTWAS4KWONR4Y.G1SRk1S937xC');

-- ---------- sample profile ----------
INSERT INTO profile (id, full_name, title, typed_roles, tagline, about, email, phone, location, github, linkedin, avatar, resume_file) VALUES
(1, 'Aarav Sharma', 'Fresher · Full-Stack Developer & UI/UX Designer',
 'Full-Stack Developer,UI/UX Designer,AI Enthusiast,Problem Solver',
 'Crafting intelligent, human-centred digital experiences for the future.',
 'I am a recent B.Tech Computer Science graduate who loves turning ideas into fast, beautiful and accessible web products. I enjoy working across the stack — from designing interfaces in Figma to building REST APIs with PHP and MySQL — and I am exploring how AI can make everyday software smarter. I learn quickly, collaborate well and am looking for my first role where I can grow and ship meaningful work.',
 'aarav.dev@example.com', '+91 98765 43210', 'Pune, India',
 'https://github.com/', 'https://linkedin.com/', '', '');

INSERT INTO skills (name, level, category, sort_order) VALUES
('HTML5 & CSS3', 92, 'Frontend', 1),
('JavaScript (ES6+)', 85, 'Frontend', 2),
('React', 72, 'Frontend', 3),
('PHP', 82, 'Backend', 4),
('MySQL', 80, 'Backend', 5),
('Python', 75, 'AI / Data', 6),
('Machine Learning Basics', 65, 'AI / Data', 7),
('Figma / UI Design', 88, 'Design', 8),
('Git & GitHub', 84, 'Tools', 9);

INSERT INTO projects (title, description, tech, image, live_url, github_url, sort_order) VALUES
('AI Study Buddy', 'A smart study assistant that summarises notes, generates quiz questions and tracks learning streaks using an AI API.', 'PHP, MySQL, JavaScript, OpenAI API', '', '#', '#', 1),
('E-Commerce Dashboard', 'Admin dashboard with live sales charts, inventory management and role-based access for a small online store.', 'HTML, CSS, JS, PHP, Chart.js', '', '#', '#', 2),
('HealthCare UI Kit', 'A 40-screen mobile app design system for appointment booking, with accessible colour tokens and reusable components.', 'Figma, Prototyping, UX Research', '', '#', '#', 3),
('Smart Attendance System', 'Face-recognition based attendance tracker for classrooms built as the final-year project.', 'Python, OpenCV, Flask, MySQL', '', '#', '#', 4);

INSERT INTO timeline (type, title, organization, period, details, sort_order) VALUES
('education', 'B.Tech in Computer Science', 'Savitribai Phule Pune University', '2022 – 2026', 'CGPA 8.6 / 10. Coursework: DSA, DBMS, Web Technologies, Machine Learning.', 1),
('education', 'Higher Secondary (XII) – Science', 'Kendriya Vidyalaya, Pune', '2020 – 2022', 'Scored 91% with PCM + Computer Science.', 2),
('experience', 'Web Development Intern', 'TechNova Solutions', 'Jun 2025 – Aug 2025', 'Built responsive landing pages and a PHP contact module; improved Lighthouse score from 62 to 94.', 3),
('certification', 'Google UX Design Certificate', 'Coursera', '2025', 'Completed 7-course professional certificate in UX design.', 4),
('certification', 'Responsive Web Design', 'freeCodeCamp', '2024', '300-hour certification covering modern HTML & CSS.', 5);
