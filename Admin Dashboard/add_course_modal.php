<?php
// ==========================================
// Add Course Logic
// ==========================================

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_course') {
    
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $price       = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $mentor_id   = mysqli_real_escape_string($conn, $_POST['mentor_id']);

    $image_name = "";
    
    if (isset($_FILES['course_image']) && $_FILES['course_image']['error'] == 0) {
        $target_dir = "../IMGS/Courses/";
        
        $allowed_types = array('image/jpeg', 'image/png', 'image/gif', 'image/webp');
        if (!in_array($_FILES['course_image']['type'], $allowed_types)) {
            echo "<script>alert('Only image files are allowed!');</script>";
        } else {
            $file_name = time() . "_" . basename($_FILES["course_image"]["name"]);
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($_FILES["course_image"]["tmp_name"], $target_file)) {
                $image_name = $file_name;
            }
        }
    }

    $insert_sql = "INSERT INTO courses (title, price, description, mentor_id, image) 
                   VALUES ('$title', '$price', '$description', '$mentor_id', '$image_name')";

    if ($conn->query($insert_sql) === TRUE) {
        header("Location: admin_panel.php");
        exit;
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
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
                                   step="0.01" required placeholder="0.00">
                        </div>
                    </div>

                    <!-- Mentor Selection -->
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Assign Mentor</label>
                        <select name="mentor_id" class="form-select form-select-dark" required>
                            <option value="" selected disabled>Choose a mentor...</option>
                            <?php
                            $m_sql = "SELECT * FROM mentors";
                            $m_res = $conn->query($m_sql);
                            while($m = $m_res->fetch_assoc()) {
                                echo "<option value='".$m['mentor_id']."'>".$m['name']."</option>";
                            }
                            ?>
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
                               accept="image/*" required>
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