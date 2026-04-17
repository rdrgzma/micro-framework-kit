<?php
/**
 * Authentication Helpers
 */

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function logout() {
    session_destroy();
    header("Location: ?page=login");
    exit;
}
