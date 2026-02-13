<?php
session_start();
header('Content-Type: text/html; charset=utf-8');

$conn = new mysqli("localhost", "root", "", "barangay_db");
if ($conn->connect_error) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
        exit;
    }
    die("Connection failed: " . $conn->connect_error);
}

function json_exit($arr) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($arr);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect and trim inputs
    $fname = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $lname = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // Basic server-side validation
    if ($fname === '' || $lname === '' || $username === '' || $email === '' || $password === '' || $confirm_password === '') {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            json_exit(['success' => false, 'message' => 'Please fill out all fields.']);
        } else {
            $_SESSION['error'] = "Please fill out all fields.";
            header('Location: register.php');
            exit;
        }
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            json_exit(['success' => false, 'message' => 'Invalid email address.']);
        } else {
            $_SESSION['error'] = "Invalid email address.";
            header('Location: register.php');
            exit;
        }
    }

    if (strlen($password) < 6) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            json_exit(['success' => false, 'message' => 'Password must be at least 6 characters.']);
        } else {
            $_SESSION['error'] = "Password must be at least 6 characters.";
            header('Location: register.php');
            exit;
        }
    }

    if ($password !== $confirm_password) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            json_exit(['success' => false, 'message' => 'Passwords do not match.']);
        } else {
            $_SESSION['error'] = "Passwords do not match.";
            header('Location: register.php');
            exit;
        }
    }

    // Check existing username/email
    $checkSql = "SELECT id FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($checkSql);
    if (!$stmt) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            json_exit(['success' => false, 'message' => 'Server error.']);
        } else {
            $_SESSION['error'] = "Server error.";
            header('Location: register.php');
            exit;
        }
    }
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $checkResult = $stmt->get_result();
    if ($checkResult->num_rows > 0) {
        $stmt->close();
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            json_exit(['success' => false, 'message' => 'Username or email already exists.']);
        } else {
            $_SESSION['error'] = "Username or email already exists.";
            header('Location: register.php');
            exit;
        }
    }
    $stmt->close();

    // Hash the password securely
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insert user with default role = 'resident'
    $insertSql = "INSERT INTO users (fname, lname, username, password, email, role, status) VALUES (?, ?, ?, ?, ?, 'resident', 'active')";
    $stmt = $conn->prepare($insertSql);
    if (!$stmt) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            json_exit(['success' => false, 'message' => 'Registration failed.']);
        } else {
            $_SESSION['error'] = "Registration failed.";
            header('Location: register.php');
            exit;
        }
    }
    $stmt->bind_param("sssss", $fname, $lname, $username, $hashed, $email);
    $ok = $stmt->execute();

    if (!$ok) {
        $err = $stmt->error;
        $stmt->close();
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            json_exit(['success' => false, 'message' => 'Registration failed. Try again later.']);
        } else {
            $_SESSION['error'] = "Registration failed: " . htmlspecialchars($err);
            header('Location: register.php');
            exit;
        }
    }

    // Registration successful — auto login
    $new_id = $stmt->insert_id;
    $stmt->close();

    // Fetch the inserted user to populate session
    $q = $conn->prepare("SELECT id, fname, lname, username, email, role, status FROM users WHERE id = ?");
    $q->bind_param("i", $new_id);
    $q->execute();
    $res = $q->get_result();
    $user = $res->fetch_assoc();
    $q->close();

    // Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['fname'] = $user['fname'];
    $_SESSION['lname'] = $user['lname'];
    $_SESSION['role'] = $user['role'];

    // AJAX response
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        json_exit(['success' => true, 'message' => 'Registered successfully. Redirecting...', 'redirect' => '../dashboard/dashboard.php']);
    }

    // Fallback redirect
    header("Location: ../dashboard/dashboard.php");
    exit();
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register - Barrio</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="registers.css">

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<style>
    
</style>
<body>

<header>
<nav class="navbar navbar-expand-lg fixed-top navbar-scrolled">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">
            <img src="../images/logo.png" class="logo" alt="Logo">
            Barrio Portal
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto gap-2">
            </ul>
        </div>
    </div>
</nav>
</header>

<div class="overlay"></div>

