<?php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedback Admin</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background:#f5f5f5; }
        h2 { text-align:center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background:#fff; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #2e7d32; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .type { font-weight: bold; }
    </style>
</head>
<body>

<h2>Customer Feedback & Partnerships</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Type</th>
        <th>Message</th>
        <th>Date</th>
    </tr>

    <?php
    $sql = "SELECT * FROM feedback ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td class='type'>" . ucfirst($row['type']) . "</td>";
            echo "<td>" . nl2br(htmlspecialchars($row['message'])) . "</td>";
            echo "<td>" . $row['created_at'] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6' style='text-align:center;'>No feedback yet</td></tr>";
    }
    ?>
</table>

</body>
</html>
