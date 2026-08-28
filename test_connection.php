<?php
session_start();
include 'db_connect.php'; // make sure this file has your DB credentials

echo "<h2>Database Connection Test</h2>";

// Test database connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
} else {
    echo "✅ Connected successfully!<br><br>";
}

// Fetch products
$sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT 5";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h3>Latest Products:</h3>";
    echo "<ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>";
        echo "<strong>" . htmlspecialchars($row['name']) . "</strong> - " . htmlspecialchars($row['description']);
        echo " | Price: " . htmlspecialchars($row['price']);
        if (!empty($row['image'])) {
            echo "<br><img src='" . htmlspecialchars($row['image']) . "' style='width:120px; height:120px; object-fit:cover; border:1px solid #ccc; margin:5px;'>";
        }
        echo "</li><hr>";
    }
    echo "</ul>";
} else {
    echo "⚠️ No products found in the database.";
}

$conn->close();
?>
