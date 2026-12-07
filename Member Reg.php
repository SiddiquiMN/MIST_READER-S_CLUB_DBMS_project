<?php
require_once __DIR__ . '/includes/layout.php';

mrc_render_head("Member Registration - MIST Reader's Club");
mrc_render_navbar('public', 'register');
?>
<main class="mrc-main">
  <div class="container">
    <div class="mrc-card mrc-form-card">
      <div class="mrc-card-header">
        <div>
          <h1 class="mrc-card-title fs-5">Member Registration Form</h1>
          <p class="text-muted small mb-0">Register as a student member to borrow books from the club library.</p>
        </div>
      </div>
      <div class="mrc-card-body">
        <form method="post" action="form.php">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="ID" class="form-label">Student ID</label>
              <input type="text" name="ID" id="ID" class="form-control" placeholder="e.g. 202214099" required>
            </div>
            <div class="col-md-6">
              <label for="Name" class="form-label">Full Name</label>
              <input type="text" name="Name" id="Name" class="form-control" placeholder="Enter your name" required>
            </div>
            <div class="col-md-6">
              <label for="Department" class="form-label">Department</label>
              <input type="text" name="Department" id="Department" class="form-control" placeholder="e.g. CSE" required>
            </div>
            <div class="col-md-6">
              <label for="Level" class="form-label">Level</label>
              <input type="number" min="1" max="4" name="Level" id="Level" class="form-control" placeholder="1 - 4" required>
            </div>
            <div class="col-md-6">
              <label for="Gender" class="form-label">Gender</label>
              <select name="Gender" id="Gender" class="form-select" required>
                <option value="" disabled selected>Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="DOB" class="form-label">Date of Birth</label>
              <input type="date" name="DOB" id="DOB" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="Email" class="form-label">Email</label>
              <input type="email" name="Email" id="Email" class="form-control" placeholder="you@example.com" required>
            </div>
            <div class="col-md-6">
              <label for="Number" class="form-label">Phone Number</label>
              <input type="text" name="Phone" id="Number" class="form-control" placeholder="e.g. 01712345678" required>
            </div>
            <div class="col-md-6">
              <label for="Username" class="form-label">Username</label>
              <input type="text" name="Username" id="Username" class="form-control" placeholder="Choose a username" required>
            </div>
            <div class="col-md-6">
              <label for="Password" class="form-label">Password</label>
              <input type="password" name="Password" id="Password" class="form-control" placeholder="Create a password" required>
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="Student.php" class="btn btn-outline-secondary">Already a Member?</a>
            <button class="btn btn-mrc px-4" name="save" type="submit">Submit Registration</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
<?php mrc_render_footer(); ?>
