<?php
session_start();
include '../includes/db.php';

// Security Check: Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    exit(json_encode(['error' => 'Unauthorized']));
}

if (isset($_GET['id'])) {
    // Sanitize input
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Fetch product details along with the Artisan's name for the "History"
    $sql = "SELECT p.*, u.name as artisan_name 
            FROM products p 
            JOIN users u ON p.artisan_id = u.id 
            WHERE p.id = '$id'";
            
    $result = mysqli_query($conn, $sql);
    
    header('Content-Type: application/json'); // Explicitly set JSON header
    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode($row);
    } else {
        echo json_encode(['error' => 'Craft documentation not found']);
    }
}
?>