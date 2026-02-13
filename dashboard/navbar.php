<?php
// ensure session and load user info
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$fname = isset($_SESSION['fname']) ? $_SESSION['fname'] : '';
$lname = isset($_SESSION['lname']) ? $_SESSION['lname'] : '';
$role  = isset($_SESSION['role']) ? $_SESSION['role'] : '';
?>

<header>
    <nav class="navbar navbar-expand-lg fixed-top navbar-scrolled">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <img src="../images/logo.png" class="logo" alt="Logo">
                Barrio Portal
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse align-items-center" id="navMenu">
                <ul class="navbar-nav ms-auto gap-3 align-items-center">
                    <li class="nav-item"><a class="nav-link" href="announcements.php">Announcements</a></li>
                    <li class="nav-item"><a class="nav-link" href="marketplace.php">Marketplace</a></li>
                    <li class="nav-item"><a class="nav-link" href="news.php">News</a></li>

                    <!-- Others Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="othersMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Others
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="othersMenu">
                            <li><a class="dropdown-item" href="faq.php">FAQs</a></li>
                            <?php if ($role !== 'official'): ?>
                                <li><a class="dropdown-item" href="certificates.php">Certificates</a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="fundraising.php">Fundraising</a></li>
                        </ul>
                    </li>

                    <!-- Notification Bell Icon -->
                    <li class="nav-item dropdown">
                        <a class="nav-link position-relative" href="#" id="notificationMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell-fill" style="font-size: 1.3rem;"></i>
                            <span id="notification-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationMenu" style="min-width: 320px; max-height: 400px; overflow-y: auto;">
                            <li class="dropdown-header fw-bold d-flex justify-content-between align-items-center">
                                <span>Notifications</span>
                                <button onclick="clearAllNotifications()" class="btn btn-sm btn-link text-danger p-0" title="Clear all notifications" style="font-size: 1.1rem;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <div id="notification-list">
                                <li class="dropdown-item text-muted text-center">Loading...</li>
                            </div>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-center text-primary fw-semibold" href="javascript:void(0)" onclick="markAllAsRead()">Mark all as read</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userMenu"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php
                        $profile_pic_src = '../images/default.jpg'; 
                        if (!empty($_SESSION['profile_pic']) && file_exists(__DIR__ . '/' . $_SESSION['profile_pic'])) {
                            $profile_pic_src = $_SESSION['profile_pic'];
                        }
                        ?>
                        <img src="<?= htmlspecialchars($profile_pic_src); ?>" alt="Profile Picture" class="profile-pic-small me-2">
                        <!-- show full name on medium+ screens -->
                        <span class="me-2 d-none d-md-inline"><?= htmlspecialchars(trim($fname . ' ' . $lname)); ?></span>
                        <i class="fas fa-caret-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                            <li><a class="dropdown-item" href="messages.php" style="position: relative;">
                                Messages 
                                <span id="unread-badge" class="badge bg-danger" style="display:none;">0</span>
                                <span id="unread-dot" class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle" style="display:none;">
                                    <span class="visually-hidden">New messages</span>
                                </span>
                            </a></li>
                            <?php if ($role === 'official'): ?>
                                <li><a class="dropdown-item" href="../admin/admin.php">Admin Panel</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="../logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<?php
// Add client-side notification prompt script for non-official users.
// This checks a small JSON queue written by add_announcement.php and asks browsers once per unseen announcement.
if ($role !== 'official'):
?>
<script>
(function(){
    if (!('Notification' in window)) return;
    // fetch notification queue (no-cache)
    fetch('/Barrio/data/notify_announcements.json', {cache: 'no-store'})
        .then(resp => {
            if (!resp.ok) return [];
            return resp.json();
        })
        .then(ids => {
            if (!Array.isArray(ids) || ids.length === 0) return;
            // local seen list
            let seen = [];
            try { seen = JSON.parse(localStorage.getItem('seen_notify_announcements') || '[]'); } catch(e) { seen = []; }
            const unseen = ids.filter(id => !seen.includes(id));
            if (unseen.length === 0) return;

            // request permission once for all unseen announcement(s)
            Notification.requestPermission().then(function(permission){
                // mark as seen regardless of permission outcome so users aren't repeatedly prompted
                unseen.forEach(id => {
                    if (permission === 'granted') {
                        try {
                            const n = new Notification('New Announcement', {
                                body: 'A new announcement was posted. Click to view.',
                                tag: 'announcement-' + id
                            });
                            n.onclick = function () {
                                window.open('/Barrio/dashboard/announcements.php', '_blank');
                                window.focus();
                            };
                        } catch (err) {
                            // ignore notification creation errors
                            console.error(err);
                        }
                    }
                    seen.push(id);
                });
                // persist seen ids
                localStorage.setItem('seen_notify_announcements', JSON.stringify(Array.from(new Set(seen))));
            }).catch(() => {
                // if requestPermission throws, still mark as seen to avoid repeat attempts
                unseen.forEach(id => seen.push(id));
                localStorage.setItem('seen_notify_announcements', JSON.stringify(Array.from(new Set(seen))));
            });
        })
        .catch(() => {
            // fail silently
        });
})();
</script>
<?php endif; ?>

