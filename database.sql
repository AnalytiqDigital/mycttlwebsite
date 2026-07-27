-- MYCTTL Database Schema
-- Run this in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS mycttl_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mycttl_db;

-- Team Members
CREATE TABLE IF NOT EXISTS team_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    role VARCHAR(150) NOT NULL,
    bio TEXT,
    full_bio TEXT,
    image_url VARCHAR(500) DEFAULT 'assets/images/placeholder.jpg',
    linkedin VARCHAR(255) DEFAULT NULL,
    twitter VARCHAR(255) DEFAULT NULL,
    email VARCHAR(150) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Gallery Images
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_url VARCHAR(500) NOT NULL,
    title VARCHAR(200) DEFAULT NULL,
    alt_text VARCHAR(200) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Blog Posts
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    excerpt TEXT,
    content LONGTEXT,
    image_url VARCHAR(500) DEFAULT NULL,
    category VARCHAR(100) DEFAULT 'General',
    published_at DATE DEFAULT NULL,
    is_published TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Products / Collections
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    category VARCHAR(100) DEFAULT 'awards',
    image_url VARCHAR(500) DEFAULT NULL,
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Site Settings (key-value)
CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Seed Team Members
INSERT INTO team_members (name, role, bio, full_bio, image_url, linkedin, email, sort_order) VALUES
('Evelyn Adikwu', 'Founder, MD & CEO', 
 'Over 15 years guiding MYCTTL\'s aesthetic vision and premium master-craft excellence.',
 'With over fifteen years of structural design curation expertise, Evelyn guides MYCTTL\'s core aesthetic vision, verifying that every output accurately reflects premium master-craft excellence. She founded MYCTTL in 2012 and has grown it into a multi-branch enterprise serving military institutions, government agencies, Fortune 500 companies and private clients across Nigeria.',
 'assets/images/ADIKWU-EVELYN-Chief-Executive-Officer.jpg',
 'https://www.linkedin.com/in/evelyn-adikwu-acim-a65627ab/', 'info@mycttl.com', 1),

('Chinedu Okoro', 'Head of Operations',
 'Ensures seamless production, logistics and quality control across all MYCTTL branches.',
 'Chinedu oversees production workflows, inventory, quality assurance and logistics across all MYCTTL locations including Army War College, Asokoro Modern Market, Abacha Barracks and NACOLM Lagos. His focus on process excellence ensures on-time delivery of even the largest corporate award runs while maintaining the brand\'s exacting standards.',
 'assets/images/ADIKWU-EVELYN-Chief-Executive-Officer.jpg',
 NULL, 'ops@mycttl.com', 2),

('Amina Bello', 'Creative Director',
 'Leads design strategy for awards, keepsakes and bespoke corporate gift collections.',
 'Amina leads the design studio responsible for optic crystal pyramids, geometric diamond blocks, monogrammed leather goods and all bespoke artisan collections. She translates client briefs into elegant, lasting physical pieces that carry brand meaning for years.',
 'assets/images/ADIKWU-EVELYN-Chief-Executive-Officer.jpg',
 NULL, 'creative@mycttl.com', 3),

('Tunde Adeyemi', 'Client Success Manager',
 'Manages enterprise accounts and ensures every corporate partnership delivers lasting impact.',
 'Tunde is the primary contact for enterprise and government clients. He manages relationship health, project scoping and post-delivery satisfaction so every partnership becomes long-term.',
 'assets/images/ADIKWU-EVELYN-Chief-Executive-Officer.jpg',
 NULL, 'success@mycttl.com', 4);

-- Seed Gallery
INSERT INTO gallery (image_url, title, sort_order) VALUES
('assets/images/banner1.png', 'Corporate Awards', 1),
('assets/images/banner3.png', 'Premium Curation', 2),
('assets/images/banner4.png', 'Artisan Collection', 3),
('assets/images/2.jpg', 'Award Plaques', 4),
('assets/images/8.jpg', 'Custom Plaques', 5),
('assets/images/Flasks.png', 'Corporate Souvenirs', 6),
('assets/images/T-wares (1).jpg', 'Custom Items', 7),
('assets/images/banner_5.png', 'Bespoke Design', 8);

-- Seed Settings
INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'MYCTTL'),
('contact_email', 'info@mycttl.com'),
('contact_phone', '+2348166611881'),
('whatsapp', '2348166611881');
