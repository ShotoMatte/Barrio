<?php
include '../includes/db.php';

if (!isset($_GET['code'])) {
    echo json_encode(['success' => false, 'message' => 'Certificate code missing.']);
    exit();
}

$code = $_GET['code'];

$stmt = $conn->prepare("SELECT * FROM certificates WHERE code = ?");
$stmt->bind_param("s", $code);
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
