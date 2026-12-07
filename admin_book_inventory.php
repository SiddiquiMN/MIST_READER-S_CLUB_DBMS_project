<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

mrc_require_admin();
$pdo = mrc_db();

$inventory = $pdo->query(
    "SELECT b.Isbn_no, b.Title, COALESCE(GROUP_CONCAT(a.Author_name, ', '), '-') AS Authors,
            b.Publisher, b.Genre, b.Book_Edition, b.Donated_by
     FROM Books b
     LEFT JOIN Author_Name a ON a.Isbn_no = b.Isbn_no
     WHERE b.Std_ID IS NULL
     GROUP BY b.Isbn_no, b.Title, b.Publisher, b.Genre, b.Book_Edition, b.Donated_by
     ORDER BY b.Title ASC"
)->fetchAll();

mrc_render_head("Book Inventory - MIST Reader's Club");
mrc_render_navbar('admin', 'inventory');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
      <div>
        <h1 class="mrc-page-title">Book Inventory Details (Available Books)</h1>
        <p class="mrc-page-subtitle">All books currently available on the library shelves.</p>
      </div>
      <a href="Books.php" class="btn btn-mrc btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>Add Book</a>
    </div>

    <div class="mrc-card">
      <div class="table-responsive">
        <table class="table mrc-table">
          <thead>
            <tr>
              <th>ISBN</th>
              <th>Book Title</th>
              <th>Author(s)</th>
              <th>Publisher</th>
              <th>Genre</th>
              <th>Edition</th>
              <th>Donated By</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($inventory)): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">No available books in inventory.</td></tr>
            <?php else: ?>
              <?php foreach ($inventory as $row): ?>
                <tr>
                  <td><span class="badge bg-light text-dark border"><?= mrc_h($row['Isbn_no']) ?></span></td>
                  <td class="fw-medium"><?= mrc_h($row['Title']) ?></td>
                  <td><?= mrc_h($row['Authors']) ?></td>
                  <td><?= mrc_h($row['Publisher'] ?: '-') ?></td>
                  <td><?= mrc_h($row['Genre'] ?: '-') ?></td>
                  <td><?= mrc_h($row['Book_Edition'] ?: '-') ?></td>
                  <td><?= mrc_h($row['Donated_by'] ?: '-') ?></td>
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
