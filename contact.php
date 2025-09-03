<?php
include 'config.php';
$admin=new Admin();

if(!isset($_SESSION['u_id'])){
    header('location:signin.php');
}
?>
<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from html.narzotech.com/madifax/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 05 Feb 2025 09:31:58 GMT -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, target-densityDpi=device-dpi" />
    <title>Contact</title>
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
   <?php include 'includes/navbar.php'; ?>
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
                        <h1>contact us</h1>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li>contact</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        BREADCRUMB END
    ==============================-->


    <!--============================
        CONTACT START
    ==============================-->
    <!-- Update the contact address section -->
    <section class="contact mt_75 xs_mt_45 pb_100 xs_pb_70">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="contact_address">
                        <span class="contact_icon"><i class="fas fa-map-marker-alt"></i></span>
                        <h4>Clinic Address</h4>
                        <p>Ayisha Complex, Padanna Road,<br>Chervathur, Kasaragod - 671313<br>(Near Orimukk Junction)</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="contact_address">
                        <span class="contact_icon icon_2"><i class="fas fa-phone-alt"></i></span>
                        <h4>Contact Number</h4>
                        <p>+91 7947415749</p>
                        <p>Emergency: +91 7947115445</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="contact_address">
                        <span class="contact_icon icon_3"><i class="fas fa-envelope-open"></i></span>
                        <h4>Email Address</h4>
                        <p>healthcarepolyclinic@gmail.com</p>
                        <p>support@healthcarepolyclinic.com</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="contact_address">
                        <span class="contact_icon icon_4"><i class="fas fa-clock"></i></span>
                        <h4>Working Hours</h4>
                        <p>Monday - Saturday<br>9:00 AM - 8:00 PM</p>
                    </div>
                </div>
            </div>

            <div class="contact_form_area mt_100 xs_mt_70">
                <div class="row">
                    <div class="col-lg-4 wow fadeInLeft" data-wow-duration="1s">
                        <div class="contact_img">
                            <img src="https://content.jdmagicbox.com/comp/kasaragod/g8/9999p4994.4994.190606110516.g5g8/catalogue/healthcare-polyclinic-kasaragod-0kyhbfz4oa.jpg" 
                                 alt="Healthcare Polyclinic" class="img-fluid w-100" style="border-radius: 10px;">
                            <div class="clinic_rating mt-3 text-center">
                                <div class="rating_stars">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                </div>
                                <p class="mb-0">4.18 Google Rating</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 wow fadeInRight" data-wow-duration="1s">
                        <div class="contact_form_text mb-4">
                            <h3>Get in Touch</h3>
                            <p>Have questions about our services? Send us a message and we'll get back to you shortly.</p>
                        </div>
                        <!-- Rest of the form remains the same -->
                        <form class="contact_form" method="post" action="controller/contact.php">
                            <?php
                            $u=$admin->ret("select * from `user` where `u_id` = '$_SESSION[u_id]'")->fetch(PDO::FETCH_ASSOC);
                            ?>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" placeholder="Full Name" name="name" value="<?=$u['u_name'];?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" placeholder="Email Address" name="email" value="<?=$u['u_email'];?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" placeholder="Phone Number" name="phone" value="<?=$u['u_phone'];?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" placeholder="Subject" name="subject" required>
                                </div>
                                <input type="hidden" name="id" value="<?=$_SESSION['u_id'];?>">
                                
                                <div class="col-xl-12">
                                    <textarea rows="5" placeholder="Message" name="message" required></textarea>
                                </div>
                                <div class="col-xl-12">
                                    <button class="common_btn" type="submit" name="contact">submit now</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        
        </div>
    </section>
    <!--============================
        CONTACT END
    ==============================-->


    <!--============================
        FOOTER START
    ==============================-->
    <?php include 'includes/footer.php'; ?>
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


<!-- Mirrored from html.narzotech.com/madifax/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 05 Feb 2025 09:31:59 GMT -->
</html>