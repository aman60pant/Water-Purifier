<?php
session_start();
include("config/connection.php");

if (!$_SESSION['u']) {
    header('location:login.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM add_customer WHERE id = $id";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $customer = mysqli_fetch_assoc($result);
    } else {
        echo "Customer not found.";
        exit();
    }
} else {
    echo "Invalid request.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Details</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Customer Details</h3>
    <table class="table table-bordered">
        <tr><th>ID</th><td><?= htmlspecialchars($customer['id']) ?></td></tr>
        <tr><th>Sales Manager ID</th><td><?= htmlspecialchars($customer['salesmanagerId']) ?></td></tr>
        <tr><th>Sales Manager Name</th><td><?= htmlspecialchars($customer['salesmanagerName']) ?></td></tr>
        <tr><th>Name</th><td><?= htmlspecialchars($customer['name']) ?></td></tr>
        <tr><th>Phone</th><td><?= htmlspecialchars($customer['phone']) ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($customer['email']) ?></td></tr>
        <tr><th>Address</th><td><?= htmlspecialchars($customer['address']) ?></td></tr>
        <tr><th>Product ID</th><td><?= htmlspecialchars($customer['product_id']) ?></td></tr>

        <tr><th>Product Name</th><td><?= htmlspecialchars($customer['product_name']) ?></td></tr>
        <tr><th>Price</th><td><?= htmlspecialchars($customer['price']) ?></td></tr>
        <tr><th>Advance</th><td><?= htmlspecialchars($customer['Advance']) ?></td></tr>
        <tr><th>Payment Method</th><td><?= htmlspecialchars($customer['Payment_method']) ?></td></tr>
        <tr><th>Current location</th><td><?= htmlspecialchars($customer['current_location']) ?></td></tr>
    </table>
    <a href="view-sales.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>
