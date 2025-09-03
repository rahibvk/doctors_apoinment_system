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
    <link rel="stylesheet" href="css/style.css">
    <style>
        .profile-header {
            background:rgb(108, 157, 225);
            padding: 30px 0;
            color: white;
        }
        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid white;
            object-fit: cover;
        }
        .nav-pills .nav-link.active {
            background-color: #2878EB;
        }
        .appointment-card, .test-card {
            border-left: 4px solid #2878EB;
            margin-bottom: 15px;
            transition: transform 0.2s;
        }
        .appointment-card:hover, .test-card:hover {
            transform: translateX(5px);
        }
        .status-pending { color: #ffc107; }
        .status-confirmed { color: #28a745; }
        .status-completed { color: #17a2b8; }
        .status-cancelled { color: #dc3545; }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <br><br><br>

    <div class="profile-header">
        <div class="container">
            <div class="row align-items-center">
            <br><br><br>            <br><br><br>


                <div class="col-md-9">
                    <h2><?=$user['u_name']?></h2>
                    <p><i class="fas fa-envelope"></i> <?=$user['u_email']?></p>
                    <p><i class="fas fa-phone"></i> <?=$user['u_phone']?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <ul class="nav nav-pills mb-4" id="profileTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="appointments-tab" data-bs-toggle="pill" href="#appointments">
                    <i class="fas fa-calendar-check"></i> My Appointments
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tests-tab" data-bs-toggle="pill" href="#tests">
                    <i class="fas fa-flask"></i> Lab Tests
                </a>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="appointments">
                <div class="booking-grid">
                    <?php
                    $appointments = $admin->ret("SELECT a.*, d.d_name, d.d_specialization 
                                              FROM appointments a 
                                              INNER JOIN doctors d ON a.doctor_id = d.d_id 
                                              WHERE a.user_id = '$user_id' 
                                              ORDER BY a.appointment_date DESC");
                    
                    while($app = $appointments->fetch(PDO::FETCH_ASSOC)): ?>
                        <div class="booking-card">
                            <div class="card-header">
                                <h5 class="mb-0">Dr. <?=$app['d_name']?></h5>
                                <small><?=$app['d_specialization']?></small>
                            </div>
                            <div class="card-content">
                                <span class="status-badge status-<?=strtolower($app['status'])?>">
                                    <i class="fas fa-circle"></i> <?=ucfirst($app['status'])?>
                                </span>
                                <div class="info-item">
                                    <i class="far fa-calendar"></i>
                                    <span><?=date('d M Y', strtotime($app['appointment_date']))?></span>
                                </div>
                                <div class="info-item">
                                    <i class="far fa-clock"></i>
                                    <span><?=date('h:i A', strtotime($app['appointment_time']))?></span>
                                </div>
                            </div>
                            <!-- Inside the appointments while loop, after the card-actions div -->
                            <div class="card-actions">
                                <?php if($app['status'] == 'pending'): ?>
                                    <button onclick="cancelAppointment(<?=$app['appointment_id']?>)" class="cancel-btn">
                                        <i class="fas fa-times"></i> Cancel Appointment
                                    </button>
                                <?php elseif($app['status'] == 'completed'): 
                                    // Check if feedback exists
                                    $feedback_check = $admin->ret("SELECT * FROM appointment_feedback 
                                                     WHERE appointment_id = '{$app['appointment_id']}'");
                                    if($feedback_check->rowCount() == 0): ?>
                                        <button onclick="openFeedback(<?=$app['appointment_id']?>)" class="btn btn-primary btn-sm">
                                            <i class="fas fa-star"></i> Give Feedback
                                        </button>
                                    <?php else: ?>
                                        <span class="text-success"><i class="fas fa-check-circle"></i> Feedback Submitted</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <div class="tab-pane fade" id="tests">
                <div class="booking-grid">
                    <?php
                    $tests = $admin->ret("SELECT b.*, t.test_name, t.test_price 
                                        FROM lab_test_bookings b 
                                        INNER JOIN lab_tests t ON b.test_id = t.test_id 
                                        WHERE b.user_id = '$user_id' 
                                        ORDER BY b.test_date DESC");
                    
                    while($test = $tests->fetch(PDO::FETCH_ASSOC)): ?>
                        <div class="booking-card">
                            <div class="card-header">
                                <h5 class="mb-0"><?=$test['test_name']?></h5>
                                <small>₹<?=$test['test_price']?></small>
                            </div>
                            <div class="card-content">
                                <span class="status-badge status-<?=strtolower($test['booking_status'])?>">
                                    <i class="fas fa-circle"></i> <?=ucfirst($test['booking_status'])?>
                                </span>
                                <div class="info-item">
                                    <i class="far fa-calendar"></i>
                                    <span><?=date('d M Y', strtotime($test['test_date']))?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-user"></i>
                                    <span><?=$test['patient_name']?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-venus-mars"></i>
                                    <span><?=$test['gender']?>, <?=$test['age']?> years</span>
                                </div>
                            </div>
                            <div class="card-actions">
                                <?php if($test['booking_status'] == 'pending'): ?>
                                    <button onclick="cancelTest(<?=$test['booking_id']?>)" class="cancel-btn">
                                        <i class="fas fa-times"></i> Cancel Test
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Replace the script tags section with this -->
    <?php include 'includes/footer.php'; ?>
    
    <!-- Update jQuery path -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    
    <script>
    // Move openFeedback function outside document.ready
    function openFeedback(id) {
        document.getElementById('feedback_appointment_id').value = id;
        var myModal = new bootstrap.Modal(document.getElementById('feedbackModal'));
        myModal.show();
    }

    function cancelAppointment(id) {
        if(confirm('Are you sure you want to cancel this appointment?')) {
            window.location.href = 'controller/cancel_appointment.php?id=' + id;
        }
    }

    function cancelTest(id) {
        if(confirm('Are you sure you want to cancel this test booking?')) {
            window.location.href = 'controller/cancel_test.php?id=' + id;
        }
    }
    </script>

    <!-- Add this before the closing body tag -->
    <!-- Feedback Modal -->
    <div class="modal fade" id="feedbackModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="feedbackForm" action="controller/submit_feedback.php" method="post">
                    <input type="hidden" name="appointment_id" id="feedback_appointment_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Your Feedback</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Rating</label>
                            <div class="rating">
                                <?php for($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" name="rating" value="<?=$i?>" id="star<?=$i?>" required>
                                <label for="star<?=$i?>"><i class="fas fa-star"></i></label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Comments</label>
                            <textarea name="comments" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit Feedback</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add these styles -->
    <style>
        .rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
        .rating input {
            display: none;
        }
        .rating label {
            cursor: pointer;
            padding: 5px;
            color: #ddd;
        }
        .rating input:checked ~ label {
            color: #ffd700;
        }
        .rating label:hover,
        .rating label:hover ~ label {
            color: #ffd700;
        }
    </style>

    <!-- Add this to your JavaScript -->
    <style>
        .booking-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px 0;
        }
        .booking-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .booking-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .card-header {
            background: linear-gradient(45deg, #2878EB, #1b5fc7);
            color: white;
            padding: 15px;
            font-weight: 500;
        }
        .card-content {
            padding: 15px;
        }
        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .info-item i {
            width: 20px;
            margin-right: 10px;
            color: #2878EB;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 10px;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d4edda; color: #155724; }
        .status-completed { background: #d1ecf1; color: #0c5460; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .card-actions {
            padding: 15px;
            border-top: 1px solid #eee;
            text-align: right;
        }
        .cancel-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .cancel-btn:hover {
            background: #c82333;
        }
        .cancel-btn[disabled] {
            background: #6c757d;
            cursor: not-allowed;
        }
    </style>