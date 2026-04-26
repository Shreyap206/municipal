<?php
session_start();
require_once("../db/connection.php");

$msg = "";
$error = "";

if(!isset($_SESSION['reset_email'])){
    header("Location: forgot_password.php");
    exit();
}

if(isset($_POST['reset'])){

    $email = $_SESSION['reset_email'];
    $password = trim($_POST['password']);

    if(empty($password)){
        $error = "Enter password!";
    } else {

        $pass = md5($password);

        $stmt = $conn->prepare("UPDATE admin SET password=?, otp=NULL, otp_expire=NULL WHERE email=?");
        $stmt->bind_param("ss", $pass, $email);

        if($stmt->execute()){
            $msg = "Password Updated Successfully!";
            session_destroy();
        } else {
            $error = "Error updating password!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

<div class="card p-4" style="width:400px;">
<h4 class="text-center mb-3">Reset Password</h4>

<?php if($msg){ ?><div class="alert alert-success"><?php echo $msg; ?></div><?php } ?>
<?php if($error){ ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>

<form method="post">
<input type="password" name="password" class="form-control mb-3" placeholder="New Password" required>
<button name="reset" class="btn btn-primary w-100">Update Password</button>
</form>

</div>
</body>
</html>