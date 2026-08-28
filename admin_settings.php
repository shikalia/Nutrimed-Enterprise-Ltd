<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

$msg = "";

// Change admin username and password to 'nutrimed' and 'nutrimedltd'
$new_username = 'nutrimed';
$new_password = password_hash('nutrimedltd', PASSWORD_DEFAULT);

$sql = "UPDATE admins SET username='$new_username', password='$new_password' WHERE username='" . $_SESSION['admin_username'] . "'";

if (mysqli_query($conn, $sql)) {
    $_SESSION['admin_username'] = $new_username; // Update session
    $msg = "✅ Admin details updated to nutrimed/nutrimedltd.";
} else {
    $msg = "❌ Error updating: " . mysqli_error($conn);
}

// Get current username
$current_username = $_SESSION['admin_username'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Settings</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; }
        .box { width: 400px; margin: 80px auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #1565c0; }
        input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc; }
        button { width: 100%; padding: 10px; background: #2e7d32; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #1565c0; }
        .msg { text-align: center; color: green; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2>⚙ Admin Settings</h2>
        <?php if ($msg) echo "<p class='msg'>$msg</p>"; ?>
        <form method="POST">
            <label>New Username:</label>
            <input type="text" name="username" value="<?php echo $current_username; ?>" required>
            
            <label>New Password (leave blank to keep current):</label>
            <input type="password" name="password">
            
            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>
