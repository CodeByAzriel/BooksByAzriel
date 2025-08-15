<?php
session_start();
// Database connection settings
$host     = 'sql103.infinityfree.com';        // Your MySQL Hostname
$dbname   = 'if0_39375547_booksbyazriel';     // Your Database Name
$username = 'if0_39375547';                    // Your DB Username
$password = 'zQnXndhL0bG';          // Your DB Password

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset to utf8 for better compatibility
$conn->set_charset("utf8");
?>
