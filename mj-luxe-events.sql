CREATE DATABASE IF NOT EXISTS mj_luxe_events;
USE mj_luxe_events;

-- Drop tables in correct order (child tables first)
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS planners;
DROP TABLE IF EXISTS users;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user', 'event_planner') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_name VARCHAR(100),
    event_name VARCHAR(200) NOT NULL,
    event_date DATE NOT NULL,
    theme_colors VARCHAR(100),
    amount_paid DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'KES',
    status ENUM('pending', 'approved', 'completed', 'cancelled') DEFAULT 'pending',
    receipt_no VARCHAR(50) UNIQUE,
    approved_planner_id INT NULL,
    planner_name VARCHAR(100),
    planner_mobile VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Event Planners profile
CREATE TABLE IF NOT EXISTS planners (
    user_id INT PRIMARY KEY,
    mobile VARCHAR(20),
    is_available BOOLEAN DEFAULT FALSE,
    tasks_accepted TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample Data
INSERT INTO users (name, email, password, role) VALUES 
('Admin John', 'admin@mjluxe.com', MD5('admin123'), 'admin'),
('Sarah Wilson', 'sarah@example.com', MD5('user123'), 'user'),
('Mike Thompson', 'planner@mjluxe.com', MD5('planner123'), 'event_planner');

INSERT INTO planners (user_id, mobile, is_available, tasks_accepted) VALUES 
(3, '+254 712 345 678', TRUE, '[]');