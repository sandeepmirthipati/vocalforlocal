<?php 
session_start();
include '../includes/db.php'; 

// 1. Get Product ID and Fetch Details
$product_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

$query = "SELECT p.*, u.name as artisan_name FROM products p 
          JOIN users u ON p.artisan_id = u.id 
          WHERE p.id = '$product_id'";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("<div class='text-center py-20 font-bold text-stone-500'>Product not found. <a href='dashboard_buyer.php' class='text-orange-600 underline'>Return to Dashboard</a></div>");
}

// 2. Calculation Logic
$price = (float)$product['price'];
$artisan_cut = (float)$product['artisan_cut'];
$platform_fee = $price * 0.10; // 10% Fee
$delivery = $price - $artisan_cut - $platform_fee;

// Simulated market data for comparison
$market_avg = round($price * 1.5);
$savings = ($market_avg > 0) ? round((($market_avg - $price) / $market_avg) * 100) : 0;

include '../includes/header.php'; 
?>

<div class="max-w-7xl mx-auto px-6 py-12">
    <a href="dashboard_buyer.php" class="text-stone-400 hover:text-stone-900 font-bold text-sm flex items-center gap-2 mb-8 transition">
        ← Back to Gallery
    </a>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-start">
        <div class="sticky top-28">
            <img src="../<?php echo $product['image']; ?>" class="w-full h-[650px] object-cover rounded-[3rem] shadow-2xl border border-stone-100">
            
            <div class="mt-8 px-4">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-[10px] font-black text-stone-400 uppercase tracking-widest">Artisan Trust Score</span>
                    <span class="text-sm font-black text-[#059669]">96/100</span>
                </div>
                <div class="w-full h-1.5 bg-stone-100 rounded-full overflow-hidden">
                    <div class="h-full bg-[#059669]" style="width: 96%;"></div>
                </div>
            </div>
        </div>

        <div>
            <span class="bg-orange-100 text-orange-700 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest">
                <?php echo $product['artisan_name']; ?>'s Masterpiece
            </span>
            
            <h1 class="text-5xl font-black text-stone-900 mt-6 mb-4"><?php echo $product['title']; ?></h1>
            <p class="text-stone-500 text-lg leading-relaxed mb-10">
                <?php echo $product['description'] ?? "Experience the authentic heritage of Vizag through this meticulously crafted item."; ?>
            </p>

            <div class="flex gap-4 mb-10">
                <button class="flex-1 bg-[#D97706] hover:bg-[#B45309] text-white font-bold py-5 rounded-2xl shadow-lg flex items-center justify-center gap-2 transition-all transform hover:-translate-y-1">
                    <span class="text-xl">🛒</span> Add to Cart
                </button>
                <button class="w-1/3 bg-stone-900 hover:bg-stone-800 text-white font-bold py-5 rounded-2xl shadow-lg flex items-center justify-center gap-2 transition-all">
                    <span class="text-xl">🧊</span> 3D View
                </button>
            </div>

            <div class="bg-[#FFFDF5] rounded-[2.5rem] p-8 border border-[#FEF3C7] shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-stone-800 font-bold text-lg flex items-center gap-2">
                        Price Transparency <span class="text-stone-400 text-sm cursor-help">ⓘ</span>
                    </h3>
                    <span class="bg-[#D1FAE5] text-[#065F46] text-xs font-black px-3 py-1 rounded-full">
                        📉 You Save <?php echo $savings; ?>%
                    </span>
                </div>

                <div class="bg-white rounded-2xl p-5 mb-6 border border-stone-100 shadow-sm">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-stone-500 text-sm italic font-medium">AI Fair Price Range</span>
                        <span class="font-bold text-stone-900">₹<?php echo ($price - 100); ?> – ₹<?php echo ($price + 200); ?></span>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-stone-500 text-sm font-medium">Market Average</span>
                        <span class="font-bold text-stone-900 italic">₹<?php echo number_format($market_avg); ?></span>
                    </div>
                    <div class="relative w-full h-2 bg-stone-100 rounded-full overflow-hidden">
                        <div class="absolute top-0 left-0 h-full bg-[#3B82F6]" style="width: 88%;"></div>
                    </div>
                    <div class="text-right text-[10px] text-stone-400 font-black mt-1 uppercase">
                        AI Confidence: 88%
                    </div>
                </div>

                <div class="space-y-4 mb-6">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-stone-600 font-medium tracking-tight">Artisan Earnings</span>
                        <span class="font-bold text-[#059669]">₹<?php echo number_format($artisan_cut); ?> (<?php echo round(($artisan_cut/$price)*100); ?>%)</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-stone-600 font-medium tracking-tight">Platform Fee</span>
                        <span class="font-bold text-stone-800">₹<?php echo number_format($platform_fee); ?> (10%)</span>
                    </div>
                    <div class="flex justify-between items-center text-sm pb-4 border-b border-stone-200">
                        <span class="text-stone-600 font-medium tracking-tight">Logistics & Delivery</span>
                        <span class="font-bold text-stone-800">₹<?php echo number_format($delivery); ?> (<?php echo round(($delivery/$price)*100); ?>%)</span>
                    </div>
                    <div class="flex justify-between items-center pt-2">
                        <span class="text-xl font-bold text-stone-900 uppercase tracking-tighter">Total Price</span>
                        <span class="text-4xl font-black text-stone-900">₹<?php echo number_format($price); ?></span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-stone-100 flex items-center gap-4">
                    <div class="w-12 h-12 flex-shrink-0">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle cx="24" cy="24" r="20" stroke="#f1f5f9" stroke-width="4" fill="transparent" />
                            <circle cx="24" cy="24" r="20" stroke="#059669" stroke-width="4" fill="transparent" 
                                stroke-dasharray="125.6" stroke-dashoffset="10" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-stone-800 text-sm leading-tight">Fair Trade Verified</p>
                        <p class="text-[11px] text-stone-500 font-medium">Direct-to-Artisan model active</p>
                    </div>
                </div>
            </div>

            <form action="place_order.php" method="POST" class="mt-8">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="hidden" name="total_price" value="<?php echo $product['price']; ?>">
                <button type="submit" class="w-full bg-stone-900 text-white py-6 rounded-2xl font-black text-xl hover:bg-orange-600 transition-all shadow-xl">
                    Instant Purchase
                </button>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>