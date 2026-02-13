<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login/login.php");
    exit();
}

include '../includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: news.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch current news
$sql = "SELECT * FROM news WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$news = $result->fetch_assoc();

if (!$news) {
    header("Location: news.php");
    exit();
}

// Get previous news (ID smaller)
$prev_sql = "SELECT id FROM news WHERE id < ? ORDER BY id DESC LIMIT 1";
$prev_stmt = $conn->prepare($prev_sql);
$prev_stmt->bind_param("i", $id);
$prev_stmt->execute();
$prev_result = $prev_stmt->get_result();
$prev_news = $prev_result->fetch_assoc();

// Get next news (ID bigger)
$next_sql = "SELECT id FROM news WHERE id > ? ORDER BY id ASC LIMIT 1";
$next_stmt = $conn->prepare($next_sql);
$next_stmt->bind_param("i", $id);
$next_stmt->execute();
$next_result = $next_stmt->get_result();
$next_news = $next_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($news['title']); ?> - News</title>
    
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
            color: #000000ff;
            min-height: 100vh;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* New: constrain large news images so they don't blow out the layout */
        .news-card-img-container {
            width: 100%;
            max-height: 480px;   /* adjust as needed */
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
        }
        .news-image {
            width: 100%;
            height: 100%;
            object-fit: cover;   /* crop instead of stretching */
            display: block;
        }

    </style>
</head>
<body>

<?php include 'navbar.php'; ?> <!-- added navbar include -->

<div class="container my-5 pt-5 mt-5">


    <div class="card shadow">
        <div class="text-center p-3 news-card-img-container">
            <!-- Apply constrained container + image class -->
            <img src="../admin/<?php echo htmlspecialchars($news['image_url']); ?>"
                 class="news-image"
                 alt="News Image">
        </div>

        <div class="card-body">
            <h2><?php echo htmlspecialchars($news['title']); ?></h2>
            <p class="text-muted small">
                Posted on: <?php echo date('F j, Y', strtotime($news['publish_date'])); ?>
            </p>
            <hr>
            <p class="fs-5">
                <?php echo nl2br(htmlspecialchars($news['description'])); ?>
            </p>
        </div>
    </div>

    <!-- Navigation Buttons -->
    <div class="d-flex justify-content-between mt-4">

        <?php if ($prev_news): ?>
            <a href="news_view.php?id=<?php echo $prev_news['id']; ?>" 
               class="btn btn-outline-primary">
               ⬅ Previous News
            </a>
        <?php else: ?>
            <span></span>
        <?php endif; ?>

        <?php if ($next_news): ?>
            <a href="news_view.php?id=<?php echo $next_news['id']; ?>" 
               class="btn btn-outline-primary">
               Next News ➜
            </a>
        <?php else: ?>
            <span></span>
        <?php endif; ?>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/chatbot.php'; ?>
</body>
</html>
