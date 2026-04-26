<?php
session_start();
include("../db/connection.php");

$q = mysqli_query($conn,"
SELECT certificates.*, users.name 
FROM certificates 
JOIN users ON certificates.user_id = users.user_id
ORDER BY cert_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Certificates</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f4f6f9;}
.card{border-radius:15px;}
</style>

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

<h3>All Certificate Applications</h3>

<!-- ⭐ SEARCH BOX -->
<input type="text" id="searchInput" 
class="form-control mb-3" 
placeholder="Search by Name / Type / Status">

<table class="table table-bordered" id="certTable">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>User</th>
<th>Type</th>
<th>Document</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($q)){ ?>

<tr>
<td><?php echo $row['cert_id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['certificate_type']; ?></td>

<td>
<a href="../uploads/<?php echo $row['document']; ?>" target="_blank">
View
</a>
</td>

<td>
<?php
$status=$row['status'];

if($status=="Pending"){
echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($status=="Approved"){
echo "<span class='badge bg-success'>Approved</span>";
}
else{
echo "<span class='badge bg-danger'>Rejected</span>";
}
?>
</td>

<td><?php echo $row['applied_date']; ?></td>

<td>

<?php if($status=="Pending"){ ?>

<a href="approve_cert.php?id=<?php echo $row['cert_id']; ?>" 
class="btn btn-success btn-sm">Approve</a>

<a href="reject_cert.php?id=<?php echo $row['cert_id']; ?>" 
class="btn btn-danger btn-sm">Reject</a>

<?php } else { echo "-"; } ?>

</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

<!-- ⭐ LIVE SEARCH SCRIPT -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function() {

let value = this.value.toLowerCase();
let rows = document.querySelectorAll("#certTable tbody tr");

rows.forEach(function(row){
row.style.display = row.innerText.toLowerCase().includes(value)
? ""
: "none";
});

});
</script>

</body>
</html>