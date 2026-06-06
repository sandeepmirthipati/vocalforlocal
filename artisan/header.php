<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KraftKala | Artisan Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FBFBF9; }
        .font-heritage { font-family: 'Playfair Display', serif; }
        .nav-link { position: relative; transition: all 0.3s ease; }
        .nav-link::after {
            content: ''; position: absolute; bottom: -4px; left: 0;
            width: 0; height: 2px; background: #78350f; transition: width 0.3s ease;
        }
        .nav-link:hover::after, .active-link::after { width: 100%; }
        .active-link { color: #1c1917 !important; } /* stone-900 */
    </style>
</head>
<body>

<?php 
// Helper to detect current page
$current_page = basename($_SERVER['PHP_SELF']); 
?>

<nav class="bg-white/90 backdrop-blur-xl sticky top-0 z-50 border-b border-stone-100">
    <div class="max-w-[1600px] mx-auto px-8 h-24 flex justify-between items-center">
        
        <a href="/localforvocal/index.php" class="flex items-center gap-4">
            <span class="text-3xl font-heritage font-black tracking-tighter text-[#78350f]">KraftKala</span>
            <span class="bg-stone-900 text-[9px] font-bold px-3 py-1 rounded-full text-white uppercase tracking-[0.2em]">Studio</span>
        </a>

        <div class="hidden md:flex items-center gap-10 text-[11px] font-bold uppercase tracking-widest text-stone-400">
            <a href="dashboard_artisan.php" class="nav-link <?php echo $current_page == 'dashboard_artisan.php' ? 'active-link' : ''; ?>">Dashboard</a>
            <a href="inventory.php" class="nav-link <?php echo $current_page == 'inventory.php' ? 'active-link' : ''; ?>">Inventory</a>
            <a href="orders.php" class="nav-link <?php echo $current_page == 'orders.php' ? 'active-link' : ''; ?>">Orders</a>
        </div>

        <div class="flex items-center gap-6">
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="flex items-center gap-4 pr-6 border-r border-stone-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-[9px] font-black uppercase text-orange-800 tracking-widest leading-none mb-1">Master Artisan</p>
                        <p class="text-sm font-bold text-stone-900"><?php echo $_SESSION['name']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-[#78350f] rounded-full flex items-center justify-center text-white font-bold border-4 border-stone-50 shadow-lg">
                        <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
                    </div>
                </div>
                
                <a href="/localforvocal/artisan/logout.php" class="text-[10px] font-black uppercase tracking-widest text-stone-400 hover:text-red-700 transition flex items-center gap-2">
                    Logout
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>