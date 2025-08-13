<?php
// Include database connection
include('admin/config/connection.php');

$searchQuery = mysqli_real_escape_string($con, $_GET['query']);
$result = mysqli_query($con, $query);

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

echo json_encode($products);
?>