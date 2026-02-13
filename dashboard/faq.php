<?php
session_start();


$role = $_SESSION['role'];
include '../includes/db.php';

$role = $_SESSION['role'];

// Optional: redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

// Fetch active FAQs
$sql = "SELECT id, question, answer FROM faq WHERE status='active' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
$faqs = [];
while($row = mysqli_fetch_assoc($result)) {
    $faqs[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FAQ - Barrio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="dashboard.css">
<style>
    body {
        background-color: #1c1c1c;
        color: #f0f0f0;
    }

    .faq-card {
        background-color: #363636ff;
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.3);
    }

    .faq-question {
        font-weight: 600;
        color: #1e90ff;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .faq-answer {
        color: #f0f0f0;
        margin-top: 10px;
        border-left: 4px solid #1e90ff; /* blue line */
        background-color: rgba(30, 144, 255, 0.1); /* light blue background */
        padding: 10px 15px;
        border-radius: 4px;
    }


    .toggle-icon {
        font-size: 1.5rem;
        transition: transform 0.2s;
    }

</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container my-5 pt-5 mt-5">
    <h1 class="mb-4">Frequently Asked Questions (FAQ)</h1>

    <?php if (!empty($faqs)): ?>
        <div class="row">
            <?php foreach ($faqs as $faq): ?>
                <div class="col-md-6">
                    <div class="faq-card">
                        <div class="faq-question" data-bs-toggle="collapse" href="#faqCollapse<?= $faq['id']; ?>" role="button" aria-expanded="false" aria-controls="faqCollapse<?= $faq['id']; ?>">
                            <?= htmlspecialchars($faq['question']); ?>
                            <span class="toggle-icon">+</span>
                        </div>
                        <div class="collapse" id="faqCollapse<?= $faq['id']; ?>">
                            <div class="faq-answer">
                                <?= nl2br(htmlspecialchars($faq['answer'])); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No FAQs available at the moment.</p>
    <?php endif; ?>

    <div class="mt-4">
        <a href="lgu_questions.php" class="btn btn-login w-100">Ask a Question</a>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>&copy; 2025 Barrio. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle plus/minus icons
const faqQuestions = document.querySelectorAll('.faq-question');
faqQuestions.forEach(q => {
    const collapseTarget = document.querySelector(q.getAttribute('href'));
    collapseTarget.addEventListener('show.bs.collapse', () => {
        q.querySelector('.toggle-icon').textContent = '−';
    });
    collapseTarget.addEventListener('hide.bs.collapse', () => {
        q.querySelector('.toggle-icon').textContent = '+';
    });
});
</script>

<?php
// include chatbot (put outside <script> tag). If this outputs JS, ensure it's valid.
include_once '../includes/chatbot.php';
?>

</body>
</html>
