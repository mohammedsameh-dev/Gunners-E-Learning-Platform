<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==========================================
// Authentication Check
// ==========================================
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$user_id       = intval($_SESSION['user_id']);
$is_admin      = (($_SESSION['role'] ?? '') === 'admin');
$course_id     = intval($_GET['course_id'] ?? 0);
$course_data   = null;
$comment_error = '';

// ==========================================
// Get Course Data & Verify Enrollment
// ==========================================
if ($course_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM courses WHERE course_id = ? LIMIT 1");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $course_data = $result->fetch_assoc();
    } else {
        $stmt->close();
        header("Location: Enrollments.php");
        exit;
    }
    $stmt->close();

    // Ensure student is enrolled in this course (admins bypass this check)
    if (!$is_admin) {
        $enroll_stmt = $conn->prepare("SELECT enrollment_id FROM enrollments WHERE user_id = ? AND course_id = ? LIMIT 1");
        $enroll_stmt->bind_param("ii", $user_id, $course_id);
        $enroll_stmt->execute();
        $is_enrolled = $enroll_stmt->get_result()->num_rows > 0;
        $enroll_stmt->close();

        if (!$is_enrolled) {
            header("Location: Enrollments.php");
            exit;
        }
    }
} else {
    header("Location: Enrollments.php");
    exit;
}

// ==========================================
// Handle Comment Submission
// ==========================================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['comment_content'])) {
    $content = trim($_POST['comment_content']);

    if (empty($content)) {
        $comment_error = "Comment cannot be empty.";
    } else {
        $created_at = date('Y-m-d H:i:s');

        $insert_stmt = $conn->prepare("INSERT INTO comments (content, user_id, course_id, created_at) VALUES (?, ?, ?, ?)");
        $insert_stmt->bind_param("siis", $content, $user_id, $course_id, $created_at);

        if ($insert_stmt->execute()) {
            $insert_stmt->close();
            header("Location: CourseDetails.php?course_id=" . $course_id . "&success=1");
            exit;
        } else {
            $comment_error = "Error saving comment.";
        }
        $insert_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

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
<?php include './components/navbar.php'; ?>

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

            <form method="POST" action="CourseDetails.php?course_id=<?php echo $course_id; ?>">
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
