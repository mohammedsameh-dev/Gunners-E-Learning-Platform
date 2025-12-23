<?php
session_start();
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
  <title>Courses Platform</title>
  <link rel="stylesheet" href="CSS/bootstrap.min.css">
  <link rel="stylesheet" href="CSS/Courses.css">
</head>

<body>
  <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 shadow-sm fixed-top">
    <div class="container d-flex justify-content-between align-items-center">
      <a class="navbar-brand fw-bold" href="index.php">
        <img src="IMGS/Logos/logo.svg" style="height: 40px" alt="Logo" />
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
        aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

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

  <?php
  // ==========================================
  // Fetch Courses with Mentor Info
  // ==========================================
  include 'db.php';

  $query = "SELECT c.*, m.name AS mentor_name FROM courses c LEFT JOIN mentors m ON c.mentor_id = m.mentor_id";
  $allcourses = mysqli_query($conn, $query);
  ?>

  <div class="container my-5 pt-5">
    <h1 class="mb-4">courses</h1>
    <div class="row">
      <?php while ($course = mysqli_fetch_assoc($allcourses)) { ?>
        <div class="col-lg-3 col-md-6 col-12 mb-4">
          <div class="card p-0 shadow-sm">
            <div class="image-container">
              <img src="IMGS/Courses/<?php echo !empty($course['image']) ? $course['image'] : 'image.jpg'; ?>"
                alt="image course" class="course-image" />
              <div class="badge-best-seller">BEST SELLER</div>
            </div>
            <div class="content-wrapper p-3">
              <h1 class="text-truncate course-title">
                <?php echo !empty($course['title']) ? $course['title'] : 'name of course'; ?>
              </h1>
              <h5 class="instructor-name ">Mentor:
                <?php echo !empty($course['mentor_name']) ? $course['mentor_name'] : 'Unknown'; ?>
              </h5>

              <div class="d-flex justify-content-between align-items-center my-2">
                <span class="price-value">Price:
                  $<?php echo !empty($course['price']) ? $course['price'] : 'Unknown'; ?></span>
              </div>

              <?php if (isset($_SESSION['user_id'])): ?>

                <div>
                  <button class="btn btn-primary rounded-3 w-100" style="height: 50px;" data-bs-toggle="modal"
                    data-bs-target="#enrollModal<?php echo $course['course_id']; ?>">
                    Enroll
                  </button>
                </div>

                <div class="modal fade" id="enrollModal<?php echo $course['course_id']; ?>" tabindex="-1">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                      <div class="modal-header">
                        <h5 class="modal-title">Confirm Enrollment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>

                      <div class="modal-body">
                        <p>Are you sure you want to enroll in:</p>
                        <h4 class="text-primary">
                          <?php echo htmlspecialchars($course['title']); ?>
                        </h4>
                      </div>

                      <div class="modal-footer">
                        <form action="process_enrollment.php" method="POST">
                          <input type="hidden" name="course_id" value="<?php echo $course['course_id']; ?>">
                          <button type="submit" name="action" value="enroll" class="btn btn-success">
                            Confirm
                          </button>
                        </form>
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                      </div>

                    </div>
                  </div>
                </div>

              <?php else: ?>

                <div class="d-grid">
                  <a href="login.php" class="btn btn-primary rounded-3"
                    style="height: 50px; display: flex; align-items: center; justify-content: center;">
                    Enroll
                  </a>
                </div>

              <?php endif; ?>

            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>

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

        <div class="col-lg-4 col-md-6 col-12">
          <h5 class="footer-title">Links</h5>
          <nav class="d-flex flex-column">
            <a href="index.php" class="footerLinks py-1">Home</a>
            <a href="Courses.php" class="footerLinks py-1">Courses</a>
            <a href="Mentors.php" class="footerLinks py-1">Mentor</a>
            <a href="Comments.php" class="footerLinks py-1">Testimonial</a>
          </nav>
        </div>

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
    </div>
  </footer>

  <script src="JS/bootstrap.bundle.min.js"></script>
</body>

</html>