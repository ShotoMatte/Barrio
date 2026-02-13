<?php
session_start();
require_once '../includes/db.php'; // must define $conn (mysqli)

// Ensure user logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

// sanitize session values for later output
$user_id = intval($_SESSION['user_id']);
$fname = isset($_SESSION['fname']) ? htmlspecialchars($_SESSION['fname']) : '';
$lname = isset($_SESSION['lname']) ? htmlspecialchars($_SESSION['lname']) : '';
$role = isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : 'user';

// flash messages
$show_swal = false;
if (isset($_SESSION['listing_added']) && $_SESSION['listing_added'] === true) {
    $show_swal = true;
    unset($_SESSION['listing_added']);
}
$show_deleted = false;
if (isset($_SESSION['listing_deleted']) && $_SESSION['listing_deleted'] === true) {
    $show_deleted = true;
    unset($_SESSION['listing_deleted']);
}

// Fetch listings for "Buy" (all available)
$sql_buy = "SELECT m.*, u.fname, u.lname
            FROM marketplace m
            JOIN users u ON m.user_id = u.id
            WHERE m.status = 'available'
            ORDER BY m.created_at DESC";
$result_buy = mysqli_query($conn, $sql_buy);
if ($result_buy === false) {
    // handle error - show empty result set
    $buy_rows = [];
} else {
    $buy_rows = mysqli_fetch_all($result_buy, MYSQLI_ASSOC);
}

// Fetch listings for "Sell" (current user) with images
$sql_sell = "
    SELECT m.id, m.title, m.description, m.price, m.`condition`, m.status,
           m.created_at,
           (SELECT GROUP_CONCAT(mi.image_path ORDER BY mi.id SEPARATOR ',') FROM marketplace_images mi WHERE mi.marketplace_id = m.id) AS images
    FROM marketplace m
    WHERE m.user_id = ?
    ORDER BY m.created_at DESC
