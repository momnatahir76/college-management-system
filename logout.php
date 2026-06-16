<?php
session_start(); // Session shuru karein taake usay khatam kiya ja sakay

// Saare session variables ko khali (unset) karein
$_SESSION = array();

// Agar browser mein session cookie maujood hai, toh usay bhi khatam karein
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-42000, '/');
}

// Pura session destroy (tabah) karein
session_destroy();

// --- NEW ANTI-BACK-BUTTON SECURITY ---
// Browser ko force karein ke woh dashboard ka koi bhi page memory (cache) mein na rakhe
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Logout ke baad user ko login page par bhej dein (Sath error alert pass karein)
header("Location: login.php?status=logged_out");
exit();
?>