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
// Add Mentor Logic
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_mentor') {

    $name          = trim($_POST['name'] ?? '');
    $email         = strtolower(trim($_POST['email'] ?? ''));
    $phone         = trim($_POST['phone'] ?? '');
    if (!empty($phone) && !preg_match('/^\+?[0-9]{7,15}$/', $phone)) {
        echo "<script>alert('Please enter a valid phone number (7 to 15 digits).'); window.location.href='admin_panel.php';</script>";
        exit;
    }
    $job_title     = trim($_POST['job_title'] ?? '');
    $linkedin_link = trim($_POST['linkedin_link'] ?? '');

    $image_name = "";
    $is_valid   = true;

    // Validate required and formatted fields
    if (empty($name) || empty($email) || empty($job_title)) {
        $is_valid = false;
        echo "<script>alert('Name, email, and job title are required.');</script>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $is_valid = false;
        echo "<script>alert('Invalid email format.');</script>";
    } elseif (!empty($linkedin_link) && !filter_var($linkedin_link, FILTER_VALIDATE_URL)) {
        $is_valid = false;
        echo "<script>alert('Invalid LinkedIn URL.');</script>";
    }

    // Validate optional profile picture upload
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

    // Insert into database using Prepared Statement
    if ($is_valid) {
        $stmt = $conn->prepare("INSERT INTO mentors (name, email, phone, job_title, linkedin_link, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $phone, $job_title, $linkedin_link, $image_name);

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
     Add Mentor Modal
     ========================================== -->
<div class="modal fade" id="addMentorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-dark">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-danger">👨‍🏫 Add New Mentor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Mentor Form -->
            <form id="addMentorForm" action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body">

                    <!-- Full Name -->
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Full Name</label>
                        <input type="text" name="name" class="form-control form-control-dark"
                            required placeholder="Ex: Dr. Ahmed Ali">
                    </div>

                    <!-- Email and Phone -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">Email Address</label>
                            <input type="email" name="email" class="form-control form-control-dark"
                                required placeholder="name@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">Phone Number</label>
                            <input type="tel" name="phone" pattern="^\+?[0-9]{7,15}$" class="form-control form-control-dark"
                                placeholder="01xxxxxxxxx" title="Enter a valid phone number (7 to 15 digits)">

                        </div>
                    </div>

                    <!-- Job Title -->
                    <div class=" mb-3">
                        <label class="form-label text-secondary small">Job Title</label>
                        <input type="text" name="job_title" class="form-control form-control-dark"
                            required placeholder="Ex: Backend Developer">
                    </div>

                    <!-- LinkedIn Profile -->
                    <div class="mb-3">
                        <label class="form-label text-secondary small">LinkedIn Profile</label>
                        <input type="url" name="linkedin_link" class="form-control form-control-dark"
                            placeholder="https://linkedin.com/in/...">
                    </div>

                    <!-- Profile Picture -->
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Profile Picture</label>
                        <input type="file" name="mentor_image" class="form-control form-control-dark"
                            accept="image/jpeg,image/png,image/gif,image/webp">
                    </div>

                    <input type="hidden" name="action" value="add_mentor">
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger btn-sm">💾 Save Mentor</button>
                </div>
            </form>

        </div>
    </div>
</div>