<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

mrc_require_admin();
$pdo = mrc_db();
$events = $pdo->query('SELECT Event_ID, Event_Name FROM Event ORDER BY Event_ID ASC')->fetchAll();

mrc_render_head("Expense Entry - MIST Reader's Club");
mrc_render_navbar('admin', 'finance');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-card mrc-form-card">
      <div class="mrc-card-header">
        <div>
          <h1 class="mrc-card-title fs-5">Expense Entry</h1>
          <p class="text-muted small mb-0">Click a category section below to open its form fields and record an expenditure.</p>
        </div>
        <a href="Monthly_Expense.php" class="btn btn-sm btn-outline-secondary">Monthly Expense</a>
      </div>
      <div class="mrc-card-body">
        <form method="post" action="expense_entry_database.php">
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label for="Date2" class="form-label">Expense Date</label>
              <input type="date" id="Date2" name="Date2" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="Amount" class="form-label">Amount (BDT)</label>
              <input type="number" step="0.01" min="1" id="Amount" name="Amount" class="form-control" placeholder="Enter amount" required>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-4">
              <div class="border rounded-3 p-3 h-100" id="card_event" style="cursor:pointer;" onclick="openSection('mycode', 'card_event', event)">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="fw-semibold">Event Expense</span>
                  <i class="bi bi-chevron-down text-muted"></i>
                </div>
                <div class="text-muted small mb-2">Click section to enter event expense</div>
                <div id="mycode" style="display:none;" onclick="event.stopPropagation()">
                  <div class="mb-2 mt-2">
                    <select name="Event_ID" class="form-select form-select-sm" aria-label="Event ID">
                      <option value="">Select Event</option>
                      <?php foreach ($events as $ev): ?>
                        <option value="<?= mrc_h((string)$ev['Event_ID']) ?>"><?= mrc_h($ev['Event_ID'] . ' - ' . $ev['Event_Name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="mb-2">
                    <input type="text" name="Expense_Category" class="form-control form-control-sm" placeholder="Expense Category">
                  </div>
                  <div>
                    <input type="text" name="Sponsor_Name" class="form-control form-control-sm" placeholder="Sponsor Name">
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="border rounded-3 p-3 h-100" id="card_books" style="cursor:pointer;" onclick="openSection('mycode1', 'card_books', event)">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="fw-semibold">Book Purchased</span>
                  <i class="bi bi-chevron-down text-muted"></i>
                </div>
                <div class="text-muted small mb-2">Click section to enter book quantity</div>
                <div id="mycode1" style="display:none;" onclick="event.stopPropagation()">
                  <div class="mt-2">
                    <input type="number" min="1" name="Book_Quantity" class="form-control form-control-sm" placeholder="Book Quantity">
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="border rounded-3 p-3 h-100" id="card_others" style="cursor:pointer;" onclick="openSection('mycode2', 'card_others', event)">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="fw-semibold">Others</span>
                  <i class="bi bi-chevron-down text-muted"></i>
                </div>
                <div class="text-muted small mb-2">Click section to enter other category</div>
                <div id="mycode2" style="display:none;" onclick="event.stopPropagation()">
                  <div class="mt-2">
                    <input type="text" name="Category" class="form-control form-control-sm" placeholder="Category (e.g. Maintenance)">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-end mt-4">
            <button class="btn btn-mrc px-4" name="HIT" type="submit">Save Expense</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
<script>
function openSection(sectionId, cardId) {
  var el = document.getElementById(sectionId);
  var card = document.getElementById(cardId);
  var isOpen = el.style.display === 'block';
  el.style.display = isOpen ? 'none' : 'block';
  card.classList.toggle('border-primary', !isOpen);
  if (isOpen) {
    el.querySelectorAll('input, select').forEach(function(field) {
      field.value = '';
    });
  }
}
</script>
<?php mrc_render_footer(); ?>
