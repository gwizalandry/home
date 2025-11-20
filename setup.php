<?php
/**
 * Home Stock Management System - Database Setup Script
 * This script creates the database and all required tables
 * Run this ONCE to initialize the system
 */

// Connection to MySQL without database specified
$conn = new mysqli('localhost', 'root', '');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== Home Stock Management System - Setup Started ===\n\n";

// 1. Create Database
echo "1. Creating database 'home_stock_db'...\n";
$sql = "CREATE DATABASE IF NOT EXISTS home_stock_db";
if ($conn->query($sql) === TRUE) {
    echo "   ✓ Database created successfully!\n\n";
} else {
    echo "   ✗ Error creating database: " . $conn->error . "\n";
    exit;
}

// 2. Select the database
$conn->select_db('home_stock_db');

// 3. Create Tables
echo "2. Creating database tables...\n";

// Users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    profile_picture VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "   ✓ 'users' table created\n";
} else {
    echo "   ✗ Error creating 'users' table: " . $conn->error . "\n";
}

// Permanent Tools table
$sql = "CREATE TABLE IF NOT EXISTS permanent_tools (
    tool_id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(100) NOT NULL,
    date_inserted DATE NOT NULL,
    date_expired DATE,
    cost_of_product DECIMAL(10, 2),
    product_place VARCHAR(100),
    product_person VARCHAR(100),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(user_id)
)";
if ($conn->query($sql) === TRUE) {
    echo "   ✓ 'permanent_tools' table created\n";
} else {
    echo "   ✗ Error creating 'permanent_tools' table: " . $conn->error . "\n";
}

// Temporary Tools table
$sql = "CREATE TABLE IF NOT EXISTS temporary_tools (
    tool_id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(100) NOT NULL,
    date_inserted DATE NOT NULL,
    date_expired DATE,
    cost_of_product DECIMAL(10, 2),
    product_place VARCHAR(100),
    product_person VARCHAR(100),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(user_id)
)";
if ($conn->query($sql) === TRUE) {
    echo "   ✓ 'temporary_tools' table created\n";
} else {
    echo "   ✗ Error creating 'temporary_tools' table: " . $conn->error . "\n";
}

// Notifications table
$sql = "CREATE TABLE IF NOT EXISTS notifications (
    notification_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    action_type ENUM('insert', 'update', 'delete') NOT NULL,
    table_name VARCHAR(50),
    product_name VARCHAR(100),
    description TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
)";
if ($conn->query($sql) === TRUE) {
    echo "   ✓ 'notifications' table created\n";
} else {
    echo "   ✗ Error creating 'notifications' table: " . $conn->error . "\n";
}

// Messages table
$sql = "CREATE TABLE IF NOT EXISTS messages (
    message_id INT PRIMARY KEY AUTO_INCREMENT,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(user_id),
    FOREIGN KEY (receiver_id) REFERENCES users(user_id)
)";
if ($conn->query($sql) === TRUE) {
    echo "   ✓ 'messages' table created\n";
} else {
    echo "   ✗ Error creating 'messages' table: " . $conn->error . "\n";
}

// User Settings table
$sql = "CREATE TABLE IF NOT EXISTS user_settings (
    setting_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    theme ENUM('light', 'dark') DEFAULT 'light',
    notifications_enabled BOOLEAN DEFAULT TRUE,
    language VARCHAR(10) DEFAULT 'en',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
)";
if ($conn->query($sql) === TRUE) {
    echo "   ✓ 'user_settings' table created\n\n";
} else {
    echo "   ✗ Error creating 'user_settings' table: " . $conn->error . "\n";
}

// 4. Insert Default Admin User
echo "3. Creating default admin account...\n";

// Password: admin123 (hashed with bcrypt)
$hashed_password = '$2y$10$YR/nz2mKvd1vDPLIEqxIkeVGJrAG8U8sPdTnKGXE.C3W0YqXEqmq6';

$sql = "INSERT INTO users (username, password, email, full_name, role, status) 
        VALUES ('admin', ?, 'admin@homestockdb.com', 'Administrator', 'admin', 'active')
        ON DUPLICATE KEY UPDATE user_id=user_id";

$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $hashed_password);

if ($stmt->execute()) {
    echo "   ✓ Default admin user created\n";
    echo "      Username: admin\n";
    echo "      Password: admin123\n";
    echo "      Email: admin@homestockdb.com\n\n";
} else {
    echo "   ✗ Error creating admin user: " . $stmt->error . "\n";
}

$stmt->close();

// 5. Create default user settings for admin
$sql = "INSERT INTO user_settings (user_id, theme, notifications_enabled, language)
        VALUES (1, 'light', TRUE, 'en')
        ON DUPLICATE KEY UPDATE user_id=user_id";

if ($conn->query($sql) === TRUE) {
    echo "4. Default settings created for admin user\n\n";
} else {
    echo "4. Error creating default settings: " . $conn->error . "\n";
}

// 6. Summary
echo "=== Setup Complete ===\n\n";
echo "✓ Database 'home_stock_db' created\n";
echo "✓ All 6 tables created successfully\n";
echo "✓ Default admin account created\n\n";
echo "NEXT STEPS:\n";
echo "1. Open your browser and go to: http://localhost/home\n";
echo "2. Login with:\n";
echo "   - Username: admin\n";
echo "   - Password: admin123\n";
echo "   - Role: Administrator\n";
echo "3. After login, change your admin password immediately\n";
echo "4. Create user accounts for your team\n\n";

$conn->close();

echo "Setup script finished.\n";
?>
