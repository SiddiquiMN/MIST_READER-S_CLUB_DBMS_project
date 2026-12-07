<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Save'])) {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');

    $pdo = mrc_db();
    $stmt = $pdo->prepare('SELECT Mem_Username FROM Member WHERE Mem_Username = :u AND Mem_Password = :p LIMIT 1');
    $stmt->execute([':u' => $user, ':p' => $pass]);
    $member = $stmt->fetch();

    if ($member) {
        $_SESSION['user'] = $member['Mem_Username'];
        $_SESSION['time_start_login'] = time();
        header('Location: student_profile.php');
        exit();
    }

    echo "<script>alert('Incorrect Username or Password');window.location='Student.php';</script>";
    exit();
}

header('Location: Student.php');
exit();
