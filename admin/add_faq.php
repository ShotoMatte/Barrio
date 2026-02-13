<?php
include '../includes/db.php';

if (isset($_POST['question'], $_POST['answer'], $_POST['status'])) {
    $question = trim($_POST['question']);
    $answer = trim($_POST['answer']);
    $status = $_POST['status'] === 'archived' ? 'archived' : 'active'; // default validation

    $stmt = $conn->prepare("INSERT INTO faq (question, answer, status) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $question, $answer, $status);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add FAQ.']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
}
?>
