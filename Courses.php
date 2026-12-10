<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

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
  <?php include './components/navbar.php'; ?>

  <?php
  // ==========================================
  // Fetch Courses with Mentor Info
  // ==========================================
  include 'db.php';

  $query = "SELECT c.*, m.name AS mentor_name FROM courses c LEFT JOIN mentors m ON c.mentor_id = m.mentor_id";
  $allcourses = mysqli_query($conn, $query);
  ?>

  <div class="container my-5 pt-5">
    <h1 class="mb-4">Courses</h1>
    <div class="row">
      <?php while ($course = mysqli_fetch_assoc($allcourses)): ?>
        <?php
          $course_id   = (int)$course['course_id'];
          $course_img  = !empty($course['image']) ? basename($course['image']) : 'image.jpg';
          $course_name = !empty($course['title']) ? $course['title'] : 'Name of course';
          $mentor_name = !empty($course['mentor_name']) ? $course['mentor_name'] : 'Unknown';
          $price_text  = (isset($course['price']) && $course['price'] !== '') ? '$' . htmlspecialchars($course['price']) : 'Unknown';
        ?>
        <div class="col-lg-3 col-md-6 col-12 mb-4">
          <div class="card p-0 shadow-sm">
            <div class="image-container">
              <img src="IMGS/Courses/<?php echo htmlspecialchars($course_img); ?>"
                alt="image course" class="course-image" />
              <div class="badge-best-seller">BEST SELLER</div>
            </div>
            <div class="content-wrapper p-3">
              <h1 class="text-truncate course-title">
                <?php echo htmlspecialchars($course_name); ?>
              </h1>
              <h5 class="instructor-name">Mentor:
                <?php echo htmlspecialchars($mentor_name); ?>
              </h5>

              <div class="d-flex justify-content-between align-items-center my-2">
                <span class="price-value">Price: <?php echo $price_text; ?></span>
              </div>

              <?php if (isset($_SESSION['user_id'])): ?>

                <div>
                  <button class="btn btn-primary rounded-3 w-100" style="height: 50px;" data-bs-toggle="modal"
                    data-bs-target="#enrollModal<?php echo $course_id; ?>">
                    Enroll
                  </button>
                </div>

                <div class="modal fade" id="enrollModal<?php echo $course_id; ?>" tabindex="-1">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                      <div class="modal-header">
                        <h5 class="modal-title">Confirm Enrollment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>

                      <div class="modal-body">
                        <p>Are you sure you want to enroll in:</p>
                        <h4 class="text-primary">
                          <?php echo htmlspecialchars($course_name); ?>
                        </h4>
                      </div>

                      <div class="modal-footer">
                        <form action="process_enrollment.php" method="POST">
                          <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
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
      <?php endwhile; ?>
    </div>
  </div>

  <?php include_once("./components/footer.php"); ?>

  <script src="JS/bootstrap.bundle.min.js"></script>
</body>

</html>
