<?php 
include 'includes/lang_setup.php'; 
include 'includes/db.php'; 
include 'includes/header.php'; 

// Handles both typed text and Voice Search results
$query = isset($_REQUEST['q']) ? mysqli_real_escape_string($conn, trim($_REQUEST['q'])) : '';
?>

<div class="max-w-7xl mx-auto px-6 py-12">
    <?php if (!empty($query)): 
        // Search query fixed to match your existing database columns
        $sql = "SELECT p.*, u.name as artisan_name 
                FROM products p 
                JOIN users u ON p.artisan_id = u.id 
                WHERE p.title LIKE '%$query%' 
                OR p.description LIKE '%$query%' 
                OR p.material_source LIKE '%$query%'"; 
        
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            die("<div class='p-4 bg-red-100 text-red-700 rounded-lg'>Search Error: " . mysqli_error($conn) . "</div>");
        }

        $count = mysqli_num_rows($result);

        if ($count > 0): ?>
            <div class="mb-10">
                <h2 class="text-3xl font-black text-stone-900 uppercase tracking-tighter">Search Results</h2>
                <p class="text-stone-500">Found <?php echo $count; ?> matches for "<?php echo htmlspecialchars($query); ?>"</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while($product = mysqli_fetch_assoc($result)): ?>
                    <div class="bg-white rounded-[2rem] border border-stone-100 overflow-hidden hover:shadow-xl transition-all group">
                        <div class="relative h-64 overflow-hidden">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </div>
                        <div class="p-6">
                            <h3 class="font-bold text-stone-900 text-lg mb-1"><?php echo htmlspecialchars($product['title']); ?></h3>
                            <p class="text-orange-600 text-[10px] font-bold uppercase tracking-widest mb-4">By <?php echo htmlspecialchars($product['artisan_name']); ?></p>
                            
                            <div class="flex justify-between items-end pt-4 border-t border-stone-50">
                                <div>
                                    <p class="text-[10px] font-bold text-stone-400 uppercase">Total Price</p>
                                    <p class="text-xl font-black text-stone-900">₹<?php echo number_format($product['price'], 0); ?></p>
                                </div>
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="bg-[#1c1c1c] text-white px-6 py-2 rounded-xl font-bold hover:bg-orange-600 transition">View</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-24 bg-white rounded-[3rem] border-2 border-dashed border-stone-200">
                <h2 class="text-3xl font-black text-stone-900 mb-2">No matches for "<?php echo htmlspecialchars($query); ?>"</h2>
                <p class="text-stone-400 mb-8 italic text-sm">Try searching for "Wooden", "Jute", or "Toys".</p>
                <a href="index.php" class="bg-orange-600 text-white px-8 py-3 rounded-xl font-bold">Back to Home</a>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="text-center py-32 bg-stone-50 rounded-[3rem] border-2 border-dashed border-stone-100">
            <p class="text-stone-400 italic text-xl">Speak or type a keyword to start searching.</p>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>