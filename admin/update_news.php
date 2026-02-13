<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'official') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Include DB connection
require_once '../includes/db.php'; // Adjust path

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    
    // Validate inputs
    if (empty($title) || empty($description)) {
        echo json_encode(['success' => false, 'message' => 'Title and Description are required']);
        exit();
    }
    
    // Handle image upload (optional)
    $image_url = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['image']['type'], $allowed_types) && $_FILES['image']['size'] <= 5242880) { // 5MB
            $upload_dir = 'news_images/'; // Adjust path
            $filename = uniqid('news_') . '.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filepath = $upload_dir . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
                $image_url = $filepath;
                // Optionally delete old image here
            } else {
                echo json_encode(['success' => false, 'message' => 'Image upload failed']);
                exit();
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid image file']);
            exit();
        }
    }
    
    // Update DB
    if ($image_url) {
        $stmt = $conn->prepare("UPDATE news SET title = ?, description = ?, image_url = ? WHERE id = ?");
        $stmt->bind_param("sssi", $title, $description, $image_url, $id);
    } else {
        $stmt = $conn->prepare("UPDATE news SET title = ?, description = ? WHERE id = ?");
        $stmt->bind_param("ssi", $title, $description, $id);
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