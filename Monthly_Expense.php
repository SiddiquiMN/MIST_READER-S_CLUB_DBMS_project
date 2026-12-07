<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

mrc_require_admin();
$pdo = mrc_db();

$monthlyTotals = $pdo->query(
    'SELECT Entry_Month, Entry_Year, SUM(Entry_Amount) AS total_amount
     FROM Expenditure
     GROUP BY Entry_Month, Entry_Year
     ORDER BY Entry_Year DESC, Entry_Month ASC'
)->fetchAll();

$months = $pdo->query('SELECT DISTINCT Entry_Month FROM Expenditure ORDER BY Entry_Month ASC')->fetchAll(PDO::FETCH_COLUMN);

$selectedMonth = '';
$eventExpenses = [];
$booksPurchased = [];
$otherExpenses = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit']) && !empty($_POST['Month'])) {
    $selectedMonth = trim($_POST['Month']);

    $stmt1 = $pdo->prepare(
        'SELECT e.Entry_Number, e.Entry_Amount, e.Entry_Date, e.Entry_Month, e.Entry_Year,
                ee.Event_ID, ee.Type, ee.Sponsor_Name
         FROM Expenditure e
         JOIN Event_Expense ee ON ee.Entry_Number = e.Entry_Number
         WHERE e.Entry_Month = :m
         ORDER BY e.Entry_Year DESC, e.Entry_Date DESC'
    );
    $stmt1->execute([':m' => $selectedMonth]);
    $eventExpenses = $stmt1->fetchAll();

    $stmt2 = $pdo->prepare(
        'SELECT e.Entry_Number, e.Entry_Amount, e.Entry_Date, e.Entry_Month, e.Entry_Year,
                bp.Books_Quantity
         FROM Expenditure e
         JOIN Books_Purchased bp ON bp.Entry_Number = e.Entry_Number
         WHERE e.Entry_Month = :m
         ORDER BY e.Entry_Year DESC, e.Entry_Date DESC'
    );
    $stmt2->execute([':m' => $selectedMonth]);
    $booksPurchased = $stmt2->fetchAll();

    $stmt3 = $pdo->prepare(
        'SELECT e.Entry_Number, e.Entry_Amount, e.Entry_Date, e.Entry_Month, e.Entry_Year,
                o.Category
         FROM Expenditure e
         JOIN Others o ON o.Entry_Number = e.Entry_Number
         WHERE e.Entry_Month = :m
         ORDER BY e.Entry_Year DESC, e.Entry_Date DESC'
    );
    $stmt3->execute([':m' => $selectedMonth]);
    $otherExpenses = $stmt3->fetchAll();
}

