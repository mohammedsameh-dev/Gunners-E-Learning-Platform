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
// Edit Course Logic
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit_course') {
    
    $id          = intval($_POST['course_id'] ?? 0);
    $title       = trim($_POST['title'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $mentor_id   = intval($_POST['mentor_id'] ?? 0);

    $image_name = null;
    $is_valid   = true;

    // Validate required fields
    if ($id <= 0 || empty($title) || empty($description) || !is_numeric($_POST['price'] ?? '') || $price < 0 || $mentor_id <= 0) {
        $is_valid = false;
        echo "<script>alert('Please fill all required fields correctly.');</script>";
    }

    // Validate optional new cover image upload
    if ($is_valid && isset($_FILES['course_image']) && $_FILES['course_image']['error'] === UPLOAD_ERR_OK) {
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
            $is_valid = false;
            echo "<script>alert('Only valid image files (JPG, PNG, GIF, WEBP) are allowed!');</script>";
        } else {
            $ext = $allowed_mimes[$mime_type];
            $file_name = time() . "_" . bin2hex(random_bytes(8)) . "." . $ext;
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($_FILES['course_image']['tmp_name'], $target_file)) {
                $image_name = $file_name;
            } else {
                $is_valid = false;
                echo "<script>alert('Failed to upload image.');</script>";
            }
        }
    }

    // Update course using Prepared Statements
    if ($is_valid) {
        if ($image_name !== null) {
            $stmt = $conn->prepare("UPDATE courses SET title = ?, price = ?, description = ?, mentor_id = ?, image = ? WHERE course_id = ?");
            $stmt->bind_param("sdsisi", $title, $price, $description, $mentor_id, $image_name, $id);
        } else {
            $stmt = $conn->prepare("UPDATE courses SET title = ?, price = ?, description = ?, mentor_id = ? WHERE course_id = ?");
            $stmt->bind_param("sdsii", $title, $price, $description, $mentor_id, $id);
        }

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: admin_panel.php");
            exit;
        } else {
            echo "<script>alert('Error updating course.');</script>";
        }
        $stmt->close();
    }
}
?>

<div class="modal fade" id="editCourseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #1a1a1a; border: 1px solid #ffc107; color: #e0e0e0;">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title text-warning">✏️ Edit Course</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editCourseForm" action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="course_id" id="edit_course_id">
                    
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="small text-secondary">Title</label>
                            <input type="text" name="title" id="edit_course_title" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="col-md-4">
                            <label class="small text-secondary">Price</label>
                            <input type="number" name="price" id="edit_course_price" class="form-control bg-dark text-white border-secondary" step="0.01" min="0" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="small text-secondary">Mentor</label>
                        <select name="mentor_id" id="edit_course_mentor" class="form-select bg-dark text-white border-secondary" required>
                            <option value="" disabled>Select Mentor</option>
                            <?php
                            if (isset($conn)) {
                                $m_res = $conn->query("SELECT mentor_id, name FROM mentors");
                                while ($m = $m_res->fetch_assoc()):
                            ?>
                                <option value="<?= (int)$m['mentor_id'] ?>">
                                    <?= htmlspecialchars($m['name'] ?? '') ?>
                                </option>
                            <?php
                                endwhile;
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="small text-secondary">Description</label>
                        <textarea name="description" id="edit_course_description" class="form-control bg-dark text-white border-secondary" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="small text-secondary">New Image (Optional)</label>
                        <input type="file" name="course_image" class="form-control bg-dark text-white border-secondary" accept="image/jpeg,image/png,image/gif,image/webp">
                    </div>
                    
                    <input type="hidden" name="action" value="edit_course">
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning">Update Course</button>
                </div>
            </form>
        </div>
    </div>
</div>
