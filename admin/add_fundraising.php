<?php
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'official') {
    echo json_encode(["success" => false, "message" => "Unauthorized access."]);
    exit();
}

$conn = mysqli_connect('localhost', 'root', '', 'barangay_db');
if (!$conn) {
    echo json_encode(["success" => false, "message" => "Database connection failed."]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
    exit();
}

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$status = trim($_POST['status'] ?? 'pending');
$created_by = $_SESSION['user_id'];

if (empty($title) || empty($description)) {
    echo json_encode(["success" => false, "message" => "Title and description are required."]);
    exit();
}

$image = null;

if (!empty($_FILES['image']['name'])) {
    $upload_dir = __DIR__ . '/fundraising_images/';

    if (!is_dir($upload_dir)) {
        if (!mkdir($upload_dir, 0755, true)) {
            echo json_encode(["success" => false, "message" => "Failed to create upload directory."]);
            exit();
        }
    }

    $file_name = uniqid('fundraiser_') . '_' . basename($_FILES['image']['name']);
    $file_path = $upload_dir . $file_name;
    $file_ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $max_size = 5 * 1024 * 1024; // 5MB

    if (!in_array($file_ext, $allowed_ext)) {
        echo json_encode(["success" => false, "message" => "Only JPG, PNG, and GIF images are allowed."]);
        exit();
    }

    if ($_FILES['image']['size'] > $max_size) {
        echo json_encode(["success" => false, "message" => "Image must be less than 5MB."]);
        exit();
    }

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
        echo json_encode(["success" => false, "message" => "Image upload failed. Check folder permissions."]);
        exit();
    }

    $image = 'fundraising_images/' . $file_name;
}

$stmt = mysqli_prepare($conn, "INSERT INTO fundraisers (title, description, image, created_by, status) VALUES (?, ?, ?, ?, ?)");

if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Database error: " . mysqli_error($conn)]);
    exit();
}

mysqli_stmt_bind_param($stmt, "sssis", $title, $description, $image, $created_by, $status);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Insert failed: " . mysqli_stmt_error($stmt)]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
exit();
?>
