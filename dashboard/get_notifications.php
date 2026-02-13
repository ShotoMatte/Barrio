<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false]);
    exit();
}

$user_id = $_SESSION['user_id'];
$response = [
    'success' => true,
    'unread_messages' => 0,
    'unread_announcements' => 0,
    'messages' => [],
    'announcements' => []
];

// Get unread message count and recent messages
$sql = "SELECT DISTINCT c.id as conversation_id, 
        IF(c.user1_id = ?, u2.fname, u1.fname) as sender_fname,
        IF(c.user1_id = ?, u2.lname, u1.lname) as sender_lname,
        m.message, m.created_at,
        COUNT(DISTINCT m2.id) as unread_count
        FROM conversations c
        JOIN messages m ON m.conversation_id = c.id
        LEFT JOIN message_status ms ON ms.message_id = m.id AND ms.user_id = ?
        JOIN users u1 ON c.user1_id = u1.id
        JOIN users u2 ON c.user2_id = u2.id
        LEFT JOIN messages m2 ON m2.conversation_id = c.id 
            AND m2.sender_id != ?
            AND NOT EXISTS (
                SELECT 1 FROM message_status ms2 
                WHERE ms2.message_id = m2.id 
                AND ms2.user_id = ? 
                AND ms2.status = 'seen'
            )
        WHERE (c.user1_id = ? OR c.user2_id = ?)
        AND m.sender_id != ?
        AND (ms.status IS NULL OR ms.status != 'seen')
        AND m.id = (SELECT MAX(id) FROM messages WHERE conversation_id = c.id)
        GROUP BY c.id
        ORDER BY m.created_at DESC
        LIMIT 5";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiiiiiii", $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $response['unread_messages'] += $row['unread_count'];
    $response['messages'][] = [
        'conversation_id' => $row['conversation_id'],
        'sender_name' => $row['sender_fname'] . ' ' . $row['sender_lname'],
        'preview' => substr($row['message'], 0, 50) . (strlen($row['message']) > 50 ? '...' : ''),
        'created_at' => $row['created_at']
    ];
}
$stmt->close();

// Get announcements that were marked for notification
$notifyFilePath = __DIR__ . '/../data/notify_announcements.json';
$notifyIds = [];

if (file_exists($notifyFilePath)) {
    $content = @file_get_contents($notifyFilePath);
    $parsed = json_decode($content, true);
    if (is_array($parsed) && count($parsed) > 0) {
        $notifyIds = $parsed;
    }
}

// Only fetch announcements if there are IDs to notify about
if (!empty($notifyIds)) {
    $placeholders = implode(',', array_fill(0, count($notifyIds), '?'));
    // Exclude dismissed announcements
    $sql = "SELECT id, what, publish_date,
            CASE 
                WHEN TIMESTAMPDIFF(MINUTE, publish_date, NOW()) < 60 THEN CONCAT(TIMESTAMPDIFF(MINUTE, publish_date, NOW()), ' min ago')
                WHEN TIMESTAMPDIFF(HOUR, publish_date, NOW()) < 24 THEN CONCAT(TIMESTAMPDIFF(HOUR, publish_date, NOW()), ' hours ago')
                ELSE CONCAT(TIMESTAMPDIFF(DAY, publish_date, NOW()), ' days ago')
            END as time_ago
            FROM announcements 
            WHERE id IN ($placeholders)
            AND valid_until >= CURDATE()
            AND id NOT IN (
                SELECT announcement_id 
                FROM dismissed_announcements 
                WHERE user_id = ?
            )
            ORDER BY publish_date DESC 
            LIMIT 5";
    
    $stmt = $conn->prepare($sql);
    
    // Bind the IDs dynamically plus user_id at the end
    $types = str_repeat('i', count($notifyIds)) . 'i';
    $params = array_merge($notifyIds, [$user_id]);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $response['announcements'][] = [
            'id' => $row['id'],
            'what' => $row['what'],
            'time_ago' => $row['time_ago'],
            'is_read' => false
        ];
        $response['unread_announcements']++;
    }
    $stmt->close();
}

echo json_encode($response);
$conn->close();
?>
