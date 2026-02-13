<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

include '../includes/db.php';

$user_id = $_SESSION['user_id'];
$fname = $_SESSION['fname'];
$lname = $_SESSION['lname'];
$role = $_SESSION['role'];

// Function to generate unique certificate code
function generateCertificateCode($length = 8) {
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $code = '';
    for ($i = 0; $i < $length; $i++) {
        $code .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $code;
}

// Handle form submission for new certificate request
if (isset($_POST['submit_request'])) {
    $name = $_POST['name'];
    $certificate_type = $_POST['certificate_type'];
    $purpose = $_POST['purpose'];
    $address = $_POST['address'];

    // Generate unique code
    do {
        $generated_code = generateCertificateCode(8);
        $stmt_check = $conn->prepare("SELECT id FROM certificates WHERE code = ?");
        $stmt_check->bind_param("s", $generated_code);
        $stmt_check->execute();
        $stmt_check->store_result();
    } while ($stmt_check->num_rows > 0);
    $stmt_check->close();

    // Insert into certificates table
    $stmt = $conn->prepare("INSERT INTO certificates (name, certificate_type, address, purpose, code) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $certificate_type, $address, $purpose, $generated_code);
    $stmt->execute();
    $stmt->close();

    $_SESSION['generated_code'] = $generated_code;
    header("Location: certificates.php");
    exit();
}

// Fetch resident certificates
$certificates_query = "SELECT * FROM certificates ORDER BY date_requested DESC";
$result = $conn->query($certificates_query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Certificates - Barrio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css"> 
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="dashboard.css">
<style>
    body {
        color: black;
    }
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container my-5 pt-5 mt-5">
    <h2 class="mb-4 text-white">My Certificates</h2>

    <!-- New Request Form -->
    <div class="card mb-4">
        <div class="card-header">Submit New Certificate Request</div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label for="name" class="form-label">Your Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" name="address" id="address" class="form-control" required>
                </div>


                <div class="mb-3">
                    <label for="certificate_type" class="form-label">Certificate Type</label>
                    <select name="certificate_type" id="certificate_type" class="form-select" required>
                        <option value="">Select type</option>
                        <option value="Clearance">Barangay Clearance</option>
                        <option value="Residency">Certificate of Residency</option>
                        <option value="Indigency">Certificate of Indigency</option>
                        <option value="Business Permit">Business Permit</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="purpose" class="form-label">Purpose / Reason</label>
                    <textarea name="purpose" id="purpose" class="form-control" rows="3" required></textarea>
                </div>

                <button type="submit" name="submit_request" class="btn btn-primary">Submit Request</button>
            </form>
        </div>
    </div>

    <!-- Display Existing Certificates -->
    <div class="card">
        <div class="card-header">My Submitted Certificates</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Certificate Type</th>
                        <th>Purpose</th>
                        <th>Code</th>
                        <th>Date Requested</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['certificate_type']) ?></td>
                                <td><?= htmlspecialchars($row['purpose']) ?></td>
                                <td><?= htmlspecialchars($row['code']) ?></td>
                                <td><?= date("F j, Y - g:i A", strtotime($row['date_requested'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center">No certificates found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// SweetAlert popup for generated code
if(isset($_SESSION['generated_code'])) {
    $code = $_SESSION['generated_code'];
    echo "<script>
        Swal.fire({
            title: 'Request Submitted!',
            html: 'Your certificate code is: <b>$code</b>',
            icon: 'success',
            confirmButtonText: 'OK'
        });
    </script>";
    unset($_SESSION['generated_code']);
}
?>
<!-- Add Bootstrap JS bundle so dropdowns and toggles work -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<?php
// include chatbot (put outside <script> tag). If this outputs JS, ensure it's valid.
include_once '../includes/chatbot.php';
?>
</body>
</html>
