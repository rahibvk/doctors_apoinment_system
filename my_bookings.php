<?php
include 'config.php';
$admin = new Admin();

if(!isset($_SESSION['u_id'])){
    header('location:signin.php');
}

$user_id = $_SESSION['u_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Test Bookings</title>
    <link rel="stylesheet" href="css/all.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .booking-list {
            max-width: 1200px;
            margin: 0 auto;
        }
        .booking-item {
            border: 1px solid #ddd;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }
        .booking-id {
            font-size: 16px;
            color: #333;
            font-weight: 500;
        }
        .booking-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        .info-group {
            padding: 12px;
            background: #f0f2f5;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
        }
        .test-list {
            background: #f0f2f5;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
        }
        .test-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .test-item:last-child {
            border-bottom: none;
        }
        .action-btn {
            border: 1px solid #ddd;
            padding: 6px 15px;
            border-radius: 4px;
            font-size: 14px;
            background: #fff;
            cursor: pointer;
            margin-left: 8px;
            font-weight: 500;
        }
        .cancel-btn {
            color: #dc3545;
            border-color: #dc3545;
        }
        .cancel-btn:hover {
            background: #dc3545;
            color: white;
        }
        .feedback-btn {
            color: #198754;
            border-color: #198754;
        }
        .feedback-btn:hover {
            background: #198754;
            color: white;
        }
        .status-badge {
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 500;
        }
        .status-pending { background: #fff3cd; color: #664d03; border: 1px solid #ffecb5; }
        .status-completed { background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .status-cancelled { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
        
        /* Make text darker and more visible */
        .booking-item strong {
            color: #333;
        }
        .test-item span {
            color: #333;
        }
        .test-price {
            font-weight: 500;
            color: #333;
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
                        <h1>My Test Bookings</h1>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li>My Bookings</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pt_100 xs_pt_70 pb_100 xs_pb_70">
        <div class="container">
            <?php
            $bookings = $admin->ret("SELECT * FROM test_bookings WHERE user_id = '$user_id' ORDER BY booking_date DESC");
            while($booking = $bookings->fetch(PDO::FETCH_ASSOC)):
                $tests = $admin->ret("SELECT * FROM booking_details WHERE booking_id = '{$booking['booking_id']}'");
                // Check if feedback exists
                $feedback_exists = $admin->ret("SELECT * FROM test_feedback WHERE booking_id = '{$booking['booking_id']}'")->rowCount() > 0;
            ?>
            <!-- Add this before closing body tag -->
            <div class="modal fade" id="feedbackModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Provide Your Feedback</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="feedbackForm" method="post" action="controller/feedback.php">
                                <input type="hidden" name="booking_id" id="feedbackBookingId">
                                
                                <div class="mb-3">
                                    <label>Rating</label>
                                    <div class="rating-container">
                                        <label class="rating-label">How would you rate your experience?</label>
                                        <div class="rating">
                                            <?php for($i = 5; $i >= 1; $i--): ?>
                                            <input type="radio" name="rating" value="<?=$i?>" id="star<?=$i?>" required>
                                            <label for="star<?=$i?>" title="<?=$i?> stars">★</label>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label>Comments</label>
                                    <textarea class="form-control" name="comments" rows="3" required></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Submit Feedback</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update the booking item template -->
            <div class="booking-item">
                <div class="booking-header">
                    <div>
                        <span class="booking-id">#<?=$booking['booking_id']?></span>
                        <span class="status-badge status-<?=strtolower($booking['booking_status'])?>">
                            <?=ucfirst($booking['booking_status'])?>
                        </span>
                    </div>
                    <div>
                        <?php if($booking['booking_status'] == 'completed' && !$feedback_exists): ?>
                        <button class="action-btn feedback-btn" onclick="openFeedback('<?=$booking['booking_id']?>')">
                            <i class="fas fa-star"></i> Feedback
                        </button>
                        <?php endif; ?>
                        <?php if($booking['booking_status'] == 'pending'): ?>
                        <button class="action-btn cancel-btn" onclick="cancelBooking('<?=$booking['booking_id']?>')">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Update the booking-info div to include collection details -->
                <div class="booking-info">
                    <div>
                        <div><strong>Patient:</strong> <?=$booking['patient_name']?></div>
                        <div><strong>Age/Gender:</strong> <?=$booking['patient_age']?>/<?=$booking['patient_gender']?></div>
                    </div>
                    <div>
                        <div><strong>Date:</strong> <?=date('d M Y', strtotime($booking['appointment_date']))?></div>
                        <div><strong>Time:</strong> <?=$booking['appointment_time']?></div>
                    </div>
                    <div>
                        <div>
                            <strong>Collection Type:</strong> 
                            <?php if($booking['collection_type'] == 'home'): ?>
                                <span class="badge bg-info">Home Collection</span>
                            <?php else: ?>
                                <span class="badge bg-primary">At Clinic</span>
                            <?php endif; ?>
                        </div>
                        <?php if($booking['collection_type'] == 'home'): ?>
                            <div class="mt-2">
                                <strong>Address:</strong><br>
                                <?=$booking['collection_address']?>,<br>
                                <?=$booking['collection_city']?> - <?=$booking['collection_pincode']?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Update the test-list div to show home collection charge if applicable -->
                <div class="test-list">
                    <?php while($test = $tests->fetch(PDO::FETCH_ASSOC)): ?>
                        <div class="test-item">
                            <span><?=$test['test_name']?></span>
                            <span>₹<?=$test['test_price']?></span>
                        </div>
                    <?php endwhile; ?>
                    
                    <?php if($booking['collection_type'] == 'home'): ?>
                        <div class="test-item">
                            <span>Home Collection Charge</span>
                            <span>₹<?=$booking['home_collection_charge']?></span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="test-item" style="font-weight: bold;">
                        <span>Total Amount</span>
                        <span>₹<?=$booking['total_amount']?></span>
                    </div>
                </div>

                <!-- Replace the existing reports section with this -->
                <?php 
                $reports = $admin->ret("SELECT * FROM test_reports WHERE booking_id = '{$booking['booking_id']}'");
                if($reports->rowCount() > 0): 
                ?>
                <div class="mt-3">
                    <button class="btn btn-info btn-sm" onclick="openReports('<?=$booking['booking_id']?>')">
                        <i class="fas fa-file-medical"></i> View Reports (<?=$reports->rowCount()?>)
                    </button>
                </div>
                
                <!-- Add this modal for each booking -->
                <div class="modal fade" id="reportsModal_<?=$booking['booking_id']?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Test Reports - Booking #<?=$booking['booking_id']?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="report-grid">
                                    <?php 
                                    while($report = $reports->fetch(PDO::FETCH_ASSOC)): 
                                        $file_ext = strtolower(pathinfo($report['file_name'], PATHINFO_EXTENSION));
                                    ?>
                                    <div class="report-card">
                                        <div class="report-preview">
                                            <?php if(in_array($file_ext, ['jpg', 'jpeg', 'png'])): ?>
                                                <img src="admin/controller/<?=$report['file_path']?>" alt="Report">
                                            <?php else: ?>
                                                <i class="fas fa-file-pdf file-icon"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="report-info">
                                            <h6 class="text-truncate" title="<?=$report['file_name']?>"><?=$report['file_name']?></h6>
                                            <p class="text-muted mb-2"><?=date('d M Y', strtotime($report['uploaded_at']))?></p>
                                            <a href="admin/controller/<?=$report['file_path']?>" class="btn btn-primary btn-sm w-100" target="_blank">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Add this to your existing styles -->
                <style>
                    .report-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                        gap: 20px;
                        padding: 15px;
                    }
                    .report-card {  
                        border: 1px solid #ddd;
                        border-radius: 8px;
                        overflow: hidden;   
                        height: 100%;
                        display: flex;
                        flex-direction: column;
                        background: #fff;
                    }
                    .report-preview {
                        height: 200px;
                        background: #f8f9fa;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        padding: 15px;
                    }
                    .report-preview img {
                        width: 100%;
                        height: 100%;
                        object-fit: contain;
                    }
                    .report-info {
                        padding: 15px;
                        flex-grow: 1;
                        display: flex;
                        flex-direction: column;
                    }
                    .report-info h6 {
                        margin-bottom: 10px;
                        font-size: 14px;
                    }
                    .report-info .btn {
                        margin-top: auto;
                    }
                    .file-icon {
                        font-size: 48px;
                        color: #dc3545;
                    }
                </style>
                
                <!-- Add this to your existing JavaScript -->
                <script>
                function openReports(bookingId) {
                    new bootstrap.Modal(document.getElementById('reportsModal_' + bookingId)).show();
                }
                </script>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <?php include 'includes/footer.php';?>
    <script src="js/jquery-3.6.0.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>

<script>
function cancelBooking(bookingId) {
    if(confirm('Are you sure you want to cancel this booking?')) {
        window.location.href = 'cancel_booking.php?id=' + bookingId;
    }
}

function openFeedback(bookingId) {
    document.getElementById('feedbackBookingId').value = bookingId;
    new bootstrap.Modal(document.getElementById('feedbackModal')).show();
}
</script>

<style>
    .booking-list {
        max-width: 1200px;
        margin: 0 auto;
    }
    .booking-item {
        border: 1px solid #ddd;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .booking-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #ddd;
    }
    .booking-id {
        font-size: 16px;
        color: #333;
        font-weight: 500;
    }
    .booking-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
        margin-bottom: 15px;
    }
    .info-group {
        padding: 12px;
        background: #f0f2f5;
        border-radius: 6px;
        border: 1px solid #e0e0e0;
    }
    .test-list {
        background: #f0f2f5;
        padding: 15px;
        border-radius: 6px;
        border: 1px solid #e0e0e0;
    }
    .test-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #e0e0e0;
    }
    .test-item:last-child {
        border-bottom: none;
    }
    .action-btn {
        border: 1px solid #ddd;
        padding: 6px 15px;
        border-radius: 4px;
        font-size: 14px;
        background: #fff;
        cursor: pointer;
        margin-left: 8px;
        font-weight: 500;
    }
    .cancel-btn {
        color: #dc3545;
        border-color: #dc3545;
    }
    .cancel-btn:hover {
        background: #dc3545;
        color: white;
    }
    .feedback-btn {
        color: #198754;
        border-color: #198754;
    }
    .feedback-btn:hover {
        background: #198754;
        color: white;
    }
    .status-badge {
        padding: 5px 12px;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 500;
    }
    .status-pending { background: #fff3cd; color: #664d03; border: 1px solid #ffecb5; }
    .status-completed { background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
    .status-cancelled { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
    
    /* Make text darker and more visible */
    .booking-item strong {
        color: #333;
    }
    .test-item span {
        color: #333;
    }
    .test-price {
        font-weight: 500;
        color: #333;
    }
    .rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 5px;
        margin: 10px 0;
    }
    .rating input[type="radio"] {
        display: none;
    }
    .rating label {
        cursor: pointer;
        font-size: 25px;
        color: #ddd;
        transition: all 0.2s ease;
    }
    .rating label:hover,
    .rating label:hover ~ label,
    .rating input[type="radio"]:checked ~ label {
        color: #ffd700;
    }
    .rating-container {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
    }
    .rating-label {
        display: block;
        margin-bottom: 10px;
        font-weight: 500;
        color: #333;
    }
</style>
