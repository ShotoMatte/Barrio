<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'official') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $status = trim($_POST['status']);
    
    if (empty($title) || empty($description)) {
        echo json_encode(['success' => false, 'message' => 'Title and Description are required']);
        exit();
    }
    
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['image']['type'], $allowed_types) && $_FILES['image']['size'] <= 5242880) {
            $upload_dir = __DIR__ . '/fundraising_images/';
            
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $filename = uniqid('fundraiser_') . '.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filepath = $upload_dir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
                $image = 'fundraising_images/' . $filename;
            } else {
                echo json_encode(['success' => false, 'message' => 'Image upload failed']);
                exit();
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid image file']);
            exit();
        }
    }
    
    if ($image) {
        $stmt = $conn->prepare("UPDATE fundraisers SET title = ?, description = ?, image = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $title, $description, $image, $status, $id);
    } else {
        $stmt = $conn->prepare("UPDATE fundraisers SET title = ?, description = ?, status = ? WHERE id = ?");
        $stmt->bind_param("sssi", $title, $description, $status, $id);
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
