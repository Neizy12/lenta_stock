<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireAuth() {
    if (empty($_SESSION['user_auth'])) {
        header('Location: login.php');
        exit;
    }
}

function isAdmin() {
    return ($_SESSION['user_role'] ?? '') === 'admin';
}

function isStorekeeper() {
    return ($_SESSION['user_role'] ?? '') === 'storekeeper';
}

function currentUser() {
    return $_SESSION['username'] ?? null;
}
?>