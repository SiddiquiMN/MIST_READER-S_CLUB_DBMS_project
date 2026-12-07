<?php
require_once __DIR__ . '/includes/layout.php';

mrc_render_head("Volunteer Registration - MIST Reader's Club");
mrc_render_navbar('public', 'register');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-card mrc-form-card">
      <div class="mrc-card-header">
        <div>
          <h1 class="mrc-card-title fs-5">Volunteer Registration Form</h1>
          <p class="text-muted small mb-0">Sign up to volunteer in upcoming MIST Reader's Club events.</p>
        </div>
      </div>
      <div class="mrc-card-body">
        <form method="post" action="Volunteer_Reg_form.php">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="v_id" class="form-label">Student ID</label>
              <input type="text" id="v_id" name="ID" class="form-control" placeholder="e.g. 202214099" required>
            </div>
            <div class="col-md-6">
              <label for="v_name" class="form-label">Full Name</label>
              <input type="text" id="v_name" name="Name" class="form-control" placeholder="Enter your name" required>
            </div>
            <div class="col-md-6">
              <label for="v_dept" class="form-label">Department</label>
              <input type="text" id="v_dept" name="Department" class="form-control" placeholder="e.g. CSE" required>
            </div>
            <div class="col-md-6">
              <label for="v_lvl" class="form-label">Level</label>
              <input type="number" min="1" max="4" id="v_lvl" name="Level" class="form-control" placeholder="1 - 4" required>
            </div>
            <div class="col-md-6">
              <label for="v_phone" class="form-label">Phone Number</label>
              <input type="text" id="v_phone" name="Phone" class="form-control" placeholder="e.g. 01712345678" required>
            </div>
            <div class="col-md-6">
              <label for="v_seg" class="form-label">Duty / Segment</label>
              <input type="text" id="v_seg" name="Segment" class="form-control" placeholder="e.g. Logistics, Decoration" required>
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="Event.php" class="btn btn-outline-secondary">Back to Events</a>
            <button class="btn btn-mrc px-4" name="save" type="submit">Submit Registration</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
