<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Digital Municipal System</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
font-family:Segoe UI;
background:#f1f5f9;
}

/* NAVBAR */
.navbar{
background:linear-gradient(90deg,#2b5ea8,#3c78d8);
}

.navbar-brand{
color:white;
font-weight:600;
}

/* HERO */
.hero{
background:url('uploads/icons/first.jpeg') center/cover;
height:420px;
display:flex;
align-items:center;
}

.hero-box{
background:rgba(255,255,255,0.92);
padding:40px;
border-radius:15px;
}

/* SECTION */
.section-title{
text-align:center;
margin:60px 0 30px;
font-weight:600;
}

/* SERVICES */
.service-card{
background:white;
padding:30px;
border-radius:15px;
text-align:center;
box-shadow:0 5px 15px rgba(0,0,0,0.08);
transition:.3s;
cursor:pointer;
}

.service-card i{
font-size:42px;
color:#2b5ea8;
margin-bottom:10px;
}

.service-card:hover{
transform:translateY(-8px);
}

/* LEADER */
.leader-card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.08);
text-align:center;
}

.leader-card img{
width:100%;
height:220px;
object-fit:cover;
border-radius:10px;
}

/* ANNOUNCE */
.announce{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

/* FOOTER */
.footer{
background:#e2e8f0;
padding:40px;
margin-top:60px;
}

/* CENTER POPUP */
.login-msg{
position:fixed;
top:50%;
left:50%;
transform:translate(-50%,-50%);
background:#0f172a;
color:white;
padding:25px 40px;
border-radius:12px;
display:none;
z-index:9999;
font-size:18px;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">

<a class="navbar-brand">
<i class="fa-solid fa-city"></i> DIGITAL MUNICIPAL SYSTEM
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto">

<li class="nav-item"><a class="nav-link" href="#">Home</a></li>
<li class="nav-item"><a class="nav-link" href="#">About</a></li>
<li class="nav-item"><a class="nav-link" href="#">Services</a></li>
<li class="nav-item"><a class="nav-link" href="#">Leaders</a></li>
<li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>

<li class="nav-item">
<a class="btn btn-light ms-2" href="admin/admin_login.php">
<i class="fa-solid fa-user-shield"></i> Admin Login
</a>
</li>

</ul>
</div>

</div>
</nav>

<!-- HERO -->
<div class="hero">
<div class="container">
<div class="hero-box col-md-6">
<h1>Smart Digital Municipal System</h1>
<p>Empowering Citizens, Connecting Communities.</p>

<a class="btn btn-warning btn-lg" href="register.php">
<i class="fa-solid fa-user-plus"></i> Register
</a>

<a class="btn btn-primary btn-lg" href="login.php">
<i class="fa-solid fa-right-to-bracket"></i> Login
</a>

</div>
</div>
</div>

<!-- SERVICES -->
<div class="container">
<h3 class="section-title" id="services">Our Services</h3>

<div class="row g-4">

<div class="col-md-3">
<div class="service-card" onclick="serviceClick()">
<i class="fa-solid fa-triangle-exclamation"></i>
<h5>Register Complaint</h5>
</div>
</div>

<div class="col-md-3">
<div class="service-card" onclick="serviceClick()">
<i class="fa-solid fa-magnifying-glass"></i>
<h5>Check Complaint Status</h5>
</div>
</div>

<div class="col-md-3">
<div class="service-card" onclick="serviceClick()">
<i class="fa-solid fa-comments"></i>
<h5>Give Feedback</h5>
</div>
</div>

<div class="col-md-3">
<div class="service-card" onclick="serviceClick()">
<i class="fa-solid fa-bullhorn"></i>
<h5>View Announcements</h5>
</div>
</div>

</div>
</div>

<!-- LEADERS -->
<div class="container">
<h3 class="section-title">Our Leaders</h3>

<div class="row g-4">

<div class="col-md-4">
<div class="leader-card">
<img src="https://randomuser.me/api/portraits/men/32.jpg">
<h5 class="mt-2">John Doe</h5>
<p>Ward 5</p>
<p>Contact: 1234567890</p>
</div>
</div>

<div class="col-md-4">
<div class="leader-card">
<img src="https://randomuser.me/api/portraits/women/44.jpg">
<h5 class="mt-2">Sarah Lee</h5>
<p>Ward 8</p>
<p>Contact: 9876543210</p>
</div>
</div>

<div class="col-md-4">
<div class="leader-card">
<img src="https://randomuser.me/api/portraits/men/75.jpg">
<h5 class="mt-2">Michael Smith</h5>
<p>Ward 12</p>
<p>Contact: 5551234567</p>
</div>
</div>

</div>
</div>

<!-- ANNOUNCEMENTS -->
<div class="container">
<h3 class="section-title">Latest Announcements</h3>

<div class="announce">
<p><i class="fa-solid fa-bell text-warning"></i> Community Clean-Up Drive This Weekend!</p>
<hr>
<p><i class="fa-solid fa-bell text-warning"></i> New Park Inauguration Ceremony</p>
<hr>
<p><i class="fa-solid fa-bell text-warning"></i> Health Camp for Senior Citizens</p>
</div>
</div>

<!-- FOOTER -->
<div class="footer">
<div class="container">
<div class="row">

<div class="col-md-4">
<h5>Contact Us</h5>
<p>Email: info@digitalsystem.com</p>
<p>Phone: 1234567890</p>
</div>

<div class="col-md-4">
<h5>Our Address</h5>
<p>123 Main Street</p>
<p>Cityville</p>
</div>

<div class="col-md-4">
<h5>Follow Us</h5>
<p><i class="fa-brands fa-facebook"></i> 
<i class="fa-brands fa-twitter"></i> 
<i class="fa-brands fa-instagram"></i></p>
</div>

</div>
</div>
</div>

<!-- LOGIN MESSAGE -->
<div class="login-msg" id="msg">
Registration and Login is required
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>

function serviceClick(){

<?php
if(isset($_SESSION['user'])){
echo "window.location='dashboard.php';";
}else{
echo "
let m=document.getElementById('msg');
m.style.display='block';
setTimeout(()=>{m.style.display='none';},2500);
";
}
?>

}

</script>

</body>
</html>