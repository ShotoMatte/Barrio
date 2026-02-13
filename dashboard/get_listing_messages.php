<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user_id']) || !isset($_GET['listing_id'])){
    echo json_encode(['success'=>false,'users'=>[]]);
    exit();
}

$user_id = $_SESSION['user_id'];
$listing_id = intval($_GET['listing_id']);

$sql = "SELECT DISTINCT m.sender_id, u.fname, u.lname 
        FROM messages m
        JOIN users u ON m.sender_id = u.id
        WHERE m.listing_id = $listing_id AND m.sender_id != $user_id";

$result = mysqli_query($conn, $sql);
$users = [];

while($row = mysqli_fetch_assoc($result)){
    $users[] = ['id'=>$row['sender_id'], 'fname'=>$row['fname'], 'lname'=>$row['lname']];
}

echo json_encode(['success'=>true, 'users'=>$users]);
