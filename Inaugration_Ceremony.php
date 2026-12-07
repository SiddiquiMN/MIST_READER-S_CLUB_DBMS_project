<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

mrc_require_admin();
$pdo = mrc_db();

$rows = $pdo->query(
    'SELECT e.Entry_Number, e.Entry_Amount, e.Entry_Date, e.Entry_Month, e.Entry_Year,
            ee.Type, ee.Sponsor_Name
     FROM Expenditure e
     JOIN Event_Expense ee ON ee.Entry_Number = e.Entry_Number
     WHERE ee.Event_ID = 202201'
)->fetchAll();

mrc_render_head("Inauguration Ceremony Expense - MIST Reader's Club");
mrc_render_navbar('admin', 'finance');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header">
      <h1 class="mrc-page-title">Inauguration Ceremony Expense Details</h1>
      <p class="mrc-page-subtitle">Event ID: 202201 &middot; Held on 02/04/2022</p>
    </div>

    <div class="mrc-card">
      <div class="table-responsive">
        <table class="table mrc-table">
          <thead>
            <tr>
              <th>Entry Number</th>
              <th>Amount (BDT)</th>
              <th>Date</th>
              <th>Month</th>
              <th>Year</th>
              <th>Type</th>
              <th>Sponsor Name</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">No expenses recorded.</td></tr>
            <?php else: ?>
              <?php foreach ($rows as $row): ?>
                <tr>
                  <td><?= mrc_h((string)$row['Entry_Number']) ?></td>
                  <td class="fw-semibold"><?= mrc_h((string)$row['Entry_Amount']) ?></td>
                  <td><?= mrc_h((string)$row['Entry_Date']) ?></td>
                  <td><?= mrc_h($row['Entry_Month']) ?></td>
                  <td><?= mrc_h((string)$row['Entry_Year']) ?></td>
                  <td><?= mrc_h($row['Type'] ?: '-') ?></td>
                  <td><?= mrc_h($row['Sponsor_Name'] ?: '-') ?></td>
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
