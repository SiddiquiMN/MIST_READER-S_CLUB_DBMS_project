<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

$admin = mrc_require_admin();
$pdo = mrc_db();

$availBooks = (int)$pdo->query('SELECT COUNT(*) FROM Books WHERE Std_ID IS NULL')->fetchColumn();
$issuedBooks = (int)$pdo->query('SELECT COUNT(*) FROM Books WHERE Std_ID IS NOT NULL')->fetchColumn();
$pendingDemands = (int)$pdo->query('SELECT COUNT(*) FROM ISSUE_DEMAND')->fetchColumn();
$sumFund = (float)$pdo->query('SELECT "Sum Fund" FROM Sum_Fund')->fetchColumn();
$sumExpense = (float)$pdo->query('SELECT "Sum Expense" FROM Sum_Expense')->fetchColumn();
$remaining = $sumFund - $sumExpense;

mrc_render_head("Admin Dashboard - MIST Reader's Club");
mrc_render_navbar('admin', 'admin_home');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header">
      <h1 class="mrc-page-title">Admin Dashboard</h1>
      <p class="mrc-page-subtitle">Signed in as <strong><?= mrc_h($admin) ?></strong>. Manage library inventory, book issues, and club finances.</p>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3">
        <div class="mrc-stat-card">
          <div class="mrc-stat-label">Available Books</div>
          <div class="mrc-stat-value text-success"><?= $availBooks ?></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="mrc-stat-card">
          <div class="mrc-stat-label">Issued Books</div>
          <div class="mrc-stat-value text-primary"><?= $issuedBooks ?></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="mrc-stat-card">
          <div class="mrc-stat-label">Pending Demands</div>
          <div class="mrc-stat-value text-warning"><?= $pendingDemands ?></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="mrc-stat-card">
          <div class="mrc-stat-label">Remaining Fund</div>
          <div class="mrc-stat-value"><?= mrc_h(number_format($remaining, 0)) ?> BDT</div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-md-4">
        <div class="mrc-card h-100">
          <div class="mrc-card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="fw-bold mb-2"><i class="bi bi-journal-plus text-primary me-2"></i>Library Catalog</h5>
              <p class="text-muted small">Add newly acquired or donated books and inspect currently available inventory.</p>
            </div>
            <div class="d-flex gap-2">
              <a href="Books.php" class="btn btn-sm btn-mrc">Add Book</a>
              <a href="admin_book_inventory.php" class="btn btn-sm btn-outline-secondary">Book Inventory</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mrc-card h-100">
          <div class="mrc-card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="fw-bold mb-2"><i class="bi bi-arrow-left-right text-primary me-2"></i>Book Issues &amp; Fines</h5>
              <p class="text-muted small">Approve student book requests, track return dates, mark books returned, and review fines.</p>
            </div>
            <div>
              <a href="Admin_Book_status.php" class="btn btn-sm btn-mrc">Manage Book Status</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mrc-card h-100">
          <div class="mrc-card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="fw-bold mb-2"><i class="bi bi-wallet2 text-primary me-2"></i>Funds &amp; Expenses</h5>
              <p class="text-muted small">Record incoming funds, log event/book/other expenses, and review monthly reports.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <a href="View_fund.php" class="btn btn-sm btn-mrc">View Fund</a>
              <a href="Monthly_Expense.php" class="btn btn-sm btn-outline-secondary">Monthly Expense</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
