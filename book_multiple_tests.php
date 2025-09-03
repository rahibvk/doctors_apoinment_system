<?php
include 'config.php';
$admin = new Admin();

if(!isset($_SESSION['u_id'])){
    header('location:signin.php');
}

// Check if cart is empty
if(!isset($_SESSION['test_cart']) || empty($_SESSION['test_cart'])){
    header('location:lab_tests.php');
    exit;
}

// Get user info
$user_id = $_SESSION['u_id'];
$user = $admin->ret("SELECT * FROM user WHERE u_id = '$user_id'")->fetch(PDO::FETCH_ASSOC);

// Process booking form
if(isset($_POST['confirm_booking'])){
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $patient_name = $_POST['patient_name'];
    $patient_age = $_POST['patient_age'];
    $patient_gender = $_POST['patient_gender'];
    $patient_phone = $_POST['patient_phone'];
    $patient_email = $_POST['patient_email'];
    $special_instructions = $_POST['special_instructions'];
    
    // Create a group booking
    $booking_id = uniqid('BKG');
    $total_amount = 0;
    
    // Get total amount
    foreach($_SESSION['test_cart'] as $test_id){
        $test = $admin->ret("SELECT test_price FROM lab_tests WHERE test_id = '$test_id'")->fetch(PDO::FETCH_ASSOC);
        $total_amount += $test['test_price'];
    }
    
    // In the form processing section, after getting other POST values
    $collection_type = $_POST['collection_type'];
    $address = '';
    $city = '';
    $pincode = '';
    $home_collection_charge = 0;
    
    if($collection_type === 'home') {
        $address = $_POST['address'];
        $city = $_POST['city'];
        $pincode = $_POST['pincode'];
        $home_collection_charge = 150;
        $total_amount += $home_collection_charge;
    }
    
    // Modify the booking SQL query to include new fields
    $booking_sql = "INSERT INTO test_bookings (
        booking_id, 
        user_id, 
        booking_date, 
        appointment_date, 
        appointment_time, 
        patient_name, 
        patient_age, 
        patient_gender, 
        patient_phone, 
        patient_email, 
        special_instructions, 
        collection_type,
        collection_address,
        collection_city,
        collection_pincode,
        home_collection_charge,
        total_amount, 
        booking_status
    ) VALUES (
        '$booking_id', 
        '$user_id', 
        NOW(), 
        '$appointment_date', 
        '$appointment_time', 
        '$patient_name', 
        '$patient_age', 
        '$patient_gender', 
        '$patient_phone', 
        '$patient_email', 
        '$special_instructions',
        '$collection_type',
        '$address',
        '$city',
        '$pincode',
        '$home_collection_charge',
        '$total_amount', 
        'pending'
    )";
    
    $booking_result = $admin->cud($booking_sql,"inserted");
    
    if($booking_result){
        // Insert booking details (tests)
        foreach($_SESSION['test_cart'] as $test_id){
            $test = $admin->ret("SELECT * FROM lab_tests WHERE test_id = '$test_id'")->fetch(PDO::FETCH_ASSOC);
            $test_name = $test['test_name'];
            $test_price = $test['test_price'];
            
            $detail_sql = "INSERT INTO booking_details (
                booking_id, 
                test_id, 
                test_name, 
                test_price
            ) VALUES (
                '$booking_id', 
                '$test_id', 
                '$test_name', 
                '$test_price'
            )";
            
            $admin->cud($detail_sql,"inserted");
        }
        
        // Clear cart after successful booking
        $_SESSION['test_cart'] = array();
        
        // Redirect to success page or booking details
        header('location:booking_success.php?id='.$booking_id);
        exit;
    }
}

// Calculate total
$total_price = 0;
$total_duration = 0;

