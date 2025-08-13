<?php
include('admin/config/connection.php');

if (isset($_GET['productId'])) {
    $productId = $_GET['productId'];
    $query = "SELECT total_price FROM buyrawmaterialproduct WHERE id = '$productId'";
    $result = mysqli_query($con, $query);
    $product = mysqli_fetch_assoc($result);
    echo json_encode($product);
}
?>
