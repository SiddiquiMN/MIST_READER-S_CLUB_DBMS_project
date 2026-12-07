<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = mrc_db();
$events = $pdo->query(
    "SELECT e.Event_ID, e.Event_Name, e.Event_Date, COALESCE(GROUP_CONCAT(s.Segment, ', '), '-') AS Segments
     FROM Event e
     LEFT JOIN Segment_Name s ON s.Event_ID = e.Event_ID
     GROUP BY e.Event_ID, e.Event_Name, e.Event_Date
     ORDER BY e.Event_Date DESC"
)->fetchAll();

mrc_render_head("Events - MIST Reader's Club");
mrc_render_navbar('public', 'events');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header">
      <h1 class="mrc-page-title">Club Events &amp; Competitions</h1>
      <p class="mrc-page-subtitle">Explore MIST Reader's Club events and click any registration section below to participate.</p>
    </div>

    <div class="mrc-card mb-4">
      <div class="mrc-card-body">
        <span class="badge bg-primary-subtle text-primary-emphasis mb-2">Featured Event</span>
        <h4 class="fw-bold mb-1">Intra Department Quiz Competition-2022</h4>
        <p class="text-muted mb-0">Held from 3 July, 2022 &middot; Open for participants and student volunteers.</p>
      </div>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <a href="Participate Reg.php" class="mrc-card mrc-clickable-card h-100">
          <div class="mrc-card-body d-flex align-items-center justify-content-between gap-3">
            <div>
              <h5 class="fw-bold mb-1"><i class="bi bi-trophy text-primary me-2"></i>Participate Registration Form</h5>
              <p class="text-muted small mb-0">Click here to register as a participant in the quiz competition.</p>
            </div>
            <i class="bi bi-arrow-right-circle fs-4 text-primary"></i>
          </div>
        </a>
      </div>
      <div class="col-md-6">
        <a href="Volunteer Reg.php" class="mrc-card mrc-clickable-card h-100">
          <div class="mrc-card-body d-flex align-items-center justify-content-between gap-3">
            <div>
              <h5 class="fw-bold mb-1"><i class="bi bi-people text-primary me-2"></i>Volunteer Registration Form</h5>
              <p class="text-muted small mb-0">Click here to join as an event volunteer for logistics or management.</p>
            </div>
            <i class="bi bi-arrow-right-circle fs-4 text-primary"></i>
          </div>
        </a>
      </div>
    </div>

    <div class="mrc-card">
      <div class="mrc-card-header">
        <h2 class="mrc-card-title">Club Events Schedule</h2>
      </div>
      <div class="table-responsive">
        <table class="table mrc-table">
          <thead>
            <tr>
              <th>Event ID</th>
              <th>Event Name</th>
              <th>Date</th>
              <th>Segments</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($events)): ?>
              <tr><td colspan="4" class="text-center text-muted py-4">No events scheduled yet.</td></tr>
            <?php else: ?>
              <?php foreach ($events as $ev): ?>
                <tr>
                  <td><span class="badge bg-light text-dark border"><?= mrc_h((string)$ev['Event_ID']) ?></span></td>
                  <td class="fw-medium"><?= mrc_h($ev['Event_Name']) ?></td>
                  <td><?= mrc_h($ev['Event_Date']) ?></td>
                  <td><?= mrc_h($ev['Segments']) ?></td>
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
