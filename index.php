<?php
session_start();
// Load database connection (assumes $conn object is created or available)
require_once 'config/db_config.php'; 

// Check for successful database connection
if (!isset($conn) || $conn->connect_error) {
    // Note: In a real environment, you'd log this error instead of dying immediately.
    die("Database connection failed. Please check XAMPP and db_config.php.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($conn)) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $submitted_role = $_POST['role']; // e.g., 'admin' or 'user'

    if (empty($username) || empty($submitted_role)) {
        $error = "Username and role are required!";
    } else {
        // Map the lowercase form value to the database value
        $db_role = ($submitted_role === 'admin') ? 'Administrator' : 'User';

        // 1. Get user from database using the corrected role name
        $query = "SELECT * FROM users WHERE username = ? AND role = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $username, $db_role); 
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // -----------------------------------------------------------
            // *** START OF DEVELOPMENT BYPASS LOGIC (Password Free for Admin Only) ***
            // -----------------------------------------------------------
            $login_successful = false;
            
            // Check if the user is 'admin' AND the submitted role is 'admin'
            if (strtolower($user['username']) === 'admin' && $submitted_role === 'admin') {
                // Bypass the password check for the 'admin' user
                $login_successful = true;
            } else {
                // For all other users, check the password
                if (password_verify($password, $user['password'])) {
                    $login_successful = true;
                }
            }
            // -----------------------------------------------------------
            // *** END OF DEVELOPMENT BYPASS LOGIC ***
            // -----------------------------------------------------------


            if ($login_successful) {
                // 3. Check Account Status
                if ($user['status'] == 'Active') { 
                    
                    // Session Setup
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    
                    // 4. Redirect based on the actual database role
                    if ($user['role'] === 'Administrator') {
                        header("Location: admin/dashboard.php");
                    } else {
                        header("Location: user/dashboard.php");
                    }
                    exit();
                } else {
                    $error = "Your account is inactive. Please contact the administrator.";
                }
            } else {
                $error = "Invalid username or password!"; // Bad password
            }
        } else {
            $error = "Invalid username or password!"; // User/Role combination not found
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Stock Management - Login</title>
    <link rel="stylesheet" href="assets/css/style.css"> 
    <style>
        /* --- Embedded Green Theme CSS --- */
        .login-container { 
            min-height: 100vh; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%); /* Green gradient background */
        }
        .login-box { 
            background-color: #ffffff; 
            padding: 3rem; 
            border-radius: 8px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.2); 
            width: 100%; 
            max-width: 400px;
        }
        .login-box h1 { 
            text-align: center; 
            color: #27ae60; 
            margin-bottom: 2rem; 
            font-size: 2rem; 
        }
        .login-box .form-group { 
            margin-bottom: 1.5rem; 
        }
        .login-box label { 
            color: #333; 
            font-weight: 500; 
        }
        .login-box input, .login-box select { 
            width: 100%; 
            padding: 0.75rem; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            font-size: 1rem; 
        }
        .login-box input:focus, .login-box select:focus { 
            border-color: #27ae60; 
            box-shadow: 0 0 5px rgba(39, 174, 96, 0.3); 
        }
        .btn-login { 
            width: 100%; 
            padding: 0.75rem; 
            background-color: #27ae60; 
            color: #ffffff; 
            border: none; 
            border-radius: 4px; 
            font-size: 1rem; 
            font-weight: 500; 
            cursor: pointer; 
            transition: background-color 0.3s; 
        }
        .btn-login:hover { 
            background-color: #229954; 
        }
        .error-message { 
            background-color: #f8d7da; 
            color: #721c24; 
            padding: 1rem; 
            border-radius: 4px; 
            margin-bottom: 1.5rem; 
            border-left: 4px solid #e74c3c; 
        }
        .info-text { 
            text-align: center; 
            margin-top: 1rem; 
            font-size: 0.9rem; 
            color: #666; 
        }
        .info-text strong { 
            display: block; 
            margin-top: 0.5rem; 
            color: #27ae60; 
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>🏠 Home Stock</h1>
            
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"> </div>

                <div class="form-group">
                    <label for="role">Login As</label>
                    <select id="role" name="role" required>
                        <option value="">-- Select User Type --</option>
                        <option value="admin">Administrator</option>
                        <option value="user">User</option>
                    </select>
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>

            <div class="info-text">
                <strong>Demo/Default Credentials:</strong>
                Username: admin
                <br>Password: (Can be blank for demo login)
                <br>Role: Administrator
                <p>New user? <a href="register.php">Register Here</a></p>
            </div>
        </div>
    </div>
</body>
</html>