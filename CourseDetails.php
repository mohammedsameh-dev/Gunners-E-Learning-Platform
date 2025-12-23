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
$course_id = null;
$course_data = null;
$comment_error = '';

// ==========================================
// Get Course Data
// ==========================================
if (isset($_GET['course_id'])) {
    $course_id = mysqli_real_escape_string($conn, $_GET['course_id']);

    $course_query = "SELECT * FROM courses WHERE course_id = '$course_id'";
    $result = mysqli_query($conn, $course_query);
    if (mysqli_num_rows($result) > 0) {
        $course_data = mysqli_fetch_assoc($result);
    } else {
        header("Location: Enrollments.php");
        exit;
    }
} else {
    header("Location: Enrollments.php");
    exit;
}

// ==========================================
// Handle Comment Submission
// ==========================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['comment_content'])) {
    $content = trim($_POST['comment_content']);

    if (empty($content)) {
        $comment_error = "Comment cannot be empty.";
    } else {
        $created_at = date('Y-m-d H:i:s'); 
        $safe_content = mysqli_real_escape_string($conn, $content);

        $insert_query = "INSERT INTO comments (content, user_id, course_id, created_at) 
                         VALUES ('$safe_content', '$user_id', '$course_id', '$created_at')";

        if (mysqli_query($conn, $insert_query)) {
            header("Location: CourseDetails.php?course_id=" . $course_id . "&success=1");
            exit; 
        } else {
            $comment_error = "Error saving comment: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class: <?php echo htmlspecialchars($course_data['title']); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/bootstrap.min.css">
    <link rel="stylesheet" href="CSS/Courses.css">
    <style>
        .comment-form-section {
            padding: 40px 0;
            background-color: #f8f9fa;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 shadow-sm fixed-top">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="navbar-brand fw-bold" href="#">
                <img src="IMGS/Logos/logo.svg" style="height: 40px" alt="Logo" />
            </div>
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
        <h1 class="mb-2 mt-5">Course Page: <?php echo htmlspecialchars($course_data['title']); ?></h1>

        <div class="course-content bg-light p-4 rounded mb-5">
            <h3 class="text-primary">Welcome to the Class!</h3>
        </div>

        <div class="comment-form-section rounded shadow-sm p-4">
            <h3 class="mb-4">💬 Add your comment on the course</h3>

            <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                <div class="alert alert-success" role="alert">
                    ✅ Comment saved successfully!
                </div>
            <?php endif; ?>

            <?php if (!empty($comment_error)): ?>
                <div class="alert alert-danger" role="alert">
                    ❌ Error: <?php echo htmlspecialchars($comment_error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="CourseDetails.php?course_id=<?php echo htmlspecialchars($course_id); ?>">
                <div class="mb-3">
                    <label for="comment_content" class="form-label fw-bold">Your Comment:</label>
                    <textarea class="form-control" id="comment_content" name="comment_content" rows="5" required
                        placeholder="Write your opinion or question here..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Comment</button>
            </form>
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
    </footer>
    <script src="JS/bootstrap.bundle.min.js"></script>
</body>

</html>