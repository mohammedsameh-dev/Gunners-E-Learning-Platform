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
// Delete Mentor Logic
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_mentor_id'])) {
    $id = intval($_POST['delete_mentor_id']);

    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM mentors WHERE mentor_id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: admin_panel.php");
            exit;
        } else {
            echo "<script>alert('Error deleting mentor.');</script>";
        }
        $stmt->close();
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
