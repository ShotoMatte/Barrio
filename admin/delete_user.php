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

// Prevent deleting self
if ($user_id === $_SESSION['user_id']) {
    echo json_encode(['success' => false, 'message' => 'You cannot delete your own account']);
    exit();
}

// Get profile pic path before deleting
$stmt = $conn->prepare("SELECT profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Delete user
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    // Delete profile picture if exists
    if (!empty($user['profile_pic']) && file_exists(__DIR__ . '/../dashboard/' . $user['profile_pic'])) {
        unlink(__DIR__ . '/../dashboard/' . $user['profile_pic']);
    }
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Delete failed: ' . $conn->error]);
}

$stmt->close();
$conn->close();
?>
