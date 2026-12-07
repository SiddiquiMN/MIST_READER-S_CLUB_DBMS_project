<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Save'])) {
    $a_user = trim($_POST['username'] ?? '');
    $a_pass = trim($_POST['password'] ?? '');

    $pdo = mrc_db();
    $stmt = $pdo->prepare('SELECT a_username FROM AdminInfo WHERE a_username = :u AND a_password = :p LIMIT 1');
    $stmt->execute([':u' => $a_user, ':p' => $a_pass]);
    $admin = $stmt->fetch();

    if ($admin) {
        $_SESSION['admin_user'] = $admin['a_username'];
        $_SESSION['time_start_login'] = time();
        header('Location: admin_index.php');
        exit();
    }

    echo "<script>alert('Incorrect Username or Password');window.location='Admin.php';</script>";
    exit();
}

header('Location: Admin.php');
exit();
