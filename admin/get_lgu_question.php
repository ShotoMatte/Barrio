<?php
header('Content-Type: application/json');
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'official') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID.']);
    exit;
}

include '../includes/db.php';

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT id, user_id, question, answer, status, created_at, answered_at FROM lgu_questions WHERE id = ?");
$stmt->bind_param("i", $id);
if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Query failed.']);
    exit;
}
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Question not found.']);
    $stmt->close();
    exit;
}
$row = $result->fetch_assoc();
$stmt->close();
echo json_encode(['success' => true, 'question' => $row]);
exit;
?>
