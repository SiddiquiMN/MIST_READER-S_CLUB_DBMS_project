<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

mrc_require_admin();
$pdo = mrc_db();

$borrowed = $pdo->query(
    'SELECT s.Std_ID, s.Std_Name, s.Std_Department, b.Isbn_no, b.Title, b.Issue_date, b.Return_date
     FROM Books b
     JOIN Student s ON s.Std_ID = b.Std_ID
     ORDER BY b.Return_date ASC'
)->fetchAll();

$fines = $pdo->query(
    "SELECT s.Std_ID, s.Std_Name, b.Title,
            CAST(ROUND((julianday('now') - julianday(b.Return_date)) * 5) AS INTEGER) AS Fine
     FROM Books b
     JOIN Student s ON s.Std_ID = b.Std_ID
     WHERE b.Return_date IS NOT NULL AND julianday('now') > julianday(b.Return_date)
     ORDER BY Fine DESC"
)->fetchAll();

$demands = $pdo->query(
    'SELECT Std_ID, Std_Name, Std_Department, Std_Level, Isbn_no, Book_Title FROM ISSUE_DEMAND'
)->fetchAll();

mrc_render_head("Book Status - MIST Reader's Club");
mrc_render_navbar('admin', 'book_status');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header">
      <h1 class="mrc-page-title">Book Status &amp; Issue Management</h1>
      <p class="mrc-page-subtitle">Track currently borrowed books, overdue fines, and student issue requests.</p>
    </div>

    <div class="mrc-card mb-4">
      <div class="mrc-card-header">
        <h2 class="mrc-card-title">Book Status (Currently Issued)</h2>
        <span class="badge bg-primary-subtle text-primary-emphasis"><?= count($borrowed) ?> issued</span>
      </div>
      <div class="table-responsive">
        <table class="table mrc-table">
          <thead>
            <tr>
              <th>Student ID</th>
              <th>Name</th>
              <th>Department</th>
              <th>ISBN</th>
              <th>Book</th>
              <th>Issue Date</th>
              <th>Return Date</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($borrowed)): ?>
              <tr><td colspan="8" class="text-center text-muted py-4">No books currently issued.</td></tr>
            <?php else: ?>
              <?php foreach ($borrowed as $row): ?>
                <tr>
                  <td><span class="badge bg-light text-dark border"><?= mrc_h($row['Std_ID']) ?></span></td>
                  <td class="fw-medium"><?= mrc_h($row['Std_Name']) ?></td>
                  <td><?= mrc_h($row['Std_Department']) ?></td>
                  <td><?= mrc_h($row['Isbn_no']) ?></td>
                  <td><?= mrc_h($row['Title']) ?></td>
                  <td><?= mrc_h($row['Issue_date'] ?: '-') ?></td>
                  <td><?= mrc_h($row['Return_date'] ?: '-') ?></td>
                  <td class="text-end">
                    <form method="post" action="grant_issue.php" style="display:inline;">
                      <input type="hidden" name="ISBN" value="<?= mrc_h($row['Isbn_no']) ?>">
                      <button type="submit" name="RETURN_BOOK" class="btn btn-sm btn-outline-warning">Mark Returned</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="mrc-card mb-4">
      <div class="mrc-card-header">
        <h2 class="mrc-card-title">Student with Fine (5 BDT/day)</h2>
        <span class="badge bg-danger-subtle text-danger-emphasis"><?= count($fines) ?> overdue</span>
      </div>
      <div class="table-responsive">
        <table class="table mrc-table">
          <thead>
            <tr>
              <th>Student ID</th>
              <th>Name</th>
              <th>Book</th>
              <th class="text-end">Fine (BDT)</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($fines)): ?>
              <tr><td colspan="4" class="text-center text-success py-4">No overdue fines.</td></tr>
            <?php else: ?>
              <?php foreach ($fines as $row): ?>
                <tr>
                  <td><span class="badge bg-light text-dark border"><?= mrc_h($row['Std_ID']) ?></span></td>
                  <td class="fw-medium"><?= mrc_h($row['Std_Name']) ?></td>
                  <td><?= mrc_h($row['Title']) ?></td>
                  <td class="text-end"><span class="fw-bold text-danger"><?= mrc_h((string)$row['Fine']) ?> BDT</span></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="mrc-card mb-4">
      <div class="mrc-card-header">
        <h2 class="mrc-card-title">Issue Demanded by Students</h2>
        <span class="badge bg-warning-subtle text-warning-emphasis"><?= count($demands) ?> pending</span>
      </div>
      <div class="table-responsive">
        <table class="table mrc-table">
          <thead>
            <tr>
              <th>Student ID</th>
              <th>Name</th>
              <th>Department</th>
              <th>Level</th>
              <th>ISBN No.</th>
              <th>Book Title</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($demands)): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">No pending book demands.</td></tr>
            <?php else: ?>
              <?php foreach ($demands as $row): ?>
                <tr>
                  <td><span class="badge bg-light text-dark border"><?= mrc_h($row['Std_ID']) ?></span></td>
                  <td class="fw-medium"><?= mrc_h($row['Std_Name']) ?></td>
                  <td><?= mrc_h($row['Std_Department']) ?></td>
                  <td><?= mrc_h((string)$row['Std_Level']) ?></td>
                  <td><?= mrc_h($row['Isbn_no']) ?></td>
                  <td><?= mrc_h($row['Book_Title']) ?></td>
                  <td class="text-end">
                    <form method="post" action="grant_issue.php" style="display:inline;">
                      <input type="hidden" name="Std_ID" value="<?= mrc_h($row['Std_ID']) ?>">
                      <input type="hidden" name="ISBN" value="<?= mrc_h($row['Isbn_no']) ?>">
                      <button type="submit" name="SUBMIT" class="btn btn-sm btn-success">Grant Issue</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="mrc-card mrc-form-card">
      <div class="mrc-card-header">
        <h2 class="mrc-card-title">Grant Issue Manually</h2>
      </div>
      <div class="mrc-card-body">
        <form method="post" action="grant_issue.php">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="grant_std_id" class="form-label">Student ID</label>
              <input type="text" id="grant_std_id" name="Std_ID" class="form-control" placeholder="e.g. 202132033" required>
            </div>
            <div class="col-md-6">
              <label for="grant_isbn" class="form-label">ISBN No.</label>
              <input type="text" id="grant_isbn" name="ISBN" class="form-control" placeholder="Enter Book ISBN" required>
            </div>
          </div>
          <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-mrc px-4" name="SUBMIT" type="submit">Grant Book Issue</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
