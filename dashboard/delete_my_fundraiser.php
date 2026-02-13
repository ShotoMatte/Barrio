<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $user_id = $_SESSION['user_id'];
    
    // Verify ownership and pending status
    $stmt = $conn->prepare("SELECT image, status FROM fundraisers WHERE id = ? AND created_by = ?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        if ($row['status'] !== 'pending') {
            echo json_encode(['success' => false, 'message' => 'Can only delete pending fundraisers']);
            exit();
        }
        
        // Delete image file if exists
        if (!empty($row['image']) && file_exists('../admin/' . $row['image'])) {
            unlink('../admin/' . $row['image']);
        }
        
        $delete_stmt = $conn->prepare("DELETE FROM fundraisers WHERE id = ? AND created_by = ?");
        $delete_stmt->bind_param("ii", $id, $user_id);
        
        if ($delete_stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Deletion failed']);
        }
        $delete_stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Fundraiser not found']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
$conn->close();
?>
