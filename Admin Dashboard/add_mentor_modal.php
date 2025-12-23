<?php
// ==========================================
// Add Mentor Logic
// ==========================================

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_mentor') {
    
    $name          = $conn->real_escape_string($_POST['name']);
    $email         = $conn->real_escape_string($_POST['email']);
    $phone         = $conn->real_escape_string($_POST['phone']);
    $job_title     = $conn->real_escape_string($_POST['job_title']);
    $linkedin_link = $conn->real_escape_string($_POST['linkedin_link']);

    $image_name = "";
    
    if (isset($_FILES['mentor_image']) && $_FILES['mentor_image']['error'] == 0) {
        $target_dir = "../IMGS/Mentors/";
        
        $allowed_types = array('image/jpeg', 'image/png', 'image/gif', 'image/webp');
        if (!in_array($_FILES['mentor_image']['type'], $allowed_types)) {
            echo "<script>alert('Only image files are allowed!');</script>";
        } else {
            $file_name = time() . "_" . basename($_FILES["mentor_image"]["name"]);
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($_FILES["mentor_image"]["tmp_name"], $target_file)) {
                $image_name = $file_name;
            }
        }
    }

    $insert_sql = "INSERT INTO mentors (name, email, phone, job_title, linkedin_link, image) 
                   VALUES ('$name', '$email', '$phone', '$job_title', '$linkedin_link', '$image_name')";

    if ($conn->query($insert_sql) === TRUE) {
        header("Location: admin_panel.php");
        exit;
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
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
                            <input type="text" name="phone" class="form-control form-control-dark" 
                                   placeholder="01xxxxxxxxx">
                        </div>
                    </div>

                    <!-- Job Title -->
                    <div class="mb-3">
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
                               accept="image/*">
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