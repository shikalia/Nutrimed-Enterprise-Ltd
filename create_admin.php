<?php
include 'db_connect.php';

// change these values as needed
$username = "admin";
$plain_password = "1234";

// hash password before saving
$hashed = password_hash($plain_password, PASSWORD_DEFAULT);

$sql = "INSERT INTO admins (username, password) VALUES ('$username', '$hashed')";

if ($conn->query($sql) === TRUE) {
    echo "✅ Admin user '$username' added successfully!";
} else {
    echo "❌ Error: " . $conn->error;
}
?>
