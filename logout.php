<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_GET['role'] ?? '';
if ($role === 'admin') {
    unset($_SESSION['admin_user']);
    header('Location: Admin.php');
    exit();
}

if ($role === 'student') {
    unset($_SESSION['user']);
    header('Location: Student.php');
    exit();
}

session_unset();
session_destroy();
header('Location: index.php');
exit();
