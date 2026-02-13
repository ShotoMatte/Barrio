<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false]);
    exit();
}

$user_id = $_SESSION['user_id'];

// Mark all messages in conversations where the user is a participant as 'seen'
$sql = "UPDATE message_status ms
        JOIN messages m ON ms.message_id = m.id
        JOIN conversations c ON m.conversation_id = c.id
        SET ms.status = 'seen'
        WHERE ms.user_id = ?
        AND (c.user1_id = ? OR c.user2_id = ?)
        AND m.sender_id != ?
        AND ms.status != 'seen'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiii", $user_id, $user_id, $user_id, $user_id);
$success = $stmt->execute();
$stmt->close();

// Dismiss all current announcements for this user
$notifyFilePath = __DIR__ . '/../data/notify_announcements.json';
if (file_exists($notifyFilePath)) {
    $content = @file_get_contents($notifyFilePath);
    $notifyIds = json_decode($content, true);
    
    if (is_array($notifyIds) && count($notifyIds) > 0) {
        // Insert dismissed announcements (ignore duplicates)
        $placeholders = implode(',', array_fill(0, count($notifyIds), '(?, ?)'));
        $sql = "INSERT IGNORE INTO dismissed_announcements (user_id, announcement_id) VALUES $placeholders";
        $stmt = $conn->prepare($sql);
        
        // Build params array: [user_id, announcement_id, user_id, announcement_id, ...]
        $params = [];
        $types = '';
        foreach ($notifyIds as $annId) {
            $params[] = $user_id;
            $params[] = $annId;
            $types .= 'ii';
        }
        
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $stmt->close();
    }
}

echo json_encode(['success' => $success, 'message' => 'All notifications cleared']);
$conn->close();
?>
