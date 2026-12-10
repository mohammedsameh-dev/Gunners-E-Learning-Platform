<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// ==========================================
// Add Course Logic
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_course') {

    $title       = trim($_POST['title'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $mentor_id   = intval($_POST['mentor_id'] ?? 0);
    if ($price < 0 || !is_numeric($_POST['price'] ?? '')) {
        echo "<script>alert('Price must be 0 or greater.'); window.location.href='admin_panel.php';</script>";
        exit;
    }

    $image_name = "";
    $upload_ok  = true;

    if (isset($_FILES['course_image']) && $_FILES['course_image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../IMGS/Courses/";

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime_type = $finfo->file($_FILES['course_image']['tmp_name']);

        $allowed_mimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp'
        ];

        if (!array_key_exists($mime_type, $allowed_mimes)) {
            $upload_ok = false;
            echo "<script>alert('Only valid image files (JPG, PNG, GIF, WEBP) are allowed!');</script>";
        } else {
            $ext = $allowed_mimes[$mime_type];
            $file_name = time() . "_" . bin2hex(random_bytes(8)) . "." . $ext;
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($_FILES['course_image']['tmp_name'], $target_file)) {
                $image_name = $file_name;
            } else {
                $upload_ok = false;
                echo "<script>alert('Failed to upload image.');</script>";
            }
        }
    } else {
        $upload_ok = false;
        echo "<script>alert('Please select a course cover image.');</script>";
    }

    if ($upload_ok && !empty($title) && !empty($description) && $mentor_id > 0) {
        $stmt = $conn->prepare("INSERT INTO courses (title, price, description, mentor_id, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsis", $title, $price, $description, $mentor_id, $image_name);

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
     Add Course Modal
     ========================================== -->
<div class="modal fade" id="addCourseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content modal-dark">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-danger">📚 Add New Course</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Course Form -->
            <form id="addCourseForm" action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body">

                    <!-- Course Title and Price -->
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="form-label text-secondary small">Course Title</label>
                            <input type="text" name="title" class="form-control form-control-dark"
                                required placeholder="Ex: C# Advanced">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small">Price ($)</label>
                            <input type="number" name="price" class="form-control form-control-dark"
                                step="0.01" min="0" required placeholder="0.00">
                        </div>
                    </div>

                    <!-- Mentor Selection -->
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Assign Mentor</label>
                        <select name="mentor_id" class="form-select form-select-dark" required>
                            <option value="" selected disabled>Choose a mentor...</option>
                            <?php
                            $m_sql = "SELECT mentor_id, name FROM mentors";
                            $m_res = $conn->query($m_sql);
                            while ($m = $m_res->fetch_assoc()):
                            ?>
                                <option value="<?= (int)$m['mentor_id'] ?>">
                                    <?= htmlspecialchars($m['name'] ?? '') ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- Course Description -->
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Course Description</label>
                        <textarea name="description" class="form-control form-control-dark"
                            rows="4" required placeholder="Write course details..."></textarea>
                    </div>

                    <!-- Course Image Upload -->
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Course Cover Image</label>
                        <input type="file" name="course_image" class="form-control form-control-dark"
                            accept="image/jpeg,image/png,image/gif,image/webp" required>
                    </div>

                    <input type="hidden" name="action" value="add_course">
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="save_course" class="btn btn-danger btn-sm">💾 Save Course</button>
                </div>
            </form>

        </div>
    </div>
</div>