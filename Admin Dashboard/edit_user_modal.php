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
// Edit User Logic
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit_user') {

    $id       = intval($_POST['user_id'] ?? 0);
    $username = strtolower(trim($_POST['username'] ?? ''));
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $phone    = trim($_POST['phone'] ?? '');
    if (!empty($phone) && !preg_match('/^\+?[0-9]{7,15}$/', $phone)) {
        echo "<script>alert('Please enter a valid phone number (7 to 15 digits).'); window.location.href='admin_panel.php';</script>";
        exit;
    }

    $role     = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'student';

    $image_name = null;
    $is_valid   = true;

    // Validate required and formatted fields
    if ($id <= 0 || empty($username) || strlen($username) < 3) {
        $is_valid = false;
        echo "<script>alert('Username must be at least 3 characters.');</script>";
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $is_valid = false;
        echo "<script>alert('Please enter a valid email address.');</script>";
    } elseif (!empty($password) && strlen($password) < 8) {
        $is_valid = false;
        echo "<script>alert('New password must be at least 8 characters.');</script>";
    }

    // Check if username or email is already taken by another user
    if ($is_valid) {
        $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE (username = ? OR email = ?) AND user_id != ? LIMIT 1");
        $check_stmt->bind_param("ssi", $username, $email, $id);
        $check_stmt->execute();
        $check_res = $check_stmt->get_result();

        if ($check_res->num_rows > 0) {
            $is_valid = false;
            echo "<script>alert('Username or email is already in use by another account.');</script>";
        }
        $check_stmt->close();
    }

    // Validate optional new profile picture upload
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

    // Update user using Prepared Statements
    if ($is_valid) {
        $fields = ["username = ?", "email = ?", "phone = ?", "role = ?"];
        $types  = "ssss";
        $params = [$username, $email, $phone, $role];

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
        $params[] = $id;

        $sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: admin_panel.php");
            exit;
        } else {
            echo "<script>alert('Error updating user.');</script>";
        }
        $stmt->close();
    }
}
?>

<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="background-color: #1a1a1a; border: 1px solid #ffc107; color: #e0e0e0;">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title text-warning">✏️ Edit User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editUserForm" action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="user_id" id="edit_user_id">

                    <div class="mb-3">
                        <label class="small text-secondary">Username</label>
                        <input type="text" name="username" id="edit_user_name" class="form-control bg-dark text-white border-secondary" required minlength="3">
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">Email</label>
                        <input type="email" name="email" id="edit_user_email" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">Password (Leave blank to keep)</label>
                        <input type="password" name="password" class="form-control bg-dark text-white border-secondary" minlength="8">
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">Phone</label>
                        <input type="tel" name="phone" id="edit_user_phone" pattern="^\+?[0-9]{7,15}$" title="Enter a valid phone number (7 to 15 digits)" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">Role</label>
                        <select name="role" id="edit_user_role" class="form-select bg-dark text-white border-secondary">
                            <option value="student">Student</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">New Image (Optional)</label>
                        <input type="file" name="user_image" class="form-control bg-dark text-white border-secondary" accept="image/jpeg,image/png,image/gif,image/webp">
                    </div>

                    <input type="hidden" name="action" value="edit_user">
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>