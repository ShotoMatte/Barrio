<?php
session_start();

// Check if user is logged in and has 'official' role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'official') {
    header("Location: ../login/login.php");  // Redirect non-officials
    exit();
}

$fname = $_SESSION['fname'];
$lname = $_SESSION['lname'];

include '../includes/db.php';

// Fetch real analytics
$total_users_query = "SELECT COUNT(*) as total FROM users";
$total_users_result = $conn->query($total_users_query);
$total_users = $total_users_result->fetch_assoc()['total'];

$total_news_query = "SELECT COUNT(*) as total FROM news";
$total_news_result = $conn->query($total_news_query);
$total_news = $total_news_result->fetch_assoc()['total'];

$total_announcements_query = "SELECT COUNT(*) as total FROM announcements";
$total_announcements_result = $conn->query($total_announcements_query);
$total_announcements = $total_announcements_result->fetch_assoc()['total'];

$total_marketplace_query = "SELECT COUNT(*) as total FROM marketplace";
$total_marketplace_result = $conn->query($total_marketplace_query);
$total_marketplace = $total_marketplace_result->fetch_assoc()['total'];

$total_certificates_query = "SELECT COUNT(*) as total FROM certificates";
$total_certificates_result = $conn->query($total_certificates_query);
$total_certificates = $total_certificates_result->fetch_assoc()['total'];

