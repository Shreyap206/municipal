<?php
session_start();
include("db/connection.php");

if(!isset($_SESSION['uid'])){
header("Location:login.php");
exit();
}

$msg="";
$error="";

if(isset($_POST['apply'])){

$type=$_POST['type'];

$file=$_FILES['doc']['name'];
$tmp=$_FILES['doc']['tmp_name'];
$size=$_FILES['doc']['size'];

$ext=strtolower(pathinfo($file,PATHINFO_EXTENSION));

$allowed=["pdf","jpg","png"];

if(!in_array($ext,$allowed)){
$error="Only PDF / JPG / PNG allowed";
}
elseif($size > 2097152){
$error="File size must be less than 2MB";
}
else{

$newname=time().rand(1000,9999).".".$ext;

move_uploaded_file($tmp,"uploads/".$newname);

$uid=$_SESSION['uid'];

mysqli_query($conn,"INSERT INTO certificates
(user_id,certificate_type,document,status)
VALUES('$uid','$type','$newname','Pending')");

$msg="Certificate Applied Successfully";
}
}

/* Apply History */
$uid=$_SESSION['uid'];
$history=mysqli_query($conn,"SELECT * FROM certificates
WHERE user_id='$uid' ORDER BY cert_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Apply Certificate</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f1f5f9;font-family:Segoe UI;}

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

.card-option{
cursor:pointer;
transition:.3s;
border-radius:18px;
}
.card-option:hover{
transform:translateY(-8px);
box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

#formBox{display:none;max-width:500px;}

.progress{display:none;}
</style>

</head>

<body>

<div class="sidebar">
<h4 class="mb-4">Citizen Panel</h4>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="apply_certificate.php" class="bg-secondary text-white">📄 Apply Certificate</a>
<a href="complaint.php">⚠ Complaint</a>
<a href="payment.php">💰 Pay Tax</a>
<a href="status.php">📊 Certificate Status</a>
<a href="payment_history.php">🧾 Payment History</a>
<a href="complaint_status.php">📢 Complaint Status</a>
<a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

<h3 class="mb-4">Choose Certificate Type</h3>

<?php if($msg!=""){ ?>
<div class="alert alert-success"><?php echo $msg; ?></div>
<?php } ?>

<?php if($error!=""){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<!-- Cards -->
<div class="row g-4" id="cardSection">

<div class="col-md-4">
<div class="card card-option bg-primary text-white p-4"
onclick="openForm('Income')">
<h4>Income Certificate</h4>
</div>
</div>

<div class="col-md-4">
<div class="card card-option bg-success text-white p-4"
onclick="openForm('Domicile')">
<h4>Domicile Certificate</h4>
</div>
</div>

<div class="col-md-4">
<div class="card card-option bg-warning text-dark p-4"
onclick="openForm('Birth')">
<h4>Birth Certificate</h4>
</div>
</div>

</div>

<!-- FORM -->
<div class="card p-4 mt-4" id="formBox">

<h4 id="formTitle"></h4>

<form method="post" enctype="multipart/form-data"
onsubmit="showProgress()">

<input type="hidden" name="type" id="typeInput">

<div class="mb-3">
<label>Upload Document</label>
<input type="file" name="doc" class="form-control"
onchange="previewFile(this)" required>
</div>

<img id="preview" style="max-width:120px;display:none">

<div class="progress mt-2" id="progressBar">
<div class="progress-bar progress-bar-striped progress-bar-animated"
style="width:100%">Uploading...</div>
</div>

<button name="apply" class="btn btn-primary mt-3">
Apply Certificate
</button>

<button type="button" onclick="backCards()" class="btn btn-secondary mt-3">
Back
</button>

</form>

</div>

<!-- HISTORY -->
<div class="card p-4 mt-5">
<h4>My Applications</h4>

<table class="table">
<tr>
<th>ID</th>
<th>Type</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($history)){ ?>
<tr>
<td><?php echo $row['cert_id']; ?></td>
<td><?php echo $row['certificate_type']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['applied_date']; ?></td>
</tr>
<?php } ?>

</table>
</div>

</div>

<script>

function openForm(type){
document.getElementById("cardSection").style.display="none";
document.getElementById("formBox").style.display="block";
document.getElementById("formTitle").innerHTML=
"Apply for "+type+" Certificate";
document.getElementById("typeInput").value=type;
}

function backCards(){
document.getElementById("cardSection").style.display="flex";
document.getElementById("formBox").style.display="none";
}

function previewFile(input){
let file=input.files[0];
if(file.type.startsWith("image")){
let reader=new FileReader();
reader.onload=function(e){
let img=document.getElementById("preview");
img.src=e.target.result;
img.style.display="block";
}
reader.readAsDataURL(file);
}
}

function showProgress(){
document.getElementById("progressBar").style.display="block";
}

</script>

</body>
</html>
