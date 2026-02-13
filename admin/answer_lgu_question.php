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
$answer = isset($_POST['answer']) ? trim($_POST['answer']) : '';
$status = isset($_POST['status']) ? trim($_POST['status']) : 'answered';

if ($id <= 0 || $answer === '') {
    echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
    exit;
}

include '../includes/db.php';

$answered_at = ($status === 'answered') ? date('Y-m-d H:i:s') : null;

if ($answered_at !== null) {
    $stmt = $conn->prepare("UPDATE lgu_questions SET answer = ?, status = ?, answered_at = ? WHERE id = ?");
    $stmt->bind_param("sssi", $answer, $status, $answered_at, $id);
} else {
    $stmt = $conn->prepare("UPDATE lgu_questions SET answer = ?, status = ?, answered_at = NULL WHERE id = ?");
    $stmt->bind_param("ssi", $answer, $status, $id);
}

if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Failed to save answer.']);
    $stmt->close();
    exit;
}
$stmt->close();
echo json_encode(['success' => true, 'message' => 'Answer saved.']);
exit;
?>
