<?php
require_once __DIR__ . '/includes/db.php';

$pdo = mrc_db();
$totalFund = (float)$pdo->query('SELECT "Sum Fund" FROM Sum_Fund')->fetchColumn();
$totalExpense = (float)$pdo->query('SELECT "Sum Expense" FROM Sum_Expense')->fetchColumn();
$current = $totalFund - $totalExpense;

echo 'Total Fund: ' . $totalFund . ' | Total Expense: ' . $totalExpense . ' | Current Balance: ' . $current;
