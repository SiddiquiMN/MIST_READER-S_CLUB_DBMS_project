<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

mrc_require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['HIT'])) {
    $Amount = trim($_POST['Amount'] ?? '');
    $Event_ID = trim($_POST['Event_ID'] ?? '');
    $Expense_Category = trim($_POST['Expense_Category'] ?? '');
    $Sponsor_Name = trim($_POST['Sponsor_Name'] ?? '');
    $Book_Quantity = trim($_POST['Book_Quantity'] ?? '');
    $Category = trim($_POST['Category'] ?? '');
    $Date2 = trim($_POST['Date2'] ?? '');

    if ($Amount === '' || $Date2 === '' || !is_numeric($Amount) || (float)$Amount <= 0) {
        echo "<script>alert('Please enter a valid Date and Amount.');window.location='Expense_entry_form.php';</script>";
        exit();
    }

    if ($Event_ID === '' && $Book_Quantity === '' && $Category === '') {
        echo "<script>alert('Please select and fill at least one expense category (Event Expense, Book Purchased, or Others).');window.location='Expense_entry_form.php';</script>";
        exit();
    }

    $ts = strtotime($Date2);
    if ($ts === false) {
        echo "<script>alert('Invalid date format.');window.location='Expense_entry_form.php';</script>";
        exit();
    }

    $day = (int)date('d', $ts);
    $month = date('F', $ts);
    $year = (int)date('Y', $ts);

    $pdo = mrc_db();
    try {
        $pdo->beginTransaction();

        $stmtExp = $pdo->prepare(
            'INSERT INTO Expenditure (Entry_Amount, Entry_Date, Entry_Month, Entry_Year)
             VALUES (:amt, :d, :m, :y)'
        );
        $stmtExp->execute([
            ':amt' => (float)$Amount,
            ':d' => $day,
            ':m' => $month,
            ':y' => $year,
        ]);
        $entryNumber = (int)$pdo->lastInsertId();

        if ($Event_ID !== '') {
            $stmtEv = $pdo->prepare(
                'INSERT INTO Event_Expense (Entry_Number, Event_ID, Type, Sponsor_Name)
                 VALUES (:num, :eid, :type, :sponsor)'
            );
            $stmtEv->execute([
                ':num' => $entryNumber,
                ':eid' => (int)$Event_ID,
                ':type' => $Expense_Category,
                ':sponsor' => $Sponsor_Name,
            ]);
        }

        if ($Book_Quantity !== '') {
            $stmtBk = $pdo->prepare(
                'INSERT INTO Books_Purchased (Entry_Number, Books_Quantity)
                 VALUES (:num, :qty)'
            );
            $stmtBk->execute([
                ':num' => $entryNumber,
                ':qty' => (int)$Book_Quantity,
            ]);
        }

        if ($Category !== '') {
            $stmtOt = $pdo->prepare(
                'INSERT INTO Others (Entry_Number, Category)
                 VALUES (:num, :cat)'
            );
            $stmtOt->execute([
                ':num' => $entryNumber,
                ':cat' => $Category,
            ]);
        }

        $pdo->commit();
        echo "<script>alert('Expense Added Successfully!');window.location='Monthly_Expense.php';</script>";
        exit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo "<script>alert('Could not save expense entry. Please check your inputs.');window.location='Expense_entry_form.php';</script>";
        exit();
    }
}

header('Location: Expense_entry_form.php');
exit();
