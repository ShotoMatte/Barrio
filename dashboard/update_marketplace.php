<?php
// barrio/admin/update_marketplace.php
include '../includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
    exit;
}

// Required fields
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

if ($title === '' || $description === '') {
    echo json_encode(["success" => false, "message" => "Title & description required"]);
    exit;
}

// Begin transaction
$conn->begin_transaction();

try {
    // 1️⃣ Update marketplace fields
    $sql = "UPDATE marketplace SET title=?, description=?, price=?, location=?, category=?, `condition`=?, status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdssssi", $title, $description, $price, $location, $category, $condition, $status, $id);
    $stmt->execute();
    $stmt->close();

    $uploadDir = __DIR__ . "/../dashboard/marketplace_images/";

    // 2️⃣ Remove deleted images
    $removed = [];
    if (isset($_POST['removed_images']) && is_array($_POST['removed_images'])) {
        foreach ($_POST['removed_images'] as $rid) {
            $rid = intval($rid);
            if ($rid > 0) $removed[] = $rid;
        }
    }

    foreach ($removed as $rid) {
        // Get filename
        $stf = $conn->prepare("SELECT image_path FROM marketplace_images WHERE id=? AND marketplace_id=?");
        $stf->bind_param("ii", $rid, $id);
        $stf->execute();
        $resf = $stf->get_result();
        if ($rowf = $resf->fetch_assoc()) {
            $fullpath = $uploadDir . $rowf['image_path'];
            if (file_exists($fullpath)) @unlink($fullpath);
        }
        $stf->close();

        // Delete DB row
        $std = $conn->prepare("DELETE FROM marketplace_images WHERE id=? AND marketplace_id=?");
        $std->bind_param("ii", $rid, $id);
        $std->execute();
        $std->close();
    }

    // 3️⃣ Update existing image positions
    if (isset($_POST['image_order']) && is_array($_POST['image_order'])) {
        $order = array_values(array_filter($_POST['image_order'], fn($v) => intval($v) > 0));
        $pos = 1;
        foreach ($order as $imgId) {
            $imgId = intval($imgId);
            $st_up = $conn->prepare("UPDATE marketplace_images SET `position`=? WHERE id=? AND marketplace_id=?");
            $st_up->bind_param("iii", $pos, $imgId, $id);
            $st_up->execute();
            $st_up->close();
            $pos++;
        }
        $nextPosition = $pos;
    } else {
        // 4️⃣ Determine next position for new images
        $stmax = $conn->prepare("SELECT COALESCE(MAX(`position`),0) as mx FROM marketplace_images WHERE marketplace_id=?");
        $stmax->bind_param("i", $id);
        $stmax->execute();
        $rmax = $stmax->get_result();
        $mx = 0;
        if ($rowm = $rmax->fetch_assoc()) $mx = intval($rowm['mx']);
        $stmax->close();
        $nextPosition = $mx + 1;
    }

    // 5️⃣ Handle new image uploads (FIXED: removed duplicate check)
    if (!empty($_FILES['new_images']['name']) && is_array($_FILES['new_images']['name'])) {
        $allowed = ['jpg','jpeg','png','gif'];
        $maxBytes = 5 * 1024 * 1024; // 5MB

        for ($i=0; $i<count($_FILES['new_images']['name']); $i++) {
            if ($_FILES['new_images']['error'][$i] !== UPLOAD_ERR_OK) continue;

            $origName = basename($_FILES['new_images']['name'][$i]);
            $tmp = $_FILES['new_images']['tmp_name'][$i];
            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) continue;
            if (filesize($tmp) > $maxBytes) continue;

            $newName = uniqid('mp_') . '.' . $ext;
            $target = $uploadDir . $newName;

            if (move_uploaded_file($tmp, $target)) {
                // Insert without duplicate check since uniqid ensures uniqueness
                $ins = $conn->prepare("INSERT INTO marketplace_images (marketplace_id, image_path, `position`) VALUES (?, ?, ?)");
                $ins->bind_param("isi", $id, $newName, $nextPosition);
                $ins->execute();
                $ins->close();
                $nextPosition++;
            }
        }
    }

    $conn->commit();
    echo json_encode(["success" => true, "message" => "Listing updated successfully"]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
exit;
