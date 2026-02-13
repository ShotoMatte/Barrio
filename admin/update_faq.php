<?php
include '../includes/db.php';

if (isset($_POST['id'], $_POST['question'], $_POST['answer'], $_POST['status'])) {
    $id = intval($_POST['id']);
    $question = trim($_POST['question']);
    $answer = trim($_POST['answer']);
    $status = $_POST['status'] === 'archived' ? 'archived' : 'active'; // validate status

    $stmt = $conn->prepare("UPDATE faq SET question = ?, answer = ?, status = ? WHERE id = ?");
    $stmt->bind_param("sssi", $question, $answer, $status, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update FAQ.']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
}
?>
