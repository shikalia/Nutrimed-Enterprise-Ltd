<?php
session_start();
include 'db_connect.php';

// ✅ Only superadmins can add admins
if ($_SESSION['role'] !== 'superadmin') {
    die("Access Denied!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = md5($_POST['password']); // ✅ Replace with password_hash() later
    $role = $_POST['role'];

    // Prevent duplicates
    $check = $conn->prepare("SELECT * FROM admins WHERE username=?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "⚠️ Username already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO admins (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $password, $role);

        if ($stmt->execute()) {
            echo "✅ New admin added successfully!";
        } else {
            echo "❌ Error: " . $conn->error;
        }
    }
}
?>
