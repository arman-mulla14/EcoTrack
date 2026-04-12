CREATE DATABASE IF NOT EXISTS ecotrack;
USE ecotrack;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS dustbins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    location VARCHAR(255) NOT NULL,
    status ENUM('Empty', 'Filled', 'Ready to Collect') DEFAULT 'Empty',
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    waste_category VARCHAR(100),
    description TEXT,
    location VARCHAR(255),
    image_path VARCHAR(255),
    status ENUM('Processing', 'Approved', 'Rejected') DEFAULT 'Processing',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    request_type ENUM('New Dustbin', 'Environmental Cleaning') NOT NULL,
    description TEXT,
    location VARCHAR(255),
    image_path VARCHAR(255),
    status ENUM('Pending', 'Under Survey', 'Approved', 'Completed', 'Rejected') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    rating INT CHECK(rating >= 1 AND rating <= 5),
    comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert an admin user (password: admin123)
INSERT INTO users (full_name, email, password, phone, role) 
VALUES ('System Admin', 'admin@ecotrack.com', '$2y$10$w6yZ.o.QJ7z5Y1w8i4XgP.T//GqT7qN8V4/eLkT5i0b/yY/8V.5XW', '1234567890', 'admin')
ON DUPLICATE KEY UPDATE id=id;

-- Insert dummy dustbins
INSERT INTO dustbins (location, status) VALUES 
('Main Square, Kadoli', 'Empty'),
('Market Area, Kadoli', 'Filled'),
('School Road, Kadoli', 'Ready to Collect'),
('Panchayat Office', 'Empty');
