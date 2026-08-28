<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = $_POST['name'];
    $product  = $_POST['product'];
    $quantity = $_POST['quantity'];
    $phone    = $_POST['phone'];

    // Save customer if not exists
    $sql_user = "INSERT INTO users (name, phone, role) VALUES (?, ?, 'customer')";
    $stmt_user = $conn->prepare($sql_user);
    $stmt_user->bind_param("ss", $name, $phone);
    $stmt_user->execute();
    $user_id = $stmt_user->insert_id;

    // Find product price
    $sql_price = "SELECT price, product_id FROM products WHERE name = ? LIMIT 1";
    $stmt_price = $conn->prepare($sql_price);
    $stmt_price->bind_param("s", $product);
    $stmt_price->execute();
    $result = $stmt_price->get_result();
    $row = $result->fetch_assoc();
    $price = $row['price'];
    $product_id = $row['product_id'];

    $total = $price * $quantity;

    // Save order
    $sql_order = "INSERT INTO orders (user_id, total) VALUES (?, ?)";
    $stmt_order = $conn->prepare($sql_order);
    $stmt_order->bind_param("id", $user_id, $total);
    $stmt_order->execute();
    $order_id = $stmt_order->insert_id;

    // Save order item
    $sql_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
    $stmt_item = $conn->prepare($sql_item);
    $stmt_item->bind_param("iiid", $order_id, $product_id, $quantity, $price);
    $stmt_item->execute();

    echo "✅ Order placed successfully!";
}
?>
