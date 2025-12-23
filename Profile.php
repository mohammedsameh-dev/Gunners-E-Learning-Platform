<?php
session_start();
include 'db.php';

// ==========================================
// Authentication Check
// ==========================================
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

// ==========================================
// Fetch User Data
// ==========================================
$sql = "SELECT * FROM users WHERE user_id = '$user_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $user = $result->fetch_assoc();
} else {
  echo "User not found!";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profile Page</title>
  <link rel="stylesheet" href="CSS/bootstrap.min.css" />
  <link rel="stylesheet" href="CSS/Profile.css" />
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
          <li class="nav-item"><a class="nav-link" href="Enrollments.php">Enrollments</a></li>
          <li class="nav-item"><a class="nav-link" href="Profile.php">Profile</a></li>
          <a href="logout.php">
            <button class="btn btn-danger rounded-5" style="height: 60px; width: 150px">Logout</button>
          </a>
        </ul>
      </div>
    </div>
  </nav>

  <div class="profile-card" style="margin-top: 120px;">
    <?php if (!empty($user['image'])): ?>
      <img src="IMGS/Users/<?php echo htmlspecialchars($user['image']); ?>" class="profile-img mb-3"
        style="object-fit:cover;" />
    <?php else: ?>
      <img src="IMGS/Logos/User avatar.png" class="profile-img mb-3" />
    <?php endif; ?>

    <h2 class="fw-bold">
      <?php echo htmlspecialchars($user['username']); ?>
    </h2>

    <h5 class="text-secondary">
      <?php echo ucfirst(htmlspecialchars($user['role'])); ?>
    </h5>

    <hr />

    <p><b>Username:</b> <?php echo htmlspecialchars($user['username']); ?></p>
    <p><b>Email:</b> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><b>Phone:</b> <?php echo htmlspecialchars($user['phone'] ?? 'Not set'); ?></p>

    <button class="btn btn-success mt-3 w-100" data-bs-toggle="modal" data-bs-target="#editModal">
      Edit
    </button>

  </div>

  <div class="modal fade" id="editModal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Profile</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <form action="update_profile.php" method="POST" enctype="multipart/form-data">
          <div class="modal-body">

            <div class="mb-3">
              <label class="small text-secondary">Username</label>
              <input class="form-control" type="text" name="username"
                value="<?php echo htmlspecialchars($user['username']); ?>" required />
            </div>

            <div class="mb-3">
              <label class="small text-secondary">Email</label>
              <input class="form-control" type="email" name="email"
                value="<?php echo htmlspecialchars($user['email']); ?>" required />
            </div>

            <div class="mb-3">
              <label class="small text-secondary">Phone</label>
              <input class="form-control" type="text" name="phone"
                value="<?php echo htmlspecialchars($user['phone']); ?>" />
            </div>

            <div class="mb-3">
              <label class="small text-secondary">New Password (leave blank to keep current)</label>
              <input class="form-control" type="password" name="password" placeholder="Enter new password" />
            </div>

            <div class="mb-3">
              <label class="small text-secondary">Profile Image</label>
              <input class="form-control" type="file" name="user_image" accept="image/*" />
            </div>

            <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save Changes</button>
          </div>
        </form>
      </div>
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