";
$stmt = mysqli_prepare($conn, $sql_sell);
$sell_rows = [];
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($res) $sell_rows = mysqli_fetch_all($res, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Marketplace - Barrio</title>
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
      color: #000000ff;
      min-height: 100vh;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .image-preview { max-width: 100px; max-height: 100px; margin: 5px; }

    .marketplace-section { 
      padding-top: 140px; 
      padding-bottom: 80px; 
    }
    
    .marketplace-content { 
      max-width: 1400px;
      margin: auto;
      padding: 0 20px;
    }

    /* Enhanced Glass Card Design */
    .glass-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      color: #2d3748;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.3);
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .glass-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
      border-color: rgba(102, 126, 234, 0.3);
    }

    /* Image Container with Overlay */
    .product-image-container {
      position: relative;
      overflow: hidden;
      border-radius: 16px 16px 0 0;
      height: 240px;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }

    .product-image-container img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .glass-card:hover .product-image-container img {
      transform: scale(1.1);
    }

    .product-badge {
      position: absolute;
      top: 12px;
      right: 12px;
      background: rgba(255, 255, 255, 0.95);
      color: #667eea;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      backdrop-filter: blur(10px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .product-badge.sold {
      background: rgba(239, 68, 68, 0.95);
      color: white;
    }

    /* Card Body Styling */
    .glass-card .card-body {
      padding: 24px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .glass-card .card-title {
      font-size: 1.25rem;
      font-weight: 700;
      color: #1a202c;
      margin-bottom: 12px;
      line-height: 1.4;
      min-height: 60px;
    }

    .price-tag {
      font-size: 1.75rem;
      font-weight: 800;
      color: #4a5568;
      margin: 8px 0;
    }

    .product-meta {
      display: flex;
      gap: 12px;
      margin: 12px 0;
      flex-wrap: wrap;
    }

    .meta-item {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 12px;
      background: rgba(74, 85, 104, 0.1);
      border-radius: 12px;
      font-size: 0.85rem;
      color: #4a5568;
      font-weight: 500;
    }

    .meta-item i {
      color: #718096;
    }

    /* Enhanced Buttons */
    .btn-login {
      padding: 12px 24px;
      border-radius: 12px;
      background: #1e90ff;
      border: none;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(30, 144, 255, 0.4);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-size: 0.9rem;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(30, 144, 255, 0.5);
      background: #0b6dcc;
    }

    .btn-secondary {
      background: linear-gradient(135deg, #a8b8d8 0%, #8b9dc3 100%);
      border: none;
      color: white;
      font-weight: 600;
    }

    .btn-secondary:hover {
      background: linear-gradient(135deg, #8b9dc3 0%, #7a8db8 100%);
      transform: translateY(-1px);
    }

    .btn-danger {
      background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
      border: none;
      font-weight: 600;
    }

    .btn-danger:hover {
      background: linear-gradient(135deg, #e53e3e 0%, #c53030 100%);
      transform: translateY(-1px);
    }

    /* Section Title */
    .section-title {
      font-weight: 800;
      margin-bottom: 30px;
      color: #fff;
      font-size: 2.5rem;
      text-align: center;
      text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      letter-spacing: -0.5px;
    }

    /* Search Bar Enhancement */
    #search-buy {
      border-radius: 50px;
      padding: 14px 28px;
      border: 2px solid rgba(255, 255, 255, 0.3);
      background: rgba(255, 255, 255, 0.95);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
      font-size: 1rem;
    }

    #search-buy:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 8px 30px rgba(102, 126, 234, 0.3);
      transform: translateY(-2px);
    }

    /* Nav Pills Enhancement */
    .nav-pills .nav-link {
      background: rgba(255,255,255,0.2);
      color: #fff;
      border-radius: 12px;
      padding: 12px 28px;
      font-weight: 600;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      border: 2px solid transparent;
    }

    .nav-pills .nav-link:hover {
      background: rgba(255,255,255,0.3);
      transform: translateY(-2px);
      color: #fff;
    }

    .nav-pills .nav-link.active {
      background: rgba(255, 255, 255, 0.95);
      color: #667eea !important;
      border-color: rgba(102, 126, 234, 0.3);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 80px 20px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    }

    .empty-state i {
      font-size: 4rem;
      color: #cbd5e0;
      margin-bottom: 20px;
    }

    .empty-state h4 {
      color: #2d3748;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .empty-state p {
      color: #718096;
      font-size: 1.1rem;
    }

    /* Profile Pics */
    .profile-pic { 
      width:100px;
      height:100px;
      border-radius:50%;
      object-fit:cover;
      border:4px solid #fff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .profile-pic-small { 
      width:40px;
      height:40px;
      border-radius:50%;
      object-fit:cover;
      border:2px solid #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    /* Image Management Styles */
    .mp-image-scroll { 
      display:flex; 
      gap:10px; 
      padding:10px; 
      overflow-x:auto; 
      border:2px dashed #e2e8f0; 
      border-radius:12px; 
      align-items:center; 
      min-height:120px; 
      background:#fff;
    }
    
    .edit-image-wrapper { 
      width:120px; 
      height:120px; 
      position:relative; 
      border-radius:12px; 
      overflow:hidden; 
      box-shadow:0 4px 12px rgba(0,0,0,0.1); 
      flex:0 0 auto; 
      display:flex; 
      align-items:center; 
      justify-content:center; 
      background:#f7fafc; 
      cursor:grab;
      transition: all 0.3s ease;
    }

    .edit-image-wrapper:hover {
      box-shadow:0 8px 20px rgba(0,0,0,0.15);
      transform: translateY(-4px);
    }
    
    .edit-image-wrapper.dragging { 
      opacity:0.6; 
      outline:3px dashed #667eea;
      transform: rotate(5deg);
    }
    
    .edit-image-wrapper img { 
      width:100%; 
      height:100%; 
      object-fit:cover; 
    }
    
    .remove-image-btn { 
      position:absolute; 
      top:8px; 
      right:8px; 
      background:rgba(239, 68, 68, 0.95); 
      color:#fff; 
      width:28px; 
      height:28px; 
      font-size:16px; 
      border:none; 
      border-radius:50%; 
      cursor:pointer; 
      display:flex; 
      align-items:center; 
      justify-content:center; 
      line-height:1; 
      transition:all .2s ease; 
      opacity:0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    
    .edit-image-wrapper:hover .remove-image-btn { 
      opacity:1; 
      transform:scale(1.1);
    }

    .remove-image-btn:hover {
      background: rgba(220, 38, 38, 1);
      transform: scale(1.2) rotate(90deg);
    }
    
    .edit-image-wrapper.removed { 
      opacity:0.3; 
      filter:grayscale(100%); 
      pointer-events:none; 
    }

    /* Truncate text */
    .truncate { 
      overflow: hidden; 
      text-overflow: ellipsis; 
      display: -webkit-box; 
      -webkit-line-clamp: 2; 
      line-clamp: 2;
      -webkit-box-orient: vertical;
      color: #4a5568;
      line-height: 1.6;
      min-height: 48px;
    }

    /* Responsive adjustments */
    @media (max-width:768px) {
      .edit-image-wrapper { width:90px; height:90px; }
      .mp-image-scroll { min-height:90px; gap:8px; }
      .section-title { font-size: 2rem; }
      .product-image-container { height: 200px; }
    }

    /* Footer Enhancement */
    footer {
      background: rgba(26, 32, 44, 0.95);
      backdrop-filter: blur(10px);
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Loading Animation */
    @keyframes shimmer {
      0% { background-position: -1000px 0; }
      100% { background-position: 1000px 0; }
    }

    .skeleton {
      animation: shimmer 2s infinite;
      background: linear-gradient(to right, #f0f0f0 4%, #e0e0e0 25%, #f0f0f0 36%);
      background-size: 1000px 100%;
    }
  </style>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="marketplace-section text-white">
  <div class="marketplace-content">
    <h2 class="section-title">Marketplace</h2>

    <div class="row mb-4 align-items-center">
      <div class="col-lg-5 col-md-6 mb-2 mb-md-0">
        <input type="text" id="search-buy" class="form-control" placeholder="Search products or services...">
      </div>
      <div class="col-lg-3 col-md-3 mb-2 mb-md-0">
        <select id="category-filter" class="form-control">
          <option value="">All Categories</option>
          <?php
            // Fetch unique categories from marketplace
            $cat_sql = "SELECT DISTINCT category FROM marketplace WHERE category IS NOT NULL AND category != '' AND status = 'available' ORDER BY category";
            $cat_result = mysqli_query($conn, $cat_sql);
            if ($cat_result) {
              while ($cat_row = mysqli_fetch_assoc($cat_result)) {
                echo '<option value="' . htmlspecialchars($cat_row['category']) . '">' . htmlspecialchars($cat_row['category']) . '</option>';
              }
            }
          ?>
        </select>
      </div>
      <div class="col-lg-4 col-md-3 text-md-end">
        <ul class="nav nav-pills justify-content-md-end justify-content-start" id="marketplaceTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active me-2" id="buy-tab" data-bs-toggle="pill" data-bs-target="#buy" type="button" role="tab" aria-controls="buy" aria-selected="true">Buy</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="sell-tab" data-bs-toggle="pill" data-bs-target="#sell" type="button" role="tab" aria-controls="sell" aria-selected="false">Sell</button>
          </li>
        </ul>
      </div>
    </div>

    <div class="tab-content" id="marketplaceTabsContent">
      <!-- BUY TAB -->
      <div class="tab-pane fade show active" id="buy" role="tabpanel" aria-labelledby="buy-tab">
        <div class="row">
          <?php if (!empty($buy_rows)): ?>
            <?php foreach ($buy_rows as $row): ?>
              <?php
                $listing_id = intval($row['id']);
                $sql_images = "SELECT image_path FROM marketplace_images WHERE marketplace_id = ? ORDER BY id ASC LIMIT 1";
                $img_stmt = mysqli_prepare($conn, $sql_images);
                $main_image = 'placeholder.png';
                if ($img_stmt) {
                    mysqli_stmt_bind_param($img_stmt, 'i', $listing_id);
                    mysqli_stmt_execute($img_stmt);
                    $img_res = mysqli_stmt_get_result($img_stmt);
                    if ($img_res && $img_row = mysqli_fetch_assoc($img_res)) {
                        $main_image = 'marketplace_images/' . $img_row['image_path'];
                    }
                    mysqli_stmt_close($img_stmt);
                }
              ?>
              <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="glass-card" 
                     data-title="<?php echo htmlspecialchars(strtolower($row['title'])); ?>"
                     data-description="<?php echo htmlspecialchars(strtolower($row['description'] ?? '')); ?>"
                     data-category="<?php echo htmlspecialchars(strtolower($row['category'] ?? '')); ?>"
                     data-location="<?php echo htmlspecialchars(strtolower($row['location'] ?? '')); ?>">
                  <div class="product-image-container">
                    <img src="<?php echo htmlspecialchars($main_image); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                    <span class="product-badge"><?php echo htmlspecialchars($row['condition'] ?? 'New'); ?></span>
                  </div>
                  <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                    <?php if (!empty($row['price']) || $row['price'] === '0' || $row['price'] === 0): ?>
                      <div class="price-tag">₱<?php echo number_format((float)$row['price'], 2); ?></div>
                    <?php endif; ?>
                    <div class="product-meta">
                      <?php if (!empty($row['category'])): ?>
                        <span class="meta-item">
                          <i class="bi bi-tag-fill"></i>
                          <?php echo htmlspecialchars($row['category']); ?>
                        </span>
                      <?php endif; ?>
                      <?php if (!empty($row['location'])): ?>
                        <span class="meta-item">
                          <i class="bi bi-geo-alt-fill"></i>
                          <?php echo htmlspecialchars($row['location']); ?>
                        </span>
                      <?php endif; ?>
                    </div>
                    <a href="view_listing.php?id=<?php echo intval($row['id']); ?>" class="btn btn-login w-100 mt-auto">
                      <i class="bi bi-eye-fill me-2"></i>View Details
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12">
              <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h4>No Listings Yet</h4>
                <p>Be the first to add an item to the marketplace!</p>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- SELL TAB -->
      <div class="tab-pane fade" id="sell" role="tabpanel" aria-labelledby="sell-tab">
        <div class="row mb-4">
          <div class="col-12 text-end">
            <button id="add-listing-btn" class="btn btn-login">
              <i class="bi bi-plus-circle me-2"></i>Add New Listing
            </button>
          </div>
        </div>

        <div class="row">
          <?php if (!empty($sell_rows)): ?>
            <?php foreach ($sell_rows as $row): ?>
              <?php
                $images = [];
                if (!empty($row['images'])) $images = explode(',', $row['images']);
                $main_image = !empty($images[0]) ? 'marketplace_images/' . $images[0] : 'placeholder.png';
                $statusClass = $row['status'] === 'sold' ? 'sold' : '';
              ?>
              <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="glass-card">
                  <div class="product-image-container">
                    <img src="<?php echo htmlspecialchars($main_image); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                    <span class="product-badge <?php echo $statusClass; ?>">
                      <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                    </span>
                  </div>
                  <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                    <p class="truncate"><?php echo htmlspecialchars($row['description']); ?></p>
                    <?php if (!empty($row['price']) || $row['price'] === '0' || $row['price'] === 0): ?>
                      <div class="price-tag">₱<?php echo number_format((float)$row['price'], 2); ?></div>
                    <?php endif; ?>
                    <div class="product-meta">
                      <span class="meta-item">
                        <i class="bi bi-box-seam"></i>
                        <?php echo htmlspecialchars($row['condition']); ?>
                      </span>
                    </div>
                    <div class="mt-auto">
                      <button class="btn btn-secondary btn-sm w-100 mb-2 edit-btn" data-id="<?php echo intval($row['id']); ?>">
                        <i class="bi bi-pencil-fill me-1"></i>Edit
                      </button>
                      <button class="btn btn-danger btn-sm w-100 delete-btn" data-id="<?php echo intval($row['id']); ?>">
                        <i class="bi bi-trash-fill me-1"></i>Delete
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12">
              <div class="empty-state">
                <i class="bi bi-shop"></i>
                <h4>No Listings Yet</h4>
                <p>Click "Add New Listing" to start selling your items!</p>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

  </div>
</section>

<footer class="bg-dark text-white text-center py-3">
  <p>&copy; 2025 Barrio. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<?php if ($show_swal): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Listing Added!',
  text: 'Your item has been successfully added to the marketplace.',
  confirmButtonColor: '#3085d6',
  confirmButtonText: 'OK'
});
</script>
<?php endif; ?>

<?php if ($show_deleted): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Listing Deleted',
  text: 'Your marketplace listing has been removed.',
  confirmButtonColor: '#3085d6'
});
</script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Utility: escape HTML (for client-side insertion)
  function escapeHtml(unsafe) {
    if (unsafe === null || unsafe === undefined) return '';
    return String(unsafe)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  // Build thumbnail HTML for either existing or temp images
  function thumbHtml({id = null, src = '', filename = null, existing = true, tempIndex = null}) {
    if (existing && id) {
      return `
        <div class="edit-image-wrapper" draggable="true" data-id="${id}">
          <button type="button" class="remove-image-btn" data-remove="${id}">×</button>
          <img src="${src}" alt="${escapeHtml(filename || '')}">
        </div>
      `;
    } else {
      return `
        <div class="edit-image-wrapper" draggable="true" data-temp="${tempIndex}">
          <button type="button" class="remove-image-btn" data-temp-remove="${tempIndex}">×</button>
          <img src="${src}" alt="${escapeHtml(filename || '')}">
        </div>
      `;
    }
  }

  // Drag helper: return the element after which to insert
  function getDragAfterElement(container, x) {
    const draggableElements = [...container.querySelectorAll('.edit-image-wrapper:not(.dragging)')];
    let closest = { offset: Number.NEGATIVE_INFINITY, element: null };
    for (const child of draggableElements) {
      const box = child.getBoundingClientRect();
      const offset = x - box.left - box.width / 2;
      if (offset < 0 && offset > closest.offset) {
        closest = { offset: offset, element: child };
      }
    }
    return closest.element;
  }

  // DELETE buttons (use data-id): confirm then redirect (you can change to POST in delete_listing.php)
  document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function () {
      const listingId = this.getAttribute('data-id');
      if (!listingId) return;
      Swal.fire({
        title: 'Are you sure?',
        text: "This item will be permanently deleted.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) {
          // Note: recommended to change to POST in delete_listing.php
          window.location.href = "delete_listing.php?id=" + encodeURIComponent(listingId);
        }
      });
    });
  });

  // EDIT listing handling (delegated event binding)
  document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.dataset.id;
      if (!id) return;

      fetch('get_marketplace.php?id=' + encodeURIComponent(id))
        .then(r => r.json())
        .then(data => {
          if (!data.success) {
            Swal.fire('Error', data.message || 'Could not load listing', 'error');
            return;
          }
          const listing = data.listing || {};
          const images = data.images || []; // expected: array of {id, image_path, filename}

          // We'll use unique IDs inside the modal to avoid collisions
          const scrollId = 'mp-image-scroll-edit';
          const inputId = 'mp-new-images-edit';

          let newDT = new DataTransfer(); // for new images

          Swal.fire({
            title: 'Edit Marketplace Listing',
            html: `
              <form id="edit-marketplace-form" enctype="multipart/form-data" class="text-start">
                <input type="hidden" name="id" value="${escapeHtml(listing.id)}">
                <div class="mb-2 form-group">
                  <label class="form-label">Title</label>
                  <input name="title" class="form-control" required maxlength="255" value="${escapeHtml(listing.title || '')}">
                </div>
                <div class="mb-2 form-group">
                  <label class="form-label">Description</label>
                  <textarea name="description" class="form-control" rows="3" required>${escapeHtml(listing.description || '')}</textarea>
                </div>
                <div class="row">
                  <div class="col-md-4 mb-2 form-group">
                    <label class="form-label">Price</label>
                    <input name="price" type="number" class="form-control" step="0.01" value="${listing.price !== null ? escapeHtml(listing.price) : ''}">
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
                  <div id="${scrollId}" class="mp-image-scroll" tabindex="0" style="outline:none;"></div>
                  <div class="mt-2">
                    <label class="form-label">Add new images</label>
                    <input id="${inputId}" name="new_images[]" type="file" class="form-control" multiple accept="image/*">
                    <small class="form-text text-muted">Max 5MB per image. Allowed: JPG, PNG, GIF.</small>
                  </div>
                </div>
              </form>
            `,
            width: 900,
            showCancelButton: true,
            confirmButtonText: 'Update',
            willOpen: () => {
              const popup = Swal.getPopup();
              const scroll = popup.querySelector('#' + scrollId);
              const newFilesInput = popup.querySelector('#' + inputId);

              // render existing images
              images.forEach(img => {
                // image_path expected to be a relative path or URL
                scroll.insertAdjacentHTML('beforeend', thumbHtml({id: img.id, src: img.image_path, filename: img.filename, existing: true}));
              });

              // when adding new files
              newFilesInput.addEventListener('change', function() {
                // add to DataTransfer (newDT)
                for (let i = 0; i < newFilesInput.files.length; i++) {
                  newDT.items.add(newFilesInput.files[i]);
                }
                newFilesInput.files = newDT.files;

                // remove previous temp previews and render fresh
                Array.from(scroll.querySelectorAll('.edit-image-wrapper[data-temp]')).forEach(el => el.remove());

                for (let i = 0; i < newFilesInput.files.length; i++) {
                  const f = newFilesInput.files[i];
                  const reader = new FileReader();
                  reader.onload = function(e) {
                    scroll.insertAdjacentHTML('beforeend', thumbHtml({id: null, src: e.target.result, filename: f.name, existing: false, tempIndex: i}));
                  };
                  reader.readAsDataURL(f);
                }
              });

              // clicks inside scroll (remove buttons)
              scroll.addEventListener('click', function(ev) {
                const btn = ev.target.closest('.remove-image-btn');
                if (!btn) return;
                const wrapper = btn.closest('.edit-image-wrapper');
                if (!wrapper) return;
                if (wrapper.dataset.id) {
                  // mark existing for removal
                  wrapper.classList.add('removed');
                  wrapper.dataset.toRemove = '1';
                  wrapper.style.opacity = '0.45';
                  wrapper.style.pointerEvents = 'none';
                  const rb = wrapper.querySelector('.remove-image-btn');
                  if (rb) rb.style.display = 'none';
                } else if (wrapper.dataset.temp) {
                  const tempIndex = parseInt(wrapper.dataset.temp, 10);
                  const current = Array.from(newDT.files);
                  const dt2 = new DataTransfer();
                  current.forEach((f, idx) => { if (idx !== tempIndex) dt2.items.add(f); });
                  newDT = dt2;
                  newFilesInput.files = newDT.files;
                  wrapper.remove();
                  // reindex remaining data-temp values
                  Array.from(scroll.querySelectorAll('.edit-image-wrapper[data-temp]')).forEach((el, idx) => el.dataset.temp = idx);
                }
              });

              // drag & drop handlers
              let dragEl = null;
              scroll.addEventListener('dragstart', e => {
                const t = e.target.closest('.edit-image-wrapper');
                if (!t) return;
                dragEl = t;
                try { e.dataTransfer.setData('text/plain', 'drag'); } catch (err) {}
                t.classList.add('dragging');
              });
              scroll.addEventListener('dragover', e => {
                e.preventDefault();
                const afterEl = getDragAfterElement(scroll, e.clientX);
                const dragging = scroll.querySelector('.dragging');
                if (!dragging) return;
                if (afterEl == null) scroll.appendChild(dragging);
                else scroll.insertBefore(dragging, afterEl);
              });
              scroll.addEventListener('drop', e => { e.preventDefault(); if (dragEl) dragEl.classList.remove('dragging'); dragEl = null; });
              scroll.addEventListener('dragend', e => { const dragging = scroll.querySelector('.dragging'); if (dragging) dragging.classList.remove('dragging'); });
            },
            preConfirm: () => {
              const popup = Swal.getPopup();
              const form = popup.querySelector('#edit-marketplace-form');
              const fd = new FormData(form);

              // collect removed existing images
              Array.from(popup.querySelectorAll('.edit-image-wrapper[data-id][data-to-remove="1"]')).forEach(el => {
                fd.append('removed_images[]', el.dataset.id);
              });

              // current order of existing images (in DOM order)
              Array.from(popup.querySelectorAll('#' + 'mp-image-scroll-edit' + ' .edit-image-wrapper')).forEach(el => {
                if (el.dataset.id && el.dataset.toRemove !== '1') {
                  fd.append('image_order[]', el.dataset.id);
                }
              });

              // append new images from input
              // NOTE: new images are already included by new FormData(form) because the file input
              // (name="new_images[]") is part of the form. Do NOT append them again to avoid duplicates.
              // const newFilesInput = popup.querySelector('#' + 'mp-new-images-edit');
              // for (let i = 0; i < newFilesInput.files.length; i++) fd.append('new_images[]', newFilesInput.files[i]);

              if (!fd.get('title') || fd.get('title').toString().trim() === '') {
                Swal.showValidationMessage('Title is required');
                return false;
              }

              return fetch('update_marketplace.php', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => { if (!res.success) throw new Error(res.message || 'Update failed'); return res; })
                .catch(err => { Swal.showValidationMessage('Request failed: ' + err); });
            }
          }).then(result => {
            if (result.isConfirmed) {
              Swal.fire('Updated!', 'Listing updated successfully.', 'success').then(() => location.reload());
            }
          });
        })
        .catch(err => {
          console.error(err);
          Swal.fire('Error', 'Unable to load listing', 'error');
        });
    });
  });

  // ADD listing button
  const addBtn = document.getElementById('add-listing-btn');
  if (addBtn) {
    addBtn.addEventListener('click', function () {
      const scrollId = 'mp-image-scroll-add';
      const inputId = 'mp-new-images-add';
      let newDT = new DataTransfer();

      Swal.fire({
        title: 'Add New Listing',
        html: `
          <form id="add-marketplace-form" enctype="multipart/form-data" class="text-start">
            <div class="mb-2 form-group">
              <label class="form-label">Title</label>
              <input name="title" class="form-control" required maxlength="255">
            </div>
            <div class="mb-2 form-group">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>
            <div class="row">
              <div class="col-md-4 mb-2 form-group">
                <label class="form-label">Price</label>
                <input name="price" type="number" class="form-control" step="0.01">
              </div>
              <div class="col-md-4 mb-2 form-group">
                <label class="form-label">Category</label>
                <input name="category" class="form-control" maxlength="100">
              </div>
              <div class="col-md-4 mb-2 form-group">
                <label class="form-label">Condition</label>
                <select name="condition" class="form-control" required>
                  <option value="New">New</option>
                  <option value="Used - Like New">Used - Like New</option>
                  <option value="Used - Good">Used - Good</option>
                  <option value="Used - Fair">Used - Fair</option>
                </select>
              </div>
            </div>
            <div class="mb-2 form-group">
              <label class="form-label">Location</label>
              <input name="location" class="form-control" maxlength="255">
            </div>

            <div class="mb-3 form-group">
              <label class="form-label">Images (drag to reorder)</label>
              <div id="${scrollId}" class="mp-image-scroll" tabindex="0" style="outline:none;"></div>
              <div class="mt-2">
                <label class="form-label">Add images</label>
                <input id="${inputId}" name="new_images[]" type="file" class="form-control" multiple accept="image/*">
                <small class="form-text text-muted">Max 5MB per image. Allowed: JPG, PNG, GIF.</small>
              </div>
            </div>
          </form>
        `,
        width: 900,
        showCancelButton: true,
        confirmButtonText: 'Add Listing',
        willOpen: () => {
          const popup = Swal.getPopup();
          const scroll = popup.querySelector('#' + scrollId);
          const newFilesInput = popup.querySelector('#' + inputId);

          // change handler for new files
          newFilesInput.addEventListener('change', function () {
            for (let i = 0; i < newFilesInput.files.length; i++) newDT.items.add(newFilesInput.files[i]);
            newFilesInput.files = newDT.files;

            Array.from(scroll.querySelectorAll('.edit-image-wrapper[data-temp]')).forEach(el => el.remove());

            for (let i = 0; i < newFilesInput.files.length; i++) {
              const f = newFilesInput.files[i];
              const reader = new FileReader();
              reader.onload = function (e) {
                scroll.insertAdjacentHTML('beforeend', thumbHtml({id:null, src:e.target.result, filename:f.name, existing:false, tempIndex:i}));
              };
              reader.readAsDataURL(f);
            }
          });

          // remove button
          scroll.addEventListener('click', function(ev) {
            const btn = ev.target.closest('.remove-image-btn');
            if (!btn) return;
            const wrapper = btn.closest('.edit-image-wrapper');
            if (!wrapper) return;
            if (wrapper.dataset.temp) {
              const tempIndex = parseInt(wrapper.dataset.temp, 10);
              const current = Array.from(newDT.files);
              const dt2 = new DataTransfer();
              current.forEach((f, idx) => { if (idx !== tempIndex) dt2.items.add(f); });
              newDT = dt2;
              newFilesInput.files = newDT.files;
              wrapper.remove();
              // reindex
              Array.from(scroll.querySelectorAll('.edit-image-wrapper[data-temp]')).forEach((el, idx) => el.dataset.temp = idx);
            }
          });

          // drag & drop
          let dragEl = null;
          scroll.addEventListener('dragstart', e => {
            const t = e.target.closest('.edit-image-wrapper');
            if (!t) return;
            dragEl = t;
            try { e.dataTransfer.setData('text/plain', 'drag'); } catch (err) {}
            t.classList.add('dragging');
          });
          scroll.addEventListener('dragover', e => {
            e.preventDefault();
            const afterEl = getDragAfterElement(scroll, e.clientX);
            const dragging = scroll.querySelector('.dragging');
            if (!dragging) return;
            if (afterEl == null) scroll.appendChild(dragging);
            else scroll.insertBefore(dragging, afterEl);
          });
          scroll.addEventListener('drop', e => { e.preventDefault(); if (dragEl) dragEl.classList.remove('dragging'); dragEl = null; });
          scroll.addEventListener('dragend', e => { const dragging = scroll.querySelector('.dragging'); if (dragging) dragging.classList.remove('dragging'); });
        },
        preConfirm: () => {
          const popup = Swal.getPopup();
          const form = popup.querySelector('#add-marketplace-form');
          const fd = new FormData(form);

          // collect image order (by data-temp index)
          const orderEls = popup.querySelectorAll('#' + scrollId + ' .edit-image-wrapper');
          orderEls.forEach(el => {
            if (el.dataset.temp) fd.append('image_order[]', el.dataset.temp);
          });

          // NOTE: the file input is part of the form so FormData(form) already contains new_images[].
          // Do not append files again here.

          if (!fd.get('title') || fd.get('title').toString().trim() === '') {
            Swal.showValidationMessage('Title is required');
            return false;
          }

          return fetch('add_listing.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => { if (!res.success) throw new Error(res.message || 'Add failed'); return res; })
            .catch(err => { Swal.showValidationMessage('Request failed: ' + err); });
        }
      }).then(result => {
        if (result.isConfirmed) {
          Swal.fire('Added!', 'Listing added successfully.', 'success').then(() => location.reload());
        }
      });
    });
  }

}); // DOMContentLoaded

