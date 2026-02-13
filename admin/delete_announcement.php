<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'official') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if (!isset($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Announcement ID missing']);
    exit();
}

include '../includes/db.php';

$id = intval($_POST['id']);

// First get image and pdf for deletion
$sql = "SELECT image_url, pdf_file FROM announcements WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$fileData = $result->fetch_assoc();
$stmt->close();

// Delete announcement record
$sqlDel = "DELETE FROM announcements WHERE id=?";
$stmtDel = $conn->prepare($sqlDel);
$stmtDel->bind_param("i", $id);

if ($stmtDel->execute()) {

    // Remove files if exist
    if (!empty($fileData['image_url']) && file_exists($fileData['image_url'])) {
        unlink($fileData['image_url']);
    }
    if (!empty($fileData['pdf_file']) && file_exists($fileData['pdf_file'])) {
        unlink($fileData['pdf_file']);
    }

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Delete failed']);
}
$stmtDel->close();
$conn->close();
