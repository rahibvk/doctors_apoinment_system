<?php
include 'config.php';
$admin=new Admin();

if(!isset($_SESSION['u_id'])){
    header('location:signin.php');
}
?>
<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from html.narzotech.com/madifax/doctor.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 05 Feb 2025 09:31:45 GMT -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, target-densityDpi=device-dpi" />
    <title>Doctors</title>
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
                        <h1>out team</h1>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li>Our Team</li>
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
        TEAM START
    ==============================-->
    <section class="team_page pt_75 xs_pt_45 pb_100 xs_pb_70">
        <div class="container">
        <form action="" method="GET">
        <input type="text" name="search" placeholder="Search for team members" style="border: 2px solid #ccc; width: 100%; margin-bottom: 20px;">
        <button type="submit" class="btn btn-primary">Search</button>
        </form>
        <?php
$search = isset($_GET['search']) ? trim($_GET['search']) : '';


if (!empty($search)) {
    $query = "SELECT * FROM `doctors` WHERE `d_name` LIKE '%$search%' OR `d_specialization` LIKE '%$search%' OR `d_qualification` LIKE '%$search%'";
    $stmt = $admin->ret($query);
} else {
    $stmt = $admin->ret("SELECT * FROM `doctors`");
}

?>

<div class="row">
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
        <div class="col-xl-3 col-sm-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
            <div class="single_team">
                <div class="team_img">
                    <img src="admin/controller/<?= $row['d_profile_pic']; ?>" alt="team" class="img-fluid w-100">
                </div>
                <div class="team_designation">
                    <h6><?= $row['d_name']; ?></h6>
                    <p><?= $row['d_specialization']; ?></p>
                    <span><?= $row['d_qualification']; ?></span>
                    <a href="single_doctor.php?id=<?= $row['d_id']; ?>"><i class="fal fa-plus"></i></a>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

       
        </div>
    </section>
    <!--============================
        TEAM END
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


<!-- Mirrored from html.narzotech.com/madifax/doctor.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 05 Feb 2025 09:31:45 GMT -->
</html>