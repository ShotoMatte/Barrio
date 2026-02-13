<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question = mysqli_real_escape_string($conn, $_POST['question']);
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO lgu_questions (user_id, question)
            VALUES ('$user_id', '$question')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: community_questions.php");
    }
}
?>
