<?php
session_start();
include 'db.php';

// ==========================================
// Authentication Check
// ==========================================
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
$action = $_POST['action'] ?? "";

// ==========================================
// Validate Request
// ==========================================
if ($action !== "enroll" || $course_id == 0) {
    header('Location: Courses.php?error=invalid_request');
    exit();
}

// ==========================================
// Check Existing Enrollment
// ==========================================
$check_query = "SELECT * FROM enrollments WHERE user_id = $user_id AND course_id = $course_id";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) > 0) {
    header('Location: Courses.php?error=already_enrolled');
    exit();
}

// ==========================================
// Process Enrollment
// ==========================================
$insert_query = "INSERT INTO enrollments (user_id, course_id) VALUES ($user_id, $course_id)";
if (mysqli_query($conn, $insert_query)) {
    header('Location: Courses.php?success=enrolled');
} else {
    header('Location: Courses.php?error=db_error');
}

exit();
?>