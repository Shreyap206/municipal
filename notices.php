<?php
session_start();

// Dummy Data to showcase the UI as requested
$announcements = [
    [
        'title' => 'Main Road Expansion Project',
        'category' => 'Road Closures',
        'desc' => 'The main market road will be partially closed from 10 PM to 6 AM due to the ongoing road expansion and maintenance project. Alternate routes are clearly marked.',
        'date' => date('d M Y', strtotime('-1 day')),
        'icon' => 'fa-road-barrier',
        'badge_color' => 'danger',
        'is_latest' => true
    ],
    [
        'title' => 'Free Health & Eye Checkup Camp',
        'category' => 'Health Camps',
        'desc' => 'A free health and eye checkup camp will be organized at the Municipal Hospital Block A. All citizens are encouraged to attend and receive preventive care.',
        'date' => date('d M Y', strtotime('-2 days')),
        'icon' => 'fa-suitcase-medical',
        'badge_color' => 'success',
        'is_latest' => false
    ],
    [
        'title' => 'New Subsidy for Solar Panels',
        'category' => 'Government Schemes',
        'desc' => 'The municipality has announced a 40% subsidy for residential buildings installing rooftop solar panels. Apply through the local administration office before the end of the month.',
        'date' => date('d M Y', strtotime('-5 days')),
        'icon' => 'fa-solar-panel',
        'badge_color' => 'primary',
        'is_latest' => false
    ],
    [
        'title' => 'Upcoming Public Holiday',
        'category' => 'Public Holidays',
        'desc' => 'All municipal administration offices will remain closed this Friday on account of the state public holiday. Emergency water and sanitation lines will remain active.',
        'date' => date('d M Y', strtotime('-7 days')),
        'icon' => 'fa-calendar-day',
        'badge_color' => 'info',
        'is_latest' => false
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notice Board | Digital Municipal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --sidebar-width: 250px;
            --primary: #1f4b8f;
            --secondary: #2e6bdc;
            --bg-light: #f4f7f6;
            --text-dark: #2b3a4a;
            --muted: #6c757d;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            color: var(--text-dark);
        }

        /* --- SIDEBAR AND TOPBAR (Reused structurally) --- */
        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding-top: 15px;
            z-index: 1050;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .sidebar-brand {
            font-size: 1.25rem; font-weight: 800; padding: 15px 20px;
            display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px; color: white; text-decoration: none;
        }
        .sidebar-nav { list-style: none; padding: 0; margin: 0; }
        .sidebar-nav li { padding: 5px 15px; }
        .sidebar-nav a {
            display: flex; align-items: center; padding: 12px 15px; color: rgba(255,255,255,0.85);
            text-decoration: none; border-radius: 8px; transition: 0.3s; font-weight: 500;
        }
        .sidebar-nav a i { width: 25px; font-size: 1.1rem; }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: rgba(255,255,255,0.15); color: white; transform: translateX(5px);
        }
        
        .main-content {
            margin-left: var(--sidebar-width); padding: 0; min-height: 100vh; display: flex; flex-direction: column;
            transition: 0.3s;
        }
        .topbar {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.03); position: sticky; top: 0; z-index: 1040;
        }
        .topbar-user { display: flex; align-items: center; font-weight: 600; color: #495057; }
        .user-avatar {
            width: 40px; height: 40px; border-radius: 50%; background: var(--secondary);
            color: white; display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; margin-right: 12px;
        }

        /* --- NOTICE BOARD SPECIFIC STYLES --- */
        .notice-container {
            padding: 40px;
            flex: 1;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }
        
        .page-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .page-header h2 {
            font-weight: 800;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .page-header p {
            color: var(--muted);
            font-size: 1.1rem;
            margin-top: 5px;
            margin-bottom: 0;
            padding-left: 45px;
        }

        /* Search & Filter Bar */
        .filter-section {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 35px;
            border-top: 4px solid var(--secondary);
        }

        .search-icon-wrapper {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
        }

        .search-input {
            padding-left: 45px;
            border-radius: 8px;
            border: 1px solid #ced4da;
            transition: 0.3s;
        }
        
        .search-input:focus {
            box-shadow: 0 0 0 0.25rem rgba(31, 75, 143, 0.25);
            border-color: var(--primary);
        }

        .filter-select {
            border-radius: 8px;
            border: 1px solid #ced4da;
            cursor: pointer;
        }

        /* Notice Cards */
        .notice-card {
            background: white;
            border-radius: 12px;
            padding: 25px 30px;
            margin-bottom: 20px;
            border: none;
            border-left: 5px solid transparent;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
            position: relative;
            cursor: pointer;
        }

        .notice-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.1);
        }

        .card-latest {
            border-left-color: var(--secondary);
            background: linear-gradient(90deg, #f8faff 0%, white 25%);
        }

        .latest-badge {
            position: absolute;
            top: -12px;
            left: 25px;
            background: var(--secondary);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(46, 107, 220, 0.3);
            animation: pulse-border 2.5s infinite;
        }

        @keyframes pulse-border {
            0% { box-shadow: 0 0 0 0 rgba(46, 107, 220, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(46, 107, 220, 0); }
            100% { box-shadow: 0 0 0 0 rgba(46, 107, 220, 0); }
        }

        .notice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .notice-title {
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--text-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 15px;
            flex: 1;
        }

        .notice-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            background: #f1f3f5;
            color: var(--primary);
            flex-shrink: 0;
            box-shadow: 0 3px 8px rgba(0,0,0,0.05);
        }

        .notice-date {
            font-size: 0.95rem;
            color: var(--muted);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .notice-desc {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
            margin-left: 63px; /* visual alignment under the text */
            font-size: 1rem;
        }

        .notice-footer {
            margin-left: 63px;
        }

        .cat-badge {
            font-size: 0.8rem;
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        /* Sidebar Quick Links (Inside Main Content) */
        .quick-categories {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            position: sticky;
            top: 100px;
        }

        .quick-categories h5 {
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .category-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .category-list li {
            margin-bottom: 10px;
        }

        .category-list a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 15px;
            background: #f8f9fa;
            border-radius: 8px;
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .category-list a:hover {
            background: #eef2f7;
            border-left-color: var(--primary);
            color: var(--primary);
        }
        
        .category-list a.active-cat {
            background: var(--primary);
            color: white;
            border-left-color: var(--primary);
        }

        .category-count {
            background: rgba(0,0,0,0.06);
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .category-list a.active-cat .category-count {
            background: rgba(255,255,255,0.2);
            color: white;
        }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
            .notice-desc, .notice-footer { margin-left: 0; }
            .notice-title { flex-direction: column; align-items: flex-start; margin-bottom: 15px;}
            .notice-icon { margin-bottom: 12px; }
            .notice-header { flex-direction: column; }
            .notice-date { margin-top: 10px; }
            .latest-badge { right: 20px; left: auto; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->



<nav class="sidebar pe-none d-lg-block">
    <a href="dashboard.php" class="sidebar-brand pe-auto">
        <i class="fa-solid fa-city me-2"></i> DIGITAL MUNICIPAL
    </a>
    <ul class="sidebar-nav pe-auto">
        <li>
            <a href="dashboard.php" <?php if(basename($_SERVER['PHP_SELF']) == 'dashboard.php') echo 'class="active"'; ?>><i class="fa-solid fa-house"></i> Dashboard</a>
        </li>
        <li>
            <a href="register_complaint.php" <?php if(basename($_SERVER['PHP_SELF']) == 'register_complaint.php') echo 'class="active"'; ?>><i class="fa-solid fa-pen-to-square"></i> Register Complaint</a>
        </li>
        <li>
            <a href="view_complaint.php" <?php if(basename($_SERVER['PHP_SELF']) == 'view_complaint.php') echo 'class="active"'; ?>><i class="fa-solid fa-clipboard-list"></i> My Complaints</a>
        </li>
        <li>
            <a href="pay_tax.php" <?php if(basename($_SERVER['PHP_SELF']) == 'pay_tax.php') echo 'class="active"'; ?>><i class="fa-solid fa-file-invoice-dollar"></i> Pay Tax</a>
        </li>
        <li>
            <a href="apply_permission.php" <?php if(basename($_SERVER['PHP_SELF']) == 'apply_permission.php') echo 'class="active"'; ?>><i class="fa-solid fa-file-signature"></i> Licenses & Permissions</a>
        </li>
        <li>
            <a href="apply_certificate.php" <?php if(in_array(basename($_SERVER['PHP_SELF']), ['apply_certificate.php', 'apply_income_certificate.php', 'apply_domicile_certificate.php', 'apply_bpl_certificate.php', 'register_birth_death.php', 'apply_marriage_certificate.php'])) echo 'class="active"'; ?>><i class="fa-solid fa-folder-tree"></i> Certificate Hub</a>
        </li>
        <li style="margin-top: 10px; margin-bottom: 5px; padding-left: 15px; font-size: 0.75rem; color: #a0aec0; text-transform: uppercase; font-weight: bold; letter-spacing: 1px;">Account & Support</li>
        <li>
            <a href="profile.php" <?php if(basename($_SERVER['PHP_SELF']) == 'profile.php') echo 'class="active"'; ?>><i class="fa-solid fa-user"></i> My Profile</a>
        </li>
        <?php
        $unread_count = 0;
        if(isset($_SESSION['user_id']) || isset($_SESSION['uid'])){
            $nav_uid = $_SESSION['user_id'] ?? $_SESSION['uid'];
            $notif_q = @mysqli_query($conn, "SELECT COUNT(*) as cnt FROM notifications WHERE user_id='$nav_uid' AND status='Unread'");
            if($notif_q){
                $notif_r = mysqli_fetch_assoc($notif_q);
                $unread_count = $notif_r['cnt'];
            }
        }
        ?>
        <li>
            <a href="notices.php" <?php if(basename($_SERVER['PHP_SELF']) == 'notices.php') echo 'class="active"'; ?>>
                <div class="d-flex w-100 align-items-center justify-content-between">
                    <div><i class="fa-solid fa-bell"></i> Notices</div>
                    <?php if($unread_count > 0): ?>
                        <span class="badge bg-danger rounded-pill"><?php echo $unread_count; ?></span>
                    <?php endif; ?>
                </div>
            </a>
        </li>
        <li>
            <a href="feedback.php" <?php if(basename($_SERVER['PHP_SELF']) == 'feedback.php') echo 'class="active"'; ?>><i class="fa-solid fa-comment-dots"></i> Feedback</a>
        </li>
        <li>
            <a href="faq.php" <?php if(basename($_SERVER['PHP_SELF']) == 'faq.php') echo 'class="active"'; ?>><i class="fa-solid fa-circle-question"></i> Help / FAQ</a>
        </li>
        <li>
            <a href="contact.php" <?php if(basename($_SERVER['PHP_SELF']) == 'contact.php') echo 'class="active"'; ?>><i class="fa-solid fa-envelope"></i> Contact Us</a>
        </li>
    </ul>
</nav>

<!-- MAIN CONTENT -->
<div class="main-content">
    
    <!-- STICKY TOPBAR -->
    <header class="topbar">
        <div>
            <button class="btn btn-light d-lg-none" onclick="document.querySelector('.sidebar').classList.toggle('d-none')"><i class="fa-solid fa-bars"></i></button>
        </div>
        <div class="d-flex align-items-center">
            <div class="topbar-user me-3">
                <div class="user-avatar">
                    <?php echo isset($_SESSION['user_name']) ? strtoupper(substr($_SESSION['user_name'], 0, 1)) : 'C'; ?>
                </div>
                <span><?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Citizen'; ?></span>
            </div>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Logout
            </a>
        </div>
    </header>

    <!-- NOTICE BOARD CONTAINER -->
    <div class="notice-container">
        
        <div class="page-header mt-2">
            <h2><i class="fa-solid fa-bullhorn text-primary fs-1"></i> Latest Announcements</h2>
            <p>Stay updated with official municipal notices, infrastructure updates, and civic alerts.</p>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="row g-3">
                <div class="col-md-5 position-relative">
                    <div class="search-icon-wrapper">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <input type="text" class="form-control search-input form-control-lg bg-light border-0" placeholder="Search for notices by keyword...">
                </div>
                <div class="col-md-4">
                    <select class="form-select filter-select form-select-lg bg-light border-0">
                        <option value="all" selected>All Categories</option>
                        <option value="schemes">Government Schemes</option>
                        <option value="holidays">Public Holidays</option>
                        <option value="camps">Health Camps</option>
                        <option value="roads">Road Closures</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100 btn-lg rounded-3 fw-bold"><i class="fa-solid fa-filter me-2"></i> Apply Filter</button>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Side: Announcement Cards -->
            <div class="col-lg-8">
                
                <?php foreach ($announcements as $notice): ?>
                <div class="notice-card <?php echo $notice['is_latest'] ? 'card-latest mt-4' : ''; ?>">
                    <?php if ($notice['is_latest']): ?>
                        <span class="latest-badge"><i class="fa-solid fa-bolt text-warning me-1"></i> New Update</span>
                    <?php endif; ?>
                    
                    <div class="notice-header">
                        <h4 class="notice-title">
                            <div class="notice-icon text-<?php echo $notice['badge_color']; ?> bg-<?php echo $notice['badge_color']; ?> bg-opacity-10">
                                <i class="fa-solid <?php echo $notice['icon']; ?>"></i>
                            </div>
                            <?php echo $notice['title']; ?>
                        </h4>
                        <div class="notice-date">
                            <i class="fa-regular fa-clock text-primary"></i> <?php echo $notice['date']; ?>
                        </div>
                    </div>
                    
                    <div class="notice-desc">
                        <?php echo $notice['desc']; ?>
                    </div>
                    
                    <div class="notice-footer">
                        <span class="badge bg-<?php echo $notice['badge_color']; ?> bg-opacity-10 text-<?php echo $notice['badge_color']; ?> border border-<?php echo $notice['badge_color']; ?> cat-badge">
                            <i class="fa-solid fa-tag me-1"></i> <?php echo $notice['category']; ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Pagination -->
                <nav aria-label="Notice navigation" class="mt-5">
                    <ul class="pagination justify-content-center pagination-lg">
                        <li class="page-item disabled"><a class="page-link rounded-start-pill" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link rounded-end-pill" href="#">Next</a></li>
                    </ul>
                </nav>

            </div>

            <!-- Right Side: Sidebar Quick Links -->
            <div class="col-lg-4 mt-5 mt-lg-0">
                <!-- Categories Card -->
                <div class="quick-categories">
                    <h5><i class="fa-solid fa-folder-tree"></i> Notice Categories</h5>
                    <ul class="category-list mt-3">
                        <li>
                            <a href="#" class="active-cat">
                                <span><i class="fa-solid fa-layer-group me-2"></i> All Notices</span>
                                <span class="category-count">24</span>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <span><i class="fa-solid fa-handshake-angle me-2"></i> Gov Schemes</span>
                                <span class="category-count">8</span>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <span><i class="fa-solid fa-calendar-day me-2"></i> Public Holidays</span>
                                <span class="category-count">5</span>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <span><i class="fa-solid fa-suitcase-medical me-2"></i> Health Camps</span>
                                <span class="category-count">4</span>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <span><i class="fa-solid fa-road-barrier me-2"></i> Road Closures</span>
                                <span class="category-count">7</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Subscription Box -->
                <div class="quick-categories mt-4 py-4 px-4 bg-primary text-white border-0 text-center" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);">
                    <h5 class="mb-3 text-white justify-content-center"><i class="fa-solid fa-bell-ring text-warning"></i> Get Alerted</h5>
                    <p class="small mb-4 text-white-50">Subscribe to receive major municipal announcements and scheme updates directly in your email.</p>
                    <div class="input-group">
                        <input type="email" class="form-control form-control-lg border-0" placeholder="Email address">
                        <button class="btn btn-warning fw-bold px-3"><i class="fa-solid fa-paper-plane text-dark"></i></button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>