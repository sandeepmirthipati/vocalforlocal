<?php 
session_start();
include '../includes/db.php'; 

// 1. Auth Check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artisan') {
    header("Location: ../login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$error = ""; $success = "";
$edit_mode = false;

// 2. Initialize Data for Form
$p = ['id'=>'','title'=>'', 'artisan_story'=>'', 'material_source'=>'', 'price'=>'0', 'stock'=>'0', 'image'=>''];

// 3. Check if we are in EDIT MODE
if (isset($_GET['edit_id'])) {
    $edit_mode = true;
    $target_id = (int)$_GET['edit_id'];
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id = $target_id AND artisan_id = $uid");
    if ($row = mysqli_fetch_assoc($res)) {
        $p = $row;
    } else {
        header("Location: dashboard_artisan.php");
        exit();
    }
}

// 4. Handle Form Submission
if (isset($_POST['publish'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $story = mysqli_real_escape_string($conn, $_POST['story']);
    $mats = mysqli_real_escape_string($conn, $_POST['materials']);
    $price = (float)$_POST['price'];
    $artisan_cut = round($price * 0.85, 2); 
    $stock = (int)$_POST['stock'];

    // Image Setup
    $project_root = dirname(__DIR__); 
    $target_folder = $project_root . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'products' . DIRECTORY_SEPARATOR;
    if (!file_exists($target_folder)) { mkdir($target_folder, 0777, true); }

    $db_path = $p['image']; 
    if (!empty($_FILES['image']['name'])) {
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($file_ext, $allowed)) {
            $img_name = "kraft_" . time() . "_" . bin2hex(random_bytes(2)) . "." . $file_ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_folder . $img_name)) {
                $db_path = "assets/products/" . $img_name;
            }
        } else {
            $error = "Invalid file type. Please use JPG, PNG or WebP.";
        }
    }

    if (empty($error)) {
        if ($edit_mode) {
            $sql = "UPDATE products SET title='$title', artisan_story='$story', material_source='$mats', 
                    price='$price', artisan_cut='$artisan_cut', stock='$stock', image='$db_path' 
                    WHERE id={$p['id']} AND artisan_id='$uid'";
        } else {
            $sql = "INSERT INTO products (artisan_id, title, artisan_story, material_source, price, artisan_cut, stock, image) 
                    VALUES ('$uid', '$title', '$story', '$mats', '$price', '$artisan_cut', '$stock', '$db_path')";
        }

        // --- DATABASE EXECUTION & REDIRECT ---
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success_msg'] = $edit_mode ? "Heritage craft updated!" : "Heritage craft successfully listed!";
            header("Location: dashboard_artisan.php");
            exit(); 
        } else {
            $error = "Database Error: " . mysqli_error($conn);
        }
    }
} // End of POST check

include 'header.php';
?>

