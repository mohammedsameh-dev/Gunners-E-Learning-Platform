<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
// ==========================================
// COMMENTS/TESTIMONIALS PAGE
// ==========================================

include 'db.php';

// ==========================================
// HELPER FUNCTION: Get Image Source
// ==========================================
function getImageSource($image, $username)
{
  $image_path = "IMGS/Users/" . basename($image ?? '');
  if (!empty($image) && file_exists($image_path)) {
    return $image_path;
  }
  return "https://ui-avatars.com/api/?name=" . urlencode($username) . "&background=random&color=fff";
}

// ==========================================
// 1. Setup Pagination & Filtering
// ==========================================
$comments_per_page = 9;
$raw_course_name   = trim($_GET['course_name'] ?? '');
$course_filter     = htmlspecialchars($raw_course_name);
$has_filter        = !empty($raw_course_name);
$search_param      = "%" . $raw_course_name . "%";

// ==========================================
// 2. Get Total Comments Count
// ==========================================
if ($has_filter) {
  $count_stmt = $conn->prepare("
      SELECT COUNT(c.comment_id) as total_count
      FROM comments c
      JOIN users u ON c.user_id = u.user_id
      JOIN courses co ON c.course_id = co.course_id 
      WHERE co.title LIKE ?
  ");
  $count_stmt->bind_param("s", $search_param);
} else {
  $count_stmt = $conn->prepare("
      SELECT COUNT(c.comment_id) as total_count
      FROM comments c
      JOIN users u ON c.user_id = u.user_id
      JOIN courses co ON c.course_id = co.course_id
  ");
}

$count_stmt->execute();
$total_comments = (int)($count_stmt->get_result()->fetch_assoc()['total_count'] ?? 0);
$count_stmt->close();

$comments_loaded = $comments_per_page;

// ==========================================
// 3. Fetch Initial Comments
// ==========================================
if ($has_filter) {
  $stmt = $conn->prepare("
      SELECT 
          c.content, 
          u.username,
          u.image,
          co.title 
      FROM comments c
      JOIN users u ON c.user_id = u.user_id
      JOIN courses co ON c.course_id = co.course_id 
      WHERE co.title LIKE ?
      ORDER BY c.created_at DESC
      LIMIT ?
  ");
  $stmt->bind_param("si", $search_param, $comments_per_page);
} else {
  $stmt = $conn->prepare("
      SELECT 
          c.content, 
          u.username,
          u.image,
          co.title 
      FROM comments c
      JOIN users u ON c.user_id = u.user_id
      JOIN courses co ON c.course_id = co.course_id 
      ORDER BY c.created_at DESC
      LIMIT ?
  ");
  $stmt->bind_param("i", $comments_per_page);
}

$stmt->execute();
$result = $stmt->get_result();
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
  <?php include './components/navbar.php'; ?>

  <!-- Main Container -->
  <div class="container my-5 pt-5">
    <h2 class="text-center mb-5 pt-5 font-weight-bold">Student Testimonials</h2>

    <!-- Filter Section -->
    <div class="row mb-5">
      <div class="col-12 text-center justify-content-center d-flex">
        <form action="" method="GET" class="form-inline">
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
                <img src="<?php echo htmlspecialchars($img_src); ?>" alt="<?php echo htmlspecialchars($row['username']); ?>"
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
            data-limit="<?php echo $comments_per_page; ?>" data-filter="<?php echo $course_filter; ?>">
            Show More (<?php echo $total_comments - $comments_loaded; ?> remaining)
          </button>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <?php include_once("./components/footer.php"); ?>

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

<?php
$stmt->close();
$conn->close();
?>
