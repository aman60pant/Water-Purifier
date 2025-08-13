<?php
session_start();
ob_start();
include('admin/config/connection.php');

if (!isset($_SESSION['email'])) {
    header('Location: manager-portal.php');
    exit();
}

$id = $_SESSION['id'];
$name = $_SESSION['name'];
$email = $_SESSION['email'];
$phone = $_SESSION['phone'];
$aadhar_card = $_SESSION['aadhar_card'];
$pan_card = $_SESSION['pan_card'];
$date_of_Joining = $_SESSION['date_of_Joining'];
$address = $_SESSION['address'];
$image = $_SESSION['image'];
$username = $_SESSION['uname'];
$role = $_SESSION['role'];

$customer_query = "SELECT * FROM add_customer ORDER BY current_Date ASC";

$customer_result = mysqli_query($con, $customer_query);

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Download RO Template - Kent RO Service Provider in CodingMSTR Bihar">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>View-Customer</title>
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/jquery.nice-number.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/default.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Styles -->

    <style>
        .sidebar-custom {
            background: linear-gradient(180deg, #f8f9fa 0%, #e9ecef 100%);
            border-right: 2px solid #dee2e6;
            border-radius: 1rem 0 0 1rem;
        }

        .sidebar-menu .custom-nav .nav-link {
            font-weight: 600;
            color: #343a40;
            padding: 10px 15px;
            border-radius: 10px;
            transition: all 0.3s ease;
            background-color: #ffffff;
        }

        .sidebar-menu .custom-nav .nav-link:hover {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            transform: translateX(5px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-menu .custom-nav .logout {
            background-color: #ffe8e8;
            color: #dc3545;
        }

        .sidebar-menu .custom-nav .logout:hover {
            background-color: #dc3545;
            color: white;
        }
        table th{
            font-size: 12px;
        }
        table td{
            font-size: 12px;
        }
    </style>
</head>

<body>

    <?php include("./include/header_manager.php") ?>

    <section id="page-banner" class=" pb-5 bg_cover" style="background-color:black; padding-top: 150px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-content">
                        <h1 style="color:white; text-align: center;"><?= htmlspecialchars($role) ?> Manager Login </h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="dashboard-part" class="py-5" style="background: #f0f8ff;">
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">
                <div class="col-lg-3 col-md-4 p-4 sidebar-custom">
                    <?php include('include/sales-sidebar.php') ?>
                </div>
                <div class="col-lg-9 col-md-8 p-4">
                <div id="welcomeSection" class="p-4 bg-light rounded-4 shadow-sm">


<h5 class="text-primary mb-3">View Customers</h5>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <!-- Search Input -->
    <div style="flex: 1;;">
        <label for="customerSearchInput" class="form-label mb-1 fw-bold">Search (Name / Product / Phone)</label>
        <input type="text" id="customerSearchInput" class="form-control form-control-sm px-2 py-3 m-1 w-50" placeholder="Type to search...">
    </div>

    <!-- Month Filter -->
    <div>
      
        <select id="monthFilter" class="form-select form-select-sm px-2 py-2 m-1">
            <option value="">All Months</option>
            <?php
            for ($m = 1; $m <= 12; $m++) {
                $monthName = date('F', mktime(0, 0, 0, $m, 10));
                echo "<option value=\"$m\">$monthName</option>";
            }
            ?>
        </select>
    </div>

    <!-- Year Filter -->
    <div>
       
        <select id="yearFilter" class="form-select form-select-sm px-2 py-2 m-1">
            <option value="">All Years</option>
            <?php
            $year_query = "SELECT DISTINCT YEAR(current_Date) as year FROM add_customer ORDER BY year DESC";
            $year_result = mysqli_query($con, $year_query);
            while ($year_row = mysqli_fetch_assoc($year_result)): ?>
                <option value="<?= $year_row['year'] ?>"><?= $year_row['year'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>
</div>


<div style="max-height: 400px; overflow-y: auto; ">
    <table class="table table-bordered table-hover mt-3 text-center" id="customerTable">
        <thead class="table-dark">
            <tr>
                <th>S.No.</th>
                <th>Name</th>
                <th>Product</th>
                <th>Price</th>
                <th>Advance</th>
                <th>Phone</th>
                <th>Installment per Month</th>
                <th>Payment Method</th>
                <th>Action</th>
                <th>View More</th>
            </tr>
        </thead>
        <tbody>
        <tbody>
    <tr id="noDataRow" style="display: none;">
        <td colspan="10" class="text-danger text-center fw-bold">No data found</td>
    </tr>

            <?php
            $sn = 1;
            if (mysqli_num_rows($customer_result) > 0) {
                while ($row = mysqli_fetch_assoc($customer_result)) {
                    $receipt_data = [
                        'customer_id' => $row['id'],
                        'name' => $row['name'],
                        'email' => $row['email'],
                        'product_name' => $row['product_name'],
                        'price' => $row['price'],
                        'advance' => $row['Advance'],
                        'phone' => $row['phone'],
                        'installment_per_month' => $row['installment_per_month'],
                        'current_location' => $row['address']
                    ];
                    $encoded_data = urlencode(json_encode($receipt_data));
                    echo "<tr data-date='{$row['current_Date']}'>
                        <td>{$sn}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['product_name']}</td>
                        <td>{$row['price']}</td>
                        <td>{$row['Advance']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['installment_per_month']}</td>
                        <td>{$row['Payment_method']}</td>
                        <td><a href='set-receipt-session.php?data={$encoded_data}' class='btn btn-primary btn-sm'>Receipt</a></td>
                        <td><a href='get-customer-details.php?id={$row['id']}' class='btn btn-info btn-sm'>View More</a></td>
                    </tr>";
                    $sn++;
                }
            } else {
                echo "<tr><td colspan='10'>No customers found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</div>

<!-- Search Script -->
<script>

</script>

                </div>
            </div>
        </div>
    </section>


</body>
<script>
function filterCustomerTable() {
    const search = document.getElementById('customerSearchInput').value.toUpperCase();
    const selectedMonth = document.getElementById('monthFilter').value;
    const selectedYear = document.getElementById('yearFilter').value;
    const rows = document.querySelectorAll('#customerTable tbody tr');
    let visibleRowCount = 0;

    rows.forEach(row => {
        if (row.id === "noDataRow") return; // skip the message row

        const name = row.cells[1].textContent.toUpperCase();
        const product = row.cells[2].textContent.toUpperCase();
        const phone = row.cells[5].textContent.toUpperCase();
        const dateText = row.getAttribute('data-date');
        const dateObj = new Date(dateText);

        const rowMonth = dateObj.getMonth() + 1;
        const rowYear = dateObj.getFullYear();

        const matchSearch = name.includes(search) || product.includes(search) || phone.includes(search);
        const matchMonth = selectedMonth === "" || parseInt(selectedMonth) === rowMonth;
        const matchYear = selectedYear === "" || parseInt(selectedYear) === rowYear;

        if (matchSearch && matchMonth && matchYear) {
            row.style.display = "";
            visibleRowCount++;
        } else {
            row.style.display = "none";
        }
    });

    // Show "No data found" row if no visible rows
    document.getElementById("noDataRow").style.display = visibleRowCount === 0 ? "" : "none";
}

document.getElementById('customerSearchInput').addEventListener('keyup', filterCustomerTable);
document.getElementById('monthFilter').addEventListener('change', filterCustomerTable);
document.getElementById('yearFilter').addEventListener('change', filterCustomerTable);
</script>



</html>