foreach($_SESSION['test_cart'] as $test_id){
    $test = $admin->ret("SELECT * FROM lab_tests WHERE test_id = '$test_id'")->fetch(PDO::FETCH_ASSOC);
    if($test){
        $total_price += $test['test_price'];
        $total_duration += $test['test_duration'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Multiple Tests</title>
    <link rel="stylesheet" href="css/all.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .test-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .test-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .test-icon {
            font-size: 40px;
            color: #2878EB;
            margin-bottom: 20px;
        }
        .test-price {
            font-size: 24px;
            color: #2878EB;
            font-weight: bold;
        }
        .test-duration {
            color: #666;
            font-size: 14px;
        }
        .book-btn {
            background: #2878EB;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .book-btn:hover {
            background: #1b5fc7;
            color: white;
            transform: scale(1.05);
        }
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
        /* Cart styles */
        .cart-section {
            background-color: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 50px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .cart-item {
            background: white;
            border-radius: 10px;
            margin-bottom: 15px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .cart-total {
            font-size: 18px;
            font-weight: bold;
            color: #2878EB;
            padding: 15px 0;
            border-top: 1px solid #dee2e6;
            margin-top: 15px;
        }
        /* Form styles */
        .form-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 30px;
        }
        .form-label {
            font-weight: 500;
            color: #333;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
        }
        .form-control:focus, .form-select:focus {
            border-color: #2878EB;
            box-shadow: 0 0 0 0.25rem rgba(40, 120, 235, 0.25);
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
                        <h1>Book Multiple Tests</h1>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="lab_tests.php">Lab Tests</a></li>
                            <li>Book Tests</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pt_100 xs_pt_70 pb_100 xs_pb_70">
        <div class="container">
            <div class="section-title mb-5">
                <h2>Complete Your Booking</h2>
                <p>You're booking the following tests</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="cart-section h-100">
                        <h4 class="mb-4">Selected Tests</h4>
                        
                        <?php 
                        foreach($_SESSION['test_cart'] as $cart_test_id) {
                            $cart_test = $admin->ret("SELECT * FROM lab_tests WHERE test_id = '$cart_test_id'")->fetch(PDO::FETCH_ASSOC);
                            if($cart_test) {
                        ?>
                        <div class="cart-item">
                            <div>
                                <h5 class="mb-1"><?= $cart_test['test_name'] ?></h5>
                                <div class="text-muted small">
                                    <i class="fas fa-clock me-1"></i> <?= $cart_test['test_duration'] ?> minutes
                                </div>
                            </div>
                            <div class="test-price">
                                ₹<?= $cart_test['test_price'] ?>
                            </div>
                        </div>
                        <?php 
                            }
                        }
                        ?>
                        
                        <div class="cart-total d-flex justify-content-between">
                            <div>
                                <span>Total:</span>
                                <div class="text-muted small">
                                    <i class="fas fa-clock me-1"></i> Approx. <?= $total_duration ?> minutes
                                </div>
                            </div>
                            <div class="test-price">₹<?= $total_price ?></div>
                        </div>
                        
                        <div class="mt-4">
                            <a href="lab_tests.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-edit me-2"></i>Edit Selection
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-8">
                    <div class="form-card">
                        <h4 class="mb-4">Patient Information</h4>
                        
                        <form method="POST">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Appointment Date</label>
                                    <input type="date" name="appointment_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Preferred Time</label>
                                    <select name="appointment_time" class="form-select" required>
                                        <option value="">Select Time</option>
                                        <option value="08:00 AM">08:00 AM</option>
                                        <option value="09:00 AM">09:00 AM</option>
                                        <option value="10:00 AM">10:00 AM</option>
                                        <option value="11:00 AM">11:00 AM</option>
                                        <option value="12:00 PM">12:00 PM</option>
                                        <option value="01:00 PM">01:00 PM</option>
                                        <option value="02:00 PM">02:00 PM</option>
                                        <option value="03:00 PM">03:00 PM</option>
                                        <option value="04:00 PM">04:00 PM</option>
                                        <option value="05:00 PM">05:00 PM</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Patient Name</label>
                                    <input type="text" name="patient_name" class="form-control" required value="<?= isset($user['u_name']) ? $user['u_name'] : '' ?>">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Age</label>
                                    <input type="number" name="patient_age" class="form-control" required min="1" max="120">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Gender</label>
                                    <select name="patient_gender" class="form-select" required>
                                        <option value="">Select</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <input type="number" name="patient_phone" class="form-control" required value="<?=$user['u_phone']; ?>" pattern="[0-9]{10}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="patient_email" class="form-control" required value="<?= isset($user['u_email']) ? $user['u_email'] : '' ?>">
                                </div>
                            </div>
                            
                            <!-- Add after the special instructions textarea -->
                            <div class="mb-4">
                                <label class="form-label">Sample Collection</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input type="radio" name="collection_type" id="clinic" value="clinic" checked onchange="toggleAddress(this)">
                                        <label class="form-check-label" for="clinic">
                                            At Clinic
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input type="radio" name="collection_type" id="home" value="home" onchange="toggleAddress(this)">
                                        <label class="form-check-label" for="home">
                                            Home Collection (+₹150)
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div id="addressSection" class="mb-4" style="display: none;">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Complete Address</label>
                                        <textarea name="address" class="form-control" rows="3" placeholder="Enter your complete address"></textarea>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">City</label>
                                        <input type="text" name="city" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Pincode</label>
                                        <input type="text" name="pincode" class="form-control" pattern="[0-9]{6}">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Special Instructions (optional)</label>
                                <textarea name="special_instructions" class="form-control" rows="3" placeholder="Any specific requirements or medical conditions we should know about?"></textarea>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" name="confirm_booking" class="btn book-btn">
                                    <i class="fas fa-calendar-check me-2"></i>Confirm Booking
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php';?>
    <script src="js/jquery-3.6.0.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
    function toggleAddress(radio) {
        const addressSection = document.getElementById('addressSection');
        const isHome = radio.value === 'home';
        addressSection.style.display = isHome ? 'block' : 'none';
        
        // Update total price
        const homeCharge = 150;
        const baseTotal = <?= $total_price ?>;
        const totalElement = document.querySelector('.cart-total .test-price');
        totalElement.innerHTML = '₹' + (isHome ? baseTotal + homeCharge : baseTotal);
    }
    </script>
</body>
</html>