<?php
include 'db_connect.php';
session_start();
$isAdmin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

$result = $conn->query("SELECT * FROM products ORDER BY id DESC"); // Order by latest
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div style='border:1px solid #ccc; padding:15px; margin-bottom:20px; width:300px;'>";
        echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
        echo "<p>" . nl2br(htmlspecialchars($row['description'])) . "</p>";
        echo "<p><b>Price:</b> KES " . number_format($row['offer_price'] ? $row['offer_price'] : $row['price']);
        if ($row['offer_price']) echo " <s>" . number_format($row['price']) . "</s>";
        echo "</p>";

        $img = ($row['image'] && file_exists($row['image'])) ? $row['image'] : 'default.jpg';
        echo "<img src='$img' width='150' style='margin-bottom:10px;'>";

        if ($isAdmin) {
            echo "<div style='margin-top:10px;'>";
            echo "<a href='admin_edit_product.php?id=" . $row['id'] . "' style='margin-right:10px; color:blue;'>✏ Edit</a>";
            echo "<a href='admin_feedback.php?delete_product_id=" . $row['id'] . "' style='color:red;' onclick=\"return confirm('Delete this product?');\">🗑 Delete</a>";
            echo "</div>";
        }

        echo "</div>";
    }
} else {
    echo "<p>No products available yet.</p>";
}
?>
