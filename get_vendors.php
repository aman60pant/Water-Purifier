<?php
// Include database connection
include('admin/config/connection.php');

// Get the product name from the URL
if (isset($_GET['product'])) {
    $product = $_GET['product'];

    // Query to get the vendors for the selected product
    $query = "SELECT vendor FROM vendor WHERE product_name = '$product'";
    $result = mysqli_query($con, $query);

    // Fetch the vendors
    $vendors = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $vendors[] = $row['vendor'];
    }

    // Return the vendors as a JSON response
    echo json_encode($vendors);
}
?>