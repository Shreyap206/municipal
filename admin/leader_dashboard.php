<?php
session_start();
include("../db/connection.php");

/* Suppose Leader Login ID */
$leader_id = 1;   // later this will come from session

/* Update Status */
if(isset($_POST['update_status'])){
    $cid = $_POST['cid'];
    $status = $_POST['status'];

    mysqli_query($conn,"UPDATE complaints SET status='$status' WHERE complaint_id='$cid'");
}

/* Fetch Assigned Complaints */
$q = mysqli_query($conn,"
SELECT complaints.*, users.user_name 
FROM complaints 
LEFT JOIN users ON complaints.user_id = users.user_id
WHERE complaints.leader_id='$leader_id'
ORDER BY complaint_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Leader Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#eef1f5;font-family:Segoe UI;}
.sidebar{height:100vh;background:#214b78;color:white;position:fixed;width:240px;}
.sidebar .logo{padding:20px;font-size:22px;font-weight:bold;}
.sidebar ul{list-style:none;padding:0;margin-top:20px;}
.sidebar ul li{padding:15px 20px;}
.sidebar ul li.active{background:#2f6cb3;}
.main{margin-left:240px;padding:20px;}
.topbar{background:white;padding:15px;border-radius:10px;margin-bottom:20px;display:flex;justify-content:space-between;}
.box{background:white;padding:25px;border-radius:12px;}
.badge-pending{background:#ffe9a8;color:#7a5d00;padding:6px 12px;border-radius:8px;}
.badge-done{background:#a8f0b3;color:#0c6b1d;padding:6px 12px;border-radius:8px;}
</style>

</head>

<body>

<div class="sidebar">
<div class="logo">LOGO</div>
<ul>
<li class="active">
<a href="admin_dashboard.php" class="text-white text-decoration-none d-block">
📊 Dashboard
</a>
</li>
</ul>
</div>

<div class="main">

<div class="topbar">
<h4>Admin Panel</h4>
<button class="btn btn-outline-dark">Logout</button>
</div>

<div class="box">
<div class="d-flex justify-content-between mb-3">
<h3>Leader Dashboard</h3>
<input type="text" class="form-control w-25" placeholder="Search...">
</div>

<h5>Assigned Complaints</h5>

<table class="table">
<tr>
<th>Complaint</th>
<th>User</th>
<th>Status</th>
<th>Update Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($q)){ ?>

<tr>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['user_name']; ?></td>

<td>
<?php
if($row['status']=="Pending"){
echo "<span class='badge-pending'>Pending</span>";
}else{
echo "<span class='badge-done'>Done</span>";
}
?>
</td>

<td>
<form method="post">
<input type="hidden" name="cid" value="<?php echo $row['complaint_id']; ?>">

<select name="status" class="form-select" required>
<option value="">Select...</option>
<option value="Pending">Pending</option>
<option value="Resolved">Done</option>
</select>

<button name="update_status" class="btn btn-sm btn-primary mt-1">Update</button>

</form>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>