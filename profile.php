<?php
include 'config.php';
$admin = new Admin();

if(!isset($_SESSION['u_id'])){
    header('location:signin.php');
}

$user_id = $_SESSION['u_id'];
$user = $admin->ret("SELECT * FROM user WHERE u_id = '$user_id'")->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="css/all.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/venobox.min.css">
    <link rel="stylesheet" href="css/custom_spacing.css">
    <link rel="stylesheet" href="css/select2.min.css">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <style>
        .profile-section {
            padding: 80px 0;
            background: #f8f9fa;
        }
        .profile-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .profile-header {
            background: linear-gradient(45deg, #2878EB, #1b5fc7);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .profile-avatar i {
            font-size: 60px;
            color: #2878EB;
        }
        .profile-body {
            padding: 30px;
        }
        .info-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }
        .info-item i {
            width: 30px;
            color: #2878EB;
        }
        .info-label {
            font-weight: 500;
            width: 120px;
            color: #666;
        }
        .info-value {
            flex-grow: 1;
            color: #333;
        }
        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }
        .action-button {
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .action-button:hover {
            transform: translateY(-3px);
            color: white;
        }
        .action-button i {
            margin-right: 10px;
        }
        .appointments-btn {
            background: #2878EB;
        }
        .bookings-btn {
            background: #17a2b8;
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <section class="breadcrumb" style="background: url(images/banner_bg.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_text">
                        <h1>My Profile</h1>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li>Profile</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="profile-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="profile-card wow fadeInUp" data-wow-duration="1s">
                        <div class="profile-header">
                            <div class="profile-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <h3><?=$user['u_name']?></h3>
                        </div>
                        <div class="profile-body">
                            <div class="info-item">
                                <i class="fas fa-envelope"></i>
                                <span class="info-label">Email</span>
                                <span class="info-value"><?=$user['u_email']?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-phone"></i>
                                <span class="info-label">Phone</span>
                                <span class="info-value"><?=$user['u_phone']?></span>
                            </div>
                            
                            <div class="action-buttons">
                                <a href="my_appointments.php" class="action-button appointments-btn">
                                    <i class="fas fa-calendar-check"></i>
                                    My Appointments
                                </a>
                                <a href="my_bookings.php" class="action-button bookings-btn">
                                    <i class="fas fa-flask"></i>
                                    My Lab Bookings
                                </a>
                                <a href="controller/logout.php" class="action-button bookings-btn"
                                onclick="return confirm('Are you sure wants to logout?')">
                                    <i class="fas fa-sign-out-alt"></i>
                                    Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <div class="scroll_btn">
        <span><i class="fas fa-arrow-alt-up"></i></span>
    </div>

    <script src="js/jquery-3.7.0.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/Font-Awesome.js"></script>
    <script src="js/jquery.countup.min.js"></script>
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/select2.min.js"></script>
    <script src="js/slick.min.js"></script>
    <script src="js/sticky_sidebar.js"></script>
    <script src="js/venobox.min.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>