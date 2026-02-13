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
    header("Location: announcements.php");
    exit();
}

$announcement_id = intval($_GET['id']);

$sql = "SELECT * FROM announcements WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $announcement_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Announcement not found.";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Announcement - Barrio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link rel="stylesheet">
<style>
    .announcement-title {
        font-size: 2rem;
        font-weight: 700;
    }
    .published-date {
        text-align: right;
        font-size: 0.9rem;
        color: gray;
        margin-bottom: 10px;
    }
    .announcement-notes {
        margin-top: 1rem;
        padding: 10px;
        background-color: #f8f9fa;
        border-left: 4px solid #0d6efd;
        max-height: 150px;  /* Collapsed height */
        overflow: hidden;
        transition: max-height 0.4s ease;
    }
    .announcement-notes.expanded {
        max-height: 1000px; /* Expanded height */
    }
    .fade-in {
        opacity: 0;
        animation: fadeIn 0.8s forwards;
    }
    @keyframes fadeIn {
        to { opacity: 1; }
    }
    .toggle-notes-btn {
        font-size: 0.9rem;
        margin-top: 5px;
    }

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


    /* NAVBAR */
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

    /* Dashboard Section */
    .dashboard-section {
        padding-top: 140px;
        padding-bottom: 80px;
        text-align: center;
    }
    .dashboard-content {
        width: 80%;
        margin: auto;
    }

    /* Glass Cards */
    .glass-card {
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(15px);
        border-radius: 15px;
        color: #fff;
        text-align: center;
    }

    .btn-login {
        padding: 10px;
        border-radius: 8px;
        background: #1e90ff;
        border: none;
        font-weight: 600;
    }
    .btn-login:hover {
        background: #0b6dcc;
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

<!-- Main Content -->
<section class="container my-5">
<div class="published-date">
    Published: <?php echo date("F j, Y, g:i A", strtotime($row['publish_date'])); ?>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h1 class="announcement-title fade-in"><?php echo htmlspecialchars($row['what']); ?></h1>

        <p class="card-text fade-in">
            <strong>When:</strong> <?php echo date("F j, Y - g:i A", strtotime($row['when_date'] . ' ' . $row['when_time'])); ?><br>
            <strong>Where:</strong> <?php echo htmlspecialchars($row['where_place']); ?><br>
            <strong>Who:</strong> <?php echo nl2br(htmlspecialchars($row['who'])); ?><br>
            <?php if (!empty($row['why'])): ?>
                <strong>Why:</strong> <?php echo nl2br(htmlspecialchars($row['why'])); ?><br>
            <?php endif; ?>
        </p>

        <?php if (!empty($row['notes'])): ?>
            <div id="notes" class="announcement-notes fade-in">
                <?php echo nl2br(htmlspecialchars($row['notes'])); ?>
            </div>
            <button id="toggleNotes" class="btn btn-link toggle-notes-btn">Read More</button>
        <?php endif; ?>

        <?php if ($row['image_url']): ?>
            <img src="../admin/<?php echo htmlspecialchars($row['image_url']); ?>" class="img-fluid mb-2 mt-3 fade-in" alt="Announcement Image">
        <?php endif; ?>

        <?php if ($row['pdf_file']): ?>
            <p class="mt-2 fade-in">
                <a href="../admin/<?php echo htmlspecialchars($row['pdf_file']); ?>" target="_blank" class="btn btn-outline-primary">
                    View PDF
                </a>
            </p>
        <?php endif; ?>

        <a href="announcements.php" class="btn btn-secondary mt-3 fade-in">Back to Announcements</a>
    </div>
</div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>&copy; 2023 Barangay Portal. All rights reserved.</p>
    <p>Contact us: barangay@example.com | Follow us on social media</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle notes
    const toggleBtn = document.getElementById('toggleNotes');
    const notes = document.getElementById('notes');
    if(toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            notes.classList.toggle('expanded');
            toggleBtn.textContent = notes.classList.contains('expanded') ? 'Show Less' : 'Read More';
        });
    }

    // Mark this announcement as read in localStorage
    (function() {
        const announcementId = <?php echo $announcement_id; ?>;
        try {
            const readList = JSON.parse(localStorage.getItem('read_announcements') || '[]');
            if (!readList.includes(announcementId)) {
                readList.push(announcementId);
                localStorage.setItem('read_announcements', JSON.stringify(readList));
            }
            
            // Also mark as dismissed on server (optional - for when user views an announcement)
            // Uncomment if you want viewing to also dismiss the notification
            /*
            fetch('dismiss_announcement.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'announcement_id=' + announcementId
            });
            */
        } catch(e) {
            console.error('Failed to mark announcement as read:', e);
        }
    })();
</script>
<?php include '../includes/chatbot.php'; ?>
</body>
</html>
