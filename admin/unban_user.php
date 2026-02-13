<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'official') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$user_id = intval($_POST['id'] ?? 0);

if ($user_id === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    exit();
}

// Update user status to active
$stmt = $conn->prepare("UPDATE users SET status = 'active' WHERE id = ?");
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Unban failed: ' . $conn->error]);
}

$stmt->close();
$conn->close();
?>
