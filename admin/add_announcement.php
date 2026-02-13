<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'official') {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit();
}

include '../includes/db.php';

$what = $_POST['what'] ?? '';
$when_date = $_POST['when_date'] ?? '';
$when_time = $_POST['when_time'] ?? '';
$where_place = $_POST['where_place'] ?? '';
$who = $_POST['who'] ?? '';
$why = $_POST['why'] ?? null;
$notes = $_POST['notes'] ?? null;
$valid_until = $_POST['valid_until'] ?? null;
$category = $_POST['category'] ?? '';

$image_url = null;
$pdf_file = null;

// Read notify flag (optional checkbox present only when checked)
$notify = (isset($_POST['notify']) && $_POST['notify'] == '1') ? 1 : 0;

// Upload image if provided
if (!empty($_FILES['image']['name'])) {
    $upload_dir_img = "announcements_images/";
    $image_path = $upload_dir_img . time() . "_" . basename($_FILES['image']['name']);
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir_img . basename($image_path))) {
        $image_url = $image_path;
    }
}

// Upload PDF if provided
if (!empty($_FILES['pdf_file']['name'])) {
    $upload_dir_pdf = "announcements_pdfs/";
    $pdf_path = $upload_dir_pdf . time() . "_" . basename($_FILES['pdf_file']['name']);
    
    if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], $upload_dir_pdf . basename($pdf_path))) {
        $pdf_file = $pdf_path;
    }
}

$sql = "INSERT INTO announcements (what, when_date, when_time, where_place, who, why, notes, image_url, pdf_file, valid_until, category)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssssss", $what, $when_date, $when_time, $where_place, $who, $why, $notes, $image_url, $pdf_file, $valid_until, $category);

$response = [];

if ($stmt->execute()) {
    $response['success'] = true;
    $insert_id = $stmt->insert_id;
    
    // Return whether admin requested notification (for later processing)
    $response['notify_requested'] = $notify ? 1 : 0;

    // If notify requested, persist the announcement id into a JSON queue file
    if ($notify) {
        $dataDir = __DIR__ . '/../data';
        if (!is_dir($dataDir)) {
            @mkdir($dataDir, 0755, true);
        }
        $filePath = $dataDir . '/notify_announcements.json';

        // load existing IDs
        $ids = [];
        if (file_exists($filePath)) {
            $content = @file_get_contents($filePath);
            $parsed = json_decode($content, true);
            if (is_array($parsed)) $ids = $parsed;
        }

        // append new id if not present
        if (!in_array($insert_id, $ids)) {
            $ids[] = $insert_id;
            // write back safely
            @file_put_contents($filePath, json_encode(array_values($ids)), LOCK_EX);
        }
    }
} else {
    $response['success'] = false;
    $response['message'] = $stmt->error;
    $response['notify_requested'] = $notify ? 1 : 0;
}

echo json_encode($response);
$stmt->close();
$conn->close();
?>
