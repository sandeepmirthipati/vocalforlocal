<?php 
include 'includes/lang_setup.php'; 
include 'includes/db.php'; 
include 'includes/header.php'; 

// 1. Capture Filter and Sort Inputs
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 10000;
$search_keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';
$sort_order = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

// 2. Build the Dynamic SQL Query
$sql = "SELECT p.*, u.name as artisan_name 
        FROM products p 
        JOIN users u ON p.artisan_id = u.id 
        WHERE p.price <= $max_price";

if (!empty($search_keyword)) {
    $sql .= " AND (p.title LIKE '%$search_keyword%' OR p.short_desc LIKE '%$search_keyword%')";
}

// Sorting Logic
switch ($sort_order) {
    case 'price_asc': $sql .= " ORDER BY p.price ASC"; break;
    case 'price_desc': $sql .= " ORDER BY p.price DESC"; break;
    default: $sql .= " ORDER BY p.created_at DESC"; break;
}

$result = mysqli_query($conn, $sql);
?>

<div class="max-w-7xl mx-auto px-6 py-12 flex flex-col lg:flex-row gap-10">
    
    <aside class="w-full lg:w-72 flex-shrink-0">
        <div class="sticky top-24 bg-white p-8 rounded-[2.5rem] border border-stone-100 shadow-sm">
            <h2 class="text-2xl font-black text-stone-900 mb-8">Filters</h2>
            
            <form action="shop.php" method="GET" class="space-y-10">
                
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-orange-600 mb-4">Search Product</label>
                    <input type="text" name="keyword" value="<?php echo htmlspecialchars($search_keyword); ?>" 
                           placeholder="e.g. Wooden, Jute..." 
                           class="w-full bg-stone-50 border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-orange-600 mb-4">Max Price (₹)</label>
                    <input type="range" name="max_price" min="100" max="10000" step="100" 
                           value="<?php echo $max_price; ?>" 
                           class="w-full accent-orange-600 cursor-pointer" 
                           oninput="this.nextElementSibling.value = '₹' + this.value">
                    <output class="block mt-2 text-sm font-black text-stone-900">₹<?php echo number_format($max_price); ?></output>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-orange-600 mb-4">Sort By</label>
                    <select name="sort" class="w-full bg-stone-50 border-none rounded-xl px-4 py-3 text-sm outline-none">
                        <option value="newest" <?php echo $sort_order == 'newest' ? 'selected' : ''; ?>>Newest Arrivals</option>
                        <option value="price_asc" <?php echo $sort_order == 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_desc" <?php echo $sort_order == 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-stone-900 text-white font-bold py-4 rounded-2xl hover:bg-orange-600 transition-all shadow-lg shadow-stone-200">
                    Apply Filters
                </button>
                
                <a href="shop.php" class="block text-center text-xs font-bold text-stone-400 hover:text-orange-600 transition">Reset Filters</a>
            </form>
        </div>
    </aside>

    <main class="flex-1">
        <div class="mb-10 flex justify-between items-end">
            <div>
                <h1 class="text-4xl font-black text-stone-900">KraftKala Shop</h1>
                <p class="text-stone-500 mt-2">Showing <?php echo mysqli_num_rows($result); ?> authentic handcrafted items.</p>
            </div>
        </div>

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                <?php while($product = mysqli_fetch_assoc($result)): ?>
                    <div class="bg-white rounded-[2.5rem] border border-stone-100 overflow-hidden hover:shadow-2xl hover:-translate-y-1 transition-all duration-500 group">
                        <div class="relative h-64 overflow-hidden">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-1000">
                        </div>
                        
                        <div class="p-8">
                            <h3 class="font-bold text-stone-900 text-lg mb-1"><?php echo htmlspecialchars($product['title']); ?></h3>
                            <p class="text-stone-400 text-xs italic mb-4">By <?php echo htmlspecialchars($product['artisan_name']); ?></p>
                            
                            <div class="flex justify-between items-end mb-6">
                                <div>
                                    <p class="text-[10px] font-bold text-stone-400 uppercase">Artisan Pay</p>
                                    <p class="text-green-600 font-bold">₹<?php echo number_format($product['artisan_cut'], 0); ?></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] font-bold text-stone-400 uppercase">Total Price</p>
                                    <p class="text-xl font-black text-stone-900">₹<?php echo number_format($product['price'], 0); ?></p>
                                </div>
                            </div>
                            
                            <a href="product.php?id=<?php echo $product['id']; ?>" 
                               class="block w-full text-center bg-[#1c1c1c] text-white py-4 rounded-2xl font-bold hover:bg-orange-600 transition-colors">
                               View Product
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-20 bg-stone-50 rounded-[3rem] border-2 border-dashed border-stone-200">
                <p class="text-stone-400 font-medium italic">No products found matching your filters.</p>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php include 'includes/footer.php'; ?>