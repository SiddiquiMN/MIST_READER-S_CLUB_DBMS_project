<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

mrc_require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Admin_Book_status.php');
    exit();
}

$pdo = mrc_db();

if (isset($_POST['RETURN_BOOK'])) {
    $ISBN = trim($_POST['ISBN'] ?? '');
    if ($ISBN === '') {
        echo "<script>alert('Invalid ISBN.');window.location='Admin_Book_status.php';</script>";
        exit();
    }

    $stmt = $pdo->prepare('UPDATE Books SET Std_ID = NULL, Issue_date = NULL, Return_date = NULL WHERE Isbn_no = :isbn');
    $stmt->execute([':isbn' => $ISBN]);

    echo "<script>alert('Book marked as returned.');window.location='Admin_Book_status.php';</script>";
    exit();
}

if (isset($_POST['SUBMIT'])) {
    $ID = trim($_POST['Std_ID'] ?? '');
    $ISBN = trim($_POST['ISBN'] ?? '');

    if ($ISBN === '') {
        echo "<script>alert('ISBN No. is required.');window.location='Admin_Book_status.php';</script>";
        exit();
    }

    try {
        $pdo->beginTransaction();

        if ($ID === '') {
            $demStmt = $pdo->prepare('SELECT Std_ID FROM ISSUE_DEMAND WHERE Isbn_no = :isbn LIMIT 1');
            $demStmt->execute([':isbn' => $ISBN]);
            $ID = (string)$demStmt->fetchColumn();
        }

        if ($ID === '') {
            $pdo->rollBack();
            echo "<script>alert('Please provide Student ID or select a pending demand.');window.location='Admin_Book_status.php';</script>";
            exit();
        }

        $stdCheck = $pdo->prepare('SELECT 1 FROM Student WHERE Std_ID = :sid');
        $stdCheck->execute([':sid' => $ID]);
        if (!$stdCheck->fetchColumn()) {
            $pdo->rollBack();
            echo "<script>alert('Student ID not found.');window.location='Admin_Book_status.php';</script>";
            exit();
        }

        $bookCheck = $pdo->prepare('SELECT Std_ID FROM Books WHERE Isbn_no = :isbn');
        $bookCheck->execute([':isbn' => $ISBN]);
        $bookRow = $bookCheck->fetch();
        if (!$bookRow) {
            $pdo->rollBack();
            echo "<script>alert('Book ISBN not found.');window.location='Admin_Book_status.php';</script>";
            exit();
        }
        if ($bookRow['Std_ID'] !== null) {
            $pdo->rollBack();
            echo "<script>alert('This book is already issued.');window.location='Admin_Book_status.php';</script>";
            exit();
        }

        $upd = $pdo->prepare(
            "UPDATE Books
             SET Std_ID = :sid, Issue_date = date('now'), Return_date = date('now', '+30 days')
             WHERE Isbn_no = :isbn"
        );
        $upd->execute([':sid' => $ID, ':isbn' => $ISBN]);

        $del = $pdo->prepare('DELETE FROM ISSUE_DEMAND WHERE Isbn_no = :isbn');
        $del->execute([':isbn' => $ISBN]);

        $pdo->commit();
        echo "<script>alert('Book issued successfully!');window.location='Admin_Book_status.php';</script>";
        exit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo "<script>alert('Could not grant book issue.');window.location='Admin_Book_status.php';</script>";
        exit();
    }
}

header('Location: Admin_Book_status.php');
exit();
