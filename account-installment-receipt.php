<?php
// Ensure required GET parameters exist
if (!isset($_GET['cid'], $_GET['iname'], $_GET['paid'], $_GET['instal'], $_GET['date'])) {
    die("Invalid access");
}

$customer_id = htmlspecialchars($_GET['cid']);
$customer_name = htmlspecialchars($_GET['iname']);
$paid_amount = htmlspecialchars($_GET['paid']);
$installment_number = htmlspecialchars($_GET['instal']);
$paid_date = htmlspecialchars($_GET['date']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }

        .receipt-box {
            max-width: 800px;
            margin: 40px auto;
            padding: 40px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            font-family: 'Segoe UI', sans-serif;
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .receipt-header h2 {
            margin: 0;
            font-weight: bold;
        }

        .receipt-details {
            margin-bottom: 20px;
        }

      
        /* Hide this class ONLY in PDF */
        .pdf-hide {
            display: block;
        }

        @media print {
            .pdf-hide {
                display: none !important;
            }
        }
        .receipt-footer {
            margin-top: 30px;
            text-align: center;
        }
        
        .btn {
            padding: 10px 20px;
            margin: 10px 5px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-download {
            background-color: #28a745;
            color: white;
        }

        .bttn-close {
            background-color:rgb(255, 0, 25);
            color: white;
        }

        @media screen and (max-width: 600px) {
            .receipt-container {
                padding: 20px;
            }

            .btn {
                width: 100%;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>

<div class="receipt-box" id="receiptContent">
    <div class="receipt-header">
        <h2>Payment Receipt</h2>
        <p class="text-muted">Best Water Solutions Pvt. Ltd.</p>
    </div>

    <div class="receipt-details">
        <table class="table">
            <tr>
                <th>Customer Name:</th>
                <td><?= $customer_name ?></td>
            </tr>
            <tr>
                <th>Installment Number:</th>
                <td>#<?= $installment_number ?></td>
            </tr>
            <tr>
                <th>Paid Amount:</th>
                <td><strong>रु.<?= number_format($paid_amount, 2) ?></strong></td>
            </tr>
            <tr>
                <th>Paid Date:</th>
                <td><?= $paid_date ?></td>
            </tr>
            <tr>
                <th>Customer ID:</th>
                <td><?= $customer_id ?></td>
            </tr>
        </table>
    </div>

    <div class="receipt-footer">
        <p>Thank you for your payment!</p>
        <p><strong>Best Water Team</strong></p>
    </div>
</div>
<div class="receipt-footer">
        <button class="btn btn-download" onclick="downloadPDF()">Download PDF</button>
        <button class="btn bttn-close" onclick="window.location.href='account-pay-installment.php?id=<?= $customer_id ?>&name=<?= urlencode($customer_name) ?>'">Close</button>
    </div>


    <!-- html2pdf library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
    function downloadPDF() {
        const element = document.getElementById('receiptContent');
        const opt = {
            margin:       0.5,
            filename:     'Receipt_<?= $customer_name ?>.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2 },
            jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
        };
        html2pdf().set(opt).from(element).save();
    }
</script>


</body>
</html>
