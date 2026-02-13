<?php
session_start();
header('Content-Type: application/json');

// Only allow officials
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'official') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$id = intval($_GET['id']);

include '../includes/db.php';

$sql = "SELECT * FROM announcements WHERE id = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $announcement = $result->fetch_assoc();
        echo json_encode(['success' => true, 'announcement' => $announcement]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Announcement not found']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}

$conn->close();
