<?php
require_once __DIR__ . '/includes/layout.php';

mrc_render_head("Panel Members - MIST Reader's Club");
mrc_render_navbar('public', 'panel');

$panelMembers = [
    [
        'name' => 'Maliha Zerin',
        'dept' => 'CSE',
        'role' => 'Head of Database Management System',
        'img' => 'assets/img/Panel Member img/maliha.jpg',
    ],
    [
        'name' => 'M N Alam Siddiqui',
        'dept' => 'CSE',
        'role' => 'Senior Executive Director (Logistics)',
        'img' => 'assets/img/Panel Member img/sowmik.jpg',
    ],
    [
        'name' => 'Sajid Hossain',
        'dept' => 'CSE',
        'role' => 'Senior Executive Director (Management)',
        'img' => 'assets/img/Panel Member img/sajid1.jpg',
    ],
    [
        'name' => 'Bijoya Ghosh',
        'dept' => 'CSE',
        'role' => 'Senior Executive Director (Public Relation)',
        'img' => 'assets/img/Panel Member img/bijoya.jpg',
    ],
];
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-page-header text-center">
      <h1 class="mrc-page-title">Panel Members of 2022</h1>
      <p class="mrc-page-subtitle">The executive leadership team behind MIST Reader's Club.</p>
    </div>

    <div class="row g-4">
      <?php foreach ($panelMembers as $pm): ?>
        <div class="col-sm-6 col-lg-3">
          <div class="mrc-card h-100 text-center">
            <div class="mrc-card-body d-flex flex-column align-items-center">
              <img src="<?= htmlspecialchars($pm['img'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($pm['name'], ENT_QUOTES, 'UTF-8') ?>" class="mrc-avatar-img mb-3">
              <h5 class="fw-bold mb-1"><?= htmlspecialchars($pm['name'], ENT_QUOTES, 'UTF-8') ?></h5>
              <span class="badge bg-primary-subtle text-primary-emphasis mb-2">Department of <?= htmlspecialchars($pm['dept'], ENT_QUOTES, 'UTF-8') ?></span>
              <p class="text-muted small mb-0"><?= htmlspecialchars($pm['role'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
