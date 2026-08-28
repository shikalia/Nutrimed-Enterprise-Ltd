<?php
include 'db_connect.php';

// ✅ Verify product ID in URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<p style='color:red;'>⚠️ Invalid product ID in the link. Go back to the admin dashboard.</p>");
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM products WHERE id = $id");

// ✅ Check if product exists
if (!$result || $result->num_rows === 0) {
    die("<p style='color:red;'>❌ Product not found. It might have been deleted.</p>");
}

$product = $result->fetch_assoc();

// ✅ Update product when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $offer_price = !empty($_POST['offer_price']) ? floatval($_POST['offer_price']) : null;
    $image = $product['image'];

    // ✅ If new image uploaded
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Delete old image if exists
            if (!empty($product['image']) && file_exists($product['image'])) unlink($product['image']);
            $image = $targetFile;
        }
    }

    // ✅ Update query
    $update = $conn->prepare("UPDATE products SET name=?, description=?, price=?, offer_price=?, image=? WHERE id=?");
    $update->bind_param("ssddsi", $name, $description, $price, $offer_price, $image, $id);

    if ($update->execute()) {
        header("Location: admin_feedback.php?section=products&updated=1");
        exit;
    } else {
        $error_msg = "❌ Update failed: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Product</title>
<style>
body {font-family:Arial, sans-serif; background:#f4f6f9; padding:20px;}
form {max-width:600px; background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.1);}
input[type=text], input[type=number], textarea, input[type=file] {
  width:100%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:6px;
}
button {background:#1565c0; color:#fff; padding:10px 15px; border:none; border-radius:6px; cursor:pointer;}
button:hover {background:#0d47a1;}
a.back {display:inline-block; margin-top:15px; text-decoration:none; color:#1565c0;}
img {max-width:100px; border-radius:6px; margin-top:5px;}
.error {background:#f8d7da; color:#721c24; padding:10px; border-radius:6px;}
</style>
</head>
<body>

<h3>✏️ Edit Product</h3>

<?php if (isset($error_msg)) echo "<div class='error'>$error_msg</div>"; ?>

<form method="POST" enctype="multipart/form-data">
  <label>Product Name:</label>
  <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

  <label>Description:</label>
  <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea>

  <label>Price (KES):</label>
  <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>

  <label>Offer Price (optional):</label>
  <input type="number" step="0.01" name="offer_price" value="<?= htmlspecialchars($product['offer_price']) ?>">

  <label>Current Image:</label><br>
  <?php if (!empty($product['image'])): ?>
      <img src="<?= htmlspecialchars($product['image']) ?>" alt="Product Image"><br>
  <?php else: ?>
      <p>No image uploaded</p>
  <?php endif; ?>

  <label>Upload New Image (optional):</label>
  <input type="file" name="image">

  <button type="submit">Update Product</button>
</form>

<a href="admin_feedback.php?section=products" class="back">← Back to Products</a>

</body>
</html>
