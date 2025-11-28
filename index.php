<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Machakos County Bursary System</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('images/kids2.jpeg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 60px 0;
            text-align: center;
            min-height: 400px;
        }
        .hero-section h1 {
            font-size: 36px;
            margin-bottom: 20px;
        }
        .hero-section p {
            font-size: 18px;
            max-width: 800px;
            margin: 0 auto;
        }
        .feature-box {
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 20px;
        }
        .feature-box i {
            font-size: 40px;
            color: #337ab7;
            margin-bottom: 10px;
        }
        .navbar-brand img {
            height: 40px;
            display: inline-block;
            vertical-align: middle;
        }
        .footer-logo {
            height: 50px;
            margin-top: 10px;
        }
    </style>
</head>
<body class="hold-transition skin-blue layout-top-nav">
<header class="main-header">
    <nav class="navbar navbar-static-top">
        <div class="container">
            <div class="navbar-header">
                <a href="index.php" class="navbar-brand"><img src="images/machakos_county_logo.jpeg" alt="Machakos County Logo"></a>
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                    <i class="fa fa-bars"></i>
                </button>
            </div>
            <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="active"><a href="index.php">HOME</a></li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'student'): ?>
                        <li><a href="application.php">APPLICATION</a></li>
                        <li><a href="inbox.php">INBOX</a></li>
                    <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <li><a href="admin_dashboard.php">DASHBOARD</a></li>
                        <li><a href="admin_message.php">SEND MESSAGE</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <?php if (isset($_SESSION['role'])): ?>
                        <li><a href="logout.php"><i class="fa fa-sign-out"></i> LOGOUT</a></li>
                    <?php else: ?>
                        <li><a href="login.php">LOGIN</a></li>
                        <li><a href="register.php">STUDENT REGISTER</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
<div class="hero-section">
    <div class="container">
        <h1>Welcome to Machakos County Bursary System</h1>
        <p>Supporting education for students across Machakos County, including Machakos Town, Mavoko, Masinga, Yatta, Kangundo, Kathiani, Matungulu, and Mwala, with funding in Kenyan Shillings (KSh).</p>
        <?php if (!isset($_SESSION['role'])): ?>
            <a href="register.php" class="btn btn-primary btn-lg" style="margin-top: 20px;">Apply Now</a>
            <a href="login.php" class="btn btn-default btn-lg" style="margin-top: 20px;">Login</a>
        <?php endif; ?>
    </div>
</div>
<div class="container" style="margin-top: 30px;">
    <h2>About the Bursary System</h2>
    <p>The Machakos County Bursary System, managed by the Machakos County Government, provides financial assistance to eligible students in secondary schools, colleges, and universities within the county. Our goal is to ensure access to education for all residents of Machakos Town, Mavoko, Masinga, Yatta, Kangundo, Kathiani, Matungulu, and Mwala.</p>
    <div class="row">
        <div class="col-md-4">
            <div class="feature-box">
                <i class="fa fa-user-plus"></i>
                <h3>Register</h3>
                <p>Create an account to apply for bursaries. Upload your school ID (optional) and select your constituency.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-box">
                <i class="fa fa-file-text-o"></i>
                <h3>Apply</h3>
                <p>Submit your bursary application with details specific to your constituency, with awards in KSh.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-box">
                <i class="fa fa-envelope"></i>
                <h3>Track</h3>
                <p>Monitor your application status and receive messages from county administrators.</p>
            </div>
        </div>
    </div>
    <h2>Eligibility</h2>
    <ul>
        <li>Must be a resident of Machakos County (Machakos Town, Mavoko, Masinga, Yatta, Kangundo, Kathiani, Matungulu, or Mwala).</li>
        <li>Enrolled in a recognized educational institution (secondary school, college, or university).</li>
        <li>Submit required documents, such as bankslips for approved applications.</li>
    </ul>
    <h2>Contact Us</h2>
    <p><strong>Machakos County Government</strong><br>
       P.O. Box 1996-90100, Machakos, Kenya<br>
       Email: education@machakos.go.ke<br>
       Phone: +254 123 456 789</p>
</div>
<footer style="background-color: #f8f8f8; padding: 20px; text-align: center; margin-top: 30px;">
    <img src="images/machakos_county_logo.jpeg" alt="Machakos County Logo" class="footer-logo">
    <p>© 2025 Machakos County Government. All rights reserved.</p>
</footer>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>