<?php
require_once __DIR__ . '/includes/layout.php';

mrc_render_head("MIST Reader's Club");
mrc_render_navbar('public', 'home');
?>
<main class="mrc-main">
  <div class="container">
    <section class="mrc-hero mb-4">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <span class="badge bg-primary-subtle text-primary-emphasis mb-3 px-3 py-2">Military Institute of Science &amp; Technology</span>
          <h1 class="mrc-hero-title mb-3">Read More Books, Widen Your Knowledge</h1>
          <p class="text-muted mb-4">
            Welcome to MIST Reader's Club. Explore our library catalog, borrow books seamlessly, participate in literary competitions, and connect with fellow readers across departments.
          </p>
          <div class="d-flex flex-wrap gap-2">
            <a href="Member Reg.php" class="btn btn-mrc px-4">Join as a Member</a>
            <a href="Student.php" class="btn btn-outline-secondary px-4">Student Portal</a>
            <a href="Event.php" class="btn btn-outline-secondary px-4">Upcoming Events</a>
          </div>
        </div>
        <div class="col-lg-6">
          <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4500">
            <div class="carousel-indicators">
              <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
              <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
              <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
              <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
            </div>
            <div class="carousel-inner rounded-3">
              <div class="carousel-item active">
                <img src="assets/img/gallery1.jpg" class="d-block w-100 mrc-carousel-img" alt="Inauguration Ceremony">
              </div>
              <div class="carousel-item">
                <img src="assets/img/gallery2.jpg" class="d-block w-100 mrc-carousel-img" alt="Book Reading Session">
              </div>
              <div class="carousel-item">
                <img src="assets/img/gallery3.jpg" class="d-block w-100 mrc-carousel-img" alt="Quiz Competition">
              </div>
              <div class="carousel-item">
                <img src="assets/img/gallery4.jpg" class="d-block w-100 mrc-carousel-img" alt="Club Gathering">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </div>
    </section>

    <section class="mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
          <h2 class="h5 fw-bold mb-0">Registration Forms</h2>
          <p class="text-muted small mb-0">Click any section below to open its registration form directly.</p>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-md-4">
          <a href="Member Reg.php" class="mrc-card mrc-clickable-card h-100">
            <div class="mrc-card-body d-flex flex-column justify-content-between h-100">
              <div>
                <div class="text-primary mb-2 fs-4"><i class="bi bi-person-plus"></i></div>
                <h5 class="fw-semibold">Member Registration</h5>
                <p class="text-muted small mb-3">Create your student membership account to browse available books and request issues.</p>
              </div>
              <div class="small fw-semibold text-primary">Open Form <i class="bi bi-arrow-right ms-1"></i></div>
            </div>
          </a>
        </div>
        <div class="col-md-4">
          <a href="Participate Reg.php" class="mrc-card mrc-clickable-card h-100">
            <div class="mrc-card-body d-flex flex-column justify-content-between h-100">
              <div>
                <div class="text-primary mb-2 fs-4"><i class="bi bi-trophy"></i></div>
                <h5 class="fw-semibold">Participant Registration</h5>
                <p class="text-muted small mb-3">Register to compete in the Intra Department Quiz Competition and reading contests.</p>
              </div>
              <div class="small fw-semibold text-primary">Open Form <i class="bi bi-arrow-right ms-1"></i></div>
            </div>
          </a>
        </div>
        <div class="col-md-4">
          <a href="Volunteer Reg.php" class="mrc-card mrc-clickable-card h-100">
            <div class="mrc-card-body d-flex flex-column justify-content-between h-100">
              <div>
                <div class="text-primary mb-2 fs-4"><i class="bi bi-people"></i></div>
                <h5 class="fw-semibold">Volunteer Registration</h5>
                <p class="text-muted small mb-3">Join the organizing team for logistics, decoration, and event management duties.</p>
              </div>
              <div class="small fw-semibold text-primary">Open Form <i class="bi bi-arrow-right ms-1"></i></div>
            </div>
          </a>
        </div>
      </div>
    </section>

    <section class="row g-3">
      <div class="col-md-4">
        <a href="Student.php" class="mrc-card mrc-clickable-card h-100">
          <div class="mrc-card-body">
            <div class="text-primary mb-2 fs-4"><i class="bi bi-book"></i></div>
            <h5 class="fw-semibold">Student Library Portal</h5>
            <p class="text-muted small mb-0">Sign in to view your borrowed books, check fines, and request new books.</p>
          </div>
        </a>
      </div>
      <div class="col-md-4">
        <a href="Event.php" class="mrc-card mrc-clickable-card h-100">
          <div class="mrc-card-body">
            <div class="text-primary mb-2 fs-4"><i class="bi bi-calendar-event"></i></div>
            <h5 class="fw-semibold">Club Events &amp; Schedule</h5>
            <p class="text-muted small mb-0">Explore upcoming literary events, quiz segments, and club gatherings.</p>
          </div>
        </a>
      </div>
      <div class="col-md-4">
        <a href="Admin.php" class="mrc-card mrc-clickable-card h-100">
          <div class="mrc-card-body">
            <div class="text-primary mb-2 fs-4"><i class="bi bi-shield-lock"></i></div>
            <h5 class="fw-semibold">Admin Management</h5>
            <p class="text-muted small mb-0">Sign in as admin to manage book inventory, issue requests, funds, and expenses.</p>
          </div>
        </a>
      </div>
    </section>
  </div>
</main>
<?php mrc_render_footer(); ?>
