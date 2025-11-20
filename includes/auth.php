<?php
session_start();

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

// Check if user is regular user
function isUser() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'user';
}

// Logout function
function logout() {
    session_destroy();
    header("Location: ../index.php");
    exit();
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../index.php");
        exit();
    }
}

// Redirect if not admin
function requireAdmin() {
    if (!isAdmin()) {
        header("Location: ../index.php");
        exit();
    }
}

// Redirect if not user or admin
function requireUser() {
    if (!isLoggedIn()) {
        header("Location: ../index.php");
        exit();
    }
}

?>
