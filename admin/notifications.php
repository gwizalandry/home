<?php
session_start();
require_once '../config/db_config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$admin = getUserById($_SESSION['user_id']);
$unread_notifications = getUnreadNotificationsCount($_SESSION['user_id']);
$notifications = getUserNotifications($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Admin</title>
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
            <li><a href="notifications.php" class="active">🔔 Notifications</a></li>
            <li><a href="settings.php">⚙️ Settings</a></li>
            <li><a href="../logout.php" style="color: #ff6b6b;">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Notifications</h1>

        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2>Recent Activity</h2>
                <p style="color: #666;">Total: <strong><?php echo $notifications->num_rows; ?></strong> notifications</p>
            </div>

            <?php if ($notifications->num_rows > 0): ?>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php while ($notif = $notifications->fetch_assoc()): ?>
                        <div style="border-left: 4px solid <?php 
                            echo $notif['action_type'] == 'insert' ? '#27ae60' : 
                                ($notif['action_type'] == 'update' ? '#f39c12' : '#e74c3c'); 
                        ?>; padding: 1.5rem; background-color: #f9f9f9; border-radius: 4px; <?php echo !$notif['is_read'] ? 'border: 2px solid #27ae60;' : ''; ?>">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div>
                                    <h4 style="margin-bottom: 0.5rem;">
                                        <?php 
                                            if ($notif['action_type'] == 'insert') {
                                                echo '✅ Data Inserted: ';
                                            } elseif ($notif['action_type'] == 'update') {
                                                echo '✏️ Data Updated: ';
                                            } else {
                                                echo '🗑️ Data Deleted: ';
                                            }
                                        ?>
                                        <strong><?php echo htmlspecialchars($notif['product_name']); ?></strong>
                                    </h4>
                                    <p style="margin: 0.5rem 0; color: #666; font-size: 0.9rem;">
                                        <?php echo htmlspecialchars($notif['description']); ?>
                                    </p>
                                    <p style="margin: 0.5rem 0; color: #999; font-size: 0.85rem;">
                                        <strong>Table:</strong> <?php echo htmlspecialchars($notif['table_name']); ?>
                                    </p>
                                    <p style="margin: 0.5rem 0; color: #999; font-size: 0.85rem;">
                                        <strong>Time:</strong> <?php echo date('M d, Y H:i A', strtotime($notif['created_at'])); ?>
                                    </p>
                                </div>
                                <?php if (!$notif['is_read']): ?>
                                    <span style="display: inline-block; background-color: #27ae60; color: white; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.75rem; white-space: nowrap;">NEW</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem; color: #999;">
                    <p style="font-size: 1.2rem;">📭 No notifications yet</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
