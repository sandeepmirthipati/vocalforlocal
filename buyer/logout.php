<?php
// Start session to access it
session_start();

// 1. Clear all session variables
$_SESSION = array();

// 2. Destroy the session cookie if it exists
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-42000, '/');
}

// 3. Destroy the session
session_destroy();

// 4. Redirect to login page
// Using a leading slash ensures it finds login.php in the root
header("Location: /localforvocal/login.php");
exit();
?>