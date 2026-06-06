<?php
session_start();
include 'includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $qty = 1; // Default for 'Buy Now'

    // 1. Fetch current product details (Price and Artisan ID)
    $prod_sql = "SELECT price, artisan_id, stock FROM products WHERE id = '$product_id'";
    $prod_res = mysqli_query($conn, $prod_sql);
    $product = mysqli_fetch_assoc($prod_res);

    if ($product['stock'] < $qty) {
        die("Out of stock!");
    }

    $total_amount = $product['price'] * $qty;
    $artisan_id = $product['artisan_id'];

    // Start Transaction
    mysqli_begin_transaction($conn);

    try {
        // 2. Insert into 'orders' table
        $order_sql = "INSERT INTO orders (user_id, total_amount, payment_method, status) 
                      VALUES ('$user_id', '$total_amount', 'UPI', 'Placed')";
        mysqli_query($conn, $order_sql);
        $order_id = mysqli_insert_id($conn);

        // 3. Insert into 'order_items' table
        $item_sql = "INSERT INTO order_items (order_id, product_id, artisan_id, quantity, price) 
                      VALUES ('$order_id', '$product_id', '$artisan_id', '$qty', '{$product['price']}')";
        mysqli_query($conn, $item_sql);

        // 4. Reduce stock in 'products' table
        $update_stock = "UPDATE products SET stock = stock - $qty WHERE id = '$product_id'";
        mysqli_query($conn, $update_stock);

        mysqli_commit($conn);
        header("Location: order_success.php?id=" . $order_id);
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "Error placing order: " . $e->getMessage();
    }
}
?>