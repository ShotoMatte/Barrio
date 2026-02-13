<?php
session_start();
include '../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_POST['conversation_id'])) {
    echo json_encode(['success' => false]);
    exit();
}

$user_id = $_SESSION['user_id'];
$conversation_id = intval($_POST['conversation_id']);

// Update message status to 'seen' for all messages in this conversation
$stmt = $conn->prepare("UPDATE message_status ms
                        JOIN messages m ON ms.message_id = m.id
                        SET ms.status = 'seen'
                        WHERE m.conversation_id = ? 
                        AND ms.user_id = ?
                        AND ms.status != 'seen'");
$stmt->bind_param("ii", $conversation_id, $user_id);
$success = $stmt->execute();
$stmt->close();

echo json_encode(['success' => $success]);
