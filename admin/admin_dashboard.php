<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../db/connection.php");

if(!isset($_SESSION['admin_email'])){
    header("Location: ../login.php");
    exit();
}

/* STATUS UPDATE */
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if($action == 'resolve'){
        mysqli_query($conn, "UPDATE complaints SET status='Resolved' WHERE complaint_id=$id");
    } elseif($action == 'pending'){
        mysqli_query($conn, "UPDATE complaints SET status='Pending' WHERE complaint_id=$id");
    }

    header("Location: admin_dashboard.php");
    exit();
}

/* COUNTS */
$total_users = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
$total_complaints = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM complaints"));
$pending = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM complaints WHERE status='Pending' OR status='pending'"));
$resolved = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM complaints WHERE status='Resolved' OR status='resolved'"));

/* NEW ANALYTICS */
$today = date('Y-m-d');
$complaints_today_q = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM complaints WHERE DATE(created_at)='$today'");
$complaints_today = mysqli_fetch_assoc($complaints_today_q)['cnt'];

$tax_stats_q = mysqli_query($conn, "SELECT SUM(amount) as total_collected FROM payments WHERE status='Paid'");
$tax_row = mysqli_fetch_assoc($tax_stats_q);
$total_tax = $tax_row['total_collected'] ? $tax_row['total_collected'] : 0;

$problem_areas = mysqli_query($conn, "SELECT category, COUNT(*) as count FROM complaints GROUP BY category ORDER BY count DESC LIMIT 5");