<section class="hero-section">
    <div class="container">
        <h1 class="text-center text-white mb-2">Create Your Account</h1>
        <p class="text-center text-light mb-4">Join the community and stay connected.</p>

        <div class="register-container p-4">
            <div class="text-center mb-3">
                <img src="../images/logo.png" class="logo-lg" alt="Logo">
            </div>

            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <form id="registrationForm" method="POST" novalidate>
                <!-- Row 1: First & Last -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-white">First Name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white">Last Name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" required>
                    </div>

                    <!-- Row 2: Username & Email -->
                    <div class="col-md-6">
                        <label class="form-label text-white">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <!-- Row 3: Password & Confirm -->
                    <div class="col-md-6 position-relative">
                        <label class="form-label text-white">Password</label>
                        <div class="input-with-icon">
                            <input type="password" class="form-control" id="password" name="password" required>
                            <button type="button" class="pw-toggle" data-target="#password" aria-label="Toggle password">👁</button>
                        </div>
                        <small class="form-text text-white">Min 6 characters</small>
                    </div>

                    <div class="col-md-6 position-relative">
                        <label class="form-label text-white">Confirm Password</label>
                        <div class="input-with-icon">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            <button type="button" class="pw-toggle" data-target="#confirm_password" aria-label="Toggle confirm password">👁</button>
                        </div>
                    </div>
                </div>

                <p id="password-message" class="mt-2 text-white"></p>

                <button type="submit" id="submitBtn" class="btn btn-login mt-3" disabled>Register</button>
            </form>

            <p class="text-center mt-3 text-white">
                Already have an account? <a href="../login/login.php" class="fw-bold">Login here</a>
            </p>
        </div>
    </div>
</section>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>&copy; 2025 Barrio. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ---------- Client-side validation + show/hide pw + AJAX submit ---------- */

const form = document.getElementById('registrationForm');
const submitBtn = document.getElementById('submitBtn');
const pwMsg = document.getElementById('password-message');

const fields = {
    first_name: document.getElementById('first_name'),
    last_name: document.getElementById('last_name'),
    username: document.getElementById('username'),
    email: document.getElementById('email'),
    password: document.getElementById('password'),
    confirm_password: document.getElementById('confirm_password')
};

// toggle password visibility
document.querySelectorAll('.pw-toggle').forEach(btn => {
    btn.addEventListener('click', () => {
        const target = document.querySelector(btn.dataset.target);
        if (!target) return;
        if (target.type === 'password') {
            target.type = 'text';
            btn.textContent = '🙈';
        } else {
            target.type = 'password';
            btn.textContent = '👁';
        }
    });
});

// validation rules
function passwordsMatch() {
    return fields.password.value === fields.confirm_password.value;
}
function validPassword() {
    return fields.password.value.length >= 6;
}
function validEmail() {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(fields.email.value);
}
function allFilled() {
    return fields.first_name.value.trim() !== '' &&
           fields.last_name.value.trim() !== '' &&
           fields.username.value.trim() !== '' &&
           fields.email.value.trim() !== '' &&
           fields.password.value.trim() !== '' &&
           fields.confirm_password.value.trim() !== '';
}

function updateValidationUI() {
    // password message
    if (fields.password.value === '' && fields.confirm_password.value === '') {
        pwMsg.textContent = '';
    } else if (!validPassword()) {
        pwMsg.textContent = 'Password must be at least 6 characters.';
        pwMsg.style.color = 'rgba(200,0,0,0.9)';
    } else if (!passwordsMatch()) {
        pwMsg.textContent = 'Passwords do not match.';
        pwMsg.style.color = 'rgba(200,0,0,0.9)';
    } else {
        pwMsg.textContent = 'Passwords match.';
        pwMsg.style.color = 'rgba(0,150,0,0.9)';
    }

    // enable submit only when everything valid
    if (allFilled() && validPassword() && passwordsMatch() && validEmail()) {
        submitBtn.disabled = false;
    } else {
        submitBtn.disabled = true;
    }
}

// attach listeners
Object.values(fields).forEach(el => {
    el.addEventListener('input', updateValidationUI);
    el.addEventListener('change', updateValidationUI);
});

// AJAX submit
form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (submitBtn.disabled) return;

    submitBtn.disabled = true;
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Registering...';

    const formData = new FormData(form);

    fetch('register.php', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Registered',
                text: data.message || 'Registration successful. Redirecting...',
                showConfirmButton: false,
                timer: 1400
            }).then(() => {
                window.location.href = data.redirect || '../dashboard/dashboard.php';
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Oops',
                text: data.message || 'Registration failed. Try again.'
            });
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    })
    .catch(err => {
        console.error(err);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Network or server error. Try again.'
        });
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
    });
});
</script>

</body>
</html>
