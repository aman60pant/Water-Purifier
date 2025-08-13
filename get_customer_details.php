<?php
// Include the database connection
include('admin/config/connection.php');

// Check if the ID is passed
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Query to fetch customer details based on the ID
    $query = "SELECT * FROM add_customer WHERE id = '$id'";
    $result = mysqli_query($con, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        // Output customer details
        echo "<h4>Customer Name: " . htmlspecialchars($row['name']) . "</h4>";
        echo "<p><strong>phone:</strong> " . htmlspecialchars($row['phone']) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($row['email']) . "</p>";
        echo "<p><strong>Address:</strong> " . htmlspecialchars($row['address']) . "</p>";
        echo "<p><strong>Product:</strong> " . htmlspecialchars($row['product_name']) . "</p>";
        echo "<p><strong>Price:</strong> रु." . number_format($row['price'], 2) . "</p>";
        echo "<p><strong>Advance:</strong> रु." . number_format($row['Advance'], 2) . "</p>";
        echo "<p><strong>Payment Method:</strong> " . htmlspecialchars($row['Payment_method']) . "</p>";
        echo "<p><strong>Current Location:</strong> " . htmlspecialchars($row['current_location']) . "</p>";

        // Now fetch installment details for this customer
        $installment_query = "SELECT * FROM installments WHERE customer_id = '$id' ORDER BY installment_number ASC";
        $installment_result = mysqli_query($con, $installment_query);

        if (mysqli_num_rows($installment_result) > 0) {
            echo "<h5>Installment Details</h5>";
            echo "<table border='1' cellpadding='8' cellspacing='0'>
                    <thead>
                        <tr>
                            <th>Installment #</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Paid Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>";
            while ($installment = mysqli_fetch_assoc($installment_result)) {
                echo "<tr>
                        <td>" . htmlspecialchars($installment['installment_number']) . "</td>
                        <td>रु." . number_format($installment['amount'], 2) . "</td>
                        <td>" . htmlspecialchars($installment['due_date']) . "</td>
                        <td>" . (!empty($installment['paid_date']) ? htmlspecialchars($installment['paid_date']) : '-') . "</td>
                        <td>" . htmlspecialchars($installment['status']) . "</td>
                    </tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p>No installments found for this customer.</p>";
        }

    } else {
        echo "<p>Customer not found.</p>";
    }
} else {
    echo "<p>No customer ID provided.</p>";
}
?>