<!-- Notifications updater -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Helper to get read announcements from localStorage
function getReadAnnouncements() {
    try {
        const read = localStorage.getItem('read_announcements');
        return read ? JSON.parse(read) : [];
    } catch (e) {
        return [];
    }
}

// Helper to mark announcement as read
function markAnnouncementRead(announcementId) {
    const readList = getReadAnnouncements();
    if (!readList.includes(announcementId)) {
        readList.push(announcementId);
        localStorage.setItem('read_announcements', JSON.stringify(readList));
    }
}

function updateNotifications() {
    fetch('get_notifications.php')
        .then(r => r.json())
        .then(data => {
            const badge = document.getElementById('notification-badge');
            const list = document.getElementById('notification-list');
            
            if (data.success) {
                const readAnnouncements = getReadAnnouncements();
                
                // Filter out read announcements and update their is_read status
                let unreadAnnouncementCount = 0;
                if (data.announcements) {
                    data.announcements.forEach(ann => {
                        ann.is_read = readAnnouncements.includes(ann.id);
                        if (!ann.is_read) unreadAnnouncementCount++;
                    });
                }
                
                const totalCount = data.unread_messages + unreadAnnouncementCount;
                
                // Update badge
                if (totalCount > 0) {
                    badge.textContent = totalCount > 99 ? '99+' : totalCount;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
                
                // Build notification list
                let html = '';
                
                // Add announcement notifications
                if (data.announcements && data.announcements.length > 0) {
                    data.announcements.forEach(ann => {
                        html += `
                            <li>
                                <a class="dropdown-item py-2 ${ann.is_read ? '' : 'bg-light'}" 
                                   href="view_announcement.php?id=${ann.id}" 
                                   onclick="markAnnouncementRead(${ann.id})">
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-megaphone-fill text-primary me-2"></i>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold">${ann.what}</div>
                                            <small class="text-muted">${ann.time_ago}</small>
                                        </div>
                                        ${!ann.is_read ? '<span class="badge bg-primary ms-2">New</span>' : ''}
                                    </div>
                                </a>
                            </li>
                        `;
                    });
                }
                
                // Add message notifications
                if (data.messages && data.messages.length > 0) {
                    data.messages.forEach(msg => {
                        html += `
                            <li>
                                <a class="dropdown-item py-2 bg-light" href="messages.php?conversation_id=${msg.conversation_id}">
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-chat-dots-fill text-success me-2"></i>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold">${msg.sender_name}</div>
                                            <small class="text-muted">${msg.preview}</small>
                                        </div>
                                        <span class="badge bg-success ms-2">New</span>
                                    </div>
                                </a>
                            </li>
                        `;
                    });
                }
                
                if (html === '') {
                    html = '<li class="dropdown-item text-muted text-center">No new notifications</li>';
                }
                
                list.innerHTML = html;
            }
        })
        .catch(err => console.error('Failed to load notifications:', err));
}

function markAllAsRead() {
    // Mark all messages as read on server
    fetch('mark_notifications_read.php', { method: 'POST' })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                // Mark all announcements as read in localStorage
                fetch('get_notifications.php')
                    .then(r => r.json())
                    .then(notifData => {
                        if (notifData.success && notifData.announcements) {
                            const readList = getReadAnnouncements();
                            notifData.announcements.forEach(ann => {
                                if (!readList.includes(ann.id)) {
                                    readList.push(ann.id);
                                }
                            });
                            localStorage.setItem('read_announcements', JSON.stringify(readList));
                        }
                        updateNotifications();
                    });
            }
        });
}

function clearAllNotifications() {
    // Show SweetAlert confirmation dialog
    Swal.fire({
        title: 'Clear All Notifications?',
        text: "This will permanently dismiss all current notifications.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, clear all!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Clear all notifications on server (messages + announcements)
            fetch('mark_notifications_read.php', { method: 'POST' })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        // Clear localStorage read announcements (no longer needed)
                        localStorage.removeItem('read_announcements');
                        
                        // Update UI immediately
                        const badge = document.getElementById('notification-badge');
                        const list = document.getElementById('notification-list');
                        
                        badge.style.display = 'none';
                        list.innerHTML = '<li class="dropdown-item text-muted text-center">No new notifications</li>';
                        
                        // Show SweetAlert success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Cleared!',
                            text: 'All notifications have been cleared successfully!',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Failed to clear notifications. Please try again.'
                        });
                    }
                })
                .catch(err => {
                    console.error('Failed to clear notifications:', err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred while clearing notifications.'
                    });
                });
        }
    });
}

// Update on load and every 30 seconds
updateNotifications();
setInterval(updateNotifications, 30000);
</script>

<!-- Unread messages badge updater -->
<script>
function updateUnreadCount() {
    fetch('get_unread_count.php')
        .then(r => r.json())
        .then(data => {
            const badge = document.getElementById('unread-badge');
            const dot = document.getElementById('unread-dot');
            
            if (data.success && data.count > 0) {
                if (badge) {
                    badge.textContent = data.count;
                    badge.style.display = 'inline-block';
                }
                if (dot) {
                    dot.style.display = 'block';
                }
            } else {
                if (badge) badge.style.display = 'none';
                if (dot) dot.style.display = 'none';
            }
        });
}

// Update on load and every 30 seconds
updateUnreadCount();
setInterval(updateUnreadCount, 30000);
</script>
