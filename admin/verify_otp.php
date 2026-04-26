<?php
session_start();
require_once("../db/connection.php");

$error = "";

if(!isset($_SESSION['reset_email'])){
    header("Location: forgot_password.php");
    exit();
}

if(isset($_POST['verify'])){

    $otp = trim($_POST['otp']);
    $email = $_SESSION['reset_email'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE email=? AND otp=? AND otp_expire > NOW()");
    $stmt->bind_param("ss", $email, $otp);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        header("Location: reset_password.php");
        exit();

    } else {
        $error = "Invalid or expired OTP!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Verify OTP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

<div class="card p-4" style="width:400px;">
<h4 class="text-center mb-3">Verify OTP</h4>

<?php if($error){ ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>

<form method="post">
<input type="text" name="otp" class="form-control mb-3" placeholder="Enter OTP" required>
<button name="verify" class="btn btn-success w-100">Verify</button>
</form>

</div>
</body>
</html>