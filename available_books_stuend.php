<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

mrc_require_student();
$pdo = mrc_db();
$books = $pdo->query('SELECT ISBN_NO, Title, PUBLISHER, BOOK_EDITION, GENRE FROM Available_Books ORDER BY Title ASC')->fetchAll();

mrc_render_head("Available Books - MIST Reader's Club");
mrc_render_navbar('student', 'student_books');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header">
      <h1 class="mrc-page-title">Available Books Details</h1>
      <p class="mrc-page-subtitle">Browse books currently available in the library and request an issue.</p>
    </div>

    <div class="mrc-card mb-4">
      <div class="mrc-card-header">
        <h2 class="mrc-card-title">Library Catalog (Available)</h2>
        <span class="badge bg-success-subtle text-success-emphasis"><?= count($books) ?> available</span>
      </div>
      <div class="table-responsive">
        <table class="table mrc-table">
          <thead>
            <tr>
              <th>ISBN No.</th>
              <th>Book Title</th>
              <th>Publisher</th>
              <th>Edition</th>
              <th>Genre</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($books)): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">No books currently available.</td></tr>
            <?php else: ?>
              <?php foreach ($books as $row): ?>
                <tr>
                  <td><span class="badge bg-light text-dark border"><?= mrc_h($row['ISBN_NO']) ?></span></td>
                  <td class="fw-medium"><?= mrc_h($row['Title']) ?></td>
                  <td><?= mrc_h($row['PUBLISHER'] ?: '-') ?></td>
                  <td><?= mrc_h($row['BOOK_EDITION'] ?: '-') ?></td>
                  <td><?= mrc_h($row['GENRE'] ?: '-') ?></td>
                  <td class="text-end">
                    <form method="post" action="demand_book_form.php" style="display:inline;">
                      <input type="hidden" name="Book_Title" value="<?= mrc_h($row['Title']) ?>">
                      <input type="hidden" name="ISBN_No" value="<?= mrc_h($row['ISBN_NO']) ?>">
                      <button type="submit" name="save" class="btn btn-sm btn-mrc">Request Issue</button>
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
        <div>
          <h2 class="mrc-card-title">Manual Book Demand Form</h2>
          <p class="text-muted small mb-0">If you have any demand regarding books, fill up the form below.</p>
        </div>
      </div>
      <div class="mrc-card-body">
        <form method="post" action="demand_book_form.php">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="Book_Title" class="form-label">Name of the Book</label>
              <input type="text" id="Book_Title" name="Book_Title" class="form-control" placeholder="Enter book title" required>
            </div>
            <div class="col-md-6">
              <label for="ISBN_No" class="form-label">ISBN No.</label>
              <input type="text" id="ISBN_No" name="ISBN_No" class="form-control" placeholder="Enter ISBN number" required>
            </div>
          </div>
          <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-mrc px-4" name="save" type="submit">Submit Request</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
