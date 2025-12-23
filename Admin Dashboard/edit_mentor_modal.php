<?php
// ==========================================
// Edit Mentor Logic
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit_mentor') {
    
    $id = $conn->real_escape_string($_POST['mentor_id']);
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $job = $conn->real_escape_string($_POST['job_title']);
    $linkedin = $conn->real_escape_string($_POST['linkedin_link']);

    $sql = "UPDATE mentors SET name='$name', email='$email', phone='$phone', job_title='$job', linkedin_link='$linkedin'";

    if (isset($_FILES['mentor_image']) && $_FILES['mentor_image']['error'] == 0) {
        $target_dir = "../IMGS/Mentors/";
        $file_name = time() . "_" . basename($_FILES["mentor_image"]["name"]);
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES["mentor_image"]["tmp_name"], $target_file)) {
            $sql .= ", image='$file_name'";
        }
    }

    $sql .= " WHERE mentor_id='$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_panel.php");
        exit;
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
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
                        <input type="text" name="phone" id="edit_mentor_phone" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">Job Title</label>
                        <input type="text" name="job_title" id="edit_mentor_job" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">LinkedIn</label>
                        <input type="text" name="linkedin_link" id="edit_mentor_linkedin" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">New Image (Optional)</label>
                        <input type="file" name="mentor_image" class="form-control bg-dark text-white border-secondary">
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