<?php
// ==========================================
// Edit User Logic
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit_user') {
    
    $id = $conn->real_escape_string($_POST['user_id']);
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $role = $conn->real_escape_string($_POST['role']);

    $sql = "UPDATE users SET username='$username', email='$email', phone='$phone', role='$role'";

    if(!empty($_POST['password'])) {
        $pass = $conn->real_escape_string($_POST['password']);
        $sql .= ", password='$pass'";
    }

    if (isset($_FILES['user_image']) && $_FILES['user_image']['error'] == 0) {
        $target_dir = "../IMGS/Users/";
        $file_name = time() . "_" . basename($_FILES["user_image"]["name"]);
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES["user_image"]["tmp_name"], $target_file)) {
            $sql .= ", image='$file_name'";
        }
    }

    $sql .= " WHERE user_id='$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_panel.php");
        exit;
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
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
                        <input type="text" name="username" id="edit_user_name" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">Email</label>
                        <input type="email" name="email" id="edit_user_email" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">Password (Leave blank to keep)</label>
                        <input type="password" name="password" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">Phone</label>
                        <input type="text" name="phone" id="edit_user_phone" class="form-control bg-dark text-white border-secondary">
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
                        <input type="file" name="user_image" class="form-control bg-dark text-white border-secondary">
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