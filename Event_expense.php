<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

mrc_require_admin();
$pdo = mrc_db();

$events = $pdo->query('SELECT Event_ID, Event_Name, Event_Date FROM Event ORDER BY Event_ID ASC')->fetchAll();

$selectedEventName = '';
$eventInfo = null;
$expenses = [];
$totalExpense = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit']) && !empty($_POST['Event'])) {
    $selectedEventName = trim($_POST['Event']);

    $evStmt = $pdo->prepare('SELECT Event_ID, Event_Name, Event_Date FROM Event WHERE Event_Name = :name LIMIT 1');
    $evStmt->execute([':name' => $selectedEventName]);
    $eventInfo = $evStmt->fetch();

    if ($eventInfo) {
        $expStmt = $pdo->prepare(
            'SELECT e.Entry_Number, e.Entry_Amount, e.Entry_Date, e.Entry_Month, e.Entry_Year,
                    ee.Type, ee.Sponsor_Name
             FROM Expenditure e
             JOIN Event_Expense ee ON ee.Entry_Number = e.Entry_Number
             WHERE ee.Event_ID = :eid
             ORDER BY e.Entry_Number ASC'
        );
        $expStmt->execute([':eid' => $eventInfo['Event_ID']]);
        $expenses = $expStmt->fetchAll();

        foreach ($expenses as $ex) {
            $totalExpense += (float)$ex['Entry_Amount'];
        }
    }
}

mrc_render_head("Event Expense - MIST Reader's Club");
mrc_render_navbar('admin', 'finance');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header">
      <h1 class="mrc-page-title">Event Expense Report</h1>
      <p class="mrc-page-subtitle">Select a club event to inspect its expenditure breakdown and sponsors.</p>
    </div>

    <div class="mrc-card mb-4">
      <div class="mrc-card-body">
        <form action="" method="post" class="row g-2 align-items-end">
          <div class="col-sm-8 col-md-5">
            <label for="EventSelect" class="form-label">Select Event</label>
            <select id="EventSelect" name="Event" class="form-select" required>
              <option value="" disabled <?= $selectedEventName === '' ? 'selected' : '' ?>>Choose event</option>
              <?php foreach ($events as $ev): ?>
                <option value="<?= mrc_h($ev['Event_Name']) ?>" <?= $selectedEventName === $ev['Event_Name'] ? 'selected' : '' ?>>
                  <?= mrc_h($ev['Event_Name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-sm-4 col-md-3">
            <button type="submit" name="submit" value="Submit" class="btn btn-mrc w-100">View Expenses</button>
          </div>
        </form>
      </div>
    </div>

    <?php if ($eventInfo): ?>
      <div class="mrc-card">
        <div class="mrc-card-header flex-wrap">
          <div>
            <h2 class="mrc-card-title"><?= mrc_h($eventInfo['Event_Name']) ?></h2>
            <div class="text-muted small">Event ID: <?= mrc_h((string)$eventInfo['Event_ID']) ?> &middot; Date: <?= mrc_h($eventInfo['Event_Date']) ?></div>
          </div>
          <span class="badge bg-primary-subtle text-primary-emphasis fs-6 px-3 py-2">
            Total Expense: <?= mrc_h(number_format($totalExpense, 2)) ?> BDT
          </span>
        </div>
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
              <?php if (empty($expenses)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No expenses recorded for this event.</td></tr>
              <?php else: ?>
                <?php foreach ($expenses as $row): ?>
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
    <?php endif; ?>
  </div>
</main>
<?php mrc_render_footer(); ?>
