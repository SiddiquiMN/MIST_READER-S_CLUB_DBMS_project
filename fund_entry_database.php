<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

mrc_require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['HIT'])) {
    $Amount = trim($_POST['Amount'] ?? '');
    $Source = trim($_POST['Source'] ?? '');
    $TDate = trim($_POST['Transaction_Date'] ?? '');

    if ($Source === '' || $Amount === '' || $TDate === '' || !is_numeric($Amount) || (float)$Amount <= 0) {
        echo "<script>alert('Please fill in valid Source, Amount, and Transaction Date.');window.location='fund_entry.php';</script>";
        exit();
    }

    $pdo = mrc_db();
    $stmt = $pdo->prepare('INSERT INTO Fund (Amount, Source, Transaction_Date) VALUES (:amt, :src, :tdate)');
    $stmt->execute([
        ':amt' => (float)$Amount,
        ':src' => $Source,
        ':tdate' => $TDate,
    ]);

    echo "<script>alert('Fund Entry Added Successfully!');window.location='View_fund.php';</script>";
    exit();
}

header('Location: fund_entry.php');
exit();
