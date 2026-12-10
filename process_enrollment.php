<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';

// ==========================================
// Authentication Check
// ==========================================
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// ==========================================
// Validate Request Method & Inputs
// ==========================================
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Courses.php?error=invalid_request');
    exit();
}

$user_id   = intval($_SESSION['user_id']);
$course_id = intval($_POST['course_id'] ?? 0);
$action    = $_POST['action'] ?? '';

if ($action !== 'enroll' || $course_id <= 0) {
    header('Location: Courses.php?error=invalid_request');
    exit();
}

// ==========================================
// Verify Course Exists
// ==========================================
$course_stmt = $conn->prepare("SELECT course_id FROM courses WHERE course_id = ? LIMIT 1");
$course_stmt->bind_param("i", $course_id);
$course_stmt->execute();
$course_exists = $course_stmt->get_result()->num_rows > 0;
$course_stmt->close();

if (!$course_exists) {
    header('Location: Courses.php?error=invalid_course');
    exit();
}

// ==========================================
// Check Existing Enrollment
// ==========================================
$check_stmt = $conn->prepare("SELECT enrollment_id FROM enrollments WHERE user_id = ? AND course_id = ? LIMIT 1");
$check_stmt->bind_param("ii", $user_id, $course_id);
$check_stmt->execute();
$already_enrolled = $check_stmt->get_result()->num_rows > 0;
$check_stmt->close();

if ($already_enrolled) {
    header('Location: Courses.php?error=already_enrolled');
    exit();
}

// ==========================================
// Process Enrollment
// ==========================================
$insert_stmt = $conn->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
$insert_stmt->bind_param("ii", $user_id, $course_id);

if ($insert_stmt->execute()) {
    $insert_stmt->close();
    $conn->close();
    header('Location: Courses.php?success=enrolled');
    exit();
} else {
    $insert_stmt->close();
    $conn->close();
    header('Location: Courses.php?error=db_error');
    exit();
}
?>
