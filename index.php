<?php
include 'config.php';
$admin=new Admin();

if(!isset($_SESSION['u_id'])){
    header('location:signin.php');
}
?>
<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from html.narzotech.com/madifax/ by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 05 Feb 2025 09:30:14 GMT -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, target-densityDpi=device-dpi" />
    <title>Index</title>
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
        BANNER START
    ==============================-->
    <!-- Update the banner section -->
    <section class="banner" style="background: url(images/banner_bg.jpg);">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-xxl-5 col-md-9 col-xl-6 col-lg-6 wow fadeInLeft" data-wow-duration="1s">
                    <div class="banner_text">
                        <h5><i class="fas fa-hospital"></i> Welcome to HEALTH CARE POLY CLINIC</h5>
                        <h1>Your Trusted Healthcare Partner in Kasaragod</h1>
                        <p>Experience comprehensive healthcare services with online appointments, lab tests, and home sample collection services.</p>
                        <div class="d-flex gap-3">
                            <a href="doctor.php" class="common_btn" style="height:50px;"><i class="fas fa-user-md"></i> Book Appointment</a>
                            <a href="tests.php" class="common_btn" style="height:50px;"><i class="fas fa-flask"></i> Book Lab Tests</a>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-6 col-xl-6 col-lg-6 wow fadeInRight" data-wow-duration="1s">
                    <div class="banner_img">
                        <img src="https://content.jdmagicbox.com/comp/kasaragod/g8/9999p4994.4994.190606110516.g5g8/catalogue/healthcare-polyclinic-kasaragod-0kyhbfz4oa.jpg" 
                             alt="Healthcare Polyclinic" class="img-fluid w-100" style="border-radius: 15px;">
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Update the about section -->
    <section class="about pt_100 xs_pt_70 pb_100 xs_pb_70">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-sm-12 col-lg-7 wow fadeInRight" data-wow-duration="1s">
                    <div class="common_heading">
                        <h5><i class="fas fa-clinic-medical"></i> About Us</h5>
                        <h2>HEALTH CARE POLY CLINIC</h2>
                        <p class="mb-4">Rated 4.18 on Google reviews, we are a specialized clinic in Kerala providing comprehensive healthcare services.</p>
                        
                        <div class="clinic-features mb-4">
                            <h5 class="mb-3">Our Services:</h5>
                            <ul class="about_iteam d-flex flex-wrap">
                                <li><i class="fas fa-calendar-check"></i> Online Appointment Booking</li>
                                <li><i class="fas fa-flask"></i> Advanced Lab Testing</li>
                                <li><i class="fas fa-home"></i> Home Sample Collection</li>
                                <li><i class="fas fa-laptop-medical"></i> Online Reports Access</li>
                                <li><i class="fas fa-user-md"></i> Expert Medical Care</li>
                            </ul>
                        </div>

                        <div class="clinic-contact">
                            <h5 class="mb-3">Visit Us:</h5>
                            <p><i class="fas fa-map-marker-alt text-primary"></i> Ayisha Complex, Padanna Road, Chervathur,<br>
                               Kasaragod - 671313 (Near Orimukk Junction)</p>
                            <p><i class="fas fa-phone text-primary"></i> <a href="tel:+917947415749">+91 7947415749</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Update the helpline section contact details -->
    <div class="helpline_contact_text">
        <p>Emergency Helpline</p>
        <a href="tel:+917947415749">+91 7947415749</a>
    </div>

    <!-- Update the process section -->
     
   
    </section>
    <!--============================
        BANNER END
    ==============================-->


    <!--============================
        ABOUT START
    ==============================-->
    <section class="about pt_100 xs_pt_70 pb_100 xs_pb_70">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-sm-9 col-lg-5 col-md-7 wow fadeInLeft" data-wow-duration="1s">
                <div class="about_img">
                    <div class="about_img_1">
                        <img src="images/about-img1.jpg" alt="about img" class="img-fluid w-100">
                    </div>
                    <div class="about_img_2">
                        <img src="images/about_img2.jpg" alt="about img" class="img-fluid w-100">
                        
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-sm-12 col-lg-7 wow fadeInRight" data-wow-duration="1s">
                <div class="common_heading">
                    <h5>About Us</h5>
                    <h2>Your Trusted Online Doctor Appointment Platform</h2>
                    <p>Our platform connects you with expert doctors, making it easy to book appointments from the comfort of your home. We ensure seamless scheduling, hassle-free consultations, and instant confirmations, so you get the medical care you need, whenever you need it.</p>
                </div>

                <ul class="about_iteam d-flex flex-wrap">
                    <li>Instant Online Appointments</li>
                    <li>Verified & Experienced Doctors</li>
                    <li>24/7 Appointment Booking</li>
                    <li>Secure & Confidential Consultations</li>
                    <li>Easy Rescheduling & Cancellations</li>
                </ul>
            </div>
        </div>
    </div>
    </section>
    <!--============================
        ABOUT END
    ==============================-->


 



    <!--============================
        PROCESS START
    ==============================-->
    <section class="process pt_100 xs_pt_70 pb_95 xs_pb_65" style="background: url(images/work_bg.jpg);">
    <div class="container process_shape">
        <div class="row">
            <div class="col-xl-12">
                <div class="common_heading center_heading mb_25">
                    <h5>How It Works</h5>
                    <h2>Easy Steps to Book Your Appointment</h2>
                </div>
            </div>
        </div>
        <div class="work_process_area">
            <div class="row">
                <div class="col-xl-3 col-sm-6 col-lg-3 wow fadeInUp" data-wow-duration="1s">
                    <div class="single_process">
                        <span class="process_number num1">01</span>
                        <h4>Select a Doctor</h4>
                        <p>Browse through our list of expert doctors and choose the one that fits your needs.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 col-lg-3 wow fadeInUp" data-wow-duration="1s">
                    <div class="single_process">
                        <span class="process_number num2">02</span>
                        <h4>Pick a Date & Time</h4>
                        <p>Select your preferred date and time slot from the available schedule.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 col-lg-3 wow fadeInUp" data-wow-duration="1s">
                    <div class="single_process">
                        <span class="process_number num3">03</span>
                        <h4>Confirm</h4>
                        <p>Provide your details and confirm the appointment with your details.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 col-lg-3 wow fadeInUp" data-wow-duration="1s">
                    <div class="single_process">
                        <span class="process_number num4">04</span>
                        <h4>Visit & Consultation</h4>
                        <p>Meet the doctor at the scheduled time and get the best medical care.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>
    <!--============================
        PROCESS END
    ==============================-->

    <!--============================
        HELPLINE START
    ==============================-->
    <div class="helpline pt_100 xs_pt_70 pb_100 xs_pb_70">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-xxl-6 col-lg-6 col-xl-6 wow fadeInLeft" data-wow-duration="1s">
                <div class="common_heading">
                    <h5>Emergency Helpline</h5>
                    <h2>Need Immediate Medical Assistance?</h2>
                    <p>Our doctors and emergency response team are available 24/7 to assist you with urgent medical needs. 
                       Contact us anytime for emergency consultations, ambulance services, or urgent appointments.</p>
                </div>
                <ul class="helpline_iteam">
                    <li>24/7 Emergency Support & Consultation.</li>
                    <li>Instant Doctor Availability for Urgent Cases.</li>
                    <li>Emergency Ambulance & Medical Assistance.</li>
                </ul>

                <ul class="d-flex flex-wrap helpline_contact">
                <li>
                        <span><i class="fas fa-phone-alt"></i></span>
                        <div class="helpline_contact_text">
                            <p>Emergency Helpline</p>
                            <a href="tel:+918880865182">+91 7947115445</a>
                        </div>
                    </li>
                    <li>
                        <span><i class="fas fa-envelope"></i></span>
                        <div class="helpline_contact_text">
                            <p>Quick Support Email</p>
                            <a href="mailto:support@yourclinic.com">healthcarepolyclinic.com</a>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="col-xxl-5 col-lg-6 col-xl-6 wow fadeInRight" data-wow-duration="1s">
                <div class="helpline_img">
                    <img src="images/helpline_img.png" alt="Emergency Contact" class="img-fluid w-100">
                </div>
            </div>
        </div>
    </div>
</div>
    <!--============================
        HELPLINE END
    ==============================-->
    <!--============================
        FOOTER START
    ==============================-->
    <?php include 'includes/footer.php' ?>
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


<!-- Mirrored from html.narzotech.com/madifax/ by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 05 Feb 2025 09:30:50 GMT -->
</html>