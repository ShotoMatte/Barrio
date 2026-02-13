<?php
session_start();

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$fname = $_SESSION['fname'];
$lname = $_SESSION['lname'];
$role = $_SESSION['role'];

include '../includes/db.php';

// Fetch valid announcements
$sql_valid = "SELECT * FROM announcements WHERE valid_until >= CURDATE() ORDER BY publish_date DESC";
$result_valid = $conn->query($sql_valid);

// Pagination settings for expired announcements
$perPage = 6;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

// Count total expired announcements
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM announcements WHERE valid_until < CURDATE()");
$totalRow = $totalResult->fetch_assoc();
$totalPages = ceil($totalRow['total'] / $perPage);

// Fetch expired announcements
$sql_expired = "SELECT * FROM announcements 
                WHERE valid_until < CURDATE() 
                ORDER BY publish_date DESC 
                LIMIT $offset, $perPage";
$result_expired = $conn->query($sql_expired);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Announcements - Barrio</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="dashboard.css">

<style>

    
.expired-card {
    background: rgba(255,255,255,0.18);
    border: 2px solid #6c757d;
    border-radius: 15px;
    backdrop-filter: blur(10px);
    color: #e5e5e5;
}
.expired-card img {
    opacity: 0.85;
}
.expired-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.25);
}
.expired-badge {
    background-color: #6c757d;
}
.section-title {
    font-weight: 600;
    margin-bottom: 15px;
}
.card-text strong {
    color: #aad4ff;
}

/* ✅ Fixed size for all announcement images */
.glass-card img,
.expired-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    object-position: center;
}


body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #1c1c1c, #2a2a2a, #1c1c1c);
    background-size: 300% 300%;
    animation: gradientBG 12s ease-in-out infinite;
    color: #f0f0f0;
    min-height: 100vh;
}

@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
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

<section class="container dashboard-section">
    <h2 class="section-title text-white">Announcements</h2>

    <!-- ✅ Valid Announcements -->
    <div class="row g-4">
        <?php if ($result_valid->num_rows > 0): ?>
            <?php while ($row = $result_valid->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="glass-card p-3 h-100">
                        <h5><?= htmlspecialchars($row['what']); ?></h5>
                        <p class="card-text">
                            <strong>Date:</strong> <?= date("F j, Y", strtotime($row['when_date'])); ?><br>
                            <strong>Time:</strong> <?= date("g:i A", strtotime($row['when_time'])); ?><br>
                            <strong>Where:</strong> <?= htmlspecialchars($row['where_place']); ?>
                        </p>
                        <?php if ($row['image_url']): ?>
                            <img src="../admin/<?= htmlspecialchars($row['image_url']); ?>" class="img-fluid rounded mb-2">
                        <?php endif; ?>

                        <a href="view_announcement.php?id=<?= $row['id']; ?>" class="btn btn-login w-100 mt-2">
                            View Details
                        </a>

                        <?php if ($row['pdf_file']): ?>
                            <a href="../admin/<?= htmlspecialchars($row['pdf_file']); ?>" target="_blank"
                               class="btn btn-outline-light w-100 mt-2">
                                View PDF
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-white">No current announcements.</p>
        <?php endif; ?>
    </div>

    <!-- ✅ Expired Section -->
    <button class="btn btn-secondary mt-4" data-bs-toggle="collapse" data-bs-target="#expiredAnnouncements">
        Show Expired Announcements
    </button>

    <div class="collapse mt-4" id="expiredAnnouncements">
        <div class="row g-4">
            <?php if ($result_expired->num_rows > 0): ?>
                <?php while ($row = $result_expired->fetch_assoc()): ?>
                    <div class="col-md-4">
                        <div class="expired-card p-3 h-100">
                            <h5>
                                <?= htmlspecialchars($row['what']); ?>
                                <span class="badge expired-badge">Expired</span>
                            </h5>
                            <p class="card-text">
                                <strong>Date:</strong> <?= date("F j, Y", strtotime($row['when_date'])); ?><br>
                                <strong>Time:</strong> <?= date("g:i A", strtotime($row['when_time'])); ?><br>
                                <strong>Where:</strong> <?= htmlspecialchars($row['where_place']); ?>
                            </p>
                            <?php if ($row['image_url']): ?>
                                <img src="../admin/<?= htmlspecialchars($row['image_url']); ?>" class="img-fluid rounded mb-2">
                            <?php endif; ?>

                            <a href="view_announcement.php?id=<?= $row['id']; ?>" class="btn btn-outline-light w-100 mt-2">
                                View Details
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>

                <!-- ✅ Pagination -->
                <nav class="mt-3">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link" href="announcements.php?page=<?= $i; ?>#expiredAnnouncements">
                                    <?= $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>

            <?php else: ?>
                <p class="text-light">No expired announcements.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>&copy; 2025 Barrio. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<?php
// include chatbot (put outside <script> tag). If this outputs JS, ensure it's valid.
include_once '../includes/chatbot.php';
?>

</body>
</html>
