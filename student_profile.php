<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

$user = mrc_require_student();
$pdo = mrc_db();

$infoStmt = $pdo->prepare(
    'SELECT s.Std_ID, s.Std_Name, s.Std_Department, s.Std_Level, s.Std_Phone, m.Mem_Email
     FROM Member m
     JOIN Student s ON s.Std_ID = m.Std_ID
     WHERE m.Mem_Username = :u
     LIMIT 1'
);
$infoStmt->execute([':u' => $user]);
$studentInfo = $infoStmt->fetch();

$borrowedStmt = $pdo->prepare(
    'SELECT b.Isbn_no, b.Title, b.Issue_date, b.Return_date
     FROM Member m
     JOIN Books b ON b.Std_ID = m.Std_ID
     WHERE m.Mem_Username = :u'
);
$borrowedStmt->execute([':u' => $user]);
$borrowedBooks = $borrowedStmt->fetchAll();

$fineStmt = $pdo->prepare(
    "SELECT b.Title,
            CAST(ROUND(julianday('now') - julianday(b.Return_date)) AS INTEGER) AS days_overdue,
            CAST(ROUND((julianday('now') - julianday(b.Return_date)) * 5) AS INTEGER) AS fine_amount
     FROM Member m
     JOIN Books b ON b.Std_ID = m.Std_ID
     WHERE m.Mem_Username = :u
       AND b.Return_date IS NOT NULL
       AND julianday('now') > julianday(b.Return_date)"
);
$fineStmt->execute([':u' => $user]);
$fines = $fineStmt->fetchAll();

mrc_render_head("My Profile - MIST Reader's Club");
mrc_render_navbar('student', 'student_profile');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header">
      <h1 class="mrc-page-title">Welcome, <?= mrc_h($user) ?>!</h1>
      <p class="mrc-page-subtitle">Your membership profile, borrowed books, and fine status.</p>
    </div>

    <?php if ($studentInfo): ?>
      <div class="mrc-card mb-4">
        <div class="mrc-card-header">
          <h2 class="mrc-card-title">Student Profile</h2>
          <span class="badge bg-primary-subtle text-primary-emphasis">ID: <?= mrc_h($studentInfo['Std_ID']) ?></span>
        </div>
        <div class="mrc-card-body">
          <div class="row g-3">
            <div class="col-sm-6 col-lg-3">
              <div class="text-muted small">Full Name</div>
              <div class="fw-semibold"><?= mrc_h($studentInfo['Std_Name']) ?></div>
            </div>
            <div class="col-sm-6 col-lg-3">
              <div class="text-muted small">Department &amp; Level</div>
              <div class="fw-semibold"><?= mrc_h($studentInfo['Std_Department']) ?> (Level <?= mrc_h((string)$studentInfo['Std_Level']) ?>)</div>
            </div>
            <div class="col-sm-6 col-lg-3">
              <div class="text-muted small">Email</div>
              <div class="fw-semibold"><?= mrc_h($studentInfo['Mem_Email']) ?></div>
            </div>
            <div class="col-sm-6 col-lg-3">
              <div class="text-muted small">Phone</div>
              <div class="fw-semibold"><?= mrc_h($studentInfo['Std_Phone']) ?></div>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <div class="mrc-card mb-4">
      <div class="mrc-card-header">
        <h2 class="mrc-card-title">Books Currently Borrowed</h2>
        <a href="available_books_stuend.php" class="btn btn-sm btn-mrc">Request a Book</a>
      </div>
      <div class="table-responsive">
        <table class="table mrc-table">
          <thead>
            <tr>
              <th>ISBN</th>
              <th>Book Title</th>
              <th>Issue Date</th>
              <th>Return Date</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($borrowedBooks)): ?>
              <tr><td colspan="4" class="text-center text-muted py-4">No books currently borrowed.</td></tr>
            <?php else: ?>
              <?php foreach ($borrowedBooks as $row): ?>
                <tr>
                  <td><span class="badge bg-light text-dark border"><?= mrc_h($row['Isbn_no']) ?></span></td>
                  <td class="fw-medium"><?= mrc_h($row['Title']) ?></td>
                  <td><?= mrc_h($row['Issue_date'] ?: '-') ?></td>
                  <td><?= mrc_h($row['Return_date'] ?: '-') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="mrc-card">
      <div class="mrc-card-header">
        <h2 class="mrc-card-title">Fine Details (5 BDT / overdue day)</h2>
      </div>
      <div class="table-responsive">
        <table class="table mrc-table">
          <thead>
            <tr>
              <th>Book Title</th>
              <th>Days Overdue</th>
              <th>Fine (BDT)</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($fines)): ?>
              <tr><td colspan="3" class="text-center text-success py-4">No pending fine.</td></tr>
            <?php else: ?>
              <?php foreach ($fines as $fine): ?>
                <tr>
                  <td class="fw-medium"><?= mrc_h($fine['Title']) ?></td>
                  <td><span class="badge bg-warning-subtle text-warning-emphasis"><?= mrc_h((string)$fine['days_overdue']) ?> days</span></td>
                  <td><span class="fw-bold text-danger"><?= mrc_h((string)$fine['fine_amount']) ?> BDT</span></td>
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
