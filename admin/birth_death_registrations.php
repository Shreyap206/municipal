<?php
session_start();
include("../db/connection.php");

if(!isset($_SESSION['admin_email'])){
    header("Location: ../login.php");
    exit();
}

// Handle Approval
if (isset($_GET['approve_id'])) {
    $approve_id = (int)$_GET['approve_id'];
    
    // Fetch details for notification
    $det_q = mysqli_query($conn, "SELECT user_id, reg_type, person_name FROM birth_death_registrations WHERE reg_id='$approve_id'");
    if(mysqli_num_rows($det_q) > 0) {
        $det = mysqli_fetch_assoc($det_q);
        $u_id = $det['user_id'];
        $type = $det['reg_type'];
        $p_name = $det['person_name'];
        
        // Update status
        mysqli_query($conn, "UPDATE birth_death_registrations SET status='Approved' WHERE reg_id='$approve_id'");
        
        // Insert notification
        $msg = "Your $type certificate for $p_name has been approved! You can now download the certificate.";
        $msgSQL = mysqli_real_escape_string($conn, $msg);
        mysqli_query($conn, "INSERT INTO notifications (user_id, message, status, created_at) VALUES ('$u_id', '$msgSQL', 'Unread', NOW())");
    }
    
    header("Location: birth_death_registrations.php");
    exit();
}

// Handle Signature Upload
$upload_msg = "";
$upload_err = "";
if (isset($_POST['upload_signature'])) {
    if (isset($_FILES['sig_file']) && $_FILES['sig_file']['error'] == 0) {
        $ext = pathinfo($_FILES['sig_file']['name'], PATHINFO_EXTENSION);
        if(in_array(strtolower($ext), ['png','jpg','jpeg'])) {
            $sig_name = "sig_" . time() . "_" . rand(10,99) . "." . $ext;
            if (!is_dir("../uploads")) mkdir("../uploads", 0777, true);
            move_uploaded_file($_FILES['sig_file']['tmp_name'], "../uploads/" . $sig_name);
            
            mysqli_query($conn, "UPDATE admin SET signature_image='$sig_name'");
            $upload_msg = "Digital Signature updated successfully!";
        } else {
            $upload_err = "Invalid file type. Only PNG, JPG, JPEG are allowed.";
        }
    }
}

// Filtering
$search = "";
$filter_type = "";

// Build query
$sql = "SELECT b.*, u.user_name as applicant_name FROM birth_death_registrations b LEFT JOIN users u ON b.user_id = u.user_id WHERE 1=1";

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $sql .= " AND (b.person_name LIKE '%$search%' OR b.contact_number LIKE '%$search%' OR b.reg_id LIKE '%$search%')";
}

if (isset($_GET['reg_type']) && $_GET['reg_type'] != "") {
    $filter_type = mysqli_real_escape_string($conn, $_GET['reg_type']);
    $sql .= " AND b.reg_type = '$filter_type'";
}

  $sql .= " ORDER BY b.applied_date DESC";
 // echo "$sql";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Birth/Death Registrations | Admin Panel</title>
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
            <span class="fs-5 fw-bold text-dark d-none d-md-inline ms-2">Manage Birth & Death Registrations</span>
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
                <h4 class="mb-0 fw-bold"><i class="fa-solid fa-folder-open me-2"></i> Birth & Death Register</h4>
            </div>

            <?php if($upload_msg != "") echo "<div class='alert alert-success fs-6 py-2'>$upload_msg</div>"; ?>
            <?php if($upload_err != "") echo "<div class='alert alert-danger fs-6 py-2'>$upload_err</div>"; ?>

            <div class="row mb-4 bg-light p-3 rounded border">
                <div class="col-md-7 border-end pe-4">
                    <h6 class="fw-bold mb-3 text-secondary"><i class="fa-solid fa-filter me-2"></i> Content Filters</h6>
                    <form method="get">
                        <div class="row g-2">
                            <div class="col-md-5">
                                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search Person, Contact, Ref ID..." value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                            <div class="col-md-4">
                                <select name="reg_type" class="form-select form-select-sm">
                                    <option value="">All Types</option>
                                    <option value="Birth" <?php echo ($filter_type == 'Birth') ? 'selected' : ''; ?>>Birth</option>
                                    <option value="Death" <?php echo ($filter_type == 'Death') ? 'selected' : ''; ?>>Death</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-primary btn-sm w-100 fw-bold" type="submit">Filter List</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-5 ps-4">
                    <h6 class="fw-bold mb-3 text-secondary"><i class="fa-solid fa-signature me-2"></i> Update Digital Signature</h6>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="input-group input-group-sm">
                            <input type="file" name="sig_file" class="form-control" required title="Upload Digital Signature">
                            <button class="btn btn-outline-success fw-bold" type="submit" name="upload_signature">Upload</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Ref ID</th>
                            <th>Applicant Details</th>
                            <th>Registration Details</th>
                            <th>Type & Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0){ ?>
                            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><span class="text-secondary fw-bold">#<?php echo $row['reg_id']; ?></span></td>
                                
                                <td>
                                    <strong><?php echo htmlspecialchars($row['applicant_name'] ?? 'Unknown User'); ?></strong><br>
                                    <span class="text-muted small"><i class="fa-solid fa-phone me-1"></i><?php echo htmlspecialchars($row['contact_number']); ?></span>
                                </td>
                                
                                <td>
                                    <strong>Person: <?php echo htmlspecialchars($row['person_name']); ?></strong><br>
                                    <span class="text-muted small">Event: <?php echo date('d M Y', strtotime($row['event_date'])); ?></span>
                                    <?php if(!empty($row['proof_document'])): ?>
                                        <br><a href="../uploads/<?php echo $row['proof_document']; ?>" target="_blank" class="badge bg-info text-dark text-decoration-none mt-1"><i class="fa-solid fa-file-pdf me-1"></i> View Proof</a>
                                    <?php endif; ?>
                                </td>
                                
                                <td>
                                    <?php if($row['reg_type'] == 'Birth'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success"><i class="fa-solid fa-baby me-1"></i> Birth</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger"><i class="fa-solid fa-bed me-1"></i> Death</span>
                                    <?php endif; ?>
                                    <div class="mt-1 small text-muted"><?php echo date('d M Y', strtotime($row['applied_date'])); ?></div>
                                </td>

                                <td>
                                    <?php
                                    $status = strtolower($row['status']);
                                    if($status == "pending" || $row['status'] == 'Pending'){ ?>
                                        <span class="status-badge bg-warning text-dark"><i class="fa-regular fa-clock me-1"></i>Pending</span>
                                    <?php } elseif($status == 'approved'){ ?>
                                        <span class="status-badge bg-success text-white"><i class="fa-solid fa-check me-1"></i>Approved</span>
                                    <?php } else { ?>
                                        <span class="status-badge bg-secondary text-white"><?php echo htmlspecialchars($row['status']); ?></span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <?php if($status == 'pending'){ ?>
                                        <a href="birth_death_registrations.php?approve_id=<?php echo $row['reg_id']; ?>" class="btn btn-sm btn-outline-success mb-1 w-100"><i class="fa-solid fa-check"></i> Approve</a>
                                    <?php } elseif($status == 'approved'){ ?>
                                        <a href="../generate_registration_pdf.php?id=<?php echo $row['reg_id']; ?>&admin=1" target="_blank" class="btn btn-sm btn-primary mb-1 w-100 fw-bold">
                                            <i class="fa-solid fa-print me-1"></i> Print PDF
                                        </a>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fa-solid fa-folder-open fs-2 mb-2 d-block"></i>
                                    No registrations found matching your criteria.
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
