<?php
include('admin/config/connection.php');

if (isset($_GET['miniadminName'])) {
    $miniadmin = $_GET['miniadminName'];

    // Get salary and commission
    $query = "SELECT salary, commission FROM miniadmin_tb WHERE name = '$miniadmin'";
    $result = mysqli_query($con, $query);
    $data = mysqli_fetch_assoc($result);
    $salary = floatval($data['salary'] ?? 0);
    $commission = floatval($data['commission'] ?? 0);

    // Count products assigned
    $productQuery = "SELECT COUNT(product_name) AS productCount FROM add_customer WHERE salesmanagerName = '$miniadmin'";
    $productResult = mysqli_query($con, $productQuery);
    $productData = mysqli_fetch_assoc($productResult);
    $productCount = intval($productData['productCount'] ?? 0);

    // Calculate base total
    $totalBalanceRaw = $salary + ($commission * $productCount);

    // Get paid amount
    $paymentQuery = "SELECT SUM(Payment) AS totalPayment FROM salary_payment WHERE miniadmin_name = '$miniadmin'";
    $paymentResult = mysqli_query($con, $paymentQuery);
    $paymentData = mysqli_fetch_assoc($paymentResult);
    $totalPaid = floatval($paymentData['totalPayment'] ?? 0);

    $balance = $totalBalanceRaw - $totalPaid;

    echo number_format($balance, 2); // Return balance only
}
?>
