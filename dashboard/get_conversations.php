<?php
session_start();
include '../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT 
    c.id,
    c.item_id,
    CASE 
        WHEN c.user1_id = ? THEN c.user2_id 
        ELSE c.user1_id 
    END AS other_user_id,
    CASE 
        WHEN c.user1_id = ? THEN CONCAT(u2.fname, ' ', u2.lname)
        ELSE CONCAT(u1.fname, ' ', u1.lname)
    END AS other_user_name,
    CASE 
        WHEN c.user1_id = ? THEN u2.profile_pic
        ELSE u1.profile_pic
    END AS other_user_pic,
    m.title AS listing_title,
    (SELECT message FROM messages WHERE conversation_id = c.id ORDER BY created_at DESC LIMIT 1) AS last_message,
    (SELECT created_at FROM messages WHERE conversation_id = c.id ORDER BY created_at DESC LIMIT 1) AS last_message_time,
    (SELECT COUNT(*) FROM messages msg 
     LEFT JOIN message_status ms ON ms.message_id = msg.id AND ms.user_id = ?
     WHERE msg.conversation_id = c.id 
     AND msg.sender_id != ?
     AND (ms.status IS NULL OR ms.status != 'seen')) AS unread_count
FROM conversations c
JOIN users u1 ON c.user1_id = u1.id
JOIN users u2 ON c.user2_id = u2.id
LEFT JOIN marketplace m ON c.item_id = m.id
WHERE c.user1_id = ? OR c.user2_id = ?
ORDER BY last_message_time DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiiiiii", $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

$conversations = [];
while ($row = $result->fetch_assoc()) {
    $conversations[] = $row;
}

echo json_encode(['success' => true, 'conversations' => $conversations]);
