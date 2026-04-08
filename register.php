<?php
session_start();
include("db/connection.php");

$success=false;
$error="";
$app_id="";

if(isset($_POST['register'])){

$name=$_POST['name'];
$email=$_POST['email'];
$mobile=$_POST['mobile'];
$password=$_POST['password'];
$cpassword=$_POST['cpassword'];

if($password!=$cpassword){

$error="Password Not Match";

}else{

// ✅ FIX: HASH PASSWORD (IMPORTANT)
$pass = password_hash($password, PASSWORD_DEFAULT);

// GENERATE UNIQUE 15 DIGIT APPLICATION ID
$app_id = str_pad(mt_rand(1,999999999999999),15,'0',STR_PAD_LEFT);

// CHECK DUPLICATE
$check = mysqli_query($conn,"SELECT * FROM users WHERE application_id='$app_id'");
while(mysqli_num_rows($check) > 0){
    $app_id = str_pad(mt_rand(1,999999999999999),15,'0',STR_PAD_LEFT);
    $check = mysqli_query($conn,"SELECT * FROM users WHERE application_id='$app_id'");
}

// INSERT DATA
$q=mysqli_query($conn,"INSERT INTO users(user_name,email,mobile,password,application_id)
VALUES('$name','$email','$mobile','$pass','$app_id')");

if($q){
$success=true;
}else{
$error="Error Try Again";
}

}

}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{
background:#f1f5f9;
font-family:Segoe UI;
}

/* NAVBAR */
.navbar{
background:linear-gradient(90deg,#2b5ea8,#3c78d8);
}

/* FORM BOX */
.reg-box{
background:white;
padding:25px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
margin-top:60px;
}

.reg-title{
font-weight:600;
}

.form-control{
border-radius:10px;
padding:12px;
}

.btn-register{
background:linear-gradient(90deg,#2b5ea8,#3c78d8);
color:white;
border-radius:25px;
padding:12px;
font-weight:600;
}

.social-icon{
display:inline-block;
width:45px;
height:45px;
line-height:45px;
border-radius:50%;
margin:5px;
color:white;
font-size:18px;
transition:0.3s;
}

.google{
background:#ea4335;
}

.facebook{
background:#1877f2;
}

.linkedin{
background:#0a66c2;
}

.social-icon:hover{
transform:scale(1.1);
opacity:0.9;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">
<a class="navbar-brand" href="index.php">
<i class="fa-solid fa-city"></i> DIGITAL MUNICIPAL SYSTEM
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
</ul>
</div>

</div>
</nav>

<!-- FORM -->
<div class="container">
<div class="row justify-content-center">

<div class="col-md-5">

<div class="reg-box">

<h3 class="text-center reg-title">Create Your Account</h3>
<p class="text-center text-muted">Join our community</p>

<form method="post">

<div class="mb-3">
<label>Full Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Email Address</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Mobile Number</label>
<input type="text" name="mobile" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<div class="input-group">
<input type="password" name="password" id="password" class="form-control" required>
<span class="input-group-text" onclick="togglePassword('password',this)">
<i class="fa-solid fa-eye"></i>
</span>
</div>
</div>

<div class="mb-3">
<label>Confirm Password</label>
<div class="input-group">
<input type="password" name="cpassword" id="cpassword" class="form-control" required>
<span class="input-group-text" onclick="togglePassword('cpassword',this)">
<i class="fa-solid fa-eye"></i>
</span>
</div>
</div>

<button name="register" class="btn btn-register w-100">
Create Account
</button>

<!-- OR REGISTER WITH -->
<div class="text-center mt-4">

<hr>
<p class="text-muted">Or Register With</p>

<a href="#" class="social-icon google">
<i class="fab fa-google"></i>
</a>

<a href="#" class="social-icon facebook">
<i class="fab fa-facebook-f"></i>
</a>

<a href="#" class="social-icon linkedin">
<i class="fab fa-linkedin-in"></i>
</a>

</div>

<p class="text-center mt-3">
Already have account? <a href="login.php">Login</a>
</p>

</form>

</div>

</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function togglePassword(fieldId,icon){
let input=document.getElementById(fieldId);
let i=icon.querySelector("i");

if(input.type==="password"){
input.type="text";
i.classList.remove("fa-eye");
i.classList.add("fa-eye-slash");
}else{
input.type="password";
i.classList.remove("fa-eye-slash");
i.classList.add("fa-eye");
}
}
</script>

<?php if($success){ ?>

<script>
Swal.fire({
icon:'success',
title:'Registration Successful 🎉',
html:'Your Application ID is:<br><b style="font-size:20px;"><?php echo $app_id; ?></b><br><br>Redirecting to Login Page...',
timer:3500,
showConfirmButton:false
}).then(()=>{
window.location='login.php';
});
</script>

<?php } ?>

<?php if($error!=""){ ?>

<script>
Swal.fire({
icon:'error',
title:'Oops...',
text:'<?php echo $error; ?>'
});
</script>

<?php } ?>

</body>
</html>