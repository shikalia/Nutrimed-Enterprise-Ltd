<?php
    ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db_connect.php';

// ✅ Ensure product ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin_feedback.php?section=products&error=Invalid+Product+ID");
    exit;
}

$id = intval($_GET['id']);

// ✅ Fetch and delete image file if it exists
$result = $conn->query("SELECT image FROM products WHERE id = $id");
if ($result && $row = $result->fetch_assoc()) {
    if (!empty($row['image']) && file_exists($row['image'])) {
        unlink($row['image']);
    }
}

// ✅ Delete product record
if ($conn->query("DELETE FROM products WHERE id = $id")) {
    header("Location: admin_feedback.php?section=products&deleted=1");
} else {
    header("Location: admin_feedback.php?section=products&error=Failed+to+delete+product");
}
exit;
?>
