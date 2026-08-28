<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db_connect.php';

// ✅ Ensure admin logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// ✅ Determine product ID column (change 'product_id' to match your DB if needed)
$product_column = 'product_id'; // <-- CHECK YOUR DATABASE STRUCTURE
$product_id = intval($_GET[$product_column] ?? $_GET['id'] ?? 0);

if ($product_id <= 0) {
    die("Invalid product ID");
}

// ✅ Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE $product_column = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found.");
}

// ✅ Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // ✅ Handle optional image update
    $imagePath = $product['image'];
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $imagePath = $target_file;
        }
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=?, image=? WHERE $product_column=?");
    $stmt->bind_param("sdssi", $name, $price, $description, $imagePath, $product_id);
    $stmt->execute();

    echo "<script>alert('✅ Product updated successfully!'); window.location='admin_feedback.php?section=products';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Product</title>
<style>
body {font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px;}
form {background: white; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto;}
input, textarea {width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 6px;}
button {padding: 10px 14px; background: #2e7d32; color: white; border: none; border-radius: 6px; cursor: pointer;}
button:hover {background: #1b5e20;}
img {max-width: 100%; border-radius: 6px; margin-top: 10px;}
</style>
</head>
<body>

<h2>Edit Product</h2>
<form method="post" enctype="multipart/form-data">
  <label>Product Name:</label>
  <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

  <label>Price:</label>
  <input type="number" name="price" value="<?= htmlspecialchars($product['price']) ?>" step="0.01" required>

  <label>Description:</label>
  <textarea name="description" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>

  <label>Current Image:</label><br>
  <img src="<?= htmlspecialchars($product['image']) ?>" alt="Product Image"><br><br>

  <label>Upload New Image (optional):</label>
  <input type="file" name="image" accept="image/*">

  <button type="submit">Update Product</button>
</form>

</body>
</html>
