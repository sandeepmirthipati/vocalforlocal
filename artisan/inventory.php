<?php 
session_start();
include '../includes/db.php'; 

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artisan') {
    header("Location: ../login.php");
    exit();
}

$uid = $_SESSION['user_id']; 
include 'header.php'; 
?>

<main class="max-w-[1600px] mx-auto px-8 py-12">
    <div class="flex justify-between items-center mb-12">
        <div>
            <h1 class="text-4xl font-black text-stone-900 tracking-tight">Product Inventory</h1>
            <p class="text-stone-400 text-sm font-bold uppercase tracking-widest mt-1">Manage your heritage collection</p>
        </div>
        <a href="add_product.php" class="bg-[#78350f] text-white px-8 py-4 rounded-2xl font-bold shadow-lg hover:bg-stone-900 transition flex items-center gap-2">
            <span>+</span> List New Craft
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <?php
        $products = mysqli_query($conn, "SELECT * FROM products WHERE artisan_id = '$uid' ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($products)): ?>
            <div class="bg-white rounded-[2.5rem] border border-stone-100 p-6 flex items-center gap-8 shadow-sm mb-4">
                <img src="../<?php echo $row['image']; ?>" class="w-24 h-24 rounded-3xl object-cover">
                
                <div class="flex-1">
                    <h4 class="text-xl font-bold text-stone-900"><?php echo htmlspecialchars($row['title']); ?></h4>
                    <div class="flex gap-12 mt-3">
                        <div>
                            <p class="text-[9px] font-black uppercase text-stone-400 tracking-widest">Price</p>
                            <p class="font-bold">₹<?php echo number_format($row['price']); ?></p>
                        </div>
                        <div>
                            <p class="text-[9px] font-black uppercase text-stone-400 tracking-widest">Current Stock</p>
                            <p class="font-bold" id="display-stock-<?php echo $row['id']; ?>"><?php echo $row['stock']; ?> Units</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex items-center border border-stone-200 rounded-2xl overflow-hidden bg-stone-50">
                        <button onclick="changeStock(<?php echo $row['id']; ?>, -1)" class="px-4 py-3 font-black text-stone-600 hover:bg-stone-200">-</button>
                        <input type="number" id="stock-input-<?php echo $row['id']; ?>" value="<?php echo $row['stock']; ?>" 
                               class="w-10 text-center border-none font-black text-sm bg-transparent focus:ring-0" readonly>
                        <button onclick="changeStock(<?php echo $row['id']; ?>, 1)" class="px-4 py-3 font-black text-stone-600 hover:bg-stone-200">+</button>
                    </div>

                   <button onclick="window.location.href='add_product.php?edit_id=<?php echo $row['id']; ?>'" 
        class="px-6 py-3 border border-stone-200 rounded-2xl font-bold text-stone-600 hover:bg-stone-50 transition">
    Edit</button>
                    <button onclick="window.location.href='traceability_view.php?id=<?php echo $row['id']; ?>'" class="px-6 py-3 bg-stone-900 text-white rounded-2xl font-bold hover:bg-orange-700 transition shadow-md">Traceability</button>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</main>

<script>
function changeStock(id, delta) {
    const input = document.getElementById('stock-input-' + id);
    const display = document.getElementById('display-stock-' + id);
    let newVal = parseInt(input.value) + delta;
    
    if (newVal >= 0) {
        input.value = newVal;
        if(display) display.innerText = newVal + " Units";
        
        // Background update calling our logic file
        fetch(`update_order.php?action=update_stock&id=${id}&stock=${newVal}`);
    }
}
</script>