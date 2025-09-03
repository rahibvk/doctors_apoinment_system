<?php
include 'config.php';
$admin=new Admin();
?>
<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from html.narzotech.com/madifax/sing_up.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 05 Feb 2025 09:31:55 GMT -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, target-densityDpi=device-dpi" />
    <title>sign up</title>
    <link rel="stylesheet" href="css/all.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/venobox.min.css">
    <link rel="stylesheet" href="css/custom_spacing.css">
    <link rel="stylesheet" href="css/select2.min.css">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/animate.css">

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>


<body>

    <!--============================
        TOPBAR START
    ==============================-->
   <?php include 'includes/navbar.php';?>
    <!--============================
        MAIN MANU END
    ==============================-->


    <!--============================
        BREADCRUMB START
    ==============================-->
    <section class="breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_text">
                        <h1>Sign up</h1>
                       
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        BREADCRUMB END
    ==============================-->


    <!--============================
        SIGN UP START
    ==============================-->
    <section class="sign_up pt_100 xs_pt_70 pb_100 xs_pb_70">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5 col-md-9 col-lg-6 wow fadeInUp" data-wow-duration="1s">
                    <div class="sign_up_form">
                        <h3>Create Your Account</h3>
                        <p>Create your account to get all features of our website.</p><br>
                        <form action="controller/logreg.php" method="post">
                        <input type="text" placeholder="Name" name="name" required >
                        <input type="email" placeholder="Email" name="email" required >
                        <input type="password" placeholder="Password" name="password" required
       pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}" 
       title="Must contain at least 8 characters, one uppercase, one lowercase, one number, and one special character">
                        <input type="tel" placeholder="Phone number"name="phone" required pattern="[0-9]{10}">

                        <button class="common_btn w-100" name="register">Register Now</button>
</div>
</form>
                     
                        <p class="tf_new_account">Have An Account? <a href="signin.php">Sign In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        SIGN UP END
    ==============================-->


    <!--============================
        FOOTER START
    ==============================-->
    <?php include 'includes/footer.php';?>
    <!--============================
        FOOTER END
    ==============================-->


    <!--=========================
        SCROLL BUTTON START
    ===========================-->
    <div class="scroll_btn">
        <span><i class="fas fa-arrow-alt-up"></i></span>
    </div>
    <!--==========================
        SCROLL BUTTON END
    ===========================-->


    <!--jquery library js-->
    <script src="js/jquery-3.7.0.min.js"></script>
    <!--bootstrap js-->
    <script src="js/bootstrap.bundle.min.js"></script>
    <!--font-awesome js-->
    <script src="js/Font-Awesome.js"></script>
    <!--countup js-->
    <script src="js/jquery.countup.min.js"></script>
    <script src="js/jquery.waypoints.min.js"></script>
    <!--countup js-->
    <script src="js/select2.min.js"></script>
    <!--select2 js-->
    <script src="js/slick.min.js"></script>
    <!--sticky_sidebar js-->
    <script src="js/sticky_sidebar.js"></script>
    <!--venobox js-->
    <script src="js/venobox.min.js"></script>
    <!--wow js-->
    <script src="js/wow.min.js"></script>

    <!--main js-->
    <script src="js/main.js"></script>
</body>


<!-- Mirrored from html.narzotech.com/madifax/sing_up.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 05 Feb 2025 09:31:55 GMT -->
</html>