<?php
include('admin/config/connection.php');

if (isset($_GET['vendorName'])) {
    $vendorName = $_GET['vendorName'];

    // Fetch the sum of total_price for the selected vendor
    $query = "SELECT SUM(total_price) AS totalBalance FROM buyrawmaterialproduct WHERE venderName = '$vendorName'";
    $result = mysqli_query($con, $query);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        echo $row['totalBalance'];
    } else {
        echo '0'; // If no products found or query fails
    }
}
?>
