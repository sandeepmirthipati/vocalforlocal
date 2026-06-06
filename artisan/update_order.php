<?php
session_start();
include '../includes/db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artisan') {
    header("Location: ../login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// --- ACTION 1: UPDATE STOCK (Triggered by + or - buttons) ---
if (isset($_GET['action']) && $_GET['action'] === 'update_stock') {
    $id = (int)$_GET['id'];
    $stock = (int)$_GET['stock'];
    
    // Only update if the artisan owns this product
    $sql = "UPDATE products SET stock = $stock WHERE id = $id AND artisan_id = $uid";
    mysqli_query($conn, $sql);
    exit(); // Background update finished
}

// --- ACTION 2: MARK AS SHIPPED (Triggered by Orders page) ---
if (isset($_GET['id'])) {
    $order_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Only update if the order belongs to this artisan's product
    $sql = "UPDATE orders o 
            JOIN products p ON o.product_id = p.id 
            SET o.status = 'Shipped' 
            WHERE o.id = '$order_id' AND p.artisan_id = '$uid'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: orders.php?msg=Order marked as shipped");
        exit();
    }
} else {
    header("Location: dashboard_artisan.php");
    exit();
}
?>