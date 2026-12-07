<?php
require_once __DIR__ . '/includes/layout.php';

mrc_render_head("Student Login - MIST Reader's Club");
mrc_render_navbar('public');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-card mrc-auth-card">
      <div class="mrc-card-body p-4">
        <div class="text-center mb-4">
          <div class="fs-2 text-primary mb-2"><i class="bi bi-person-badge"></i></div>
          <h1 class="h4 fw-bold mb-1">Student Login</h1>
          <p class="text-muted small mb-0">Sign in to view borrowed books and request new issues.</p>
        </div>

        <form action="Student_Log_In.php" method="post">
          <div class="mb-3">
            <label for="student_user" class="form-label">Username</label>
            <input type="text" id="student_user" name="username" class="form-control" placeholder="Enter your username" required>
          </div>
          <div class="mb-3">
            <label for="student_pass" class="form-label">Password</label>
            <input type="password" id="student_pass" name="password" class="form-control" placeholder="Enter password" required>
          </div>
          <button name="Save" type="submit" class="btn btn-mrc w-100 mt-2">Sign In</button>
        </form>

        <p class="text-center text-muted small mt-3 mb-0">
          Don't have an account? <a href="Member Reg.php" class="fw-semibold text-decoration-none">Sign Up</a>
        </p>

        <div class="mrc-demo-box text-center mt-4">
          <div class="fw-semibold mb-1">Demo Student Account</div>
          <div class="mb-2">Username: <code>Tahsin1</code> &middot; Password: <code>TahsinCivil</code></div>
          <button type="button" class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('student_user').value='Tahsin1';document.getElementById('student_pass').value='TahsinCivil';">
            Fill Demo Credentials
          </button>
        </div>
      </div>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
