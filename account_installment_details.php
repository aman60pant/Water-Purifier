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

        @media (max-width: 767px) {

            .table th,
            .table td {
                font-size: 12px;
                /* Smaller text on small screens */
                padding: 5px;
                /* Adjust padding */
            }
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
                <div id="welcomeSection" class="p-4 bg-light rounded-4 shadow-sm">
              

                        <h3 class="mb-4">Customer Installment Details</h3>
                        <form method="GET" class="mb-4 d-flex justify-content-between align-items-center" id="monthFilterForm">

                         
<input type="text" id="customerSearchInput" class="form-control" placeholder="Search by Phone" style="max-width: 300px;">
</form>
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
                                      
                                        <td><a href='account-pay-installment.php?id={$row['id']}&name=" . urlencode($row['name']) . "' class='btn btn-info btn-sm'>Pay</a></td>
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


    <a href="https://wa.me/9860075190" class="float" style="
position: fixed;
width: 50px;
height: 50px;
bottom: 20px;
left: 25px;
color: #FFF;
border-radius: 50px;
text-align: center;
box-shadow: 2px 2px 3px #999;" target="_blank">
        <img src="images/whatsapp.png" alt="" height="50px" width="50px">
    </a>

    <!--====== jquery js ======-->
    <script src="js/vendor/modernizr-3.6.0.min.js"></script>
    <script src="js/vendor/jquery-1.12.4.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/slick.min.js"></script>
    <script src="js/jquery.nice-number.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/validator.min.js"></script>
    <script src="js/ajax-contact.js"></script>
    <script src="js/main.js"></script>
    <script src="js/map-script.js"></script>

    <!-- Image -->

    <!-- Image -->
<script>
    
    document.getElementById('customerSearchInput').addEventListener('keyup', function() {
        const filter = this.value.toUpperCase();
        const rows = document.querySelectorAll('#customerTable tbody tr');

        rows.forEach(row => {
            const phone = row.cells[3].textContent.toUpperCase();
           

            if (phone.includes(filter) ) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>


</body>

</html>