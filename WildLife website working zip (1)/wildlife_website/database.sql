-- ============================================================
-- Wildlife Awareness & Protection Portal — Database Schema
-- Database: wildlife_portal
-- ============================================================

-- Drop and recreate to avoid tablespace conflicts on re-import
DROP DATABASE IF EXISTS wildlife_portal;
CREATE DATABASE wildlife_portal
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE wildlife_portal;

-- ============================================================
-- TABLE: users (admin accounts)
-- ============================================================

DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(150),
    role ENUM('admin','moderator') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin login
-- username: admin
-- password: admin123

INSERT INTO users (username, password, email, role) VALUES
('admin', '$2y$10$n/KxBHJnMIXx92mD5oBkuOzWlupV8xsCVKVKJ2FmmzCH7H1yvz3JO', 'admin@wildlifeportal.com', 'admin');

-- ============================================================
-- TABLE: wildlife_reports
-- ============================================================

CREATE TABLE wildlife_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    phone VARCHAR(20),
    location VARCHAR(200) NOT NULL,
    issue_type ENUM(
        'injured_animal',
        'illegal_hunting',
        'wildlife_trafficking',
        'forest_destruction',
        'animal_sighting'
    ) NOT NULL,
    priority ENUM(
        'low',
        'medium',
        'high',
        'critical'
    ) NOT NULL DEFAULT 'medium',
    description TEXT NOT NULL,
    image_path VARCHAR(255),
    status ENUM(
        'pending',
        'investigating',
        'resolved'
    ) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Sample wildlife reports

INSERT INTO wildlife_reports 
(report_id, name, email, phone, location, issue_type, priority, description, status) 
VALUES
('WRP1001', 'Rajan Kumar', 'rajan@example.com', '9876543210', 'Corbett, Uttarakhand', 'injured_animal', 'high', 'Found an injured deer near the main highway with a broken leg.', 'investigating'),

('WRP1002', 'Priya Sharma', 'priya@example.com', '9123456789', 'Ranthambore, Rajasthan', 'illegal_hunting', 'critical', 'Saw poachers setting traps near the forest boundary at night.', 'pending'),

('WRP1003', 'Amit Verma', 'amit@example.com', '9654321098', 'Kaziranga, Assam', 'animal_sighting', 'low', 'Spotted a wild elephant near the village outskirts early morning.', 'resolved');

-- ============================================================
-- TABLE: gallery
-- ============================================================

CREATE TABLE gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    animal_name VARCHAR(150) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    added_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Sample gallery entries

INSERT INTO gallery (animal_name, image_path, description, category) VALUES

('Bengal Tiger',
'images/tiger_1773248948516.png',
'The Bengal Tiger is the national animal of India, the world''s most numerous tiger subspecies.',
'Mammals'),

('Asian Elephant',
'images/elephant_1773248966283.png',
'Asian Elephants are the largest land animals in Asia, revered in many cultures.',
'Mammals'),

('Indian Leopard',
'images/leopard_1773248983449.png',
'The Indian Leopard is a vulnerable subspecies native to the Indian subcontinent.',
'Mammals'),

('Indian Peacock',
'images/peacock_1773249004822.png',
'The Indian Peacock is the national bird of India, celebrated for its vibrant plumage.',
'Birds'),

('Blackbuck',
'images/blackbuck_1773249037040.png',
'The Blackbuck is an antelope native to India, known for its spiraling horns and incredible speed.',
'Mammals'),

('Indian Rhinoceros',
'images/rhino_1773249054593.png',
'The greater one-horned rhinoceros is found mainly in Assam — a conservation success story.',
'Mammals'),

('Great Hornbill',
'images/hornbill_1773249074788.png',
'The Great Hornbill has a large yellow and black casque above its massive bill.',
'Birds'),

('Gharial',
'images/gharial_1773249094891.png',
'The Gharial is a critically endangered crocodilian found in rivers of the Indian subcontinent.',
'Reptiles');

-- ============================================================
-- TABLE: feedback
-- ============================================================

CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Sample feedback

INSERT INTO feedback (name, email, message) VALUES

('Sunita Rao', 'sunita@example.com', 'This portal is wonderful. It has greatly increased my awareness about wildlife issues.'),

('Manoj Tiwari', 'manoj@example.com', 'I reported a poaching incident and the authorities responded quickly. Thank you!');

-- ============================================================
-- TABLE: articles
-- ============================================================

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image_path VARCHAR(255),
    category VARCHAR(100),
    author_id INT,
    published TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Sample wildlife articles

INSERT INTO articles (title, content, image_path, category) VALUES

('Protecting Bengal Tiger Habitat',
'India is home to more than 70% of the world wild tigers. Conservation efforts have increased tiger numbers from 1411 in 2006 to over 3000 today. Project Tiger, launched in 1973, has been the cornerstone of these efforts.',
'images/tiger.jpg',
'Conservation'),

('Elephant Corridors in India',
'Elephant corridors are narrow strips of land that connect two large habitats. India has identified 101 elephant corridors which are crucial for genetic diversity and migration.',
'images/elephant.jpg',
'Habitat');