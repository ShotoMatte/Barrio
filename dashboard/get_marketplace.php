<?php
// barrio/admin/get_marketplace.php
include '../includes/db.php';

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(["success" => false, "message" => "No ID provided"]);
    exit;
}

$id = intval($_GET['id']);

// Fetch listing details
$sql = "SELECT * FROM marketplace WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$listing = $res->fetch_assoc();
$stmt->close();

if (!$listing) {
    echo json_encode(["success" => false, "message" => "Listing not found"]);
    exit;
}

// Fetch listing images ordered by position ASC, fallback to id
$sql_images = "SELECT id, image_path, position FROM marketplace_images WHERE marketplace_id = ? ORDER BY position ASC, id ASC";
$stmt_img = $conn->prepare($sql_images);
$stmt_img->bind_param("i", $id);
$stmt_img->execute();
$res_img = $stmt_img->get_result();

$images = [];
while ($row = $res_img->fetch_assoc()) {
    $images[] = [
        "id" => (int)$row['id'],
        // return a usable path for the admin page - keep relative
        "image_path" => "../dashboard/marketplace_images/" . $row['image_path'],
        "filename" => $row['image_path'],
        "position" => (int)$row['position']
    ];
}
$stmt_img->close();

echo json_encode([
    "success" => true,
    "listing" => $listing,
    "images" => $images
]);
exit;
