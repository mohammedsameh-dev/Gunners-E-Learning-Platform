<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>E-Learning</title>

  <link rel="stylesheet" href="CSS/bootstrap.min.css" />
  <link rel="stylesheet" href="CSS/index.css" />

  <link rel="icon"
    href="IMGS/Logos/e-learning-icon-button-web-computer-generated-illustration-isolated-white-background-122116026.webp"
    type="image/x-icon" />
</head>

<body>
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
            <li class="nav-item"><a class="nav-link" href="Enrollments.php">Enrollments</a></li>
            <li class="nav-item"><a class="nav-link" href="Profile.php">Profile</a></li>

            <a href="logout.php">
              <button class="btn btn-danger rounded-5" style="height: 60px; width: 150px">
                Logout
              </button>
            </a>
          </ul>

        <?php else: ?>

          <div class="d-flex gap-2">
            <a href="register.php">
              <button class="btn btn-primary rounded-5" style="height: 60px; width: 150px">
                Sign Up
              </button>
            </a>
            <a href="login.php">
              <button class="btn btn-outline-dark rounded-5" style="height: 60px; width: 150px">
                Login
              </button>
            </a>
          </div>

        <?php endif; ?>

      </div>
    </div>
  </nav>

  <!-- ==========================================
       Hero Section
       ========================================== -->
  <div class="fatherMain">
    <main class="container mt-5 pt-5">
      <div class="row align-items-center">
        <!-- Left Column -->
        <div class="col-lg-6 mb-4 mb-lg-0 d-flex flex-column gap-4">
          <div class="d-flex justify-content-start align-items-center gap-2">
            <img src="IMGS/Logos/green-check-mark-verified-tick-16229.png" class="img2" />
            <h3>Get 30% off on first enroll</h3>
          </div>

          <!-- Main Heading -->
          <h1>Advance your engineering skills with us.</h1>
          <h2>
            Build skills with our courses and mentor from world-class
            companies.
          </h2>
          
          <!-- Quote -->
          <div class="card bg-primary-subtle shadow-sm border-0">
            <div class="card-body text-center">
              <p class="fst-italic mb-0">
                “Learn smarter, not harder.”
              </p>
              <small class="text-muted">— Mo Sameh</small>
            </div>
          </div>



          <!-- Features List -->
          <div class="d-flex gap-4 mt-3 flex-wrap">
            <div class="d-flex align-items-center gap-2">
              <img src="IMGS/Logos/check-circle.svg" alt="check" />
              Flexible
            </div>
            <div class="d-flex align-items-center gap-2">
              <img src="IMGS/Logos/check-circle.svg" alt="check" />
              Learning Path
            </div>
            <div class="d-flex align-items-center gap-2">
              <img src="IMGS/Logos/check-circle.svg" alt="check" />
              Community
            </div>
          </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-6 text-center">
          <img src="IMGS/Logos/Student.png" class="img-fluid" alt="Illustration" />
        </div>
      </div>
    </main>
  </div>

  <!-- ==========================================
       Trusted Companies Section
       ========================================== -->
  <section class="pt-5">
    <h1 style="text-align: center; padding-bottom: 10px">
      Trusted by companies of all sizes
    </h1>
    <div class="logo-marquee">
      <div class="marquee-track">
        <img src="IMGS/Logos/google.svg" alt="Google" />
        <img src="IMGS/Logos/walmart.svg" alt="Walmart" />
        <img src="IMGS/Logos/fedex.svg" alt="FedEx" />
        <img src="IMGS/Logos/airbnb.svg" alt="Airbnb" />
        <img src="IMGS/Logos/google.svg" alt="Google" />
        <img src="IMGS/Logos/walmart.svg" alt="Walmart" />
        <img src="IMGS/Logos/fedex.svg" alt="FedEx" />
        <img src="IMGS/Logos/airbnb.svg" alt="Airbnb" />
      </div>
    </div>
  </section>

  <!-- ==========================================
       Footer
       ========================================== -->
  <footer>
    <div class="container">
      <div class="row up py-4 g-4">
        <div class="col-lg-4 col-md-6 col-12">
          <div class="img3 mb-3">
            <img src="IMGS/Logos/logo.svg" alt="Logo" width="140" />
          </div>
          <div class="d-flex gap-3">
            <img src="IMGS/Logos/facebook-5214.png" alt="Facebook" class="social-icon" />
            <img src="IMGS/Logos/twitter-99.png" alt="Twitter" class="social-icon" />
            <img src="IMGS/Logos/black-instagram-logo-3497.png" alt="Instagram" class="social-icon" />
          </div>
        </div>

        <!-- Navigation Links -->
        <div class="col-lg-4 col-md-6 col-12">
          <h5 class="footer-title">Links</h5>
          <nav class="d-flex flex-column">
            <a href="#" class="footerLinks py-1">Home</a>
            <a href="Courses.php" class="footerLinks py-1">Courses</a>
            <a href="Mentors.php" class="footerLinks py-1">Mentor</a>
            <a href="Comments.php" class="footerLinks py-1">Testimonial</a>
          </nav>
        </div>

        <!-- Contact Information -->
        <div class="col-lg-4 col-md-6 col-12">
          <h5 class="footer-title">Contact</h5>
          <div class="d-flex align-items-start gap-2 py-1">
            <img src="IMGS/Logos/location-2952.png" alt="Location" width="20" />
            <small>925 Filbert Street Pennsylvania 18072</small>
          </div>
          <div class="d-flex align-items-start gap-2 py-1">
            <img src="IMGS/Logos/phone-3114.png" alt="Phone" width="20" />
            <small>+45 3411-4411</small>
          </div>
          <div class="d-flex align-items-start gap-2 py-1">
            <img src="IMGS/Logos/folder-1437.png" alt="Email" width="20" />
            <small>info@gmail.com</small>
          </div>
        </div>
      </div>

      <!-- Bottom -->
      <div class="down py-3 border-top d-flex align-items-center justify-content-between flex-wrap">
        <div class="mb-2">
          <small class="text-muted">@2025 Agency. All Rights Reserved by GetNextJsTemplates.com</small>
        </div>

        <div class="d-flex gap-3 mb-2">
          <a href="#" class="footerLinks small">Privacy policy</a>
          <a href="#" class="footerLinks small">Terms &amp; conditions</a>
        </div>

        <div class="mb-2">
          <small class="text-muted">Distributed by ThemeWagon</small>
        </div>
      </div>
    </div>
  </footer>

  <!-- ==========================================
       Scripts
       ========================================== -->
  <script src="JS/bootstrap.bundle.min.js"></script>
</body>

</html>