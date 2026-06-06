<?php 
session_start();
include '../includes/db.php'; 

// Auth Check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artisan') {
    header("Location: ../login.php");
    exit();
}

$uid = $_SESSION['user_id'];
include '../artisan/header.php'; 
?>

<style>
    /* Clean numerical stepper styling */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    input[type=number] { -moz-appearance: textfield; }
    
    .animate-slide { animation: slideUp 0.4s ease-out; }
    @keyframes slideUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="max-w-7xl mx-auto px-6 py-12">
    
    <div id="section-dashboard" class="artisan-section">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h1 class="text-4xl font-black text-stone-900 tracking-tight">Artisan Studio</h1>
                <p class="text-stone-500 mt-2 text-lg">Welcome back, <span class="text-stone-900 font-semibold"><?php echo $_SESSION['name']; ?></span>.</p>
            </div>
            <a href="add_product.php" class="bg-orange-600 text-white px-8 py-4 rounded-2xl font-bold shadow-lg hover:bg-stone-900 transition transform hover:-translate-y-1">
                + List New Craft
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="bg-white p-8 rounded-[2rem] border border-stone-100 shadow-sm">
                <p class="text-xs font-black uppercase tracking-widest text-stone-400 mb-1">Total Earnings</p>
                <h2 class="text-3xl font-black text-stone-900">
                    <?php 
                    $earnings_res = mysqli_query($conn, "SELECT SUM(total_price) as total FROM orders o JOIN products p ON o.product_id = p.id WHERE p.artisan_id = '$uid'");
                    $earnings_data = mysqli_fetch_assoc($earnings_res);
                    echo "₹" . number_format($earnings_data['total'] ?? 0);
                    ?>
                </h2>
                <p class="text-green-600 text-[10px] font-black uppercase mt-2">↑ Platform Share Verified</p>
            </div>
            <div class="bg-white p-8 rounded-[2rem] border border-stone-100 shadow-sm">
                <p class="text-xs font-black uppercase tracking-widest text-stone-400 mb-1">Active Listings</p>
                <h2 class="text-3xl font-black text-stone-900">
                    <?php 
                    $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE artisan_id = '$uid'");
                    $data = mysqli_fetch_assoc($res);
                    echo $data['total'];
                    ?>
                </h2>
                <p class="text-orange-600 text-[10px] font-black uppercase mt-2">Live in Catalog</p>
            </div>
            <div class="bg-[#059669] p-8 rounded-[2rem] text-white shadow-xl">
                <p class="text-xs font-black uppercase tracking-widest opacity-80 mb-1">Fair Trade Score</p>
                <h2 class="text-3xl font-black">94 / 100</h2>
                <p class="text-xs font-bold mt-2 italic opacity-90">Excellent compliance status</p>
            </div>
        </div>

        <h3 class="text-xl font-black text-stone-800 mb-6">Catalog & Transparency Breakdown</h3>
        
        <div class="grid grid-cols-1 gap-6">
            <?php
            $products = mysqli_query($conn, "SELECT * FROM products WHERE artisan_id = '$uid' ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($products)): 
                $isOut = ($row['stock'] <= 0);
            ?>
                <div class="bg-white rounded-3xl border <?php echo $isOut ? 'border-red-100 bg-red-50/10' : 'border-stone-100'; ?> p-6 flex items-center gap-8 shadow-sm transition-all">
                    
                    <div class="relative">
                        <img src="../<?php echo $row['image']; ?>" class="w-24 h-24 rounded-2xl object-cover <?php echo $isOut ? 'grayscale opacity-50' : ''; ?>">
                        <?php if($isOut): ?>
                            <span class="absolute inset-0 flex items-center justify-center text-[10px] font-black text-white bg-red-600/60 rounded-2xl uppercase tracking-tighter">Sold Out</span>
                        <?php endif; ?>
                    </div>

                    <div class="flex-1">
                        <h4 class="text-lg font-bold text-stone-900"><?php echo htmlspecialchars($row['title']); ?></h4>
                        <div class="flex gap-10 mt-2">
                            <div><p class="text-[10px] font-black uppercase text-stone-400">Price</p><p class="font-bold text-stone-900">₹<?php echo number_format($row['price']); ?></p></div>
                            <div class="text-[#059669]"><p class="text-[10px] font-black uppercase opacity-60">Share</p><p class="font-black">₹<?php echo number_format($row['artisan_cut']); ?></p></div>
                            <div>
                                <p class="text-[10px] font-black uppercase text-stone-400">Stock</p>
                                <p class="font-bold <?php echo $isOut ? 'text-red-600' : 'text-stone-900'; ?>">
                                    <?php echo $row['stock']; ?> Units
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="flex items-center border border-stone-200 rounded-xl overflow-hidden bg-white shadow-sm">
                            <button onclick="changeStock(<?php echo $row['id']; ?>, -1)" class="px-3 py-2 bg-white hover:bg-stone-50 font-bold text-stone-500 border-r border-stone-100">-</button>
                            <input type="number" id="stock-input-<?php echo $row['id']; ?>" value="<?php echo $row['stock']; ?>" 
                                   onchange="updateStockDirect(<?php echo $row['id']; ?>, this.value)"
                                   class="w-12 text-center border-none font-bold text-sm focus:ring-0 text-stone-800">
                            <button onclick="changeStock(<?php echo $row['id']; ?>, 1)" class="px-3 py-2 bg-white hover:bg-stone-50 font-bold text-stone-500 border-l border-stone-100">+</button>
                        </div>

                        <button onclick="confirmDelete(<?php echo $row['id']; ?>, '<?php echo addslashes($row['title']); ?>')" 
                                class="p-2 text-stone-300 hover:text-red-600 transition" title="Delete">🗑️</button>

                        <button onclick="window.location.href='add_product.php?edit_id=<?php echo $row['id']; ?>'" 
                                class="px-5 py-2 border border-stone-200 rounded-xl font-bold text-stone-600 hover:bg-stone-50 transition">
                            Edit
                        </button>
                        
                        <button onclick="openTrace(<?php echo $row['id']; ?>)" 
                                class="px-5 py-2 bg-stone-900 text-white rounded-xl font-bold hover:bg-orange-600 transition shadow-md">
                            Traceability
                        </button>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<div id="trace-modal" class="fixed inset-0 bg-stone-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-6">
    <div class="bg-white w-full max-w-2xl rounded-[3rem] overflow-hidden shadow-2xl animate-slide">
        
        <div class="bg-stone-50 p-8 border-b border-stone-100 flex justify-between items-center">
            <div>
                <h2 id="trace-title" class="text-2xl font-black text-stone-900"></h2>
                <p class="text-[10px] font-black text-orange-600 uppercase tracking-widest mt-1">Status: Verified Authentic</p>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-black text-stone-400 uppercase tracking-widest">Documented ID</p>
                <p id="trace-id-display" class="font-mono text-stone-900 font-bold"></p>
            </div>
        </div>

        <div class="p-10">
            <div class="space-y-8 relative">
                <div class="absolute left-[11px] top-2 bottom-2 w-0.5 bg-stone-100"></div>

                <div class="flex gap-6 relative">
                    <div class="w-6 h-6 rounded-full bg-stone-900 border-4 border-white shadow-sm z-10"></div>
                    <div>
                        <h4 class="text-xs font-black uppercase text-stone-400 tracking-tighter">01. Raw Material Identification</h4>
                        <p id="trace-mats" class="text-stone-800 font-bold mt-1 text-lg"></p>
                    </div>
                </div>

                <div class="flex gap-6 relative">
                    <div class="w-6 h-6 rounded-full bg-stone-900 border-4 border-white shadow-sm z-10"></div>
                    <div>
                        <h4 class="text-xs font-black uppercase text-stone-400 tracking-tighter">02. Artisan Application & Crafting</h4>
                        <p id="trace-story" class="text-stone-600 italic mt-1 leading-relaxed"></p>
                    </div>
                </div>

                <div class="flex gap-6 relative">
                    <div class="w-6 h-6 rounded-full bg-[#059669] border-4 border-white shadow-sm z-10"></div>
                    <div>
                        <h4 class="text-xs font-black uppercase text-stone-400 tracking-tighter">03. Final Distribution Location</h4>
                        <p class="text-stone-800 font-bold mt-1">KraftKala Hub — Visakhapatnam Center</p>
                        <p class="text-[10px] text-stone-400 font-medium">Ready for local and global shipping</p>
                    </div>
                </div>
            </div>

            <button onclick="closeTrace()" class="mt-12 w-full bg-stone-900 text-white py-5 rounded-2xl font-bold uppercase tracking-widest hover:bg-orange-600 transition">Close History Log</button>
        </div>
    </div>
</div>

<?php if(isset($_GET['deleted']) && $_GET['deleted'] == 'success'): ?>
    <div class="fixed top-10 right-10 bg-stone-900 text-white px-6 py-4 rounded-2xl shadow-2xl animate-bounce z-50 font-bold">
        🗑️ Product removed from catalog.
    </div>
<?php endif; ?>

<script>
    // Stock and Delete Logic
    function changeStock(id, change) {
        const input = document.getElementById(`stock-input-${id}`);
        let newVal = parseInt(input.value) + change;
        if(newVal >= 0) {
            input.value = newVal;
            updateStockDirect(id, newVal);
        }
    }

    function updateStockDirect(id, val) {
        fetch(`manage_product.php?action=update_exact_stock&id=${id}&stock=${val}`)
            .then(res => { 
                if(!res.ok) alert("Save failed"); 
                else location.reload(); 
            });
    }

    function confirmDelete(id, title) {
        if (confirm(`Are you sure you want to delete "${title}"? This cannot be undone.`)) {
            window.location.href = `manage_product.php?action=delete&id=${id}`;
        }
    }

    // Traceability Modal Logic
    function openTrace(id) {
        fetch(`traceability.php?id=${id}`)
            .then(res => res.json())
            .then(data => {
                if(data.error) {
                    alert("Traceability data not found.");
                    return;
                }
                
                document.getElementById('trace-title').innerText = data.title;
                document.getElementById('trace-mats').innerText = data.material_source || "Natural Local Materials";
                document.getElementById('trace-story').innerText = data.artisan_story || "Traditional techniques applied by heritage artisans.";
                document.getElementById('trace-id-display').innerText = "#PROD-" + (1000 + parseInt(id));
                
                document.getElementById('trace-modal').classList.remove('hidden');
            })
            .catch(err => console.error("API Error:", err));
    }

    function closeTrace() {
        document.getElementById('trace-modal').classList.add('hidden');
    }
</script>
<?php include '../includes/footer.php'; ?>