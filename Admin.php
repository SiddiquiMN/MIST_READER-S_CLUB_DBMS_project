<?php
require_once __DIR__ . '/includes/layout.php';

mrc_render_head("Admin Login - MIST Reader's Club");
mrc_render_navbar('public');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-card mrc-auth-card">
      <div class="mrc-card-body p-4">
        <div class="text-center mb-4">
          <div class="fs-2 text-primary mb-2"><i class="bi bi-shield-lock"></i></div>
          <h1 class="h4 fw-bold mb-1">Admin Login</h1>
          <p class="text-muted small mb-0">Sign in to manage books, members, and club finances.</p>
        </div>

        <form action="Admin_login_connect.php" method="post">
          <div class="mb-3">
            <label for="admin_user" class="form-label">Username</label>
            <input type="text" id="admin_user" name="username" class="form-control" placeholder="Enter admin username" required>
          </div>
          <div class="mb-3">
            <label for="admin_pass" class="form-label">Password</label>
            <input type="password" id="admin_pass" name="password" class="form-control" placeholder="Enter password" required>
          </div>
          <button name="Save" type="submit" class="btn btn-mrc w-100 mt-2">Sign In</button>
        </form>

        <div class="mrc-demo-box text-center mt-4">
          <div class="fw-semibold mb-1">Demo Admin Account</div>
          <div class="mb-2">Username: <code>Sowmik21</code> &middot; Password: <code>1234</code></div>
          <button type="button" class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('admin_user').value='Sowmik21';document.getElementById('admin_pass').value='1234';">
            Fill Demo Credentials
          </button>
        </div>
      </div>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
