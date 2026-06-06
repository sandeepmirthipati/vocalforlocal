<?php 
session_start();

// Ensure we are looking in the root folder for includes
include '../includes/db.php'; 

// Security: Only allow logged-in 'buyer' users
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit();
}

include '../buyer/header.php'; 
?>

<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="bg-stone-900 rounded-[3rem] p-12 mb-12 text-white relative overflow-hidden">
        <div class="relative z-10">
            <span class="bg-orange-600 text-[10px] font-black uppercase tracking-[0.2em] px-3 py-1 rounded-full">Member Dashboard</span>
            <h1 class="text-5xl font-black mt-4 tracking-tight">Hello, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
            <p class="text-stone-400 mt-2 text-lg max-w-md">Ready to support local artisans and discover the heritage of Vizag?</p>
            
            <div class="flex gap-4 mt-8">
                <a href="#browse" class="bg-white text-stone-900 px-8 py-4 rounded-2xl font-bold hover:bg-orange-600 hover:text-white transition transform hover:-translate-y-1 shadow-xl">
                    Browse All Crafts
                </a>
                <a href="/localforvocal/logout.php" class="bg-stone-800 text-stone-300 px-8 py-4 rounded-2xl font-bold hover:bg-red-900 hover:text-white transition">
                    Logout
                </a>
            </div>
        </div>
        <div class="absolute -right-20 -top-20 w-96 h-96 bg-orange-600/20 rounded-full blur-[100px]"></div>
    </div>

    <div class="mb-16">
        <h3 class="text-2xl font-black text-stone-900 mb-6">Your Recent Orders</h3>
        <div class="bg-white border border-stone-100 rounded-[2rem] p-8 shadow-sm">
            <?php
            $uid = $_SESSION['user_id'];
            $order_query = "SELECT o.*, p.title, p.image FROM orders o 
                            JOIN products p ON o.product_id = p.id 
                            WHERE o.buyer_id = '$uid' ORDER BY o.id DESC LIMIT 3";
            $orders = mysqli_query($conn, $order_query);

            if(mysqli_num_rows($orders) > 0): ?>
                <div class="space-y-4">
                    <?php while($or = mysqli_fetch_assoc($orders)): ?>
                        <div class="flex items-center justify-between border-b border-stone-50 pb-4 last:border-0 last:pb-0">
                            <div class="flex items-center gap-4">
                                <img src="../<?php echo $or['image']; ?>" class="w-14 h-14 rounded-2xl object-cover shadow-inner">
                                <div>
                                    <p class="font-bold text-stone-900"><?php echo $or['title']; ?></p>
                                    <p class="text-xs text-stone-400 font-medium tracking-wide">ID: #<?php echo $or['id']; ?></p>
                                </div>
                            </div>
                            <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border <?php echo ($or['status'] == 'Pending') ? 'bg-orange-50 text-orange-600 border-orange-100' : 'bg-green-50 text-green-600 border-green-100'; ?>">
                                <?php echo $or['status']; ?>
                            </span>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-6">
                    <p class="text-stone-400 italic">No orders placed yet. Support a local artisan today!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="browse">
        <div class="flex justify-between items-end mb-10">
            <div>
                <h3 class="text-3xl font-black text-stone-900">Featured Heritage Crafts</h3>
                <p class="text-stone-500 mt-1">Hand-picked selections from local workshops</p>
            </div>
            <p class="hidden md:block text-orange-600 font-black text-xs uppercase tracking-widest bg-orange-50 px-4 py-2 rounded-xl">85% Direct Artisan Share</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php
            // Fetch 6 random products to keep the dashboard fresh
            $product_query = "SELECT p.*, u.name as artisan_name FROM products p 
                              JOIN users u ON p.artisan_id = u.id 
                              ORDER BY RAND() LIMIT 6";
            $products = mysqli_query($conn, $product_query);

            while($row = mysqli_fetch_assoc($products)):
            ?>
                <div class="group bg-white rounded-[2.5rem] border border-stone-100 p-4 hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                    <div class="relative h-72 w-full overflow-hidden rounded-[2rem] mb-6 shadow-inner">
                        <img src="../<?php echo $row['image']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-1000">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-4 py-2 rounded-2xl shadow-lg border border-white/50">
                            <p class="text-stone-900 font-black tracking-tight">₹<?php echo number_format($row['price']); ?></p>
                        </div>
                    </div>
                    
                    <div class="px-2 pb-2">
                        <p class="text-[10px] font-black text-orange-600 uppercase tracking-[0.15em] mb-1"><?php echo $row['artisan_name']; ?></p>
                        <h4 class="text-xl font-bold text-stone-900 mb-6 line-clamp-1"><?php echo $row['title']; ?></h4>
                        
                        <a href="product_details.php?id=<?php echo $row['id']; ?>" class="block w-full bg-stone-900 text-white text-center py-4 rounded-2xl font-bold hover:bg-orange-600 transition-colors shadow-lg">
                            View Details
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

