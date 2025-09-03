<!-- Replace the entire content with this updated version -->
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
    <title>My Appointments</title>
    <link rel="stylesheet" href="css/all.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php';?>
    <br><br><br>

    <section class="breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_text">
                        <h1>My Appointments Bookings</h1>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li>My Appointments</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        <div class="booking-grid">
            <?php
            $appointments = $admin->ret("SELECT a.*, d.d_name, d.d_specialization 
                FROM appointments a 
                JOIN doctors d ON a.doctor_id = d.d_id 
                WHERE a.user_id = '$user_id' 
                ORDER BY a.appointment_date DESC");
            
            while($app = $appointments->fetch(PDO::FETCH_ASSOC)):
                $feedback_exists = $admin->ret("SELECT * FROM appointment_feedback 
                    WHERE appointment_id = '{$app['appointment_id']}'")->rowCount() > 0;
            ?>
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
                        <span><?=$app['appointment_time']?></span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-stethoscope"></i>
                        <span><?=$app['problem']?></span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-rupee-sign"></i>
                        <span><?=$app['fee']?></span>
                    </div>
                </div>
                <div class="card-actions">
                    <?php if($app['status'] == 'pending'): ?>
                        <button onclick="cancelAppointment(<?=$app['appointment_id']?>)" class="cancel-btn">
                            <i class="fas fa-times"></i> Cancel Appointment
                        </button>
                    <?php elseif($app['status'] == 'completed' && !$feedback_exists): ?>
                        <button onclick="openFeedback(<?=$app['appointment_id']?>)" class="btn btn-primary btn-sm">
                            <i class="fas fa-star"></i> Give Feedback
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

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

    <?php include 'includes/footer.php';?>
    <script src="js/jquery-3.6.0.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>

    <script>
    function openFeedback(id) {
        document.getElementById('feedback_appointment_id').value = id;
        new bootstrap.Modal(document.getElementById('feedbackModal')).show();
    }

    function cancelAppointment(id) {
        if(confirm('Are you sure you want to cancel this appointment?')) {
            window.location.href = 'controller/cancel_appointment.php?id=' + id;
        }
    }
    </script>

    <style>
    .profile-header {
        background: rgb(108, 157, 225);
        padding: 30px 0;
        color: white;
    }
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
        padding: 15px;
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
    .rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }
    .rating input { display: none; }
    .rating label {
        cursor: pointer;
        padding: 5px;
        color: #ddd;
    }
    .rating input:checked ~ label { color: #ffd700; }
    .rating label:hover,
    .rating label:hover ~ label { color: #ffd700; }
    </style>
</body>
</html>