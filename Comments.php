<?php
session_start();
// ==========================================
// COMMENTS/TESTIMONIALS PAGE
// ==========================================

include 'db.php';

// ==========================================
// HELPER FUNCTION: Get Image Source
// ==========================================
function getImageSource($image, $username)
{
  $image_path = "IMGS/Users/" . $image;
  if (!empty($image) && file_exists($image_path)) {
    return $image_path;
  }
  return "https://ui-avatars.com/api/?name=" . urlencode($username) . "&background=random&color=fff";
}

// ==========================================
// 1. Setup Pagination
// ==========================================

$comments_per_page = 9;
$current_page = 1;

// ==========================================
// 2. Handle Filtering
// ==========================================

$course_filter = "";
$where_clause = "";

if (isset($_GET['course_name']) && !empty($_GET['course_name'])) {
  $course_search = $conn->real_escape_string($_GET['course_name']);
  $where_clause = " WHERE co.title LIKE '%$course_search%' ";
  $course_filter = htmlspecialchars($_GET['course_name']);
}

// ==========================================
// Get Total Comments Count
// ==========================================

$count_sql = "
    SELECT COUNT(c.comment_id) as total_count
    FROM comments c
    JOIN users u ON c.user_id = u.user_id
    JOIN courses co ON c.course_id = co.course_id 
    {$where_clause}
";

$count_result = $conn->query($count_sql);
$total_comments = $count_result->fetch_assoc()['total_count'];
$comments_loaded = $comments_per_page;

// ==========================================
// Fetch Initial Comments
// ==========================================

$sql = "
    SELECT 
        c.content, 
        u.username,
        u.image,
        co.title 
    FROM comments c
    JOIN users u ON c.user_id = u.user_id
    JOIN courses co ON c.course_id = co.course_id 
    {$where_clause}
    ORDER BY c.created_at DESC
    LIMIT {$comments_per_page}
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Testimonials</title>
  <link rel="stylesheet" href="CSS/bootstrap.min.css">
  <link rel="stylesheet" href="CSS/Comments.css">
  <!-- jQuery Library -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="JS/bootstrap.bundle.min.js"></script>
</head>

<body>
  <!-- Navigation -->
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

  <!-- Main Container -->
  <div class="container my-5 pt-5">
    <h2 class="text-center mb-5 pt-5 font-weight-bold">Student Testimonials</h2>

    <!-- Filter Section -->
    <div class="row mb-5">
      <div class="col-12 text-center justify-content-center d-flex">
        <form action="" method="GET" class="form-inline ">
          <label class="mr-2 font-weight-bold">Filter by Course Name:</label>
          <input type="text" name="course_name" class="form-control mr-2" placeholder="e.g. Web Development"
            value="<?php echo $course_filter; ?>">
          <br>
          <button type="submit" class="btn btn-primary">Filter</button>
          <a href="Comments.php" class="btn btn-secondary ml-2">Show All</a>
        </form>
      </div>
    </div>

    <!-- Comments Container -->
    <div class="row" id="comments-container">
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <?php $img_src = getImageSource($row['image'], $row['username']); ?>
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="testimonial-box">
              <div class="text-center">
                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($row['username']); ?>"
                  class="user-image">
              </div>
              <p class="comment-content">"<?php echo htmlspecialchars($row['content']); ?>"</p>
              <h5 class="reviewer-name"><?php echo htmlspecialchars($row['username']); ?></h5>
              <p class="reviewer-title">Student</p>
              <p class="course-name-display">Course: <?php echo htmlspecialchars($row['title']); ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="col-12 text-center text-muted">
          <p>No testimonials found.</p>
        </div>
      <?php endif; ?>
    </div>

    <!-- Load More Button -->
    <?php if ($total_comments > $comments_loaded): ?>
      <div class="row my-4">
        <div class="col-12 text-center">
          <button id="load-more-btn" class="btn btn-lg btn-outline-primary" data-offset="<?php echo $comments_loaded; ?>"
            data-limit="<?php echo $comments_per_page; ?>" data-filter="<?php echo htmlspecialchars($course_filter); ?>">
            Show More (<?php echo $total_comments - $comments_loaded; ?> remaining)
          </button>
        </div>
      </div>
    <?php endif; ?>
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

  <!-- JavaScript -->
  <script>
    $(document).ready(function () {
      $('#load-more-btn').on('click', function () {
        var button = $(this);
        var offset = button.data('offset');
        var limit = button.data('limit');
        var filter = button.data('filter');

        // Show loading state
        button.text('Loading...').prop('disabled', true);

        // Fetch more comments via AJAX
        $.ajax({
          url: 'load_more_comments.php',
          type: 'GET',
          dataType: 'html',
          data: {
            offset: offset,
            limit: limit,
            course_name: filter
          },
          success: function (response) {
            // Append new comments to container
            $('#comments-container').append(response);

            // Update offset for next load
            var newOffset = offset + limit;
            button.data('offset', newOffset);

            // Calculate and display remaining comments
            var totalComments = <?php echo $total_comments; ?>;
            var remaining = totalComments - newOffset;

            // Update button text or hide if all loaded
            if (remaining > 0) {
              button.text('Show More (' + remaining + ' remaining)').prop('disabled', false);
            } else {
              button.text('All comments loaded').prop('disabled', true).hide();
            }
          },
          error: function (xhr, status, error) {
            console.log('Error:', error);
            button.text('Error loading comments. Try again!').prop('disabled', false);
          }
        });
      });
    });
  </script>

</body>

</html>

<?php $conn->close(); ?>