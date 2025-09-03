<?php
include 'config.php';
$admin=new Admin();

if(!isset($_SESSION['u_id'])){
    header('location:signin.php');
}
?>
<!DOCTYPE html>
<html lang="en">


<!-- Replace the existing viewport meta tag -->


<!-- Mirrored from html.narzotech.com/madifax/appointment.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 05 Feb 2025 09:31:59 GMT -->
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment</title>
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
                        <h1>Appointment</h1>
                        <ul>
                            <li><a href="#">Home</a></li>
                            <li>Appointment</li>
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
        APPOINTMENT PAGE START
    ==============================-->
    <section class="appointment_page pt_100 xs_pt_65 pb_100 xs_pb_70">
        <div class="container">
            <div class="appointment_content">
                <div class="row">
                    <div class="col-xl-5 col-lg-6 wow fadeInLeft" data-wow-duration="1s">
                        <div class="appointment_page_img">
                            <img src="images/appoinment_page_img.png" alt="appointment" class="img-fluid w-100">
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-6 wow fadeInRight" data-wow-duration="1s">
                        <div class="appointment_page_text">
                            <?php
                            $id = $_GET['id'];
                            $doctor = $admin->ret("SELECT * FROM doctors WHERE d_id = '$id'")->fetch(PDO::FETCH_ASSOC);
                            
                            if(!$doctor) {
                                echo "<div class='alert alert-danger'>Doctor not found!</div>";
                                exit();
                            }
                            ?>
                            
                            <form id="appointment_form" method="post" action="controller/book_appointment.php">
                                <input type="hidden" name="doctor_id" value="<?=$id?>">
                                
                                <!-- Remove the duplicate time slots select element and update the form -->
                                <div class="mb-3">
                                    <label>Select Date:</label>
                                    <input type="date" id="appointment_date" name="appointment_date" 
                                           min="<?=date('Y-m-d')?>" 
                                           max="<?=date('Y-m-d', strtotime('+30 days'))?>" 
                                           class="form-control" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label>Available Time Slots:</label>
                                    <select id="time_slots" name="appointment_time" class="form-control" required>
                                        <option value="">Select date first</option>
                                    </select>
                                </div>
                            
                            <!-- Replace the old JavaScript with jQuery version -->

            <div class="mb-3">
                <label>Patient Name:</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email:</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Phone:</label>
                <input type="tel" name="phone" class="form-control" required pattern="[0-9]{10}">
            </div>
            <div class="mb-3">
                <label>Problem:</label>
                <textarea name="message" class="form-control" rows="5" required></textarea>
            </div>
            <!-- Replace the payment section with this -->
            <div class="card shadow">
                <div class="card-header text-center">
                    <h3>Appointment Details</h3>
                    <p>Consultation Fee: <strong><?=$doctor['d_fees'];?>₹</strong></p>
                    <input type="hidden" name="amount" value="<?=$doctor['d_fees'];?>">
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle"></i> Important Information:</h5>
                        <ul class="mb-0">
                            <li>Please arrive 15 minutes before your appointment time</li>
                            <li>Consultation fee will be collected at the clinic</li>
                            <li>Bring relevant medical records if any</li>
                            <li>Rescheduling needs to be done 24 hours prior</li>
                        </ul>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            I confirm that the information provided is correct and agree to the appointment terms
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="common_btn mt-4" name="book">
                <i class="fas fa-calendar-check"></i> Confirm Appointment
            </button>
            
            <!-- Payment Mode Selection -->


                <hr>

                <!-- Cash Payment Option -->

            </div>
        </div>
</div>
<br>

        </form>
    </div>  
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        APPOINTMENT PAGE END
    ==============================-->
    <!--============================
        HELPLINE START
    ==============================-->
    <!--============================
        HELPLINE END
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
    <script>
                            $(document).ready(function() {
                                $('#appointment_date').change(function() {
                                    var selectedDate = $(this).val();
                                    var doctorId = $('input[name="doctor_id"]').val();
                                    
                                    $.ajax({
                                        url: 'controller/fetch_slots.php',
                                        type: 'POST',
                                        data: {
                                            date: selectedDate,
                                            doctor_id: doctorId
                                        },
                                        success: function(response) {
                                            $('#time_slots').html(response);
                                        },
                                        error: function(xhr, status, error) {
                                            console.error('Error:', error);
                                            alert('Error fetching time slots. Please try again.');
                                        }
                                    });
                                });
                            });
                            </script>
</body>


<!-- Mirrored from html.narzotech.com/madifax/appointment.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 05 Feb 2025 09:31:59 GMT -->
</html>