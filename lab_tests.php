<?php
include 'config.php';
$admin = new Admin();

if(!isset($_SESSION['u_id'])){
    header('location:signin.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Tests</title>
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
    </style>
</head>
<body>
    <?php include 'includes/navbar.php';?>

    <section class="breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_text">
                        <h1>Laboratory Tests</h1>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li>Lab Tests</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pt_100 xs_pt_70 pb_100 xs_pb_70">
        <div class="container">
            <div class="section-title">
                <h2>Available Laboratory Tests</h2>
                <p>Choose from our wide range of diagnostic tests performed by certified professionals</p>
            </div>
            
            <div class="row">
                <?php
                $tests = $admin->ret("SELECT * FROM lab_tests WHERE test_status = 'available'");
                while($test = $tests->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card test-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="test-icon">
                                <i class="fas fa-flask"></i>
                            </div>
                            <h4 class="card-title mb-3"><?=$test['test_name']?></h4>
                            <p class="card-text text-muted mb-4"><?=$test['test_description']?></p>
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="test-duration">
                                    <i class="fas fa-clock me-2"></i>
                                    <?=$test['test_duration']?> minutes
                                </div>
                                <div class="test-price">
                                    ₹<?=$test['test_price']?>
                                </div>
                            </div>
                            <a href="book_test.php?id=<?=$test['test_id']?>" class="btn book-btn w-100">
                                <i class="fas fa-calendar-check me-2"></i>Book Now
                            </a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php';?>
    <script src="js/jquery-3.6.0.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>