<?php
require_once 'config/database.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserRole() {
    return $_SESSION['role'] ?? ROLE_GUEST;
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

function redirectIfNotAdmin() {
    if (getUserRole() != ROLE_ADMIN) {
        header('Location: index.php');
        exit();
    }
}

function loginUser($userId, $email, $role, $username) {
    $_SESSION['user_id'] = $userId;
    $_SESSION['email'] = $email;
    $_SESSION['role'] = $role;
    $_SESSION['username'] = $username;
}

function logoutUser() {
    session_destroy();
    header('Location: index.php');
    exit();
}
?>