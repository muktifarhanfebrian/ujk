<?php
/**
 * Helper functions untuk autentikasi dan pengecekan role
 */

/**
 * Cek apakah user sudah login
 */
function isLoggedIn() {
    return isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;
}

/**
 * Cek apakah user memiliki role admin
 */
function isAdmin() {
    return isLoggedIn() && isset($_SESSION["role"]) && $_SESSION["role"] === "admin";
}

/**
 * Cek apakah user memiliki role user biasa
 */
function isUser() {
    return isLoggedIn() && isset($_SESSION["role"]) && $_SESSION["role"] === "user";
}

/**
 * Redirect user berdasarkan role setelah login
 */
function redirectBasedOnRole() {
    if (!isLoggedIn()) {
        header("location: auth/login.php");
        exit;
    }
    
    if (isAdmin()) {
        header("location: admin/admin.php");
    } else {
        header("location: index.php");
    }
    exit;
}

/**
 * Redirect user non-admin ke halaman access denied
 */
function redirectNonAdminToHome() {
    if (!isAdmin()) {
        header("location: ../includes/access_denied.php");
        exit;
    }
}

/**
 * Redirect user non-login ke halaman login
 */
function redirectToLogin() {
    if (!isLoggedIn()) {
        header("location: auth/login.php");
        exit;
    }
}
?>
