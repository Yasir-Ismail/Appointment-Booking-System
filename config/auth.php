<?php
// Role-based access control middleware

function checkAuth($role = null) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['user_id'])) {
        // Not logged in
        if ($role === 'admin') {
            header("Location: ../admin/admin_login.php");
        } else {
            header("Location: ../user/login.php");
        }
        exit();
    }

    if ($role && $_SESSION['role'] !== $role) {
        // Wrong role
        if ($_SESSION['role'] === 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../user/dashboard.php");
        }
        exit();
    }
}
?>
