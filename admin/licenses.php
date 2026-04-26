<?php
session_start();
include("../db/connection.php");

if(!isset($_SESSION['admin_email'])){
    header("Location: ../login.php");
    exit();
}

// Handle status update
if(isset($_POST['update_status'])){
    $permission_id = (int)$_POST['permission_id'];
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Update status in the database
    mysqli_query($conn, "UPDATE licenses_permissions SET status='$new_status' WHERE id='$permission_id'");
    
    $success = "Status updated successfully.";
}

// Search and Filter variables
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$status_filter = isset($_GET['status_filter']) ? mysqli_real_escape_string($conn, $_GET['status_filter']) : '';

$sql = "SELECT lp.*, u.user_name, u.email, u.mobile FROM licenses_permissions lp LEFT JOIN users u ON lp.user_id = u.user_id WHERE 1=1";

if($search != ''){
    $sql .= " AND (u.user_name LIKE '%$search%' OR u.mobile LIKE '%$search%' OR lp.business_name LIKE '%$search%')";
}
if($status_filter != ''){
    $sql .= " AND lp.status='$status_filter'";
}

$sql .= " ORDER BY lp.applied_on DESC";

// Fetch all licenses and permissions with user details
$query = mysqli_query($conn, $sql);
if (!$query) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Licenses and Permissions | Admin Panel</title>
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
            width: var(--sidebar-width); position: fixed; top: 0; left: 0;
            height: 100vh; background: var(--primary); color: white;
            padding-top: 15px; z-index: 1000; box-shadow: 4px 0 15px rgba(0,0,0,0.1);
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

        .table > :not(caption) > * > * {
            padding: 15px 20px; border-bottom-color: #f0f0f0; vertical-align: middle;
        }

        .table th { font-weight: 600; color: #6c757d; background-color: #f8f9fa; }

        .status-badge { padding: 6px 12px; border-radius: 30px; font-size: 0.85rem; font-weight: 600; text-align: center; display: inline-block; min-width: 90px; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-approved { background: #d4edda; color: #155724; }
        .badge-rejected { background: #f8d7da; color: #721c24; }

        .btn-view-doc {
            background-color: #636e72; color: white; border-radius: 30px; padding: 5px 15px;
            font-size: 0.85rem; transition: 0.3s; border: none; text-decoration: none;
        }
        .btn-view-doc:hover { background-color: #2d3436; color: white; transform: translateY(-2px); }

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

<div class="main-content">
    <header class="topbar">
        <div>
            <button class="btn btn-light d-lg-none"><i class="fa-solid fa-bars"></i></button>
            <span class="fs-5 fw-bold text-dark d-none d-md-inline ms-2">Licenses Management</span>
        </div>
        <div class="d-flex align-items-center">
            <a href="../dashboard.php" class="btn btn-outline-primary rounded-pill px-3 me-2" target="_blank">
                <i class="fa-solid fa-external-link-alt me-1"></i> User Portal
            </a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Logout
            </a>
        </div>
    </header>

    <div class="dashboard-container">
        
        <?php if(isset($success)){ ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php } ?>

        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                <div>
                   <h4 class="mb-2 fw-bold"><i class="fa-solid fa-folder-open me-2 text-primary"></i> Application Requests</h4>
                   <p class="text-muted mb-0">Review proofs carefully and approve or reject legal permissions.</p>
                </div>
            </div>

            <!-- Search and Filter Form -->
            <form method="GET" class="row g-3 mb-4 p-3 rounded" style="background-color: #f8f9fa; border: 1px solid #e9ecef;">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control border-start-0" placeholder="Search applicant, mobile, or business...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="status_filter" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="Pending" <?php if($status_filter == 'Pending') echo 'selected'; ?>>Pending</option>
                        <option value="Approved" <?php if($status_filter == 'Approved') echo 'selected'; ?>>Approved</option>
                        <option value="Rejected" <?php if($status_filter == 'Rejected') echo 'selected'; ?>>Rejected</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="fa-solid fa-filter me-2"></i> Apply Filters</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID & Date</th>
                            <th>Applicant</th>
                            <th>Permission Details</th>
                            <th>Proof Document</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_array($query)){ ?>
                        <tr>
                            <td>
                                <span class="fw-bold d-block text-secondary">#<?php echo $row['id']; ?></span>
                                <small class="text-muted"><?php echo date('d M Y', strtotime($row['applied_on'])); ?></small>
                            </td>
                            <td>
                                <strong><?php echo !empty($row['user_name']) ? htmlspecialchars($row['user_name']) : 'Unknown'; ?></strong><br>
                                <span class="small text-muted"><i class="fa-solid fa-phone me-1"></i> <?php echo !empty($row['mobile']) ? htmlspecialchars($row['mobile']) : 'N/A'; ?></span>
                            </td>
                            <td>
                                <span class="badge bg-primary mb-1"><?php echo htmlspecialchars($row['type']); ?></span><br>
                                <strong class="d-block text-dark"><?php echo htmlspecialchars($row['business_name']); ?></strong>
                            </td>
                            <td>
                                <?php if (!empty($row['document'])): ?>
                                    <a href="../<?php echo htmlspecialchars($row['document']); ?>" target="_blank" class="btn-view-doc">
                                        <i class="fa-solid fa-file-pdf me-1"></i> View Proof
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small fst-italic">No Document</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                if($row['status'] == "Pending"){
                                    echo "<span class='status-badge badge-pending'>Pending</span>";
                                }elseif($row['status'] == "Approved"){
                                    echo "<span class='status-badge badge-approved'>Approved</span>";
                                }else{
                                    echo "<span class='status-badge badge-rejected'>Rejected</span>";
                                }
                                ?>
                            </td>
                            <td style="min-width: 140px;">
                                <form method="POST" class="d-flex">
                                    <input type="hidden" name="permission_id" value="<?php echo $row['id']; ?>">
                                    <select name="status" class="form-select form-select-sm me-2" required>
                                        <option value="Pending" <?php if($row['status']=='Pending') echo 'selected';?>>Pending</option>
                                        <option value="Approved" <?php if($row['status']=='Approved') echo 'selected';?>>Approve</option>
                                        <option value="Rejected" <?php if($row['status']=='Rejected') echo 'selected';?>>Reject</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-sm btn-primary"><i class="fa-solid fa-floppy-disk"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                        
                        <?php if(mysqli_num_rows($query) == 0){ ?>
                            <tr><td colspan="6" class="text-center py-4 text-muted">No applications found.</td></tr>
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
