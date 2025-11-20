<?php
session_start();
require_once '../config/db_config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireUser();

$user = getUserById($_SESSION['user_id']);
$unread_notifications = getUnreadNotificationsCount($_SESSION['user_id']);

// Handle form submissions
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add_permanent') {
            $product_name = trim($_POST['product_name']);
            $date_inserted = $_POST['date_inserted'];
            $date_expired = $_POST['date_expired'];
            $cost = floatval($_POST['cost']);
            $place = trim($_POST['place']);
            $person = trim($_POST['person']);

            if (insertPermanentTool($product_name, $date_inserted, $date_expired, $cost, $place, $person, $_SESSION['user_id'])) {
                $message = "Permanent tool added successfully!";
            } else {
                $error = "Error adding permanent tool!";
            }
        } elseif ($_POST['action'] == 'add_temporary') {
            $product_name = trim($_POST['product_name']);
            $date_inserted = $_POST['date_inserted'];
            $date_expired = $_POST['date_expired'];
            $cost = floatval($_POST['cost']);
            $place = trim($_POST['place']);
            $person = trim($_POST['person']);

            if (insertTemporaryTool($product_name, $date_inserted, $date_expired, $cost, $place, $person, $_SESSION['user_id'])) {
                $message = "Temporary tool added successfully!";
            } else {
                $error = "Error adding temporary tool!";
            }
        } elseif ($_POST['action'] == 'update') {
            $table = $_POST['table'];
            $tool_id = intval($_POST['tool_id']);
            $product_name = trim($_POST['product_name']);
            $date_inserted = $_POST['date_inserted'];
            $date_expired = $_POST['date_expired'];
            $cost = floatval($_POST['cost']);
            $place = trim($_POST['place']);
            $person = trim($_POST['person']);

            if (updateTool($table, $tool_id, $product_name, $date_inserted, $date_expired, $cost, $place, $person, $_SESSION['user_id'])) {
                $message = "Tool updated successfully!";
            } else {
                $error = "Error updating tool!";
            }
        }
    }
}

