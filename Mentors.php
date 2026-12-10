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
  <title>Meet Our Mentors</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="CSS/Mentors.css">
  <link rel="stylesheet" href="CSS/bootstrap.min.css">
</head>

<body>
  <?php include './components/navbar.php'; ?>

  <section class="mentor-section MS">
    <div class="container">
      <div class="section-header">
        <h2>Meet with our<br>mentors.</h2>
      </div>

      <div class="mentors-container">
        <?php
        // ==========================================
        // Fetch Mentors
        // ==========================================
        include 'db.php';

        $query = "SELECT `name`, `image`, `job_title`, `linkedin_link` FROM `mentors`";
        $allmentors = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($allmentors)):
          $mentor_img = !empty($row['image']) ? basename($row['image']) : 'default.png';
          $linkedin   = trim($row['linkedin_link'] ?? '');
          $valid_url  = filter_var($linkedin, FILTER_VALIDATE_URL) ? $linkedin : '#';
        ?>
          <div class="mentor-card">
            <div class="image-wrapper">
              <img src="IMGS/Mentors/<?php echo htmlspecialchars($mentor_img); ?>" alt="<?php echo htmlspecialchars($row['name'] ?? 'Mentor'); ?>">
              <?php if (!empty($linkedin) && $valid_url !== '#'): ?>
                <a href="<?php echo htmlspecialchars($valid_url); ?>" class="linkedin-badge" target="_blank"
                  rel="noopener noreferrer">
                  <i class="fab fa-linkedin-in"></i>
                </a>
              <?php endif; ?>
            </div>
            <h3><?php echo htmlspecialchars($row['name'] ?? ''); ?></h3>
            <p><?php echo htmlspecialchars($row['job_title'] ?? ''); ?></p>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </section>

  <?php
  include_once("./components/footer.php");
  ?>
