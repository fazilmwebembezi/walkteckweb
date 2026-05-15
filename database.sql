-- =====================================================
-- WALKTECH COMPUTER SERVICES - DATABASE SETUP
-- =====================================================
-- Compatible with MySQL / MariaDB (XAMPP default)
-- =====================================================

-- Step 1: Create the database (if not exists)
CREATE DATABASE IF NOT EXISTS walktech_db;
USE walktech_db;

-- =====================================================
-- TABLE 1: users (for login and registration)
-- =====================================================
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE 2: repair_requests (for customer repair orders)
-- =====================================================
DROP TABLE IF EXISTS repair_requests;
CREATE TABLE repair_requests (
    id INT(11) NOT NULL AUTO_INCREMENT,
    user_id INT(11) DEFAULT NULL,
    device_type VARCHAR(100) NOT NULL,
    issue_description TEXT NOT NULL,
    status ENUM('pending', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending',
    estimated_cost DECIMAL(10,2) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE 3: contact_messages (for contact form submissions)
-- =====================================================
DROP TABLE IF EXISTS contact_messages;
CREATE TABLE contact_messages (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- SAMPLE DATA (for testing purposes)
-- =====================================================

-- Admin account
-- Email: admin@walktech.ug
-- Password: admin123
INSERT INTO users (fullname, email, password, phone, role) VALUES
('Admin WalkTech', 'admin@walktech.ug', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0771123456', 'admin');

-- Customer account
-- Email: customer@walktech.ug
-- Password: customer123
INSERT INTO users (fullname, email, password, phone, role) VALUES
('John Doe', 'customer@walktech.ug', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0788123456', 'customer');

-- Sample repair requests
INSERT INTO repair_requests (user_id, device_type, issue_description, status, estimated_cost) VALUES
(2, 'HP Laptop', 'Screen cracked and laptop not turning on properly', 'in_progress', 150.00),
(2, 'Dell Desktop', 'Computer is very slow, needs virus removal and RAM upgrade', 'pending', 85.00),
(2, 'MacBook Pro', 'Battery draining fast and keyboard issues', 'completed', 120.00);

-- Sample contact messages
INSERT INTO contact_messages (name, email, phone, message, is_read) VALUES
('Test User', 'test@example.com', '0700111222', 'My computer is making strange noises. Please help!', 0),
('Sarah Johnson', 'sarah@email.com', '0755123456', 'I need urgent data recovery on my external hard drive.', 0);

-- =====================================================
-- VERIFICATION QUERIES (run these to check your setup)
-- =====================================================

-- Check all users
SELECT id, fullname, email, role FROM users;

-- Check repair requests
SELECT * FROM repair_requests;

-- Check contact messages
SELECT * FROM contact_messages;

-- =====================================================
-- END OF DATABASE SETUP
-- =====================================================