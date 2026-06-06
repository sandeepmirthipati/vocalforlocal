<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LocalForVocal | Artisan Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FBFBF9; }</style>
</head>
<body>

<nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-stone-100">
    <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
        
        <a href="/localforvocal/index.php" class="flex items-center gap-2">
            <span class="text-2xl font-black tracking-tighter text-stone-900">
                Local<span class="text-orange-600">For</span>Vocal
            </span>
            <span class="bg-stone-100 text-[10px] font-bold px-2 py-0.5 rounded text-stone-500 uppercase tracking-widest">Studio</span>
        </a>

        <div class="hidden md:flex items-center gap-8 text-sm font-bold text-stone-500">
            <a href="/localforvocal/artisan/dashboard_artisan.php" class="text-stone-900">Dashboard</a>
            <a href="#" class="hover:text-stone-900 transition">My Orders</a>
            <a href="#" class="hover:text-stone-900 transition">Payouts</a>
        </div>

        <div class="flex items-center gap-6">
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="flex items-center gap-3 pr-6 border-r border-stone-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-[10px] font-black uppercase text-stone-400 leading-none">Artisan</p>
                        <p class="text-sm font-bold text-stone-900"><?php echo $_SESSION['name']; ?></p>
                    </div>
                    <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center text-orange-700 font-bold border border-orange-200">
                        <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
                    </div>
                </div>
                
                <a href="/localforvocal/artisan/logout.php" class="text-sm font-bold text-stone-400 hover:text-red-600 transition flex items-center gap-2">
                    Logout
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>