<?php
// config/db.php
function getDB() {
    // Server database credentials (update these)
    $servername = "localhost";
    $username = "np03cs4a240029";
    $password = "32X0mtKUE8";
    $dbname = "np03cs4a240029";
    
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    
    if (!$conn) {
        // Log error but don't display sensitive info
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection error. Please contact administrator.");
    }
    
    return $conn;
}
?>