$permanent_tools = getAllPermanentTools();
$temporary_tools = getAllTemporaryTools();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tools - User</title>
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
            <li><a href="dashboard.php">🏠 Home</a></li>
            <li><a href="search.php">🔍 Search Product</a></li>
            <li><a href="tools.php" class="active">📦 Manage Tools</a></li>
            <li><a href="messages.php">💬 Messages</a></li>
            <li><a href="notifications.php">🔔 Notifications</a></li>
            <li><a href="settings.php">⚙️ Settings</a></li>
            <li><a href="../logout.php" style="color: #ff6b6b;">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Manage Tools</h1>
            <div style="display: flex; gap: 1rem;">
                <button class="btn btn-primary" onclick="openModal('permanentModal')">+ Add Permanent Tool</button>
                <button class="btn btn-primary" onclick="openModal('temporaryModal')">+ Add Temporary Tool</button>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- Permanent Tools Section -->
        <div class="container" style="margin-bottom: 2rem;">
            <h2>Permanent Tools</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Date Inserted</th>
                            <th>Date Expired</th>
                            <th>Cost</th>
                            <th>Location</th>
                            <th>Person</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($tool = $permanent_tools->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($tool['product_name']); ?></td>
                            <td><?php echo $tool['date_inserted']; ?></td>
                            <td><?php echo $tool['date_expired'] ? $tool['date_expired'] : 'N/A'; ?></td>
                            <td>$<?php echo number_format($tool['cost_of_product'], 2); ?></td>
                            <td><?php echo htmlspecialchars($tool['product_place']); ?></td>
                            <td><?php echo htmlspecialchars($tool['product_person']); ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editTool('permanent_tools', <?php echo $tool['tool_id']; ?>, '<?php echo htmlspecialchars($tool['product_name']); ?>', '<?php echo $tool['date_inserted']; ?>', '<?php echo $tool['date_expired']; ?>', '<?php echo $tool['cost_of_product']; ?>', '<?php echo htmlspecialchars($tool['product_place']); ?>', '<?php echo htmlspecialchars($tool['product_person']); ?>')">Edit</button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Temporary Tools Section -->
        <div class="container">
            <h2>Temporary Tools</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Date Inserted</th>
                            <th>Date Expired</th>
                            <th>Cost</th>
                            <th>Location</th>
                            <th>Person</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($tool = $temporary_tools->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($tool['product_name']); ?></td>
                            <td><?php echo $tool['date_inserted']; ?></td>
                            <td><?php echo $tool['date_expired'] ? $tool['date_expired'] : 'N/A'; ?></td>
                            <td>$<?php echo number_format($tool['cost_of_product'], 2); ?></td>
                            <td><?php echo htmlspecialchars($tool['product_place']); ?></td>
                            <td><?php echo htmlspecialchars($tool['product_person']); ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editTool('temporary_tools', <?php echo $tool['tool_id']; ?>, '<?php echo htmlspecialchars($tool['product_name']); ?>', '<?php echo $tool['date_inserted']; ?>', '<?php echo $tool['date_expired']; ?>', '<?php echo $tool['cost_of_product']; ?>', '<?php echo htmlspecialchars($tool['product_place']); ?>', '<?php echo htmlspecialchars($tool['product_person']); ?>')">Edit</button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Permanent Tool Modal -->
    <div id="permanentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add Permanent Tool</h2>
                <span class="close" onclick="closeModal('permanentModal')">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add_permanent">
                
                <div class="form-group">
                    <label for="perm_product_name">Product Name</label>
                    <input type="text" id="perm_product_name" name="product_name" required>
                </div>

                <div class="form-group">
                    <label for="perm_date_inserted">Date Inserted</label>
                    <input type="date" id="perm_date_inserted" name="date_inserted" required>
                </div>

                <div class="form-group">
                    <label for="perm_date_expired">Date Expired</label>
                    <input type="date" id="perm_date_expired" name="date_expired">
                </div>

                <div class="form-group">
                    <label for="perm_cost">Cost of Product</label>
                    <input type="number" id="perm_cost" name="cost" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="perm_place">Product Location</label>
                    <input type="text" id="perm_place" name="place" required>
                </div>

                <div class="form-group">
                    <label for="perm_person">Person Responsible</label>
                    <input type="text" id="perm_person" name="person" required>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Add Tool</button>
                    <button type="button" class="btn btn-warning" onclick="closeModal('permanentModal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Temporary Tool Modal -->
    <div id="temporaryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add Temporary Tool</h2>
                <span class="close" onclick="closeModal('temporaryModal')">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add_temporary">
                
                <div class="form-group">
                    <label for="temp_product_name">Product Name</label>
                    <input type="text" id="temp_product_name" name="product_name" required>
                </div>

                <div class="form-group">
                    <label for="temp_date_inserted">Date Inserted</label>
                    <input type="date" id="temp_date_inserted" name="date_inserted" required>
                </div>

                <div class="form-group">
                    <label for="temp_date_expired">Date Expired</label>
                    <input type="date" id="temp_date_expired" name="date_expired">
                </div>

                <div class="form-group">
                    <label for="temp_cost">Cost of Product</label>
                    <input type="number" id="temp_cost" name="cost" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="temp_place">Product Location</label>
                    <input type="text" id="temp_place" name="place" required>
                </div>

                <div class="form-group">
                    <label for="temp_person">Person Responsible</label>
                    <input type="text" id="temp_person" name="person" required>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Add Tool</button>
                    <button type="button" class="btn btn-warning" onclick="closeModal('temporaryModal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function editTool(table, toolId, productName, dateInserted, dateExpired, cost, place, person) {
            alert('Edit functionality will be implemented. Tool ID: ' + toolId);
            // This can be expanded to open an edit modal
        }
    </script>
</body>
</html>
