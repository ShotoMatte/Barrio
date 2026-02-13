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

$limit = 9;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$start = ($page - 1) * $limit;

$count_sql = "SELECT COUNT(*) AS total FROM fundraisers WHERE status = 'active'";
$count_result = $conn->query($count_sql);
$total_fundraisers = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_fundraisers / $limit);

$sql = "SELECT id, title, description, image, created_at 
        FROM fundraisers 
        WHERE status = 'active'
        ORDER BY created_at DESC 
        LIMIT $start, $limit";
$result = $conn->query($sql);

// Fetch user's own fundraisers (all statuses)
$my_sql = "SELECT id, title, description, image, status, created_at 
           FROM fundraisers 
           WHERE created_by = ? 
           ORDER BY created_at DESC";
$my_stmt = $conn->prepare($my_sql);
$my_stmt->bind_param("i", $user_id);
$my_stmt->execute();
$my_result = $my_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fundraising - Barrio</title>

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

        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white !important;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 4px 20px rgba(255,255,255,0.2);
        }
        .glass-card img {
            height: 200px;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
        }
        h1, p.lead {
            color: white;
        }
        .page-link {
            background: rgba(255, 255, 255, 0.1);
            color: white !important;
            border: none;
        }
        .page-item.active .page-link {
            background: #0d6efd !important;
            color: white !important;
        }
        .page-item.disabled .page-link {
            opacity: 0.5;
        }

        section.py-5 {
            padding-top: 100px !important;
        }

        .glass-card .card-body h5 {
            margin-top: 15px;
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

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-pending { background: #ffc107; color: #000; }
        .status-active { background: #28a745; color: #fff; }
        .status-archive { background: #6c757d; color: #fff; }
        .status-removed { background: #dc3545; color: #fff; }

        .collapse-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 20px 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 20px;
        }

        .collapse-header:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .collapse-header h3 {
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .collapse-icon {
            transition: transform 0.3s ease;
            font-size: 1.5rem;
        }

        .collapse-header[aria-expanded="true"] .collapse-icon {
            transform: rotate(180deg);
        }
    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold mb-2">Fundraising Projects</h1>
                <p class="lead mb-0">Support community initiatives and make a difference.</p>
            </div>
            <button class="btn btn-success btn-lg" id="create-fundraiser-btn">
                <i class="bi bi-plus-circle"></i> Create Fundraiser
            </button>
        </div>

        <h3 class="fw-bold mb-3">Active Community Projects</h3>
        <div class="row">
            <?php while ($fundraiser = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <a href="fundraising_view.php?id=<?= $fundraiser['id']; ?>" class="text-decoration-none">
                        <div class="glass-card h-100 text-white">
                            <?php if ($fundraiser['image']): ?>
                                <img src="../admin/<?= htmlspecialchars($fundraiser['image']); ?>" class="card-img-top" alt="Fundraiser Image">
                            <?php else: ?>
                                <img src="../images/default-fundraiser.jpg" class="card-img-top" alt="Default Image">
                            <?php endif; ?>

                            <div class="card-body">
                                <h5 class="card-title fw-bold"><?= htmlspecialchars($fundraiser['title']); ?></h5>

                                <?php
                                $full_desc = htmlspecialchars($fundraiser['description']);
                                $short_desc = substr($full_desc, 0, 150);
                                ?>

                                <p class="card-text">
                                    <?= $short_desc; ?>
                                    <?= (strlen($full_desc) > 150) ? '...' : ''; ?>
                                </p>

                                <p class="fw-semibold">
                                    <?= date('F j, Y', strtotime($fundraiser['created_at'])); ?>
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center mt-4">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?= max(1, $page - 1); ?>">Previous</a>
                </li>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?= min($total_pages, $page + 1); ?>">Next</a>
                </li>
            </ul>
        </nav>

        <!-- My Fundraising Section (Collapsible) -->
        <div class="mt-5">
            <div class="collapse-header" data-bs-toggle="collapse" data-bs-target="#myFundraisersCollapse" aria-expanded="false" aria-controls="myFundraisersCollapse">
                <h3 class="fw-bold">
                    <span><i class="bi bi-person-circle me-2"></i>My Fundraising Projects</span>
                    <i class="bi bi-chevron-down collapse-icon"></i>
                </h3>
            </div>
            
            <div class="collapse" id="myFundraisersCollapse">
                <?php if ($my_result->num_rows > 0): ?>
                    <div class="row">
                        <?php 
                        // Reset the result pointer
                        $my_stmt->execute();
                        $my_result = $my_stmt->get_result();
                        while ($my_fundraiser = $my_result->fetch_assoc()): 
                        ?>
                            <div class="col-md-4 mb-4">
                                <div class="glass-card h-100 text-white position-relative">
                                    <?php if ($my_fundraiser['image']): ?>
                                        <img src="../admin/<?= htmlspecialchars($my_fundraiser['image']); ?>" 
                                             class="card-img-top" 
                                             alt="Fundraiser Image">
                                    <?php else: ?>
                                        <img src="../images/default-fundraiser.jpg" class="card-img-top" alt="Default Image">
                                    <?php endif; ?>

                                    <div class="card-body">
                                        <span class="status-badge status-<?= $my_fundraiser['status']; ?> mb-2 d-inline-block">
                                            <?= ucfirst($my_fundraiser['status']); ?>
                                        </span>
                                        
                                        <h5 class="card-title fw-bold"><?= htmlspecialchars($my_fundraiser['title']); ?></h5>

                                        <?php
                                        $full_desc = htmlspecialchars($my_fundraiser['description']);
                                        $short_desc = substr($full_desc, 0, 100);
                                        ?>

                                        <p class="card-text">
                                            <?= $short_desc; ?>
                                            <?= (strlen($full_desc) > 100) ? '...' : ''; ?>
                                        </p>

                                        <p class="fw-semibold mb-3">
                                            <?= date('F j, Y', strtotime($my_fundraiser['created_at'])); ?>
                                        </p>

                                        <div class="d-flex gap-2">
                                            <?php if ($my_fundraiser['status'] === 'pending'): ?>
                                                <button class="btn btn-sm btn-warning edit-my-fundraiser-btn flex-fill" 
                                                        data-id="<?= $my_fundraiser['id']; ?>">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                                <button class="btn btn-sm btn-danger delete-my-fundraiser-btn flex-fill" 
                                                        data-id="<?= $my_fundraiser['id']; ?>">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            <?php else: ?>
                                                <a href="fundraising_view.php?id=<?= $my_fundraiser['id']; ?>" 
                                                   class="btn btn-sm btn-primary w-100">
                                                    <i class="bi bi-eye"></i> View Details
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="text-white-50">You haven't created any fundraising projects yet. Click "Create Fundraiser" to get started!</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>

<footer class="bg-dark text-white text-center py-3">
    <p>&copy; 2025 Barrio. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Create Fundraiser
document.getElementById('create-fundraiser-btn').addEventListener('click', function() {
    Swal.fire({
        title: 'Create Fundraising Project',
        html: `
            <form id="create-fundraiser-form" enctype="multipart/form-data">
                <div class="mb-3 text-start">
                    <label class="form-label">Title *</label>
                    <input type="text" class="form-control" name="title" required maxlength="255">
                </div>
                <div class="mb-3 text-start">
                    <label class="form-label">Description *</label>
                    <textarea class="form-control" name="description" rows="5" required></textarea>
                </div>
                <div class="mb-3 text-start">
                    <label class="form-label">Image (Optional)</label>
                    <input type="file" class="form-control" name="image" accept="image/*">
                    <small class="text-muted">Max 5MB. JPG, PNG, GIF</small>
                </div>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Your fundraiser will be reviewed by admin before going live.
                </div>
            </form>
        `,
        showCancelButton: true,
        confirmButtonText: 'Submit for Review',
        cancelButtonText: 'Cancel',
        width: '600px',
        preConfirm: () => {
            const form = document.getElementById('create-fundraiser-form');
            const formData = new FormData(form);

            if (!formData.get('title').trim() || !formData.get('description').trim()) {
                Swal.showValidationMessage('Title and description are required');
                return false;
            }

            return fetch('create_fundraiser.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success) throw new Error(data.message || 'Failed to create');
                return data;
            })
            .catch(err => Swal.showValidationMessage(`Error: ${err}`));
        }
    }).then(result => {
        if (result.isConfirmed) {
            Swal.fire('Success!', 'Your fundraiser has been submitted for review.', 'success')
                .then(() => location.reload());
        }
    });
});

// Edit My Fundraiser
document.querySelectorAll('.edit-my-fundraiser-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        
        fetch('get_fundraising.php?id=' + id)
            .then(res => res.json())
            .then(data => {
                if (!data.success) throw new Error('Failed to load');
                
                const f = data.fundraiser;
                
                // Escape HTML to prevent issues
                const escapeHtml = (text) => {
                    const div = document.createElement('div');
                    div.textContent = text;
                    return div.innerHTML;
                };
                
                Swal.fire({
                    title: 'Edit Fundraiser',
                    html: `
                        <form id="edit-fundraiser-form" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="${escapeHtml(f.id)}">
                            <div class="mb-3 text-start">
                                <label class="form-label">Title *</label>
                                <input type="text" class="form-control" name="title" value="${escapeHtml(f.title)}" required maxlength="255">
                            </div>
                            <div class="mb-3 text-start">
                                <label class="form-label">Description *</label>
                                <textarea class="form-control" name="description" rows="5" required>${escapeHtml(f.description)}</textarea>
                            </div>
                            <div class="mb-3 text-start">
                                <label class="form-label">Image (Optional)</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                                ${f.image ? `<img src="../admin/${escapeHtml(f.image)}" style="max-width: 100px; margin-top: 10px;">` : ''}
                            </div>
                        </form>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Update',
                    width: '600px',
                    preConfirm: () => {
                        const form = document.getElementById('edit-fundraiser-form');
                        const formData = new FormData(form);

                        return fetch('update_my_fundraiser.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (!data.success) throw new Error(data.message);
                            return data;
                        })
                        .catch(err => Swal.showValidationMessage(`Error: ${err}`));
                    }
                }).then(result => {
                    if (result.isConfirmed) {
                        Swal.fire('Updated!', 'Your changes have been saved.', 'success')
                            .then(() => location.reload());
                    }
                });
            })
            .catch(err => {
                Swal.fire('Error', 'Failed to load fundraiser details', 'error');
            });
    });
});

// Delete My Fundraiser
document.querySelectorAll('.delete-my-fundraiser-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        
        Swal.fire({
            title: 'Delete Fundraiser?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete',
            confirmButtonColor: '#dc3545'
        }).then(result => {
            if (result.isConfirmed) {
                fetch('delete_my_fundraiser.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'id=' + id
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Deleted!', 'Fundraiser removed.', 'success')
                            .then(() => location.reload());
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                });
            }
        });
    });
});
</script>

<?php include_once '../includes/chatbot.php'; ?>

</body>
</html>
