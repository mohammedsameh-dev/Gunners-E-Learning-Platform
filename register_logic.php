<?php
// ==========================================
// USER REGISTRATION
// ==========================================

if (isset($_POST['Submit'])) {
    include("db.php");

    // ==========================================
    // Get Form Input
    // ==========================================
    $Name = mysqli_real_escape_string($conn, strtolower($_POST['user-name']));
    $Email = mysqli_real_escape_string($conn, $_POST['user-email']);
    $Password = mysqli_real_escape_string($conn, $_POST['user-password']);

    $errors = 0;

    // ==========================================
    // Check Username Exists
    // ==========================================
    $check_user_name = "SELECT * FROM users WHERE username = '$Name'";
    $check_result_name = mysqli_query($conn, $check_user_name);
    $num_name_row = mysqli_num_rows($check_result_name);

    if($num_name_row != 0){
        $name_error = '<p id="errors">This username already exists</p>';
        $errors = 1;
    }

    // ==========================================
    // Check Email Exists
    // ==========================================
    $check_user_email = "SELECT * FROM users WHERE email = '$Email'";
    $check_result_email = mysqli_query($conn, $check_user_email);
    $num_email_row = mysqli_num_rows($check_result_email);

    if($num_email_row != 0){
        $email_error = '<p id="errors">This email already exists</p>';
        $errors = 1;
    }

    // ==========================================
    // Validate Username
    // ==========================================
    if (empty($Name)) {
        $name_error = '<p id="errors">Please enter your username</p>';
        $errors = 1;
    } elseif (strlen($Name) < 3) {
        $name_error = '<p id="errors">Name must be at least 3 characters</p>';
        $errors = 1;
    } elseif (is_numeric($Name)) {
        $name_error = '<p id="errors">Name cannot be a number</p>';
        $errors = 1;
    }

    // ==========================================
    // Validate Email
    // ==========================================
    if (empty($Email)) {
        $email_error = '<p id="errors">Please enter your email</p>';
        $errors = 1;
    } elseif (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        $email_error = '<p id="errors">Invalid email format</p>';
        $errors = 1;
    }

    // ==========================================
    // Validate Password
    // ==========================================
    if (empty($Password)) {
        $password_error = '<p id="errors">Please enter your password</p>';
        $errors = 1;
    } elseif (strlen($Password) < 8) {
        $password_error = '<p id="errors">Password must be at least 8 characters</p>';
        $errors = 1;
    }

    // ==========================================
    // Insert User
    // ==========================================
    if ($errors == 0 && $num_name_row == 0 && $num_email_row == 0) {
        $PasswordHashed = password_hash($Password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (username, email, password) 
                  VALUES ('$Name', '$Email', '$PasswordHashed')";
        mysqli_query($conn, $query);

        header("Location: login.php");
        exit;
    } else {
        include("register.php");
    }
}
?>