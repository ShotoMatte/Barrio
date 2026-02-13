<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'official') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

include '../includes/db.php';

// Validate request
if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid announcement ID']);
    exit;
}

$id = intval($_POST['id']);
$what = trim($_POST['what']);
$category = trim($_POST['category']);
$when_date = $_POST['when_date'];
$when_time = $_POST['when_time'];
$where_place = trim($_POST['where_place']);
$who = trim($_POST['who']);
$why = isset($_POST['why']) ? trim($_POST['why']) : null;
$notes = isset($_POST['notes']) ? trim($_POST['notes']) : null;
$valid_until = !empty($_POST['valid_until']) ? $_POST['valid_until'] : null;

// Fetch existing file paths
$sql = "SELECT image_url, pdf_file FROM announcements WHERE id=?";
$stmt_old = $conn->prepare($sql);
$stmt_old->bind_param("i", $id);
$stmt_old->execute();
$res = $stmt_old->get_result();
$oldData = $res->fetch_assoc();
$stmt_old->close();

$image_url = $oldData['image_url'];
$pdf_url = $oldData['pdf_file'];

// IMAGE Upload Path
$targetDirImg = "announcements_images/";
if (!is_dir($targetDirImg)) mkdir($targetDirImg, 0777, true);

// PDF Upload Path
$targetDirPDF = "announcements_pdfs/";
if (!is_dir($targetDirPDF)) mkdir($targetDirPDF, 0777, true);

// Handle Image Removal
if (isset($_POST['remove_image']) && $_POST['remove_image'] === 'on') {
    if (!empty($image_url) && file_exists($image_url)) unlink($image_url);
    $image_url = null;
}

// Handle PDF Removal
if (isset($_POST['remove_pdf']) && $_POST['remove_pdf'] === 'on') {
    if (!empty($pdf_url) && file_exists($pdf_url)) unlink($pdf_url);
    $pdf_url = null;
}

// Handle Image Upload
if (!empty($_FILES['image']['name'])) {
    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $imagePath = $targetDirImg . $imageName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
        if (!empty($image_url) && file_exists($image_url)) {
            unlink($image_url);
        }
        $image_url = $imagePath;
    }
}

// Handle PDF Upload
if (!empty($_FILES['pdf_file']['name'])) {
    $pdfName = time() . "_" . basename($_FILES['pdf_file']['name']);
    $pdfPath = $targetDirPDF . $pdfName;

    if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], $pdfPath)) {
        if (!empty($pdf_url) && file_exists($pdf_url)) {
            unlink($pdf_url);
        }
        $pdf_url = $pdfPath;
    }
}

// Update query
$updateSQL = "UPDATE announcements 
              SET what=?, category=?, when_date=?, when_time=?, where_place=?, who=?, why=?, notes=?, valid_until=?, image_url=?, pdf_file=?
              WHERE id=?";
$stmt = $conn->prepare($updateSQL);

$stmt->bind_param("sssssssssssi",
    $what, $category, $when_date, $when_time, $where_place, $who,
    $why, $notes, $valid_until, $image_url, $pdf_url, $id
);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database update failed']);
}

$stmt->close();
$conn->close();
?>
