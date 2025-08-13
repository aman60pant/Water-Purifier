<?php
session_start();

if (!isset($_SESSION['receipt_data'])) {
    header("Location: create-customer.php");
    exit();
}

extract($_SESSION['receipt_data']);
unset($_SESSION['receipt_data']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Receipt</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

    body {
        font-family: 'Roboto', sans-serif;
        background: #eef2f7;
        padding: 40px;
        margin: 0;
    }

    .receipt-container {
        background: #ffffff;
        max-width: 850px;
        margin: auto;
        padding: 40px 50px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        border-radius: 16px;
        border: 1px solid #e0e0e0;
    }

    .receipt-header {
        text-align: center;
        border-bottom: 2px solid #2575fc;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }

    .receipt-header h2 {
        color: #2575fc;
        font-size: 28px;
        margin-bottom: 5px;
    }

    .receipt-header p {
        color: #555;
        font-size: 16px;
        margin: 0;
    }

    .receipt-section h4 {
        font-size: 20px;
        color: #333;
        border-left: 5px solid #2575fc;
        padding-left: 12px;
        margin-top: 40px;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 12px 10px;
        border-bottom: 1px solid #f1f1f1;
        font-size: 16px;
        color: #444;
    }

    td:first-child {
        font-weight: 500;
        color: #333;
        width: 35%;
    }

    .receipt-footer {
        margin-top: 40px;
        text-align: center;
    }

    .btn {
        padding: 12px 28px;
        border: none;
        border-radius: 8px;
        margin: 10px;
        cursor: pointer;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .btn-download {
        background-color: #28a745;
        color: white;
    }

    .btn-download:hover {
        background-color: #218838;
    }

    .btn-close {
        background-color: #dc3545;
        color: white;
    }

    .btn-close:hover {
        background-color: #c82333;
    }

    /* Add a footer note or tagline if needed */
    .footer-note {
        text-align: center;
        font-size: 14px;
        color: #888;
        margin-top: 20px;
    }
</style>

</head>
<body>

<div class="receipt-container" id="receiptContent">
    <div class="receipt-header">
        <h2>Customer Receipt</h2>
        <p>Best Water Services</p>
    </div>

    <div class="receipt-section">
        <h4>Customer Details</h4>
        <table>
            <tr><td><strong>Name:</strong></td><td><?= htmlspecialchars($name) ?></td></tr>
            <tr><td><strong>Email:</strong></td><td><?= htmlspecialchars($email) ?></td></tr>
            <tr><td><strong>Location:</strong></td><td><?= htmlspecialchars($current_location) ?></td></tr>
        </table>
    </div>

    <div class="receipt-section">
        <h4>Product & Payment Info</h4>
        <table>
            <tr><td><strong>Product:</strong></td><td><?= htmlspecialchars($product_name) ?></td></tr>
            <tr><td><strong>Total Price:</strong></td><td>₹<?= number_format($price, 2) ?></td></tr>
            <tr><td><strong>Advance Paid:</strong></td><td>₹<?= number_format($advance, 2) ?></td></tr>
            <tr><td><strong>Installments:</strong></td><td><?= $number_of_installments ?> months</td></tr>
            <tr><td><strong>Monthly Installment:</strong></td><td>₹<?= number_format($installment_per_month, 2) ?></td></tr>
        </table>
    </div>
</div>

<div class="receipt-footer">
    <button class="btn btn-download" onclick="downloadPDF()">Download PDF</button>
    <button class="btn btn-close" onclick="window.location.href='create-customer.php'">Back to List</button>
</div>

<script>
function downloadPDF() {
    const element = document.getElementById('receiptContent');
    html2pdf().from(element).save('Customer_Receipt_<?= $customer_id ?>.pdf');
}
</script>

</body>
</html>
