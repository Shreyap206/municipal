<?php
session_start();
include("db/connection.php");

$success=false;
$error="";
$app_id="";

if(isset($_POST['register'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if($password != $cpassword) {
        $error = "Passwords Do Not Match";
    } else {
        $pass = password_hash($password, PASSWORD_DEFAULT);

        // GENERATE APPLICATION ID: First word of Name + Last 4 digits of mobile
        $name_part = strtoupper(preg_replace('/[^a-zA-Z]/', '', explode(' ', trim($name))[0]));
        $mobile_part = substr($mobile, -4);
        if (strlen($mobile_part) < 4) $mobile_part = rand(1000, 9999);
        
        $base_app_id = $name_part . $mobile_part;
        $app_id = $base_app_id;
        
        // CHECK DUPLICATE
        $check = mysqli_query($conn, "SELECT * FROM users WHERE application_id='$app_id'");
        $counter = 1;
        while(mysqli_num_rows($check) > 0){
            $app_id = $base_app_id . $counter;
            $check = mysqli_query($conn,"SELECT * FROM users WHERE application_id='$app_id'");
            $counter++;
        }

        // INSERT DATA
        $q = mysqli_query($conn,"INSERT INTO users(user_name,email,mobile,password,application_id)
        VALUES('$name','$email','$mobile','$pass','$app_id')");

        if($q){
            $success = true;
        } else {
            $error = "Error: Please Try Again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account | Municipal System</title>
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

        .nav-link {
            font-weight: 600;
            color: #495057 !important;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: #2b5ea8 !important;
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
            max-width: 1000px;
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
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 18px;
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

        .btn-register {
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

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(43, 94, 168, 0.3);
        }

        /* SOCIAL LOGIN */
        .social-divider {
            position: relative;
            text-align: center;
            margin: 30px 0 20px;
        }

        .social-divider::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 0;
            width: 30%;
            height: 1px;
            background: #dee2e6;
        }

        .social-divider::after {
            content: "";
            position: absolute;
            top: 50%;
            right: 0;
            width: 30%;
            height: 1px;
            background: #dee2e6;
        }

        .social-divider span {
            background: white;
            padding: 0 15px;
            color: #6c757d;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .social-networks {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .social-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            font-size: 1.2rem;
            color: white;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
        }

        .social-icon:hover {
            transform: translateY(-5px) scale(1.05);
            color: white;
        }

        .google { background: #ea4335; box-shadow: 0 5px 15px rgba(234, 67, 53, 0.3); }
        .facebook { background: #1877f2; box-shadow: 0 5px 15px rgba(24, 119, 242, 0.3); }
        .linkedin { background: #0a66c2; box-shadow: 0 5px 15px rgba(10, 102, 194, 0.3); }

        .login-link {
            color: #2b5ea8;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .login-link:hover {
            color: #4285f4;
            text-decoration: underline;
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .card-container {
                flex-direction: column;
            }
            .info-panel {
                width: 100%;
                padding: 40px 20px;
            }
            .form-panel {
                width: 100%;
                padding: 40px 30px;
            }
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

<!-- MAIN CONTENT -->
<div class="main-wrapper">
    <div class="card-container">
        
        <!-- LEFT PANEL -->
        <div class="info-panel">
            <div class="icon-circle">
                <i class="fa-solid fa-users-viewfinder"></i>
            </div>
            <h2>Join Our Digital City</h2>
            <p>Experience seamless municipal services, instant tax payments, and direct communication with authorities all in one place.</p>
            <div>
                <span class="badge bg-light text-primary p-2 me-2 mb-2 rounded-pill"><i class="fa-solid fa-check me-1"></i> Fast</span>
                <span class="badge bg-light text-primary p-2 me-2 mb-2 rounded-pill"><i class="fa-solid fa-check me-1"></i> Secure</span>
                <span class="badge bg-light text-primary p-2 mb-2 rounded-pill"><i class="fa-solid fa-check me-1"></i> Transparent</span>
            </div>
        </div>

        <!-- RIGHT PANEL (FORM) -->
        <div class="form-panel">
            <h3 class="form-title">Create Account</h3>
            <p class="form-subtitle">Fill in the details below to complete your registration</p>

            <form method="post">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Shreya Mahavir" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="text" name="mobile" class="form-control" placeholder="10-digit number" required>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control border-end-0" placeholder="••••••••" required>
                            <span class="input-group-text" onclick="togglePassword('password', this)">
                                <i class="fa-solid fa-eye"></i>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <input type="password" name="cpassword" id="cpassword" class="form-control border-end-0" placeholder="••••••••" required>
                            <span class="input-group-text" onclick="togglePassword('cpassword', this)">
                                <i class="fa-solid fa-eye"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <button name="register" class="btn btn-register w-100">
                    <i class="fa-solid fa-user-plus me-2"></i> Create Account
                </button>

                <div class="social-divider">
                    <span>Or Register With</span>
                </div>

                <div class="social-networks">
                    <a href="#" class="social-icon google"><i class="fab fa-google"></i></a>
                    <a href="#" class="social-icon facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon linkedin"><i class="fab fa-linkedin-in"></i></a>
                </div>

                <p class="text-center mt-4 mb-0 text-muted">
                    Already have an account? <a href="login.php" class="login-link">Sign In</a>
                </p>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword(fieldId, iconBadge) {
    let input = document.getElementById(fieldId);
    let icon = iconBadge.querySelector("i");
    
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

<?php if($success): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Registration Successful! 🎉',
        html: `
            <div class="mt-3 mb-4">
                <p class="text-muted mb-2">Your unique Application ID is:</p>
                <div class="p-3 bg-light rounded shadow-sm d-inline-block border">
                    <strong style="font-size: 1.5rem; color: #2b5ea8; letter-spacing: 2px; font-family: monospace;">
                        <?php echo $app_id; ?>
                    </strong>
                </div>
                <p class="text-muted mt-3 mb-0" style="font-size: 0.9rem;">
                    (Created from your name and phone number)
                </p>
            </div>
            <p>Redirecting to login...</p>
        `,
        timer: 5000,
        showConfirmButton: true,
        confirmButtonColor: '#2b5ea8',
        confirmButtonText: 'Go to Login'
    }).then(() => {
        window.location = 'login.php';
    });
</script>
<?php endif; ?>

<?php if($error != ""): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: '<?php echo $error; ?>',
        confirmButtonColor: '#2b5ea8'
    });
</script>
<?php endif; ?>

</body>
</html>