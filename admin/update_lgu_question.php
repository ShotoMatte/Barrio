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
$question = isset($_POST['question']) ? trim($_POST['question']) : '';
$answer = isset($_POST['answer']) ? trim($_POST['answer']) : null;
$status = isset($_POST['status']) ? trim($_POST['status']) : 'pending';

if ($id <= 0 || $question === '') {
    echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
    exit;
}

include '../includes/db.php';

// determine answered_at
$answered_at = null;
if ($status === 'answered') {
    $answered_at = date('Y-m-d H:i:s');
}

// Use prepared statement; set answered_at accordingly
if ($answered_at !== null) {
    $stmt = $conn->prepare("UPDATE lgu_questions SET question = ?, answer = ?, status = ?, answered_at = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $question, $answer, $status, $answered_at, $id);
} else {
    // set answered_at NULL
    $stmt = $conn->prepare("UPDATE lgu_questions SET question = ?, answer = ?, status = ?, answered_at = NULL WHERE id = ?");
    $stmt->bind_param("sssi", $question, $answer, $status, $id);
}

if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Update failed.']);
    $stmt->close();
    exit;
}

$stmt->close();
echo json_encode(['success' => true, 'message' => 'Question updated.']);
exit;
?>
