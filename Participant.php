<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Save'])) {
    $ID = trim($_POST['ID'] ?? '');
    $Name = trim($_POST['Name'] ?? '');
    $Dept = trim($_POST['Department'] ?? '');
    $Level = trim($_POST['Level'] ?? '');
    $Phone_Number = trim($_POST['Phone_Number'] ?? '');
    $University_Name = trim($_POST['University_Name'] ?? '');

    if ($ID === '' || $Name === '' || $Dept === '' || $Level === '' || $Phone_Number === '') {
        echo "<script>alert('Please fill in all required fields.');window.location='Participate Reg.php';</script>";
        exit();
    }

    $pdo = mrc_db();
    try {
        $pdo->beginTransaction();

        $checkP = $pdo->prepare('SELECT 1 FROM Participant WHERE P_ID = :id');
        $checkP->execute([':id' => $ID]);
        if (!$checkP->fetchColumn()) {
            $stmtP = $pdo->prepare(
                'INSERT INTO Participant (P_Name, P_ID, P_Department, P_Univeristy, P_Level, P_Phone)
                 VALUES (:name, :id, :dept, :uni, :lvl, :phone)'
            );
            $stmtP->execute([
                ':name' => $Name,
                ':id' => $ID,
                ':dept' => $Dept,
                ':uni' => $University_Name !== '' ? $University_Name : 'MIST',
                ':lvl' => (int)$Level,
                ':phone' => $Phone_Number,
            ]);
        }

        $stmtEP = $pdo->prepare(
            'INSERT INTO Event_Participant (Event_ID, Std_ID, Participated_Segment)
             VALUES (:eid, :id, :seg)'
        );
        $stmtEP->execute([
            ':eid' => 202203,
            ':id' => $ID,
            ':seg' => 'General Literature Quiz',
        ]);

        $pdo->commit();
        echo "<script>alert('Participant Registration Successful!');window.location='Participate Reg.php';</script>";
        exit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo "<script>alert('Could not register participant.');window.location='Participate Reg.php';</script>";
        exit();
    }
}

header('Location: Participate Reg.php');
exit();
