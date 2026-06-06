<?php
// We don't call session_start() here because we call it in the main files
function protect_page() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}
?>