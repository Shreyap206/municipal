<?php
session_start();
include("../db/connection.php");

if(!isset($_SESSION['admin_email'])){
    header("Location: ../login.php");
    exit();
}

// Join users table to get user_name since complaints only stores user_id
$query = mysqli_query($conn,"SELECT c.*, u.user_name FROM complaints c LEFT JOIN users u ON c.user_id = u.user_id ORDER BY c.complaint_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complaints | Admin Panel</title>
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

        /* TABLE */
        .content-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            border: none;
            padding: 25px;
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

        .btn-map {
            background-color: #ea4335;
            color: white;
            padding: 6px 12px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-block;
            border: none;
        }
        
        .btn-map:hover {
            background-color: #c5221f;
            color: white;
            transform: translateY(-2px);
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
            <span class="fs-5 fw-bold text-dark d-none d-md-inline ms-2">Complaints Management</span>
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

    <div class="dashboard-container">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                <div>
                   <h4 class="mb-2 fw-bold"><i class="fa-solid fa-list-check me-2"></i> User Complaint Requests</h4>
                   <p class="text-muted mb-0">Review complaints and click 'View Map' to see the pinned issue location.</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Ref ID</th>
                            <th>User Name</th>
                            <th>Title & Category</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row=mysqli_fetch_array($query)){ ?>
                        <tr>
                            <td><span class="text-secondary fw-bold">#<?php echo $row['complaint_id']; ?></span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                    <?php echo !empty($row['user_name']) ? htmlspecialchars($row['user_name']) : 'Unknown'; ?>
                                </div>
                            </td>
                            <td>
                                <strong class="d-block text-dark"><?php echo htmlspecialchars($row['title']); ?></strong>
                                <span class="badge bg-secondary mt-1"><?php echo htmlspecialchars($row['category']); ?></span>
                            </td>
                            
                            <td>
                                <?php if (!empty($row['latitude']) && !empty($row['longitude'])): ?>
                                    <a href="https://www.google.com/maps/search/?api=1&query=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>" target="_blank" class="btn-map">
                                        <i class="fa-solid fa-location-dot me-1"></i> View Map
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small fst-italic"><i class="fa-solid fa-map-location-dot me-1"></i> No Location</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php
                                if($row['status'] == "Pending"){
                                    echo "<span class='status-badge badge-pending'><i class='fa-regular fa-clock me-1'></i>Pending</span>";
                                }else{
                                    echo "<span class='status-badge badge-resolved'><i class='fa-solid fa-check me-1'></i>Resolved</span>";
                                }
                                ?>
                            </td>

                            <td>
                                <?php if($row['status'] == 'Pending'): ?>
                                    <a href="update_status.php?id=<?php echo $row['complaint_id']; ?>" class="btn btn-sm btn-success rounded-pill px-3" onclick="return confirm('Mark this complaint as resolved?');">
                                        <i class="fa-solid fa-check me-1"></i> Mark Done
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-light border rounded-pill px-3 text-muted" disabled>Action Taken</button>
                                <?php endif; ?>
                            </td>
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