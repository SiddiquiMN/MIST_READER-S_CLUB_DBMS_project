<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

mrc_require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $ISBN = trim($_POST['ISBN_no'] ?? '');
    $Title = trim($_POST['Title'] ?? '');
    $Genre = trim($_POST['Genre'] ?? '');
    $Publications = trim($_POST['Publications'] ?? '');
    $Author = trim($_POST['Author'] ?? '');
    $Edition = trim($_POST['Edition'] ?? '');
    $Donated_By = trim($_POST['Donated_By'] ?? '');

    if ($ISBN === '' || $Title === '') {
        echo "<script>alert('ISBN No. and Book Title are required.');window.location='Books.php';</script>";
        exit();
    }

    $pdo = mrc_db();
    try {
        $pdo->beginTransaction();

        $check = $pdo->prepare('SELECT 1 FROM Books WHERE Isbn_no = :isbn');
        $check->execute([':isbn' => $ISBN]);
        if ($check->fetchColumn()) {
            $pdo->rollBack();
            echo "<script>alert('A book with this ISBN already exists.');window.location='Books.php';</script>";
            exit();
        }

        $stmtBook = $pdo->prepare(
            'INSERT INTO Books (Isbn_no, Title, Publisher, Genre, Book_Edition, Donated_by)
             VALUES (:isbn, :title, :pub, :genre, :edition, :donated)'
        );
        $stmtBook->execute([
            ':isbn' => $ISBN,
            ':title' => $Title,
            ':pub' => $Publications,
            ':genre' => $Genre,
            ':edition' => $Edition,
            ':donated' => $Donated_By,
        ]);

        if ($Author !== '') {
            $stmtAuthor = $pdo->prepare('INSERT INTO Author_Name (Isbn_no, Author_name) VALUES (:isbn, :author)');
            $stmtAuthor->execute([':isbn' => $ISBN, ':author' => $Author]);
        }

        $pdo->commit();
        echo "<script>alert('Book Added Successfully!');window.location='admin_book_inventory.php';</script>";
        exit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo "<script>alert('Failed to add book.');window.location='Books.php';</script>";
        exit();
    }
}

header('Location: Books.php');
exit();
