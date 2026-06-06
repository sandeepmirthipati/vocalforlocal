<?php 
session_start();
include '../includes/db.php'; 

// Auth Check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artisan') {
    header("Location: ../login.php");
    exit();
}

$uid = $_SESSION['user_id']; 
include 'header.php'; 
?>

<main class="max-w-[1600px] mx-auto px-8 py-12">
    <h1 class="text-4xl font-black text-stone-900 mb-8">Customer Orders</h1>

    <div class="bg-white rounded-[2rem] border border-stone-100 overflow-hidden shadow-sm">
        <table class="w-full text-left">
            <thead class="bg-stone-50 border-b border-stone-100">
                <tr>
                    <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-stone-400">Product</th>
                    <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-stone-400">Order ID</th>
                    <th class="px-10 py-6 text-[10px] font-black uppercase tracking-widest text-stone-400">Total Price</th>
                    <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-stone-400 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                <?php
                $order_query = "SELECT o.*, p.title, p.image 
                                FROM orders o 
                                JOIN products p ON o.product_id = p.id 
                                WHERE p.artisan_id = '$uid' 
                                ORDER BY o.id DESC";
                $orders = mysqli_query($conn, $order_query);
                
                while($item = mysqli_fetch_assoc($orders)): ?>
                <tr>
                    <td class="px-8 py-6 flex items-center gap-4">
                        <img src="../<?php echo $item['image']; ?>" class="w-12 h-12 rounded-lg object-cover">
                        <span class="font-bold text-stone-900"><?php echo $item['title']; ?></span>
                    </td>
                    <td class="px-8 py-6 text-stone-500 font-mono">#ORD-<?php echo $item['id']; ?></td>
                    <td class="px-10 py-8 font-black text-stone-900">₹<?php echo number_format($item['total_price']); ?></td>
                    <td class="px-8 py-6 text-center">
                        <?php if ($item['status'] === 'Processing'): ?>
                            <a href="update_order.php?id=<?php echo $item['id']; ?>" 
                               class="px-4 py-2 bg-orange-100 text-orange-700 text-[10px] font-black rounded-full uppercase">
                               Mark Shipped
                            </a>
                        <?php else: ?>
                            <span class="px-4 py-2 bg-green-100 text-green-700 text-[10px] font-black rounded-full uppercase">Shipped</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>