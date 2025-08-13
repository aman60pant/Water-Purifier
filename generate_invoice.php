<?php
include('admin/config/connection.php');
$service_id = $_GET['service_id'];
$service_charge = $_GET['service_charge'];


$query = "SELECT * FROM `product-service-details` WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $service_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="p-5" style="background-color: #f9f9f9;">
<div class="container bg-white p-5 shadow rounded" id="invoiceContent" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; max-width: 800px; margin: auto; border: 1px solid #dee2e6;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <img src="images/best-water/best-water-logo.png" alt="Company Logo" style="height: 60px;">
        <h4 class="text-end">INVOICE</h4>
    </div>

    <hr style="border-color: #007bff;">

    <div class="mb-4">
        <h5 class="mb-2">Customer Details</h5>
        <table class="table table-borderless">
            <tr>
                <td><strong>Name:</strong></td>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
            </tr>
            <tr>
                <td><strong>Service Date:</strong></td>
                <td><?= date("d-m-Y", strtotime($row['service_date'])) ?></td>
            </tr>
            <tr>
                <td><strong>Status:</strong></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
            </tr>
        </table>
    </div>

    <div class="mb-4">
        <h5 class="mb-2">Service Details</h5>
        <table class="table table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>Product</th>
                    <th>Service Type</th>
                    <th>Serviceman</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                    <td><?= htmlspecialchars($row['service_type']) ?></td>
                    <td><?= htmlspecialchars($row['serviceman_name']) ?></td>
                    <td>
                    ₹<?= number_format((float)$row['service_charge'], 2) ?>

                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between mt-2">
        <div>
            <p><strong>Authorized By:</strong></p>
            <p style="margin-top: 10px;">_________________________</p>
        </div>
        <div>
            <p><strong>Date:</strong></p>
            <p style="margin-top: 10px;"><?= date("d-m-Y") ?></p>
        </div>
    </div>
</div>

    <div class="mt-2 text-center">
    <button class="btn btn-success" onclick="downloadInvoice()">Download Invoice</button>
    <a href="officeadmin-view-cust-details.php?id=<?= $row['customer_id'] ?>&name=<?= urlencode($row['customer_name']) ?>" class="btn btn-secondary">Close</a>
</div>

    
       <script>
    function downloadInvoice() {
        const element = document.getElementById('invoiceContent');
        const opt = {
            margin:       0.5,
            filename:     'invoice_service_<?= $service_id ?>.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2 },
            jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
        };

        html2pdf().from(element).set(opt).save();
    }

    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>


</body>
</html>
