<?php
ob_start();
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../db.php';

$courses_sql = "SELECT courses.*, mentors.name AS mentor_name 
                FROM courses 
                LEFT JOIN mentors ON courses.mentor_id = mentors.mentor_id";
$courses_result = $conn->query($courses_sql);

$mentors_sql = "SELECT * FROM mentors";
$mentors_result = $conn->query($mentors_sql);

$students_sql = "SELECT user_id, username, email, phone, image, role, created_at FROM users WHERE role != 'admin'";
$students_result = $conn->query($students_sql);

$enrollments_sql = "SELECT 
                        enrollments.enrollment_id,
                        enrollments.enrollment_date,
                        users.username AS student_name,
                        courses.title AS course_title,
                        courses.image AS course_image
                    FROM enrollments
                    JOIN users ON enrollments.user_id = users.user_id
                    JOIN courses ON enrollments.course_id = courses.course_id
                    ORDER BY enrollments.enrollment_date DESC";
$enrollments_result = $conn->query($enrollments_sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="../CSS/bootstrap.min.css" rel="stylesheet">
    <link href="../CSS/admin_panel.css" rel="stylesheet">
</head>

<body>
    <header class="main-header">
        <div class="container d-flex justify-content-between align-items-center">
            <h4 class="m-0 fw-bold text-danger">ADMIN CONTROL</h4>
            <div class="d-flex align-items-center gap-2">
                <a href="../index.php" class="btn btn-outline-light rounded-5 d-flex align-items-center justify-content-center" style="height: 50px; width: 120px">
                    Home
                </a>
                <a href="../logout.php" class="btn btn-danger rounded-5 d-flex align-items-center justify-content-center" style="height: 50px; width: 130px">
                    Logout
                </a>
            </div>
        </div>
    </header>


    <!-- Main Content Container -->
    <div class="container pb-5">

        <!-- ==========================================
             Courses Section
             ========================================== -->
        <div class="content-section">
            <div class="section-header">
                <div>
                    <div class="section-title">📚 1. COURSES MANAGEMENT</div>
                    <div class="count-label">Total Courses: <?php echo $courses_result->num_rows; ?></div>
                </div>
                <button type="button" class="btn-custom-outline" data-bs-toggle="modal"
                    data-bs-target="#addCourseModal">
                    [ + Add Course ]
                </button>
            </div>

            <div class="row g-3">
                <?php if ($courses_result->num_rows > 0): ?>
                    <?php while ($course = $courses_result->fetch_assoc()): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="course-card h-100 d-flex flex-column">

                                <!-- Course Image and Info -->
                                <div class="d-flex gap-3 align-items-center mb-3">
                                    <div class="flex-shrink-0">
                                        <?php if (!empty($course['image'])): ?>
                                            <img src="../IMGS/Courses/<?php echo htmlspecialchars($course['image']); ?>"
                                                class="course-img-placeholder" alt="Course Image">
                                        <?php else: ?>
                                            <div class="course-img-placeholder">IMG</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-grow-1 min-width-0">
                                        <h6 class="fw-bold mb-1 text-truncate text-white">
                                            <?php echo htmlspecialchars($course['title'] ?? ''); ?>
                                        </h6>
                                        <div class="small mb-1 course-mentor-name">
                                            👨‍🏫 <?php echo htmlspecialchars($course['mentor_name'] ?? 'Unknown'); ?>
                                        </div>
                                        <div class="badge bg-success text-white">
                                            <?php echo '$' . number_format($course['price'], 2); ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Course Description -->
                                <div class="small mb-3 flex-grow-1 course-description"
                                    title="<?php echo htmlspecialchars($course['description'] ?? ''); ?>">
                                    <?php echo htmlspecialchars($course['description'] ?? ''); ?>
                                </div>

                                <!-- Course Footer -->
                                <div class="mt-auto pt-3 course-footer">
                                    <p class="text-white mb-2 course-date">
                                        📅 <?php echo date('M d, Y', strtotime($course['created_at'])); ?>
                                    </p>
                                    <div class="action-links d-flex align-items-center gap-3">
                                        <a href="#" class="edit edit-btn" data-bs-toggle="modal"
                                            data-bs-target="#editCourseModal" data-type="course"
                                            data-id="<?php echo $course['course_id']; ?>"
                                            data-title="<?php echo htmlspecialchars($course['title'] ?? ''); ?>"
                                            data-price="<?php echo $course['price']; ?>"
                                            data-desc="<?php echo htmlspecialchars($course['description'] ?? ''); ?>"
                                            data-mentor="<?php echo $course['mentor_id'] ?? ''; ?>"> [ ✏️ Edit ]
                                        </a>
                                        <button class="btn text-danger delete-btn dell" data-bs-toggle="modal"
                                            data-bs-target="#deleteCourseModal" data-id="<?php echo $course['course_id']; ?>"
                                            data-type="course">
                                            [ 🗑️ Delete ]
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-muted">No courses found.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ==========================================
             Mentors Section
             ========================================== -->
        <div class="content-section">
            <div class="section-header">
                <div>
                    <div class="section-title">👨‍🏫 2. MENTORS LIST</div>
                    <div class="count-label">Total Mentors: <?php echo $mentors_result->num_rows; ?></div>
                </div>
                <button type="button" class="btn-custom-outline" data-bs-toggle="modal"
                    data-bs-target="#addMentorModal">
                    [ + Add Mentor ]
                </button>
            </div>

            <div class="mentors-list">
                <?php if ($mentors_result->num_rows > 0): ?>
                    <?php while ($mentor = $mentors_result->fetch_assoc()): ?>

                        <!-- Mentor Item -->
                        <div class="mentor-item">
                            <div class="d-flex align-items-center gap-3">
                                <!-- Avatar -->
                                <div class="avatar-circle avatar-lg">
                                    <?php if (!empty($mentor['image'])): ?>
                                        <img src="../IMGS/Mentors/<?php echo htmlspecialchars($mentor['image']); ?>"
                                            alt="<?php echo htmlspecialchars($mentor['name'] ?? ''); ?>">
                                    <?php else: ?>
                                        <span class="avatar-placeholder">👤</span>
                                    <?php endif; ?>
                                </div>
                                <!-- Mentor Info -->
                                <div>
                                    <div class="fw-bold text-white fs-5">
                                        <?php echo htmlspecialchars($mentor['name'] ?? ''); ?>
                                    </div>
                                    <div class="small text-secondary mb-1">
                                        <span
                                            class="text-info"><?php echo htmlspecialchars($mentor['job_title'] ?? 'Mentor'); ?></span>
                                        <span class="mx-1 text-muted">|</span>
                                        <?php echo htmlspecialchars($mentor['email'] ?? ''); ?>
                                    </div>
                                    <div class="small">
                                        <span class="text-secondary me-3">
                                            📞 <?php echo htmlspecialchars($mentor['phone'] ?? 'N/A'); ?>
                                        </span>
                                        <?php if (!empty($mentor['linkedin_link'])): ?>
                                            <a href="<?php echo htmlspecialchars($mentor['linkedin_link']); ?>" target="_blank"
                                                class="linkedin-link">
                                                🔗 LinkedIn Profile
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <!-- Actions -->
                            <div class="action-links d-flex align-items-center">
                                <a href="#" class="edit edit-btn" data-bs-toggle="modal" data-bs-target="#editMentorModal"
                                    data-type="mentor" data-id="<?php echo $mentor['mentor_id']; ?>"
                                    data-name="<?php echo htmlspecialchars($mentor['name'] ?? ''); ?>"
                                    data-email="<?php echo htmlspecialchars($mentor['email'] ?? ''); ?>"
                                    data-phone="<?php echo htmlspecialchars($mentor['phone'] ?? ''); ?>"
                                    data-job="<?php echo htmlspecialchars($mentor['job_title'] ?? ''); ?>"
                                    data-linkedin="<?php echo htmlspecialchars($mentor['linkedin_link'] ?? ''); ?>">
                                    [ ✏️ Edit ]
                                </a>

                                <button class="btn text-danger delete-btn dell" data-bs-toggle="modal"
                                    data-bs-target="#deleteMentorModal" data-id="<?php echo $mentor['mentor_id']; ?>"
                                    data-type="mentor">
                                    [ 🗑️ Remove ]
                                </button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="text-muted text-center py-3">No mentors found.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ==========================================
             Users Section
             ========================================== -->
        <div class="content-section">
            <div class="section-header">
                <div>
                    <div class="section-title">👥 3. ALL USERS DATABASE</div>
                    <div class="count-label">Total Users: <?php echo $students_result->num_rows; ?></div>
                </div>
                <button type="button" class="btn-custom-outline" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    [ + Add New User ]
                </button>
            </div>

            <div class="table-responsive">
                <table class="table custom-table table-hover table-dark table-borderless align-middle">
                    <thead>
                        <tr>
                            <th width="5%">ID</th>
                            <th width="15%">Name</th>
                            <th width="20%">Email</th>
                            <th width="10%">Phone</th>
                            <th width="10%">Image</th>
                            <th width="10%">Role</th>
                            <th width="15%">Date</th>
                            <th width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($students_result->num_rows > 0): ?>
                            <?php while ($user = $students_result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo $user['user_id']; ?></span>
                                    </td>

                                    <td class="fw-bold">
                                        <?php echo htmlspecialchars($user['username'] ?? ''); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user['email'] ?? ''); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user['phone'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($user['image'])): ?>
                                            <img src="../IMGS/Users/<?php echo htmlspecialchars($user['image']); ?>"
                                                class="table-img-circle">
                                        <?php else: ?>
                                            <img src="../IMGS/Users/User avatar.png" alt="user avatar" class="table-img-circle">
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if (($user['role'] ?? '') === 'admin'): ?>
                                            <span class="badge-admin">Admin</span>
                                        <?php else: ?>
                                            <span class="badge-student">Student</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php echo date('Y-m-d', strtotime($user['created_at'])); ?>
                                    </td>

                                    <td class="action-links">
                                        <a href="#" class="edit edit-btn" data-bs-toggle="modal" data-bs-target="#editUserModal"
                                            data-type="user" data-id="<?php echo $user['user_id']; ?>"
                                            data-username="<?php echo htmlspecialchars($user['username'] ?? ''); ?>"
                                            data-email="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
                                            data-phone="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                                            data-role="<?php echo htmlspecialchars($user['role'] ?? 'student'); ?>"> [ ✏️ Edit ]
                                        </a>

                                        <br>
                                        <button class="btn text-danger delete-btn dell" data-bs-toggle="modal"
                                            data-bs-target="#deleteUserModal" data-id="<?php echo $user['user_id']; ?>"
                                            data-type="user">
                                            [ 🗑️ Delete ]
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-3">No users found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>


        <!-- ==========================================
             Enrollments Section
             ========================================== -->
        <div class="content-section">
            <div class="section-header">
                <div>
                    <div class="section-title">🎓 4. ENROLLMENTS LOG</div>
                    <div class="count-label">Total Enrollments: <?php echo $enrollments_result->num_rows; ?></div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table custom-table table-hover table-dark table-borderless align-middle">
                    <thead>
                        <tr>
                            <th width="10%">ID</th>
                            <th width="25%">Student Name</th>
                            <th width="35%">Course Title</th>
                            <th width="20%">Date Enrolled</th>
                            <th width="10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($enrollments_result->num_rows > 0): ?>
                            <?php while ($enroll = $enrollments_result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary">#<?php echo $enroll['enrollment_id']; ?></span>
                                    </td>

                                    <td class="fw-bold text-white">
                                        👤 <?php echo htmlspecialchars($enroll['student_name'] ?? ''); ?>
                                    </td>

                                    <td class="text-white">
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if (!empty($enroll['course_image'])): ?>
                                                <img src="../IMGS/Courses/<?php echo htmlspecialchars($enroll['course_image']); ?>"
                                                    class="rounded" width="30" height="30" style="object-fit: cover;">
                                            <?php endif; ?>
                                            <span><?php echo htmlspecialchars($enroll['course_title'] ?? ''); ?></span>
                                        </div>
                                    </td>

                                    <td class="text-white-50 small">
                                        <?php echo date('M d, Y - h:i A', strtotime($enroll['enrollment_date'])); ?>
                                    </td>

                                    <td class="action-links">
                                        <button class="delete delete-btn dell text-danger" style="border:none; background:none;"
                                            data-bs-toggle="modal" data-bs-target="#deleteEnrollmentModal"
                                            data-id="<?php echo $enroll['enrollment_id']; ?>" data-type="enrollment">
                                            [ Cancel ]
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-3 text-muted">No enrollments found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Include Modal Files -->
    <!-- Add Modals -->
    <?php include 'add_course_modal.php'; ?>
    <?php include 'add_mentor_modal.php'; ?>
    <?php include 'add_user_modal.php'; ?>
    <!-- Delete Modals -->
    <?php include 'delete_course_modal.php'; ?>
    <?php include 'delete_mentor_modal.php'; ?>
    <?php include 'delete_user_modal.php'; ?>
    <!-- Edit Modals -->
    <?php include 'edit_course_modal.php'; ?>
    <?php include 'edit_mentor_modal.php'; ?>
    <?php include 'edit_user_modal.php'; ?>

    <?php include 'delete_enrollment_modal.php'; ?>

    <!-- ==========================================
         Scripts
         ========================================== -->
    <script src="../JS/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.modal').forEach(m => document.body.appendChild(m));
</script>
    <script>
        // ==========================================
        // Form Submission Handler
        // ==========================================
        const formsIds = [
            'addCourseForm', 'editCourseForm',
            'addMentorForm', 'editMentorForm',
            'addUserForm', 'editUserForm'
        ];

        formsIds.forEach(function(id) {
            const form = document.getElementById(id);
            if (form) {
                form.addEventListener('submit', function() {
                    const btn = this.querySelector('button[type="submit"]');
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...';
                    }
                });
            }
        });

        // ==========================================
        // Delete Button Handler
        // ==========================================
        const deleteButtons = document.querySelectorAll('.delete-btn');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const type = this.getAttribute('data-type');

                if (type === 'course') {
                    document.getElementById('delete_course_id').value = id;
                } else if (type === 'mentor') {
                    document.getElementById('delete_mentor_id').value = id;
                } else if (type === 'user') {
                    document.getElementById('delete_user_id').value = id;
                } else if (type === 'enrollment') {
                    document.getElementById('delete_enrollment_id').value = id;
                }
            });
        });

        // ==========================================
        // Edit Button Handler
        // ==========================================
        const editButtons = document.querySelectorAll('.edit-btn');

        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const type = this.getAttribute('data-type');

                if (type === 'course') {
                    document.getElementById('edit_course_id').value = this.getAttribute('data-id');
                    document.getElementById('edit_course_title').value = this.getAttribute('data-title');
                    document.getElementById('edit_course_price').value = this.getAttribute('data-price');
                    document.getElementById('edit_course_description').value = this.getAttribute('data-desc');
                    document.getElementById('edit_course_mentor').value = this.getAttribute('data-mentor');
                } else if (type === 'mentor') {
                    document.getElementById('edit_mentor_id').value = this.getAttribute('data-id');
                    document.getElementById('edit_mentor_name').value = this.getAttribute('data-name');
                    document.getElementById('edit_mentor_email').value = this.getAttribute('data-email');
                    document.getElementById('edit_mentor_phone').value = this.getAttribute('data-phone');
                    document.getElementById('edit_mentor_job').value = this.getAttribute('data-job');
                    document.getElementById('edit_mentor_linkedin').value = this.getAttribute('data-linkedin');
                } else if (type === 'user') {
                    document.getElementById('edit_user_id').value = this.getAttribute('data-id');
                    document.getElementById('edit_user_name').value = this.getAttribute('data-username');
                    document.getElementById('edit_user_email').value = this.getAttribute('data-email');
                    document.getElementById('edit_user_phone').value = this.getAttribute('data-phone');
                    document.getElementById('edit_user_role').value = this.getAttribute('data-role');
                }
            });
        });
    </script>

</body>

</html>
<?php ob_end_flush(); ?>