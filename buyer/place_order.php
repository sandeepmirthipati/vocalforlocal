<?php
session_start();
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $pid = $_POST['product_id'];
    $total = $_POST['total_price'];
    $status = 'Pending';

    $sql = "INSERT INTO orders (buyer_id, product_id, total_price, status) VALUES ('$uid', '$pid', '$total', '$status')";
    
    if (mysqli_query($conn, $sql)) {
        // Redirect back with success
        header("Location: dashboard_buyer.php?order=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>