<?php
require_once __DIR__ . '/includes/layout.php';

mrc_render_head("Gallery - MIST Reader's Club");
mrc_render_navbar('public', 'gallery');

$photos = [
    ['src' => 'assets/img/gallery1.jpg', 'title' => 'Inauguration Ceremony'],
    ['src' => 'assets/img/gallery2.jpg', 'title' => 'Book Reading Session'],
    ['src' => 'assets/img/gallery3.jpg', 'title' => 'Quiz Competition'],
    ['src' => 'assets/img/gallery4.jpg', 'title' => 'Club Gathering'],
    ['src' => 'assets/img/Book1.jpg', 'title' => 'Club Library Collection'],
    ['src' => 'assets/img/Book2.jpg', 'title' => 'Reading Corner'],
    ['src' => 'assets/img/Book3.jpg', 'title' => 'New Book Arrivals'],
    ['src' => 'assets/img/readers club gallery.jpg', 'title' => 'MIST Readers Club'],
];
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header text-center">
      <h1 class="mrc-page-title">MRC Event Gallery</h1>
      <p class="mrc-page-subtitle">Highlights and moments from MIST Reader's Club events and book sessions.</p>
    </div>

    <div class="row g-4">
      <?php foreach ($photos as $photo): ?>
        <div class="col-sm-6 col-lg-3">
          <div class="mrc-card h-100">
            <img src="<?= htmlspecialchars($photo['src'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($photo['title'], ENT_QUOTES, 'UTF-8') ?>" class="mrc-gallery-img">
            <div class="p-3 text-center">
              <div class="fw-semibold small text-dark"><?= htmlspecialchars($photo['title'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