mrc_render_head("Monthly Expense - MIST Reader's Club");
mrc_render_navbar('admin', 'finance');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
      <div>
        <h1 class="mrc-page-title">Monthly Expense Summary</h1>
        <p class="mrc-page-subtitle">Review aggregated monthly expenditures and inspect detailed breakdowns by category.</p>
      </div>
      <a href="Expense_entry_form.php" class="btn btn-mrc btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>New Expense</a>
    </div>

    <div class="mrc-card mb-4">
      <div class="mrc-card-header">
        <h2 class="mrc-card-title">Monthly Totals</h2>
      </div>
      <div class="table-responsive">
        <table class="table mrc-table">
          <thead>
            <tr>
              <th>Month</th>
              <th>Year</th>
              <th class="text-end">Amount Spent (BDT)</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($monthlyTotals)): ?>
              <tr><td colspan="3" class="text-center text-muted py-4">No expenses recorded yet.</td></tr>
            <?php else: ?>
              <?php foreach ($monthlyTotals as $row): ?>
                <tr>
                  <td class="fw-medium"><?= mrc_h($row['Entry_Month']) ?></td>
                  <td><?= mrc_h((string)$row['Entry_Year']) ?></td>
                  <td class="text-end fw-semibold"><?= mrc_h(number_format((float)$row['total_amount'], 2)) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="mrc-card mb-4">
      <div class="mrc-card-body">
        <form action="" method="post" class="row g-2 align-items-end">
          <div class="col-sm-8 col-md-5">
            <label for="MonthSelect" class="form-label">Filter Breakdown by Month</label>
            <select id="MonthSelect" name="Month" class="form-select" required>
              <option value="" disabled <?= $selectedMonth === '' ? 'selected' : '' ?>>Choose month</option>
              <?php foreach ($months as $m): ?>
                <option value="<?= mrc_h($m) ?>" <?= $selectedMonth === $m ? 'selected' : '' ?>><?= mrc_h($m) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-sm-4 col-md-3">
            <button type="submit" name="submit" value="Submit" class="btn btn-mrc w-100">View Details</button>
          </div>
        </form>
      </div>
    </div>

    <?php if ($selectedMonth !== ''): ?>
      <div class="mrc-card mb-4">
        <div class="mrc-card-header">
          <h2 class="mrc-card-title">Event Expenses for <?= mrc_h($selectedMonth) ?></h2>
        </div>
        <div class="table-responsive">
          <table class="table mrc-table">
            <thead>
              <tr>
                <th>Entry #</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Month</th>
                <th>Year</th>
                <th>Event ID</th>
                <th>Type</th>
                <th>Sponsor Name</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($eventExpenses)): ?>
                <tr><td colspan="8" class="text-center text-muted py-3">No event expenses for this month.</td></tr>
              <?php else: ?>
                <?php foreach ($eventExpenses as $row): ?>
                  <tr>
                    <td><?= mrc_h((string)$row['Entry_Number']) ?></td>
                    <td class="fw-semibold"><?= mrc_h((string)$row['Entry_Amount']) ?></td>
                    <td><?= mrc_h((string)$row['Entry_Date']) ?></td>
                    <td><?= mrc_h($row['Entry_Month']) ?></td>
                    <td><?= mrc_h((string)$row['Entry_Year']) ?></td>
                    <td><?= mrc_h((string)$row['Event_ID']) ?></td>
                    <td><?= mrc_h($row['Type'] ?: '-') ?></td>
                    <td><?= mrc_h($row['Sponsor_Name'] ?: '-') ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="mrc-card mb-4">
        <div class="mrc-card-header">
          <h2 class="mrc-card-title">Books Purchased for <?= mrc_h($selectedMonth) ?></h2>
        </div>
        <div class="table-responsive">
          <table class="table mrc-table">
            <thead>
              <tr>
                <th>Entry #</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Month</th>
                <th>Year</th>
                <th>Books Quantity</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($booksPurchased)): ?>
                <tr><td colspan="6" class="text-center text-muted py-3">No book purchase expenses for this month.</td></tr>
              <?php else: ?>
                <?php foreach ($booksPurchased as $row): ?>
                  <tr>
                    <td><?= mrc_h((string)$row['Entry_Number']) ?></td>
                    <td class="fw-semibold"><?= mrc_h((string)$row['Entry_Amount']) ?></td>
                    <td><?= mrc_h((string)$row['Entry_Date']) ?></td>
                    <td><?= mrc_h($row['Entry_Month']) ?></td>
                    <td><?= mrc_h((string)$row['Entry_Year']) ?></td>
                    <td><?= mrc_h((string)$row['Books_Quantity']) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="mrc-card">
        <div class="mrc-card-header">
          <h2 class="mrc-card-title">Other Expenses for <?= mrc_h($selectedMonth) ?></h2>
        </div>
        <div class="table-responsive">
          <table class="table mrc-table">
            <thead>
              <tr>
                <th>Entry #</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Month</th>
                <th>Year</th>
                <th>Category</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($otherExpenses)): ?>
                <tr><td colspan="6" class="text-center text-muted py-3">No other expenses for this month.</td></tr>
              <?php else: ?>
                <?php foreach ($otherExpenses as $row): ?>
                  <tr>
                    <td><?= mrc_h((string)$row['Entry_Number']) ?></td>
                    <td class="fw-semibold"><?= mrc_h((string)$row['Entry_Amount']) ?></td>
                    <td><?= mrc_h((string)$row['Entry_Date']) ?></td>
                    <td><?= mrc_h($row['Entry_Month']) ?></td>
                    <td><?= mrc_h((string)$row['Entry_Year']) ?></td>
                    <td><?= mrc_h($row['Category'] ?: '-') ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>
</main>
<?php mrc_render_footer(); ?>
