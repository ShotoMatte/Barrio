<?php
session_start();
include '../includes/db.php';

if(isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $stmt = $conn->prepare("DELETE FROM faq WHERE id = ?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Question deleted successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete question.']);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>
