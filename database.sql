-- Database schema for BlueWave CMS
-- Run this script in your MySQL server to create required tables and seed sample data.

-- Create database
CREATE DATABASE IF NOT EXISTS cms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cms_db;

-- Disable foreign key checks to avoid dependency errors
SET FOREIGN_KEY_CHECKS = 0;

-- Drop tables if they exist (in correct order)
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- Enable foreign key checks again
SET FOREIGN_KEY_CHECKS = 1;

-- ========================
-- USERS TABLE
-- ========================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('Super Admin', 'Admin', 'Editor', 'Viewer') NOT NULL DEFAULT 'Viewer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================
-- CATEGORIES TABLE
-- ========================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================
-- POSTS TABLE
-- ========================
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category_id INT NOT NULL,
    image VARCHAR(255),
    content MEDIUMTEXT NOT NULL,
    author VARCHAR(120) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- ========================
-- COMMENTS TABLE
-- ========================
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);

-- ========================
-- SEED SAMPLE DATA
-- ========================

-- Insert default admin
INSERT INTO users (username, email, password, role) VALUES
('superadmin', 'admin@example.com', 
'$2y$10$wVWajN9zeps2sonMSKcwk.X38qRAjPR9U1FVLtZL1NVr7DiIP9N6S', 
'Super Admin');
-- Password: Admin@123

-- Insert default categories
INSERT INTO categories (name) VALUES
('Technology'),
('Business'),
('Design'),
('Lifestyle');

-- Insert sample posts
INSERT INTO posts (title, category_id, image, content, author) VALUES
('Welcome to BlueWave CMS', 1, NULL, 
'<p>BlueWave CMS is a modern and responsive content management system built with PHP, MySQL, Bootstrap, and JavaScript. Use this sample post to explore the features and start publishing your own stories.</p><p>#bluewave #cms</p>', 
'superadmin'),
('Design Trends for 2025', 3, NULL, 
'<p>Stay ahead with the latest design trends for 2025. This article highlights the most exciting directions in UI/UX and branding.</p><p>#design #creative</p>', 
'superadmin');

-- Insert sample comments
INSERT INTO comments (post_id, name, comment) VALUES
(1, 'Alex Johnson', 'Excited to see what we can build with BlueWave CMS!'),
(2, 'Taylor Smith', 'Great insights on the upcoming design trends.');
