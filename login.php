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

        /* support both hashed & old plain passwords */
        if(password_verify($pass, $row['password']) || $pass == $row['password']){

            $_SESSION['user_id']=$row['user_id'];
            $_SESSION['user_name']=$row['user_name'];
            $_SESSION['email']=$row['email'];

            header("Location: dashboard.php");
            exit();

        } else {
            $error="Invalid email or password.";
        }

    } else {
        // Check Admin table
        $q_admin = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email'");
        if(mysqli_num_rows($q_admin) > 0){
            $row_admin = mysqli_fetch_assoc($q_admin);
            
            if(password_verify($pass, $row_admin['password']) || $pass == $row_admin['password']){
                $_SESSION['admin_email'] = $row_admin['email'];
                
                header("Location: admin/admin_dashboard.php");
                exit();
            } else {
                $error="Invalid email or password.";
            }
        } else {
            $error="No account found with that email address.";
        }
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Municipal System</title>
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

        .btn-login {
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

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(43, 94, 168, 0.3);
            color: white;
        }

        .forgot-link {
            color: #6c757d;
            font-size: 0.9rem;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .forgot-link:hover {
            color: #2b5ea8;
            text-decoration: underline;
        }

        .register-link {
            color: #2b5ea8;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .register-link:hover {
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
                display: none; /* Hide illustrative panel on small screens */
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
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="register.php">Create Account</a></li>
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
                <i class="fa-solid fa-fingerprint"></i>
            </div>
            <h2>Welcome Back</h2>
            <p>Access your digital citizen portal to pay taxes, apply for certificates, and register complaints instantly.</p>
        </div>

        <!-- RIGHT PANEL (FORM) -->
        <div class="form-panel">
            <h3 class="form-title">Login</h3>
            <p class="form-subtitle">Securely access your account</p>

            <form method="post">
                <div class="mb-4">
                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label mb-0">Password <span class="text-danger">*</span></label>
                        <a href="forgot_password.php" class="forgot-link">Forgot password?</a>
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control border-end-0" placeholder="••••••••" required>
                        <span class="input-group-text bg-white" onclick="togglePassword()">
                            <i class="fa-solid fa-eye text-muted"></i>
                        </span>
                    </div>
                </div>

                <button name="login" class="btn btn-login w-100 mb-4">
                    <i class="fa-solid fa-arrow-right-to-bracket me-2"></i> Log In
                </button>

                <p class="text-center mb-0 text-muted">
                    Don't have an account? <a href="register.php" class="register-link">Sign up now</a>
                </p>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword() {
    let input = document.getElementById("password");
    let icon = document.querySelector(".input-group-text i");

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

<?php if($error != ""): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Authentication Failed',
        text: '<?php echo addslashes($error); ?>',
        confirmButtonColor: '#2b5ea8'
    });
</script>
<?php endif; ?>

</body>
</html>