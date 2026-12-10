<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- ==========================================
     Navbar
     ========================================== -->
<nav class="navbar navbar-expand-lg bg-white navbar-light py-3 shadow-sm fixed-top">
  <div class="container d-flex justify-content-between align-items-center">
    <!-- Logo -->
    <a class="navbar-brand fw-bold" href="index.php">
      <img src="IMGS/Logos/logo.svg" style="height: 40px" alt="Logo" />
    </a>

    <!-- Hamburger Menu Button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
      aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navigation Menu -->
    <div class="collapse navbar-collapse" id="mainNav">

      <ul class="navbar-nav mx-auto gap-lg-4">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="Mentors.php">Mentor</a></li>
        <li class="nav-item"><a class="nav-link" href="Courses.php">Courses</a></li>
        <li class="nav-item"><a class="nav-link" href="Comments.php">Testimonials</a></li>
      </ul>

      <?php if (isset($_SESSION['user_id'])): ?>

        <ul class="navbar-nav mx-auto gap-lg-4 d-flex justify-content-center align-items-center">
          
          <!-- Admin Dashboard Button (Visible Only to Admins) -->
          <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <li class="nav-item">
              <a class="btn btn-dark rounded-5 px-3" href="Admin Dashboard/admin_panel.php">
                Admin Panel
              </a>
            </li>
          <?php endif; ?>

          <li class="nav-item"><a class="nav-link" href="Enrollments.php">Enrollments</a></li>
          <li class="nav-item"><a class="nav-link" href="Profile.php">Profile</a></li>
          <li class="nav-item">
            <a href="logout.php" class="btn btn-danger rounded-5 d-flex align-items-center justify-content-center" style="height: 50px; width: 130px">
              Logout
            </a>
          </li>
        </ul>

      <?php else: ?>

        <div class="d-flex gap-2">
          <a href="register.php" class="btn btn-primary rounded-5 d-flex align-items-center justify-content-center" style="height: 50px; width: 130px">
            Sign Up
          </a>
          <a href="login.php" class="btn btn-outline-dark rounded-5 d-flex align-items-center justify-content-center" style="height: 50px; width: 130px">
            Login
          </a>
        </div>

      <?php endif; ?>

    </div>
  </div>
</nav>


