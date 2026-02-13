<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login/login.php");  
    exit();
}

$user_id = $_SESSION['user_id'];
$fname = $_SESSION['fname'];
$lname = $_SESSION['lname'];
$role = $_SESSION['role'];

include '../includes/db.php';

// Pagination setup
$limit = 9;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$start = ($page - 1) * $limit;

// Count total news
$count_sql = "SELECT COUNT(*) AS total FROM news";
$count_result = $conn->query($count_sql);
$total_news = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_news / $limit);

// Fetch news
$sql = "SELECT id, title, description, image_url, publish_date 
        FROM news 
        ORDER BY publish_date DESC 
        LIMIT $start, $limit";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News - Barrio</title>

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

  
        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white !important;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 4px 20px rgba(255,255,255,0.2);
        }
        .glass-card img {
            height: 200px;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
        }
        h1, p.lead {
            color: white;
        }
        .page-link {
            background: rgba(255, 255, 255, 0.1);
            color: white !important;
            border: none;
        }
        .page-item.active .page-link {
            background: #0d6efd !important;
            color: white !important;
        }
        .page-item.disabled .page-link {
            opacity: 0.5;
        }

        /* Ensure content is below fixed navbar */
        section.py-5 {
            padding-top: 100px !important;
        }


        /* Card title spacing */
        .glass-card .card-body h5 {
            margin-top: 15px;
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

<section class="py-5">
    <div class="container">
        <h1 class="fw-bold mb-3">Latest News</h1>
        <p class="lead mb-4">Stay updated with the latest news in your Barangay community.</p>

        <div class="row">
            <?php while ($news = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <a href="news_view.php?id=<?= $news['id']; ?>" class="text-decoration-none">
                        <div class="glass-card h-100 text-white">
                            <img src="../admin/<?= htmlspecialchars($news['image_url']); ?>" class="card-img-top" alt="News Image">

                            <div class="card-body">
                                <h5 class="card-title fw-bold"><?= htmlspecialchars($news['title']); ?></h5>

                                <?php
                                $full_desc = htmlspecialchars($news['description']);
                                $short_desc = substr($full_desc, 0, 150);
                                ?>

                                <p class="card-text">
                                    <?= $short_desc; ?>
                                    <?= (strlen($full_desc) > 150) ? '...' : ''; ?>
                                </p>

                                <p class="fw-semibold">
                                    <?= date('F j, Y', strtotime($news['publish_date'])); ?>
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center mt-4">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?= max(1, $page - 1); ?>">Previous</a>
                </li>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?= min($total_pages, $page + 1); ?>">Next</a>
                </li>
            </ul>
        </nav>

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
