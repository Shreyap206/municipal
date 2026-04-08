<?php
session_start();
include("db/connection.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
//echo "SELECT * FROM users WHERE user_id='$user_id'";
$q = mysqli_query($conn,"SELECT * FROM users WHERE user_id='$user_id'");
$user = mysqli_fetch_assoc($q);

$success="";
$error="";

/* UPDATE PROFILE */
if(isset($_POST['update_profile'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];

    if($_FILES['photo']['name']!=""){
        $photo = time().$_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'],"uploads/".$photo);

        mysqli_query($conn,"UPDATE users SET 
        user_name='$name',
        email='$email',
        mobile='$mobile',
        photo='$photo'
        WHERE user_id='$user_id'");
    } else {
        mysqli_query($conn,"UPDATE users SET 
        user_name='$name',
        email='$email',
        mobile='$mobile'
        WHERE user_id='$user_id'");
    }

    $success="Profile Updated Successfully";
}

/* PASSWORD UPDATE */
if(isset($_POST['update_password'])){

    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $cnew = $_POST['cnew_password'];

    if(!password_verify($current,$user['password'])){
        $error="Current Password Wrong";
    } elseif($new!=$cnew){
        $error="New Password Not Match";
    } else {
        $hash = password_hash($new,PASSWORD_DEFAULT);

        mysqli_query($conn,"UPDATE users SET password='$hash' WHERE user_id='$user_id'");
        $success="Password Updated Successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{
    background:#eef2f7;
    font-family:Segoe UI;
}

/* Navbar */
.navbar{
    background:linear-gradient(90deg,#2b5ea8,#3c78d8);
}

/* Profile Card */
.profile-card{
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* Profile Image */
.profile-img{
    width:140px;
    height:140px;
    object-fit:cover;
    border-radius:50%;
    border:5px solid #e9ecef;
    display:block;
    margin:auto;
}

/* Buttons */
.btn-gradient{
    background:linear-gradient(90deg,#2b5ea8,#3c78d8);
    color:white;
    border:none;
}
</style>

</head>

<body>

<!-- ✅ NAVBAR SAME AS DASHBOARD -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">

<a class="navbar-brand">
<i class="fa-solid fa-city"></i> DIGITAL MUNICIPAL SYSTEM
</a>

<div class="ms-auto">
<a href="dashboard.php" class="btn btn-light">
<i class="fa fa-chart-bar"></i> Dashboard
</a>
</div>

</div>
</nav>

<div class="container mt-5">

<div class="row">

<!-- LEFT PROFILE CARD -->
<div class="col-md-4">
<div class="card p-4 text-center profile-card">

<img src="uploads/<?php echo $user['photo']; ?>" class="profile-img mb-3">

<h4><?php echo $user['user_name']; ?></h4>
<p class="text-muted"><?php echo $user['email']; ?></p>

<!-- ✅ Application ID Added -->
<p class="mt-2">
<b>Application ID:</b><br>
<span style="font-size:18px;color:#2b5ea8;">
<?php echo $user['application_id']; ?>
</span>
</p>

</div>
</div>

<!-- RIGHT CONTENT -->
<div class="col-md-8">

<div class="card p-4 mb-4 profile-card">
<h5><i class="fa fa-user-edit"></i> Edit Profile</h5>

<form method="post" enctype="multipart/form-data">

<input type="text" name="name" value="<?php echo $user['user_name']; ?>" class="form-control mb-2" required>

<input type="email" name="email" value="<?php echo $user['email']; ?>" class="form-control mb-2" required>

<input type="text" name="mobile" value="<?php echo $user['mobile']; ?>" class="form-control mb-2" required>

<input type="file" name="photo" class="form-control mb-3">

<button name="update_profile" class="btn btn-gradient">
<i class="fa fa-save"></i> Update Profile
</button>

</form>

</div>

<div class="card p-4 profile-card">
<h5><i class="fa fa-lock"></i> Change Password</h5>

<form method="post">

<input type="password" name="current_password" class="form-control mb-2" placeholder="Current Password" required>

<input type="password" name="new_password" class="form-control mb-2" placeholder="New Password" required>

<input type="password" name="cnew_password" class="form-control mb-3" placeholder="Confirm Password" required>

<button name="update_password" class="btn btn-danger">
<i class="fa fa-key"></i> Change Password
</button>

</form>

</div>

</div>

</div>

</div>

<?php if($success!=""){ ?>
<script>
Swal.fire({icon:'success',title:'<?php echo $success;?>',timer:1500,showConfirmButton:false});
</script>
<?php } ?>

<?php if($error!=""){ ?>
<script>
Swal.fire({icon:'error',title:'Error',text:'<?php echo $error;?>'});
</script>
<?php } ?>

</body>
</html>