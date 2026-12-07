<?php
require_once __DIR__ . '/includes/layout.php';

mrc_render_head("About - MIST Reader's Club");
mrc_render_navbar('public', 'about');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-card mx-auto" style="max-width: 820px;">
      <div class="mrc-card-body p-4 p-md-5">
        <span class="badge bg-primary-subtle text-primary-emphasis mb-3">About the Club</span>
        <h1 class="mrc-page-title mb-3">MIST Reader's Club</h1>
        <p class="lead text-secondary mb-4">
          This is MIST Readers Club. The vision of this club is to spread the spirit of reading books among the students and bring the readers under one roof.
        </p>
        <hr class="my-4">
        <div class="row g-4">
          <div class="col-md-6">
            <h6 class="fw-bold"><i class="bi bi-journal-bookmark text-primary me-2"></i>Library &amp; Book Sharing</h6>
            <p class="text-muted small mb-0">Members can browse available books, place issue requests online, and borrow books for a 30-day reading period.</p>
          </div>
          <div class="col-md-6">
            <h6 class="fw-bold"><i class="bi bi-people text-primary me-2"></i>Community &amp; Events</h6>
            <p class="text-muted small mb-0">We host book reading circles, literary quizzes, and inauguration events bringing students from all MIST departments together.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
