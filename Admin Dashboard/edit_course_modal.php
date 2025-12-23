<?php
// ==========================================
// Edit Course Logic
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit_course') {
    
    $id = $conn->real_escape_string($_POST['course_id']);
    $title = $conn->real_escape_string($_POST['title']);
    $price = $conn->real_escape_string($_POST['price']);
    $description = $conn->real_escape_string($_POST['description']);
    $mentor_id = $conn->real_escape_string($_POST['mentor_id']);

    $sql = "UPDATE courses SET title='$title', price='$price', description='$description', mentor_id='$mentor_id'";

    if (isset($_FILES['course_image']) && $_FILES['course_image']['error'] == 0) {
        $target_dir = "../IMGS/Courses/";
        $file_name = time() . "_" . basename($_FILES["course_image"]["name"]);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["course_image"]["tmp_name"], $target_file)) {
            $sql .= ", image='$file_name'";
        }
    }

    $sql .= " WHERE course_id='$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_panel.php");
        exit;
    } else {
        echo "<script>alert('Error updating course: " . $conn->error . "');</script>";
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
                            <input type="number" name="price" id="edit_course_price" class="form-control bg-dark text-white border-secondary" step="0.01" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="small text-secondary">Mentor</label>
                        <select name="mentor_id" id="edit_course_mentor" class="form-select bg-dark text-white border-secondary" required>
                            <option value="" disabled>Select Mentor</option>
                            <?php
                            if(isset($conn)) {
                                $m_res = $conn->query("SELECT * FROM mentors");
                                while($m = $m_res->fetch_assoc()) {
                                    echo "<option value='".$m['mentor_id']."'>".$m['name']."</option>";
                                }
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
                        <input type="file" name="course_image" class="form-control bg-dark text-white border-secondary">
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