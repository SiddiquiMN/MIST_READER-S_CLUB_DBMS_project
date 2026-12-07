<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

mrc_require_admin();

mrc_render_head("Fund Entry - MIST Reader's Club");
mrc_render_navbar('admin', 'finance');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-card mrc-form-card">
      <div class="mrc-card-header">
        <div>
          <h1 class="mrc-card-title fs-5">Fund Entry</h1>
          <p class="text-muted small mb-0">Record a new grant, sponsorship, or donation into the club fund.</p>
        </div>
        <a href="View_fund.php" class="btn btn-sm btn-outline-secondary">View Fund</a>
      </div>
      <div class="mrc-card-body">
        <form method="post" action="fund_entry_database.php">
          <div class="row g-3">
            <div class="col-12">
              <label for="Source" class="form-label">Source</label>
              <input type="text" id="Source" name="Source" class="form-control" placeholder="e.g. MIST Annual Grant, Alumni Donation" required>
            </div>
            <div class="col-md-6">
              <label for="Amount" class="form-label">Amount (BDT)</label>
              <input type="number" step="0.01" min="1" id="Amount" name="Amount" class="form-control" placeholder="Enter amount" required>
            </div>
            <div class="col-md-6">
              <label for="Transaction_Date" class="form-label">Transaction Date</label>
              <input type="date" id="Transaction_Date" name="Transaction_Date" class="form-control" required>
            </div>
          </div>
          <div class="d-flex justify-content-end mt-4">
            <button class="btn btn-mrc px-4" name="HIT" type="submit">Save Fund Entry</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
