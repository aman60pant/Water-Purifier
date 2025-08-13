<?php
include('admin/config/connection.php');
if (isset($_POST['product_vendor'])) {
    list($product_name, $venderName) = explode(' - ', $_POST['product_vendor']);
    $stmt = $con->prepare("SELECT product_price FROM buyrawmaterialproduct WHERE product_name = ? AND venderName = ?");
    $stmt->bind_param("ss", $product_name, $venderName);
    $stmt->execute();
    $stmt->bind_result($product_price);
    $stmt->fetch();
    echo $product_price;
    $stmt->close();
}
?>
