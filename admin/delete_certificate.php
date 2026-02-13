<?php
session_start();
header('Content-Type: application/json');
include '../includes/db.php';

if (!isset($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing ID']);
    exit();
}

$id = intval($_POST['id']);

$stmt = $conn->prepare("DELETE FROM certificates WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error while deleting']);
}

$stmt->close();
$conn->close();
