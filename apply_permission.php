<?php
session_start();
include("db/connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? "User";

// Fetch user's permissions
$perms_q = mysqli_query($conn, "SELECT * FROM licenses_permissions WHERE user_id='$user_id' ORDER BY applied_on DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Licenses & Permissions | Citizen Portal</title>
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
            background: rgba(255,255,255,0.15); color: white; transform: translateX(5px);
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

        .content-container { padding: 30px; flex: 1; }

        /* PERMISSION CARDS */
        .perm-card {
            background: white; border-radius: 16px; border: none; overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.04); transition: 0.3s; height: 100%;
            cursor: pointer; text-decoration: none; display: block; color: inherit;
        }
        .perm-card:hover {
            transform: translateY(-5px); box-shadow: 0 10px 25px rgba(46,107,220,0.15);
        }
        .perm-icon {
            height: 100px; display: flex; align-items: center; justify-content: center;
            font-size: 3rem; color: white;
        }
        .bg-shop { background: linear-gradient(135deg, #FF6B6B, #EE5253); }
        .bg-build { background: linear-gradient(135deg, #1DD1A1, #10AC84); }
        .bg-event { background: linear-gradient(135deg, #54A0FF, #2E86DE); }
        .bg-trade { background: linear-gradient(135deg, #FF9F43, #EE5253); }

        .perm-content { padding: 20px; text-align: center; }
        .perm-content h5 { font-weight: 700; margin-bottom: 10px; color: #2d3436; }
        .perm-content p { color: #636e72; font-size: 0.9rem; margin-bottom: 0; }

        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-approved { background: #d4edda; color: #155724; }
        .badge-rejected { background: #f8d7da; color: #721c24; }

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

<div class="main-content">
    <header class="topbar">
        <div><button class="btn btn-light d-lg-none"><i class="fa-solid fa-bars"></i></button></div>
        <div class="d-flex align-items-center">
            <span class="me-3 fw-bold"><?php echo htmlspecialchars($user_name); ?></span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</a>
        </div>
    </header>

    <div class="content-container">
        
        <div class="mb-5">
            <h3 class="fw-bold mb-2">Municipal Licenses & Permissions</h3>
            <p class="text-muted">Apply for new commercial and residential licenses online.</p>
            
            <div class="row g-4 mt-2">
                <div class="col-xl-3 col-md-6">
                    <a href="apply_shop_license.php" class="perm-card">
                        <div class="perm-icon bg-shop"><i class="fa-solid fa-store"></i></div>
                        <div class="perm-content">
                            <h5>Shop License</h5>
                            <p>Apply for a new shop act license or renew an existing one to operate retail business.</p>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-md-6">
                    <a href="apply_building_permission.php" class="perm-card">
                        <div class="perm-icon bg-build"><i class="fa-regular fa-building"></i></div>
                        <div class="perm-content">
                            <h5>Building Permission</h5>
                            <p>Request authorization for new residential or commercial property construction.</p>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-md-6">
                    <a href="apply_event_permission.php" class="perm-card">
                        <div class="perm-icon bg-event"><i class="fa-solid fa-champagne-glasses"></i></div>
                        <div class="perm-content">
                            <h5>Event Permission</h5>
                            <p>Get formal clearance for public gatherings, rallies, or major private events.</p>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-md-6">
                    <a href="apply_trade_license.php" class="perm-card">
                        <div class="perm-icon bg-trade"><i class="fa-solid fa-truck-fast"></i></div>
                        <div class="perm-content">
                            <h5>Trade License</h5>
                            <p>Obtain authorization for wholesale trade, manufacturing, and commercial transport.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mt-5">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4"><i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i> My Application Status</h5>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Apply Date</th>
                                <th>Permission Type</th>
                                <th>Business/Event Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($perms_q) > 0){ 
                                while($row = mysqli_fetch_assoc($perms_q)){ ?>
                                <tr>
                                    <td class="text-muted"><i class="fa-regular fa-calendar me-1"></i> <?php echo date('d M Y', strtotime($row['applied_on'])); ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['type']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['business_name']); ?></td>
                                    <td>
                                        <?php if($row['status'] == 'Approved'){ ?>
                                            <span class="status-badge badge-approved"><i class="fa-solid fa-check me-1"></i> Approved</span>
                                        <?php } else if($row['status'] == 'Rejected'){ ?>
                                            <span class="status-badge badge-rejected"><i class="fa-solid fa-times me-1"></i> Rejected</span>
                                        <?php } else { ?>
                                            <span class="status-badge badge-pending"><i class="fa-regular fa-clock me-1"></i> Pending</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php if($row['status'] == 'Approved'){ ?>
                                            <a href="generate_license_pdf.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                                <i class="fa-solid fa-download me-1"></i> Download PDF
                                            </a>
                                        <?php } else { ?>
                                            <button class="btn btn-sm btn-light border rounded-pill px-3" disabled>Not Available</button>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } } else { ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">You have not applied for any licenses or permissions yet.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
