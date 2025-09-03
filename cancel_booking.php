<?php
include 'config.php';
$admin = new Admin();

if(!isset($_SESSION['u_id'])){
    header('location:signin.php');
}

if(isset($_GET['id'])) {
    $booking_id = $_GET['id'];
    $user_id = $_SESSION['u_id'];
    
    // Verify booking belongs to user
    $check = $admin->ret("SELECT * FROM test_bookings WHERE booking_id = '$booking_id' AND user_id = '$user_id' AND booking_status = 'pending'");
    
    if($check->rowCount() > 0) {
        // Update booking status
        $admin->cud("UPDATE test_bookings SET booking_status = 'cancelled' WHERE booking_id = '$booking_id'", "booking cancelled");
        // Update all tests in this booking
        $admin->cud("UPDATE booking_details SET test_status = 'cancelled' WHERE booking_id = '$booking_id'", "booking cancelled");
        
        $_SESSION['success'] = "Booking cancelled successfully";
    } else {
        $_SESSION['error'] = "Invalid booking or already processed";
    }
}

header('location:my_bookings.php');
?>