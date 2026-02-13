<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: marketplace.php");
    exit();
}

$listing_id = intval($_GET['id']);

// Check if listing belongs to user
$sql_check = "SELECT * FROM marketplace WHERE id = $listing_id AND user_id = $user_id LIMIT 1";
$result_check = mysqli_query($conn, $sql_check);

if (mysqli_num_rows($result_check) === 0) {
    $_SESSION['listing_deleted'] = false;
    header("Location: marketplace.php");
    exit();
}

// Delete images from folder + database
$sql_images = "SELECT image_path FROM marketplace_images WHERE marketplace_id = $listing_id";
$result_images = mysqli_query($conn, $sql_images);

while ($img = mysqli_fetch_assoc($result_images)) {
    $file_path = "marketplace_images/" . $img['image_path'];
    if (file_exists($file_path)) {
        unlink($file_path);
    }
}

// Delete image records
mysqli_query($conn, "DELETE FROM marketplace_images WHERE marketplace_id = $listing_id");

// Delete listing itself
mysqli_query($conn, "DELETE FROM marketplace WHERE id = $listing_id");

$_SESSION['listing_deleted'] = true;
header("Location: marketplace.php");
exit();
?>
