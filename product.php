<?php 
// 1. Setup - Logic MUST be before header
include 'includes/lang_setup.php'; 
include 'includes/db.php'; 

$product_id = isset($_GET['id']) ? $_GET['id'] : null;

if($product_id) {
    $id = mysqli_real_escape_string($conn, $product_id);
    
    // SQL: Fetches product details and artisan info in one join
    $sql = "SELECT p.*, 
                   u.name as artisan_name, 
                   u.location as artisan_location, 
                   u.phone as artisan_phone, 
                   u.email as artisan_email,
                   u.experience, 
                   u.artisan_bio, 
                   u.profile_img 
            FROM products p 
            JOIN users u ON p.artisan_id = u.id 
            WHERE p.id = '$id'";
    
    $result = mysqli_query($conn, $sql);
    $product = mysqli_fetch_assoc($result);

    if(!$product) { header("Location: index.php"); exit(); }
} else { header("Location: index.php"); exit(); }

include 'includes/header.php'; 
?>

<script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.4.0/model-viewer.min.js"></script>

<div class="max-w-6xl mx-auto px-6 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">
        
        <div class="rounded-3xl overflow-hidden shadow-2xl sticky top-10">
            <img src="<?php echo $product['image']; ?>" class="w-full h-auto object-cover" alt="Product Image">
        </div>

        <div class="space-y-6">
            <div>
                <span class="text-xs uppercase tracking-widest font-bold text-orange-700 bg-orange-50 px-3 py-1 rounded-full">
                    Origin: <?php echo htmlspecialchars($product['artisan_location']); ?>
                </span>
                <h1 class="text-4xl font-bold text-stone-900 mt-4"><?php echo htmlspecialchars($product['title']); ?></h1>
                <p class="text-stone-500 italic mt-2">
                    "Crafted by <?php echo htmlspecialchars($product['artisan_name']); ?>"
                </p>
            </div>

            <div class="pt-2">
                <h4 class="font-bold text-stone-800 underline decoration-orange-200">Description</h4>
                <p class="text-stone-600 text-sm mt-2 leading-relaxed">
                    <?php echo htmlspecialchars($product['description']); ?>
                </p>
            </div>

            <div class="bg-[#fffdf6] p-6 rounded-[2rem] border border-orange-100 shadow-sm space-y-4">
                <div class="flex justify-between font-bold text-teal-600">
                    <span>Artisan Earnings</span>
                    <span>₹<?php echo number_format($product['artisan_cut'], 2); ?></span>
                </div>
                <div class="flex justify-between pt-2 border-t border-stone-800 font-black text-2xl text-stone-900">
                    <span>Total Price</span>
                    <span>₹<?php echo number_format($product['price'], 2); ?></span>
                </div>
            </div>

            <div class="space-y-4">
                <form action="place_order.php" method="POST" class="w-full">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="w-full bg-orange-700 text-white text-center py-4 rounded-xl font-bold hover:bg-orange-800 transition shadow-lg">
                        Buy Now
                    </button>
                </form>

                <a href="https://wa.me/<?php echo $product['artisan_phone']; ?>" target="_blank" class="w-full flex items-center justify-center gap-2 border-2 border-green-600 text-green-600 py-4 rounded-xl font-bold hover:bg-green-50 transition">
                    <span>💬</span> Chat with Artisan
                </a>
            </div>
        </div>
    </div>
</div>

<div class="max-w-6xl mx-auto px-6 py-12 border-t border-stone-100">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
        <div class="space-y-4">
            <h3 class="text-xl font-bold text-stone-900">Artisan's Story</h3>
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center text-2xl overflow-hidden shadow-inner">
                    <?php if(!empty($product['profile_img'])): ?>
                        <img src="assets/uploads/<?php echo $product['profile_img']; ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        👤
                    <?php endif; ?>
                </div>
                <div>
                    <p class="font-bold text-stone-800"><?php echo htmlspecialchars($product['artisan_name']); ?></p>
                    <p class="text-sm text-stone-500"><?php echo htmlspecialchars($product['experience'] ?? '0'); ?> years of experience</p>
                </div>
            </div>
            
            <div class="pt-4 border-t border-stone-50 space-y-2">
                <p class="text-xs uppercase tracking-widest font-bold text-stone-400">Location</p>
                <p class="text-stone-700 font-medium"><?php echo htmlspecialchars($product['artisan_location']); ?></p>
                <p class="text-xs uppercase tracking-widest font-bold text-stone-400 mt-2">Contact</p>
                <p class="text-stone-600 text-sm"><?php echo htmlspecialchars($product['artisan_email']); ?></p>
                <p class="text-stone-600 text-sm"><?php echo htmlspecialchars($product['artisan_phone']); ?></p>
                <a href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($product['artisan_location']); ?>" target="_blank" class="inline-flex items-center gap-2 mt-4 bg-orange-50 text-orange-700 px-4 py-2 rounded-lg text-sm font-bold hover:bg-orange-100 transition">
                    📍 View on Map →
                </a>
            </div>
        </div>

        <div class="md:col-span-1">
            <div class="bg-stone-50 p-8 rounded-3xl italic text-stone-600 leading-relaxed relative min-h-[150px]">
                <span class="absolute top-4 left-4 text-5xl text-orange-200 opacity-50">“</span>
                <p class="relative z-10">
                    <?php echo nl2br(htmlspecialchars($product['artisan_bio'] ?? "Crafting tradition with every thread.")); ?>
                </p>
            </div>
        </div>

        <div>
            <h3 class="text-xl font-bold text-stone-900 mb-6">Reviews</h3>
            <div class="bg-white border-2 border-dashed border-stone-100 rounded-2xl p-8 text-center">
                <p class="text-stone-400 text-sm">No reviews yet for this artisan.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>