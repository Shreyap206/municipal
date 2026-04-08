<?php
session_start();
include("db/connection.php");

// ✅ CHECK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? "User";

// ✅ SAFE QUERIES
$total_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints WHERE user_id='$user_id'");
$total = mysqli_fetch_assoc($total_q)['total'];

$pending_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints WHERE user_id='$user_id' AND status='Pending'");
$pending = mysqli_fetch_assoc($pending_q)['total'];

$resolved_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints WHERE user_id='$user_id' AND status='Resolved'");
$resolved = mysqli_fetch_assoc($resolved_q)['total'];

$complaints = mysqli_query($conn, "SELECT * FROM complaints WHERE user_id='$user_id' ORDER BY complaint_date DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body { background:#f4f6f9; font-family:Segoe UI; }

.navbar { background:#2b5ea8; }

.sidebar {
    width:230px;
    height:100vh;
    position:fixed;
    background:#2b5ea8;
    color:white;
    padding-top:20px;
}

.sidebar a {
    display:block;
    padding:12px;
    color:white;
    text-decoration:none;
}

.sidebar a:hover { background:#1f4b8f; }

.main {
    margin-left:230px;
    padding:20px;
}

.card-box {
    padding:20px;
    border-radius:10px;
    color:white;
}

.blue { background:#2b5ea8; }
.orange { background:#f28c38; }
.green { background:#28a745; }

.status-pending {
    background:orange;
    color:white;
    padding:5px 10px;
    border-radius:5px;
}

.status-resolved {
    background:green;
    color:white;
    padding:5px 10px;
    border-radius:5px;
}

.table img {
    width: 80px;
    height: 60px;
    object-fit: cover;
    border-radius: 5px;
}
</style>

</head>

<body>

<nav class="navbar navbar-dark px-4">
    <span class="navbar-brand">
        <i class="fa-solid fa-city"></i> DIGITAL MUNICIPAL SYSTEM
    </span>

    <div class="text-white">
        Welcome, <?php echo $user_name; ?> |
        <a href="logout.php" class="text-white">Logout</a>
    </div>
</nav>

<div class="sidebar">
    <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
    <a href="register_complaint.php"><i class="fa-solid fa-pen"></i> Register Complaint</a>
    <a href="view_complaint.php"><i class="fa-solid fa-list"></i> My Complaints</a>
    <a href="pay_tax.php"><i class="fa-solid fa-credit-card"></i> Pay Tax</a>
    <a href="feedback.php"><i class="fa-solid fa-star"></i> Feedback</a>
    <a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a>
</div>

<div class="main">

<h3>Welcome, <?php echo $user_name; ?> 👋</h3>

<div class="row mt-4">

<div class="col-md-4">
<div class="card-box blue">
<h5>Total Complaints</h5>
<h2><?php echo $total; ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card-box orange">
<h5>Pending</h5>
<h2><?php echo $pending; ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card-box green">
<h5>Resolved</h5>
<h2><?php echo $resolved; ?></h2>
</div>
</div>

</div>

<h4 class="mt-5">Recent Complaints</h4>

<table class="table table-bordered bg-white mt-3">
<tr>
<th>Title</th>
<th>Category</th>
<th>Description</th>
<th>Image</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php if($complaints && mysqli_num_rows($complaints)>0){ ?>
<?php while($row = mysqli_fetch_assoc($complaints)){ ?>
<tr>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $row['description']; ?></td>
<td>
<?php if(!empty($row['image']) && file_exists("uploads/".$row['image'])) { ?>
<img src="uploads/<?php echo $row['image']; ?>">
<?php } else { echo "No Image"; } ?>
</td>
<td>
<span class="status-<?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</span>
</td>
<td><?php echo date('d M', strtotime($row['complaint_date'])); ?></td>
</tr>
<?php } ?>
<?php } else { ?>
<tr><td colspan="6">No complaints found</td></tr>
<?php } ?>

</table>

</div>

</body>
</html>