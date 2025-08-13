<?php
session_start();

if (isset($_GET['data'])) {
    $json = urldecode($_GET['data']);
    $receipt_data = json_decode($json, true);

    if ($receipt_data && isset($receipt_data['name'], $receipt_data['product_name'])) {
        $_SESSION['receipt_data'] = $receipt_data;
        header("Location: receipt-template-2.php");
        exit();
    } else {
        echo "Failed to decode or validate receipt data.";
    }
} else {
    echo "No data received.";
}
?>
