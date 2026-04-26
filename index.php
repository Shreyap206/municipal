<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Digital Municipal System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #2b5ea8;
            --secondary-color: #4285f4;
            --gradient-main: linear-gradient(135deg, #2b5ea8 0%, #4285f4 100%);
            --light-bg: #f4f7f6;
            --text-dark: #2d3748;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: var(--light-bg);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* NAVBAR */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary-color) !important;
            font-size: 1.4rem;
        }

        .nav-link {
            font-weight: 600;
            color: #4a5568 !important;
            margin: 0 5px;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .btn-admin {
            background: #edf2f7;
            color: var(--primary-color);
            font-weight: 600;
            border-radius: 8px;
            padding: 8px 16px;
            transition: 0.3s;
        }

        .btn-admin:hover {
            background: var(--primary-color);
            color: white;
        }

        /* HERO SECTION */
        .hero {
            background: var(--gradient-main);
            color: white;
            padding: 100px 0 120px;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -50px;
            left: 0;
            width: 100%;
            height: 100px;
            background: var(--light-bg);
            transform: skewY(-3deg);
        }

        .hero h1 {
            font-weight: 800;
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .hero p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .hero-btn {
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .hero-btn-primary {
            background: white;
            color: var(--primary-color);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .hero-btn-primary:hover {
            transform: translateY(-3px);
            background: #f8f9fa;
        }

        .hero-btn-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .hero-btn-outline:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        /* SECTION TITLES */
        .section-title {
            text-align: center;
            margin: 80px 0 50px;
            font-weight: 800;
            color: var(--primary-color);
            position: relative;
        }

        .section-title::after {
            content: '';
            width: 60px;
            height: 4px;
            background: var(--secondary-color);
            display: block;
            margin: 15px auto 0;
            border-radius: 2px;
        }

        /* SERVICES */
        .service-card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            height: 100%;
            border: 1px solid transparent;
        }

        .service-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(43, 94, 168, 0.15);
            border-color: rgba(43, 94, 168, 0.2);
        }

        .icon-wrapper {
            width: 80px;
            height: 80px;
            background: var(--light-bg);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transition: 0.3s;
        }

        .service-card:hover .icon-wrapper {
            background: var(--primary-color);
        }

        .service-card i {
            font-size: 35px;
            color: var(--primary-color);
            transition: 0.3s;
        }

        .service-card:hover i {
            color: white;
        }

        .service-card h5 {
            font-weight: 700;
            margin-bottom: 10px;
        }

        /* LEADERS */
        .leader-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            text-align: center;
            transition: 0.3s;
        }

        .leader-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .leader-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .leader-info {
            padding: 25px;
        }

        .leader-info h5 {
            font-weight: 800;
            color: var(--primary-color);
        }

        /* ANNOUNCEMENTS */
        .announce-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        
        .announce-item {
            padding: 20px;
            border-left: 4px solid var(--secondary-color);
            background: #f8fafc;
            border-radius: 0 10px 10px 0;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .announce-item:hover {
            background: #f1f5f9;
            transform: translateX(5px);
        }

        .announce-item p {
            margin: 0;
            font-weight: 600;
        }

        /* FOOTER */
        .footer {
            background: #1e293b;
            color: white;
            padding: 60px 0 30px;
            margin-top: 80px;
        }

        .footer h5 {
            font-weight: 700;
            margin-bottom: 20px;
            color: #94a3b8;
        }

        .footer p, .footer a {
            color: #cbd5e1;
            text-decoration: none;
            transition: 0.3s;
        }

        .social-icons i {
            font-size: 24px;
            margin-right: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        .social-icons i:hover {
            color: var(--secondary-color);
        }

        /* TOAST NOTIFICATION */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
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
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#leaders">Leaders</a></li>
                <li class="nav-item"><a class="nav-link" href="faq.php">Help</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a class="btn btn-outline-primary rounded-pill px-4 me-2" href="dashboard.php">Dashboard</a>
                    <a class="btn btn-primary rounded-pill px-4" href="logout.php">Logout</a>
                <?php else: ?>
                    <a class="btn btn-primary rounded-pill px-4" style="background:var(--primary-color)" href="login.php">Sign In</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- HERO -->
<section id="home" class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start z-1">
                <h1>Smart Digital<br>Municipalility System</h1>
                <p>Experience seamless municipal services, instant tax payments, and direct communication with city authorities. Empowering citizens through technology.</p>
                <div class="mt-4">
                    <a class="btn hero-btn hero-btn-primary me-3 mb-2" href="register.php">
                        Get Started <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block text-center z-1">
                <!-- Using FontAwesome composition for hero image -->
                <i class="fa-solid fa-city" style="font-size: 15rem; opacity: 0.8; color:rgba(255,255,255,0.9);"></i>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section id="services" class="container" style="position:relative; z-index:5;">
    <h3 class="section-title">Our Services</h3>
    <div class="row g-4 pt-2">
        <div class="col-lg-3 col-md-6">
            <div class="service-card" onclick="serviceClick('register_complaint.php')">
                <div class="icon-wrapper"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <h5>Register Complaint</h5>
                <p class="text-muted small mb-0">Report issues in your locality directly to the authorities.</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="service-card" onclick="serviceClick('view_complaint.php')">
                <div class="icon-wrapper"><i class="fa-solid fa-magnifying-glass"></i></div>
                <h5>Check Status</h5>
                <p class="text-muted small mb-0">Track the real-time progress of your submitted complaints.</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="service-card" onclick="serviceClick('pay_tax.php')">
                <div class="icon-wrapper"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <h5>Pay Taxes</h5>
                <p class="text-muted small mb-0">Quickly pay your property and water taxes securely.</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="service-card" onclick="serviceClick('apply_certificate.php')">
                <div class="icon-wrapper"><i class="fa-solid fa-file-signature"></i></div>
                <h5>Certificates</h5>
                <p class="text-muted small mb-0">Apply for birth, death, and domicile certificates online.</p>
            </div>
        </div>
    </div>
</section>

<!-- LEADERS -->
<section id="leaders" class="container pt-5">
    <h3 class="section-title">Ward Leaders</h3>
    <div class="row g-4">
        <div class="col-lg-4 col-md-6">
            <div class="leader-card">
                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Leader">
                <div class="leader-info">
                    <h5>John Doe</h5>
                    <p class="text-muted font-weight-bold mb-1">Ward 5 Representative</p>
                    <span class="badge bg-light text-dark"><i class="fa-solid fa-phone me-1"></i> +91 12345 67890</span>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="leader-card">
                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Leader">
                <div class="leader-info">
                    <h5>Sarah Lee</h5>
                    <p class="text-muted font-weight-bold mb-1">Ward 8 Representative</p>
                    <span class="badge bg-light text-dark"><i class="fa-solid fa-phone me-1"></i> +91 98765 43210</span>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="leader-card">
                <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Leader">
                <div class="leader-info">
                    <h5>Michael Smith</h5>
                    <p class="text-muted font-weight-bold mb-1">Ward 12 Representative</p>
                    <span class="badge bg-light text-dark"><i class="fa-solid fa-phone me-1"></i> +91 55512 34567</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ANNOUNCEMENTS -->
<section class="container pt-5">
    <h3 class="section-title">Official Announcements</h3>
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="announce-container">
                <div class="announce-item">
                    <p><i class="fa-solid fa-bullhorn text-primary me-3 fs-5"></i> Community Clean-Up Drive Scheduled for This Weekend!</p>
                </div>
                <div class="announce-item">
                    <p><i class="fa-solid fa-leaf text-success me-3 fs-5"></i> New Green Park Inauguration Ceremony in Ward 8</p>
                </div>
                <div class="announce-item border-0 mb-0">
                    <p><i class="fa-solid fa-stethoscope text-danger me-3 fs-5"></i> Free Health Checking Camp for Senior Citizens Next Monday</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="text-white mb-4"><i class="fa-solid fa-city me-2"></i> Digital Municipal</h5>
                <p>Bringing city services to your fingertips. Fast, reliable, and transparent governance for a better community tomorrow.</p>
                <div class="mt-3">
                    <a href="faq.php" class="text-white text-decoration-none me-3"><i class="fa-solid fa-circle-question me-1"></i> FAQ</a>
                    <a href="contact.php" class="text-white text-decoration-none"><i class="fa-solid fa-envelope me-1"></i> Contact Us</a>
                </div>
            </div>
            <div class="col-lg-4">
                <h5>Contact Us</h5>
                <p><i class="fa-solid fa-envelope me-2"></i> support@digitalsystem.com</p>
                <p><i class="fa-solid fa-phone me-2"></i> +1 800 123 4567</p>
                <p><i class="fa-solid fa-location-dot me-2"></i> 123 Main City Hall, Cityville</p>
            </div>
            <div class="col-lg-4">
                <h5>Connect With Us</h5>
                <div class="social-icons mt-3">
                    <i class="fa-brands fa-facebook"></i>
                    <i class="fa-brands fa-twitter"></i>
                    <i class="fa-brands fa-instagram"></i>
                    <i class="fa-brands fa-linkedin"></i>
                </div>
            </div>
        </div>
        <hr class="mt-5 border-secondary">
        <div class="text-center text-secondary">
            &copy; 2026 Digital Municipal System. All rights reserved.
        </div>
    </div>
</footer>

<!-- TOAST CONTAINER -->
<div class="toast-container">
    <div id="loginToast" class="toast align-items-center text-bg-warning border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fw-bold">
                <i class="fa-solid fa-lock me-2"></i> Please log in to access this service.
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
    
    function serviceClick(targetUrl) {
        if(isLoggedIn){
            window.location.href = targetUrl;
        } else {
            const toastEl = document.getElementById('loginToast');
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    }
</script>

</body>
</html>