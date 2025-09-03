<?php
include 'config.php';
$admin = new Admin();

if(!isset($_SESSION['u_id'])){
    header('location:signin.php');
}

if(!isset($_GET['id'])){
    header('location:lab_tests.php');
    exit;
}

$booking_id = $_GET['id'];
$user_id = $_SESSION['u_id'];

// Get booking info
$booking = $admin->ret("SELECT * FROM test_bookings WHERE booking_id = '$booking_id' AND user_id = '$user_id'")->fetch(PDO::FETCH_ASSOC);

if(!$booking){
    header('location:lab_tests.php');
    exit;
}

// Get booking details (tests)
$details = $admin->ret("SELECT * FROM booking_details WHERE booking_id = '$booking_id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed</title>
    <link rel="stylesheet" href="css/all.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        .section-title h2 {
            color: #2878EB;
            font-size: 36px;
            margin-bottom: 15px;
        }
        .section-title p {
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }
        .booking-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 30px;
            margin-bottom: 30px;
        }
        .booking-info {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .booking-info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .booking-info-label {
            font-weight: 500;
            color: #666;
        }
        .booking-info-value {
            font-weight: 500;
            color: #333;
        }
        .test-item {
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 15px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .test-price {
            font-size: 18px;
            color: #2878EB;
            font-weight: bold;
        }
        .booking-total {
            font-size: 18px;
            font-weight: bold;
            color: #2878EB;
            padding: 15px 0;
            border-top: 1px solid #dee2e6;
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
        }
        .success-icon {
            font-size: 80px;
            color: #28a745;
            margin-bottom: 20px;
        }
        .btn-primary {
            background: #2878EB;
            border-color: #2878EB;
            border-radius: 25px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #1b5fc7;
            border-color: #1b5fc7;
            transform: scale(1.05);
        }
        .btn-outline-primary {
            color: #2878EB;
            border-color: #2878EB;
            border-radius: 25px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }
        .btn-outline-primary:hover {
            background: #2878EB;
            color: white;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php';?>

    <section class="breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_text">
                        <h1>Booking Confirmed</h1>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="lab_tests.php">Lab Tests</a></li>
                            <li>Booking Confirmed</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pt_100 xs_pt_70 pb_100 xs_pb_70">
        <div class="container">
            <div class="text-center mb-5">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="section-title mb-4">
                    <h2>Booking Confirmed!</h2>
                    <p>Your lab tests have been successfully booked. Please find your booking details below.</p>
                </div>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Booking ID: <strong><?= $booking['booking_id'] ?></strong> (Please save this for reference)
                </div>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="booking-card">
                        <h4 class="mb-4">Appointment Details</h4>
                        
                        <!-- Add this after the existing booking info section -->
                        <div class="booking-info">
                            <div class="booking-info-row">
                                <span class="booking-info-label">Appointment Date:</span>
                                <span class="booking-info-value"><?= date('d M Y', strtotime($booking['appointment_date'])) ?></span>
                            </div>
                            <div class="booking-info-row">
                                <span class="booking-info-label">Appointment Time:</span>
                                <span class="booking-info-value"><?= $booking['appointment_time'] ?></span>
                            </div>
                            <div class="booking-info-row">
                                <span class="booking-info-label">Patient Name:</span>
                                <span class="booking-info-value"><?= $booking['patient_name'] ?></span>
                            </div>
                            <div class="booking-info-row">
                                <span class="booking-info-label">Status:</span>
                                <span class="booking-info-value">
                                    <span class="badge bg-warning">Pending Confirmation</span>
                                </span>
                            </div>
                        </div>
                        
                        <h5 class="mb-3">Booked Tests</h5>
                        
                        <?php
                        $total = 0;
                        while($test = $details->fetch(PDO::FETCH_ASSOC)) {
                            $total += $test['test_price'];
                        ?>
                        <div class="test-item">
                            <div>
                                <h5 class="mb-0"><?= $test['test_name'] ?></h5>
                            </div>
                            <div class="test-price">₹<?= $test['test_price'] ?></div>
                        </div>
                        <?php } ?>
                        
                        <!-- Modify the total amount display in the booking total section -->
                        <div class="booking-total">
                            <div>
                                <span>Total Amount:</span>
                                <?php if($booking['collection_type'] == 'home'): ?>
                                <div class="small text-muted">
                                    (Including ₹<?= $booking['home_collection_charge'] ?> home collection charge)
                                </div>
                                <?php endif; ?>
                            </div>
                            <span class="test-price">₹<?= $booking['total_amount'] ?></span>
                        </div>
                        
                        <!-- Add this to the Important Information section -->
                        <?php if($booking['collection_type'] == 'home'): ?>
                        <div class="mt-4">
                            <h5>Home Collection Instructions</h5>
                            <ul class="text-muted">
                                <li>Our phlebotomist will arrive at your address during the selected time slot.</li>
                                <li>Please ensure someone is available at the provided address.</li>
                                <li>Keep your phone accessible for coordination.</li>
                                <li>A clean and well-lit area is required for sample collection.</li>
                            </ul>
                        </div>
                        <?php else: ?>
                        <div class="mt-4">
                            <h5>Clinic Visit Instructions</h5>
                            <ul class="text-muted">
                                <li>Please arrive 15 minutes before your scheduled appointment time.</li>
                                <li>Bring a valid ID proof and this booking reference.</li>
                                <li>For fasting tests, please do not eat or drink anything (except water) for 8-12 hours prior to your test.</li>
                                <li>Keep this booking confirmation for your reference.</li>
                            </ul>
                        </div>
                        <?php endif; ?>
                        
                        <div class="d-flex justify-content-between mt-5">
                            <a href="tests.php" class="btn btn-outline-primary">
                                <i class="fas fa-flask me-2"></i>Book More Tests
                            </a>
                            <a href="my_bookings.php" class="btn btn-primary">
                                <i class="fas fa-calendar-alt me-2"></i>View My Bookings
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php';?>
    <script src="js/jquery-3.6.0.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>