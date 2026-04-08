<?php
session_start();
include("db/connection.php");

// REGISTER
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = md5($_POST['password']);
    $mobile = $_POST['mobile'];

    mysqli_query($conn,"INSERT INTO users(name,email,password,mobile)
    VALUES('$name','$email','$pass','$mobile')");

    echo "<script>alert('Registered! Please Login');</script>";
}

// LOGIN
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = md5($_POST['password']);

    $q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$pass'");

    if(mysqli_num_rows($q)>0){
        $row = mysqli_fetch_assoc($q);

        $_SESSION['uid'] = $row['user_id'];   // ✅ FIXED
        $_SESSION['username'] = $row['name']; // ✅ FIXED

        echo "<script>window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Citizen Portal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: url('https://images.unsplash.com/photo-1521791136064-7986c2920216') no-repeat center center/cover;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:Segoe UI;
}

.glass-card{
    width:420px;
    backdrop-filter: blur(15px);
    background: rgba(255,255,255,0.15);
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    color:white;
}

input{
    background: rgba(255,255,255,0.2) !important;
    border:none !important;
    color:white !important;
}

input::placeholder{
    color:#ddd;
}

.btn-custom{
    background:#0d6efd;
    border:none;
}
.toggle-link{
    cursor:pointer;
    color:#fff;
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="glass-card">

<h3 class="text-center mb-3" id="formTitle">Login</h3>

<!-- LOGIN FORM -->
<form method="post" id="loginForm">

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button name="login" class="btn btn-custom w-100">Login</button>

</form>

<!-- REGISTER FORM -->
<form method="post" id="registerForm" style="display:none;">

<input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<input type="text" name="mobile" class="form-control mb-3" placeholder="Mobile" required>

<button name="register" class="btn btn-success w-100">Register</button>

</form>

<div class="text-center mt-3">
<span id="toggleText">New user?</span> 
<span class="toggle-link" onclick="toggleForm()">Register</span>
</div>

</div>

<script>
function toggleForm(){
    let login = document.getElementById("loginForm");
    let reg = document.getElementById("registerForm");
    let title = document.getElementById("formTitle");
    let text = document.getElementById("toggleText");

    if(login.style.display === "none"){
        login.style.display = "block";
        reg.style.display = "none";
        title.innerText = "Login";
        text.innerText = "New user?";
    } else {
        login.style.display = "none";
        reg.style.display = "block";
        title.innerText = "Register";
        text.innerText = "Already have account?";
    }
}
</script>

</body>
</html>