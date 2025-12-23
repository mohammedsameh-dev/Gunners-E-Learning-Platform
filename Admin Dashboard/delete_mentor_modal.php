<?php
// ==========================================
// Delete Mentor Logic
// ==========================================
if (isset($_POST['delete_mentor_id'])) {
    $id = $conn->real_escape_string($_POST['delete_mentor_id']);

    $sql = "DELETE FROM mentors WHERE mentor_id='$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_panel.php");
        exit;
    } else {
        echo "<script>alert('Error deleting mentor: " . $conn->error . "');</script>";
    }
}
?>

<div class="modal fade" id="deleteMentorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-dark">

            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">⚠️ Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="" method="POST">
                <div class="modal-body text-center py-4">
                    <p class="mb-0 fs-5">Are you sure you want to delete this <strong
                            class="text-danger">Mentor</strong>?</p>
                    <p class="small text-light-emphasis">All courses assigned to them will lose their mentor.</p>
                    <input type="hidden" name="delete_mentor_id" id="delete_mentor_id">
                </div>

                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </div>
            </form>

        </div>
    </div>
</div>