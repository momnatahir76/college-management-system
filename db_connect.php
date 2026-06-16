<?php
$host = "localhost";
$user = "root"; 
$pass = ""; 
$dbname = "college-db"; 

// Connection create karna
// Humne '@' ka sign lagaya hai taake purana wala fatal error screen par na aaye
$conn = @mysqli_connect($host, $user, $pass, $dbname);

// Connection check karna
if (!$conn) {
    // Agar database nahi mila to ye message nazar ayega
    if (mysqli_connect_errno() == 1049) {
        die("<div style='color:red; font-family:sans-serif; padding:20px; border:1px solid red;'>
                <strong>Error:</strong> 'college_db' naam ka database nahi mila!<br>
                1. Browser mein <b>localhost/phpmyadmin</b> kholain.<br>
                2. 'New' par click karein aur <b>college_db</b> naam ka database banayein.
             </div>");
    } else {
        die("Database Connection Failed: " . mysqli_connect_error());
    }
}
?>