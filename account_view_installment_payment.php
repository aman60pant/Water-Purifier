<?php
session_start();
ob_start();
include('admin/config/connection.php');


// Redirect if session not set
if (!isset($_SESSION['email'])) {
    header('Location: manager-portal.php');
    exit();
}

// Fetch session variables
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
// Selected month from GET
$selected_month = isset($_GET['month']) && $_GET['month'] !== '' ? $_GET['month'] : null;
// Build query
if ($selected_month) {
    // If selected month is set, use the prepared statement with a parameter
    $query = "
        SELECT 
            ip.*, 
            ac.id AS customer_id,
            ip.installment_number
        FROM installment_payments ip
        LEFT JOIN add_customer ac ON ip.customer_name = ac.name AND ip.phone = ac.phone
        WHERE MONTH(ip.paid_date) = ? 
        ORDER BY ip.paid_date DESC
    ";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, 'i', $selected_month);
} else {
    // If no month is selected, do not use a parameter in the query
    $query = "
        SELECT 
            ip.*, 
            ac.id AS customer_id,
            ip.installment_number
        FROM installment_payments ip
        LEFT JOIN add_customer ac ON ip.customer_name = ac.name AND ip.phone = ac.phone
        ORDER BY ip.paid_date DESC
    ";
    $stmt = mysqli_prepare($con, $query);
}

// Execute the query
mysqli_stmt_execute($stmt);

// Get the result
$result = mysqli_stmt_get_result($stmt);
?>



<!doctype html>
<html lang="en">

<head>

    <!--====== Required meta tags ======-->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Download RO Template - Kent RO Service Provider in CodingMSTR Bihar">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>About Us - BEST WATER</title>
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
    <!-- Bootstrap JS Bundle (with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
    </style>
    <style>
        .ripple-background {
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(0, 123, 255, 0.15), transparent 70%);
            border-radius: 50%;
            z-index: 0;
            animation: ripple 6s infinite ease-in-out;
        }

        @keyframes ripple {
            0% {
                transform: scale(0.8);
                opacity: 0.7;
            }

            50% {
                transform: scale(1.2);
                opacity: 0.3;
            }

            100% {
                transform: scale(0.8);
                opacity: 0.7;
            }
        }

        #welcomeSection {
            position: relative;
            z-index: 1;
            background: linear-gradient(145deg, #ffffff, #f0f8ff);
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .paid-status {
            background-color: rgb(0, 178, 42);
            font-weight: bold;
        }

        @media (max-width: 767px) {

            .table th,
            .table td {
                font-size: 11px;
                /* Smaller text on small screens */
                padding: 3px;
                /* Adjust padding */
            }
        }

        .table-scroll-y {
            max-height: 350px;
            /* Adjust height as needed */
            overflow-y: auto;
        }

        /* Optional scrollbar style */
        .table-scroll-y::-webkit-scrollbar {
            width: 8px;
        }

        .table-scroll-y::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }

        .table-scroll-y::-webkit-scrollbar-track {
            background-color: #f1f1f1;
        }
    </style>


</head>

<body>
    <?php include("./include/header_manager.php") ?>


    <!--====== HEADER PART START ======-->
    <section id="page-banner" class=" pb-5 bg_cover" style="background-color:black ; padding-top: 150px;">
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


    <!--====== PAGE BANNER PART ENDS ======-->


    <!--====== Manager Dashboard Layout START ======-->
    <!--====== Dashboard Section START ======-->
    <section id="dashboard-part" class="py-5" style="background: #f0f8ff;">

        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">

                <!-- Sidebar Menu -->
                <div class="col-lg-3 col-md-4 p-4 sidebar-custom">
                    <?php include("include/account_sidebar.php"); ?>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9 col-md-8 p-4">
                    <div class="p-4 bg-light rounded-4 shadow-sm">

                        <h3 class="mb-4">Paid Installment Records</h3>




                          <!-- Month Filter Form -->
                          <form method="GET" class="mb-4 d-flex justify-content-between align-items-center" id="monthFilterForm">

<select name="month" id="month" class="form-select form-control" style="width: 200px;">
    <option value="">All Months</option>
    <?php
    for ($m = 1; $m <= 12; $m++) {
        $month_val = str_pad($m, 2, '0', STR_PAD_LEFT);
        $month_name = date('F', mktime(0, 0, 0, $m, 10));
        $selected = ($selected_month == $month_val) ? 'selected' : '';
        echo "<option value=\"$month_val\" $selected>$month_name</option>";
    }
    ?>
</select>
<input type="text" id="customerSearchInput" class="form-control" placeholder="Search by Phone" style="max-width: 300px;">
</form>


                        <div class="table-scroll-y">
                            <!-- Table -->
                            <table class="table table-bordered table-hover" id="customerTable">
                                <thead class="table-dark">
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Installment Number</th> <!-- Added column for Installment Number -->
                                        <th>Paid_date</th>
                                        <th>Customer Name</th>
                                        <th>Phone</th>
                                        <th>Salesperson Name</th>
                                        <th>Installment Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $sn = 1;
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {

                                            // Determine status class
                                            $statusClass = '';
                                            if (strtolower($row['status']) === 'paid') {
                                                $statusClass = 'text-white bg-success';
                                            } elseif (strtolower($row['status']) === 'pending') {
                                                $statusClass = 'text-white bg-danger';
                                            }

                                            echo "<tr>
            <td>{$sn}</td>
                  <td>{$row['installment_number']}</td> <!-- Display Installment Number -->
            <td>{$row['paid_date']}</td>
            <td>{$row['customer_name']}</td>
            <td>{$row['phone']}</td>
            <td>{$row['salesperson_name']}</td>
            <td>रु.{$row['installment_amount']}</td>
          <td class='{$statusClass}' style='text-align:center; font-weight:600;'>{$row['status']}</td>
          <td>
                        <a href='generate_installment_receipt_3.php?cid={$row['customer_id']}&iname=" . urlencode($row['customer_name']) . "&paid={$row['installment_amount']}&instal=" . urlencode($row['installment_number']) . "&date={$row['paid_date']}' 
                           class='btn btn-sm btn-primary' target='_blank'>
                            Receipt
                        </a>
                    </td>
        </tr>";
                                            $sn++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='8' class='text-center'>No paid installments found for the selected month.</td></tr>";
                                    }
                                    ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--====== Manager Login Section ENDS ======-->




    <!--====== DELIVERY PART ENDS ======-->

    <!--====== FOOTER PART START ======-->

    <?php include("./include/footer.php") ?>

    <!--====== FOOTER PART ENDS ======-->

    <!--====== BACK TO TOP PART START ======-->

    <a href="#" class="back-to-top">
        <img src="images/back-to-top.png" alt="Icon">
    </a>
    <!--====== BACK TO TOP PART ENDS ======-->


    <!-- Image -->

    <!-- Image -->
    <script>
    document.getElementById('month').addEventListener('change', function() {
        document.getElementById('monthFilterForm').submit();
    });
    document.getElementById('customerSearchInput').addEventListener('keyup', function() {
        const filter = this.value.toUpperCase();
        const rows = document.querySelectorAll('#customerTable tbody tr');

        rows.forEach(row => {
            const phone = row.cells[3].textContent.toUpperCase();


            if (phone.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>


</body>

</html>