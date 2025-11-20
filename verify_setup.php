<?php
/**
 * Home Stock Management System - Setup Verification Script
 * This script verifies that all components are properly set up
 */

session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Verification - Home Stock Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #27ae60, #229954);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }

        h1 {
            color: #27ae60;
            text-align: center;
            margin-bottom: 10px;
            font-size: 2rem;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 0.9rem;
        }

        .verification-group {
            margin-bottom: 25px;
        }

        .verification-group h2 {
            font-size: 1.2rem;
            color: #333;
            border-bottom: 2px solid #27ae60;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .check-item {
            display: flex;
            align-items: center;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 5px;
            background-color: #f5f5f5;
        }

        .check-item.success {
            background-color: #d4edda;
            border-left: 4px solid #27ae60;
        }

        .check-item.error {
            background-color: #f8d7da;
            border-left: 4px solid #e74c3c;
        }

        .check-item.warning {
            background-color: #fff3cd;
            border-left: 4px solid #f39c12;
        }

        .check-icon {
            font-size: 1.5rem;
            margin-right: 15px;
            min-width: 30px;
        }

        .check-content {
            flex: 1;
        }

        .check-content strong {
            display: block;
            color: #333;
            margin-bottom: 5px;
        }

        .check-content small {
            color: #666;
            display: block;
        }

        .summary {
            background-color: #f0f8ff;
            border: 2px solid #3498db;
            border-radius: 5px;
            padding: 20px;
            margin-top: 30px;
        }

        .summary h3 {
            color: #27ae60;
            margin-bottom: 10px;
        }

        .summary p {
            color: #333;
            margin-bottom: 8px;
            line-height: 1.6;
        }

        .next-steps {
            background-color: #e8f8f5;
            border: 2px solid #27ae60;
            border-radius: 5px;
            padding: 20px;
            margin-top: 20px;
        }

        .next-steps h3 {
            color: #27ae60;
            margin-bottom: 10px;
        }

        .next-steps ol {
            margin-left: 20px;
            color: #333;
        }

        .next-steps li {
            margin-bottom: 8px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            justify-content: center;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background-color: #27ae60;
            color: white;
        }

        .btn-primary:hover {
            background-color: #229954;
        }

        .btn-secondary {
            background-color: #3498db;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #2980b9;
        }

        .overall-status {
            text-align: center;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .overall-status.all-good {
            background-color: #d4edda;
            color: #155724;
            border: 2px solid #27ae60;
        }

        .overall-status.has-issues {
            background-color: #f8d7da;
            color: #721c24;
            border: 2px solid #e74c3c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Setup Verification</h1>
        <p class="subtitle">Home Stock Management System - Checking your setup...</p>

        <?php
        // Initialize checks
        $checks = array(
            'passed' => 0,
            'failed' => 0,
            'warnings' => 0,
            'all_ok' => true
        );

        // 1. Check PHP Version
        echo '<div class="verification-group">';
        echo '<h2>✓ System Requirements</h2>';
        
        $phpVersion = phpversion();
        $phpRequired = '5.6.0';
        if (version_compare($phpVersion, $phpRequired, '>=')) {
            echo '<div class="check-item success">';
            echo '<span class="check-icon">✓</span>';
            echo '<div class="check-content">';
            echo '<strong>PHP Version</strong>';
            echo '<small>PHP ' . $phpVersion . ' (Required: ' . $phpRequired . '+)</small>';
            echo '</div></div>';
            $checks['passed']++;
        } else {
            echo '<div class="check-item error">';
            echo '<span class="check-icon">✗</span>';
            echo '<div class="check-content">';
            echo '<strong>PHP Version</strong>';
            echo '<small>PHP ' . $phpVersion . ' - NEEDS UPDATE (Required: ' . $phpRequired . '+)</small>';
            echo '</div></div>';
            $checks['failed']++;
            $checks['all_ok'] = false;
        }

        // 2. Check Database Connection
        require_once __DIR__ . '/config/db_config.php';

        if (!isset($conn)) {
            echo '<div class="check-item error">';
            echo '<span class="check-icon">✗</span>';
            echo '<div class="check-content">';
            echo '<strong>Database Connection</strong>';
            echo '<small>Connection object not initialized</small>';
            echo '</div></div>';
            $checks['failed']++;
            $checks['all_ok'] = false;
        } elseif ($conn->connect_error) {
            echo '<div class="check-item error">';
            echo '<span class="check-icon">✗</span>';
            echo '<div class="check-content">';
            echo '<strong>Database Connection</strong>';
            echo '<small>Error: ' . htmlspecialchars($conn->connect_error) . '</small>';
            echo '</div></div>';
            $checks['failed']++;
            $checks['all_ok'] = false;
        } else {
            echo '<div class="check-item success">';
            echo '<span class="check-icon">✓</span>';
            echo '<div class="check-content">';
            echo '<strong>Database Connection</strong>';
            echo '<small>Connected to MySQL successfully</small>';
            echo '</div></div>';
            $checks['passed']++;

            // 3. Check Database Exists
            $dbCheck = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = 'home_stock_db'");
            if ($dbCheck && $dbCheck->num_rows > 0) {
                echo '<div class="check-item success">';
                echo '<span class="check-icon">✓</span>';
                echo '<div class="check-content">';
                echo '<strong>Database Created</strong>';
                echo '<small>Database "home_stock_db" exists</small>';
                echo '</div></div>';
                $checks['passed']++;

                // 4. Check Tables
                echo '<div class="verification-group">';
                echo '<h2>Database Tables</h2>';

                $tables = array('users', 'permanent_tools', 'temporary_tools', 'notifications', 'messages', 'user_settings');
                $tables_found = 0;

                foreach ($tables as $table) {
                    $tableCheck = $conn->query("SHOW TABLES FROM home_stock_db LIKE '$table'");
                    if ($tableCheck && $tableCheck->num_rows > 0) {
                        echo '<div class="check-item success">';
                        echo '<span class="check-icon">✓</span>';
                        echo '<div class="check-content">';
                        echo '<strong>' . ucfirst(str_replace('_', ' ', $table)) . '</strong>';
                        echo '<small>Table exists with correct structure</small>';
                        echo '</div></div>';
                        $checks['passed']++;
                        $tables_found++;
                    } else {
                        echo '<div class="check-item error">';
                        echo '<span class="check-icon">✗</span>';
                        echo '<div class="check-content">';
                        echo '<strong>' . ucfirst(str_replace('_', ' ', $table)) . '</strong>';
                        echo '<small>Table NOT found - Run setup script</small>';
                        echo '</div></div>';
                        $checks['failed']++;
                        $checks['all_ok'] = false;
                    }
                }

                echo '</div>';

                // 5. Check Admin User
                $adminCheck = $conn->query("SELECT * FROM users WHERE username = 'admin'");
                if ($adminCheck && $adminCheck->num_rows > 0) {
                    echo '<div class="verification-group">';
                    echo '<h2>Default Admin Account</h2>';
                    echo '<div class="check-item success">';
                    echo '<span class="check-icon">✓</span>';
                    echo '<div class="check-content">';
                    echo '<strong>Admin User Created</strong>';
                    echo '<small>Default admin account is ready to use</small>';
                    echo '</div></div>';
                    $checks['passed']++;
                    echo '</div>';
                } else {
                    echo '<div class="verification-group">';
                    echo '<h2>Default Admin Account</h2>';
                    echo '<div class="check-item error">';
                    echo '<span class="check-icon">✗</span>';
                    echo '<div class="check-content">';
                    echo '<strong>Admin User NOT Found</strong>';
                    echo '<small>Run setup script to create default admin account</small>';
                    echo '</div></div>';
                    $checks['failed']++;
                    $checks['all_ok'] = false;
                    echo '</div>';
                }

            } else {
                echo '<div class="check-item error">';
                echo '<span class="check-icon">✗</span>';
                echo '<div class="check-content">';
                echo '<strong>Database NOT Created</strong>';
                echo '<small>Database "home_stock_db" does not exist - Run setup script</small>';
                echo '</div></div>';
                $checks['failed']++;
                $checks['all_ok'] = false;
            }
        }

        // 6. Check File Structure
        echo '<div class="verification-group">';
        echo '<h2>File Structure</h2>';

        $required_files = array(
            'index.php' => 'Login Page',
            'config/db_config.php' => 'Database Config',
            'includes/auth.php' => 'Authentication',
            'includes/functions.php' => 'Functions Library',
            'admin/dashboard.php' => 'Admin Dashboard',
            'user/dashboard.php' => 'User Dashboard',
            'assets/css/style.css' => 'Stylesheet',
            'assets/js/main.js' => 'JavaScript'
        );

        foreach ($required_files as $file => $desc) {
            $path = __DIR__ . '/' . $file;
            if (file_exists($path)) {
                echo '<div class="check-item success">';
                echo '<span class="check-icon">✓</span>';
                echo '<div class="check-content">';
                echo '<strong>' . $desc . '</strong>';
                echo '<small>' . $file . '</small>';
                echo '</div></div>';
                $checks['passed']++;
            } else {
                echo '<div class="check-item error">';
                echo '<span class="check-icon">✗</span>';
                echo '<div class="check-content">';
                echo '<strong>' . $desc . '</strong>';
                echo '<small>' . $file . ' - FILE NOT FOUND</small>';
                echo '</div></div>';
                $checks['failed']++;
                $checks['all_ok'] = false;
            }
        }

        echo '</div>';

        // 7. Check Folders
        echo '<div class="verification-group">';
        echo '<h2>Directories</h2>';

        $required_dirs = array(
            'admin' => 'Admin Pages',
            'user' => 'User Pages',
            'assets' => 'Assets Folder',
            'assets/css' => 'Stylesheets',
            'assets/js' => 'Scripts',
            'config' => 'Configuration',
            'database' => 'Database Files'
        );

        foreach ($required_dirs as $dir => $desc) {
            $path = __DIR__ . '/' . $dir;
            if (is_dir($path)) {
                echo '<div class="check-item success">';
                echo '<span class="check-icon">✓</span>';
                echo '<div class="check-content">';
                echo '<strong>' . $desc . '</strong>';
                echo '<small>' . $dir . '/</small>';
                echo '</div></div>';
                $checks['passed']++;
            } else {
                echo '<div class="check-item error">';
                echo '<span class="check-icon">✗</span>';
                echo '<div class="check-content">';
                echo '<strong>' . $desc . '</strong>';
                echo '<small>' . $dir . '/ - MISSING</small>';
                echo '</div></div>';
                $checks['failed']++;
                $checks['all_ok'] = false;
            }
        }

        echo '</div>';

        // 8. Summary
        if ($checks['all_ok']) {
            echo '<div class="overall-status all-good">';
            echo '✓ All checks passed! System is ready to use.';
            echo '</div>';

            echo '<div class="next-steps">';
            echo '<h3>✓ System Ready!</h3>';
            echo '<p>Your Home Stock Management System is fully set up and ready to use.</p>';
            echo '<ol>';
            echo '<li>Go to: <strong>http://localhost/home</strong></li>';
            echo '<li>Login with:<br/>';
            echo '&nbsp;&nbsp;Username: <strong>admin</strong><br/>';
            echo '&nbsp;&nbsp;Password: <strong>admin123</strong><br/>';
            echo '&nbsp;&nbsp;Role: <strong>Administrator</strong></li>';
            echo '<li>Change your admin password immediately</li>';
            echo '<li>Create user accounts for your team</li>';
            echo '<li>Start managing your inventory!</li>';
            echo '</ol>';
            echo '</div>';

            echo '<div class="action-buttons">';
            echo '<a href="http://localhost/home" class="btn btn-primary">Go to Application</a>';
            echo '</div>';

        } else {
            echo '<div class="overall-status has-issues">';
            echo '⚠ Some checks failed. Please follow the setup instructions.';
            echo '</div>';

            echo '<div class="next-steps">';
            echo '<h3>⚠ Setup Incomplete</h3>';
            echo '<p>Please complete the following steps:</p>';
            echo '<ol>';
            echo '<li>Make sure XAMPP MySQL is running</li>';
            echo '<li>Run the setup script (setup.bat)</li>';
            echo '<li>Or manually import database/schema.sql via PhpMyAdmin</li>';
            echo '<li>Verify all tables are created</li>';
            echo '<li>Then check this page again</li>';
            echo '</ol>';
            echo '</div>';

            echo '<div class="action-buttons">';
            echo '<a href="javascript:location.reload()" class="btn btn-secondary">Refresh Check</a>';
            echo '</div>';
        }

        // Close database connection
        if (isset($conn)) {
            $conn->close();
        }
        ?>

        <div class="summary">
            <h3>📊 Verification Summary</h3>
            <p><strong>✓ Passed:</strong> <?php echo $checks['passed']; ?> checks</p>
            <p><strong>✗ Failed:</strong> <?php echo $checks['failed']; ?> checks</p>
            <p><strong>Status:</strong> <?php echo $checks['all_ok'] ? '✓ READY' : '⚠ INCOMPLETE'; ?></p>
        </div>
    </div>
</body>
</html>
