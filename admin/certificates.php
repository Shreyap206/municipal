<?php
session_start();
include("../db/connection.php");

if(!isset($_SESSION['admin_email'])){
header("Location: ../login.php");
exit();
}

/* Approve */
if(isset($_GET['approve'])){
$id = $_GET['approve'];

mysqli_query($conn,"UPDATE certificates SET status='Approved' WHERE cert_id='$id'");

mysqli_query($conn,"
INSERT INTO notifications(user_id,message,status)
SELECT user_id,'Your Certificate Approved','Unread'
FROM certificates WHERE cert_id='$id'
");

header("Location: certificates.php");
}

/* Reject */
if(isset($_GET['reject'])){
$id = $_GET['reject'];

mysqli_query($conn,"UPDATE certificates SET status='Rejected' WHERE cert_id='$id'");

mysqli_query($conn,"
INSERT INTO notifications(user_id,message,status)
SELECT user_id,'Your Certificate Rejected','Unread'
FROM certificates WHERE cert_id='$id'
");

header("Location: certificates.php");
}

/* Search + Filter */
$search = isset($_GET['search']) ? $_GET['search'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

/* Pagination */
$limit = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

/* Base Query */
$sql = "FROM certificates c
JOIN users u ON u.user_id = c.user_id
WHERE c.certificate_type NOT IN ('Income', 'Domicile', 'BPL', 'Birth & Death', 'Trade License', 'Building Permission')";

if($search != ''){
$sql .= " AND u.user_name LIKE '%$search%'";
}

if($status != ''){
$sql .= " AND c.status='$status'";
}

/* Total Rows */
$total = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) $sql"))[0];
$pages = ceil($total / $limit);

/* Final Fetch */
$q = mysqli_query($conn,"
SELECT c.*,u.user_name as name 
$sql
ORDER BY c.cert_id DESC
LIMIT $start,$limit
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate Requests | Admin Panel</title>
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
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            margin-bottom: 30px;
        }

        .dashboard-container { padding: 0 30px 30px; flex: 1; }

        .search-box {
            background: white; border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            padding: 25px; border: none;
        }
        
        .certificate-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border-radius: 16px;
            overflow: hidden;
            border: none;
        }
        .certificate-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
        }
        
        .card-footer {
            background-color: #f8f9fa;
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
        <div><span class="fs-5 fw-bold text-dark ms-2">Certificate Requests</span></div>
        <div class="d-flex align-items-center">
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Logout
            </a>
        </div>
    </header>

    <div class="dashboard-container">
        
        <div class="search-box mb-4">
            <form method="get" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-bold text-secondary small">Search Applicant</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="search" value="<?php echo $search;?>" class="form-control border-start-0" placeholder="User Name">
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold text-secondary small">Filter Status</label>
                    <select name="status" class="form-select border">
                        <option value="">All Status</option>
                        <option <?php if($status=="Pending") echo "selected"; ?>>Pending</option>
                        <option <?php if($status=="Approved") echo "selected"; ?>>Approved</option>
                        <option <?php if($status=="Rejected") echo "selected"; ?>>Rejected</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary w-100 rounded-2"><i class="fa-solid fa-filter me-2"></i> Apply Filters</button>
                </div>
            </form>
        </div>

        <div class="row g-4 mb-4">
            <?php while($r=mysqli_fetch_assoc($q)){ ?>
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 shadow-sm certificate-card">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                        <span class="text-secondary fw-bold small">#CERT-<?php echo str_pad($r['cert_id'], 4, '0', STR_PAD_LEFT); ?></span>
                        <?php
                        if($r['status']=="Pending"){
                            echo "<span class='badge bg-warning text-dark px-3 py-2 rounded-pill'><i class='fa-regular fa-clock me-1'></i> Pending</span>";
                        }
                        elseif($r['status']=="Approved"){
                            echo "<span class='badge bg-success px-3 py-2 rounded-pill'><i class='fa-solid fa-check me-1'></i> Approved</span>";
                        }
                        else{
                            echo "<span class='badge bg-danger px-3 py-2 rounded-pill'><i class='fa-solid fa-xmark me-1'></i> Rejected</span>";
                        }
                        ?>
                    </div>
                    
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-dark mb-1"><?php echo htmlspecialchars($r['name']); ?></h5>
                        <p class="card-text text-secondary mb-3"><i class="fa-solid fa-tag me-2 text-primary"></i><?php echo htmlspecialchars($r['certificate_type']); ?></p>
                        
                        <div class="mb-3">
                            <a href="../uploads/<?php echo htmlspecialchars($r['document']); ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 w-100">
                                <i class="fa-solid fa-file-arrow-down me-2"></i> View Document
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-footer border-top-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small fw-bold">Update Status:</span>
                            <div>
                            <?php if($r['status']=="Pending"){ ?>
                                <a href="?approve=<?php echo $r['cert_id']; ?>" class="btn btn-success btn-sm me-1 rounded-circle" title="Approve">
                                    <i class="fa-solid fa-check"></i>
                                </a>
                                <a href="?reject=<?php echo $r['cert_id']; ?>" class="btn btn-danger btn-sm rounded-circle" title="Reject">
                                    <i class="fa-solid fa-xmark"></i>
                                </a>
                            <?php } else { ?>
                                <span class="text-muted small fw-semibold">Processed</span>
                            <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
            
            <?php if(mysqli_num_rows($q) == 0): ?>
            <div class="col-12 mt-4">
                <div class="alert alert-info text-center py-4 border-0 shadow-sm rounded-4">
                    <i class="fa-solid fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-dark">No Certificates Found</h5>
                    <p class="text-muted mb-0">Try adjusting your search or filters.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if($pages > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <?php for($i=1;$i<=$pages;$i++){ ?>
                <li class="page-item <?php if($page==$i) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i;?>&search=<?php echo $search;?>&status=<?php echo $status;?>">
                        <?php echo $i;?>
                    </a>
                </li>
                <?php } ?>
            </ul>
        </nav>
        <?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>