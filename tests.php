<?php
include 'config.php';
$admin = new Admin();

if(!isset($_SESSION['u_id'])){
    header('location:signin.php');
}

// Initialize cart if not exists
if(!isset($_SESSION['test_cart'])){
    $_SESSION['test_cart'] = array();
}

// Add test to cart
if(isset($_POST['add_to_cart']) && isset($_POST['test_id'])){
    $test_id = $_POST['test_id'];
    if(!in_array($test_id, $_SESSION['test_cart'])){
        $_SESSION['test_cart'][] = $test_id;
    }
}

// Remove test from cart
if(isset($_GET['remove_test']) && isset($_GET['test_id'])){
    $test_id = $_GET['test_id'];
    $key = array_search($test_id, $_SESSION['test_cart']);
    if($key !== false){
        unset($_SESSION['test_cart'][$key]);
        $_SESSION['test_cart'] = array_values($_SESSION['test_cart']); // Re-index array
    }
    header('location:tests.php#cart-section');
    exit;
}

// Clear cart
if(isset($_GET['clear_cart'])){
    $_SESSION['test_cart'] = array();
    header('location:tests.php');
    exit;
}

// Process booking of multiple tests
if(isset($_POST['book_tests']) && !empty($_SESSION['test_cart'])){
    // Redirect to booking page with cart data
    header('location:book_multiple_tests.php');
    exit;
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
        /* New styles for cart */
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
        .remove-btn {
            color: #dc3545;
            background: none;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .remove-btn:hover {
            color: #c82333;
            transform: scale(1.1);
        }
        .badge-cart {
            position: relative;
            top: -1px;
            background-color: #2878EB;
            color: white;
        }
        .btn-outline-primary {
            color: #2878EB;
            border-color: #2878EB;
        }
        .btn-outline-primary:hover {
            background-color: #2878EB;
            color: white;
        }
        .selected-test {
            border: 2px solid #2878EB;
            background-color: rgba(40, 120, 235, 0.05);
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

    <!-- Cart Section -->
    <section id="cart-section" class="pt_100 xs_pt_70">
        <div class="container">
            <div class="cart-section">
                <div class="section-title mb-4">
                    <h2>Your Selected Tests <span class="badge rounded-pill badge-cart"><?= count($_SESSION['test_cart']) ?></span></h2>
                    <p>Review your selected tests before booking</p>
                </div>
                
                <?php if(empty($_SESSION['test_cart'])): ?>
                    <div class="text-center py-4">
                        <div class="mb-4">
                            <i class="fas fa-shopping-cart fa-4x text-muted"></i>
                        </div>
                        <h4 class="text-muted">Your cart is empty</h4>
                        <p class="text-muted mb-4">Select tests from below to add them to your cart</p>
                    </div>
                <?php else: ?>
                    <?php 
                    $total_price = 0;
                    $total_duration = 0;
                    
                    foreach($_SESSION['test_cart'] as $cart_test_id) {
                        $cart_test = $admin->ret("SELECT * FROM lab_tests WHERE test_id = '$cart_test_id'")->fetch(PDO::FETCH_ASSOC);
                        if($cart_test) {
                            $total_price += $cart_test['test_price'];
                            $total_duration += $cart_test['test_duration'];
                    ?>
                    <div class="cart-item">
                        <div>
                            <h5 class="mb-1"><?= $cart_test['test_name'] ?></h5>
                            <div class="text-muted small">
                                <i class="fas fa-clock me-1"></i> <?= $cart_test['test_duration'] ?> minutes
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="test-price me-3">
                                ₹<?= $cart_test['test_price'] ?>
                            </div>
                            <a href="tests.php?remove_test=1&test_id=<?= $cart_test['test_id'] ?>" class="remove-btn">
                                <i class="fas fa-times-circle fa-lg"></i>
                            </a>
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
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="tests.php?clear_cart=1" class="btn btn-outline-secondary">
                            <i class="fas fa-trash me-2"></i>Clear All
                        </a>
                        <form method="POST">
                            <button type="submit" name="book_tests" class="btn book-btn">
                                <i class="fas fa-calendar-check me-2"></i>Book All Tests
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Tests Section -->
    <section class="pb_100 xs_pb_70">
        <div class="container">
            <div class="section-title">
                <h2>Available Laboratory Tests</h2>
                <p>Choose from our wide range of diagnostic tests performed by certified professionals</p>
            </div>
            
            <div class="row">
                <?php
                $tests = $admin->ret("SELECT * FROM lab_tests WHERE test_status = 'available'");
                while($test = $tests->fetch(PDO::FETCH_ASSOC)) {
                    $in_cart = in_array($test['test_id'], $_SESSION['test_cart']);
                ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card test-card h-100 <?= $in_cart ? 'selected-test' : '' ?>">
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
                            <?php if($in_cart): ?>
                                <a href="tests.php?remove_test=1&test_id=<?=$test['test_id']?>" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-check me-2"></i>Selected - Remove
                                </a>
                            <?php else: ?>
                                <form method="POST">
                                    <input type="hidden" name="test_id" value="<?=$test['test_id']?>">
                                    <button type="submit" name="add_to_cart" class="btn book-btn w-100">
                                        <i class="fas fa-plus me-2"></i>Add to Selection
                                    </button>
                                </form>
                            <?php endif; ?>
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