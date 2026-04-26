<?php
session_start();
include("../db/connection.php");

if(!isset($_SESSION['admin_email'])){
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificates Hub | Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --sidebar-width: 250px;
            --primary: #1f3b5c;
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
            top: 0; left: 0; height: 100vh;
            background: var(--primary);
            color: white; padding-top: 15px;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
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
            color: rgba(255,255,255,0.85); text-decoration: none; border-radius: 8px;
            transition: 0.3s; font-weight: 500;
        }
        .sidebar-nav a i { width: 25px; font-size: 1.1rem; }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: var(--accent); color: white; transform: translateX(5px);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: var(--sidebar-width); padding: 0;
            min-height: 100vh; display: flex; flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            background: white; padding: 15px 30px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 30px;
        }

        .dashboard-container { padding: 0 30px 30px; flex: 1; }

        /* OPTION CARDS */
        .card-option {
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-radius: 20px;
            border: none;
            color: white;
            position: relative;
            overflow: hidden;
            height: 100%;
            padding: 35px 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 1;
        }

        .card-option::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: inherit;
            filter: brightness(1.15);
            z-index: -1;
            transition: opacity 0.4s;
            opacity: 0;
        }

        .card-option:hover::before { opacity: 1; }

        .card-option:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        
        .card-option i {
            font-size: 3.5rem;
            margin-bottom: 20px;
            opacity: 0.95;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.15));
        }
        
        .card-option h5 {
            font-weight: 700;
            margin: 0;
            font-size: 1.15rem;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Colors matching the user portal */
        .bg-income { background: linear-gradient(135deg, #11998e, #38ef7d); }
        .bg-domicile { background: linear-gradient(135deg, #2b5876, #4e4376); }
        .bg-birth-death { background: linear-gradient(135deg, #ff9a9e, #fecbef); color: #2d3748; }
        .bg-marriage { background: linear-gradient(135deg, #ff0844, #ffb199); }
        .bg-bpl { background: linear-gradient(135deg, #f093fb, #f5576c); }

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
        <li><a href="certificates_hub.php" <?php if(in_array(basename($_SERVER['PHP_SELF']), ['certificates_hub.php', 'certificates.php', 'income_certificates.php', 'domicile_certificates.php', 'bpl_certificates.php', 'birth_death_registrations.php', 'marriage_certificates.php'])) echo 'class="active"'; ?>><i class="fa-solid fa-folder-tree"></i> Certificate Hub</a></li>
        
        <li style="margin-top: 10px; margin-bottom: 5px; padding-left: 15px; font-size: 0.75rem; color: #a0aec0; text-transform: uppercase; font-weight: bold; letter-spacing: 1px;">System</li>
        <li><a href="payments.php" <?php if(basename($_SERVER['PHP_SELF']) == 'payments.php') echo 'class="active"'; ?>><i class="fa-solid fa-indian-rupee-sign"></i> Payments</a></li>
        <li><a href="feedbacks.php" <?php if(basename($_SERVER['PHP_SELF']) == 'feedbacks.php') echo 'class="active"'; ?>><i class="fa-solid fa-star"></i> Feedbacks</a></li>
        <li><a href="contact_messages.php" <?php if(basename($_SERVER['PHP_SELF']) == 'contact_messages.php') echo 'class="active"'; ?>><i class="fa-solid fa-envelope"></i> Contact Msgs</a></li>
        <li><a href="reports.php" <?php if(basename($_SERVER['PHP_SELF']) == 'reports.php') echo 'class="active"'; ?>><i class="fa-solid fa-chart-line"></i> Reports</a></li>
    </ul>
</nav>

<div class="main-content">
    <header class="topbar">
        <div><span class="fs-5 fw-bold text-dark ms-2">Central Certificates Hub</span></div>
        <div class="d-flex align-items-center">
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Logout
            </a>
        </div>
    </header>

    <div class="dashboard-container">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
               <h4 class="mb-1 fw-bold text-dark">Certificate Departments</h4>
               <p class="text-muted">Select a highly specialized administrative queue to review verified documents.</p>
            </div>
        </div>

        <div class="row g-4" id="cardSection">
            <div class="col-xl-3 col-lg-4 col-md-6">
                <!-- Redirects to dedicated income certificates queue -->
                <div class="card-option bg-income text-center" onclick="window.location.href='income_certificates.php'">
                    <i class="fa-solid fa-money-check-dollar mb-3" style="font-size: 3.5rem;"></i>
                    <h5>Review Income</h5>
                </div>
            </div>
            
            <div class="col-xl-3 col-lg-4 col-md-6">
                <!-- Redirects to dedicated domicile queue -->
                <div class="card-option bg-domicile text-center" onclick="window.location.href='domicile_certificates.php'">
                    <i class="fa-solid fa-map-location-dot mb-3" style="font-size: 3.5rem;"></i>
                    <h5>Review Domicile</h5>
                </div>
            </div>
            
            <div class="col-xl-3 col-lg-4 col-md-6">
                <!-- Redirects to birth/death reg admin queue -->
                <div class="card-option bg-birth-death text-center" onclick="window.location.href='birth_death_registrations.php'">
                    <i class="fa-solid fa-file-medical mb-3" style="font-size: 3.5rem;"></i>
                    <h5>Birth & Death Reg</h5>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6">
                <!-- Redirects to bpl queue -->
                <div class="card-option bg-bpl text-center" onclick="window.location.href='bpl_certificates.php'">
                    <i class="fa-solid fa-hands-holding-circle mb-3" style="font-size: 3.5rem;"></i>
                    <h5>Review BPL</h5>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6">
                <!-- Redirects to specialized marriage certificates queue -->
                <div class="card-option bg-marriage text-center" onclick="window.location.href='marriage_certificates.php'">
                    <i class="fa-solid fa-ring mb-3" style="font-size: 3.5rem;"></i>
                    <h5>Review Marriage</h5>
                </div>
            </div>
            
        </div>
        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
