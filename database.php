<?php
session_start();

$host = 'localhost';
$dbname = 'furniture_salon';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}

// Константы для ролей
define('ROLE_GUEST', 0);
define('ROLE_USER', 1);
define('ROLE_ADMIN', 2);
?>