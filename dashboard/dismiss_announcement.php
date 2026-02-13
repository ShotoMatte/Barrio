<?php
session_start();
include '../includes/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];
$announcement_id = isset($_POST['announcement_id']) ? intval($_POST['announcement_id']) : 0;

if ($announcement_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid announcement ID']);
    exit();
}

// Insert or ignore if already dismissed
$sql = "INSERT IGNORE INTO dismissed_announcements (user_id, announcement_id) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $announcement_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Announcement dismissed']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to dismiss announcement']);
}

$stmt->close();
$conn->close();
?>
