<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

mrc_require_admin();
$pdo = mrc_db();

$funds = $pdo->query('SELECT Fund_ID, Amount, Source, Transaction_Date FROM Fund ORDER BY Fund_ID DESC')->fetchAll();
$sumFund = (float)$pdo->query('SELECT "Sum Fund" FROM Sum_Fund')->fetchColumn();
$sumExpense = (float)$pdo->query('SELECT "Sum Expense" FROM Sum_Expense')->fetchColumn();
$remainingBalance = $sumFund - $sumExpense;

mrc_render_head("View Fund - MIST Reader's Club");
mrc_render_navbar('admin', 'finance');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
      <div>
        <h1 class="mrc-page-title">Fund View</h1>
        <p class="mrc-page-subtitle">Overview of club funds, total expenditure, and remaining balance.</p>
      </div>
      <a href="fund_entry.php" class="btn btn-mrc btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>Add Fund Entry</a>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="mrc-stat-card">
          <div class="mrc-stat-label">Total Fund</div>
          <div class="mrc-stat-value text-success"><?= mrc_h(number_format($sumFund, 2)) ?> BDT</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mrc-stat-card">
          <div class="mrc-stat-label">Total Expense</div>
          <div class="mrc-stat-value text-danger"><?= mrc_h(number_format($sumExpense, 2)) ?> BDT</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mrc-stat-card">
          <div class="mrc-stat-label">Remaining Balance</div>
          <div class="mrc-stat-value text-primary"><?= mrc_h(number_format($remainingBalance, 2)) ?> BDT</div>
        </div>
      </div>
    </div>

    <div class="mrc-card">
      <div class="mrc-card-header">
        <h2 class="mrc-card-title">Fund Transactions</h2>
      </div>
      <div class="table-responsive">
        <table class="table mrc-table">
          <thead>
            <tr>
              <th>Fund ID</th>
              <th>Source</th>
              <th>Transaction Date</th>
              <th class="text-end">Amount (BDT)</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($funds)): ?>
              <tr><td colspan="4" class="text-center text-muted py-4">No fund entries yet.</td></tr>
            <?php else: ?>
              <?php foreach ($funds as $row): ?>
                <tr>
                  <td><span class="badge bg-light text-dark border">#<?= mrc_h((string)$row['Fund_ID']) ?></span></td>
                  <td class="fw-medium"><?= mrc_h($row['Source']) ?></td>
                  <td><?= mrc_h($row['Transaction_Date']) ?></td>
                  <td class="text-end fw-semibold text-success"><?= mrc_h(number_format((float)$row['Amount'], 2)) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
