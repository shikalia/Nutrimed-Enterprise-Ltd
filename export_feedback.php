<?php
include 'db_connect.php';

// File name with timestamp
$filename = "feedback_export_" . date('Y-m-d_H-i-s') . ".csv";

// Headers to force download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv;");

// Open output stream
$output = fopen("php://output", "w");

// Add column headers
fputcsv($output, array('ID', 'Name', 'Email', 'Type', 'Message', 'Date'));

// Handle filters
$type_filter = isset($_GET['type']) ? $_GET['type'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM feedback WHERE 1";

if (!empty($type_filter)) {
    $sql .= " AND type = '" . mysqli_real_escape_string($conn, $type_filter) . "'";
}

if (!empty($search)) {
    $search_esc = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (name LIKE '%$search_esc%' OR email LIKE '%$search_esc%' OR message LIKE '%$search_esc%')";
}

$sql .= " ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);

// Write each row to CSV
while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, $row);
}

fclose($output);
exit;
?>
