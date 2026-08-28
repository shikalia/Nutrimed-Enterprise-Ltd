<?php
include 'db_connect.php';
session_start();

// Ensure only admin can access
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $offer_price = !empty($_POST['offer_price']) ? floatval($_POST['offer_price']) : null;
    $stock = intval($_POST['stock']);

    // Handle image upload
    $imagePath = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imagePath = 'uploads/' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
    }

    $query = "INSERT INTO products (name, description, price, offer_price, stock, image, created_at) 
              VALUES ('$name', '$description', '$price', ".($offer_price ?? "NULL").", '$stock', '$imagePath', NOW())";

    if ($conn->query($query)) {
        $success = "Product added successfully!";
    } else {
        $error = "Error adding product: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Product</title>
<style>
body { font-family: Arial; margin:30px; }
form { max-width:500px; margin:auto; display:flex; flex-direction:column; gap:12px; }
input, textarea { padding:8px; width:100%; }
button { padding:10px; background:#2e7d32; color:white; border:none; cursor:pointer; }
button:hover { background:#1565c0; }
.success { color:green; }
.error { color:red; }
</style>
</head>
<body>

<h2>Add New Product</h2>

<?php if($success) echo "<p class='success'>$success</p>"; ?>
<?php if($error) echo "<p class='error'>$error</p>"; ?>

<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Product Name" required>
    <textarea name="description" placeholder="Product Description" required></textarea>
    <input type="number" name="price" placeholder="Price (KES)" step="0.01" required>
    <input type="number" name="offer_price" placeholder="Offer Price (optional)" step="0.01">
    <input type="number" name="stock" placeholder="Stock Quantity" required>
    <input type="file" name="image">
    <button type="submit">Add Product</button>
</form>

</body>
</html>