// Live Search and Category Filter for Marketplace
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('search-buy');
  const categoryFilter = document.getElementById('category-filter');
  const marketplaceCards = document.querySelectorAll('#buy .glass-card');

  function filterMarketplace() {
    const searchValue = searchInput.value.toLowerCase().trim();
    const categoryValue = categoryFilter.value.toLowerCase().trim();

    marketplaceCards.forEach(card => {
      const title = card.getAttribute('data-title') || '';
      const description = card.getAttribute('data-description') || '';
      const category = card.getAttribute('data-category') || '';
      const location = card.getAttribute('data-location') || '';

      // Check if search matches
      const matchesSearch = !searchValue || 
                           title.includes(searchValue) || 
                           description.includes(searchValue) ||
                           category.includes(searchValue) ||
                           location.includes(searchValue);

      // Check if category matches
      const matchesCategory = !categoryValue || category === categoryValue;

      // Show/hide card based on both filters
      if (matchesSearch && matchesCategory) {
        card.closest('.col-xl-3, .col-lg-4, .col-md-6').style.display = '';
      } else {
        card.closest('.col-xl-3, .col-lg-4, .col-md-6').style.display = 'none';
      }
    });

    // Check if any results are visible
    const visibleCards = Array.from(marketplaceCards).filter(card => 
      card.closest('.col-xl-3, .col-lg-4, .col-md-6').style.display !== 'none'
    );

    // Show/hide empty state
    const buyTab = document.getElementById('buy');
    let emptyState = buyTab.querySelector('.empty-state');
    
    if (visibleCards.length === 0 && !emptyState) {
      // Create empty state if it doesn't exist
      const rowDiv = buyTab.querySelector('.row');
      const emptyDiv = document.createElement('div');
      emptyDiv.className = 'col-12';
      emptyDiv.innerHTML = `
        <div class="empty-state">
          <i class="bi bi-search"></i>
          <h4>No Results Found</h4>
          <p>Try adjusting your search or filter criteria</p>
        </div>
      `;
      rowDiv.appendChild(emptyDiv);
    } else if (visibleCards.length > 0 && emptyState) {
      emptyState.closest('.col-12').remove();
    }
  }

  // Add event listeners
  if (searchInput) {
    searchInput.addEventListener('keyup', filterMarketplace);
  }

  if (categoryFilter) {
    categoryFilter.addEventListener('change', filterMarketplace);
  }
});
</script>

<?php
// include chatbot (put outside <script> tag). If this outputs JS, ensure it's valid.
include_once '../includes/chatbot.php';
?>

</body>
</html>
