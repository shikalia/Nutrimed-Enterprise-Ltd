<?php
include 'db_connect.php';
session_start();

// ✅ Check admin login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// ✅ Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $result = $conn->query("SELECT image FROM products WHERE id=$id");
    if ($result && $row = $result->fetch_assoc()) {
        if (!empty($row['image']) && file_exists($row['image'])) {
            unlink($row['image']);
        }
    }

    if ($conn->query("DELETE FROM products WHERE id=$id")) {
        echo "<div style='background:#d4edda; color:#155724; padding:10px; border-radius:6px;'>🗑️ Product deleted successfully!</div>";
    } else {
        echo "<div style='background:#f8d7da; color:#721c24; padding:10px; border-radius:6px;'>❌ Failed to delete product: " . $conn->error . "</div>";
    }
}

// ✅ Handle adding a new product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $offer_price = !empty($_POST['offer_price']) ? $_POST['offer_price'] : NULL;

    // Upload image
    $image = NULL;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $image = $targetDir . time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $image);
    }

    $sql = "INSERT INTO products (name, description, price, offer_price, image, created_at) 
            VALUES ('$name', '$description', '$price', " . ($offer_price ? "'$offer_price'" : "NULL") . ", '$image', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "<div style='background:#d4edda; color:#155724; padding:10px; border-radius:6px;'>✅ Product added successfully!</div>";
    } else {
        echo "<div style='background:#f8d7da; color:#721c24; padding:10px; border-radius:6px;'>❌ Error: " . $conn->error . "</div>";
    }
}

// ✅ Fetch all products
$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Manage Products</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background:#fff; }
        form { margin-bottom: 30px; }
        input, textarea { margin: 5px; padding: 10px; width: 300px; border:1px solid #ccc; border-radius:6px; }
        button { padding:8px 14px; background:#2e7d32; color:white; border:none; border-radius:6px; cursor:pointer; }
        button:hover { background:#1b5e20; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        img { max-width: 100px; border-radius:6px; }
        a.delete { color:#c0392b; text-decoration:none; }
        a.delete:hover { text-decoration:underline; }
    </style>
</head>
<body>
    <h2>🛒 Manage Products</h2>

    <!-- ✅ Add Product Form -->
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Product Name" required><br>
        <textarea name="description" placeholder="Product Description" required></textarea><br>
        <input type="number" step="0.01" name="price" placeholder="Price" required><br>
        <input type="number" step="0.01" name="offer_price" placeholder="Offer Price (optional)"><br>
        <input type="file" name="image"><br>
        <button type="submit" name="add_product">Add Product</button>
    </form>

    <!-- ✅ Display Products -->
    <h3>All Products</h3>
    <table>
        <tr>
            <th>Image</th><th>Name</th><th>Description</th><th>Price</th><th>Offer Price</th><th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php if ($row['image']) echo "<img src='".$row['image']."' width='80'>"; ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td>KES <?= htmlspecialchars($row['price']) ?></td>
            <td><?= $row['offer_price'] ? "KES ".htmlspecialchars($row['offer_price']) : "-" ?></td>
            <td>
                <a href="admin_edit_product.php?id=<?= $row['id'] ?>">✏️ Edit</a> | 
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this product?');" class="delete">🗑️ Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
