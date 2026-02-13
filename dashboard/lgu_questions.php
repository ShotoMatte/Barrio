<?php
session_start();


$role = $_SESSION['role'];
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch answered questions (community feed)
$sql = "SELECT q.question, q.answer, u.fname, u.lname, q.answered_at
        FROM lgu_questions q
        JOIN users u ON q.user_id = u.id
        WHERE q.status = 'answered'
        ORDER BY q.answered_at DESC";
$result = mysqli_query($conn, $sql);
$answered_questions = [];
while ($row = mysqli_fetch_assoc($result)) {
    $answered_questions[] = $row;
}

// Fetch user's submitted questions
$sql_my = "SELECT * FROM lgu_questions 
           WHERE user_id = $user_id 
           ORDER BY created_at DESC";
$result_my = mysqli_query($conn, $sql_my);
$my_questions = [];
while ($row = mysqli_fetch_assoc($result_my)) {
    $my_questions[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Community Questions - Barrio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="dashboard.css">

<style>
body {
    background-color: #1c1c1c;
    color: #f0f0f0;
}

.section-title {
    color: #1e90ff;
    font-weight: 700;
    border-left: 4px solid #1e90ff;
    padding-left: 10px;
    margin-bottom: 20px;
}

.question-card {
    background-color: #2a2a2a;
    border-radius: 10px;
    padding: 15px 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.3);
}

.question-text {
    color: #1e90ff;
    font-weight: 600;
}

.answer-box {
    margin-top: 10px;
    border-left: 4px solid #1e90ff;
    background-color: rgba(30, 144, 255, 0.1);
    padding: 10px 15px;
    border-radius: 4px;
}


.badge-status {
    padding: 5px 10px;
    border-radius: 5px;
    font-size: .75rem;
}

.badge-answered { background-color: #1e90ff; }
.badge-pending { background-color: #777; }


.asked-by {
    font-size: 0.85rem;
    color: #aaa;       /* grey */
    font-style: italic; /* italic */
    margin-top: 5px;
}

</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container my-5 pt-5 mt-5">

    <!-- ✅ Community Section -->
    <h1 class="mb-4">Community Questions</h1>
    <h3 class="section-title">Answered Questions</h3>

    <div class="row">
        <?php if (!empty($answered_questions)): ?>
            <?php foreach ($answered_questions as $q): ?>
                <div class="col-md-6">
                    <div class="question-card">
                        <div class="question-text"><?= htmlspecialchars($q['question']); ?></div>
                        <div class="asked-by">
                            Asked by <?= htmlspecialchars($q['fname'] . " " . $q['lname']); ?> —
                            <?= date("M d, Y", strtotime($q['answered_at'])); ?>
                        </div>
                        <div class="answer-box"><?= nl2br(htmlspecialchars($q['answer'])); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No answered questions yet.</p>
        <?php endif; ?>
    </div>


    <?php if ($role !== 'official'): ?>
        <!-- ✅ My Questions Section (2 columns + aligned button) -->
        <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
            <h3 class="section-title mb-0">My Questions</h3>
            <button class="btn btn-primary" id="askQuestionBtn">Ask a Question</button>
        </div>

        <div class="row">
            <?php if (!empty($my_questions)): ?>
                <?php foreach ($my_questions as $q): ?>
                    <div class="col-md-6">
                        <div class="question-card">
                            <div class="question-text"><?= htmlspecialchars($q['question']); ?></div>

                            <span class="badge-status <?= $q['status'] == 'answered' ? 'badge-answered' : 'badge-pending'; ?>">
                                <?= ucfirst($q['status']); ?>
                            </span>

                            <?php if ($q['status'] == 'answered'): ?>
                                <div class="answer-box"><?= nl2br(htmlspecialchars($q['answer'])); ?></div>
                            <?php else: ?>
                                <div class="text-muted" style="font-size: .8rem;">Awaiting LGU response...</div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>You haven't asked any questions yet.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>&copy; 2025 Barrio. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ✅ SweetAlert2 for submitting a question (attach only if button exists)
const askBtn = document.getElementById('askQuestionBtn');
if (askBtn) {
    askBtn.addEventListener('click', function () {
        Swal.fire({
            title: "Ask a Question",
            input: "textarea",
            inputPlaceholder: "Type your question here...",
            inputAttributes: { rows: 5 },
            showCancelButton: true,
            confirmButtonText: "Submit",
            background: "#2a2a2a",
            color: "#fff"
        }).then((result) => {
            if (result.isConfirmed && result.value.trim() !== "") {

                const formData = new FormData();
                formData.append("question", result.value);

                fetch("submit_question.php", {
                    method: "POST",
                    body: formData
                })
                .then(() => {
                    Swal.fire({
                        icon: "success",
                        title: "Submitted!",
                        text: "Your question has been sent.",
                        timer: 1500,
                        showConfirmButton: false,
                        background: "#2a2a2a",
                        color: "#fff"
                    }).then(() => location.reload());
                });
            }
        });
    });
}
</script>

<?php
// include chatbot (put outside <script> tag). If this outputs JS, ensure it's valid.
include_once '../includes/chatbot.php';
?>

</body>
</html>
