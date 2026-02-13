<?php
// barrio/admin/update_marketplace.php
include '../includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
    exit;
}

// Validate required fields (basic)
$required = ['id', 'title', 'description', 'price', 'location', 'category', 'condition', 'status'];
foreach ($required as $f) {
    if (!isset($_POST[$f])) {
        echo json_encode(["success" => false, "message" => "Missing field: $f"]);
        exit;
    }
}

$id = intval($_POST['id']);
$title = trim($_POST['title']);
$description = trim($_POST['description']);
$price = floatval($_POST['price']);
$location = trim($_POST['location']);
$category = trim($_POST['category']);
$condition = trim($_POST['condition']);
$status = trim($_POST['status']);

// Basic server-side validation (extend as needed)
if ($title === '' || $description === '') {
    echo json_encode(["success" => false, "message" => "Title & description required"]);
    exit;
}

// Update listing fields
$sql = "UPDATE marketplace SET title=?, description=?, price=?, location=?, category=?, `condition`=?, status=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssdssssi", $title, $description, $price, $location, $category, $condition, $status, $id);

if (!$stmt->execute()) {
    echo json_encode(["success" => false, "message" => "Failed to update listing"]);
    exit;
}
$stmt->close();

// == Handle removed images ==
$removed = [];
if (isset($_POST['removed_images']) && is_array($_POST['removed_images'])) {
    foreach ($_POST['removed_images'] as $rid) {
        $rid = intval($rid);
        if ($rid <= 0) continue;
        $removed[] = $rid;
    }
}

$uploadDir = __DIR__ . "/../dashboard/marketplace_images/"; // server filesystem path
// If any removed images, delete DB rows and files
if (!empty($removed)) {
    // Fetch filenames to delete
    $placeholders = implode(',', array_fill(0, count($removed), '?'));
    $types = str_repeat('i', count($removed));
    $sql_get = "SELECT image_path FROM marketplace_images WHERE id IN ($placeholders) AND marketplace_id = ?";
    $stmt_get = $conn->prepare($sql_get);
    // bind params dynamic
    $bind_names = [];
    $bind_names[] = $types . 'i';
    foreach ($removed as $k => $rid) {
        $bind_names[] = $rid;
    }
    $bind_names[] = $id;
    // manual bind via call_user_func_array
    $refs = [];
    $param_types = $types . 'i';
    $refs[] = &$param_types;
    foreach ($removed as $k => $rid) {
        $refs[] = &$removed[$k];
    }
    $refs[] = &$id;
    // Because of complexity with prepare/bind for dynamic count, we'll do a simpler approach:
    // safer approach: loop each removed id
    foreach ($removed as $rid) {
        // get filename
        $sqf = "SELECT image_path FROM marketplace_images WHERE id = ? AND marketplace_id = ?";
        $stf = $conn->prepare($sqf);
        $stf->bind_param("ii", $rid, $id);
        $stf->execute();
        $resf = $stf->get_result();
        if ($rowf = $resf->fetch_assoc()) {
            $fname = $rowf['image_path'];
            $fullpath = $uploadDir . $fname;
            if (file_exists($fullpath)) @unlink($fullpath);
        }
        $stf->close();

        // delete row
        $sdel = "DELETE FROM marketplace_images WHERE id = ? AND marketplace_id = ?";
        $std = $conn->prepare($sdel);
        $std->bind_param("ii", $rid, $id);
        $std->execute();
        $std->close();
    }
}

// == Handle ordering for existing images ==
// Expecting image_order[] containing existing image ids in desired order
if (isset($_POST['image_order']) && is_array($_POST['image_order'])) {
    $order = array_values(array_filter($_POST['image_order'], function($v){ return intval($v) > 0; }));
    $pos = 1;
    foreach ($order as $imgId) {
        $imgId = intval($imgId);
        $sql_up = "UPDATE marketplace_images SET `position` = ? WHERE id = ? AND marketplace_id = ?";
        $st_up = $conn->prepare($sql_up);
        $st_up->bind_param("iii", $pos, $imgId, $id);
        $st_up->execute();
        $st_up->close();
        $pos++;
    }
    $nextPosition = $pos;
} else {
    // find current max position for this listing
    $qmax = "SELECT COALESCE(MAX(`position`),0) as mx FROM marketplace_images WHERE marketplace_id = ?";
    $stmax = $conn->prepare($qmax);
    $stmax->bind_param("i", $id);
    $stmax->execute();
    $rmax = $stmax->get_result();
    $mx = 0;
    if ($rowm = $rmax->fetch_assoc()) $mx = intval($rowm['mx']);
    $stmax->close();
    $nextPosition = $mx + 1;
}

// == Handle newly uploaded images (in the order they come) ==
// New images input name expected: new_images[]
if (!empty($_FILES['new_images']) && isset($_FILES['new_images']['name']) && is_array($_FILES['new_images']['name'])) {
    // Data validation settings
    $allowed = ['jpg','jpeg','png','gif'];
    $maxBytes = 5 * 1024 * 1024; // 5MB

    // iterate in index order (the order of files in the input)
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
            $stins->bind_param("isi", $id, $newName, $nextPosition);
            $stins->execute();
            $stins->close();
            $nextPosition++;
        }
    }
}

echo json_encode(["success" => true, "message" => "Listing updated successfully"]);
exit;
