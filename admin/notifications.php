<?php
session_start();
include("../db/connection.php");

if(!isset($_SESSION['admin_email'])){
header("Location: ../login.php");
exit();
}

/* Send Notification */
if(isset($_POST['send'])){
$user_id = $_POST['user_id'];
$msg = $_POST['message'];

mysqli_query($conn,"
INSERT INTO notifications(user_id,message,status)
VALUES('$user_id','$msg','Unread')
");

$success = "Notification Sent Successfully!";
}

/* Fetch Users */
$users = mysqli_query($conn,"SELECT user_id, user_name FROM users ORDER BY user_name");
?>

<!DOCTYPE html>
<html>
<head>
<title>Send Notification</title>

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

.form-box{
background:white;
padding:30px;
border-radius:18px;
box-shadow:0 5px 15px rgba(0,0,0,0.05);
width:500px;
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
<a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

<h3 class="mb-4">Send Notification</h3>

<div class="form-box">

<?php if(isset($success)){ ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php } ?>

<form method="post">

<label>Select User</label>
<select name="user_id" class="form-select mb-3" required>

<option value="">Choose Citizen</option>

<?php while($u=mysqli_fetch_assoc($users)){ ?>
<option value="<?php echo $u['user_id']; ?>">
<?php echo $u['user_name']; ?>
</option>
<?php } ?>

</select>

<label>Message</label>
<textarea name="message" class="form-control mb-3" required></textarea>

<button name="send" class="btn btn-dark">Send Notification</button>

</form>

</div>

</div>

</body>
</html>