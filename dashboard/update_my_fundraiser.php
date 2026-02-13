<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    
    // Verify ownership and pending status
    $check_stmt = $conn->prepare("SELECT status FROM fundraisers WHERE id = ? AND created_by = ?");
    $check_stmt->bind_param("ii", $id, $user_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Fundraiser not found or unauthorized']);
        exit();
    }
    
    $row = $result->fetch_assoc();
    if ($row['status'] !== 'pending') {
        echo json_encode(['success' => false, 'message' => 'Can only edit pending fundraisers']);
        exit();
    }
    
    if (empty($title) || empty($description)) {
        echo json_encode(['success' => false, 'message' => 'Title and Description are required']);
        exit();
    }
    
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['image']['type'], $allowed_types) && $_FILES['image']['size'] <= 5242880) {
            $upload_dir = __DIR__ . '/../admin/fundraising_images/';
            
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $filename = uniqid('fundraiser_') . '.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filepath = $upload_dir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
                $image = 'fundraising_images/' . $filename;
            }
        }
    }
    
    if ($image) {
        $stmt = $conn->prepare("UPDATE fundraisers SET title = ?, description = ?, image = ? WHERE id = ? AND created_by = ?");
        $stmt->bind_param("sssii", $title, $description, $image, $id, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE fundraisers SET title = ?, description = ? WHERE id = ? AND created_by = ?");
        $stmt->bind_param("ssii", $title, $description, $id, $user_id);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
$conn->close();
?>
