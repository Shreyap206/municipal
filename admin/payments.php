<?php
session_start();
include("../db/connection.php");

if(!isset($_SESSION['admin_email'])){
header("Location: ../login.php");
exit();
}

/* Fetch All Payments */
$q = mysqli_query($conn,"
SELECT p.*, u.user_name as name
FROM payments p
LEFT JOIN users u ON u.user_id = p.user_id
ORDER BY p.payment_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Records | Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body { background:#f1f5f9; font-family: 'Segoe UI', sans-serif; }

.sidebar {
    width: 250px;
    height: 100vh;
    background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
    position: fixed;
    padding: 20px;
    color: white;
}

.sidebar h4 { font-weight: 800; color: #38bdf8; margin-bottom: 30px; text-align: center; }

.sidebar a {
    display: block;
    color: #cbd5e1;
    padding: 12px 15px;
    text-decoration: none;
    border-radius: 8px;
    margin-bottom: 8px;
    transition: 0.3s;
    font-weight: 500;
}

.sidebar a i { width: 25px; }

.sidebar a:hover, .sidebar a.active {
    background: rgba(56, 189, 248, 0.1);
    color: #38bdf8;
    transform: translateX(5px);
}

.main {
    margin-left: 250px;
    padding: 30px;
}

.table-box {
    background: white;
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.table th {
    background-color: #f8fafc;
    color: #475569;
    font-weight: 600;
    border-bottom: 2px solid #e2e8f0;
}
</style>
</head>
<body>

<div class="sidebar">
    <h4><i class="fa-solid fa-shield-halved me-2"></i>Admin Panel</h4>
    <a href="admin_dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
    <a href="users.php"><i class="fa-solid fa-users"></i> Users</a>
    <a href="complaints.php"><i class="fa-solid fa-clipboard-list"></i> Complaints</a>
    <a href="certificates.php"><i class="fa-solid fa-file-signature"></i> Certificates</a>
    <a href="payments.php" class="active"><i class="fa-solid fa-indian-rupee-sign"></i> Payments</a>
    <a href="logout.php" class="text-danger mt-5"><i class="fa-solid fa-power-off"></i> Logout</a>
</div>

<div class="main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold" style="color: #1e293b;"><i class="fa-solid fa-file-invoice-dollar me-2 text-success"></i> Payment Records</h3>
    </div>

    <div class="table-box">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Receipt ID</th>
                        <th>User Name</th>
                        <th>Tax Type</th>
                        <th>Property/House Info</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r=mysqli_fetch_assoc($q)){ ?>
                    <tr>
                        <td class="fw-bold text-secondary">#<?php echo $r['payment_id']; ?></td>
                        <td><?php echo $r['name']; ?></td>
                        <td><span class="badge bg-primary"><?php echo $r['tax_type']; ?></span></td>
                        <td>
                            <small class="d-block text-muted">Prop: <?php echo $r['property_id']; ?></small>
                            <?php if(!empty($r['house_type'])): ?>
                                <small class="text-muted">House: <?php echo $r['house_type']; ?></small>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold text-dark">₹ <?php echo $r['amount']; ?></td>
                        <td><span class="badge bg-info text-dark"><?php echo $r['payment_method']; ?></span></td>
                        <td>
                            <?php if($r['status']=="Paid"): ?>
                                <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i>Paid</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Unpaid</span>
                            <?php endif; ?>
                        </td>
                        <td><small class="text-muted"><?php echo date('d M Y, h:i A', strtotime($r['date'])); ?></small></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>