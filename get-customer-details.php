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
$customer_result = mysqli_query($con, $customer_query);
?>


<?php


if (!isset($_GET['id'])) {
    echo "Customer ID not provided.";
    exit();
}

$id = intval($_GET['id']);
$query = "SELECT * FROM add_customer WHERE id = $id";
$result = mysqli_query($con, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Customer not found.";
    exit();
}

$customer = mysqli_fetch_assoc($result);

$installments_query = "SELECT * FROM installments WHERE customer_id = $id ORDER BY installment_number ASC";
$installments_result = mysqli_query($con, $installments_query);

?>

<!DOCTYPE html>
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

        .installment-scroll {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 10px;
            /* Optional: avoids content cutoff */
            border: 1px solid #dee2e6;
            border-radius: 8px;
            background-color: #fff;
        }
    </style>
</head>



<body class="bg-light">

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

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-3">
                <?php include('include/sales-sidebar.php') ?>
            </div>
            <div class="col-lg-9 p-2">
                <div class="installment-scroll">

                    <ul class="list-group">
                        <?php foreach ($customer as $key => $value): ?>
                            <li class="list-group-item">
                                <strong><?= ucfirst(str_replace("_", " ", $key)) ?>:</strong> <?= htmlspecialchars($value) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <?php if (mysqli_num_rows($installments_result) > 0): ?>
                        <h4 class="mt-5">Installment Details</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Installment #</th>
                                        <th>Amount (रु)</th>
                                        <th>Due Date</th>
                                        <th>Paid Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($installment = mysqli_fetch_assoc($installments_result)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($installment['installment_number']) ?></td>
                                            <td><?= number_format($installment['amount'], 2) ?></td>
                                            <td><?= htmlspecialchars($installment['due_date']) ?></td>
                                            <td><?= !empty($installment['paid_date']) ? htmlspecialchars($installment['paid_date']) : '-' ?></td>
                                            <td><?= htmlspecialchars($installment['status']) ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="mt-4">No installment records found for this customer.</p>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>
</body>

</html>