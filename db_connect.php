<?php
$servername = "sql109.infinityfree.com"; 
$username   = "if0_39984202"; 
$password   = "akFZSG9DLKJW8eh"; // replace with your actual password
$dbname     = "if0_39984202_nutrimed_ltd"; 

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
// echo "✅ Database connected successfully!";
?>
