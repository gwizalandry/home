<?php
session_start();
require_once '../config/db_config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$admin = getUserById($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'update_profile') {
        $full_name = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        $theme = $_POST['theme'];

        $query = "UPDATE users SET full_name = ?, email = ? WHERE user_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssi", $full_name, $email, $_SESSION['user_id']);

        if ($stmt->execute()) {
            $query2 = "INSERT INTO user_settings (user_id, theme) VALUES (?, ?) ON DUPLICATE KEY UPDATE theme = ?";
            $stmt2 = $conn->prepare($query2);
            $stmt2->bind_param("iss", $_SESSION['user_id'], $theme, $theme);
            $stmt2->execute();
            
            $_SESSION['full_name'] = $full_name;
            $message = "Profile updated successfully!";
            $admin['full_name'] = $full_name;
            $admin['email'] = $email;
        }
    } elseif ($_POST['action'] == 'change_password') {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if (password_verify($current_password, $admin['password'])) {
            if ($new_password === $confirm_password) {
                $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
                $query = "UPDATE users SET password = ? WHERE user_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("si", $hashed_password, $_SESSION['user_id']);
                
                if ($stmt->execute()) {
                    $message = "Password changed successfully!";
                } else {
                    $error = "Error changing password!";
                }
            } else {
                $error = "New passwords do not match!";
            }
        } else {
            $error = "Current password is incorrect!";
        }
    } elseif ($_POST['action'] == 'upload_picture') {
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
            $file = $_FILES['profile_picture'];
            $filename = 'profile_' . $_SESSION['user_id'] . '_' . time() . '.jpg';
            $filepath = '../assets/images/' . $filename;

            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $db_path = 'assets/images/' . $filename;
                $query = "UPDATE users SET profile_picture = ? WHERE user_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("si", $db_path, $_SESSION['user_id']);
                
                if ($stmt->execute()) {
                    $_SESSION['profile_picture'] = $db_path;
                    $admin['profile_picture'] = $db_path;
                    $message = "Profile picture updated!";
                } else {
                    $error = "Error updating profile picture in database!";
                }
            } else {
                $error = "Error uploading file!";
            }
        } else {
            $error = "Please select a valid image file!";
        }
    }
}

$user_settings = $conn->query("SELECT * FROM user_settings WHERE user_id = " . $_SESSION['user_id'])->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">
        <div style="text-align: center; margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 1rem;">
            <?php if ($admin['profile_picture']): ?>
                <img src="../<?php echo htmlspecialchars($admin['profile_picture']); ?>" alt="Profile" class="profile-picture">
            <?php else: ?>
                <div style="width: 100px; height: 100px; background-color: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">👤</div>
            <?php endif; ?>
            <h3 style="margin-top: 1rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($_SESSION['full_name']); ?></h3>
            <p style="font-size: 0.9rem; opacity: 0.9;">Administrator</p>
        </div>

        <ul class="sidebar-nav">
            <li><a href="dashboard.php">🏠 Home</a></li>
            <li><a href="search.php">🔍 Search Product</a></li>
            <li><a href="tools.php">📦 Manage Tools</a></li>
            <li><a href="users.php">👥 Users</a></li>
            <li><a href="messages.php">💬 Messages</a></li>
            <li><a href="notifications.php">🔔 Notifications</a></li>
            <li><a href="settings.php" class="active">⚙️ Settings</a></li>
            <li><a href="../logout.php" style="color: #ff6b6b;">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Settings</h1>

        <?php if (isset($message)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- Profile Picture Section -->
        <div class="container" style="margin-bottom: 2rem;">
            <h2>Profile Picture</h2>
            <div style="display: flex; align-items: center; gap: 2rem;">
                <div>
                    <?php if ($admin['profile_picture']): ?>
                        <img src="../<?php echo htmlspecialchars($admin['profile_picture']); ?>" alt="Profile" class="profile-picture profile-picture-lg" id="profilePreview">
                    <?php else: ?>
                        <div style="width: 150px; height: 150px; background-color: #e9ecef; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #27ae60; font-size: 4rem;">👤</div>
                    <?php endif; ?>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="upload_picture">
                    <div class="form-group">
                        <label for="profile_picture">Choose Image (JPG, PNG)</label>
                        <input type="file" id="profile_picture" name="profile_picture" accept="image/*" onchange="previewProfilePicture(event)">
                    </div>
                    <button type="submit" class="btn btn-primary">Upload Picture</button>
                </form>
            </div>
        </div>

        <!-- Profile Information -->
        <div class="container" style="margin-bottom: 2rem;">
            <h2>Profile Information</h2>
            <form method="POST">
                <input type="hidden" name="action" value="update_profile">
                
                <div style="max-width: 500px;">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" value="<?php echo htmlspecialchars($admin['username']); ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($admin['full_name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="theme">Theme</label>
                        <select id="theme" name="theme">
                            <option value="light" <?php echo (!$user_settings || $user_settings['theme'] == 'light') ? 'selected' : ''; ?>>Light</option>
                            <option value="dark" <?php echo ($user_settings && $user_settings['theme'] == 'dark') ? 'selected' : ''; ?>>Dark</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>

        <!-- Change Password -->
        <div class="container">
            <h2>Change Password</h2>
            <form method="POST">
                <input type="hidden" name="action" value="change_password">
                
                <div style="max-width: 500px;">
                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" required>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Change Password</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
