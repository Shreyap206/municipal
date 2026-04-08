```php
<?php
session_start();
include("db/connection.php");

if(!isset($_SESSION['uid'])){
header("Location: login.php");
exit();
}

$uid = $_SESSION['uid'];

$q = mysqli_query($conn,"
SELECT * FROM certificates 
WHERE user_id='$uid'
ORDER BY cert_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Certificate Status</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f1f5f9;
font-family:Segoe UI;
}

.sidebar{
width:230px;
height:100vh;
background:#1e293b;
color:white;
position:fixed;
padding:20px;
}

.sidebar a{
display:block;
color:#cbd5e1;
padding:12px;
text-decoration:none;
border-radius:10px;
margin-bottom:6px;
}
.sidebar a:hover{
background:#334155;
color:white;
}

.main{
margin-left:250px;
padding:30px;
}

.card-box{
background:white;
padding:25px;
border-radius:18px;
box-shadow:0 10px 20px rgba(0,0,0,0.05);
}

.table tbody tr:hover{
background:#f8fafc;
cursor:pointer;
}

.progress{
height:8px;
}

</style>
</head>

<body>

<div class="sidebar">
<h4 class="mb-4">Citizen Panel</h4>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="apply_certificate.php">📄 Apply Certificate</a>
<a href="complaint.php">⚠ Complaint</a>
<a href="payment.php">💰 Pay Tax</a>
<a href="status.php" class="bg-secondary text-white">📊 Certificate Status</a>
<a href="payment_history.php">🧾 Payment History</a>
<a href="complaint_status.php">📢 Complaint Status</a>
<a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

<div class="card-box">

<h3>📊 My Certificate Applications</h3>
<p class="text-muted">Track approval progress</p>

<input type="text" id="searchInput" class="form-control mb-3"
placeholder="Search Certificates...">

<table class="table table-bordered" id="statusTable">
<thead class="table-light">
<tr>
<th>ID</th>
<th>Type</th>
<th>Status</th>
<th>Progress</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($q)){ ?>

<tr>
<td><?php echo $row['cert_id']; ?></td>

<td><?php echo $row['certificate_type']; ?></td>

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

<td>
<?php
if($status=="Pending"){
echo '<div class="progress">
<div class="progress-bar bg-warning" style="width:50%"></div>
</div>';
}
elseif($status=="Approved"){
echo '<div class="progress">
<div class="progress-bar bg-success" style="width:100%"></div>
</div>';
}
else{
echo '<div class="progress">
<div class="progress-bar bg-danger" style="width:100%"></div>
</div>';
}
?>
</td>

<td>

<button class="btn btn-info btn-sm"
onclick="viewDoc('uploads/<?php echo $row['document']; ?>')">
View
</button>

<?php if($status=="Approved"){ ?>
<a href="certificate_pdf.php?id=<?php echo $row['cert_id']; ?>"
class="btn btn-success btn-sm">
PDF
</a>
<?php } ?>

</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>

</div>

<!-- Modal -->
<div class="modal fade" id="docModal">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header">
<h5>Document Preview</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body text-center">
<iframe id="docFrame" style="width:100%;height:500px;"></iframe>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>

/* Search Filter */
document.getElementById("searchInput").addEventListener("keyup",function(){
let val=this.value.toLowerCase();
document.querySelectorAll("#statusTable tbody tr").forEach(function(row){
row.style.display=row.innerText.toLowerCase().includes(val)
? "" : "none";
});
});

/* Modal Preview */
function viewDoc(src){
document.getElementById("docFrame").src=src;
new bootstrap.Modal(document.getElementById('docModal')).show();
}

</script>

</body>
</html>
```
