<?php
session_start();
require_once '../config/db_config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$admin = getUserById($_SESSION['user_id']);
$unread_notifications = getUnreadNotificationsCount($_SESSION['user_id']);
$search_results = null;
$keyword = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['keyword'])) {
    $keyword = trim($_POST['keyword']);
    if (!empty($keyword)) {
        $search_results = searchTools($keyword);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Products - Admin</title>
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
            <li><a href="search.php" class="active">🔍 Search Product</a></li>
            <li><a href="tools.php">📦 Manage Tools</a></li>
            <li><a href="users.php">👥 Users</a></li>
            <li><a href="messages.php">💬 Messages</a></li>
            <li><a href="notifications.php">🔔 Notifications</a></li>
            <li><a href="settings.php">⚙️ Settings</a></li>
            <li><a href="../logout.php" style="color: #ff6b6b;">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Search Products</h1>

        <div class="container" style="margin-bottom: 2rem;">
            <form method="POST" id="searchForm" style="display: flex; gap: 1rem;">
                <input type="text" name="keyword" placeholder="Search by product name, location, or person..." value="<?php echo htmlspecialchars($keyword); ?>" style="flex: 1;">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>

        <?php if ($search_results !== null): ?>
            <div class="container">
                <h2>Search Results <?php echo $search_results->num_rows > 0 ? '(' . $search_results->num_rows . ')' : '(0)'; ?></h2>
                
                <?php if ($search_results->num_rows > 0): ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Product Name</th>
                                    <th>Date Inserted</th>
                                    <th>Date Expired</th>
                                    <th>Cost</th>
                                    <th>Location</th>
                                    <th>Person</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($item = $search_results->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <span style="padding: 0.25rem 0.75rem; border-radius: 4px; background-color: <?php echo $item['type'] == 'permanent' ? '#d4edda' : '#fff3cd'; ?>; color: <?php echo $item['type'] == 'permanent' ? '#155724' : '#856404'; ?>;">
                                            <?php echo ucfirst($item['type']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                    <td><?php echo $item['date_inserted']; ?></td>
                                    <td><?php echo $item['date_expired'] ? $item['date_expired'] : 'N/A'; ?></td>
                                    <td>$<?php echo number_format($item['cost_of_product'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($item['product_place']); ?></td>
                                    <td><?php echo htmlspecialchars($item['product_person']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 3rem; color: #999;">
                        <p>No products found matching "<?php echo htmlspecialchars($keyword); ?>"</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
