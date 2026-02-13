<?php
session_start();
include '../includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: ../login/login.php");
    exit();
}

$role = $_SESSION['role'];

$listing_id = intval($_GET['id']);

// Fetch listing details
$sql = "SELECT m.*, u.fname, u.lname 
        FROM marketplace m 
        JOIN users u ON m.user_id = u.id
        WHERE m.id = $listing_id";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) === 0){
    echo "Listing not found.";
    exit();
}

$listing = mysqli_fetch_assoc($result);

// Fetch images
$sql_images = "SELECT image_path FROM marketplace_images WHERE marketplace_id = $listing_id";
$result_images = mysqli_query($conn, $sql_images);
$images = [];
while($img = mysqli_fetch_assoc($result_images)){
    $images[] = $img['image_path'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($listing['title']); ?> - Marketplace</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="dashboard.css">
<style>
.card-img-top {
    height: 400px;
    object-fit: cover;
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

<!-- NAVBAR -->
<?php include 'navbar.php'; ?>

<div class="container my-5 pt-5 mt-5">
    <h1 class="mb-4"><?php echo htmlspecialchars($listing['title']); ?></h1>
    <div class="row">
        <div class="col-md-6">
            <?php if(!empty($images)): ?>
            <div id="listingCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach($images as $index => $img_path): ?>
                        <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                            <img src="marketplace_images/<?php echo $img_path; ?>" class="d-block w-100 card-img-top" alt="Product Image">
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if(count($images) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#listingCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#listingCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Next</span>
                </button>
                <?php endif; ?>
            </div>
            <?php else: ?>
                <img src="placeholder.png" class="card-img-top" alt="Product Image">
            <?php endif; ?>
        </div>
        <div class="col-md-6">
            <h4>Description</h4>
            <p><?php echo nl2br(htmlspecialchars($listing['description'])); ?></p>
            <?php if(!empty($listing['price'])): ?>
                <p><strong>Price:</strong> ₱<?php echo number_format($listing['price'], 2); ?></p>
            <?php endif; ?>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($listing['location']); ?></p>
            <p><strong>Condition:</strong> <?php echo htmlspecialchars($listing['condition']); ?></p>
            <p><strong>Seller:</strong> <?php echo htmlspecialchars($listing['fname'].' '.$listing['lname']); ?></p>
            <?php if ($listing['user_id'] != $_SESSION['user_id']): ?>
            <a href="messages.php?listing_id=<?php echo $listing_id; ?>" class="btn btn-primary mt-3">
                Message Seller
            </a>
            <?php endif; ?>

            <a href="marketplace.php" class="btn btn-secondary mt-3">Back to Marketplace</a>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
<p>&copy; 2023 Barangay Portal. All rights reserved.</p>
<p>Contact us: barangay@example.com | Follow us on social media</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/chatbot.php'; ?>
</body>
</html>
