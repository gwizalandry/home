<?php
session_start();
require_once '../config/db_config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$admin = getUserById($_SESSION['user_id']);
$unread_notifications = getUnreadNotificationsCount($_SESSION['user_id']);

// Handle user management
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'create_user') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            $email = trim($_POST['email']);
            $full_name = trim($_POST['full_name']);

            if (empty($username) || empty($password) || empty($email) || empty($full_name)) {
                $error = "All fields are required!";
            } else {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $query = "INSERT INTO users (username, password, email, full_name, role, status) VALUES (?, ?, ?, ?, 'user', 'active')";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ssss", $username, $hashed_password, $email, $full_name);

                if ($stmt->execute()) {
                    $message = "User created successfully!";
                } else {
                    $error = "Error creating user: " . $conn->error;
                }
            }
        } elseif ($_POST['action'] == 'change_status') {
            $user_id = intval($_POST['user_id']);
            $status = $_POST['status'];
            $query = "UPDATE users SET status = ? WHERE user_id = ? AND role = 'user'";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("si", $status, $user_id);

            if ($stmt->execute()) {
                $message = "User status updated!";
            } else {
                $error = "Error updating status!";
            }
        } elseif ($_POST['action'] == 'reset_password') {
            $user_id = intval($_POST['user_id']);
            $new_password = $_POST['new_password'];
            $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
            $query = "UPDATE users SET password = ? WHERE user_id = ? AND role = 'user'";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("si", $hashed_password, $user_id);

            if ($stmt->execute()) {
                $message = "Password reset successfully!";
            } else {
                $error = "Error resetting password!";
            }
        }
    }
}

$users = getAllUsers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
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
            <li><a href="users.php" class="active">👥 Users</a></li>
            <li><a href="messages.php">💬 Messages</a></li>
            <li><a href="notifications.php">🔔 Notifications</a></li>
            <li><a href="settings.php">⚙️ Settings</a></li>
            <li><a href="../logout.php" style="color: #ff6b6b;">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Manage Users</h1>
            <button class="btn btn-primary" onclick="openModal('createUserModal')">+ Create New User</button>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="container">
            <h2>All Users</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo ucfirst($user['role']); ?></td>
                            <td>
                                <span style="padding: 0.25rem 0.75rem; border-radius: 4px; background-color: <?php echo $user['status'] == 'active' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $user['status'] == 'active' ? '#155724' : '#721c24'; ?>;">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <?php if ($user['role'] == 'user'): ?>
                                <button class="btn btn-warning btn-sm" onclick="openResetPasswordModal(<?php echo $user['user_id']; ?>, '<?php echo htmlspecialchars($user['full_name']); ?>')">Reset Pass</button>
                                <button class="btn btn-info btn-sm" onclick="toggleUserStatus(<?php echo $user['user_id']; ?>, '<?php echo $user['status']; ?>')">Toggle Status</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create User Modal -->
    <div id="createUserModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Create New User</h2>
                <span class="close" onclick="closeModal('createUserModal')">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="create_user">
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" required>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Create User</button>
                    <button type="button" class="btn btn-warning" onclick="closeModal('createUserModal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reset Password Modal -->
    <div id="resetPasswordModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Reset Password</h2>
                <span class="close" onclick="closeModal('resetPasswordModal')">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="reset_password">
                <input type="hidden" name="user_id" id="resetUserId" value="">
                
                <p id="resetUserName" style="margin-bottom: 1.5rem; font-weight: 500;"></p>

                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" required>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Reset Password</button>
                    <button type="button" class="btn btn-warning" onclick="closeModal('resetPasswordModal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toggle Status Modal -->
    <div id="toggleStatusModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Change User Status</h2>
                <span class="close" onclick="closeModal('toggleStatusModal')">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="change_status">
                <input type="hidden" name="user_id" id="statusUserId" value="">
                
                <div class="form-group">
                    <label for="status">New Status</label>
                    <select id="status" name="status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Update Status</button>
                    <button type="button" class="btn btn-warning" onclick="closeModal('toggleStatusModal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function openResetPasswordModal(userId, userName) {
            document.getElementById('resetUserId').value = userId;
            document.getElementById('resetUserName').textContent = 'Reset password for: ' + userName;
            openModal('resetPasswordModal');
        }

        function toggleUserStatus(userId, currentStatus) {
            document.getElementById('statusUserId').value = userId;
            document.getElementById('status').value = currentStatus === 'active' ? 'inactive' : 'active';
            openModal('toggleStatusModal');
        }
    </script>
</body>
</html>
