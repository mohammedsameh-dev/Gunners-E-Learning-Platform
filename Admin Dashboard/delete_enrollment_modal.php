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
// Delete Enrollment Logic
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_enrollment_id'])) {
    if (isset($conn)) {
        $id = intval($_POST['delete_enrollment_id']);

        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM enrollments WHERE enrollment_id = ?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: admin_panel.php");
                exit;
            } else {
                echo "<script>alert('Error canceling enrollment.');</script>";
            }
            $stmt->close();
        }
    }
}
?>

<div class="modal fade" id="deleteEnrollmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color: #1a1a1a; border: 1px solid #dc3545; color: #e0e0e0;">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">⚠️ Cancel Enrollment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body text-center py-4">
                    <p class="mb-0 fs-5">Are you sure you want to cancel this enrollment?</p>
                    <p class="text-light-emphasis small">The student will lose access to this course.</p>
                    <input type="hidden" name="delete_enrollment_id" id="delete_enrollment_id">
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                    <button type="submit" class="btn btn-danger">Yes, Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
