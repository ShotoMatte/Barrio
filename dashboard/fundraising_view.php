<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$fname = $_SESSION['fname'];
$lname = $_SESSION['lname'];
$role = $_SESSION['role'];

include '../includes/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: fundraising.php");
    exit();
}

$fundraiser_id = intval($_GET['id']);

$sql = "SELECT f.*, u.fname, u.lname 
        FROM fundraisers f
        JOIN users u ON f.created_by = u.id
        WHERE f.id = ? AND f.status = 'active'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $fundraiser_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Fundraiser not found.";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Fundraiser - Barrio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #1c1c1c, #2a2a2a, #1c1c1c);
        background-size: 300% 300%;
        animation: gradientBG 12s ease-in-out infinite;
        color: #000000ff;
        min-height: 100vh;
        padding-top: 70px;
    }

    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .navbar {
        background: #1f4e8c !important;
        transition: 0.3s ease-in-out;
    }
    .nav-link {
        color: #fff !important;
        font-weight: 500;
    }
    .nav-link:hover {
        opacity: 0.8;
    }

    .logo {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        border: 3px solid #fff;
        object-fit: cover;
    }

    .fundraiser-title {
        font-size: 2rem;
        font-weight: 700;
    }
    .published-date {
        text-align: right;
        font-size: 0.9rem;
        color: gray;
        margin-bottom: 10px;
    }
    .fade-in {
        opacity: 0;
        animation: fadeIn 0.8s forwards;
    }
    @keyframes fadeIn {
        to { opacity: 1; }
    }

    .profile-pic {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fff;
    }

    .profile-pic-small {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #fff;
    }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="container my-5">
<div class="published-date">
    Published: <?php echo date("F j, Y, g:i A", strtotime($row['created_at'])); ?>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h1 class="fundraiser-title fade-in"><?php echo htmlspecialchars($row['title']); ?></h1>

        <p class="card-text fade-in">
            <strong>Created by:</strong> <?php echo htmlspecialchars($row['fname'] . ' ' . $row['lname']); ?><br><br>
            <?php echo nl2br(htmlspecialchars($row['description'])); ?>
        </p>

        <?php if ($row['image']): ?>
            <img src="../admin/<?php echo htmlspecialchars($row['image']); ?>" class="img-fluid mb-2 mt-3 fade-in" alt="Fundraiser Image">
        <?php endif; ?>

        <a href="fundraising.php" class="btn btn-secondary mt-3 fade-in">Back to Fundraising</a>
    </div>
</div>
</section>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>&copy; 2025 Barangay Portal. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<?php
// include chatbot (put outside <script> tag). If this outputs JS, ensure it's valid.
include_once '../includes/chatbot.php';
?>

</body>
</html>
