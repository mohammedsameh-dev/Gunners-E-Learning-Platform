<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$name = $email = "";
$name_error = $email_error = $password_error = $general_error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Submit'])) {
    require_once("db.php");

    $name = strtolower(trim($_POST['user-name'] ?? ''));
    $email = strtolower(trim($_POST['user-email'] ?? ''));
    $password = $_POST['user-password'] ?? '';
    $is_valid = true;

    if (empty($name)) {
        $name_error = "Please enter your username";
        $is_valid = false;
    } elseif (strlen($name) < 3) {
        $name_error = "Name must be at least 3 characters";
        $is_valid = false;
    } elseif (is_numeric($name)) {
        $name_error = "Name cannot be a number";
        $is_valid = false;
    }

    if (empty($email)) {
        $email_error = "Please enter your email";
        $is_valid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_error = "Invalid email format";
        $is_valid = false;
    }

    if (empty($password)) {
        $password_error = "Please enter your password";
        $is_valid = false;
    } elseif (strlen($password) < 8) {
        $password_error = "Password must be at least 8 characters";
        $is_valid = false;
    }

    if ($is_valid) {
        $stmt = $conn->prepare("SELECT username, email FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param("ss", $name, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $existing_user = $result->fetch_assoc();

            if ($existing_user['username'] === $name) {
                $name_error = "This username already exists";
                $is_valid = false;
            }
            if ($existing_user['email'] === $email) {
                $email_error = "This email already exists";
                $is_valid = false;
            }
        }
        $stmt->close();
    }

    if ($is_valid) {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        $insert_stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $insert_stmt->bind_param("sss", $name, $email, $password_hashed);

        if ($insert_stmt->execute()) {
            $insert_stmt->close();
            header("Location: login.php?registered=1");
            exit;
        } else {
            $general_error = "Something went wrong. Please try again later.";
        }
        $insert_stmt->close();
    }
}
