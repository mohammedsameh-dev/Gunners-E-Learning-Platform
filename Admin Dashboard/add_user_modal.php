<?php
// ==========================================
// Add User Logic
// ==========================================

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_user') {
    
    $username = $conn->real_escape_string($_POST['username']);
    $email    = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);
    $phone    = $conn->real_escape_string($_POST['phone']);
    $role     = $conn->real_escape_string($_POST['role']);

    $image_name = "";
    
    if (isset($_FILES['user_image']) && $_FILES['user_image']['error'] == 0) {
        $target_dir = "../IMGS/Users/";
        
        $file_name = time() . "_" . basename($_FILES["user_image"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["user_image"]["tmp_name"], $target_file)) {
            $image_name = $file_name;
        }
    }

    $insert_sql = "INSERT INTO users (username, email, password, phone, role, image) 
                   VALUES ('$username', '$email', '$password', '$phone', '$role', '$image_name')";

    if ($conn->query($insert_sql) === TRUE) {
        header("Location: admin_panel.php");
        exit;
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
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
                               required placeholder="Ex: Ali Hassan">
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
                            <input type="password" name="password" class="form-control form-control-dark" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">Phone</label>
                            <input type="text" name="phone" class="form-control form-control-dark" 
                                   placeholder="01xxxxxxxxx">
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
                               accept="image/*">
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