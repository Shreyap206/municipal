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
        // Use password hashing for new password update if you use password_verify in login
        // Assuming plain text for backwards compatibility in this snippet (update if hash preferred).
        mysqli_query($conn, "UPDATE users SET password='$new_pass' WHERE email='$email'");
        unset($_SESSION['otp']);
        unset($_SESSION['reset_email']);
        $success = true;
        $step = 3; // Step 3 = success
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | Municipal System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: linear-gradient(135deg, #f4f7f6 0%, #e0e8f5 100%);
            font-family: 'Inter', 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: #2b5ea8 !important;
            font-size: 1.4rem;
        }

        /* LAYOUT */
        .main-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .card-container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            display: flex;
            max-width: 900px;
            width: 100%;
        }

        /* LEFT ILLUSTRATION PANEL */
        .info-panel {
            background: linear-gradient(135deg, #2b5ea8, #4285f4);
            color: white;
            padding: 50px 40px;
            width: 45%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .info-panel h2 {
            font-weight: 800;
            font-size: 2.2rem;
            margin-bottom: 20px;
        }

        .info-panel p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .info-panel .icon-circle {
            width: 120px;
            height: 120px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin-bottom: 30px;
            backdrop-filter: blur(5px);
        }

        /* FORM PANEL */
        .form-panel {
            padding: 50px 60px;
            width: 55%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-title {
            font-weight: 800;
            color: #2b5ea8;
            margin-bottom: 5px;
            font-size: 2rem;
        }

        .form-subtitle {
            color: #6c757d;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            font-size: 0.95rem;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 12px;
            padding: 14px 18px;
            border: 1px solid #dee2e6;
            background-color: #f8f9fa;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #4285f4;
            box-shadow: 0 0 0 4px rgba(66, 133, 244, 0.15);
            background-color: #fff;
        }

        .input-group-text {
            border-radius: 0 12px 12px 0;
            border: 1px solid #dee2e6;
            border-left: none;
            background-color: #f8f9fa;
            cursor: pointer;
            color: #6c757d;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #2b5ea8, #4285f4);
            color: white;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            font-size: 1.1rem;
            border: none;
            transition: all 0.3s ease;
            margin-top: 15px;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(43, 94, 168, 0.3);
            color: white;
        }

        .back-link {
            color: #6c757d;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #2b5ea8;
            text-decoration: underline;
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .card-container { flex-direction: column; }
            .info-panel { display: none; }
            .form-panel { width: 100%; padding: 40px 30px; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fa-solid fa-city me-2"></i>DIGITAL MUNICIPAL
        </a>
        <a href="login.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 ms-auto">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Login
        </a>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="main-wrapper">
    <div class="card-container">
        
        <!-- LEFT PANEL -->
        <div class="info-panel">
            <div class="icon-circle">
                <i class="fa-solid fa-unlock-keyhole"></i>
            </div>
            <h2>Password Recovery</h2>
            <p>Don't worry, we'll help you get back into your account securely using your registered email address.</p>
        </div>

        <!-- RIGHT PANEL (FORM) -->
        <div class="form-panel">
            <h3 class="form-title">Forgot Password</h3>
            <p class="form-subtitle">
                <?php echo $step==1 ? "Enter your registered email to receive an OTP." : ($step==2 ? "Enter the OTP sent to your email and your new password." : "Success! Redirecting to login..."); ?>
            </p>

            <?php if($step==1 || $step==2){ ?>
                <form method="post">
                    
                    <?php if($step==1){ ?>
                        <div class="mb-4">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                        </div>
                        <button name="send_otp" class="btn btn-primary-custom w-100 mb-4">
                            <i class="fa-solid fa-paper-plane me-2"></i> Send OTP
                        </button>
                    <?php } else { ?>
                        <div class="mb-4">
                            <label class="form-label">6-Digit OTP <span class="text-danger">*</span></label>
                            <input type="text" name="otp" class="form-control" placeholder="123456" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">New Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="new_password" id="new_password" class="form-control border-end-0" placeholder="••••••••" required>
                                <span class="input-group-text bg-white" onclick="togglePassword('new_password',this)">
                                    <i class="fa-solid fa-eye text-muted"></i>
                                </span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="cnew_password" id="cnew_password" class="form-control border-end-0" placeholder="••••••••" required>
                                <span class="input-group-text bg-white" onclick="togglePassword('cnew_password',this)">
                                    <i class="fa-solid fa-eye text-muted"></i>
                                </span>
                            </div>
                        </div>

                        <button name="reset_password" class="btn btn-primary-custom w-100 mb-4">
                            <i class="fa-solid fa-check-circle me-2"></i> Reset Password
                        </button>
                    <?php } ?>
                </form>
            <?php } ?>

            <div class="text-center mt-2">
                <a href="login.php" class="back-link"><i class="fa-solid fa-arrow-left me-1"></i> Back to Login</a>
            </div>

        </div>
    </div>
</div>

<script>
function togglePassword(fieldId,icon){
    let input = document.getElementById(fieldId);
    let i = icon.querySelector("i");
    if(input.type === "password"){
        input.type = "text";
        i.classList.replace("fa-eye","fa-eye-slash");
    } else {
        input.type = "password";
        i.classList.replace("fa-eye-slash","fa-eye");
    }
}
</script>

<?php if($msg != ""){ ?>
<script>
    Swal.fire({
        icon:'error',
        title:'Oops...',
        text:'<?php echo addslashes($msg); ?>',
        confirmButtonColor: '#2b5ea8'
    });
</script>
<?php } ?>

<?php if($success && $step==3){ ?>
<script>
    Swal.fire({
        icon:'success',
        title:'Password Reset Successful 🎉',
        text: 'You will be redirected shortly.',
        timer: 2000,
        showConfirmButton: false
    }).then(()=>{
        window.location='login.php';
    });
</script>
<?php } ?>

</body>
</html>