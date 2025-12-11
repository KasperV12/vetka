<?php
session_start();

$conn = new mysqli("localhost", "root", "", "vetka");
$conn->set_charset("utf8mb4");
if ($conn->connect_error) {
    die("Ошибка подключения к БД");
}

// === ЗАМЕНИ ЭТИ ДАННЫЕ НА СВОИ ИЗ ROBOKASSA ===
define('ROBOKASSA_LOGIN', 'your_login_here');           // Например: demo-shop
define('ROBOKASSA_PASSWORD1', 'your_password1_here');
define('ROBOKASSA_PASSWORD2', 'your_password2_here');
define('ROBOKASSA_TEST', true);                         // false = реальные платежи

function is_admin() {
    if (!isset($_SESSION['user_id'])) return false;
    global $conn;
    $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $stmt->bind_result($role);
    $stmt->fetch();
    $stmt->close();
    return $role === 'admin';
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}
?>