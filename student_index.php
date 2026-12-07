<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

$user = mrc_require_student();
$pdo = mrc_db();

$borrowedStmt = $pdo->prepare(
    'SELECT COUNT(*) FROM Member m JOIN Books b ON b.Std_ID = m.Std_ID WHERE m.Mem_Username = :u'
);
$borrowedStmt->execute([':u' => $user]);
$borrowedCount = (int)$borrowedStmt->fetchColumn();

$fineStmt = $pdo->prepare(
    "SELECT COALESCE(SUM(CAST(ROUND((julianday('now') - julianday(b.Return_date)) * 5) AS INTEGER)), 0)
     FROM Member m
     JOIN Books b ON b.Std_ID = m.Std_ID
     WHERE m.Mem_Username = :u AND b.Return_date IS NOT NULL AND julianday('now') > julianday(b.Return_date)"
);
$fineStmt->execute([':u' => $user]);
$totalFine = (int)$fineStmt->fetchColumn();

$availCount = (int)$pdo->query('SELECT COUNT(*) FROM Available_Books')->fetchColumn();

mrc_render_head("Student Dashboard - MIST Reader's Club");
mrc_render_navbar('student', 'student_home');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header">
      <h1 class="mrc-page-title">Welcome, <?= mrc_h($user) ?></h1>
      <p class="mrc-page-subtitle">Manage your borrowed books, check overdue fines, and browse the library catalog.</p>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="mrc-stat-card">
          <div class="mrc-stat-label">Books Currently Borrowed</div>
          <div class="mrc-stat-value"><?= $borrowedCount ?></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mrc-stat-card">
          <div class="mrc-stat-label">Pending Fine</div>
          <div class="mrc-stat-value <?= $totalFine > 0 ? 'text-danger' : 'text-success' ?>"><?= $totalFine ?> BDT</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mrc-stat-card">
          <div class="mrc-stat-label">Available Books</div>
          <div class="mrc-stat-value text-primary"><?= $availCount ?></div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-md-6">
        <div class="mrc-card h-100">
          <div class="mrc-card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="fw-bold mb-2"><i class="bi bi-book me-2 text-primary"></i>Browse Available Books</h5>
              <p class="text-muted small">View all currently available books in the club library and submit an issue request in one click.</p>
            </div>
            <div>
              <a href="available_books_stuend.php" class="btn btn-mrc btn-sm px-3">View Available Books</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="mrc-card h-100">
          <div class="mrc-card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="fw-bold mb-2"><i class="bi bi-person-lines-fill me-2 text-primary"></i>My Profile &amp; Borrowed Books</h5>
              <p class="text-muted small">Check your personal details, issue/return dates, and any overdue fines.</p>
            </div>
            <div>
              <a href="student_profile.php" class="btn btn-outline-secondary btn-sm px-3">Open Profile</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
