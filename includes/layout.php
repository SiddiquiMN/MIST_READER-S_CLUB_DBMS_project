<?php
/**
 * Shared minimal layout helpers (head, navbar, footer).
 */

function mrc_render_head(string $title = "MIST Reader's Club"): void
{
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{$safeTitle}</title>
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/minimal.css" rel="stylesheet">
</head>
<body class="mrc-body">
HTML;
}

function mrc_render_navbar(string $role = 'public', string $active = ''): void
{
    $homeHref = 'index.php';
    if ($role === 'admin') {
        $homeHref = 'admin_index.php';
    } elseif ($role === 'student') {
        $homeHref = 'student_index.php';
    }

    $isActive = static fn(string $key): string => $active === $key ? ' active' : '';
    ?>
<header class="sticky-top">
  <nav class="navbar navbar-expand-lg mrc-navbar">
    <div class="container">
      <a class="mrc-brand" href="<?= $homeHref ?>">
        <img src="assets/img/MIST_Logo.png" alt="MIST Logo">
        <span>MIST Reader's Club</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mrcNav" aria-controls="mrcNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mrcNav">
        <?php if ($role === 'public'): ?>
          <ul class="navbar-nav me-auto ms-lg-4 gap-lg-1">
            <li class="nav-item"><a class="nav-link<?= $isActive('home') ?>" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link<?= $isActive('register') ?>" href="Member Reg.php">Member Registration</a></li>
            <li class="nav-item"><a class="nav-link<?= $isActive('events') ?>" href="Event.php">Events</a></li>
            <li class="nav-item"><a class="nav-link<?= $isActive('panel') ?>" href="panel_member.php">Panel Members</a></li>
            <li class="nav-item"><a class="nav-link<?= $isActive('gallery') ?>" href="Gallery.php">Gallery</a></li>
            <li class="nav-item"><a class="nav-link<?= $isActive('about') ?>" href="About.php">About</a></li>
            <li class="nav-item"><a class="nav-link<?= $isActive('contact') ?>" href="Contact.php">Contact</a></li>
          </ul>
          <div class="d-flex gap-2 mt-2 mt-lg-0">
            <a class="btn btn-sm btn-outline-secondary px-3" href="Student.php">Student Login</a>
            <a class="btn btn-sm btn-mrc px-3" href="Admin.php">Admin Login</a>
          </div>
        <?php elseif ($role === 'student'): ?>
          <ul class="navbar-nav me-auto ms-lg-4 gap-lg-1">
            <li class="nav-item"><a class="nav-link<?= $isActive('student_home') ?>" href="student_index.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link<?= $isActive('student_profile') ?>" href="student_profile.php">My Profile &amp; Fines</a></li>
            <li class="nav-item"><a class="nav-link<?= $isActive('student_books') ?>" href="available_books_stuend.php">Available Books</a></li>
          </ul>
          <div class="d-flex align-items-center gap-3 mt-2 mt-lg-0">
            <span class="text-muted small"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars((string)($_SESSION['user'] ?? 'Student'), ENT_QUOTES, 'UTF-8') ?></span>
            <a class="btn btn-sm btn-outline-danger px-3" href="logout.php?role=student">Log Out</a>
          </div>
        <?php elseif ($role === 'admin'): ?>
          <ul class="navbar-nav me-auto ms-lg-4 gap-lg-1">
            <li class="nav-item"><a class="nav-link<?= $isActive('admin_home') ?>" href="admin_index.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link<?= $isActive('add_books') ?>" href="Books.php">Add Books</a></li>
            <li class="nav-item"><a class="nav-link<?= $isActive('inventory') ?>" href="admin_book_inventory.php">Book Inventory</a></li>
            <li class="nav-item"><a class="nav-link<?= $isActive('book_status') ?>" href="Admin_Book_status.php">Book Status</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle<?= $isActive('finance') ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Expenditure &amp; Fund</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="View_fund.php">View Fund</a></li>
                <li><a class="dropdown-item" href="fund_entry.php">Fund Entry</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="Monthly_Expense.php">Monthly Expense</a></li>
                <li><a class="dropdown-item" href="Event_expense.php">Event Expense</a></li>
                <li><a class="dropdown-item" href="Expense_entry_form.php">Expense Entry</a></li>
              </ul>
            </li>
          </ul>
          <div class="d-flex align-items-center gap-3 mt-2 mt-lg-0">
            <span class="badge bg-primary-subtle text-primary-emphasis px-2 py-1"><i class="bi bi-shield-check me-1"></i><?= htmlspecialchars((string)($_SESSION['admin_user'] ?? 'Admin'), ENT_QUOTES, 'UTF-8') ?></span>
            <a class="btn btn-sm btn-outline-danger px-3" href="logout.php?role=admin">Log Out</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </nav>
</header>
    <?php
}

function mrc_render_footer(): void
{
    echo <<<HTML
<footer class="mrc-footer">
  <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
    <div>
      <strong class="text-dark">MIST Reader's Club</strong>
      <span class="ms-2">Read more books, widen your knowledge.</span>
    </div>
    <div>&copy; MIST CSE Department &middot; All Rights Reserved</div>
  </div>
</footer>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
HTML;
}
