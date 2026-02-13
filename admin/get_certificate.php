<?php
include '../includes/db.php';

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'No certificate ID provided.']);
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM certificates WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $certificate = $result->fetch_assoc();
    echo json_encode(['success' => true, 'certificate' => $certificate]);
} else {
    echo json_encode(['success' => false, 'message' => 'Certificate not found.']);
}

$stmt->close();
$conn->close();
?>
