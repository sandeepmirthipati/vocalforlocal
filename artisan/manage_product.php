<?php
session_start();
include '../includes/db.php';

// Auth Check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artisan') {
    exit("Unauthorized");
}

$uid = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';

if ($action === 'delete' && isset($_GET['id'])) {
    $pid = (int)$_GET['id'];
    // Ownership check
    $sql = "DELETE FROM products WHERE id = $pid AND artisan_id = '$uid'";
    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard_artisan.php?deleted=success");
    } else {
        header("Location: dashboard_artisan.php?deleted=error");
    }
    exit();
}

if ($action === 'update_exact_stock' && isset($_GET['id']) && isset($_GET['stock'])) {
    $pid = (int)$_GET['id'];
    $stock = (int)$_GET['stock'];
    
    // Ownership check
    $sql = "UPDATE products SET stock = $stock WHERE id = $pid AND artisan_id = '$uid'";
    if (mysqli_query($conn, $sql)) {
        http_response_code(200);
    } else {
        http_response_code(500);
    }
    exit();
}
?>