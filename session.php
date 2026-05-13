<?php
/**
 * Session Management
 */
session_start();

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_type']);
}

/**
 * Get current user data
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'userType' => $_SESSION['user_type'],
        'identifier' => $_SESSION['user_identifier'] ?? ''
    ];
}

/**
 * Login user
 */
function loginUser($userData) {
    $_SESSION['user_id'] = $userData['id'];
    $_SESSION['user_name'] = $userData['name'];
    $_SESSION['user_type'] = $userData['userType'];
    $_SESSION['user_identifier'] = $userData['studentId'] ?? $userData['staffId'] ?? $userData['username'] ?? '';
}

/**
 * Logout user
 */
function logoutUser() {
    session_unset();
    session_destroy();
}

/**
 * Redirect if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}

/**
 * Redirect if already logged in
 */
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        $userType = $_SESSION['user_type'];
        if ($userType === 'student') {
            header('Location: student_dashboard.php');
        } elseif ($userType === 'staff') {
            header('Location: staff_dashboard.php');
        } elseif ($userType === 'admin') {
            header('Location: admin_dashboard.php');
        }
        exit;
    }
}
