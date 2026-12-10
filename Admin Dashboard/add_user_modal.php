<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Protect file from unauthorized direct access
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// ==========================================
// Add User Logic
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_user') {

    $username = strtolower(trim($_POST['username'] ?? ''));
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $phone    = trim($_POST['phone'] ?? '');
    if (!empty($phone) && !preg_match('/^\+?[0-9]{7,15}$/', $phone)) {
        echo "<script>alert('Please enter a valid phone number (7 to 15 digits).'); window.location.href='admin_panel.php';</script>";
        exit;
    }

    $role     = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'student';

    $image_name = "";
    $is_valid   = true;

    // Validate required and formatted fields
    if (empty($username) || strlen($username) < 3) {
        $is_valid = false;
        echo "<script>alert('Username must be at least 3 characters.');</script>";
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $is_valid = false;
        echo "<script>alert('Please enter a valid email address.');</script>";
    } elseif (empty($password) || strlen($password) < 8) {
        $is_valid = false;
        echo "<script>alert('Password must be at least 8 characters.');</script>";
    }

    // Check if username or email already exists
    if ($is_valid) {
        $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();
        $check_res = $check_stmt->get_result();

        if ($check_res->num_rows > 0) {
            $is_valid = false;
            echo "<script>alert('Username or email already exists.');</script>";
        }
        $check_stmt->close();
    }

    // Validate optional profile picture upload
    if ($is_valid && isset($_FILES['user_image']) && $_FILES['user_image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../IMGS/Users/";

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime_type = $finfo->file($_FILES['user_image']['tmp_name']);

        $allowed_mimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp'
        ];

        if (!array_key_exists($mime_type, $allowed_mimes)) {
            $is_valid = false;
            echo "<script>alert('Only valid image files (JPG, PNG, GIF, WEBP) are allowed!');</script>";
        } else {
            $ext = $allowed_mimes[$mime_type];
            $file_name = time() . "_" . bin2hex(random_bytes(8)) . "." . $ext;
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($_FILES['user_image']['tmp_name'], $target_file)) {
                $image_name = $file_name;
            } else {
                $is_valid = false;
                echo "<script>alert('Failed to upload image.');</script>";
            }
        }
    }

    // Hash password and insert into database
    if ($is_valid) {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, email, password, phone, role, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $username, $email, $password_hashed, $phone, $role, $image_name);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: admin_panel.php");
            exit;
        } else {
            echo "<script>alert('Database error occurred.');</script>";
        }
        $stmt->close();
    }
}
?>

<!-- ==========================================
     Add User Modal
     ========================================== -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-dark">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-danger">👤 Add New User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- User Form -->
            <form id="addUserForm" action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body">

                    <!-- Username -->
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Username</label>
                        <input type="text" name="username" class="form-control form-control-dark"
                            required minlength="3" placeholder="Ex: Ali Hassan">
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Email Address</label>
                        <input type="email" name="email" class="form-control form-control-dark"
                            required placeholder="user@example.com">
                    </div>

                    <!-- Password and Phone -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">Password</label>
                            <input type="password" name="password" class="form-control form-control-dark" required minlength="8">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">Phone</label>
                            <input type="tel" name="phone" pattern="^\+?[0-9]{7,15}$" class="form-control form-control-dark"
                                placeholder="01xxxxxxxxx" title="Enter a valid phone number (7 to 15 digits)">

                        </div>
                    </div>

                    <!-- Role Selection -->
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Role</label>
                        <select name="role" class="form-select form-select-dark" required>
                            <option value="student" selected>Student</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <!-- Profile Picture -->
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Profile Picture</label>
                        <input type="file" name="user_image" class="form-control form-control-dark"
                            accept="image/jpeg,image/png,image/gif,image/webp">
                    </div>

                    <input type="hidden" name="action" value="add_user">
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger btn-sm">💾 Save User</button>
                </div>
            </form>

        </div>
    </div>
</div>