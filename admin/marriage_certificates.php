<?php
session_start();
include("../db/connection.php");

if(!isset($_SESSION['admin_email'])){
    header("Location: ../login.php");
    exit();
}

// Handle Status Update
if(isset($_GET['action']) && isset($_GET['id'])){
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    
    // Fetch user_id for notification
    $res = mysqli_query($conn, "SELECT user_id, husband_name, wife_name FROM marriage_certificates WHERE id='$id'");
    $row = mysqli_fetch_assoc($res);
    
    if($row) {
        $u_id = $row['user_id'];
        $husband = $row['husband_name'];
        $wife = $row['wife_name'];
        $name = "$husband & $wife";

        if($action == 'approve'){
            mysqli_query($conn, "UPDATE marriage_certificates SET status='Approved' WHERE id='$id'");
            $msg = "Dear $name, your Marriage Certificate application has been APPROVED and officially generated. You can now download it from your portal.";
            mysqli_query($conn, "INSERT INTO notifications (user_id, message, status) VALUES ('$u_id', '$msg', 'Unread')");
        }elseif($action == 'reject'){
            mysqli_query($conn, "UPDATE marriage_certificates SET status='Rejected' WHERE id='$id'");
            $msg = "Dear $name, your Marriage Certificate application has been REJECTED. Please check with the municipal office.";
            mysqli_query($conn, "INSERT INTO notifications (user_id, message, status) VALUES ('$u_id', '$msg', 'Unread')");
        }
    }
    
    header("Location: marriage_certificates.php");
    exit;
}

$query = mysqli_query($conn,"SELECT * FROM marriage_certificates ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Marriage Certificates | Admin Panel</title>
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
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }

        .dashboard-container { padding: 30px; flex: 1; }

        .content-card {
            background: white; border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            border: none; padding: 25px;
        }

        .table > :not(caption) > * > * { padding: 15px 20px; vertical-align: middle; }
        .table th { font-weight: 600; color: #6c757d; background-color: #f8f9fa; }

        .status-badge { padding: 6px 12px; border-radius: 30px; font-size: 0.85rem; font-weight: 600; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-approved { background: #d4edda; color: #155724; }
        .badge-rejected { background: #f8d7da; color: #721c24; }
        
        .doc-badge { margin-bottom: 5px; display: inline-block; font-size: 0.8rem; }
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
        <div><span class="fs-5 fw-bold text-dark ms-2">Marriage Certificates Review</span></div>
        <div class="d-flex align-items-center">
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Logout
            </a>
        </div>
    </header>

    <div class="dashboard-container">
        <div class="content-card">
            <h4 class="mb-4 fw-bold"><i class="fa-solid fa-ring me-2"></i> Specialized Marriage Applications</h4>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Ref ID</th>
                            <th>Couple Details</th>
                            <th>Marriage Date</th>
                            <th>Documents</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row=mysqli_fetch_array($query)){ ?>
                        <tr>
                            <td><span class="text-secondary fw-bold">#MAR-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></span></td>
                            <td>
                                <strong class="d-block text-dark"><?php echo htmlspecialchars($row['husband_name']); ?> &amp; <?php echo htmlspecialchars($row['wife_name']); ?></strong>
                                <span class="small text-muted"><i class="fa-solid fa-location-dot me-1"></i> <?php echo htmlspecialchars($row['marriage_location']); ?></span>
                            </td>
                            <td>
                                <?php echo date('d M Y', strtotime($row['marriage_date'])); ?>
                            </td>
                            <td>
                                <!-- Document views -->
                                <?php if($row['doc_husband_aadhaar']){ echo "<a href='../{$row['doc_husband_aadhaar']}' target='_blank' class='badge bg-light text-dark border p-1 doc-badge'><i class='fa-solid fa-id-card text-primary'></i> H-UID</a> "; } ?>
                                <?php if($row['doc_wife_aadhaar']){ echo "<a href='../{$row['doc_wife_aadhaar']}' target='_blank' class='badge bg-light text-dark border p-1 doc-badge'><i class='fa-solid fa-id-card text-primary'></i> W-UID</a> "; } ?>
                                <br>
                                <?php if($row['doc_joint_photo']){ echo "<a href='../{$row['doc_joint_photo']}' target='_blank' class='badge bg-light text-dark border p-1 doc-badge'><i class='fa-solid fa-image text-success'></i> Photo</a> "; } ?>
                                <?php if($row['doc_marriage_proof']){ echo "<a href='../{$row['doc_marriage_proof']}' target='_blank' class='badge bg-light text-dark border p-1 doc-badge'><i class='fa-solid fa-file-contract text-warning'></i> Proof</a>"; } ?>
                            </td>
                            <td>
                                <?php
                                if($row['status'] == "Pending"){
                                    echo "<span class='status-badge badge-pending'><i class='fa-regular fa-clock me-1'></i>Pending</span>";
                                }elseif($row['status'] == "Approved"){
                                    echo "<span class='status-badge badge-approved'><i class='fa-solid fa-check me-1'></i>Approved</span>";
                                }else {
                                    echo "<span class='status-badge badge-rejected'><i class='fa-solid fa-xmark me-1'></i>Rejected</span>";
                                }
                                ?>
                            </td>
                            <td class="text-end">
                                <?php if($row['status'] == 'Pending'): ?>
                                    <a href="?action=approve&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success rounded-circle me-1" title="Approve">
                                        <i class="fa-solid fa-check"></i>
                                    </a>
                                    <a href="?action=reject&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger rounded-circle" title="Reject">
                                        <i class="fa-solid fa-xmark"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">Processed</span>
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
