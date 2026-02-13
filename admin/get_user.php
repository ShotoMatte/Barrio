<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'official') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

include '../includes/db.php';

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'User ID not provided']);
    exit();
}

$user_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT id, fname, lname, gender, birthday, username, email, profile_pic, role, status FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit();
}

$user = $result->fetch_assoc();
echo json_encode(['success' => true, 'user' => $user]);

$stmt->close();
$conn->close();
?>
