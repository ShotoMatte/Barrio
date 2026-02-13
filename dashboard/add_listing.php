<?php
// barrio/admin/add_listing.php
session_start();
include '../includes/db.php';

header('Content-Type: application/json');

// Ensure request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
    exit;
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "User not logged in"]);
    exit;
}

$user_id = intval($_SESSION['user_id']); // current user

// Required fields
$required = ['title', 'description', 'price', 'location', 'category', 'condition'];
foreach ($required as $f) {
    if (!isset($_POST[$f])) {
        echo json_encode(["success" => false, "message" => "Missing field: $f"]);
        exit;
    }
}

// Sanitize inputs
$title = trim($_POST['title']);
$description = trim($_POST['description']);
$price = floatval($_POST['price']);
$location = trim($_POST['location']);
$category = trim($_POST['category']);
$condition = trim($_POST['condition']);
$status = isset($_POST['status']) && trim($_POST['status']) !== '' ? trim($_POST['status']) : 'available';

// Basic validation
if ($title === '' || $description === '') {
    echo json_encode(["success" => false, "message" => "Title & description required"]);
    exit;
}

// Insert new listing including user_id
$sql = "INSERT INTO marketplace (user_id, title, description, price, location, category, `condition`, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("issdssss", $user_id, $title, $description, $price, $location, $category, $condition, $status);

if (!$stmt->execute()) {
    echo json_encode(["success" => false, "message" => "Failed to add listing"]);
    exit;
}

// Correct way to get last insert ID
$listingId = $conn->insert_id; 
$stmt->close();

// Handle newly uploaded images
$uploadDir = __DIR__ . "/../dashboard/marketplace_images/";
$allowed = ['jpg','jpeg','png','gif'];
$maxBytes = 5 * 1024 * 1024; // 5MB
$position = 1;

if (!empty($_FILES['new_images']) && isset($_FILES['new_images']['name']) && is_array($_FILES['new_images']['name'])) {
    for ($i = 0; $i < count($_FILES['new_images']['name']); $i++) {
        if ($_FILES['new_images']['error'][$i] !== UPLOAD_ERR_OK) continue;

        $origName = basename($_FILES['new_images']['name'][$i]);
        $tmp = $_FILES['new_images']['tmp_name'][$i];
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) continue;
        if (filesize($tmp) > $maxBytes) continue;

        $newName = uniqid('mp_') . '.' . $ext;
        $target = $uploadDir . $newName;

        if (move_uploaded_file($tmp, $target)) {
            $sql_ins = "INSERT INTO marketplace_images (marketplace_id, image_path, `position`) VALUES (?, ?, ?)";
            $stins = $conn->prepare($sql_ins);
            $stins->bind_param("isi", $listingId, $newName, $position);
            $stins->execute();
            $stins->close();
            $position++;
        }
    }
}

echo json_encode(["success" => true, "message" => "Listing added successfully", "listing_id" => $listingId]);
exit;
