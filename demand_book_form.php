<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

$user = mrc_require_student();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $Title = trim($_POST['Book_Title'] ?? '');
    $ISBN = trim($_POST['ISBN_No'] ?? '');

    if ($ISBN === '' || $Title === '') {
        echo "<script>alert('Please enter both Book Title and ISBN No.');window.location='available_books_stuend.php';</script>";
        exit();
    }

    $pdo = mrc_db();

    $stdStmt = $pdo->prepare(
        'SELECT s.Std_ID, s.Std_Name, s.Std_Department, s.Std_Level
         FROM Student s
         JOIN Member m ON m.Std_ID = s.Std_ID
         WHERE m.Mem_Username = :u
         LIMIT 1'
    );
    $stdStmt->execute([':u' => $user]);
    $student = $stdStmt->fetch();

    if (!$student) {
        echo "<script>alert('Student profile not found.');window.location='available_books_stuend.php';</script>";
        exit();
    }

    $bookStmt = $pdo->prepare('SELECT Isbn_no, Title, Std_ID FROM Books WHERE Isbn_no = :isbn LIMIT 1');
    $bookStmt->execute([':isbn' => $ISBN]);
    $book = $bookStmt->fetch();

    if (!$book) {
        echo "<script>alert('Book ISBN not found in catalog.');window.location='available_books_stuend.php';</script>";
        exit();
    }

    if ($book['Std_ID'] !== null) {
        echo "<script>alert('This book is currently issued to another student.');window.location='available_books_stuend.php';</script>";
        exit();
    }

    $dupStmt = $pdo->prepare('SELECT 1 FROM ISSUE_DEMAND WHERE Std_ID = :sid AND Isbn_no = :isbn');
    $dupStmt->execute([':sid' => $student['Std_ID'], ':isbn' => $ISBN]);
    if ($dupStmt->fetchColumn()) {
        echo "<script>alert('You have already requested this book.');window.location='available_books_stuend.php';</script>";
        exit();
    }

    $ins = $pdo->prepare(
        'INSERT INTO ISSUE_DEMAND (Std_ID, Std_Name, Std_Department, Std_Level, Book_Title, Isbn_no)
         VALUES (:sid, :sname, :dept, :lvl, :title, :isbn)'
    );
    $ins->execute([
        ':sid' => $student['Std_ID'],
        ':sname' => $student['Std_Name'],
        ':dept' => $student['Std_Department'],
        ':lvl' => $student['Std_Level'],
        ':title' => $book['Title'] ?: $Title,
        ':isbn' => $ISBN,
    ]);

    echo "<script>alert('Book issue request submitted successfully!');window.location='available_books_stuend.php';</script>";
    exit();
}

header('Location: available_books_stuend.php');
exit();
