<?php
session_start();
include '../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_GET['conversation_id'])) {
    echo json_encode(['success' => false]);
    exit();
}

$user_id = $_SESSION['user_id'];
$conversation_id = intval($_GET['conversation_id']);

// Verify user is part of conversation
$stmt = $conn->prepare("SELECT user1_id, user2_id, item_id FROM conversations WHERE id = ?");
$stmt->bind_param("i", $conversation_id);
$stmt->execute();
$conv = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$conv || ($conv['user1_id'] != $user_id && $conv['user2_id'] != $user_id)) {
    echo json_encode(['success' => false]);
    exit();
}

// Get other user info
$other_user_id = ($conv['user1_id'] == $user_id) ? $conv['user2_id'] : $conv['user1_id'];
$stmt = $conn->prepare("SELECT fname, lname FROM users WHERE id = ?");
$stmt->bind_param("i", $other_user_id);
$stmt->execute();
$other_user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get listing info if exists
$listing = null;
if ($conv['item_id']) {
    $stmt = $conn->prepare("SELECT title, price, 
                            (SELECT image_path FROM marketplace_images WHERE marketplace_id = ? LIMIT 1) AS image
                            FROM marketplace WHERE id = ?");
    $stmt->bind_param("ii", $conv['item_id'], $conv['item_id']);
    $stmt->execute();
    $listing = $stmt->get_result()->fetch_assoc();
    if ($listing && $listing['image']) {
        $listing['image'] = 'marketplace_images/' . $listing['image'];
    }
    $stmt->close();
}

// Get messages
$stmt = $conn->prepare("SELECT * FROM messages WHERE conversation_id = ? ORDER BY created_at ASC");
$stmt->bind_param("i", $conversation_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

echo json_encode([
    'success' => true,
    'messages' => $messages,
    'other_user_name' => $other_user['fname'] . ' ' . $other_user['lname'],
    'listing' => $listing
]);
