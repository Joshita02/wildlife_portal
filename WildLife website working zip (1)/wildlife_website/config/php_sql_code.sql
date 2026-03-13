-- =========================================
-- Wildlife Awareness & Protection Portal
-- Complete Database Setup
-- =========================================

DROP DATABASE IF EXISTS wildlife_portal;
CREATE DATABASE wildlife_portal;
USE wildlife_portal;

-- =========================================
-- USERS TABLE
-- =========================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin User
INSERT INTO users (username, password, email)
VALUES (
    'admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin@wildlife.local'
);

-- Password = admin123


-- =========================================
-- WILDLIFE REPORTS TABLE
-- =========================================

CREATE TABLE wildlife_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    location VARCHAR(150) NOT NULL,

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
    ) DEFAULT 'medium',

    description TEXT NOT NULL,

    image_path VARCHAR(255),

    status ENUM(
        'pending',
        'investigating',
        'resolved'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
);


-- =========================================
-- SPECIES TABLE
-- =========================================

CREATE TABLE species (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    latin_name VARCHAR(150),
    description TEXT,
    habitat VARCHAR(150),
    population VARCHAR(100),
    conservation_status VARCHAR(100),
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- =========================================
-- GALLERY TABLE
-- =========================================

CREATE TABLE gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    animal_name VARCHAR(100) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    added_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE SET NULL
);


-- =========================================
-- FEEDBACK TABLE
-- =========================================

CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- =========================================
-- SAMPLE SPECIES DATA
-- =========================================

INSERT INTO species (name, latin_name, habitat, population, conservation_status)
VALUES
('Bengal Tiger', 'Panthera tigris tigris', 'Forests and grasslands', 'Approx 2500', 'Endangered'),
('Asian Elephant', 'Elephas maximus', 'Tropical forests', 'Approx 40000', 'Endangered'),
('Indian Leopard', 'Panthera pardus fusca', 'Forests and hills', 'Unknown', 'Vulnerable'),
('Indian Peacock', 'Pavo cristatus', 'Open forests and farmland', 'Stable', 'Least Concern'),
('Blackbuck', 'Antilope cervicapra', 'Grasslands', 'Increasing', 'Near Threatened');


-- =========================================
-- SAMPLE GALLERY DATA
-- =========================================

INSERT INTO gallery (animal_name, image_path, description, category)
VALUES
('Bengal Tiger', 'images/tiger.jpg', 'The Bengal tiger is the national animal of India.', 'Big Cats'),
('Asian Elephant', 'images/elephant.jpg', 'Asian elephants are highly intelligent mammals.', 'Mammals'),
('Indian Peacock', 'images/peacock.jpg', 'The Indian peacock is the national bird of India.', 'Birds');


-- =========================================
-- PERFORMANCE INDEXES
-- =========================================

CREATE INDEX idx_reports_status ON wildlife_reports(status);
CREATE INDEX idx_reports_priority ON wildlife_reports(priority);
CREATE INDEX idx_reports_issue ON wildlife_reports(issue_type);