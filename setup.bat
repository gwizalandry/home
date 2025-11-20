@echo off
REM Home Stock Management System - Windows Setup Script
REM This batch file helps you set up the database

setlocal enabledelayedexpansion

echo ===============================================
echo Home Stock Management System - Windows Setup
echo ===============================================
echo.

echo IMPORTANT: Make sure XAMPP is running!
echo.
echo Steps:
echo 1. Open XAMPP Control Panel (C:\xampp\xampp-control.exe)
echo 2. Click 'Start' next to MySQL
echo 3. Click 'Start' next to Apache
echo 4. Wait for both to show green
echo.
pause

echo.
echo STEP 1: Setting up database...
echo ===============================================

REM Check if PHP is in PATH, if not use XAMPP's PHP
set PHP_PATH=C:\xampp\php\php.exe
if not exist "%PHP_PATH%" (
    echo Error: PHP not found at %PHP_PATH%
    echo Please ensure XAMPP is installed correctly
    pause
    exit /b 1
)

REM Create a temporary PHP setup script
(
echo ^<?php
echo // Auto-setup database script
echo $servername = "localhost";
echo $username = "root";
echo $password = "";
echo $dbname = "home_stock_db";
echo.
echo // Create connection
echo $conn = new mysqli($servername, $username, $password^);
echo.
echo // Check connection
echo if ($conn-^>connect_error^) {
echo     die("Connection failed: " . $conn-^>connect_error . PHP_EOL^);
echo }
echo echo "Connected to MySQL server successfully!" . PHP_EOL;
echo.
echo // Create database
echo $sql = "CREATE DATABASE IF NOT EXISTS home_stock_db";
echo if ($conn-^>query($sql^) === TRUE^) {
echo     echo "Database created successfully!" . PHP_EOL;
echo } else {
echo     echo "Error creating database: " . $conn-^>error . PHP_EOL;
echo }
echo.
echo // Select database
echo $conn-^>select_db("home_stock_db"^);
echo.
echo // Read SQL schema
echo $schemaFile = __DIR__ . "\database\schema.sql";
echo $sql = file_get_contents($schemaFile^);
echo.
echo // Execute schema
echo if ($conn-^>multi_query($sql^) === TRUE^) {
echo     echo "All tables created successfully!" . PHP_EOL;
echo } else {
echo     echo "Error: " . $conn-^>error . PHP_EOL;
echo }
echo.
echo $conn-^>close(^);
echo echo "Setup complete!" . PHP_EOL;
echo ?^>
) > temp_setup.php

REM Run the PHP script
echo Running setup script...
"%PHP_PATH%" temp_setup.php

if errorlevel 1 (
    echo Error during setup
    pause
    exit /b 1
)

REM Clean up
del temp_setup.php

echo.
echo ===============================================
echo STEP 2: Access your application
echo ===============================================
echo.
echo 1. Open your web browser
echo 2. Go to: http://localhost/home
echo 3. Login with these credentials:
echo    Username: admin
echo    Password: admin123
echo    Role: Administrator
echo.
echo ===============================================
echo Setup Complete!
echo ===============================================
echo.
pause
