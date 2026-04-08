<?php
session_start();
include("db/connection.php");
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

$step = 1; // Step 1 = enter email, Step 2 = enter OTP
$msg = "";
$success = false;

// Step 1: Send OTP
if(isset($_POST['send_otp'])){
    $email = $_POST['email'];
    $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($q)>0){
        $otp = rand(100000,999999);
        $_SESSION['reset_email'] = $email;
        $_SESSION['otp'] = $otp;
        $step = 2;

        // Send Email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'your-email@gmail.com';
            $mail->Password = 'your-app-password'; // Gmail App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('your-email@gmail.com','Digital Municipal System');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = "Password Reset OTP";
            $mail->Body = "Your OTP for password reset is <b>$otp</b>";

            $mail->send();
            $success = true;
        } catch (Exception $e){
            $msg = "Mailer Error: ".$mail->ErrorInfo;
            $step = 1;
        }

    }else{
        $msg = "Email Not Registered";
    }
}

// Step 2: Verify OTP & Reset Password
if(isset($_POST['reset_password'])){
    $user_otp = $_POST['otp'];
    $new_pass = $_POST['new_password'];
    $cnew_pass = $_POST['cnew_password'];

    if($user_otp != $_SESSION['otp']){
        $msg = "Invalid OTP";
        $step = 2;
    }elseif($new_pass != $cnew_pass){
        $msg = "Passwords do not match";
        $step = 2;
    }else{
        $email = $_SESSION['reset_email'];
        mysqli_query($conn, "UPDATE users SET password='$new_pass' WHERE email='$email'");
        unset($_SESSION['otp']);
        unset($_SESSION['reset_email']);
        $success = true;
        $step = 3; // Step 3 = success
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body{background:#f1f5f9;font-family:Segoe UI;}
.forgot-box{background:white;padding:35px;border-radius:20px;box-shadow:0 10px 25px rgba(0,0,0,0.08);margin-top:60px;}
.input-group-text{cursor:pointer;}
</style>
</head>
<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-5">
<div class="forgot-box">

<h3 class="text-center">Forgot Password</h3>
<p class="text-center text-muted">
<?php echo $step==1 ? "Enter your registered email" : ($step==2 ? "Enter OTP & new password" : "Success! Redirecting to login..."); ?>
</p>

<?php if($msg!=""){ ?>
<script>
Swal.fire({icon:'error',title:'Oops...',text:'<?php echo $msg; ?>'});
</script>
<?php } ?>

<?php if($step==1 || $step==2){ ?>
<form method="post">
<?php if($step==1){ ?>
<input type="email" name="email" class="form-control mb-3" placeholder="Enter Email" required>
<button name="send_otp" class="btn btn-primary w-100">Send OTP</button>
<?php } else { ?>
<input type="text" name="otp" class="form-control mb-3" placeholder="Enter OTP" required>
<div class="input-group mb-3">
<input type="password" name="new_password" id="new_password" class="form-control" placeholder="New Password" required>
<span class="input-group-text" onclick="togglePassword('new_password',this)"><i class="fa-solid fa-eye"></i></span>
</div>
<div class="input-group mb-3">
<input type="password" name="cnew_password" id="cnew_password" class="form-control" placeholder="Confirm New Password" required>
<span class="input-group-text" onclick="togglePassword('cnew_password',this)"><i class="fa-solid fa-eye"></i></span>
</div>
<button name="reset_password" class="btn btn-primary w-100">Reset Password</button>
<?php } ?>
</form>
<?php } ?>

<p class="text-center mt-3">
Remembered your password? <a href="login.php">Login</a>
</p>

</div>
</div>
</div>
</div>

<script>
function togglePassword(fieldId,icon){
let input=document.getElementById(fieldId);
let i=icon.querySelector("i");
if(input.type==="password"){input.type="text";i.classList.replace("fa-eye","fa-eye-slash");}else{input.type="password";i.classList.replace("fa-eye-slash","fa-eye");}
}
</script>

<?php if($success && $step==3){ ?>
<script>
Swal.fire({
icon:'success',
title:'Password Reset Successful 🎉',
timer:2000,
showConfirmButton:false
}).then(()=>{
window.location='login.php';
});
</script>
<?php } ?>

</body>
</html>