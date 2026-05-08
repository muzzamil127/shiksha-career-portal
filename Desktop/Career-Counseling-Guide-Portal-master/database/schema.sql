-- ============================================================
-- Shiksha Career Portal - MySQL Schema
-- Run this once after creating your database in cPanel
-- ============================================================

CREATE DATABASE IF NOT EXISTS career_counseling
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE career_counseling;

-- ---------------------------------------------------------------
-- Admin Users
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin_users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  full_name  VARCHAR(100)  NOT NULL,
  username   VARCHAR(50)   NOT NULL UNIQUE,
  email      VARCHAR(150)  NOT NULL UNIQUE,
  password   VARCHAR(255)  NOT NULL,
  created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin  password: Admin@12345
INSERT INTO admin_users (full_name, username, email, password) VALUES
('System Administrator', 'admin', 'admin@shiksha.edu.pk',
 '$2y$12$P6hGXBXXhkDAJl7T8LVn9.pAdg5.dTIvNZxTb6EH8HMID5bKvK6h6');

-- ---------------------------------------------------------------
-- Students
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  full_name  VARCHAR(100)  NOT NULL,
  email      VARCHAR(150)  NOT NULL UNIQUE,
  password   VARCHAR(255)  NOT NULL,
  gender     ENUM('Male','Female','Other'),
  phone      VARCHAR(20),
  province   VARCHAR(60),
  city       VARCHAR(60),
  last_login TIMESTAMP     NULL,
  created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Resources (PDFs / Documents)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS resources (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(200)  NOT NULL,
  description TEXT,
  category    VARCHAR(100),
  file_name   VARCHAR(255),
  downloads   INT           DEFAULT 0,
  is_active   TINYINT(1)    DEFAULT 1,
  created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO resources (title, description, category, file_name) VALUES
('University Guide',          'Comprehensive guide to universities in Pakistan', 'Universities',  'Explore Universities.pdf'),
('Course Catalog',            'Available degree programs and courses',            'Courses',       'Courses.pdf'),
('Exam Preparation Guide',    'Tips and strategies for competitive exams',        'Exams',         'Prep.pdf'),
('Internships & Certs',       'Guide to internships and professional certs',      'Career',        'internships.pdf'),
('Industry Insights',         'Insights into major industries and job markets',   'Industry',      'Insights.pdf');

-- ---------------------------------------------------------------
-- Quizzes / Assessments
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS quizzes (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(200)  NOT NULL,
  description TEXT,
  type        ENUM('google_form','pdf') DEFAULT 'google_form',
  url         VARCHAR(500),
  is_active   TINYINT(1)    DEFAULT 1,
  created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO quizzes (title, description, type, url) VALUES
('Psychometric Evaluation',   'Understand your personality and aptitude',        'google_form', 'https://forms.gle/yourlinkhere1'),
('Skills & Interest Survey',  'Identify your strengths and career interests',    'google_form', 'https://forms.gle/yourlinkhere2');

-- ---------------------------------------------------------------
-- Feedback
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS feedback (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT           NULL,
  name       VARCHAR(100),
  email      VARCHAR(150),
  rating     TINYINT       DEFAULT 5,
  subject    VARCHAR(200),
  message    TEXT          NOT NULL,
  status     ENUM('new','read','responded') DEFAULT 'new',
  created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_fb_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Contact Requests
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS contact_requests (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT           NULL,
  name       VARCHAR(100),
  email      VARCHAR(150),
  phone      VARCHAR(20),
  subject    VARCHAR(200),
  message    TEXT          NOT NULL,
  status     ENUM('new','in_progress','resolved') DEFAULT 'new',
  created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cr_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
