<?php
session_start();
include("../db/connection.php");

if(!isset($_SESSION['admin_email'])){
header("Location: ../login.php");
exit();
}

/* Counts */
$totalCert = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM certificates"))[0];
$approvedCert = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM certificates WHERE status='Approved'"))[0];
$pendingCert = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM certificates WHERE status='Pending'"))[0];

$totalComp = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM complaints"))[0];
$resolvedComp = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM complaints WHERE status='Resolved'"))[0];

$totalPay = mysqli_fetch_row(mysqli_query($conn,"SELECT SUM(amount) FROM payments WHERE status='Paid'"))[0];

$totalUsers = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM users"))[0];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f1f5f9;
font-family:Segoe UI;
}

.sidebar{
width:240px;
height:100vh;
background:#0f172a;
position:fixed;
padding:20px;
color:white;
}

.sidebar a{
display:block;
color:#cbd5e1;
padding:12px;
text-decoration:none;
border-radius:10px;
margin-bottom:8px;
}

.sidebar a:hover{
background:#1e293b;
}

.main{
margin-left:260px;
padding:30px;
}

.report-box{
background:white;
padding:30px;
border-radius:18px;
box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.stat{
font-size:28px;
font-weight:bold;
}

</style>

</head>

<body>

<div class="sidebar">
<h4>Admin Panel</h4>
<a href="admin_dashboard.php">📊 Dashboard</a>
<a href="certificates.php">📄 Certificate Requests</a>
<a href="complaints.php">⚠ Complaints</a>
<a href="payments.php">💰 Payments</a>
<a href="users.php">👥 Users</a>
<a href="notifications.php">🔔 Notifications</a>
<a href="reports.php">📑 Reports</a>
<a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

<h3 class="mb-4">System Reports</h3>

<div class="report-box">

<h5>Certificate Report</h5>
<p>Total Certificates: <span class="stat"><?php echo $totalCert; ?></span></p>
<p>Approved Certificates: <span class="stat text-success"><?php echo $approvedCert; ?></span></p>
<p>Pending Certificates: <span class="stat text-warning"><?php echo $pendingCert; ?></span></p>

<hr>

<h5>Complaint Report</h5>
<p>Total Complaints: <span class="stat"><?php echo $totalComp; ?></span></p>
<p>Resolved Complaints: <span class="stat text-success"><?php echo $resolvedComp; ?></span></p>

<hr>

<h5>Payment Report</h5>
<p>Total Revenue Collected: 
<span class="stat text-primary">₹ <?php echo $totalPay ? $totalPay : 0; ?></span></p>

<hr>

<h5>User Report</h5>
<p>Total Registered Users: <span class="stat"><?php echo $totalUsers; ?></span></p>

<br>

<button onclick="window.print()" class="btn btn-dark">
🖨 Print / Save PDF
</button>

</div>

</div>

</body>
</html>