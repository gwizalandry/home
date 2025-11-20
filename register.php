<?php
session_start();
// Load configuration and database functions
require_once 'config/db_config.php'; 

// Check if the database connection object ($conn) is valid
if (!isset($conn) || $conn->connect_error) {
    die("Database Connection Failed. Check XAMPP and db_config.php.");
}

$message = '';

if (isset($_POST['register_btn'])) {
    // 1. Sanitize and Validate Input
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Default settings for new user
    // *** FIX: Set role to Administrator for auto-admin registration ***
    $role = 'Administrator'; 
    $status = 'Active';

    // 2. Check for Validation Errors
    if (empty($full_name) || empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = "<p class='message error'>❌ Error: All fields are required!</p>";
    } elseif ($password !== $confirm_password) {
        $message = "<p class='message error'>❌ Error: Passwords do not match! Please check and try again.</p>";
    } elseif (strlen($password) < 6) {
        $message = "<p class='message error'>❌ Error: Password must be at least 6 characters long.</p>";
    } else {
        // 3. Check if username or email already exists
        $check_sql = "SELECT user_id FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "<p class='message error'>❌ Error: Username or Email is already taken.</p>";
            $stmt->close();
        } else {
            $stmt->close();
            
            // 4. Hash the Password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // 5. Insert New Administrator User
            $insert_sql = "INSERT INTO users (username, password, email, full_name, role, status, created_at, updated_at) 
                           VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())";
            
            $stmt_insert = $conn->prepare($insert_sql);
            // The $role variable here is now 'Administrator'
            $stmt_insert->bind_param("ssssss", $username, $hashed_password, $email, $full_name, $role, $status);

            if ($stmt_insert->execute()) {
                // 6. SUCCESS: Account created, now set session and redirect to dashboard
                
                // Retrieve the newly created user's ID
                $new_user_id = $conn->insert_id;
                
                // Set Session Variables (Auto-Login)
                $_SESSION['user_id'] = $new_user_id;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role; // 'Administrator'
                
                // Redirect to the Administrator Dashboard
                header("Location: admin/dashboard.php");
                exit();
                
            } else {
                $message = "<p class='message error'>❌ Database Error: Could not register user. " . $conn->error . "</p>";
            }

            $stmt_insert->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Home Stock Management</title>
    <link rel="stylesheet" href="assets/css/style.css"> 
    <link rel="stylesheet" href="assets/css/register.css"> 
    <style>
        /* Embedded styles for visual consistency */
        .register-container {
            width: 100%;
            max-width: 450px; 
            padding: 30px 40px;
            background-color: #ffffff;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15); 
            border-radius: 10px;
            border-top: 6px solid #008000;
            margin: 50px auto; /* Centering for standalone view */
        }
        .register-container h1 {
            color: #008000;
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.8em;
            font-weight: 600;
        }
        /* Style for form elements (simplified) */
        .register-container label, 
        .register-container input,
        .register-container button {
            display: block;
            width: 100%;
            margin-bottom: 15px;
        }
        .register-container input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .message.error {
            color: #a94442;
            background-color: #f2dede;
            border: 1px solid #ebccd1;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="register-container">
        <h1>New Administrator Registration</h1>
        
        <?php echo $message; ?> 

        <form action="register.php" method="POST">
            
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" required value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            
            <button type="submit" name="register_btn" class="btn-login">Register Administrator</button>
        </form>

        <p>Already have an account? <a href="index.php">Login here</a></p>
    </div>

</body>
</html>