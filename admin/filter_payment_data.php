<?php
include("config/connection.php");

$fromDate = $_GET['fromDate'];
$toDate = $_GET['toDate'];
$paymentMode = $_GET['paymentMode'];

$where = "WHERE 1";

if (!empty($fromDate) && !empty($toDate)) {
    $where .= " AND currentdateaccount BETWEEN '$fromDate' AND '$toDate'";
}

if (!empty($paymentMode)) {
    if ($paymentMode === "Bank") {
        // All bank-related modes
        $where .= " AND modeOfPayment IN ('UPI', 'Net Banking', 'Credit', 'Debit', '')";
    } else {
        $where .= " AND modeOfPayment = '$paymentMode'";
    }
}

$query = "SELECT * FROM account_vender_payment $where ORDER BY currentdateaccount ASC";
$result = mysqli_query($con, $query);

$j = 1;
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>$j</td>
            <td>{$row['vendorName']}</td>
            <td>{$row['currentdateaccount']}</td>
            <td>{$row['paymentAmount']}</td>
            <td>{$row['modeOfPayment']}</td>
          </tr>";
    $j++;
}

if ($j == 1) {
    echo "<tr><td colspan='5' class='text-center'>No records found.</td></tr>";
}
?>
