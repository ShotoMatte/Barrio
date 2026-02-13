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

$user_id = intval($_POST['id'] ?? 0);
$fname = trim($_POST['fname'] ?? '');
$lname = trim($_POST['lname'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$gender = $_POST['gender'] ?? null;
$birthday = $_POST['birthday'] ?? null;
$role = $_POST['role'] ?? 'resident';
$status = $_POST['status'] ?? 'active';
$new_password = $_POST['password'] ?? '';

// Validate required fields
if (empty($fname) || empty($lname) || empty($username) || empty($email) || $user_id === 0) {
    echo json_encode(["success" => false, "message" => "All required fields must be filled."]);
    exit();
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Invalid email format."]);
    exit();
}

// Check if username or email already exists (excluding current user)
$check_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
mysqli_stmt_bind_param($check_stmt, "ssi", $username, $email, $user_id);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);
if (mysqli_num_rows($check_result) > 0) {
    mysqli_stmt_close($check_stmt);
    echo json_encode(["success" => false, "message" => "Username or email already exists."]);
    exit();
}
mysqli_stmt_close($check_stmt);

// Get current profile pic
$current_stmt = mysqli_prepare($conn, "SELECT profile_pic FROM users WHERE id = ?");
mysqli_stmt_bind_param($current_stmt, "i", $user_id);
mysqli_stmt_execute($current_stmt);
$current_result = mysqli_stmt_get_result($current_stmt);
$current_user = mysqli_fetch_assoc($current_result);
$profile_pic = $current_user['profile_pic'];
mysqli_stmt_close($current_stmt);

// Handle profile picture upload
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

    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $file_path)) {
        // Delete old profile pic if exists
        if (!empty($profile_pic) && file_exists(__DIR__ . '/../dashboard/' . $profile_pic)) {
            unlink(__DIR__ . '/../dashboard/' . $profile_pic);
        }
        $profile_pic = 'profile_images/' . $file_name;
    }
}

// Update user
if (!empty($new_password)) {
    // Update with new password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "UPDATE users SET fname = ?, lname = ?, gender = ?, birthday = ?, username = ?, password = ?, email = ?, profile_pic = ?, role = ?, status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssssssssssi", $fname, $lname, $gender, $birthday, $username, $hashed_password, $email, $profile_pic, $role, $status, $user_id);
} else {
    // Update without changing password
    $stmt = mysqli_prepare($conn, "UPDATE users SET fname = ?, lname = ?, gender = ?, birthday = ?, username = ?, email = ?, profile_pic = ?, role = ?, status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "sssssssssi", $fname, $lname, $gender, $birthday, $username, $email, $profile_pic, $role, $status, $user_id);
}

if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Database error: " . mysqli_error($conn)]);
    exit();
}

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Update failed: " . mysqli_error($conn)]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
exit();
?>
