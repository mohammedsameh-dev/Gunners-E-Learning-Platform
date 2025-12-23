<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // ==========================================
    // Get Form Data
    // ==========================================
    $user_id  = $conn->real_escape_string($_POST['user_id']);
    $username = $conn->real_escape_string($_POST['username']);
    $email    = $conn->real_escape_string($_POST['email']);
    $phone    = $conn->real_escape_string($_POST['phone']);

    // ==========================================
    // Build Update Query
    // ==========================================
    $sql = "UPDATE users SET username='$username', email='$email', phone='$phone'";

    // ==========================================
    // Handle Password Update
    // ==========================================
    if (!empty($_POST['password'])) {
        $password = $conn->real_escape_string($_POST['password']);
        $sql .= ", password='$password'";
    }

    // ==========================================
    // Handle Image Upload
    // ==========================================
    if (isset($_FILES['user_image']) && $_FILES['user_image']['error'] == 0) {
        $target_dir = "IMGS/Users/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

        $file_name = time() . "_" . basename($_FILES["user_image"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["user_image"]["tmp_name"], $target_file)) {
            $sql .= ", image='$file_name'";
        }
    }

    // ==========================================
    // Execute Update
    // ==========================================
    $sql .= " WHERE user_id='$user_id'";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['user_name'] = $username;
        header("Location: Profile.php");
        exit;
    } else {
        echo "Error updating profile: " . $conn->error;
    }
} else {
    header("Location: Profile.php");
    exit;
}
?>