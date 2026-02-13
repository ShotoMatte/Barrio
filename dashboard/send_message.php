<?php
session_start();
include '../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_POST['conversation_id']) || !isset($_POST['message'])) {
    echo json_encode(['success' => false]);
    exit();
}

$user_id = $_SESSION['user_id'];
$conversation_id = intval($_POST['conversation_id']);
$message = trim($_POST['message']);

if (empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Empty message']);
    exit();
}

// Verify user is part of conversation
$stmt = $conn->prepare("SELECT user1_id, user2_id FROM conversations WHERE id = ?");
$stmt->bind_param("i", $conversation_id);
$stmt->execute();
$conv = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$conv || ($conv['user1_id'] != $user_id && $conv['user2_id'] != $user_id)) {
    echo json_encode(['success' => false]);
    exit();
}

// Insert message
$stmt = $conn->prepare("INSERT INTO messages (conversation_id, sender_id, message) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $conversation_id, $user_id, $message);
$success = $stmt->execute();
$message_id = $stmt->insert_id;
$stmt->close();

if ($success) {
    // Create status for receiver
    $receiver_id = ($conv['user1_id'] == $user_id) ? $conv['user2_id'] : $conv['user1_id'];
    $stmt = $conn->prepare("INSERT INTO message_status (message_id, user_id, status) VALUES (?, ?, 'sent')");
    $stmt->bind_param("ii", $message_id, $receiver_id);
    $stmt->execute();
    $stmt->close();
}

echo json_encode(['success' => $success]);
