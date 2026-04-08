<?php
session_start();
include("db/connection.php");

$uid=$_SESSION['uid'];
$q=mysqli_query($conn,"SELECT * FROM complaints WHERE user_id='$uid'");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
<h3>My Complaints</h3>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Complaint</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($q)){ ?>

<tr>
<td><?php echo $row['complaint_id']; ?></td>
<td><?php echo $row['complaint_text']; ?></td>
<td>
<?php
$status=$row['status'];

if($status=="Pending"){
echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($status=="In Progress"){
echo "<span class='badge bg-info'>In Progress</span>";
}
else{
echo "<span class='badge bg-success'>Resolved</span>";
}
?>
</td>
</tr>

<?php } ?>

</table>
</div>