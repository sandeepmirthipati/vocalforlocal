<?php
include 'includes/lang_setup.php'; 
include 'includes/db.php';  
include 'includes/header.php'; 
?>

<section class="w-full bg-white border-b border-stone-50 overflow-hidden">
    <?php include 'mandal.php' ?>
</section>

<main id="gallery" class="max-w-[1600px] mx-auto px-8 md:px-16 py-20">
    
    <div class="mb-16">
        <?php include 'categories.php' ?>
    </div>

    <div class="flex flex-col items-center mb-20">
        <h2 class="text-stone-900 text-4xl font-black uppercase tracking-widest italic">The Collection</h2>
        <div class="h-1 w-20 bg-orange-700 mt-4"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
        <?php
        $sql = "SELECT p.*, u.name as artisan_name, u.location 
                FROM products p 
                JOIN users u ON p.artisan_id = u.id 
                ORDER BY p.created_at DESC";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="bg-white rounded-[2.5rem] overflow-hidden border border-stone-100 hover:shadow-[0_40px_80px_-20px_rgba(0,0,0,0.1)] transition-all duration-500 group">
                    <div class="relative overflow-hidden h-80">
                        <img src="<?php echo htmlspecialchars($row['image']); ?>" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute top-6 right-6">
                            <span class="bg-white/90 backdrop-blur-md text-[10px] uppercase tracking-widest font-black text-stone-900 px-4 py-2 rounded-full shadow-sm">
                                <?php echo htmlspecialchars($row['location']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-10">
                        <h3 class="text-2xl font-bold text-stone-900 leading-tight"><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p class="text-stone-500 text-sm mt-4 line-clamp-2 leading-relaxed"><?php echo htmlspecialchars($row['description']); ?></p>
                        
                        <div class="mt-8 pt-8 border-t border-stone-50 flex justify-between items-center">
                            <div>
                                <p class="text-[10px] text-stone-400 font-bold uppercase tracking-widest">Price</p>
                                <p class="text-3xl font-black text-stone-900">₹<?php echo number_format($row['price'], 0); ?></p>
                            </div>
                            
                            <a href="product.php?id=<?php echo $row['id']; ?>" class="bg-stone-900 text-white p-4 rounded-full hover:bg-orange-800 transition-colors duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p class='col-span-full text-center text-stone-400 italic py-32 text-xl'>The artisan is currently crafting new magic...</p>";
        }
        ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>