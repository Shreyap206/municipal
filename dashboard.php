<?php
session_start();
include("db/connection.php");

// ✅ CHECK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? "User";

// ✅ SAFE QUERIES
$total_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints WHERE user_id='$user_id'");
$total = mysqli_fetch_assoc($total_q)['total'];

$pending_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints WHERE user_id='$user_id' AND status='Pending'");
$pending = mysqli_fetch_assoc($pending_q)['total'];

$resolved_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints WHERE user_id='$user_id' AND (status='Resolved' OR status='Done')");
$resolved = mysqli_fetch_assoc($resolved_q)['total'];

$complaints = mysqli_query($conn, "SELECT * FROM complaints WHERE user_id='$user_id' ORDER BY complaint_date DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Citizen Portal</title>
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
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding-top: 15px;
            z-index: 1000;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }

        .sidebar-brand {
            font-size: 1.25rem;
            font-weight: 800;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
            color: white;
            text-decoration: none;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-nav li {
            padding: 5px 15px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: 500;
        }

        .sidebar-nav a i {
            width: 25px;
            font-size: 1.1rem;
        }

        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(5px);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }

        .topbar-user {
            display: flex;
            align-items: center;
            font-weight: 600;
            color: #495057;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--secondary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-right: 12px;
        }

        /* DASHBOARD CONTENT */
        .dashboard-container {
            padding: 30px;
            flex: 1;
        }

        .welcome-title {
            font-weight: 800;
            color: #2b3a4a;
            margin-bottom: 25px;
        }

        /* METRIC CARDS */
        .metric-card {
            border-radius: 16px;
            padding: 25px;
            color: white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            border: none;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s;
            height: 100%;
        }

        .metric-card:hover {
            transform: translateY(-5px);
        }

        .metric-card .icon-bg {
            position: absolute;
            right: -10px;
            bottom: -15px;
            font-size: 7rem;
            opacity: 0.2;
        }

        .card-blue { background: linear-gradient(135deg, #4ea8de, #0077b6); }
        .card-orange { background: linear-gradient(135deg, #fca311, #e85d04); }
        .card-green { background: linear-gradient(135deg, #52b788, #2d6a4f); }

        .metric-card h5 {
            font-size: 1.1rem;
            font-weight: 600;
            opacity: 0.9;
        }

        .metric-card h2 {
            font-size: 2.8rem;
            font-weight: 800;
            margin: 0;
            margin-top: 10px;
        }

        /* TABLE */
        .content-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            border: none;
            overflow: hidden;
        }

        .card-header-custom {
            background: transparent;
            border-bottom: 1px solid #f0f0f0;
            padding: 20px 25px;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary);
        }

        .table > :not(caption) > * > * {
            padding: 15px 20px;
            border-bottom-color: #f0f0f0;
            vertical-align: middle;
        }

        .table th {
            font-weight: 600;
            color: #6c757d;
            background-color: #f8f9fa;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-resolved { background: #d4edda; color: #155724; }

        .complaint-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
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
    
    <!-- TOPBAR -->
    <header class="topbar">
        <div>
            <!-- Toggle button for mobile -->
            <button class="btn btn-light d-lg-none"><i class="fa-solid fa-bars"></i></button>
        </div>
        <div class="d-flex align-items-center">
            <div class="topbar-user me-3">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($user_name, 0, 1)); ?>
                </div>
                <span><?php echo htmlspecialchars($user_name); ?></span>
            </div>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Logout
            </a>
        </div>
    </header>

    <!-- DASHBOARD CONTAINER -->
    <div class="dashboard-container">
        
        <h3 class="welcome-title">Welcome back, <?php echo explode(' ', trim($user_name))[0]; ?> 👋</h3>

        <!-- NUMBERS / METRICS -->
        <div class="row g-4 mb-5">
            <div class="col-lg-4 col-md-6">
                <div class="metric-card card-blue">
                    <i class="fa-solid fa-file-invoice icon-bg"></i>
                    <h5>Total Complaints</h5>
                    <h2><?php echo $total; ?></h2>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="metric-card card-orange">
                    <i class="fa-regular fa-clock icon-bg"></i>
                    <h5>Pending Review</h5>
                    <h2><?php echo $pending; ?></h2>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="metric-card card-green">
                    <i class="fa-solid fa-check-circle icon-bg"></i>
                    <h5>Resolved</h5>
                    <h2><?php echo $resolved; ?></h2>
                </div>
            </div>
        </div>

        <!-- RECENT COMPLAINTS TABLE -->
        <div class="content-card">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-clock-rotate-left me-2"></i> Recent Complaints</span>
                <a href="view_complaint.php" class="btn btn-sm btn-primary rounded-pill px-3">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Image</th>
                            <th>Title & Category</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($complaints && mysqli_num_rows($complaints) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($complaints)): ?>
                                <tr>
                                    <td class="text-muted"><i class="fa-regular fa-calendar me-1"></i> <?php echo date('d M Y', strtotime($row['complaint_date'])); ?></td>
                                    <td>
                                        <?php if(!empty($row['image']) && file_exists($row['image'])) { ?>    
                                            <img src="<?php echo $row['image']; ?>" class="complaint-img">
                                        <?php } else { ?>
                                            <div class="complaint-img d-flex align-items-center justify-content-center bg-light text-muted" style="font-size:0.8rem">No Img</div>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                                        <span class="badge bg-secondary"><?php echo htmlspecialchars($row['category']); ?></span>
                                    </td>
                                    <td>
                                        <?php 
                                        $status_lower = strtolower(trim($row['status']));
                                        if($status_lower == 'pending'): 
                                        ?>
                                            <span class="status-badge badge-pending"><i class="fa-regular fa-clock me-1"></i>Pending</span>
                                        <?php elseif($status_lower == 'resolved' || $status_lower == 'done'): ?>
                                            <span class="status-badge badge-resolved"><i class="fa-solid fa-check me-1"></i>Resolved</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary text-capitalize"><?php echo htmlspecialchars($row['status']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    <i class="fa-solid fa-inbox fs-2 mb-2 d-block"></i>
                                    You haven't submitted any complaints yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>