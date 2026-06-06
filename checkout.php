<?php
session_start();
include 'includes/db.php';

// 1. Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    // Redirect to login if they aren't logged in
    echo "<script>alert('Please login to buy products!'); window.location='login.php';</script>";
    exit();
}

// 2. Get Product ID and Buyer ID
if(isset($_GET['id'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['id']);
    $buyer_id = $_SESSION['user_id'];

    // 3. Fetch price from products table
    $p_query = mysqli_query($conn, "SELECT price FROM products WHERE id = '$product_id'");
    $p_data = mysqli_fetch_assoc($p_query);
    $total_price = $p_data['price'];

    // 4. Insert into the orders table (Status defaults to 'Pending')
    $sql = "INSERT INTO orders (buyer_id, product_id, total_price) 
            VALUES ('$buyer_id', '$product_id', '$total_price')";

    if(mysqli_query($conn, $sql)) {
        // Success! Send to Buyer Dashboard to see the trackable order
        echo "<script>alert('Order Placed Successfully!'); window.location='buyer/dashboard_buyer.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
}
?>