/* FETCH COMPLAINTS */
$complaints = mysqli_query($conn,"SELECT * FROM complaints ORDER BY complaint_id DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Municipal System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --sidebar-width: 250px;
            --primary: #1f3b5c;
            --secondary: #192f49;
            --bg-light: #f4f7f6;
            --accent: #2e6bdc;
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
            background: var(--primary);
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
            background: var(--accent);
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

        .dashboard-container {
            padding: 30px;
            flex: 1;
        }

        .page-title {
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
        .card-purple { background: linear-gradient(135deg, #a56cc1, #7c3a9f); }
        .card-orange { background: linear-gradient(135deg, #fca311, #e85d04); }
        .card-green { background: linear-gradient(135deg, #52b788, #2d6a4f); }

        .metric-card h5 {
            font-size: 1.1rem;
            font-weight: 600;
            opacity: 0.9;
            margin-bottom: 10px;
        }

        .metric-card h2 {
            font-size: 2.8rem;
            font-weight: 800;
            margin: 0;
        }

        /* CONTENT CARDS */
        .content-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            border: none;
            padding: 25px;
        }

        /* TABLE */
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
    <a href="admin_dashboard.php" class="sidebar-brand pe-auto">
        <i class="fa-solid fa-shield-halved me-2"></i> ADMIN PANEL
    </a>
    <ul class="sidebar-nav pe-auto">
        <li><a href="admin_dashboard.php" <?php if(basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php') echo 'class="active"'; ?>><i class="fa-solid fa-house"></i> Dashboard</a></li>
        <li><a href="users.php" <?php if(basename($_SERVER['PHP_SELF']) == 'users.php') echo 'class="active"'; ?>><i class="fa-solid fa-users"></i> Manage Users</a></li>
        <li><a href="complaints.php" <?php if(basename($_SERVER['PHP_SELF']) == 'complaints.php') echo 'class="active"'; ?>><i class="fa-solid fa-clipboard-list"></i> Complaints</a></li>
        <li><a href="licenses.php" <?php if(basename($_SERVER['PHP_SELF']) == 'licenses.php') echo 'class="active"'; ?>><i class="fa-solid fa-id-card"></i> Licenses & Perms</a></li>
        
        <li style="margin-top: 10px; margin-bottom: 5px; padding-left: 15px; font-size: 0.75rem; color: #a0aec0; text-transform: uppercase; font-weight: bold; letter-spacing: 1px;">Certificates</li>
        <li><a href="certificates_hub.php" <?php if(in_array(basename($_SERVER['PHP_SELF']), ['certificates_hub.php', 'certificates.php', 'income_certificates.php', 'domicile_certificates.php', 'bpl_certificates.php', 'birth_death_registrations.php'])) echo 'class="active"'; ?>><i class="fa-solid fa-folder-tree"></i> Certificate Hub</a></li>
        
        <li style="margin-top: 10px; margin-bottom: 5px; padding-left: 15px; font-size: 0.75rem; color: #a0aec0; text-transform: uppercase; font-weight: bold; letter-spacing: 1px;">System</li>
        <li><a href="payments.php" <?php if(basename($_SERVER['PHP_SELF']) == 'payments.php') echo 'class="active"'; ?>><i class="fa-solid fa-indian-rupee-sign"></i> Payments</a></li>
        <li><a href="feedbacks.php" <?php if(basename($_SERVER['PHP_SELF']) == 'feedbacks.php') echo 'class="active"'; ?>><i class="fa-solid fa-star"></i> Feedbacks</a></li>
        <li><a href="contact_messages.php" <?php if(basename($_SERVER['PHP_SELF']) == 'contact_messages.php') echo 'class="active"'; ?>><i class="fa-solid fa-envelope"></i> Contact Msgs</a></li>
        <li><a href="reports.php" <?php if(basename($_SERVER['PHP_SELF']) == 'reports.php') echo 'class="active"'; ?>><i class="fa-solid fa-chart-line"></i> Reports</a></li>
    </ul>
</nav>

<!-- MAIN CONTENT -->
<div class="main-content">
    
    <!-- TOPBAR -->
    <header class="topbar">
        <div>
            <!-- Toggle button for mobile -->
            <button class="btn btn-light d-lg-none"><i class="fa-solid fa-bars"></i></button>
            <span class="fs-5 fw-bold text-dark d-none d-md-inline ms-2">Admin Dashboard</span>
        </div>
        <div class="d-flex align-items-center">
            <a href="../dashboard.php" class="btn btn-outline-primary rounded-pill px-3 me-2">
                <i class="fa-solid fa-external-link-alt me-1"></i> User Portal
            </a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Logout
            </a>
        </div>
    </header>

    <!-- DASHBOARD CONTAINER -->
    <div class="dashboard-container">

        <!-- COUNTS CARDS -->
        <div class="row g-4 mb-5">
            <div class="col-xl-3 col-lg-6">
                <div class="metric-card card-blue">
                    <i class="fa-solid fa-users icon-bg"></i>
                    <h5>Total Users</h5>
                    <h2><?php echo $total_users; ?></h2>
                </div>
            </div>
            
            <div class="col-xl-3 col-lg-6">
                <div class="metric-card card-purple">
                    <i class="fa-solid fa-bullhorn icon-bg"></i>
                    <h5>Total Complaints</h5>
                    <h2><?php echo $total_complaints; ?></h2>
                </div>
            </div>
            
            <div class="col-xl-3 col-lg-6">
                <div class="metric-card card-orange">
                    <i class="fa-regular fa-clock icon-bg"></i>
                    <h5>Pending</h5>
                    <h2><?php echo $pending; ?></h2>
                </div>
            </div>
            
            <div class="col-xl-3 col-lg-6">
                <div class="metric-card card-green">
                    <i class="fa-solid fa-check-circle icon-bg"></i>
                    <h5>Resolved</h5>
                    <h2><?php echo $resolved; ?></h2>
                </div>
            </div>
        </div>
        </div>

        <!-- NEW ANALYTICS SECTION -->
        <div class="row g-4 mb-5">
            <!-- Analytics Column -->
            <div class="col-lg-7">
                <div class="content-card h-100">
                    <h5 class="fw-bold mb-4"><i class="fa-solid fa-chart-pie me-2 text-primary"></i> System Analytics</h5>
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="text-muted mb-2">Complaints Today</h6>
                                <h3 class="fw-bold text-dark mb-0"><?php echo $complaints_today; ?></h3>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="text-muted mb-2">Total Tax Collected</h6>
                                <h3 class="fw-bold text-success mb-0">₹ <?php echo number_format($total_tax); ?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6 class="fw-bold mb-3">Resolution Progress</h6>
                        <?php 
                        $total = $pending + $resolved; 
                        $res_percent = $total > 0 ? round(($resolved / $total) * 100) : 0;
                        $pen_percent = $total > 0 ? round(($pending / $total) * 100) : 0;
                        ?>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-success fw-semibold">Resolved (<?php echo $res_percent; ?>%)</span>
                            <span class="text-warning fw-semibold">Pending (<?php echo $pen_percent; ?>%)</span>
                        </div>
                        <div class="progress" style="height: 12px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $res_percent; ?>%" aria-valuenow="<?php echo $res_percent; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            <div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo $pen_percent; ?>%" aria-valuenow="<?php echo $pen_percent; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Problem Areas Column -->
            <div class="col-lg-5">
                <div class="content-card h-100">
                    <h5 class="fw-bold mb-4"><i class="fa-solid fa-map-location-dot me-2 text-danger"></i> Most Problem Areas</h5>
                    <ul class="list-group list-group-flush">
                        <?php 
                        $colors = ['text-danger', 'text-warning', 'text-primary', 'text-info', 'text-secondary'];
                        $i = 0;
                        if(mysqli_num_rows($problem_areas) > 0){
                            while($pa = mysqli_fetch_assoc($problem_areas)){
                                $color = $colors[$i % count($colors)];
                                ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span><i class="fa-solid fa-circle <?php echo $color; ?> me-2" style="font-size: 10px;"></i> <?php echo htmlspecialchars($pa['category']); ?></span>
                                    <span class="badge bg-light text-dark border rounded-pill px-3"><?php echo $pa['count']; ?> Issues</span>
                                </li>
                                <?php
                                $i++;
                            }
                        } else {
                            echo "<li class='list-group-item px-0 text-muted'>No problem areas recorded yet.</li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- COMPLAINTS TABLE -->
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-clipboard-list me-2"></i> Recent Complaints</h5>
                <a href="complaints.php" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold">View All</a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Complaint Details</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($complaints) > 0){ ?>
                            <?php while($row = mysqli_fetch_assoc($complaints)){ ?>
                                <tr>
                                    <td>
                                        <?php if(!empty($row['image']) && file_exists("../" . $row['image'])){ ?>
                                            <img src="../<?php echo $row['image']; ?>" class="complaint-img" alt="Complaint Image">
                                        <?php } else { ?>
                                            <div class="complaint-img d-flex align-items-center justify-content-center bg-light text-muted" style="font-size:0.8rem">No Img</div>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                                        <span class="badge bg-secondary mb-1"><?php echo htmlspecialchars($row['category']); ?></span>
                                        <div class="text-truncate text-muted small" style="max-width: 250px;">
                                            <?php echo htmlspecialchars($row['description']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                        $status = strtolower($row['status']);
                                        if($status == "pending" || $row['status'] == 'Pending'){ ?>
                                            <span class="status-badge badge-pending"><i class="fa-regular fa-clock me-1"></i>Pending</span>
                                        <?php } else { ?>
                                            <span class="status-badge badge-resolved"><i class="fa-solid fa-check me-1"></i>Resolved</span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-muted"><i class="fa-regular fa-calendar-alt me-1"></i> <?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <?php if($status == "pending" || $row['status'] == 'Pending'){ ?>
                                            <a href="?action=resolve&id=<?php echo $row['complaint_id']; ?>" class="btn btn-sm btn-success rounded-pill px-3">
                                                <i class="fa-solid fa-check me-1"></i> Mark Resolved
                                            </a>
                                        <?php } else { ?>
                                            <a href="?action=pending&id=<?php echo $row['complaint_id']; ?>" class="btn btn-sm btn-warning rounded-pill px-3">
                                                <i class="fa-regular fa-clock me-1"></i> Mark Pending
                                            </a>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No complaints found.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

