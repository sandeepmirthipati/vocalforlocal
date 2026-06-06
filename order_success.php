<?php 
include 'includes/header.php'; 
$order_id = $_GET['id'] ?? 'Unknown';
?>

<div class="max-w-2xl mx-auto py-20 text-center">
    <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-4xl mx-auto mb-6">✓</div>
    <h1 class="text-4xl font-black text-stone-900 mb-4">Order Confirmed!</h1>
    <p class="text-stone-500 mb-8">Your order #<?php echo htmlspecialchars($order_id); ?> has been placed successfully.</p>
    
    <div class="bg-teal-50 p-6 rounded-2xl border border-teal-100 mb-8">
        <p class="text-teal-800 font-bold">🌱 Impact Made:</p>
        <p class="text-teal-600 text-sm">By buying this, you've supported 1 artisan family and saved 2kg of CO₂ emissions.</p>
    </div>

    <a href="buyer_dashboard.php" class="bg-stone-900 text-white px-8 py-3 rounded-full font-bold">Go to Dashboard</a>
</div>

<?php include 'includes/footer.php'; ?>