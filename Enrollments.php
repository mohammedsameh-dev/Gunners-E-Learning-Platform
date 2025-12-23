<?php
session_start();

// ==========================================
// Authentication Check
// ==========================================
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

include 'db.php';

$user_id = $_SESSION['user_id'];

// ==========================================
// Fetch User Enrolled Courses
// ==========================================
$query = "SELECT 
            courses.*, 
            mentors.name AS mentor_name, 
            enrollments.enrollment_date 
          FROM enrollments 
          JOIN courses ON enrollments.course_id = courses.course_id 
          LEFT JOIN mentors ON courses.mentor_id = mentors.mentor_id 
          WHERE enrollments.user_id = '$user_id'";

$my_courses = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Enrollments</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="CSS/bootstrap.min.css">
  <link rel="stylesheet" href="CSS/Courses.css">
</head>

<body>
  <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 shadow-sm fixed-top">
    <div class="container d-flex justify-content-between align-items-center">
      <a class="navbar-brand fw-bold" href="index.php">
        <img src="IMGS/Logos/logo.svg" style="height: 40px" alt="Logo" />
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav mx-auto gap-lg-4">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="Mentors.php">Mentor</a></li>
          <li class="nav-item"><a class="nav-link" href="Courses.php">Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="Comments.php">Testimonials</a></li>
        </ul>
        <ul class="navbar-nav mx-auto gap-lg-4 d-flex justify-content-center align-items-center">
          <li class="nav-item"><a class="nav-link active" href="Enrollments.php">Enrollments</a></li>
          <li class="nav-item"><a class="nav-link" href="Profile.php">Profile</a></li>
          <a href="logout.php">
            <button class="btn btn-danger rounded-5" style="height: 60px; width: 150px">Logout</button>
          </a>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container my-5 pt-5">
    <h1 class="mb-4 mt-5">My Enrolled Courses</h1>

    <div class="row">
      <?php if (mysqli_num_rows($my_courses) > 0): ?>

        <?php while ($course = mysqli_fetch_assoc($my_courses)) { ?>
          <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card p-0 shadow-sm h-100">
              <div class="image-container">
                <?php if (!empty($course['image'])): ?>
                  <img src="IMGS/Courses/<?php echo $course['image']; ?>" class="course-image">
                <?php else: ?>
                  <img src="IMGS/Logos/empty-cart.png" class="course-image">
                <?php endif; ?>

                <div class="badge-best-seller">ENROLLED</div>
              </div>

              <div class="content-wrapper p-3">
                <h5 class="text-truncate course-title fw-bold">
                  <?php echo htmlspecialchars($course['title']); ?>
                </h5>

                <p class="instructor-name text-muted small">
                  Mentor: <?php echo htmlspecialchars($course['mentor_name'] ?? 'Unknown'); ?>
                </p>

                <p class="small text-success">
                  Joined: <?php echo date('M d, Y', strtotime($course['enrollment_date'])); ?>
                </p>

                <div class="d-grid mt-3">
                  <a
                    href="CourseDetails.php?course_id=<?php echo htmlspecialchars($course['course_id']); ?>"
                    class="btn btn-primary btn-sm">Go to Class</a>
                  </div>

              </div>
            </div>
          </div>
        <?php } ?>

      <?php else: ?>
        <div class="col-12 text-center py-5">
          <img src="IMGS/Logos/empty-cart.png" width="200">
          <h3 class="text-muted mt-3">You haven't enrolled in any courses yet.</h3>
          <a href="Courses.php" class="btn btn-outline-primary mt-3">Browse Courses</a>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="container">
      <!-- Top Row: Logo, Links, and Contact Info -->
      <div class="row up py-4 g-4">
        <!-- Logo and Social Media -->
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
            <a href="index.php" class="footerLinks py-1">Home</a>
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

      <!-- Bottom Row: Copyright and Legal Links -->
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

  <script src="JS/bootstrap.bundle.min.js"></script>
</body>

</html>