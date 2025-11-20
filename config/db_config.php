<?php
/**
 * Home Stock Management System
 * Database Configuration File
 * 
 * Edit these settings to match your database credentials
 */

// Database Host
define('DB_HOST', 'localhost');

// Database User
define('DB_USER', 'root');

// Database Password (empty for default XAMPP)
define('DB_PASS', '');

// Database Name
define('DB_NAME', 'home_stock_db');

// Create connection using MySQLi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error . 
        "<br><br><strong>To fix this:</strong>" .
        "<br>1. Make sure MySQL is running" .
        "<br>2. Check database credentials in this file" .
        "<br>3. Ensure the database 'home_stock_db' has been created using the schema.sql file" .
        "<br>4. If using different credentials, update them in config/db_config.php");
}

// Set charset to utf8 for proper text handling
$conn->set_charset("utf8");
?>
