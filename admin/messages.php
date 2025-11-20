<?php
session_start();
require_once '../config/db_config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$admin = getUserById($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Admin</title>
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
            <li><a href="messages.php" class="active">💬 Messages</a></li>
            <li><a href="notifications.php">🔔 Notifications</a></li>
            <li><a href="settings.php">⚙️ Settings</a></li>
            <li><a href="../logout.php" style="color: #ff6b6b;">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Messages</h1>

        <div class="container">
            <div style="text-align: center; padding: 3rem; color: #999;">
                <p style="font-size: 1.5rem;">💬</p>
                <p>Messaging feature coming soon!</p>
                <p style="font-size: 0.9rem;">You'll be able to communicate with users here.</p>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
