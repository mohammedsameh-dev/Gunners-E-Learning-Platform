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
// Edit Mentor Logic
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit_mentor') {

    $id       = intval($_POST['mentor_id'] ?? 0);
    $name     = trim($_POST['name'] ?? '');
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $phone    = trim($_POST['phone'] ?? '');
    if (!empty($phone) && !preg_match('/^\+?[0-9]{7,15}$/', $phone)) {
        echo "<script>alert('Please enter a valid phone number (7 to 15 digits).'); window.location.href='admin_panel.php';</script>";
        exit;
    }
    $job      = trim($_POST['job_title'] ?? '');
    $linkedin = trim($_POST['linkedin_link'] ?? '');

    $image_name = null;
    $is_valid   = true;

    // Validate required and formatted fields
    if ($id <= 0 || empty($name) || empty($email) || empty($job)) {
        $is_valid = false;
        echo "<script>alert('Name, email, and job title are required.');</script>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $is_valid = false;
        echo "<script>alert('Invalid email format.');</script>";
    } elseif (!empty($linkedin) && !filter_var($linkedin, FILTER_VALIDATE_URL)) {
        $is_valid = false;
        echo "<script>alert('Invalid LinkedIn URL.');</script>";
    }

    // Validate optional new profile picture upload
    if ($is_valid && isset($_FILES['mentor_image']) && $_FILES['mentor_image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../IMGS/Mentors/";

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime_type = $finfo->file($_FILES['mentor_image']['tmp_name']);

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

            if (move_uploaded_file($_FILES['mentor_image']['tmp_name'], $target_file)) {
                $image_name = $file_name;
            } else {
                $is_valid = false;
                echo "<script>alert('Failed to upload image.');</script>";
            }
        }
    }

    // Update mentor using Prepared Statements
    if ($is_valid) {
        if ($image_name !== null) {
            $stmt = $conn->prepare("UPDATE mentors SET name = ?, email = ?, phone = ?, job_title = ?, linkedin_link = ?, image = ? WHERE mentor_id = ?");
            $stmt->bind_param("ssssssi", $name, $email, $phone, $job, $linkedin, $image_name, $id);
        } else {
            $stmt = $conn->prepare("UPDATE mentors SET name = ?, email = ?, phone = ?, job_title = ?, linkedin_link = ? WHERE mentor_id = ?");
            $stmt->bind_param("sssssi", $name, $email, $phone, $job, $linkedin, $id);
        }

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: admin_panel.php");
            exit;
        } else {
            echo "<script>alert('Error updating mentor.');</script>";
        }
        $stmt->close();
    }
}
?>

<div class="modal fade" id="editMentorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="background-color: #1a1a1a; border: 1px solid #ffc107; color: #e0e0e0;">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title text-warning">✏️ Edit Mentor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editMentorForm" action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="mentor_id" id="edit_mentor_id">

                    <div class="mb-3">
                        <label class="small text-secondary">Name</label>
                        <input type="text" name="name" id="edit_mentor_name" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">Email</label>
                        <input type="email" name="email" id="edit_mentor_email" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">Phone</label>
                        <input type="tel" name="phone" id="edit_mentor_phone" pattern="^\+?[0-9]{7,15}$" title="Enter a valid phone number (7 to 15 digits)" class="form-control bg-dark text-white border-secondary">

                        <div class="mb-3">
                            <label class="small text-secondary">Job Title</label>
                            <input type="text" name="job_title" id="edit_mentor_job" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="small text-secondary">LinkedIn</label>
                            <input type="url" name="linkedin_link" id="edit_mentor_linkedin" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="mb-3">
                            <label class="small text-secondary">New Image (Optional)</label>
                            <input type="file" name="mentor_image" class="form-control bg-dark text-white border-secondary" accept="image/jpeg,image/png,image/gif,image/webp">
                        </div>

                        <input type="hidden" name="action" value="edit_mentor">
                    </div>
                    <div class="modal-footer border-top border-secondary">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-warning">Update Mentor</button>
                    </div>
            </form>
        </div>
    </div>
</div>