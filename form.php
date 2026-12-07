<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $ID = trim($_POST['ID'] ?? '');
    $Name = trim($_POST['Name'] ?? '');
    $Dept = trim($_POST['Department'] ?? '');
    $Level = trim($_POST['Level'] ?? '');
    $Gender = trim($_POST['Gender'] ?? '');
    $DOB = trim($_POST['DOB'] ?? '');
    $Email = trim($_POST['Email'] ?? '');
    $Username = trim($_POST['Username'] ?? '');
    $Password = trim($_POST['Password'] ?? '');
    $Phone = trim($_POST['Phone'] ?? '');

    if ($ID === '' || $Name === '' || $Dept === '' || $Level === '' || $Username === '' || $Password === '') {
        echo "<script>alert('Please fill in all required fields.');window.location='Member Reg.php';</script>";
        exit();
    }

    if (!preg_match('/^20\d{7}$/', $ID)) {
        echo "<script>alert('Invalid Student ID. Must be 9 digits starting with 20 (e.g. 202214099).');window.location='Member Reg.php';</script>";
        exit();
    }

    if ($Phone !== '' && !preg_match('/^01\d{9}$/', $Phone)) {
        echo "<script>alert('Invalid Phone Number. Must be 11 digits starting with 01.');window.location='Member Reg.php';</script>";
        exit();
    }

    $pdo = mrc_db();
    try {
        $pdo->beginTransaction();

        $checkUser = $pdo->prepare('SELECT 1 FROM Member WHERE Mem_Username = :u');
        $checkUser->execute([':u' => $Username]);
        if ($checkUser->fetchColumn()) {
            $pdo->rollBack();
            echo "<script>alert('Username already taken. Please choose another.');window.location='Member Reg.php';</script>";
            exit();
        }

        $checkStd = $pdo->prepare('SELECT 1 FROM Student WHERE Std_ID = :id');
        $checkStd->execute([':id' => $ID]);
        if (!$checkStd->fetchColumn()) {
            $stmtStd = $pdo->prepare(
                'INSERT INTO Student (Std_Name, Std_ID, Std_Department, Std_Level, Std_Phone)
                 VALUES (:name, :id, :dept, :lvl, :phone)'
            );
            $stmtStd->execute([
                ':name' => $Name,
                ':id' => $ID,
                ':dept' => $Dept,
                ':lvl' => (int)$Level,
                ':phone' => $Phone,
            ]);
        }

        $stmtMem = $pdo->prepare(
            'INSERT INTO Member (Std_ID, Mem_DOB, Mem_Gender, Mem_Email, Mem_Username, Mem_Password)
             VALUES (:id, :dob, :gender, :email, :username, :password)'
        );
        $stmtMem->execute([
            ':id' => $ID,
            ':dob' => $DOB,
            ':gender' => $Gender,
            ':email' => $Email,
            ':username' => $Username,
            ':password' => $Password,
        ]);

        $pdo->commit();
        echo "<script>alert('Registration Successful! You can now log in.');window.location='Student.php';</script>";
        exit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo "<script>alert('Could not complete registration. This Student ID may already be registered.');window.location='Member Reg.php';</script>";
        exit();
    }
}

header('Location: Member Reg.php');
exit();
