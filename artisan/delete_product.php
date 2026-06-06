<?php
session_start();
include '../includes/db.php';

// Security: Check if user is logged in as an artisan
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artisan') {
    header("Location: ../login.php");
    exit();
}

$uid = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $pid = (int)$_GET['id'];

    // Secure Delete: Ensure the product belongs to the logged-in artisan
    $sql = "DELETE FROM products WHERE id = $pid AND artisan_id = $uid";
    
    if (mysqli_query($conn, $sql)) {
        // Redirect back with a success flag
        header("Location: dashboard_artisan.php?deleted=success");
        exit();
    } else {
        header("Location: dashboard_artisan.php?deleted=error");
        exit();
    }
} else {
    header("Location: dashboard_artisan.php");
}
?>