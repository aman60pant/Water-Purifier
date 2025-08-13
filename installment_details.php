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

$customer_query = "SELECT * FROM add_customer";
$search = '';
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = trim($_GET['search']);
    $customer_query = "SELECT * FROM add_customer WHERE name LIKE '%$search%' OR salesmanagerName LIKE '%$search%'";
} else {
    $customer_query = "SELECT * FROM add_customer";
}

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
    
    .table-scroll-y {
        max-height: 350px; /* Adjust height as needed */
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
                        <!-- <form method="GET" class="mb-3 d-flex align-items-center">
                            <input type="text" name="search" class="form-control me-2" placeholder="Search Customer or Sales Person" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" style="max-width: 300px;">
                            <button type="submit" class="btn btn-primary btn-sm" style="padding: 6px; margin: 0px 3px;">Search</button>
                        </form> -->

                        <form method="GET" class="mb-4 d-flex justify-content-between align-items-center" id="monthFilterForm">


                            <input type="text" id="customerSearchInput" class="form-control" placeholder="Search by Phone" style="max-width: 300px;">
                        </form>


                        <h3 class="mb-4">Customer Installment Details</h3>
                        <div class="table-scroll-y">

                            <table class="table table-bordered table-hover mt-3" id="customerTable">
                                <thead class="table-dark">
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Customer Name</th>
                                        <th>Sales Person</th>
                                        <th>Phone</th>
                                        <th>Installment per month</th>

                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (mysqli_num_rows($customer_result) > 0) {
                                        $sn = 1;
                                        while ($row = mysqli_fetch_assoc($customer_result)) {
                                            $customer_id = $row['id'];
                                            $advance = floatval($row['Advance']);

                                            $installment_query = "SELECT SUM(amount) as pending_amount 
                                                          FROM installments 
                                                          WHERE customer_id = '$customer_id' 
                                                            AND status = 'paid' 
                                                            AND MONTH(paid_date) <= MONTH(CURDATE()) 
                                                            AND YEAR(paid_date) = YEAR(CURDATE())";
                                            $installment_result = mysqli_query($con, $installment_query);
                                            $pending_amount = 0;

                                            if ($installment_result && mysqli_num_rows($installment_result) > 0) {
                                                $inst_row = mysqli_fetch_assoc($installment_result);
                                                $pending_amount = floatval($inst_row['pending_amount']);
                                            }

                                            $total_balance = $advance + $pending_amount;

                                            echo "<tr>
                                        <td>{$sn}</td>
                                        <td>{$row['name']}</td>
                                        <td>{$row['salesmanagerName']}</td>
                                        <td>{$row['phone']}</td>
                                        <td>{$row['installment_per_month']}</td>
                                      
                                        <td><a href='pay-installment.php?id={$row['id']}&name=" . urlencode($row['name']) . "' class='btn btn-info btn-sm'>Pay</a></td>
                                    </tr>";
                                            $sn++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='9'>No customers found</td></tr>";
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

</body>

<script>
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

</html>