$total_fundraisers_query = "SELECT COUNT(*) as total FROM fundraisers";
$total_fundraisers_result = $conn->query($total_fundraisers_query);
$total_fundraisers = $total_fundraisers_result->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Barrio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">  <!-- For icons -->
    <link rel="stylesheet" href="adminsssss.css">  <!-- Custom CSS -->

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <style>

        
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav id="sidebar" class="bg-dark text-white">
        <div class="sidebar-header p-3">
            <h4 class="mb-0">Admin Panel</h4>
            <small>Welcome, <?php echo htmlspecialchars($fname . ' ' . $lname); ?></small>
        </div>
        <ul class="nav flex-column p-2">
            <li class="nav-item">
                <a class="nav-link active" href="#dashboard" onclick="showSection('dashboard')">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#news" onclick="showSection('news')">
                    <i class="bi bi-newspaper"></i> News
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#questions" onclick="showSection('questions')">
                    <i class="bi bi-question-circle"></i> Questions
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#announcements" onclick="showSection('announcements')">
                    <i class="bi bi-megaphone"></i> Announcements
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#marketplace" onclick="showSection('marketplace')">
                    <i class="bi bi-shop"></i> Marketplace
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#certificates" onclick="showSection('certificates')">
                    <i class="bi bi-file-earmark-check"></i> Certificates
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="#fundraising" onclick="showSection('fundraising')">
                    <i class="bi bi-cash-coin"></i> Fundraising
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#users" onclick="showSection('users')">
                    <i class="bi bi-people"></i> Users
                </a>
            </li>
            <li class="nav-item mt-auto">
                <a class="nav-link text-danger" href="../logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div id="main-content" class="flex-grow-1">
        <!-- Top Navbar (for mobile toggle) -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
            <button class="btn btn-outline-secondary d-lg-none" type="button" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <span class="navbar-brand mb-0 h1 ms-3">Barangay Admin</span>
        </nav>

    <!-- Content Sections -->
        <div class="container-fluid p-4">
        <!-- Dashboard Section -->
            <div id="dashboard-section" class="content-section active">
                <h2>Dashboard Overview</h2>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="bi bi-people-fill fs-1 text-primary"></i>
                                <h5>Total Users</h5>
                                <p class="h3"><?php echo $total_users; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="bi bi-newspaper fs-1 text-success"></i>
                                <h5>News Posts</h5>
                                <p class="h3"><?php echo $total_news; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="bi bi-megaphone-fill fs-1 text-warning"></i>
                                <h5>Announcements</h5>
                                <p class="h3"><?php echo $total_announcements; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="bi bi-shop fs-1 text-info"></i>
                                <h5>Marketplace Listings</h5>
                                <p class="h3"><?php echo $total_marketplace; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="bi bi-file-earmark-check fs-1 text-secondary"></i>
                                <h5>Certificates</h5>
                                <p class="h3"><?php echo $total_certificates; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="bi bi-cash-coin fs-1 text-danger"></i>
                                <h5>Fundraising Projects</h5>
                                <p class="h3"><?php echo $total_fundraisers; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <!-- News Section -->
            <div id="news-section" class="content-section">
                <h2>Manage News</h2>
                <p>Here you can add, edit, or delete news articles.</p>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <input type="text" id="news-search" class="form-control me-3" style="max-width: 990px;" placeholder="Search news...">
                    
                    <button class="btn btn-primary" id="add-news-btn">
                        <i class="bi bi-plus-circle"></i> Add New News
                    </button>
                </div>

                <!-- News List Table -->
                <div id="news-list" class="mt-4">
                    <?php
                    include '../includes/db.php';

                    $sql = "SELECT id, title, publish_date, description, image_url FROM news ORDER BY publish_date DESC";
                    $stmt = $conn->prepare($sql);
                    if ($stmt) {
                        $stmt->execute();
                        $result = $stmt->get_result();
                        if ($result->num_rows > 0) {
                            echo '<table class="table table-striped table-hover">';
                            echo '<thead><tr><th>ID</th><th>Title</th><th>Publish Date</th><th>Description</th><th>Image</th><th>Actions</th></tr></thead>';
                            echo '<tbody>';
                            while ($row = $result->fetch_assoc()) {
                                $truncated_desc = strlen($row['description']) > 100 ? substr($row['description'], 0, 100) . '...' : $row['description'];
                                $image_html = $row['image_url'] ? '<img src="' . htmlspecialchars($row['image_url']) . '" alt="News Image" style="width: 100px; height: auto;">' : 'No Image';
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                                echo '<td>' . htmlspecialchars(date('F j, Y - g:i A', strtotime($row['publish_date']))) . '</td>';
                                echo '<td>' . htmlspecialchars($truncated_desc) . '</td>';
                                echo '<td>' . $image_html . '</td>';
                                echo '<td>';
                                echo '<button class="btn btn-sm btn-warning edit-btn" data-id="' . htmlspecialchars($row['id']) . '">Edit</button> ';
                                echo '<button class="btn btn-sm btn-danger delete-btn" data-id="' . htmlspecialchars($row['id']) . '">Delete</button>';
                                echo '</td>';
                                echo '</tr>';
                            }
                            echo '</tbody></table>';
                        } else {
                            echo '<p>No news added yet. Use the button above to add some.</p>';
                        }
                        $stmt->close();
                    } else {
                        error_log("Query failed: " . $conn->error);
                        echo '<p>Error loading news. Please try again later.</p>';
                    }
                    ?>
                </div>
            </div>

        <!-- Questions Section -->  
            <div id="questions-section" class="content-section">
                <h2>Manage Questions</h2>
                <p>Here you can view, answer, or delete community questions.</p>

                <!-- Toggle Buttons -->
                <div class="d-flex justify-content-start align-items-center mb-3">
                    <button class="btn btn-primary me-2" id="show-faq-btn">Show FAQ</button>
                    <button class="btn btn-success" id="show-community-btn">Show Community Questions</button>
                </div>

                <!-- FAQ List Table -->
                <div id="faq-list" class="mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <input type="text" id="faq-search" class="form-control me-3" style="max-width: 950px;" placeholder="Search questions...">
                        <button class="btn btn-primary" id="add-faq-btn">
                            <i class="bi bi-plus-circle"></i> Add New Question
                        </button>
                    </div>
                    <?php
                    include '../includes/db.php';
                    $sql = "SELECT id, question, answer, status, created_at FROM faq ORDER BY created_at DESC";
                    $stmt = $conn->prepare($sql);
                    if($stmt){
                        $stmt->execute();
                        $result = $stmt->get_result();
                        if($result->num_rows > 0){
                            echo '<table class="table table-striped table-hover">';
                            echo '<thead><tr><th>Question</th><th>Answer</th><th>Status</th><th>Created At</th><th>Actions</th></tr></thead><tbody>';
                            while($row = $result->fetch_assoc()){
                                $truncated_answer = strlen($row['answer'])>100 ? substr($row['answer'],0,100).'...' : $row['answer'];
                                echo '<tr>';
                                echo '<td>'.htmlspecialchars($row['question']).'</td>';
                                echo '<td>'.htmlspecialchars($truncated_answer).'</td>';
                                echo '<td>'.htmlspecialchars(ucfirst($row['status'])).'</td>';
                                echo '<td>'.htmlspecialchars(date('F j, Y - g:i A', strtotime($row['created_at']))).'</td>';
                                echo '<td>';
                                echo '<button class="btn btn-sm btn-warning edit-faq-btn" data-id="'.htmlspecialchars($row['id']).'">Edit</button> ';
                                echo '<button class="btn btn-sm btn-danger delete-faq-btn" data-id="'.htmlspecialchars($row['id']).'">Delete</button>';
                                echo '</td>';
                                echo '</tr>';
                            }
                            echo '</tbody></table>';
                        } else {
                            echo '<p>No questions added yet.</p>';
                        }
                        $stmt->close();
                    }
                    ?>
                </div>

                <!-- Community Questions Table -->
                <div id="community-questions-list" class="mt-4" style="display:none;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <input type="text" id="community-search" class="form-control me-3" style="max-width: 950px;" placeholder="Search community questions...">
                    </div>
                    <?php
                    $sql2 = "SELECT q.id, q.question, q.answer, u.fname, u.lname, q.status, q.created_at, q.answered_at
                            FROM lgu_questions q
                            JOIN users u ON q.user_id = u.id
                            ORDER BY q.created_at DESC";
                    $stmt2 = $conn->prepare($sql2);
                    if($stmt2){
                        $stmt2->execute();
                        $result2 = $stmt2->get_result();
                        if($result2->num_rows > 0){
                            echo '<table class="table table-striped table-hover" id="community-questions-table">';
                            echo '<thead><tr><th>Question</th><th>Asked By</th><th>Answer</th><th>Status</th><th>Created At</th><th>Answered At</th><th>Actions</th></tr></thead><tbody>';
                            while($row2 = $result2->fetch_assoc()){
                                $truncated_answer = strlen($row2['answer'])>100 ? substr($row2['answer'],0,100).'...' : $row2['answer'];
                                echo '<tr>';
                                echo '<td>'.htmlspecialchars($row2['question']).'</td>';
                                echo '<td style="color: #6c757d; font-style: italic;">'.htmlspecialchars($row2['fname'].' '.$row2['lname']).'</td>';
                                echo '<td>'.htmlspecialchars($truncated_answer).'</td>';
                                echo '<td>'.htmlspecialchars(ucfirst($row2['status'])).'</td>';
                                echo '<td>'.htmlspecialchars(date('F j, Y - g:i A', strtotime($row2['created_at']))).'</td>';
                                echo '<td>'.($row2['answered_at'] ? htmlspecialchars(date('F j, Y - g:i A', strtotime($row2['answered_at']))) : '-') .'</td>';
                                echo '<td>';
                                echo '<button class="btn btn-sm btn-warning edit-community-btn" data-id="'.htmlspecialchars($row2['id']).'">Edit</button> ';
                                echo '<button class="btn btn-sm btn-danger delete-community-btn" data-id="'.htmlspecialchars($row2['id']).'">Delete</button> ';
                                echo '<button class="btn btn-sm btn-success answer-question-btn" data-id="'.htmlspecialchars($row2['id']).'">Answer</button>';
                                echo '</td>';
                                echo '</tr>';
                            }
                            echo '</tbody></table>';
                        } else {
                            echo '<p>No community questions found.</p>';
                        }
                        $stmt2->close();
                    }
                    ?>
                </div>
            </div>
        
        <!-- Announcements Section -->
            <div id="announcements-section" class="content-section">
                <h2>Manage Announcements</h2>
                <p>Post and manage community announcements.</p>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <input type="text" id="announcements-search" class="form-control me-3" style="max-width: 950px;" placeholder="Search announcements...">
                    
                    <button class="btn btn-primary" id="add-announcement-btn">
                        <i class="bi bi-plus-circle"></i> Add Announcement
                    </button>
                </div>

                <div id="announcement-list" class="mt-4">
                <?php
                include '../includes/db.php';

                // Fetch announcements from DB
                $sql = "SELECT * FROM announcements ORDER BY publish_date DESC";
                $stmt = $conn->prepare($sql);

                if ($stmt) {
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        echo '<table class="table table-striped table-hover">';
                        echo '<thead><tr><th>TITLE</th><th>Date</th><th>WHO</th><th>Category</th><th>Actions</th></tr></thead>';
                        echo '<tbody>';

                        while ($row = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($row['what']) . '</td>';
                            echo '<td>' . htmlspecialchars(date("F j, Y", strtotime($row['when_date']))) . '</td>';
                            echo '<td>' . htmlspecialchars($row['who']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['category']) . '</td>';
                            echo '<td>
                                <button class="btn btn-sm btn-warning edit-announcement-btn" data-id="' . $row['id'] . '">Edit</button>
                                <button class="btn btn-sm btn-danger delete-announcement-btn" data-id="' . $row['id'] . '">Delete</button>
                                <button class="btn btn-sm btn-primary view-announcement-btn" data-id="' . $row['id'] . '">View</button>
                            </td>';
                            echo '</tr>';
                        }

                        echo '</tbody></table>';
                    } else {
                        echo '<p>No announcements yet. Add one using the button above.</p>';
                    }

                    $stmt->close();
                } else {
                    echo '<p>Error loading announcements.</p>';
                }
                ?>
                </div>
                
            </div>


        <!-- Marketplace Section -->
            <div id="marketplace-section" class="content-section">
            <h2>Manage Marketplace</h2>
            <p>Here you can oversee marketplace listings, edit items, or manage transactions.</p>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <input type="text" id="listing-search" class="form-control me-3" style="max-width: 990px;" placeholder="Search listing...">
            </div>
            <div id="marketplace-list" class="mt-4">
            <?php
            include '../includes/db.php';

            // Fetch marketplace listings
            $sql = "SELECT m.*, u.fname, u.lname 
                    FROM marketplace m
                    JOIN users u ON m.user_id = u.id 
                    ORDER BY m.created_at DESC";
            $stmt = $conn->prepare($sql);

            if ($stmt) {
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    echo '<table class="table table-striped table-hover">';
                    echo '<thead><tr>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Location</th>
                            <th>User</th>
                            <th>Actions</th>
                        </tr></thead>';
                    echo '<tbody>';

                    while ($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                        echo '<td>₱' . htmlspecialchars(number_format($row['price'], 2)) . '</td>';
                        echo '<td>' . htmlspecialchars($row['location']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['fname'] . ' ' . $row['lname']) . '</td>';
                        echo '<td>
                            <button class="btn btn-sm btn-warning edit-marketplace-btn" data-id="' . $row['id'] . '">Edit</button>
                            <button class="btn btn-sm btn-danger delete-marketplace-btn" data-id="' . $row['id'] . '">Delete</button>
                            <button class="btn btn-sm btn-primary view-marketplace-btn" data-id="' . $row['id'] . '">View</button>
                        </td>';
                        echo '</tr>';
                    }

                    echo '</tbody></table>';
                } else {
                    echo '<p>No marketplace listings yet. Use the button above to add some.</p>';
                }

                $stmt->close();
            } else {
                echo '<p>Error loading marketplace listings.</p>';
            }
            ?>
            </div>
            </div>



        <!-- Certificates Section -->
            <div id="certificates-section" class="content-section">
                <h2>Manage Certificates</h2>
                <p>Here you can view and manage certificate requests from residents.</p>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <input type="text" id="certificates-search" class="form-control me-3" style="max-width: 950px;" placeholder="Search certificates...">
                    <button class="btn btn-primary" id="enter-code-btn">
                        <i class="bi bi-search"></i> Enter Code
                    </button>

                </div>

                <div id="certificate-list" class="mt-4">
                    <?php
                    include '../includes/db.php';

                    $sql = "SELECT * FROM certificates ORDER BY date_requested DESC";
                    $stmt = $conn->prepare($sql);

                    if ($stmt) {
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            echo '<table class="table table-striped table-hover">';
                            echo '<thead><tr>
                                    <th>Name</th>
                                    <th>Certificate Type</th>
                                    <th>Address</th>
                                    <th>Purpose</th>
                                    <th>Code</th>
                                    <th>Date Requested</th>
                                    <th>Actions</th>
                                </tr></thead>';
                            echo '<tbody>';

                            while ($row = $result->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['certificate_type']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['address']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['purpose']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['code']) . '</td>';
                                echo '<td>' . date("F j, Y - g:i A", strtotime($row['date_requested'])) . '</td>';
                                echo '<td>
                                        <button class="btn btn-sm btn-danger delete-certificate-btn" data-id="' . $row['id'] . '">Delete</button>
                                        <button class="btn btn-sm btn-primary view-certificate-btn" data-id="' . $row['id'] . '">View</button>
                                    </td>';
                                echo '</tr>';
                            }

                            echo '</tbody></table>';
                        } else {
                            echo '<p>No certificates found.</p>';
                        }

                        $stmt->close();
                    } else {
                        echo '<p>Error loading certificates.</p>';
                    }
                    ?>
                </div>
            </div>
        <!-- Fundraising Section -->
            <div id="fundraising-section" class="content-section">
                <h2>Manage Fundraising Projects</h2>
                <p>Here you can add, edit, or delete fundraising projects.</p>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <input type="text" id="fundraising-search" class="form-control me-3" style="max-width: 990px;" placeholder="Search fundraising projects...">
                    
                    <button class="btn btn-primary" id="add-fundraising-btn">
                        <i class="bi bi-plus-circle"></i> Add New Project
                    </button>
                </div>

                <!-- Fundraising List Table -->
                <div id="fundraising-list" class="mt-4">
                    <?php
                    $sql = "SELECT f.id, f.title, f.description, f.image, f.status, f.created_at, u.fname, u.lname 
                            FROM fundraisers f
                            JOIN users u ON f.created_by = u.id
                            ORDER BY f.created_at DESC";
                    $stmt = $conn->prepare($sql);
                    if ($stmt) {
                        $stmt->execute();
                        $result = $stmt->get_result();
                        if ($result->num_rows > 0) {
                            echo '<table class="table table-striped table-hover">';
                            echo '<thead><tr><th>Title</th><th>Status</th><th>Created By</th><th>Created At</th><th>Image</th><th>Actions</th></tr></thead>';
                            echo '<tbody>';
                            while ($row = $result->fetch_assoc()) {
                                $image_html = $row['image'] ? '<img src="' . htmlspecialchars($row['image']) . '" alt="Fundraiser Image" style="width: 100px; height: auto;">' : 'No Image';
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                                echo '<td><span class="badge bg-' . ($row['status'] === 'active' ? 'success' : ($row['status'] === 'pending' ? 'warning' : 'secondary')) . '">' . htmlspecialchars(ucfirst($row['status'])) . '</span></td>';
                                echo '<td>' . htmlspecialchars($row['fname'] . ' ' . $row['lname']) . '</td>';
                                echo '<td>' . htmlspecialchars(date('F j, Y - g:i A', strtotime($row['created_at']))) . '</td>';
                                echo '<td>' . $image_html . '</td>';
                                echo '<td>';
                                echo '<button class="btn btn-sm btn-warning edit-fundraising-btn" data-id="' . htmlspecialchars($row['id']) . '">Edit</button> ';
                                echo '<button class="btn btn-sm btn-danger delete-fundraising-btn" data-id="' . htmlspecialchars($row['id']) . '">Delete</button>';
                                echo '</td>';
                                echo '</tr>';
                            }
                            echo '</tbody></table>';
                        } else {
                            echo '<p>No fundraising projects yet. Use the button above to add some.</p>';
                        }
                        $stmt->close();
                    } else {
                        error_log("Query failed: " . $conn->error);
                        echo '<p>Error loading fundraising projects. Please try again later.</p>';
                    }
                    ?>
                </div>
            </div>


        <!-- Users Section -->
            <div id="users-section" class="content-section">
                <h2>Manage Users</h2>
                <p>View and manage registered users.</p>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <input type="text" id="users-search" class="form-control me-3" style="max-width: 990px;" placeholder="Search users...">

                    <button class="btn btn-primary" id="add-user-btn">
                        <i class="bi bi-plus-circle"></i> Add User
                    </button>
                </div>

                <!-- Users List Table -->
                <div id="users-list" class="mt-4">
                    <?php
                    include '../includes/db.php';
                    $sql = "SELECT * FROM users ORDER BY id DESC";
                    $stmt = $conn->prepare($sql);
                    if ($stmt) {
                        $stmt->execute();
                        $result = $stmt->get_result();
                        if ($result->num_rows > 0) {
                            echo '<table class="table table-striped table-hover">';
                            echo '<thead><tr><th>Full Name</th><th>Username</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>';
                            echo '<tbody>';
                            while ($row = $result->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($row['fname'] . " " . $row['lname']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['username']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                                echo '<td>' . htmlspecialchars(ucfirst($row['role'])) . '</td>';
                                echo '<td>';
                                echo '<button class="btn btn-sm btn-warning edit-user-btn" data-id="' . htmlspecialchars($row['id']) . '">Edit</button> ';
                                echo '<button class="btn btn-sm btn-danger delete-user-btn" data-id="' . htmlspecialchars($row['id']) . '">Delete</button> ';
                                if ($row['status'] === 'banned') {
                                    echo '<button class="btn btn-sm btn-success unban-user-btn" data-id="' . htmlspecialchars($row['id']) . '">Unban</button>';
                                } else {
                                    echo '<button class="btn btn-sm btn-secondary ban-user-btn" data-id="' . htmlspecialchars($row['id']) . '">Ban</button>';
                                }
                                echo '</td>';
                                echo '</tr>';
                            }
                            echo '</tbody></table>';
                        } else {
                            echo '<p>No users found.</p>';
                        }
                        $stmt->close();
                    } else {
                        error_log("Query failed: " . $conn->error);
                        echo '<p>Error loading users. Please try again later.</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showSection(sectionId) {
            // Hide all sections
            const sections = document.querySelectorAll('.content-section');
            sections.forEach(section => section.classList.remove('active'));

            // Show selected section
            document.getElementById(sectionId + '-section').classList.add('active');

            // Update active nav link
            const navLinks = document.querySelectorAll('#sidebar .nav-link');
            navLinks.forEach(link => link.classList.remove('active'));
            event.target.classList.add('active');
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }

    //news features
        // Handle Add News Button Click
        document.getElementById('add-news-btn').addEventListener('click', function () {
            Swal.fire({
                title: 'Add News',
                html: `
                    <form id="add-news-form" enctype="multipart/form-data">
                        <div class="mb-3 text-start">
                            <label for="add-title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="add-title" name="title" required maxlength="255">
                        </div>
                        <div class="mb-3 text-start">
                            <label for="add-description" class="form-label">Description</label>
                            <textarea class="form-control" id="add-description" name="description" rows="5" required></textarea>
                        </div>
                        <div class="mb-3 text-start">
                            <label for="add-image" class="form-label">Image (optional)</label>
                            <input type="file" class="form-control" id="add-image" name="image" accept="image/*">
                            <small class="form-text text-muted">Max size: 5MB. Allowed: JPG, PNG, GIF.</small>
                        </div>
                    </form>
                `,
                showCancelButton: true,
                confirmButtonText: 'Add News',
                cancelButtonText: 'Cancel',
                focusConfirm: false,
                preConfirm: () => {
                    const form = document.getElementById('add-news-form');
                    const formData = new FormData(form);

                    if (!formData.get('title').trim() || !formData.get('description').trim()) {
                        Swal.showValidationMessage('Title and Description are required');
                        return false;
                    }

                    return fetch('add_news.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (!result.success) {
                            throw new Error(result.message || 'Failed to add news');
                        }
                        return result;
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error}`);
                    });
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Success!', 'News added successfully.', 'success')
                    .then(() => location.reload());
                }
            });
        });

        // Handle Edit Button Click
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.edit-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const newsId = this.getAttribute('data-id');
                    
                    // Fetch news data via AJAX
                    fetch('get_news.php?id=' + encodeURIComponent(newsId))
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Show SweetAlert modal with pre-filled form
                                Swal.fire({
                                    title: 'Edit News',
                                    html: `
                                        <form id="edit-news-form" enctype="multipart/form-data">
                                            <input type="hidden" name="id" value="${data.news.id}">
                                            <div class="mb-3">
                                                <label for="edit-title" class="form-label">Title</label>
                                                <input type="text" class="form-control" id="edit-title" name="title" value="${data.news.title}" required maxlength="255">
                                            </div>
                                            <div class="mb-3">
                                                <label for="edit-description" class="form-label">Description</label>
                                                <textarea class="form-control" id="edit-description" name="description" rows="5" required>${data.news.description}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label for="edit-image" class="form-label">Image (optional - leave blank to keep current)</label>
                                                <input type="file" class="form-control" id="edit-image" name="image" accept="image/*">
                                                <small class="form-text text-muted">Max size: 5MB. Allowed: JPG, PNG, GIF.</small>
                                                ${data.news.image_url ? `<img src="${data.news.image_url}" alt="Current Image" style="max-width: 100px; margin-top: 10px;">` : ''}
                                            </div>
                                        </form>
                                    `,
                                    showCancelButton: true,
                                    confirmButtonText: 'Update',
                                    cancelButtonText: 'Cancel',
                                    focusConfirm: false,
                                    preConfirm: () => {
                                        const form = document.getElementById('edit-news-form');
                                        const formData = new FormData(form);
                                        
                                        // Basic client-side validation
                                        if (!formData.get('title').trim() || !formData.get('description').trim()) {
                                            Swal.showValidationMessage('Title and Description are required');
                                            return false;
                                        }
                                        
                                        // Submit via AJAX
                                        return fetch('update_news.php', {
                                            method: 'POST',
                                            body: formData
                                        })
                                        .then(response => response.json())
                                        .then(result => {
                                            if (!result.success) {
                                                throw new Error(result.message || 'Update failed');
                                            }
                                            return result;
                                        })
                                        .catch(error => {
                                            Swal.showValidationMessage(`Request failed: ${error}`);
                                        });
                                    }
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        Swal.fire('Updated!', 'News has been updated successfully.', 'success').then(() => {
                                            location.reload(); // Refresh page to show changes
                                        });
                                    }
                                });
                            } else {
                                Swal.fire('Error', data.message || 'Failed to load news data.', 'error');
                            }
                        })
                        .catch(error => {
                            Swal.fire('Error', 'Failed to fetch news data.', 'error');
                            console.error(error);
                        });
                });
            });
        });

        // Handle Delete Button Click
        document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                const newsId = this.getAttribute('data-id');
                
                // Show SweetAlert confirmation
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You won\'t be able to revert this! The news and its image will be permanently deleted.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Proceed with AJAX deletion
                        fetch('delete_news.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: 'id=' + encodeURIComponent(newsId)
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Deleted!', 'The news has been deleted.', 'success').then(() => {
                                    location.reload(); // Refresh page to update table
                                });
                            } else {
                                Swal.fire('Error', data.message || 'Deletion failed.', 'error');
                            }
                        })
                        .catch(error => {
                            Swal.fire('Error', 'Failed to delete news.', 'error');
                            console.error(error);
                        });
                    }
                });
            });
        });
        });

        // Live Search for News Table
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('news-search');
            const tableRows = document.querySelectorAll('#news-list table tbody tr');

            searchInput.addEventListener('keyup', function () {
                const searchValue = searchInput.value.toLowerCase();

                tableRows.forEach(row => {
                    const rowText = row.textContent.toLowerCase();
                    row.style.display = rowText.includes(searchValue) ? '' : 'none';
                });
            });
        });
    //end of news features
    
    //announcement features
        // Handle Add Announcement Button Click
        document.getElementById('add-announcement-btn').addEventListener('click', function () {
            Swal.fire({
                title: 'Add Announcement',
                width: '700px',
                html: `
                    <form id="add-announcement-form" enctype="multipart/form-data">
                        <div class="row text-start">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">What</label>
                                <input type="text" class="form-control" name="what" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-control" name="category" id="announcement-category" required>
                                    <option value="">Select Category</option>
                                    <option value="Government & Administration">Government & Administration</option>
                                    <option value="Health & Safety">Health & Safety</option>
                                    <option value="Community Programs">Community Programs</option>
                                    <option value="Public Services">Public Services</option>
                                    <option value="Events">Events</option>
                                    <option value="Alerts & Warnings">Alerts & Warnings</option>
                                    <option value="Miscellaneous">Miscellaneous</option>
                                    <option value="Custom">Custom</option>
                                </select>
                                <input type="text" class="form-control mt-2" name="custom_category" id="custom-category-input" placeholder="Enter custom category" style="display:none;">
                            </div>
                        </div>

                        <div class="row text-start">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">When (Date)</label>
                                <input type="date" class="form-control" name="when_date" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">When (Time)</label>
                                <input type="time" class="form-control" name="when_time" required>
                            </div>
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label">Where</label>
                            <input type="text" class="form-control" name="where_place" required>
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label">Who</label>
                            <input type="text" class="form-control" name="who" required>
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label">Why (Optional)</label>
                            <textarea class="form-control" name="why"></textarea>
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label">Notes (Optional)</label>
                            <textarea class="form-control" name="notes"></textarea>
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label">Valid Until</label>
                            <input type="date" class="form-control" name="valid_until">
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label">Image (Optional)</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label">PDF File (Optional)</label>
                            <input type="file" class="form-control" name="pdf_file" accept="application/pdf">
                        </div>

                        <!-- CHANGED: keep only the checkbox; removed Request Permission button & status text -->
                        <div class="mb-3 text-start">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="notify-users-checkbox" name="notify" value="1">
                                <label class="form-check-label" for="notify-users-checkbox">Notify users</label>
                            </div>
                        </div>
                    </form>
                `,
                showCancelButton: true,
                confirmButtonText: 'Add Announcement',
                cancelButtonText: 'Cancel',
                didOpen: () => {
                    const categorySelect = document.getElementById('announcement-category');
                    const customInput = document.getElementById('custom-category-input');

                    categorySelect.addEventListener('change', () => {
                        if (categorySelect.value === 'Custom') {
                            customInput.style.display = 'block';
                            customInput.required = true;
                        } else {
                            customInput.style.display = 'none';
                            customInput.required = false;
                            customInput.value = '';
                        }
                    });

                    // REMOVED: admin-side immediate Notification.requestPermission() logic.
                    // When admin submits with the checkbox, residents will be prompted from their dashboard.
                },
                preConfirm: () => {
                    const form = document.getElementById('add-announcement-form');
                    const formData = new FormData(form);

                    // If custom category is selected, override category value
                    if (formData.get('category') === 'Custom') {
                        const customValue = formData.get('custom_category').trim();
                        if (!customValue) {
                            Swal.showValidationMessage("Custom category is required");
                            return false;
                        }
                        formData.set('category', customValue);
                    }

                    if (!formData.get('what') || !formData.get('what').toString().trim()) {
                        Swal.showValidationMessage("Missing required fields");
                        return false;
                    }

                    return fetch('add_announcement.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) throw new Error(data.message || "Insert failed");
                        return data;
                    })
                    .catch(err => {
                        Swal.showValidationMessage(`Error: ${err}`);
                    });
                }
            }).then(result => {
                if (result.isConfirmed) {
                    Swal.fire("Success!", "Announcement added successfully", "success")
                    .then(() => location.reload());
                }
            });
        });

        // Handle Edit Announcement Button Click
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.edit-announcement-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const announcementId = this.getAttribute('data-id');

                    fetch('get_announcement.php?id=' + encodeURIComponent(announcementId))
                        .then(response => response.json())
                        .then(data => {
                            if (!data.success) {
                                Swal.fire('Error', data.message || 'Failed to load announcement data.', 'error');
                                return;
                            }

                            const a = data.announcement;

                            Swal.fire({
                                title: 'Edit Announcement',
                                width: '700px',
                                html: `
                                    <form id="edit-announcement-form" enctype="multipart/form-data">
                                        <input type="hidden" name="id" value="${a.id}">
                                        
                                        <div class="row text-start">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">What</label>
                                                <input type="text" class="form-control" name="what" value="${a.what}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Category</label>
                                                <select class="form-control" name="category" id="edit-category" required>
                                                    <option value="">Select Category</option>
                                                    <option value="Government & Administration" ${a.category === 'Government & Administration' ? 'selected' : ''}>Government & Administration</option>
                                                    <option value="Health & Safety" ${a.category === 'Health & Safety' ? 'selected' : ''}>Health & Safety</option>
                                                    <option value="Community Programs" ${a.category === 'Community Programs' ? 'selected' : ''}>Community Programs</option>
                                                    <option value="Public Services" ${a.category === 'Public Services' ? 'selected' : ''}>Public Services</option>
                                                    <option value="Events" ${a.category === 'Events' ? 'selected' : ''}>Events</option>
                                                    <option value="Alerts & Warnings" ${a.category === 'Alerts & Warnings' ? 'selected' : ''}>Alerts & Warnings</option>
                                                    <option value="Miscellaneous" ${a.category === 'Miscellaneous' ? 'selected' : ''}>Miscellaneous</option>
                                                    <option value="Custom" ${['Government & Administration','Health & Safety','Community Programs','Public Services','Events','Alerts & Warnings','Miscellaneous'].includes(a.category) ? '' : 'selected'}>Custom</option>
                                                </select>
                                                <input type="text" class="form-control mt-2" name="custom_category" id="edit-custom-category" placeholder="Enter custom category" style="display:none;" value="${['Government & Administration','Health & Safety','Community Programs','Public Services','Events','Alerts & Warnings','Miscellaneous'].includes(a.category) ? '' : a.category}">
                                            </div>
                                        </div>

                                        <div class="row text-start">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">When (Date)</label>
                                                <input type="date" class="form-control" name="when_date" value="${a.when_date}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">When (Time)</label>
                                                <input type="time" class="form-control" name="when_time" value="${a.when_time}" required>
                                            </div>
                                        </div>

                                        <div class="mb-3 text-start">
                                            <label class="form-label">Where</label>
                                            <input type="text" class="form-control" name="where_place" value="${a.where_place}" required>
                                        </div>

                                        <div class="mb-3 text-start">
                                            <label class="form-label">Who</label>
                                            <input type="text" class="form-control" name="who" value="${a.who}" required>
                                        </div>

                                        <div class="mb-3 text-start">
                                            <label class="form-label">Why (Optional)</label>
                                            <textarea class="form-control" name="why">${a.why || ''}</textarea>
                                        </div>

                                        <div class="mb-3 text-start">
                                            <label class="form-label">Notes (Optional)</label>
                                            <textarea class="form-control" name="notes">${a.notes || ''}</textarea>
                                        </div>

                                        <div class="mb-3 text-start">
                                            <label class="form-label">Valid Until</label>
                                            <input type="date" class="form-control" name="valid_until" value="${a.valid_until || ''}">
                                        </div>

                                        <!-- Image with Remove Option -->
                                        <div class="mb-3 text-start">
                                            <label class="form-label">Image (Optional)</label>
                                            <input type="file" class="form-control" name="image" accept="image/*">
                                            ${a.image_url ? `
                                                <div class="mt-2">
                                                    <img src="${a.image_url}" style="width:100px;margin-top:10px;" alt="Current Image">
                                                    <div class="form-check mt-1">
                                                        <input class="form-check-input" type="checkbox" name="remove_image" id="removeImageCheckbox">
                                                        <label class="form-check-label" for="removeImageCheckbox">Remove current image</label>
                                                    </div>
                                                </div>` : ''}
                                        </div>

                                        <!-- PDF with Remove Option -->
                                        <div class="mb-3 text-start">
                                            <label class="form-label">PDF File (Optional)</label>
                                            <input type="file" class="form-control" name="pdf_file" accept="application/pdf">
                                            ${a.pdf_file ? `
                                                <div class="mt-1">
                                                    <a href="${a.pdf_file}" target="_blank">View existing PDF</a>
                                                    <div class="form-check mt-1">
                                                        <input class="form-check-input" type="checkbox" name="remove_pdf" id="removePdfCheckbox">
                                                        <label class="form-check-label" for="removePdfCheckbox">Remove current PDF</label>
                                                    </div>
                                                </div>` : ''}
                                        </div>
                                    </form>
                                `,
                                didOpen: () => {
                                    const categorySelect = document.getElementById('edit-category');
                                    const customInput = document.getElementById('edit-custom-category');

                                    // Show custom input if needed
                                    if (categorySelect.value === 'Custom') {
                                        customInput.style.display = 'block';
                                        customInput.required = true;
                                    }

                                    categorySelect.addEventListener('change', () => {
                                        if (categorySelect.value === 'Custom') {
                                            customInput.style.display = 'block';
                                            customInput.required = true;
                                        } else {
                                            customInput.style.display = 'none';
                                            customInput.required = false;
                                            customInput.value = '';
                                        }
                                    });
                                },
                                showCancelButton: true,
                                confirmButtonText: 'Update',
                                cancelButtonText: 'Cancel',
                                focusConfirm: false,
                                preConfirm: () => {
                                    const form = document.getElementById('edit-announcement-form');
                                    const formData = new FormData(form);

                                    // Override category if custom
                                    if (formData.get('category') === 'Custom') {
                                        const customValue = formData.get('custom_category').trim();
                                        if (!customValue) {
                                            Swal.showValidationMessage("Custom category is required");
                                            return false;
                                        }
                                        formData.set('category', customValue);
                                    }

                                    if (!formData.get('what').trim()) {
                                        Swal.showValidationMessage("Required fields are missing");
                                        return false;
                                    }

                                    return fetch('update_announcement.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(res => res.json())
                                    .then(result => {
                                        if (!result.success) throw new Error(result.message || 'Update failed');
                                        return result;
                                    })
                                    .catch(err => Swal.showValidationMessage(`Error: ${err}`));
                                }
                            }).then(result => {
                                if (result.isConfirmed) {
                                    Swal.fire('Updated!', 'Announcement updated successfully.', 'success')
                                        .then(() => location.reload());
                                }
                            });
                        })
                        .catch(err => {
                            Swal.fire('Error', 'Something went wrong!', 'error');
                            console.error(err);
                        });
                });
            });
        });

        // Handle Delete Announcement Button
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.delete-announcement-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const announcementId = this.getAttribute('data-id');

                    Swal.fire({
                        title: 'Delete Announcement?',
                        text: "This announcement will be permanently deleted!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            
                            fetch('delete_announcement.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                body: 'id=' + encodeURIComponent(announcementId)
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (!data.success) {
                                    Swal.fire('Error', data.message || 'Deletion failed.', 'error');
                                    return;
                                }

                                Swal.fire('Deleted!', 'The announcement has been deleted.', 'success')
                                .then(() => location.reload());
                            })
                            .catch(err => {
                                Swal.fire('Error', 'Failed to delete announcement.', 'error');
                                console.error(err);
                            });
                        }
                    });
                });
            });
        });

        // Handle View Announcement Button Click
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.view-announcement-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const announcementId = this.getAttribute('data-id');

                    // Fetch the announcement data via AJAX
                    fetch('get_announcement.php?id=' + encodeURIComponent(announcementId))
                        .then(response => response.json())
                        .then(data => {
                            if (!data.success) {
                                Swal.fire('Error', data.message || 'Failed to load announcement data.', 'error');
                                return;
                            }

                            const a = data.announcement;

                            // Format the date and time
                            let formattedWhen = '';
                            if (a.when_date && a.when_time) {
                                const dateObj = new Date(`${a.when_date}T${a.when_time}`);
                                const optionsDate = { year: 'numeric', month: 'long', day: 'numeric' };
                                const formattedDate = dateObj.toLocaleDateString('en-US', optionsDate);
                                const formattedTime = dateObj.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
                                formattedWhen = `${formattedDate} - ${formattedTime}`;
                            }

                            let htmlContent = `
                                <div style="text-align: left; line-height: 1.5;">
                                    <p><strong>What:</strong> ${a.what}</p><hr>
                                    <p><strong>Category:</strong> ${a.category}</p><hr>
                                    <p><strong>When:</strong> ${formattedWhen}</p><hr>
                                    <p><strong>Where:</strong> ${a.where_place}</p><hr>
                                    <p><strong>Who:</strong> ${a.who}</p><hr>
                                    ${a.why ? `<p><strong>Why:</strong> ${a.why}</p><hr>` : ''}
                                    ${a.notes ? `<p><strong>Notes:</strong> ${a.notes}</p><hr>` : ''}
                                    ${a.valid_until ? `<p><strong>Valid Until:</strong> ${a.valid_until}</p><hr>` : ''}
                                    ${a.image_url ? `<p><strong>Image:</strong><br><img src="${a.image_url}" style="width:100%;max-width:400px;margin-top:5px;" alt="Announcement Image"></p><hr>` : ''}
                                    ${a.pdf_file ? `<p><strong>PDF:</strong> <a href="${a.pdf_file}" target="_blank">View PDF</a></p>` : ''}
                                </div>
                            `;

                            // Show modal using SweetAlert2
                            Swal.fire({
                                title: 'Announcement Details',
                                html: htmlContent,
                                width: '700px',
                                confirmButtonText: 'Close'
                            });

                        })
                        .catch(err => {
                            Swal.fire('Error', 'Something went wrong!', 'error');
                            console.error(err);
                        });
                });
            });
        });

        // Live search for announcements
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('announcements-search');
            const tableRows = document.querySelectorAll('#announcement-list table tbody tr');

            searchInput.addEventListener('keyup', function () {
                const query = searchInput.value.toLowerCase();

                tableRows.forEach(row => {
                    const rowText = row.innerText.toLowerCase();
                    row.style.display = rowText.includes(query) ? '' : 'none';
                });
            });
        });

    //end of announcement features

    //marketplace features
        // Handle Edit Listing Button
        document.addEventListener('DOMContentLoaded', function () {
            function escapeHtml(unsafe) {
                if (unsafe === null || unsafe === undefined) return '';
                return String(unsafe).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;").replace(/'/g, "&#039;");
            }

            // helper: create thumbnail wrapper element HTML (existing or new)
            function thumbHtml({id=null, src, filename=null, existing=true, tempIndex=null}) {
                if (existing && id) {
                    return `
                        <div class="edit-image-wrapper" draggable="true" data-id="${id}">
                            <button type="button" class="remove-image-btn" data-remove="${id}">×</button>
                            <img src="${src}" alt="${filename || ''}">
                        </div>
                    `;
                } else {
                    return `
                        <div class="edit-image-wrapper" draggable="true" data-temp="${tempIndex}">
                            <button type="button" class="remove-image-btn" data-temp-remove="${tempIndex}">×</button>
                            <img src="${src}" alt="${filename || ''}">
                        </div>
                    `;
                }
            }

            // DataTransfer helper to manage file input files
            function dataTransferFromFileInput(fileInput) {
                const dt = new DataTransfer();
                const files = fileInput.files;
                for (let i = 0; i < files.length; i++) dt.items.add(files[i]);
                return dt;
            }

            // Drag helpers
            function getDragAfterElement(container, x) {
                const draggableElements = [...container.querySelectorAll('.edit-image-wrapper:not(.dragging)')];
                return draggableElements.reduce((closest, child) => {
                    const box = child.getBoundingClientRect();
                    const offset = x - box.left - box.width / 2;
                    if (offset < 0 && offset > closest.offset) {
                        return { offset: offset, element: child };
                    } else {
                        return closest;
                    }
                }, { offset: Number.NEGATIVE_INFINITY }).element;
            }

            // bind edit buttons
            document.querySelectorAll('.edit-marketplace-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id || this.getAttribute('data-id');
                    if (!id) return;

                    fetch('get_marketplace.php?id=' + encodeURIComponent(id))
                        .then(r => r.json())
                        .then(data => {
                            if (!data.success) {
                                Swal.fire('Error', data.message || 'Could not load listing', 'error');
                                return;
                            }

                            const listing = data.listing;
                            const images = data.images || [];

                            const html = `
                                <form id="edit-marketplace-form" enctype="multipart/form-data" class="text-start">
                                    <input type="hidden" name="id" value="${listing.id}">
                                    <div class="mb-2 form-group">
                                        <label class="form-label">Title</label>
                                        <input name="title" class="form-control" required maxlength="255" value="${escapeHtml(listing.title)}">
                                    </div>

                                    <div class="mb-2 form-group">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" class="form-control" rows="3" required>${escapeHtml(listing.description || '')}</textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4 mb-2 form-group">
                                            <label class="form-label">Price</label>
                                            <input name="price" type="number" class="form-control" step="0.01" required value="${listing.price !== null ? listing.price : ''}">
                                        </div>
                                        <div class="col-md-4 mb-2 form-group">
                                            <label class="form-label">Category</label>
                                            <input name="category" class="form-control" maxlength="100" value="${escapeHtml(listing.category || '')}">
                                        </div>
                                        <div class="col-md-4 mb-2 form-group">
                                            <label class="form-label">Condition</label>
                                            <select name="condition" class="form-control" required>
                                                <option value="New" ${listing.condition === 'New' ? 'selected' : ''}>New</option>
                                                <option value="Used - Like New" ${listing.condition === 'Used - Like New' ? 'selected' : ''}>Used - Like New</option>
                                                <option value="Used - Good" ${listing.condition === 'Used - Good' ? 'selected' : ''}>Used - Good</option>
                                                <option value="Used - Fair" ${listing.condition === 'Used - Fair' ? 'selected' : ''}>Used - Fair</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-2 form-group">
                                        <label class="form-label">Location</label>
                                        <input name="location" class="form-control" maxlength="255" value="${escapeHtml(listing.location || '')}">
                                    </div>

                                    <div class="mb-2 form-group">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-control" required>
                                            <option value="available" ${listing.status === 'available' ? 'selected' : ''}>Available</option>
                                            <option value="sold" ${listing.status === 'sold' ? 'selected' : ''}>Sold</option>
                                            <option value="removed" ${listing.status === 'removed' ? 'selected' : ''}>Removed</option>
                                            <option value="under_review" ${listing.status === 'under_review' ? 'selected' : ''}>Under Review</option>
                                        </select>
                                    </div>

                                    <div class="mb-3 form-group">
                                        <label class="form-label">Images (drag to reorder)</label>
                                        <div id="mp-image-scroll" class="mp-image-scroll" tabindex="0" style="outline:none;"></div>

                                        <div class="mt-2">
                                            <label class="form-label">Add new images (will be appended in the order you choose)</label>
                                            <input id="mp-new-images" name="new_images[]" type="file" class="form-control" multiple accept="image/*">
                                            <small class="form-text text-muted">Max 5MB per image. Allowed: JPG, PNG, GIF.</small>
                                        </div>
                                    </div>
                                </form>
                            `;

                            Swal.fire({
                                title: 'Edit Marketplace Listing',
                                html: html,
                                width: 900,
                                showCancelButton: true,
                                confirmButtonText: 'Update',
                                willOpen: () => {
                                    const popup = Swal.getPopup();
                                    const scroll = popup.querySelector('#mp-image-scroll');
                                    const newFilesInput = popup.querySelector('#mp-new-images');

                                    // DataTransfer for new files so we can remove selected files
                                    let newDT = new DataTransfer();

                                    // Render existing images
                                    images.forEach(img => {
                                        scroll.insertAdjacentHTML('beforeend', thumbHtml({id: img.id, src: img.image_path, filename: img.filename, existing: true}));
                                    });

                                    // handle new files selected (preview)
                                    newFilesInput.addEventListener('change', function (ev) {
                                        // FIXED: Replace files instead of appending to prevent duplicates
                                        newDT = new DataTransfer();
                                        for (let i = 0; i < newFilesInput.files.length; i++) {
                                            newDT.items.add(newFilesInput.files[i]);
                                        }
                                        newFilesInput.files = newDT.files;

                                        // remove all existing temp previews
                                        Array.from(scroll.querySelectorAll('.edit-image-wrapper[data-temp]')).forEach(el => el.remove());

                                        // create previews for new files in order
                                        for (let i = 0; i < newFilesInput.files.length; i++) {
                                            const f = newFilesInput.files[i];
                                            const reader = new FileReader();
                                            reader.onload = function(e) {
                                                scroll.insertAdjacentHTML('beforeend', thumbHtml({id:null, src: e.target.result, filename: f.name, existing: false, tempIndex: i}));
                                            };
                                            reader.readAsDataURL(f);
                                        }
                                    });

                                    // delegate remove click
                                    scroll.addEventListener('click', function (ev) {
                                        const btn = ev.target.closest('.remove-image-btn');
                                        if (!btn) return;
                                        const wrapper = btn.closest('.edit-image-wrapper');

                                        // existing image removal: mark removed visually and add to removed list (we'll collect later)
                                        if (wrapper.dataset.id) {
                                            // mark as removed
                                            wrapper.classList.add('removed');
                                            wrapper.style.opacity = '0.45';
                                            wrapper.style.pointerEvents = 'none';
                                            wrapper.querySelector('.remove-image-btn').style.display = 'none';
                                            // keep element so ordering still works visually but flagged for removal
                                            wrapper.dataset.toRemove = '1';
                                        } else if (wrapper.dataset.temp) {
                                            // new image removal: remove from DataTransfer by index
                                            const tempIndex = parseInt(wrapper.dataset.temp, 10);
                                            // rebuild DataTransfer excluding that index
                                            const current = Array.from(newDT.files);
                                            const dt2 = new DataTransfer();
                                            for (let i = 0; i < current.length; i++) {
                                                if (i === tempIndex) continue;
                                                dt2.items.add(current[i]);
                                            }
                                            newDT = dt2;
                                            newFilesInput.files = newDT.files;
                                            // remove element
                                            wrapper.remove();
                                            // reindex remaining temp previews
                                            const rem = Array.from(scroll.querySelectorAll('.edit-image-wrapper[data-temp]'));
                                            rem.forEach((el, idx) => el.dataset.temp = idx);
                                        }
                                    });

                                    // drag & drop handlers
                                    let dragEl = null;
                                    scroll.addEventListener('dragstart', function(e) {
                                        const t = e.target.closest('.edit-image-wrapper');
                                        if (!t) return;
                                        dragEl = t;
                                        e.dataTransfer.effectAllowed = 'move';
                                        try { e.dataTransfer.setData('text/plain', 'drag'); } catch (er) {}
                                        t.classList.add('dragging');
                                    });

                                    scroll.addEventListener('dragover', function(e) {
                                        e.preventDefault();
                                        const afterEl = getDragAfterElement(scroll, e.clientX);
                                        const dragging = scroll.querySelector('.dragging');
                                        if (!dragging) return;
                                        if (afterEl == null) {
                                            scroll.appendChild(dragging);
                                        } else {
                                            scroll.insertBefore(dragging, afterEl);
                                        }
                                    });

                                    scroll.addEventListener('drop', function(e) {
                                        e.preventDefault();
                                        const dragging = scroll.querySelector('.dragging');
                                        if (dragging) dragging.classList.remove('dragging');
                                        dragEl = null;
                                    });

                                    scroll.addEventListener('dragend', function(e) {
                                        const dragging = scroll.querySelector('.dragging');
                                        if (dragging) dragging.classList.remove('dragging');
                                    });
                                }, // willOpen

                                preConfirm: () => {
                                    const popup = Swal.getPopup();
                                    const form = popup.querySelector('#edit-marketplace-form');
                                    const fd = new FormData(form);

                                    // collect removed existing images
                                    const removedEls = popup.querySelectorAll('.edit-image-wrapper[data-id][data-to-remove="1"]');
                                    removedEls.forEach(el => fd.append('removed_images[]', el.dataset.id));

                                    // collect image order for existing images (only those not removed)
                                    const orderEls = popup.querySelectorAll('#mp-image-scroll .edit-image-wrapper');
                                    orderEls.forEach(el => {
                                        if (el.dataset.id && el.dataset.toRemove !== '1') {
                                            fd.append('image_order[]', el.dataset.id);
                                        }
                                    });

                                    // NOTE: The file input (name="new_images[]") is part of the form, so
                                    // FormData(form) already contains those files. Do NOT append them again
                                    // here — appending again caused duplicate uploads.

                                    // basic validation
                                    if (!fd.get('title') || fd.get('title').toString().trim() === '') {
                                        Swal.showValidationMessage('Title is required');
                                        return false;
                                    }

                                    return fetch('update_marketplace.php', {
                                        method: 'POST',
                                        body: fd
                                    })
                                    .then(r => r.json())
                                    .then(res => {
                                        if (!res.success) throw new Error(res.message || 'Update failed');
                                        return res;
                                    })
                                    .catch(err => {
                                        Swal.showValidationMessage('Request failed: ' + err);
                                    });
                                }
                            }).then(result => {
                                if (result.isConfirmed) {
                                    Swal.fire('Updated!', 'Listing updated successfully.', 'success').then(() => {
                                        location.reload();
                                    });
                                }
                            });

                        })
                        .catch(err => {
                            console.error(err);
                            Swal.fire('Error', 'Unable to load listing', 'error');
                        });
                });
            });
        });
        
        // Handle Delete Listing Button
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.delete-marketplace-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const marketplaceId = this.getAttribute('data-id');

                    Swal.fire({
                        title: 'Delete Listing?',
                        text: "This listing and its images will be permanently removed.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {

                            fetch('delete_marketplace.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                },
                                body: 'id=' + encodeURIComponent(marketplaceId)
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    Swal.fire(
                                        'Deleted!',
                                        'Marketplace listing has been removed.',
                                        'success'
                                    ).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire(
                                        'Error',
                                        data.message || 'Failed to delete listing.',
                                        'error'
                                    );
                                }
                            })
                            .catch(error => {
                                Swal.fire('Error', 'Request failed.', 'error');
                                console.error(error);
                            });
                        }
                    });
                });
            });
        });

        // Handle View Listing Button
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.view-marketplace-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const listingId = this.getAttribute('data-id');

                    fetch('get_marketplace.php?id=' + encodeURIComponent(listingId))
                        .then(response => response.json())
                        .then(data => {
                            if (!data.success) {
                                Swal.fire('Error', data.message || 'Failed to load listing details.', 'error');
                                return;
                            }

                            const l = data.listing;
                            const images = data.images || [];

                            // ✅ Build image carousel / previews
                            let imagesHtml = '';
                            if (images.length > 0) {
                                imagesHtml = `
                                    <div style="display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin: 10px 0;">
                                        ${images.map(img => `
                                            <img src="${img.image_path}" 
                                                style="width:120px;height:120px;object-fit:cover;border-radius:6px;
                                                border:2px solid #ddd;cursor:pointer;"
                                                onclick="Swal.fire({ imageUrl: '${img.image_path}', imageAlt: 'Listing Image', width: 'auto' })">
                                        `).join('')}
                                    </div>
                                `;
                            } else {
                                imagesHtml = `<p style="text-align: center; font-style: italic;">No image available</p>`;
                            }

                            // ✅ Format Created At properly
                            let createdDate = new Date(l.created_at);
                            let formattedCreated = createdDate.toLocaleString('en-US', {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                                hour: 'numeric',
                                minute: '2-digit',
                                hour12: true
                            });


                            let htmlContent = `
                                <div style="text-align:left;line-height:1.6;font-size:15px;">
                                    <p><strong>Title:</strong> ${l.title}</p><hr>
                                    <p><strong>Description:</strong><br>${l.description || 'N/A'}</p><hr>
                                    <p><strong>Category:</strong> ${l.category || 'N/A'}</p><hr>
                                    <p><strong>Price:</strong> ₱${parseFloat(l.price).toLocaleString()}</p><hr>
                                    <p><strong>Condition:</strong> ${l.condition}</p><hr>
                                    <p><strong>Status:</strong> ${l.status}</p><hr>
                                    <p><strong>Location:</strong> ${l.location || 'N/A'}</p><hr>
                                    <p><strong>Created At:</strong> ${formattedCreated}</p><hr>
                                    <p><strong>Images:</strong></p>
                                    ${imagesHtml}
                                </div>
                            `;

                            Swal.fire({
                                title: 'Listing Details',
                                html: htmlContent,
                                width: '750px',
                                confirmButtonText: 'Close'
                            });
                        })
                        .catch(err => {
                            Swal.fire('Error', 'Something went wrong!', 'error');
                            console.error(err);
                        });
                });
            });
        });

        // Handle Live Search for Listings
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('listing-search');
            if (!searchInput) return;

            searchInput.addEventListener('keyup', function () {
                const searchValue = searchInput.value.toLowerCase();
                const rows = document.querySelectorAll('#marketplace-list tbody tr');

                rows.forEach(row => {
                    const text = row.innerText.toLowerCase();
                    row.style.display = text.includes(searchValue) ? '' : 'none';
                });
            });
        });
    //end of marketplace features
    

    //question faq features
        // Handle Delete FAQ Button
        document.addEventListener('DOMContentLoaded', function () {
            const deleteButtons = document.querySelectorAll('.delete-faq-btn');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const faqId = this.dataset.id;

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "This question will be permanently deleted!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it!',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch('delete_faq.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded'
                                },
                                body: 'id=' + faqId
                            })
                            .then(response => response.json())
                            .then(data => {
                                if(data.status === 'success') {
                                    Swal.fire(
                                        'Deleted!',
                                        data.message,
                                        'success'
                                    ).then(() => {
                                        // Reload or remove the row from table
                                        const row = button.closest('tr');
                                        row.remove();
                                    });
                                } else {
                                    Swal.fire('Error!', data.message, 'error');
                                }
                            })
                            .catch(() => {
                                Swal.fire('Error!', 'Something went wrong.', 'error');
                            });
                        }
                    });
                });
            });
        });

        // Handle EDIT FAQ Button
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.edit-faq-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const faqId = this.getAttribute('data-id');

                    fetch('get_faq.php?id=' + encodeURIComponent(faqId))
                        .then(response => response.json())
                        .then(data => {
                            // Swal modal for editing FAQ
                            Swal.fire({
                                title: 'Edit Question',
                                width: '700px',
                                html: `
                                    <form id="edit-faq-form">
                                        <input type="hidden" name="id" value="${faqId}">

                                        <div class="mb-3 text-start">
                                            <label class="form-label">Question</label>
                                            <input type="text" class="form-control" name="question" value="${data.question}" required>
                                        </div>

                                        <div class="mb-3 text-start">
                                            <label class="form-label">Answer</label>
                                            <textarea class="form-control" name="answer" style="height:150px;" required>${data.answer}</textarea>
                                        </div>

                                        <div class="mb-3 text-start">
                                            <label class="form-label">Status</label>
                                            <select class="form-control" name="status" required>
                                                <option value="active" ${data.status === 'active' ? 'selected' : ''}>Active</option>
                                                <option value="archived" ${data.status === 'archived' ? 'selected' : ''}>Archived</option>
                                            </select>
                                        </div>
                                    </form>
                                `,
                                showCancelButton: true,
                                confirmButtonText: 'Update',
                                cancelButtonText: 'Cancel',
                                focusConfirm: false,
                                preConfirm: () => {
                                    const form = document.getElementById('edit-faq-form');
                                    const formData = new FormData(form);

                                    if (!formData.get('question').trim() || !formData.get('answer').trim()) {
                                        Swal.showValidationMessage("Question and Answer are required");
                                        return false;
                                    }

                                    return fetch('update_faq.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(res => res.json())
                                    .then(result => {
                                        if (!result.success) throw new Error(result.message || 'Update failed');
                                        return result;
                                    })
                                    .catch(err => Swal.showValidationMessage(`Error: ${err}`));
                                }
                            }).then(result => {
                                if (result.isConfirmed) {
                                    Swal.fire('Updated!', 'FAQ updated successfully.', 'success')
                                        .then(() => location.reload());
                                }
                            });
                        })
                        .catch(err => {
                            Swal.fire('Error', 'Something went wrong while loading FAQ data!', 'error');
                            console.error(err);
                        });
                });
            });
        });

        // Handle ADD FAQ Button
        document.addEventListener('DOMContentLoaded', function () {
            const addBtn = document.getElementById('add-faq-btn');

            addBtn.addEventListener('click', function () {
                Swal.fire({
                    title: 'Add New Question',
                    width: '700px',
                    html: `
                        <form id="add-faq-form">
                            <div class="mb-3 text-start">
                                <label class="form-label">Question</label>
                                <input type="text" class="form-control" name="question" required>
                            </div>

                            <div class="mb-3 text-start">
                                <label class="form-label">Answer</label>
                                <textarea class="form-control" name="answer" style="height:150px;" required></textarea>
                            </div>

                            <div class="mb-3 text-start">
                                <label class="form-label">Status</label>
                                <select class="form-control" name="status" required>
                                    <option value="active" selected>Active</option>
                                    <option value="archived">Archived</option>
                                </select>
                            </div>
                        </form>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Add Question',
                    cancelButtonText: 'Cancel',
                    focusConfirm: false,
                    preConfirm: () => {
                        const form = document.getElementById('add-faq-form');
                        const formData = new FormData(form);

                        if (!formData.get('question').trim() || !formData.get('answer').trim()) {
                            Swal.showValidationMessage("Question and Answer are required");
                            return false;
                        }

                        return fetch('add_faq.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(res => res.json())
                        .then(result => {
                            if (!result.success) throw new Error(result.message || 'Failed to add FAQ');
                            return result;
                        })
                        .catch(err => Swal.showValidationMessage(`Error: ${err}`));
                    }
                }).then(result => {
                    if (result.isConfirmed) {
                        Swal.fire('Added!', 'New FAQ question has been added.', 'success')
                            .then(() => location.reload());
                    }
                });
            });
        });

        // Handle LIVE SEARCH FAQ
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('faq-search');
            const table = document.querySelector('#faq-list table');
            
            if (!table) return; // No table, nothing to filter

            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));

            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase();

                rows.forEach(row => {
                    const question = row.cells[0].textContent.toLowerCase();
                    const answer = row.cells[1].textContent.toLowerCase();
                    const status = row.cells[2].textContent.toLowerCase();

                    if (question.includes(query) || answer.includes(query) || status.includes(query)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    //end of questions faq features

    //question toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const showFaqBtn = document.getElementById('show-faq-btn');
            const showCommunityBtn = document.getElementById('show-community-btn');
            const faqList = document.getElementById('faq-list');
            const communityList = document.getElementById('community-questions-list');

            // Show FAQ, hide Community Questions
            showFaqBtn.addEventListener('click', function() {
                faqList.style.display = 'block';
                communityList.style.display = 'none';
                showFaqBtn.classList.remove('btn-outline-primary');
                showFaqBtn.classList.add('btn-primary');
                showCommunityBtn.classList.remove('btn-success');
                showCommunityBtn.classList.add('btn-outline-success');
            });

            // Show Community Questions, hide FAQ
            showCommunityBtn.addEventListener('click', function() {
                faqList.style.display = 'none';
                communityList.style.display = 'block';
                showCommunityBtn.classList.remove('btn-outline-success');
                showCommunityBtn.classList.add('btn-success');
                showFaqBtn.classList.remove('btn-primary');
                showFaqBtn.classList.add('btn-outline-primary');
            });

            // Live Search for Community Questions
            const communitySearchInput = document.getElementById('community-search');
            const communityTableRows = document.querySelectorAll('#community-questions-table tbody tr');

            if (communitySearchInput && communityTableRows.length > 0) {
                communitySearchInput.addEventListener('input', function() {
                    const query = this.value.toLowerCase();

                    communityTableRows.forEach(row => {
                        const question = row.cells[0].textContent.toLowerCase();
                        const askedBy = row.cells[1].textContent.toLowerCase();
                        const answer = row.cells[2].textContent.toLowerCase();
                        const status = row.cells[3].textContent.toLowerCase();

                        if (question.includes(query) || askedBy.includes(query) || answer.includes(query) || status.includes(query)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
        });
    //end of question toggle functionality

    // Certificate features
        // Handle Delete Certificate Button
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.delete-certificate-btn').forEach(button => {
                    button.addEventListener('click', function () {
                        const certificateId = this.getAttribute('data-id');

                        Swal.fire({
                            title: 'Are you sure?',
                            text: "This certificate request will be permanently deleted!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Yes, delete it!'
                        }).then((result) => {
                            if (result.isConfirmed) {

                                fetch('delete_certificate.php', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                    body: 'id=' + encodeURIComponent(certificateId)
                                })
                                .then(res => res.json())
                                .then(data => {
                                    if (!data.success) {
                                        Swal.fire('Error', data.message || 'Deletion failed.', 'error');
                                        return;
                                    }

                                    Swal.fire('Deleted!', 'The certificate has been deleted.', 'success')
                                    .then(() => location.reload());
                                })
                                .catch(err => {
                                    Swal.fire('Error', 'Failed to delete certificate.', 'error');
                                    console.error(err);
                                });
                            }
                        });
                    });
                });
            });

        // Handle view Certificate Button
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.view-certificate-btn').forEach(button => {
                    button.addEventListener('click', function () {
                        const certId = this.getAttribute('data-id');

                        fetch('get_certificate.php?id=' + encodeURIComponent(certId))
                            .then(response => response.json())
                            .then(data => {
                                if (!data.success) {
                                    Swal.fire('Error', data.message || 'Failed to load certificate details.', 'error');
                                    return;
                                }

                                const c = data.certificate;

                                // Format date
                                let requestedDate = new Date(c.date_requested);
                                let formattedDate = requestedDate.toLocaleString('en-US', {
                                    year: 'numeric',
                                    month: 'long',
                                    day: 'numeric',
                                    hour: 'numeric',
                                    minute: '2-digit',
                                    hour12: true
                                });

                                let htmlContent = `
                                    <div style="text-align:left;line-height:1.6;font-size:15px;">
                                        <p><strong>Name:</strong> ${c.name}</p><hr>
                                        <p><strong>Certificate Type:</strong> ${c.certificate_type}</p><hr>
                                        <p><strong>Address:</strong> ${c.address}</p><hr>
                                        <p><strong>Purpose:</strong> ${c.purpose}</p><hr>
                                        <p><strong>Certificate Code:</strong> <span style="font-weight:bold;color:#0056b3;">${c.code}</span></p><hr>
                                        <p><strong>Date Requested:</strong> ${formattedDate}</p><hr>
                                    </div>
                                `;

                                Swal.fire({
                                    title: 'Certificate Details',
                                    html: htmlContent,
                                    width: '650px',
                                    confirmButtonText: 'Close'
                                });
                            })
                            .catch(err => {
                                Swal.fire('Error', 'Something went wrong!', 'error');
                                console.error(err);
                            });
                    });
                });
            });

        // ✅ Handle "Enter Code" Button
            document.addEventListener('DOMContentLoaded', function () {

                document.getElementById('enter-code-btn').addEventListener('click', function () {

                    Swal.fire({
                        title: 'Enter Certificate Code',
                        input: 'text',
                        inputPlaceholder: 'e.g. ABCD1234',
                        showCancelButton: true,
                        confirmButtonText: 'Search',
                        inputValidator: (value) => {
                            if (!value) return 'Please enter a code!';
                        }
                    }).then((result) => {
                        if (!result.isConfirmed) return;

                        const enteredCode = result.value.trim();

                        fetch('get_certificate_by_code.php?code=' + encodeURIComponent(enteredCode))
                            .then(response => response.json())
                            .then(data => {
                                if (!data.success) {
                                    Swal.fire('Not Found', 'Invalid or unknown certificate code.', 'error');
                                    return;
                                }

                                const c = data.certificate;

                                // Format date
                                let requestedDate = new Date(c.date_requested);
                                let formattedDate = requestedDate.toLocaleString('en-US', {
                                    year: 'numeric',
                                    month: 'long',
                                    day: 'numeric',
                                    hour: 'numeric',
                                    minute: '2-digit',
                                    hour12: true
                                });

                                Swal.fire({
                                    title: 'Certificate Details',
                                    html: `
                                        <div style="text-align:left;line-height:1.6;font-size:15px;">
                                            <p><strong>Name:</strong> ${c.name}</p><hr>
                                            <p><strong>Certificate Type:</strong> ${c.certificate_type}</p><hr>
                                            <p><strong>Address:</strong> ${c.address}</p><hr>
                                            <p><strong>Purpose:</strong> ${c.purpose}</p><hr>
                                            <p><strong>Code:</strong> <b style="color:#0056b3;">${c.code}</b></p><hr>
                                            <p><strong>Date Requested:</strong> ${formattedDate}</p><hr>
                                        </div>
                                    `,
                                    width: '650px',
                                    confirmButtonText: 'Close'
                                });

                            })
                            .catch(err => {
                                Swal.fire('Error', 'Something went wrong!', 'error');
                                console.error(err);
                            });

                    });
                });

            });

        // ✅ Live Search for Certificates Table
            document.addEventListener('DOMContentLoaded', function () {
                
                const searchInput = document.getElementById('certificates-search');
                const tableRows = document.querySelectorAll('#certificate-list table tbody tr');

                searchInput.addEventListener('keyup', function () {
                    let searchValue = this.value.toLowerCase();

                    tableRows.forEach(row => {
                        const rowText = row.innerText.toLowerCase();
                        row.style.display = rowText.includes(searchValue) ? '' : 'none';
                    });
                });

            });
    // End of Certificate features

    //fundraising features
        // Handle Add Fundraising Button Click
        document.getElementById('add-fundraising-btn').addEventListener('click', function () {
            Swal.fire({
                title: 'Add Fundraising Project',
                html: `
                    <form id="add-fundraising-form" enctype="multipart/form-data">
                        <div class="mb-3 text-start">
                            <label for="add-title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="add-title" name="title" required maxlength="255">
                        </div>
                        <div class="mb-3 text-start">
                            <label for="add-description" class="form-label">Description</label>
                            <textarea class="form-control" id="add-description" name="description" rows="5" required></textarea>
                        </div>
                        <div class="mb-3 text-start">
                            <label for="add-status" class="form-label">Status</label>
                            <select class="form-control" id="add-status" name="status" required>
                                <option value="pending">Pending</option>
                                <option value="active">Active</option>
                                <option value="archive">Archive</option>
                            </select>
                        </div>
                        <div class="mb-3 text-start">
                            <label for="add-image" class="form-label">Image (optional)</label>
                            <input type="file" class="form-control" id="add-image" name="image" accept="image/*">
                            <small class="form-text text-muted">Max size: 5MB. Allowed: JPG, PNG, GIF.</small>
                        </div>
                    </form>
                `,
                showCancelButton: true,
                confirmButtonText: 'Add Project',
                cancelButtonText: 'Cancel',
                focusConfirm: false,
                preConfirm: () => {
                    const form = document.getElementById('add-fundraising-form');
                    const formData = new FormData(form);

                    if (!formData.get('title').trim() || !formData.get('description').trim()) {
                        Swal.showValidationMessage('Title and Description are required');
                        return false;
                    }

                    return fetch('add_fundraising.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (!result.success) {
                            throw new Error(result.message || 'Failed to add project');
                        }
                        return result;
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error}`);
                    });
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Success!', 'Fundraising project added successfully.', 'success')
                    .then(() => location.reload());
                }
            });
        });

        // Handle Edit Fundraising Button Click
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.edit-fundraising-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const fundraisingId = this.getAttribute('data-id');
                    
                    fetch('get_fundraising.php?id=' + encodeURIComponent(fundraisingId))
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    title: 'Edit Fundraising Project',
                                    html: `
                                        <form id="edit-fundraising-form" enctype="multipart/form-data">
                                            <input type="hidden" name="id" value="${data.fundraiser.id}">
                                            <div class="mb-3 text-start">
                                                <label for="edit-title" class="form-label">Title</label>
                                                <input type="text" class="form-control" id="edit-title" name="title" value="${data.fundraiser.title}" required maxlength="255">
                                            </div>
                                            <div class="mb-3 text-start">
                                                <label for="edit-description" class="form-label">Description</label>
                                                <textarea class="form-control" id="edit-description" name="description" rows="5" required>${data.fundraiser.description}</textarea>
                                            </div>
                                            <div class="mb-3 text-start">
                                                <label for="edit-status" class="form-label">Status</label>
                                                <select class="form-control" id="edit-status" name="status" required>
                                                    <option value="pending" ${data.fundraiser.status === 'pending' ? 'selected' : ''}>Pending</option>
                                                    <option value="active" ${data.fundraiser.status === 'active' ? 'selected' : ''}>Active</option>
                                                    <option value="archive" ${data.fundraiser.status === 'archive' ? 'selected' : ''}>Archive</option>
                                                    <option value="removed" ${data.fundraiser.status === 'removed' ? 'selected' : ''}>Removed</option>
                                                </select>
                                            </div>
                                            <div class="mb-3 text-start">
                                                <label for="edit-image" class="form-label">Image (optional - leave blank to keep current)</label>
                                                <input type="file" class="form-control" id="edit-image" name="image" accept="image/*">
                                                <small class="form-text text-muted">Max size: 5MB. Allowed: JPG, PNG, GIF.</small>
                                                ${data.fundraiser.image ? `<img src="${data.fundraiser.image}" alt="Current Image" style="max-width: 100px; margin-top: 10px;">` : ''}
                                            </div>
                                        </form>
                                    `,
                                    showCancelButton: true,
                                    confirmButtonText: 'Update',
                                    cancelButtonText: 'Cancel',
                                    focusConfirm: false,
                                    preConfirm: () => {
                                        const form = document.getElementById('edit-fundraising-form');
                                        const formData = new FormData(form);
                                        
                                        if (!formData.get('title').trim() || !formData.get('description').trim()) {
                                            Swal.showValidationMessage('Title and Description are required');
                                            return false;
                                        }
                                        
                                        return fetch('update_fundraising.php', {
                                            method: 'POST',
                                            body: formData
                                        })
                                        .then(response => response.json())
                                        .then(result => {
                                            if (!result.success) {
                                                throw new Error(result.message || 'Update failed');
                                            }
                                            return result;
                                        })
                                        .catch(error => {
                                            Swal.showValidationMessage(`Request failed: ${error}`);
                                        });
                                    }
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        Swal.fire('Updated!', 'Project has been updated successfully.', 'success').then(() => {
                                            location.reload();
                                        });
                                    }
                                });
                            } else {
                                Swal.fire('Error', data.message || 'Failed to load project data.', 'error');
                            }
                        })
                        .catch(error => {
                            Swal.fire('Error', 'Failed to fetch project data.', 'error');
                            console.error(error);
                        });
                });
            });
        });

        // Handle Delete Fundraising Button Click
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.delete-fundraising-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const fundraisingId = this.getAttribute('data-id');
                    
                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'You won\'t be able to revert this! The project and its image will be permanently deleted.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch('delete_fundraising.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                },
                                body: 'id=' + encodeURIComponent(fundraisingId)
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    Swal.fire('Deleted!', 'The project has been deleted.', 'success').then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire('Error', data.message || 'Deletion failed.', 'error');
                                }
                            })
                            .catch(error => {
                                Swal.fire('Error', 'Failed to delete project.', 'error');
                                console.error(error);
                            });
                        }
                    });
                });
            });
        });

        // Live Search for Fundraising Table
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('fundraising-search');
            const tableRows = document.querySelectorAll('#fundraising-list table tbody tr');

            searchInput.addEventListener('keyup', function () {
                const searchValue = searchInput.value.toLowerCase();

                tableRows.forEach(row => {
                    const rowText = row.textContent.toLowerCase();
                    row.style.display = rowText.includes(searchValue) ? '' : 'none';
                });
            });
        });
    //end of fundraising features

    //user features
        // Handle Add User Button Click
        document.getElementById('add-user-btn').addEventListener('click', function () {
            Swal.fire({
                title: 'Add New User',
                width: '700px',
                html: `
                    <form id="add-user-form" enctype="multipart/form-data">
                        <div class="row text-start">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" class="form-control" name="fname" required maxlength="50">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" class="form-control" name="lname" required maxlength="50">
                            </div>
                        </div>

                        <div class="row text-start">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender</label>
                                <select class="form-control" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Birthday</label>
                                <input type="date" class="form-control" name="birthday">
                            </div>
                        </div>

                        <div class="row text-start">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username *</label>
                                <input type="text" class="form-control" name="username" required maxlength="50">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" name="email" required maxlength="100">
                            </div>
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label">Password *</label>
                            <input type="password" class="form-control" name="password" required minlength="6">
                            <small class="form-text text-muted">Minimum 6 characters</small>
                        </div>

                        <div class="row text-start">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Role *</label>
                                <select class="form-control" name="role" required>
                                    <option value="resident" selected>Resident</option>
                                    <option value="official">Official</option>
                                    <option value="business">Business</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status *</label>
                                <select class="form-control" name="status" required>
                                    <option value="active" selected>Active</option>
                                    <option value="banned">Banned</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label">Profile Picture (Optional)</label>
                            <input type="file" class="form-control" name="profile_pic" accept="image/*">
                            <small class="form-text text-muted">Max 2MB. Allowed: JPG, JPEG, PNG.</small>
                        </div>
                    </form>
                `,
                showCancelButton: true,
                confirmButtonText: 'Add User',
                cancelButtonText: 'Cancel',
                preConfirm: () => {
                    const form = document.getElementById('add-user-form');
                    const formData = new FormData(form);

                    if (!formData.get('fname').trim() || !formData.get('lname').trim() || 
                        !formData.get('username').trim() || !formData.get('email').trim() || 
                        !formData.get('password').trim()) {
                        Swal.showValidationMessage('All required fields must be filled');
                        return false;
                    }

                    return fetch('add_user.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) throw new Error(data.message || 'Failed to add user');
                        return data;
                    })
                    .catch(err => Swal.showValidationMessage(`Error: ${err}`));
                }
            }).then(result => {
                if (result.isConfirmed) {
                    Swal.fire('Success!', 'User added successfully.', 'success')
                    .then(() => location.reload());
                }
            });
        });

        // Handle Edit User Button Click
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.edit-user-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const userId = this.getAttribute('data-id');

                    fetch('get_user.php?id=' + encodeURIComponent(userId))
                        .then(response => response.json())
                        .then(data => {
                            if (!data.success) {
                                Swal.fire('Error', data.message || 'Failed to load user data.', 'error');
                                return;
                            }

                            const u = data.user;

                            Swal.fire({
                                title: 'Edit User',
                                width: '700px',
                                html: `
                                    <form id="edit-user-form" enctype="multipart/form-data">
                                        <input type="hidden" name="id" value="${u.id}">
                                        
                                        <div class="row text-start">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">First Name *</label>
                                                <input type="text" class="form-control" name="fname" value="${u.fname}" required maxlength="50">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Last Name *</label>
                                                <input type="text" class="form-control" name="lname" value="${u.lname}" required maxlength="50">
                                            </div>
                                        </div>

                                        <div class="row text-start">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Gender</label>
                                                <select class="form-control" name="gender">
                                                    <option value="">Select Gender</option>
                                                    <option value="male" ${u.gender === 'male' ? 'selected' : ''}>Male</option>
                                                    <option value="female" ${u.gender === 'female' ? 'selected' : ''}>Female</option>
                                                    <option value="other" ${u.gender === 'other' ? 'selected' : ''}>Other</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Birthday</label>
                                                <input type="date" class="form-control" name="birthday" value="${u.birthday || ''}">
                                            </div>
                                        </div>

                                        <div class="row text-start">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Username *</label>
                                                <input type="text" class="form-control" name="username" value="${u.username}" required maxlength="50">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Email *</label>
                                                <input type="email" class="form-control" name="email" value="${u.email}" required maxlength="100">
                                            </div>
                                        </div>

                                        <div class="mb-3 text-start">
                                            <label class="form-label">New Password (leave blank to keep current)</label>
                                            <input type="password" class="form-control" name="password" minlength="6">
                                            <small class="form-text text-muted">Minimum 6 characters if changing</small>
                                        </div>

                                        <div class="row text-start">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Role *</label>
                                                <select class="form-control" name="role" required>
                                                    <option value="resident" ${u.role === 'resident' ? 'selected' : ''}>Resident</option>
                                                    <option value="official" ${u.role === 'official' ? 'selected' : ''}>Official</option>
                                                    <option value="business" ${u.role === 'business' ? 'selected' : ''}>Business</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Status *</label>
                                                <select class="form-control" name="status" required>
                                                    <option value="active" ${u.status === 'active' ? 'selected' : ''}>Active</option>
                                                    <option value="banned" ${u.status === 'banned' ? 'selected' : ''}>Banned</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="mb-3 text-start">
                                            <label class="form-label">Profile Picture (Optional)</label>
                                            <input type="file" class="form-control" name="profile_pic" accept="image/*">
                                            <small class="form-text text-muted">Max 2MB. Allowed: JPG, JPEG, PNG.</small>
                                            ${u.profile_pic ? `<img src="../dashboard/${u.profile_pic}" alt="Profile" style="max-width: 100px; margin-top: 10px;">` : ''}
                                        </div>
                                    </form>
                                `,
                                showCancelButton: true,
                                confirmButtonText: 'Update',
                                cancelButtonText: 'Cancel',
                                focusConfirm: false,
                                preConfirm: () => {
                                    const form = document.getElementById('edit-user-form');
                                    const formData = new FormData(form);

                                    if (!formData.get('fname').trim() || !formData.get('lname').trim() || 
                                        !formData.get('username').trim() || !formData.get('email').trim()) {
                                        Swal.showValidationMessage('All required fields must be filled');
                                        return false;
                                    }

                                    return fetch('update_user.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(res => res.json())
                                    .then(result => {
                                        if (!result.success) throw new Error(result.message || 'Update failed');
                                        return result;
                                    })
                                    .catch(err => Swal.showValidationMessage(`Error: ${err}`));
                                }
                            }).then(result => {
                                if (result.isConfirmed) {
                                    Swal.fire('Updated!', 'User updated successfully.', 'success')
                                        .then(() => location.reload());
                                }
                            });
                        })
                        .catch(err => {
                            Swal.fire('Error', 'Something went wrong!', 'error');
                            console.error(err);
                        });
                });
            });
        });

        // Handle Delete User Button Click
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.delete-user-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const userId = this.getAttribute('data-id');

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "This user and their data will be permanently deleted!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch('delete_user.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                body: 'id=' + encodeURIComponent(userId)
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (!data.success) {
                                    Swal.fire('Error', data.message || 'Deletion failed.', 'error');
                                    return;
                                }

                                Swal.fire('Deleted!', 'The user has been deleted.', 'success')
                                .then(() => location.reload());
                            })
                            .catch(err => {
                                Swal.fire('Error', 'Failed to delete user.', 'error');
                                console.error(err);
                            });
                        }
                    });
                });
            });
        });

        // Live Search for Users Table
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('users-search');
            const tableRows = document.querySelectorAll('#users-list table tbody tr');

            searchInput.addEventListener('keyup', function () {
                const searchValue = searchInput.value.toLowerCase();

                tableRows.forEach(row => {
                    const rowText = row.textContent.toLowerCase();
                    row.style.display = rowText.includes(searchValue) ? '' : 'none';
                });
            });
        });

        // Handle Ban User Button Click
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.ban-user-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const userId = this.getAttribute('data-id');

                    Swal.fire({
                        title: 'Ban this user?',
                        text: "The user will no longer be able to access their account.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#6c757d',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, ban user'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch('ban_user.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                body: 'id=' + encodeURIComponent(userId)
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (!data.success) {
                                    Swal.fire('Error', data.message || 'Ban failed.', 'error');
                                    return;
                                }

                                Swal.fire('Banned!', 'The user has been banned.', 'success')
                                .then(() => location.reload());
                            })
                            .catch(err => {
                                Swal.fire('Error', 'Failed to ban user.', 'error');
                                console.error(err);
                            });
                        }
                    });
                });
            });
        });

        // Handle Unban User Button Click
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.unban-user-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const userId = this.getAttribute('data-id');

                    Swal.fire({
                        title: 'Unban this user?',
                        text: "The user will be able to access their account again.",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, unban user'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch('unban_user.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                body: 'id=' + encodeURIComponent(userId)
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (!data.success) {
                                    Swal.fire('Error', data.message || 'Unban failed.', 'error');
                                    return;
                                }

                                Swal.fire('Unbanned!', 'The user has been unbanned.', 'success')
                                .then(() => location.reload());
                            })
                            .catch(err => {
                                Swal.fire('Error', 'Failed to unban user.', 'error');
                                console.error(err);
                            });
                        }
                    });
                });
            });
        });

    // End of user features

    //COMMUNITY QUESTIONS features
        document.addEventListener('DOMContentLoaded', function () {
            // Edit community question
            document.querySelectorAll('.edit-community-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const qId = this.getAttribute('data-id');
                    if (!qId) return;

                    fetch('get_lgu_question.php?id=' + encodeURIComponent(qId))
                        .then(res => res.json())
                        .then(data => {
                            if (!data.success) {
                                Swal.fire('Error', data.message || 'Failed to load question.', 'error');
                                return;
                            }
                            const q = data.question;
                            Swal.fire({
                                title: 'Edit Community Question',
                                width: '700px',
                                html: `
                                    <form id="edit-community-form">
                                        <input type="hidden" name="id" value="${q.id}">
                                        <div class="mb-3 text-start">
                                            <label class="form-label">Question</label>
                                            <input type="text" class="form-control" name="question" value="${q.question || ''}" required>
                                        </div>
                                        <div class="mb-3 text-start">
                                            <label class="form-label">Answer (optional)</label>
                                            <textarea class="form-control" name="answer" rows="4">${q.answer || ''}</textarea>
                                        </div>
                                        <div class="mb-3 text-start">
                                            <label class="form-label">Status</label>
                                            <select class="form-control" name="status" required>
                                                <option value="pending" ${q.status === 'pending' ? 'selected' : ''}>Pending</option>
                                                <option value="answered" ${q.status === 'answered' ? 'selected' : ''}>Answered</option>
                                                <option value="closed" ${q.status === 'closed' ? 'selected' : ''}>Closed</option>
                                            </select>
                                        </div>
                                    </form>
                                `,
                                showCancelButton: true,
                                confirmButtonText: 'Update',
                                focusConfirm: false,
                                preConfirm: () => {
                                    const form = document.getElementById('edit-community-form');
                                    const fd = new FormData(form);

                                    if (!fd.get('question') || fd.get('question').toString().trim() === '') {
                                        Swal.showValidationMessage('Question is required');
                                        return false;
                                    }

                                    return fetch('update_lgu_question.php', {
                                        method: 'POST',
                                        body: fd
                                    })
                                    .then(r => r.json())
                                    .then(res => {
                                        if (!res.success) throw new Error(res.message || 'Update failed');
                                        return res;
                                    })
                                    .catch(err => Swal.showValidationMessage(`Request failed: ${err}`));
                                }
                            }).then(result => {
                                if (result.isConfirmed) {
                                    Swal.fire('Updated!', 'Question updated successfully.', 'success')
                                        .then(() => location.reload());
                                }
                            });
                        })
                        .catch(err => {
                            Swal.fire('Error', 'Failed to fetch question data.', 'error');
                            console.error(err);
                        });
                });
            });

            // Delete community question
            document.querySelectorAll('.delete-community-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const qId = this.getAttribute('data-id');
                    if (!qId) return;

                    Swal.fire({
                        title: 'Delete Question?',
                        text: 'This will permanently delete the community question.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete',
                        cancelButtonText: 'Cancel'
                    }).then((res) => {
                        if (res.isConfirmed) {
                            fetch('delete_lgu_question.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                body: 'id=' + encodeURIComponent(qId)
                            })
                            .then(r => r.json())
                            .then(data => {
                                if (!data.success) {
                                    Swal.fire('Error', data.message || 'Deletion failed.', 'error');
                                    return;
                                }
                                Swal.fire('Deleted!', 'Question has been deleted.', 'success')
                                    .then(() => location.reload());
                            })
                            .catch(err => {
                                console.error(err);
                                Swal.fire('Error', 'Request failed.', 'error');
                            });
                        }
                    });
                });
            });

            // Answer community question
            document.querySelectorAll('.answer-question-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const qId = this.getAttribute('data-id');
                    if (!qId) return;

                    Swal.fire({
                        title: 'Answer Question',
                        html: `
                            <form id="answer-community-form">
                                <input type="hidden" name="id" value="${qId}">
                                <div class="mb-3 text-start">
                                    <label class="form-label">Answer</label>
                                    <textarea class="form-control" name="answer" rows="6" required></textarea>
                                </div>
                                <div class="mb-3 text-start">
                                    <label class="form-label">Mark as</label>
                                    <select class="form-control" name="status">
                                        <option value="answered">Answered</option>
                                        <option value="closed">Closed</option>
                                    </select>
                                </div>
                            </form>
                        `,
                        showCancelButton: true,
                        confirmButtonText: 'Submit Answer',
                        focusConfirm: false,
                        preConfirm: () => {
                            const form = document.getElementById('answer-community-form');
                            const fd = new FormData(form);

                            if (!fd.get('answer') || fd.get('answer').toString().trim() === '') {
                                Swal.showValidationMessage('Answer is required');
                                return false;
                            }

                            return fetch('answer_lgu_question.php', {
                                method: 'POST',
                                body: fd
                            })
                            .then(r => r.json())
                            .then(res => {
                                if (!res.success) throw new Error(res.message || 'Failed to submit answer');
                                return res;
                            })
                            .catch(err => Swal.showValidationMessage(`Request failed: ${err}`));
                        }
                    }).then(result => {
                        if (result.isConfirmed) {
                            Swal.fire('Answered!', 'Your answer has been posted.', 'success')
                                .then(() => location.reload());
                        }
                    });
                });
            });
        });
    //END OF COMMUNITY QUESTIONS features
    </script>
</body>
</html>