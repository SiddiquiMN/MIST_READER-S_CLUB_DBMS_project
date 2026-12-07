<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $ID = trim($_POST['ID'] ?? '');
    $Name = trim($_POST['Name'] ?? '');
    $Dept = trim($_POST['Department'] ?? '');
    $Level = trim($_POST['Level'] ?? '');
    $Phone = trim($_POST['Phone'] ?? '');
    $Event_Duty = trim($_POST['Segment'] ?? '');

    if ($ID === '' || $Name === '' || $Dept === '' || $Level === '' || $Phone === '' || $Event_Duty === '') {
        echo "<script>alert('Please fill in all required fields.');window.location='Volunteer Reg.php';</script>";
        exit();
    }

    if (!preg_match('/^20\d{7}$/', $ID)) {
        echo "<script>alert('Invalid Student ID. Must be 9 digits starting with 20 (e.g. 202214099).');window.location='Volunteer Reg.php';</script>";
        exit();
    }

    if (!preg_match('/^01\d{9}$/', $Phone)) {
        echo "<script>alert('Invalid Phone Number. Must be 11 digits starting with 01.');window.location='Volunteer Reg.php';</script>";
        exit();
    }

    $pdo = mrc_db();
    try {
        $pdo->beginTransaction();

        $checkStd = $pdo->prepare('SELECT 1 FROM Student WHERE Std_ID = :id');
        $checkStd->execute([':id' => $ID]);
        if (!$checkStd->fetchColumn()) {
            $stmtStd = $pdo->prepare(
                'INSERT INTO Student (Std_ID, Std_Name, Std_Department, Std_Level, Std_Phone)
                 VALUES (:id, :name, :dept, :lvl, :phone)'
            );
            $stmtStd->execute([
                ':id' => $ID,
                ':name' => $Name,
                ':dept' => $Dept,
                ':lvl' => (int)$Level,
                ':phone' => $Phone,
            ]);
        }

        $stmtVol = $pdo->prepare('INSERT INTO Volunteer (Std_ID, V_Event_Duty) VALUES (:id, :duty)');
        $stmtVol->execute([':id' => $ID, ':duty' => $Event_Duty]);

        $stmtFest = $pdo->prepare('INSERT INTO Fest_Volunteer (Event_ID, Std_ID) VALUES (:eid, :id)');
        $stmtFest->execute([':eid' => 202203, ':id' => $ID]);

        $pdo->commit();
        echo "<script>alert('Volunteer Registration Successful!');window.location='Volunteer Reg.php';</script>";
        exit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo "<script>alert('Could not save volunteer registration.');window.location='Volunteer Reg.php';</script>";
        exit();
    }
}

header('Location: Volunteer Reg.php');
exit();
