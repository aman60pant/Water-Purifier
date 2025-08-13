<?php
include('admin/config/connection.php');

if (isset($_GET['vendorName'])) {
    $vendorName = $_GET['vendorName'];
    $query = "SELECT * FROM buyrawmaterialproduct WHERE venderName = '$vendorName'";
    $result = mysqli_query($con, $query);
    $products = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }

    echo json_encode($products);
}
?>
