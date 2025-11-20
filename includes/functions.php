<?php
require_once '../config/db_config.php';

// Create Notification
function createNotification($user_id, $action_type, $table_name, $product_name, $description) {
    global $conn;
    $query = "INSERT INTO notifications (user_id, action_type, table_name, product_name, description) 
              VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issss", $user_id, $action_type, $table_name, $product_name, $description);
    return $stmt->execute();
}

// Get all notifications for user
function getUserNotifications($user_id, $limit = 10) {
    global $conn;
    $query = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $user_id, $limit);
    $stmt->execute();
    return $stmt->get_result();
}

// Mark notification as read
function markNotificationAsRead($notification_id) {
    global $conn;
    $query = "UPDATE notifications SET is_read = TRUE WHERE notification_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $notification_id);
    return $stmt->execute();
}

// Get unread notifications count
function getUnreadNotificationsCount($user_id) {
    global $conn;
    $query = "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = FALSE";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['count'];
}

// Insert Permanent Tool
function insertPermanentTool($product_name, $date_inserted, $date_expired, $cost, $place, $person, $user_id) {
    global $conn;
    $query = "INSERT INTO permanent_tools (product_name, date_inserted, date_expired, cost_of_product, product_place, product_person, created_by) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssdssi", $product_name, $date_inserted, $date_expired, $cost, $place, $person, $user_id);
    
    if ($stmt->execute()) {
        createNotification($user_id, 'insert', 'permanent_tools', $product_name, "New permanent tool added: $product_name");
        return true;
    }
    return false;
}

// Insert Temporary Tool
function insertTemporaryTool($product_name, $date_inserted, $date_expired, $cost, $place, $person, $user_id) {
    global $conn;
    $query = "INSERT INTO temporary_tools (product_name, date_inserted, date_expired, cost_of_product, product_place, product_person, created_by) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssdssi", $product_name, $date_inserted, $date_expired, $cost, $place, $person, $user_id);
    
    if ($stmt->execute()) {
        createNotification($user_id, 'insert', 'temporary_tools', $product_name, "New temporary tool added: $product_name");
        return true;
    }
    return false;
}

// Update Tool
function updateTool($table_name, $tool_id, $product_name, $date_inserted, $date_expired, $cost, $place, $person, $user_id) {
    global $conn;
    $query = "UPDATE $table_name SET product_name = ?, date_inserted = ?, date_expired = ?, cost_of_product = ?, product_place = ?, product_person = ? 
              WHERE tool_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssdissi", $product_name, $date_inserted, $date_expired, $cost, $place, $person, $tool_id);
    
    if ($stmt->execute()) {
        createNotification($user_id, 'update', $table_name, $product_name, "Tool updated: $product_name");
        return true;
    }
    return false;
}

// Delete Tool
function deleteTool($table_name, $tool_id, $product_name, $user_id) {
    global $conn;
    $query = "DELETE FROM $table_name WHERE tool_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $tool_id);
    
    if ($stmt->execute()) {
        createNotification($user_id, 'delete', $table_name, $product_name, "Tool deleted: $product_name");
        return true;
    }
    return false;
}

// Get all permanent tools
function getAllPermanentTools() {
    global $conn;
    $query = "SELECT pt.*, u.full_name FROM permanent_tools pt 
              LEFT JOIN users u ON pt.created_by = u.user_id 
              ORDER BY pt.created_at DESC";
    return $conn->query($query);
}

// Get all temporary tools
function getAllTemporaryTools() {
    global $conn;
    $query = "SELECT tt.*, u.full_name FROM temporary_tools tt 
              LEFT JOIN users u ON tt.created_by = u.user_id 
              ORDER BY tt.created_at DESC";
    return $conn->query($query);
}

// Search tools
function searchTools($keyword) {
    global $conn;
    $keyword = "%$keyword%";
    $query = "SELECT 'permanent' as type, pt.* FROM permanent_tools pt WHERE pt.product_name LIKE ? OR pt.product_place LIKE ? OR pt.product_person LIKE ?
              UNION ALL
              SELECT 'temporary' as type, tt.* FROM temporary_tools tt WHERE tt.product_name LIKE ? OR tt.product_place LIKE ? OR tt.product_person LIKE ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssss", $keyword, $keyword, $keyword, $keyword, $keyword, $keyword);
    $stmt->execute();
    return $stmt->get_result();
}

// Get user by id
function getUserById($user_id) {
    global $conn;
    $query = "SELECT * FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Get all users (for admin)
function getAllUsers() {
    global $conn;
    $query = "SELECT user_id, username, email, full_name, role, status, created_at FROM users ORDER BY created_at DESC";
    return $conn->query($query);
}

?>
