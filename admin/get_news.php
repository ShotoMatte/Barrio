<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'official') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Include DB connection
require_once '../includes/db.php'; // Adjust path

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT id, title, description, image_url FROM news WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $news = $result->fetch_assoc();
        echo json_encode(['success' => true, 'news' => $news]);
    } else {
        echo json_encode(['success' => false, 'message' => 'News not found']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
}
$conn->close();
?>