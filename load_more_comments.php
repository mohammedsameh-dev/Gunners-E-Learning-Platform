<?php
// ==========================================
// Load More Comments (AJAX)
// ==========================================

include 'db.php';
header('Content-Type: text/html; charset=utf-8');

// ==========================================
// Helper Function: Get Image Source
// ==========================================
function getImageSource($image, $username) {
    $image_path = "IMGS/Users/" . basename($image ?? '');
    if (!empty($image) && file_exists($image_path)) {
        return $image_path;
    }
    return "https://ui-avatars.com/api/?name=" . urlencode($username) . "&background=random&color=fff";
}

// ==========================================
// Get Parameters
// ==========================================
$offset = max(0, intval($_GET['offset'] ?? 0));
$limit  = intval($_GET['limit'] ?? 9);
$limit  = ($limit > 0 && $limit <= 50) ? $limit : 9;
$course_filter = trim($_GET['course_name'] ?? '');

// ==========================================
// Fetch Comments via Prepared Statement
// ==========================================
if (!empty($course_filter)) {
    $search_param = "%" . $course_filter . "%";
    $stmt = $conn->prepare("
        SELECT 
            c.content, 
            u.username,
            u.image,
            co.title 
        FROM comments c
        JOIN users u ON c.user_id = u.user_id
        JOIN courses co ON c.course_id = co.course_id 
        WHERE co.title LIKE ?
        ORDER BY c.created_at DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("sii", $search_param, $limit, $offset);
} else {
    $stmt = $conn->prepare("
        SELECT 
            c.content, 
            u.username,
            u.image,
            co.title 
        FROM comments c
        JOIN users u ON c.user_id = u.user_id
        JOIN courses co ON c.course_id = co.course_id 
        ORDER BY c.created_at DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("ii", $limit, $offset);
}

if (!$stmt || !$stmt->execute()) {
    echo "<div class='alert alert-danger'>Error loading comments</div>";
    exit;
}

$result = $stmt->get_result();

// ==========================================
// Generate Output
// ==========================================
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $img_src  = htmlspecialchars(getImageSource($row['image'], $row['username']));
        $username = htmlspecialchars($row['username']);
        $content  = htmlspecialchars($row['content']);
        $title    = htmlspecialchars($row['title']);
        
        echo "
            <div class=\"col-lg-4 col-md-6 mb-4\">
                <div class=\"testimonial-box\">
                    <div class=\"text-center\">
                        <img src=\"{$img_src}\" alt=\"{$username}\" class=\"user-image\">
                    </div>
                    <p class=\"comment-content\">\"{$content}\"</p>
                    <h5 class=\"reviewer-name\">{$username}</h5>
                    <p class=\"reviewer-title\">Student</p>
                    <p class=\"course-name-display\">Course: {$title}</p>
                </div>
            </div>
        ";
    }
}

$stmt->close();
$conn->close();
?>
