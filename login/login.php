<?php
session_start();

$conn = new mysqli("localhost", "root", "", "barangay_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $email_check_sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($email_check_sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $storedPassword = $user['password'];

        if (password_verify($password, $storedPassword)) {
            $loginSuccess = true;
        } else if ($password === $storedPassword) {
            $newHashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $update_sql = "UPDATE users SET password = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $newHashedPassword, $user['id']);
            $update_stmt->execute();
            $update_stmt->close();
            $loginSuccess = true;
        } else {
            $loginSuccess = false;
        }

        if ($loginSuccess) {
            // Check if user is banned
            if ($user['status'] === 'banned') {
                $_SESSION['error'] = "Your account has been banned. Please contact the administrator.";
                $stmt->close();
                header("Location: " . $_SERVER['PHP_SELF']);
                exit();
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fname'] = $user['fname'];
            $_SESSION['lname'] = $user['lname'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['profile_pic'] = $user['profile_pic']; // Add this line

            header("Location: ../dashboard/dashboard.php");
            exit();
        } else {
            $_SESSION['error'] = "Incorrect password.";
        }
    } else {
        $_SESSION['error'] = "Email doesn't exist.";
    }

    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Barrio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="loginss.css">
</head>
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

<div class="login-container">

    <img src="../images/logo.png" class="logo1" alt="Logo">

    <h1>Welcome Back</h1>
    <p class="subtext">Access your barangay services</p>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger mb-3">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" class="form-control mb-3" name="email" placeholder="Email" required>
        <input type="password" class="form-control mb-4" name="password" placeholder="Password" required>
        <button type="submit" class="btn btn-login">Login</button>

        <p class="mt-2">
            <a href="forgot_password.php" class="text-white-50" style="text-decoration: underline;">
                Forgot Password?
            </a>
        </p>

    </form>

    <p class="register-text mt-3">Don't have an account?
        <a href="../register/register.php">Register</a>
    </p>

</div>

<footer class="bg-dark text-white text-center py-3">
    <p>&copy; 2025 Barrio. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>