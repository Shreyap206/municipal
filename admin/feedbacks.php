<?php
session_start();
include("../db/connection.php");

if(!isset($_SESSION['admin_email'])){
    header("Location: ../login.php");
    exit();
}

$feedbacks = mysqli_query($conn, "SELECT f.*, u.user_name as name, u.email FROM feedbacks f LEFT JOIN users u ON f.user_id = u.user_id ORDER BY f.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedbacks | Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
        }

        .sidebar-brand {
            font-size: 1.25rem; font-weight: 800; padding: 15px 20px;
            display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px; color: white; text-decoration: none;
        }

        .sidebar-nav { list-style: none; padding: 0; margin: 0; }
        .sidebar-nav li { padding: 5px 15px; }
        .sidebar-nav a {
            display: flex; align-items: center; padding: 12px 15px;
            color: rgba(255,255,255,0.85); text-decoration: none;
            border-radius: 8px; transition: 0.3s; font-weight: 500;
        }
        .sidebar-nav a i { width: 25px; font-size: 1.1rem; }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: var(--accent); color: white; transform: translateX(5px);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: var(--sidebar-width); padding: 0; min-height: 100vh;
            display: flex; flex-direction: column;
        }

        .topbar {
            background: white; padding: 15px 30px; display: flex;
            justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }

        .dashboard-container { padding: 30px; flex: 1; }

        .content-card {
            background: white; border-radius: 16px; box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            border: none; padding: 25px;
        }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>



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

<div class="main-content">
    <header class="topbar">
        <div>
            <button class="btn btn-light d-lg-none"><i class="fa-solid fa-bars"></i></button>
            <span class="fs-5 fw-bold text-dark d-none d-md-inline ms-2">Manage Feedbacks</span>
        </div>
        <div class="d-flex align-items-center">
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Logout
            </a>
        </div>
    </header>

    <div class="dashboard-container">
        <div class="content-card">
            <h4 class="mb-4 fw-bold"><i class="fa-solid fa-star me-2 text-warning"></i> User Feedbacks</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>User</th>
                            <th>Subject</th>
                            <th>Feedback Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($feedbacks) > 0){ 
                            while($row = mysqli_fetch_assoc($feedbacks)){ ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['name'] ?: 'Unknown User'); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['email'] ?: 'No email'); ?></small>
                                </td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['subject']); ?></span></td>
                                <td style="max-width: 300px;"><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                                <td class="text-muted"><?php echo date('d M Y, H:i', strtotime($row['created_at'])); ?></td>
                            </tr>
                        <?php } } else { ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">No feedbacks submitted yet.</td></tr>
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
