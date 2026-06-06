<?php 
session_start();
include 'includes/db.php'; 

$error_msg = ""; // Variable to store errors for later display

// 1. HANDLE LOGIC FIRST (No HTML output allowed here)
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            // REDIRECTS WORK NOW because no HTML has been sent yet
            if ($user['role'] == 'artisan') {
                header("Location: artisan/dashboard_artisan.php");
            } else {
                header("Location: buyer/dashboard_buyer.php");
            }
            exit(); 
            
        } else {
            $error_msg = "Wrong password!";
        }
    } else {
        $error_msg = "User not found!";
    }
}

// 2. NOW START THE UI
include 'includes/header.php'; 
?>

<div class="max-w-md mx-auto mt-20 bg-white p-10 rounded-3xl shadow-2xl border border-stone-100">
    <h2 class="text-3xl font-bold text-stone-800 mb-6 text-center">Login</h2>
    
    <?php if($error_msg): ?>
        <div class='bg-red-100 text-red-700 p-3 mb-4 rounded-xl text-center border border-red-200'>
            <?php echo $error_msg; ?>
        </div>
    <?php endif; ?>
    
    <form action="login.php" method="POST" class="space-y-5">
        <input type="email" name="email" placeholder="Email" required 
               class="w-full px-4 py-3 bg-stone-50 border border-stone-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">
        
        <input type="password" name="password" placeholder="Password" required 
               class="w-full px-4 py-3 bg-stone-50 border border-stone-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">

        <button type="submit" name="login" 
                class="w-full bg-stone-900 text-white font-bold py-4 rounded-xl hover:bg-orange-700 transition shadow-lg">
            Sign In
        </button>
    </form>
    
    <p class="mt-6 text-center text-stone-500 text-sm">
        Don't have an account? <a href="signup.php" class="text-orange-600 font-bold">Register here</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>