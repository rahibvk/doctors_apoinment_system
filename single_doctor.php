<?php
include 'config.php';
$admin = new Admin();

if(!isset($_SESSION['u_id'])){
    header('location:signin.php');
}

$id = $_GET['id'];
$data = $admin->ret("SELECT * FROM `doctors` WHERE `d_id`='$id'");
$d = $data->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Details</title>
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

<?php include 'includes/navbar.php'; ?>

<section class="doctor-details pt_100 xs_pt_70 pb_100 xs_pb_70">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="doctor-profile card">
                    <img src="admin/controller/<?=$d['d_profile_pic']?>" class="card-img-top" alt="Doctor">
                    <div class="card-body">
                        <h4 class="card-title">Dr. <?=$d['d_name']?></h4>
                        <p class="text-primary mb-2"><?=$d['d_specialization']?></p>
                        <p class="card-text"><?=$d['d_qualification']?></p>
                        <div class="doctor-info">
                            <p><i class="fas fa-user-md"></i> Experience: <?=$d['d_experience']?> Years</p>
                            <p><i class="fas fa-money-bill"></i> Fee: ₹<?=$d['d_fees']?> /Consultation</p>
                            <p><i class="fas fa-check-circle"></i> Status: <?=$d['d_status']?></p>
                        </div>
                        <button class="common_btn w-100 mt-3" onclick="window.location.href='appointment.php?id=<?=$d['d_id']?>'">
                            Book Appointment
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-clock"></i> Schedule</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $weekdays = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
                        $schedule_data = $admin->ret("SELECT * FROM doctor_schedule WHERE doctor_id = '$id'");
                        $schedule = [];
                        
                        while($row = $schedule_data->fetch(PDO::FETCH_ASSOC)) {
                            $schedule[$row['day_of_week']] = [
                                'start_time' => $row['start_time'],
                                'end_time' => $row['end_time'],
                                'is_holiday' => $row['is_holiday']
                            ];
                        }

                        foreach($weekdays as $day): ?>
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <span class="day-name"><?=$day?></span>
                                <span class="schedule-time <?=isset($schedule[$day]) && $schedule[$day]['is_holiday'] == 1 ? 'text-danger' : 'text-success'?>">
                                    <?php 
                                    if(isset($schedule[$day])) {
                                        if($schedule[$day]['is_holiday'] == 1) {
                                            echo "<i class='fas fa-times-circle'></i> Holiday";
                                        } elseif($schedule[$day]['start_time'] && $schedule[$day]['end_time']) {
                                            echo "<i class='fas fa-clock'></i> " . 
                                                 date("g:i A", strtotime($schedule[$day]['start_time'])) . " - " . 
                                                 date("g:i A", strtotime($schedule[$day]['end_time']));
                                        } else {
                                            echo "<i class='fas fa-minus-circle'></i> Not Available";
                                        }
                                    } else {
                                        echo "<i class='fas fa-minus-circle'></i> Not Available";
                                    }
                                    ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<div class="scroll_btn">
    <span><i class="fas fa-arrow-alt-up"></i></span>
</div>

<!--jquery library js-->
<script src="js/jquery-3.7.0.min.js"></script>
<!--bootstrap js-->
<script src="js/bootstrap.bundle.min.js"></script>
<!--font-awesome js-->
<script src="js/Font-Awesome.js"></script>
<!--countup js-->
<script src="js/jquery.countup.min.js"></script>
<script src="js/jquery.waypoints.min.js"></script>
<!--select2 js-->
<script src="js/select2.min.js"></script>
<!--slick js-->
<script src="js/slick.min.js"></script>
<!--sticky sidebar js-->
<script src="js/sticky_sidebar.js"></script>
<!--venobox js-->
<script src="js/venobox.min.js"></script>
<!--wow js-->
<script src="js/wow.min.js"></script>
<!--main js-->
<script src="js/main.js"></script>

</body>
</html>