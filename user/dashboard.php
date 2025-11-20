<?php
session_start();
require_once '../config/db_config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireUser();

$user = getUserById($_SESSION['user_id']);
$unread_notifications = getUnreadNotificationsCount($_SESSION['user_id']);
$total_permanent = $conn->query("SELECT COUNT(*) as count FROM permanent_tools")->fetch_assoc()['count'];
$total_temporary = $conn->query("SELECT COUNT(*) as count FROM temporary_tools")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Home Stock Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">
        <div style="text-align: center; margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 1rem;">
            <?php if ($user['profile_picture']): ?>
                <img src="../<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Profile" class="profile-picture">
            <?php else: ?>
                <div style="width: 100px; height: 100px; background-color: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">👤</div>
            <?php endif; ?>
            <h3 style="margin-top: 1rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($_SESSION['full_name']); ?></h3>
            <p style="font-size: 0.9rem; opacity: 0.9;">User</p>
        </div>

        <ul class="sidebar-nav">
            <li><a href="dashboard.php" class="active">🏠 Home</a></li>
            <li><a href="search.php">🔍 Search Product</a></li>
            <li><a href="tools.php">📦 Manage Tools</a></li>
            <li><a href="messages.php">💬 Messages</a></li>
            <li><a href="notifications.php">🔔 Notifications</a></li>
            <li><a href="settings.php">⚙️ Settings</a></li>
            <li><a href="../logout.php" style="color: #ff6b6b;">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Dashboard</h1>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <div class="notification-badge">
                    <a href="notifications.php" style="color: #27ae60; text-decoration: none; font-size: 1.5rem;">🔔</a>
                    <?php if ($unread_notifications > 0): ?>
                        <span class="badge"><?php echo $unread_notifications; ?></span>
                    <?php endif; ?>
                </div>
                <img src="../<?php echo htmlspecialchars($user['profile_picture'] ?? 'assets/images/default-avatar.png'); ?>" alt="Profile" class="profile-picture" style="width: 40px; height: 40px;">
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3>Permanent Tools</h3>
                <div class="number"><?php echo $total_permanent; ?></div>
            </div>
            <div class="dashboard-card">
                <h3>Temporary Tools</h3>
                <div class="number"><?php echo $total_temporary; ?></div>
            </div>
        </div>

        <div class="container">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
            <p>You can insert and update tool inventory data in this system.</p>
            
            <h3 style="margin-top: 2rem;">Your Tasks:</h3>
            <ul style="margin-left: 2rem;">
                <li>Add new tools to the inventory</li>
                <li>Update existing tool information</li>
                <li>Search for specific products</li>
                <li>Receive notifications about data changes</li>
                <li>Send and receive messages</li>
            </ul>

            <h3 style="margin-top: 2rem;">Quick Actions:</h3>
            <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                <a href="tools.php" class="btn btn-primary">Manage Tools</a>
                <a href="search.php" class="btn btn-info">Search Products</a>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
