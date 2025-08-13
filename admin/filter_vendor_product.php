<?php
include("config/connection.php");

$vendor = isset($_GET['vendor']) ? $_GET['vendor'] : '';
$product = isset($_GET['product']) ? $_GET['product'] : '';

$query = "SELECT * FROM vendor WHERE 1=1";

if (!empty($vendor)) {
    $query .= " AND vendor = '".mysqli_real_escape_string($con, $vendor)."'";
}
if (!empty($product)) {
    $query .= " AND product_name = '".mysqli_real_escape_string($con, $product)."'";
}

$query .= " ORDER BY vendor ASC";
$result = mysqli_query($con, $query);

$j = 1;
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$j}</td>
        <td>{$row['vendor']}</td>
        <td>{$row['product_name']}</td>
    </tr>";
    $j++;
}
?>
