<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

mrc_require_admin();

mrc_render_head("Add Books - MIST Reader's Club");
mrc_render_navbar('admin', 'add_books');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-card mrc-form-card">
      <div class="mrc-card-header">
        <div>
          <h1 class="mrc-card-title fs-5">Books information</h1>
          <p class="text-muted small mb-0">Add a new book to the MIST Reader's Club library catalog.</p>
        </div>
        <a href="admin_book_inventory.php" class="btn btn-sm btn-outline-secondary">View Inventory</a>
      </div>
      <div class="mrc-card-body">
        <form method="post" action="book_form.php">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="ISBN_no" class="form-label">ISBN No.</label>
              <input type="text" id="ISBN_no" name="ISBN_no" class="form-control" placeholder="e.g. 9780140449136" required>
            </div>
            <div class="col-md-6">
              <label for="Title" class="form-label">Book Title</label>
              <input type="text" id="Title" name="Title" class="form-control" placeholder="Enter book title" required>
            </div>
            <div class="col-md-4">
              <label for="Genre" class="form-label">Genre</label>
              <input type="text" id="Genre" name="Genre" class="form-control" placeholder="e.g. Fiction">
            </div>
            <div class="col-md-4">
              <label for="Author" class="form-label">Author</label>
              <input type="text" id="Author" name="Author" class="form-control" placeholder="Author name">
            </div>
            <div class="col-md-4">
              <label for="Publications" class="form-label">Publications</label>
              <input type="text" id="Publications" name="Publications" class="form-control" placeholder="Publisher">
            </div>
            <div class="col-md-6">
              <label for="Edition" class="form-label">Edition</label>
              <input type="text" id="Edition" name="Edition" class="form-control" placeholder="e.g. 1st, 2nd">
            </div>
            <div class="col-md-6">
              <label for="Donated_By" class="form-label">Donated By</label>
              <input type="text" id="Donated_By" name="Donated_By" class="form-control" placeholder="Donor or Club Purchase">
            </div>
          </div>

          <div class="d-flex justify-content-end mt-4">
            <button class="btn btn-mrc px-4" name="save" type="submit">Add Book</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
