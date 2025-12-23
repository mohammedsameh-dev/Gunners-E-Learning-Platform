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
    $image_path = "IMGS/Users/" . $image;
    if (!empty($image) && file_exists($image_path)) {
        return $image_path;
    }
    return "https://ui-avatars.com/api/?name=" . urlencode($username) . "&background=random&color=fff";
}

// ==========================================
// Get Parameters
// ==========================================

$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 9;
$course_filter = isset($_GET['course_name']) ? trim($_GET['course_name']) : '';

// ==========================================
// Build Filter
// ==========================================

$where_clause = "";
if (!empty($course_filter)) {
    $course_search = $conn->real_escape_string($course_filter);
    $where_clause = " WHERE co.title LIKE '%$course_search%' ";
}

// ==========================================
// Fetch Comments
// ==========================================

$sql = "
    SELECT 
        c.content, 
        u.username,
        u.image,
        co.title 
    FROM comments c
    JOIN users u ON c.user_id = u.user_id
    JOIN courses co ON c.course_id = co.course_id 
    {$where_clause}
    ORDER BY c.created_at DESC
    LIMIT {$limit} OFFSET {$offset}
";

$result = $conn->query($sql);

// Check for database errors
if (!$result) {
    echo "<div class='alert alert-danger'>Error loading comments</div>";
    exit;
}

// ==========================================
// Generate Output
// ==========================================

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $img_src = getImageSource($row['image'], $row['username']);
        $username = htmlspecialchars($row['username']);
        $content = htmlspecialchars($row['content']);
        $title = htmlspecialchars($row['title']);
        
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
?>
