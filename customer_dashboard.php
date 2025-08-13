<?php
session_start();
ob_start();

if (!isset($_SESSION['email'])) {
    header('Location: customer_login.php');
    exit();
}

// ✅ Fetch session values


$id = $_SESSION['id'];
$salesmanagerId = $_SESSION['salesmanagerId'];
$salesmanagerName = $_SESSION['salesmanagerName'];
$name = $_SESSION['name'];
$phone = $_SESSION['phone'];
$email = $_SESSION['email'];
$password = $_SESSION['password'];
$address = $_SESSION['address'];
$product_id = $_SESSION['product_id'];
$product_name = $_SESSION['product_name'] ;
$price = $_SESSION['price'] ;
$Advance = $_SESSION['Advance'] ;
$Payment_method = $_SESSION['Payment_method'] ;
$current_location = $_SESSION['current_location'] ;
$current_Date = $_SESSION['current_Date'];
$number_of_installments = $_SESSION['number_of_installments'] ;
$installment_per_month = $_SESSION['installment_per_month'] ;



include('admin/config/connection.php');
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
    </style>

    <style>
        @media (max-width: 768px) {
            #viewRowMaterial table {
                font-size: 12px;
            }

            #viewRowMaterial img {
                width: 40px;
                height: 40px;
            }
        }
    </style>
    <style>
        .desc-col {
            width: 150px;
            white-space: normal;
            word-wrap: break-word;
        }
    </style>


</head>

<body>
<?php include("./include/header_customer.php") ?>
    <!--====== HEADER PART START ======-->

    <section id="page-banner" class=" pb-5 bg_cover" style="background-color:black; padding-top: 150px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-content">
                    <h1 style="color:white; text-align: center;">Customer Login </h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--====== PAGE BANNER PART ENDS ======-->
    <!--====== Dashboard Section START ======-->
    <section id="" class="py-5" style="background: #f0f8ff;">
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">
                <!-- Sidebar Menu -->
                <?php
                include('include/customer_sidebar.php') ?>
                <!-- Main Content -->
                <div class="col-lg-9 col-md-8 p-4">
                    <!-- Welcome Section -->
                    <div id="welcomeSection" class="p-5 bg-light rounded-4 shadow-sm position-relative overflow-hidden">
                        <?php
                        // SQL query to get products where quantity is less than 10 and sort them by quantity in ascending order
                        $sql = "SELECT * FROM buyrawmaterialproduct  ORDER BY quantity ASC";
                        $result = $con->query($sql);
                        ?>
                        <!-- <div class="ripple-background"></div>
                        <div class="">
                            <div class="row justify-content-center">
                                <div class="col-lg-10">
                                    <div class="bg-white rounded-4 shadow-lg p-4 border border-light">
                                        <h2>Product Status</h2>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Product Name</th>
                                                    <th>Description</th>
                                                    <th>Quantity</th>
                                                    <th>Price<br>रु.</th>
                                                    <th>Product Image</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Check if there are results
                                                if ($result->num_rows > 0) {
                                                    // Loop through the results and display each product in a table row
                                                    while ($row = $result->fetch_assoc()) {
                                                ?>
                                                        <tr>
                                                            <td><?php echo $row['product_name']; ?></td>
                                                            <td><?php echo $row['product_description']; ?></td>
                                                            <td><?php echo $row['quantity']; ?></td>
                                                            <td>रु.<?php echo $row['product_price']; ?></td>
                                                            <td>
                                                                <?php if ($row['product_image']) { ?>
                                                                    <img src="./admin/<?php echo $row['product_image']; ?>" alt="<?php echo $row['product_name']; ?>" style="max-width: 100px; max-height: 100px;">
                                                                <?php } else { ?>
                                                                    No Image
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                <?php
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='5'>No low quantity products found.</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>