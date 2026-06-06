<?php 
session_start();
include 'includes/db.php'; 

$error_msg = "";
$success_msg = "";

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $pass = $_POST['password']; // Don't escape before hashing
    $role = $_POST['role'];
    $location = mysqli_real_escape_string($conn, $_POST['location']);

    // 1. PRE-CHECK: Prevent Duplicate Email Error
    $check_email = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");
    
    if (mysqli_num_rows($check_email) > 0) {
        $error_msg = "This email is already registered. Try logging in!";
    } else {
        // 2. HASH: Ensure your database column is VARCHAR(255)
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, phone, password, role, location) 
                VALUES ('$name', '$email', '$phone', '$hashed_password', '$role', '$location')";

        if (mysqli_query($conn, $sql)) {
            $success_msg = "Registration Successful! <a href='login.php' class='underline'>Login here</a>";
        } else {
            $error_msg = "Something went wrong. Please try again.";
        }
    }
}

include 'includes/header.php'; 
?>

<div class="max-w-md mx-auto mt-16 bg-white p-10 rounded-[2.5rem] shadow-2xl border border-stone-100 mb-20">
    <h2 class="text-3xl font-black text-stone-900 mb-2 text-center tracking-tighter italic">Join KraftKala</h2>
    <p class="text-center text-stone-400 text-xs uppercase tracking-widest mb-8">Create your artisan profile</p>
    
    <?php if($error_msg): ?>
        <div class='bg-red-50 text-red-700 p-4 mb-6 rounded-2xl text-center border border-red-100 text-sm font-medium'>
            <?php echo $error_msg; ?>
        </div>
    <?php endif; ?>

    <?php if($success_msg): ?>
        <div class='bg-green-50 text-green-700 p-4 mb-6 rounded-2xl text-center border border-green-100 text-sm font-medium'>
            <?php echo $success_msg; ?>
        </div>
    <?php endif; ?>
    
    <form action="register.php" method="POST" class="space-y-5">
        <div class="grid grid-cols-1 gap-5">
            <input type="text" name="name" placeholder="Full Name" required 
                   class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-2xl focus:ring-2 focus:ring-orange-800 outline-none transition-all">
            
            <input type="email" name="email" placeholder="Email Address" required 
                   class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-2xl focus:ring-2 focus:ring-orange-800 outline-none transition-all">

            <input type="text" name="phone" placeholder="Phone Number" required 
                   class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-2xl focus:ring-2 focus:ring-orange-800 outline-none transition-all">

            <input type="password" name="password" placeholder="Password" required 
                   class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-2xl focus:ring-2 focus:ring-orange-800 outline-none transition-all">
            
            <div class="relative">
                <select name="role" class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-2xl focus:ring-2 focus:ring-orange-800 outline-none appearance-none transition-all">
                    <option value="buyer">I am a Buyer / Supporter</option>
                    <option value="artisan">I am an Artisan / Creator</option>
                </select>
                <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-stone-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>

            <input type="text" name="location" placeholder="Location (e.g. Visakhapatnam)" 
                   class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-2xl focus:ring-2 focus:ring-orange-800 outline-none transition-all">
        </div>

        <button type="submit" name="register" 
                class="w-full bg-stone-900 text-white font-bold py-5 rounded-2xl hover:bg-orange-800 transition-all duration-300 shadow-xl mt-4 uppercase tracking-widest text-xs">
            Create Account
        </button>
    </form>
    
    <p class="mt-8 text-center text-stone-500 text-xs tracking-wide">
        Already part of our heritage? <a href="login.php" class="text-orange-800 font-black underline">Sign In</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>