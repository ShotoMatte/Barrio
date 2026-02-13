<?php
session_start();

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

header("Content-Type: application/json");

$fname = trim($_POST['fname'] ?? '');
$lname = trim($_POST['lname'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$gender = $_POST['gender'] ?? null;
$birthday = $_POST['birthday'] ?? null;
$role = $_POST['role'] ?? 'resident';
$status = $_POST['status'] ?? 'active';

// Validate required fields
if (empty($fname) || empty($lname) || empty($username) || empty($email) || empty($password)) {
    echo json_encode(["success" => false, "message" => "All required fields must be filled."]);
    exit();
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Invalid email format."]);
    exit();
}

// Check if username or email already exists
$check_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? OR email = ?");
mysqli_stmt_bind_param($check_stmt, "ss", $username, $email);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);
if (mysqli_num_rows($check_result) > 0) {
    mysqli_stmt_close($check_stmt);
    echo json_encode(["success" => false, "message" => "Username or email already exists."]);
    exit();
}
mysqli_stmt_close($check_stmt);

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Handle profile picture upload
$profile_pic = null;
if (!empty($_FILES['profile_pic']['name'])) {
    $upload_dir = __DIR__ . '/../dashboard/profile_images/';
    
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $file_name = uniqid() . '_' . basename($_FILES['profile_pic']['name']);
    $file_path = $upload_dir . $file_name;
    $file_ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png'];
    $max_size = 2 * 1024 * 1024; // 2MB

    if (!in_array($file_ext, $allowed_ext)) {
        echo json_encode(["success" => false, "message" => "Only JPG, JPEG, and PNG images are allowed."]);
        exit();
    }

    if ($_FILES['profile_pic']['size'] > $max_size) {
        echo json_encode(["success" => false, "message" => "Profile picture must be less than 2MB."]);
        exit();
    }

    if (!move_uploaded_file($_FILES['profile_pic']['tmp_name'], $file_path)) {
        echo json_encode(["success" => false, "message" => "Profile picture upload failed."]);
        exit();
    }

    $profile_pic = 'profile_images/' . $file_name;
}

// Insert user
$stmt = mysqli_prepare($conn, "INSERT INTO users (fname, lname, gender, birthday, username, password, email, profile_pic, role, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Database error: " . mysqli_error($conn)]);
    exit();
}

mysqli_stmt_bind_param($stmt, "ssssssssss", $fname, $lname, $gender, $birthday, $username, $hashed_password, $email, $profile_pic, $role, $status);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Insert failed: " . mysqli_error($conn)]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
exit();
?>
