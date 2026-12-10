<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';

// ==========================================
// Authentication Check
// ==========================================
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ==========================================
    // Get & Validate Form Data (Use Session ID)
    // ==========================================
    $user_id  = intval($_SESSION['user_id']);
    $username = strtolower(trim($_POST['username'] ?? ''));
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || strlen($username) < 3) {
        echo "<script>alert('Username must be at least 3 characters.'); window.location.href='Profile.php';</script>";
        exit;
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Please enter a valid email address.'); window.location.href='Profile.php';</script>";
        exit;
    }
    if (!empty($phone) && !preg_match('/^\+?[0-9]{7,15}$/', $phone)) {
        echo "<script>alert('Please enter a valid phone number (7 to 15 digits).'); window.location.href='Profile.php';</script>";
        exit;
    }

    if (!empty($password) && strlen($password) < 8) {
        echo "<script>alert('New password must be at least 8 characters.'); window.location.href='Profile.php';</script>";
        exit;
    }


    // ==========================================
    // Check Duplicate Username or Email
    // ==========================================
    $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE (username = ? OR email = ?) AND user_id != ? LIMIT 1");
    $check_stmt->bind_param("ssi", $username, $email, $user_id);
    $check_stmt->execute();
    if ($check_stmt->get_result()->num_rows > 0) {
        $check_stmt->close();
        echo "<script>alert('Username or email is already taken.'); window.location.href='Profile.php';</script>";
        exit;
    }
    $check_stmt->close();

    // ==========================================
    // Handle Image Upload (MIME Validation)
    // ==========================================
    $image_name = null;
    if (isset($_FILES['user_image']) && $_FILES['user_image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "IMGS/Users/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime_type = $finfo->file($_FILES['user_image']['tmp_name']);

        $allowed_mimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp'
        ];

        if (!array_key_exists($mime_type, $allowed_mimes)) {
            echo "<script>alert('Only valid image files (JPG, PNG, GIF, WEBP) are allowed.'); window.location.href='Profile.php';</script>";
            exit;
        }

        $ext = $allowed_mimes[$mime_type];
        $file_name = time() . "_" . bin2hex(random_bytes(8)) . "." . $ext;
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["user_image"]["tmp_name"], $target_file)) {
            $image_name = $file_name;
        }
    }

    // ==========================================
    // Build & Execute Prepared Update Query
    // ==========================================
    $fields = ["username = ?", "email = ?", "phone = ?"];
    $types  = "sss";
    $params = [$username, $email, $phone];

    if (!empty($password)) {
        $fields[] = "password = ?";
        $types   .= "s";
        $params[] = password_hash($password, PASSWORD_DEFAULT);
    }

    if ($image_name !== null) {
        $fields[] = "image = ?";
        $types   .= "s";
        $params[] = $image_name;
    }

    $types   .= "i";
    $params[] = $user_id;

    $sql  = "UPDATE users SET " . implode(", ", $fields) . " WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        $_SESSION['user_name']  = $username;
        $_SESSION['user_email'] = $email;
        $stmt->close();
        $conn->close();
        header("Location: Profile.php");
        exit;
    } else {
        $stmt->close();
        $conn->close();
        echo "<script>alert('Error updating profile.'); window.location.href='Profile.php';</script>";
        exit;
    }
} else {
    header("Location: Profile.php");
    exit;
}
