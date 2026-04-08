<?php 
session_start();
include("db/connection.php");

$error = "";

if(isset($_POST['login'])){

$email = mysqli_real_escape_string($conn, $_POST['email']);
$pass  = $_POST['password'];

$q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($q) > 0){

$row = mysqli_fetch_assoc($q);

/* ✅ FIX: support both hashed & old plain passwords */
if(password_verify($pass, $row['password']) || $pass == $row['password']){

$_SESSION['user_id']=$row['user_id'];
$_SESSION['user_name']=$row['user_name'];
$_SESSION['email']=$row['email'];

header("Location: dashboard.php");
exit();

}else{
$error="Wrong Password";
}

}else{
$error="You are not registered";
}

}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{
background:#f1f5f9;
font-family:Segoe UI;
}
.navbar{
background:linear-gradient(90deg,#2b5ea8,#3c78d8);
}
.login-box{
background:white;
padding:35px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
margin-top:60px;
}
.btn-login{
background:linear-gradient(90deg,#2b5ea8,#3c78d8);
color:white;
border-radius:25px;
padding:12px;
font-weight:600;
}
</style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">
<a class="navbar-brand" href="index.php">
<i class="fa-solid fa-city"></i> DIGITAL MUNICIPAL SYSTEM
</a>
<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
</div>
</nav>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="login-box">

<h3 class="text-center">User Login</h3>
<p class="text-center text-muted">Welcome Back</p>

<form method="post">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<div class="input-group">
<input type="password" name="password" id="password" class="form-control" required>
<span class="input-group-text" onclick="togglePassword()">
<i class="fa-solid fa-eye"></i>
</span>
</div>
</div>

<div class="text-end mb-3">
<a href="forgot_password.php">Forgot Password?</a>
</div>

<button name="login" class="btn btn-login w-100">Login</button>

<p class="text-center mt-3">
Not Registered? <a href="register.php">Create Account</a>
</p>

</form>

</div>

</div>
</div>
</div>

<script>
function togglePassword(){
let input=document.getElementById("password");
let icon=document.querySelector(".input-group-text i");

if(input.type==="password"){
input.type="text";
icon.classList.replace("fa-eye","fa-eye-slash");
}else{
input.type="password";
icon.classList.replace("fa-eye-slash","fa-eye");
}
}
</script>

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