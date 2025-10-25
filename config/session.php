<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

function getUserInfo() {
    if (isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'nama_lengkap' => $_SESSION['nama_lengkap'] ?? 'User',
            'role' => $_SESSION['role'] ?? 'admin'
        ];
    }
    return null;
}

function logout() {
    session_destroy();
    header('Location: /login.php');
    exit;
}
?>
