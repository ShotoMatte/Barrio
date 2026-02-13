<?php
header('Content-Type: application/json');
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'official') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID.']);
    exit;
}

include '../includes/db.php';

$stmt = $conn->prepare("DELETE FROM lgu_questions WHERE id = ?");
$stmt->bind_param("i", $id);

if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Deletion failed.']);
    $stmt->close();
    exit;
}

if ($stmt->affected_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Question not found.']);
    $stmt->close();
    exit;
}

$stmt->close();
echo json_encode(['success' => true, 'message' => 'Question deleted.']);
exit;
?>
