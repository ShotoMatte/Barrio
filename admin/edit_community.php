<?php
include '../includes/db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = intval($_POST['id']);
    $question = $_POST['question'];
    $answer = $_POST['answer'];
    $status = $_POST['status'];
    $answered_at = ($status === 'answered') ? date('Y-m-d H:i:s') : NULL;

    $stmt = $conn->prepare("UPDATE lgu_questions SET question=?, answer=?, status=?, answered_at=? WHERE id=?");
    $stmt->bind_param("ssssi", $question, $answer, $status, $answered_at, $id);
    $success = $stmt->execute();

    echo json_encode(['success' => $success]);
}
