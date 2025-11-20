#!/bin/bash
# Home Stock Management System - Automated Setup Script
# This script will help you set up the database and tables

echo "==============================================="
echo "Home Stock Management System - Setup"
echo "==============================================="
echo ""

# Check if MySQL is running
echo "Checking MySQL status..."
# For Windows, we'll show manual instructions instead

echo ""
echo "STEP 1: Make sure XAMPP is running"
echo "========================================="
echo "1. Open XAMPP Control Panel"
echo "2. Click 'Start' next to MySQL"
echo "3. Click 'Start' next to Apache"
echo "4. Wait for both to show green"
echo ""
echo "Press Enter when XAMPP is running..."
read

# Create a temporary PHP script to set up the database
php_setup_script='<?php
// Database Setup Script
echo "Setting up Home Stock Management System...\n";

// Database connection without selecting a database yet
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error . "\n");
}

echo "✓ Connected to MySQL server\n";

// Create database
echo "Creating database...\n";
$createDb = "CREATE DATABASE IF NOT EXISTS home_stock_db";
if ($conn->query($createDb) === TRUE) {
    echo "✓ Database created successfully\n";
} else {
    echo "✗ Error creating database: " . $conn->error . "\n";
    exit(1);
}

// Select database
$conn->select_db("home_stock_db");

// Read schema file
$schemaFile = __DIR__ . "/database/schema.sql";
if (!file_exists($schemaFile)) {
    echo "✗ Schema file not found: " . $schemaFile . "\n";
    exit(1);
}

$schemaContent = file_get_contents($schemaFile);

// Split and execute statements
$statements = explode(";\n", $schemaContent);

$tableCount = 0;
foreach ($statements as $statement) {
    $statement = trim($statement);
    if (!empty($statement)) {
        if ($conn->query($statement) === FALSE) {
            echo "✗ Error: " . $conn->error . "\n";
        } else {
            if (stripos($statement, "CREATE TABLE") === 0) {
                $tableCount++;
                preg_match("/CREATE TABLE.*?`?(\w+)`?/i", $statement, $matches);
                if (isset($matches[1])) {
                    echo "✓ Created table: " . $matches[1] . "\n";
                }
            }
        }
    }
}

echo "\n✓ Database setup completed!\n";
echo "✓ Created " . $tableCount . " tables\n";

$conn->close();
echo "\nSetup finished successfully!\n";
?>'

# Save and run the PHP script
echo ""
echo "STEP 2: Running database setup..."
echo "========================================="
echo "$php_setup_script" > setup_db.php
php setup_db.php
SETUP_RESULT=$?

# Clean up
rm -f setup_db.php

if [ $SETUP_RESULT -eq 0 ]; then
    echo ""
    echo "✓ SUCCESS! Your system is ready."
else
    echo ""
    echo "✗ Setup encountered an error."
    echo "Please follow the manual setup instructions below."
fi

echo ""
echo "STEP 3: Access your application"
echo "========================================="
echo "1. Open your web browser"
echo "2. Go to: http://localhost/home"
echo "3. Login with:"
echo "   Username: admin"
echo "   Password: admin123"
echo "   Role: Administrator"
echo ""
