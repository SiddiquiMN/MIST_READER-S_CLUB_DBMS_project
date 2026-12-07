<?php
require_once __DIR__ . '/includes/layout.php';

mrc_render_head("Contact - MIST Reader's Club");
mrc_render_navbar('public', 'contact');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header">
      <h1 class="mrc-page-title">Contact Us</h1>
      <p class="mrc-page-subtitle">For any queries feel free to reach out. The team is ready to help you.</p>
    </div>

    <div class="row g-4 align-items-stretch">
      <div class="col-lg-6">
        <div class="mrc-card h-100 overflow-hidden">
          <img src="assets/img/mist.jpg" alt="MIST Campus" style="width: 100%; height: 280px; object-fit: cover;">
          <div class="mrc-card-body d-flex align-items-center justify-content-between">
            <div>
              <h5 class="fw-bold mb-1">MIST Campus</h5>
              <p class="text-muted small mb-0">Mirpur Cantonment, Dhaka-1216</p>
            </div>
            <a class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener" href="https://www.google.com/maps/place/Military+Institute+of+Science+and+Technology+(MIST)/@23.8377201,90.3578917,15z">
              <i class="bi bi-geo-alt me-1"></i>Open Map
            </a>
          </div>
        </div>
      </div>
      <div class="col-lg-6 d-flex flex-column gap-3">
        <div class="mrc-card">
          <div class="mrc-card-body d-flex align-items-start gap-3">
            <div class="fs-4 text-primary"><i class="bi bi-geo-alt"></i></div>
            <div>
              <h6 class="fw-bold mb-1">Location</h6>
              <p class="text-muted small mb-0">Military Institute of Science &amp; Technology (MIST)<br>Mirpur Cantonment, Dhaka-1216</p>
            </div>
          </div>
        </div>
        <div class="mrc-card">
          <div class="mrc-card-body d-flex align-items-start gap-3">
            <div class="fs-4 text-primary"><i class="bi bi-envelope"></i></div>
            <div>
              <h6 class="fw-bold mb-1">Email</h6>
              <p class="text-muted small mb-0">readersclub@mist.ac.bd<br>info@mist.ac.bd</p>
            </div>
          </div>
        </div>
        <div class="mrc-card">
          <div class="mrc-card-body d-flex align-items-start gap-3">
            <div class="fs-4 text-primary"><i class="bi bi-telephone"></i></div>
            <div>
              <h6 class="fw-bold mb-1">Call</h6>
              <p class="text-muted small mb-0">+880-2-9013166<br>+880-1711-000000</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
