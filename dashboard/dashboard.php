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

// Fetch Latest Announcement
$announcement_query = "SELECT what, image_url 
                       FROM announcements 
                       ORDER BY publish_date DESC 
                       LIMIT 1";
$announcement_result = mysqli_query($conn, $announcement_query);
if (!$announcement_result) {
    die("Query failed: " . mysqli_error($conn));
}
$announcement = mysqli_fetch_assoc($announcement_result);

// Fetch Latest News
$news_query = "SELECT title, image_url 
               FROM news 
               ORDER BY publish_date DESC 
               LIMIT 1";
$news_result = mysqli_query($conn, $news_query);
$news = mysqli_fetch_assoc($news_result);

// Fetch Marketplace Items with 1 image each
$market_query = "SELECT m.id, m.title, mi.image_path
                 FROM marketplace m
                 LEFT JOIN marketplace_images mi 
                 ON m.id = mi.marketplace_id
                 GROUP BY m.id
                 ORDER BY m.created_at DESC 
                 LIMIT 3";
$market_result = mysqli_query($conn, $market_query);


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Barrio</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="dashboard.css">


<style>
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

<section class="dashboard-section text-white">
    <div class="dashboard-content">

        <h1 class="mb-2">Hello <?= htmlspecialchars($fname); ?>! 👋</h1>
        <p class="lead">Welcome to your Barangay Dashboard</p>

        <div class="row mt-4 g-4">

            <div class="col-md-4">
                <div class="glass-card p-4">
                    <h5>Announcements</h5>
                    <p><?= $announcement ? htmlspecialchars($announcement['what']) : "No announcements yet"; ?></p>
                    <?php if (!empty($announcement['image_url'])): ?>
                        <img src="../admin/<?= htmlspecialchars($announcement['image_url']); ?>"
                            class="img-fluid rounded mb-2" alt="Announcement Image">
                    <?php endif; ?>
                    <a href="announcements.php" class="btn btn-login w-100">View</a>
                </div>
            </div>


            <div class="col-md-4">
                <div class="glass-card p-4">
                    <h5>Marketplace</h5>

                    <div id="marketCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">

                            <?php if (mysqli_num_rows($market_result) > 0): ?>
                                <?php $active = true; ?>
                                <?php while ($item = mysqli_fetch_assoc($market_result)): ?>
                                    <div class="carousel-item <?= $active ? 'active' : ''; ?>">
                                        <?php if (!empty($item['image_path'])): ?>
                                            <img src="marketplace_images/<?= htmlspecialchars($item['image_path']); ?>"
                                                class="d-block w-100 rounded" alt="<?= htmlspecialchars($item['title']); ?>">
                                        <?php endif; ?>
                                        <p class="mt-2 small"><?= htmlspecialchars($item['title']); ?></p>
                                    </div>
                                    <?php $active = false; ?>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="carousel-item active">
                                    <p>No items yet</p>
                                </div>
                            <?php endif; ?>

                        </div>

                        <button class="carousel-control-prev" type="button"
                                data-bs-target="#marketCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>

                        <button class="carousel-control-next" type="button"
                                data-bs-target="#marketCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>

                    <a href="marketplace.php" class="btn btn-login w-100 mt-3">Browse</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="glass-card p-4">
                    <h5>News</h5>
                    <p><?= $news ? htmlspecialchars($news['title']) : "No news available"; ?></p>
                    <?php if (!empty($news['image_url'])): ?>
                        <img src="../admin/<?= htmlspecialchars($news['image_url']); ?>"
                            class="img-fluid rounded mb-2" alt="News Image">
                    <?php endif; ?>
                    <a href="news.php" class="btn btn-login w-100">Read</a>
                </div>
            </div>
        </div>

        <div class="mt-4 glass-card p-4">
            <h5>Other Features</h5>
            <p>Quick access to useful features.</p>
            
        <div class="row g-3 mt-2">
    <!-- FAQ Card -->
    <div class="col-md-6">
        <div class="glass-card p-3 text-center h-100">
            <h6>FAQ</h6>
            <p>Find answers to common questions.</p>
            <a href="faq.php" class="btn btn-light w-100">View FAQ</a>
        </div>
    </div>

    <!-- Certificates Card -->
    <div class="col-md-6">
        <div class="glass-card p-3 text-center h-100">
            <h6>Certificates</h6>
            <p>Submit or track certificate requests.</p>
            <a href="certificates.php" class="btn btn-light w-100">View Certificates</a>
        </div>
    </div>
</div>


        </div>

        <!-- Role Based -->
        <?php if ($role === 'official'): ?>
            <div class="mt-4 glass-card p-4">
                <h5>Official Panel</h5>
                <p>Manage barangay operations.</p>
                <a href="../admin/admin.php" class="btn btn-dark me-2">Go to Admin</a>
            </div>
        <?php elseif ($role === 'business'): ?>
            <div class="mt-4 glass-card p-4">
                <h5>Business Hub</h5>
                <p>Promote and manage your listings.</p>
                <a href="business/listings.php" class="btn btn-light me-2">Listings</a>
                <a href="business/analytics.php" class="btn btn-light">Analytics</a>
            </div>
        <?php else: ?>
            <div class="mt-4 glass-card p-4">
                <h5>Resident Hub</h5>
                <p>Submit reports & join events.</p>
                <a href="resident/reports.php" class="btn btn-light me-2">Report</a>
                <a href="resident/events.php" class="btn btn-light">Events</a>
            </div>
        <?php endif; ?>

    </div>
</section>


<footer class="bg-dark text-white text-center py-3">
    <p>&copy; 2025 Barrio. All Rights Reserved.</p>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<?php
// include chatbot (put outside <script> tag). If this outputs JS, ensure it's valid.
include_once '../includes/chatbot.php';
?>

</body>
</html>
