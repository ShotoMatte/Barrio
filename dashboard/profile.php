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

// Handle form submission for profile updates
$update_success = false;
$update_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_fname = trim($_POST['fname'] ?? '');
    $new_lname = trim($_POST['lname'] ?? '');
    $new_username = trim($_POST['username'] ?? '');
    $new_gender = $_POST['gender'] ?? '';
    $new_birthday = $_POST['birthday'] ?? '';
    $new_email = trim($_POST['email'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Basic validation
    if (empty($new_fname) || empty($new_lname) || empty($new_username) || empty($new_email)) {
        $update_error = 'First name, last name, username, and email are required.';
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $update_error = 'Invalid email format.';
    } elseif (!in_array($new_gender, ['male', 'female', 'other'])) {
        $update_error = 'Invalid gender selection.';
    } elseif (!empty($new_birthday) && !strtotime($new_birthday)) {
        $update_error = 'Invalid birthday format.';
    } elseif (!empty($new_password) && strlen($new_password) < 6) {
        $update_error = 'New password must be at least 6 characters.';
    } elseif ($new_password !== $confirm_password) {
        $update_error = 'New passwords do not match.';
    } else {
        // Fetch current user data for password verification
        $stmt = mysqli_prepare($conn, "SELECT password, profile_pic FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$user) {
            $update_error = 'User not found.';
        } elseif (!empty($new_password) && !password_verify($current_password, $user['password'])) {
            $update_error = 'Current password is incorrect.';
        } else {
            // Handle profile picture upload
            $profile_pic_path = $user['profile_pic']; // Keep existing if no new upload
            if (!empty($_FILES['profile_pic']['name'])) {
                $upload_dir = 'profile_images/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $file_name = basename($_FILES['profile_pic']['name']);
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $allowed_exts = ['jpg', 'jpeg', 'png'];
                if (!in_array($file_ext, $allowed_exts)) {
                    $update_error = 'Only JPG, JPEG, or PNG files are allowed for profile picture.';
                } elseif ($_FILES['profile_pic']['size'] > 2 * 1024 * 1024) { // 2MB limit
                    $update_error = 'Profile picture must be under 2MB.';
                } else {
                    $new_file_name = 'profile_' . $user_id . '_' . time() . '.' . $file_ext;
                    $target_path = $upload_dir . $new_file_name;
                    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_path)) {
                        // Delete old profile pic if exists
                        if (!empty($user['profile_pic']) && file_exists($user['profile_pic'])) {
                            unlink($user['profile_pic']);
                        }
                        $profile_pic_path = $target_path;
                    } else {
                        $update_error = 'Failed to upload profile picture.';
                    }
                }
            }

            if (empty($update_error)) {
                // Prepare update query
                $hashed_password = !empty($new_password) ? password_hash($new_password, PASSWORD_DEFAULT) : $user['password'];

                // Handle NULL profile picture
                if (empty($profile_pic_path)) {
                    $stmt = mysqli_prepare($conn, "UPDATE users SET fname = ?, lname = ?, username = ?, gender = ?, birthday = ?, email = ?, password = ?, profile_pic = NULL WHERE id = ?");
                    mysqli_stmt_bind_param($stmt, 'sssssssi', $new_fname, $new_lname, $new_username, $new_gender, $new_birthday, $new_email, $hashed_password, $user_id);
                } else {
                    $stmt = mysqli_prepare($conn, "UPDATE users SET fname = ?, lname = ?, username = ?, gender = ?, birthday = ?, email = ?, password = ?, profile_pic = ? WHERE id = ?");
                    mysqli_stmt_bind_param($stmt, 'ssssssssi', $new_fname, $new_lname, $new_username, $new_gender, $new_birthday, $new_email, $hashed_password, $profile_pic_path, $user_id);
                }

                if (mysqli_stmt_execute($stmt)) {
                    // Update session variables
                    $_SESSION['fname'] = $new_fname;
                    $_SESSION['lname'] = $new_lname;
                    $_SESSION['profile_pic'] = $profile_pic_path;
                    $update_success = true;
                } else {
                    $update_error = 'Failed to update profile: ' . mysqli_error($conn);
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Fetch current user data for display
$stmt = mysqli_prepare($conn, "SELECT fname, lname, username, gender, birthday, email, profile_pic FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user_data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user_data) {
    die("User data not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Barrio</title>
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

        /* Profile Section */
        .profile-section {
            padding-top: 140px;
            padding-bottom: 80px;
            text-align: center;
        }
        .profile-content {
            width: 80%;
            margin: auto;
        }

        /* Glass Cards */
        .glass-card {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            color: #fff;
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

<section class="profile-section text-white">
    <div class="profile-content">
        <h1 class="mb-3">Your Profile</h1>
        <p class="lead mb-4">Manage your account information.</p>

        <?php if ($update_success): ?>
            <div class="alert alert-success">Profile updated successfully!</div>
        <?php elseif (!empty($update_error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($update_error); ?></div>
        <?php endif; ?>

        <div class="glass-card p-4">
            <!-- Profile Picture Display -->
            <div class="text-center mb-4">
                <?php
                $profile_pic_src = '../images/default.jpg'; // Default fallback
                if (!empty($user_data['profile_pic']) && file_exists(__DIR__ . '/' . $user_data['profile_pic'])) {
                    $profile_pic_src = $user_data['profile_pic'];
                }
                ?>
                <img src="<?= htmlspecialchars($profile_pic_src); ?>" alt="Profile Picture" class="profile-pic">
            </div>
   

            <form method="POST" action="profile.php" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="fname" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="fname" name="fname" value="<?= htmlspecialchars($user_data['fname']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="lname" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="lname" name="lname" value="<?= htmlspecialchars($user_data['lname']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($user_data['username']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="gender" class="form-label">Gender</label>
                        <select class="form-select" id="gender" name="gender" required>
                            <option value="male" <?= $user_data['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                            <option value="female" <?= $user_data['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                            <option value="other" <?= $user_data['gender'] === 'other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="birthday" class="form-label">Birthday</label>
                        <input type="date" class="form-control" id="birthday" name="birthday" value="<?= htmlspecialchars($user_data['birthday']); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user_data['email']); ?>" required>
                    </div>
                    <div class="col-12">
                        <label for="profile_pic" class="form-label">Profile Picture (JPG/PNG, max 2MB)</label>
                        <input type="file" class="form-control" id="profile_pic" name="profile_pic" accept="image/*">
                    </div>
                    <div class="col-12">
                        <label for="current_password" class="form-label">Current Password (required to change password)</label>
                        <input type="password" class="form-control" id="current_password" name="current_password">
                    </div>
                    <div class="col-md-6">
                        <label for="new_password" class="form-label">New Password (leave blank to keep current)</label>
                        <input type="password" class="form-control" id="new_password" name="new_password">
                    </div>
                    <div class="col-md-6">
                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                    </div>
                </div>
                <button type="submit" class="btn btn-login w-100 mt-4">Update Profile</button>
            </form>
        </div>
    </div>
</section>

<footer class="bg-dark text-white text-center py-3">
    <p>&copy; 2025 Barrio. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
