<?php
session_start();

// Check if user is logged in and has 'official' role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'official') {
    echo json_encode(["success" => false, "message" => "Unauthorized access."]);
    exit();
}

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'barangay_db');
if (!$conn) {
    echo json_encode(["success" => false, "message" => "Database connection failed."]);
    exit();
}

// Ensure POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
    exit();
}

header("Content-Type: application/json");

// Sanitize inputs
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$publish_date = date('Y-m-d H:i:s');

// Validate required fields
if (empty($title) || empty($description)) {
    echo json_encode(["success" => false, "message" => "Title and description are required."]);
    exit();
}

// Handle image upload
$image_url = null;

if (!empty($_FILES['image']['name'])) {
    $upload_dir = __DIR__ . '/news_images/';

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $file_name = uniqid() . '_' . basename($_FILES['image']['name']);
    $file_path = $upload_dir . $file_name;
    $file_ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $max_size = 5 * 1024 * 1024;

    if (!in_array($file_ext, $allowed_ext)) {
        echo json_encode(["success" => false, "message" => "Only JPG, PNG, and GIF images are allowed."]);
        exit();
    }

    if ($_FILES['image']['size'] > $max_size) {
        echo json_encode(["success" => false, "message" => "Image must be less than 5MB."]);
        exit();
    }

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
        echo json_encode(["success" => false, "message" => "Image upload failed."]);
        exit();
    }

    $image_url = 'news_images/' . $file_name;
}

// Insert into database
$stmt = mysqli_prepare($conn, "INSERT INTO news (title, publish_date, description, image_url) VALUES (?, ?, ?, ?)");

if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Database error: " . mysqli_error($conn)]);
    exit();
}

mysqli_stmt_bind_param($stmt, "ssss", $title, $publish_date, $description, $image_url);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Insert failed: " . mysqli_error($conn)]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
exit();
?>