<main class="max-w-4xl mx-auto px-6 py-12">
    <div class="flex items-center justify-between mb-10">
        <div class="flex items-center gap-4">
            <a href="dashboard_artisan.php" class="p-3 bg-white rounded-full shadow-sm hover:scale-110 transition border border-stone-100">←</a>
            <h1 class="text-4xl font-black text-stone-900 tracking-tight">
                <?php echo $edit_mode ? "Refine Creation" : "List New Creation"; ?>
            </h1>
        </div>
        <div class="hidden md:block text-right">
            <p class="text-[10px] font-black uppercase text-orange-600 tracking-[0.3em]">KraftKala Studio</p>
            <p class="text-stone-400 text-xs italic">Artist: <?php echo $_SESSION['name']; ?></p>
        </div>
    </div>

    <?php if($error): ?>
        <div class="bg-red-50 border border-red-100 text-red-600 p-5 rounded-2xl mb-8 font-bold">
            ⚠️ <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" 
          class="grid grid-cols-1 md:grid-cols-2 gap-12 bg-white p-10 rounded-[3rem] shadow-2xl border border-stone-100">
        
        <div class="space-y-6">
            <div>
                <label class="text-[10px] font-black uppercase text-stone-400 ml-2 tracking-widest">Product Title</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($p['title']); ?>" placeholder="e.g. Kondapalli Wooden Toy" required 
                       class="w-full p-4 bg-stone-50 border-2 border-transparent rounded-2xl outline-none focus:border-stone-900 mt-1 transition-all">
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-black uppercase text-stone-400 ml-2 tracking-widest">Inventory</label>
                    <input type="number" name="stock" value="<?php echo $p['stock']; ?>" min="1" required 
                           class="w-full p-4 bg-stone-50 rounded-2xl mt-1 focus:ring-2 focus:ring-stone-900 outline-none">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-stone-400 ml-2 tracking-widest">Materials</label>
                    <input type="text" name="materials" value="<?php echo htmlspecialchars($p['material_source']); ?>" placeholder="e.g. Teak Wood"
                           class="w-full p-4 bg-stone-50 rounded-2xl mt-1 focus:ring-2 focus:ring-stone-900 outline-none">
                </div>
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-stone-400 ml-2 tracking-widest">Heritage Story</label>
                <textarea name="story" rows="6" placeholder="Tell the history of this craft..." 
                          class="w-full p-4 bg-stone-50 rounded-2xl mt-1 focus:ring-2 focus:ring-stone-900 outline-none resize-none"><?php echo htmlspecialchars($p['artisan_story']); ?></textarea>
            </div>
        </div>

        <div class="space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-black uppercase text-stone-400 ml-2 tracking-widest">Price (₹)</label>
                    <input type="number" name="price" id="p_in" value="<?php echo $p['price']; ?>" required 
                           class="w-full p-4 bg-stone-50 rounded-2xl mt-1 font-bold text-lg focus:ring-2 focus:ring-orange-600 outline-none">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-orange-600 ml-2 tracking-widest">Your Earnings</label>
                    <input type="text" id="s_out" value="₹<?php echo floor($p['price'] * 0.85); ?>" disabled 
                           class="w-full p-4 bg-orange-50 text-orange-800 font-black rounded-2xl mt-1 border border-orange-100 text-lg cursor-not-allowed">
                </div>
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-stone-400 ml-2 tracking-widest">Product Image</label>
                <div class="relative group mt-1">
                    <input type="file" name="image" id="img_input" <?php echo $edit_mode ? '' : 'required'; ?> 
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div id="img_preview_box" class="p-8 bg-stone-50 w-full rounded-2xl border-2 border-dashed border-stone-200 text-center hover:border-orange-400 transition-colors">
                        <?php if($p['image']): ?>
                            <img id="img_preview" src="../<?php echo $p['image']; ?>" class="w-full h-48 object-cover rounded-xl mt-2">
                        <?php else: ?>
                            <div id="placeholder_icon" class="text-3xl mb-2">📸</div>
                            <span id="preview_text" class="text-stone-400 text-sm font-medium italic">Click or drag to upload</span>
                            <img id="img_preview" class="hidden w-full h-48 object-cover rounded-xl mt-2">
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" name="publish" class="w-full bg-stone-900 text-white font-black py-5 rounded-2xl hover:bg-orange-600 transition-all uppercase tracking-[0.2em] text-xs shadow-xl active:scale-95">
                    <?php echo $edit_mode ? "Update Heritage Collection" : "Publish to Global Collection"; ?>
                </button>
            </div>
        </div>
    </form>
</main>

<script>
    document.getElementById('p_in').addEventListener('input', function(e) {
        let val = e.target.value;
        document.getElementById('s_out').value = val ? "₹" + Math.floor(val * 0.85) : "₹0";
    });

    document.getElementById('img_input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const img = document.getElementById('img_preview');
                const placeholder = document.getElementById('placeholder_icon');
                const text = document.getElementById('preview_text');
                img.src = event.target.result;
                img.classList.remove('hidden');
                if(placeholder) placeholder.classList.add('hidden');
                if(text) text.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
</script>

<?php include '../includes/footer.php'; ?>