<?php
include 'config.php';
$admin = new Admin();

if(!isset($_SESSION['u_id'])){
    header('location:signin.php');
}

$test_id = $_GET['id'];
$test = $admin->ret("SELECT * FROM lab_tests WHERE test_id = '$test_id'")->fetch(PDO::FETCH_ASSOC);

if(!$test) {
    echo "<script>alert('Test not found!'); window.location.href='lab_tests.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Test - <?=$test['test_name']?></title>
    <link rel="stylesheet" href="css/all.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/test-booking.css">
</head>
<body>
    <?php include 'includes/navbar.php';?>
<br><br><br><br><br><br>

    <div class="booking-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card booking-card">
                        <!-- <div class="booking-header text-center">
                            <h2 class="mb-2"><?=$test['test_name']?></h2>
                            <p class="mb-0">Complete your booking details below</p>
                        </div> -->
                        
                        <div class="card-body p-4 p-lg-5">
                            <div class="test-info mb-4">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h5 class="mb-3">Test Information</h5>
                                        <ul class="list-unstyled info-list mb-0">
                                            <li><i class="fas fa-clock"></i> Duration: <?=$test['test_duration']?> mins</li>
                                            <li><i class="fas fa-rupee-sign"></i> Fee: ₹<?=$test['test_price']?></li>
                                            <li><i class="fas fa-info-circle"></i> <?=$test['test_description']?></li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                        <div class="test-icon">
                                            <i class="fas fa-flask fa-3x text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <form action="controller/book_test.php" method="POST">
                                <input type="hidden" name="test_id" value="<?=$test['test_id']?>">
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Select Date</label>
                                        <input type="date" name="test_date" class="form-control" 
                                               min="<?=date('Y-m-d')?>" 
                                               max="<?=date('Y-m-d', strtotime('+30 days'))?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Patient Name</label>
                                        <input type="text" name="name" class="form-control" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Age</label>
                                        <input type="number" name="age" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Gender</label>
                                        <select name="gender" class="form-control" required>
                                            <option value="">Select Gender</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="tel" name="phone" class="form-control" pattern="[0-9]{10}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>
                                </div>

                                <div class="terms-box">
                                    <h5 class="mb-3"><i class="fas fa-clipboard-list me-2"></i>Important Notes</h5>
                                    <ul class="mb-0">
                                        <li>Please arrive 10 minutes before your scheduled time</li>
                                        <li>Bring valid ID proof</li>
                                        <li>Fasting may be required for some tests</li>
                                        <li>Payment will be collected at the laboratory</li>
                                    </ul>
                                    
                                    <div class="form-check mt-3">
                                        <input class="form-check-input" type="checkbox" name="terms" required>
                                        <label class="form-check-label">
                                            I agree to the terms and conditions
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" name="book_test" class="submit-btn mt-4">
                                    <i class="fas fa-calendar-check me-2"></i>Confirm Booking
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php';?>
    <script src="js/jquery-3.6.0.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>