<?php
if (isset($_GET['a']) && $_GET['a'] == 1) {
    echo "<script>alert('Product added successfully!');</script>";
}
?>


<?php
include('admin/config/connection.php');

session_start();
ob_start();

if (!isset($_SESSION['email'])) {
    header('Location: manager-portal.php');
    exit();
}

// ✅ Fetch session values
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

$sql = "SELECT DISTINCT product_name FROM buyrawmaterialproduct";
$result = mysqli_query($con, $sql);
$product_names = [];
while ($row = mysqli_fetch_assoc($result)) {
    $product_names[] = $row['product_name'];
}

$sql = "SELECT DISTINCT venderName FROM buyrawmaterialproduct";
$result = mysqli_query($con, $sql);
$vender_names = [];
while ($row = mysqli_fetch_assoc($result)) {
    $vender_names[] = $row['venderName'];
}
$sql = "SELECT DISTINCT product_name, venderName, product_price, sales_price FROM buyrawmaterialproduct";
$result = mysqli_query($con, $sql);
$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}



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

        .search-bar {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .search-bar select,
        .search-bar input[type="text"] {
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .search-bar button {
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .search-bar button:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .scrollable-table {
            max-height: 400px;
            overflow-y: auto;
        }
    </style>


</head>

<body>

    <!--====== HEADER PART START ======-->
    <?php include("./include/header_manager.php") ?>

    <section id="page-banner" class=" pb-5" style="background-color:black; padding-top: 150px;">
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
    <section id="dashboard-part" class="py-3" style="background: #f0f8ff;">
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">

                <!-- Sidebar Menu -->
                <div class="col-lg-3 col-md-4 p-4 sidebar-custom">
                    <?php include("include/officeadmin_sidebar.php") ?>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9 col-md-8 p-4">
                    <div class="container">
                        <div class="search-bar">
                            <select id="productFilter">
                                <option value="">Select Product</option>
                                <?php foreach ($product_names as $name): ?>
                                    <option value="<?= htmlspecialchars($name) ?>"><?= htmlspecialchars($name) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select id="vendorFilter">
                                <option value="">Select vender</option>
                                <?php foreach ($vender_names as $vender): ?>
                                    <option value="<?= htmlspecialchars($vender) ?>"><?= htmlspecialchars($vender) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <!-- <input type="text" id="searchInput" placeholder="Search by vendor name..." onkeyup="filterTable()"> -->
                            <button onclick="filterTable()">Search</button>
                        </div>

                        <div class="scrollable-table">
                            <table id="productTable">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Product Name</th>
                                        <th>Vendor Name</th>
                                        <th>Original Price</th>
                                        <th>Sales Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $index => $product): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= htmlspecialchars($product['product_name']) ?></td>
                                            <td><?= htmlspecialchars($product['venderName']) ?></td>
                                            <td><?= htmlspecialchars($product['product_price']) ?></td>
                                            <td><?= htmlspecialchars($product['sales_price']) ?></td>
                                            <td width="100">
                                                <center>
                                                    <a href="officeadmin-edit-rmsp.php?product_name=<?= urlencode($product['product_name']) ?>&venderName=<?= urlencode($product['venderName']) ?>" class="btn btn-secondary" title="Edit">
                                                        Edit
                                                    </a>
                                                </center>
                                            </td>

                                        </tr>
                                    <?php endforeach; ?>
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


    <script>
        function filterTable() {
            var productFilter = document.getElementById('productFilter').value.toUpperCase();
            var vendorFilter = document.getElementById('vendorFilter').value.toUpperCase();

            var table = document.getElementById('productTable');
            var tr = table.getElementsByTagName('tr');

            for (var i = 1; i < tr.length; i++) {
                var tdProduct = tr[i].getElementsByTagName('td')[1];
                var tdVendor = tr[i].getElementsByTagName('td')[2];

                if (tdProduct && tdVendor) {
                    var productText = tdProduct.textContent || tdProduct.innerText;
                    var vendorText = tdVendor.textContent || tdVendor.innerText;

                    var matchProduct = productText.toUpperCase().indexOf(productFilter) > -1 || productFilter === '';
                    var matchVendor = vendorText.toUpperCase().indexOf(vendorFilter) > -1 || vendorFilter === '';

                    if (matchProduct && matchVendor) {
                        tr[i].style.display = '';
                    } else {
                        tr[i].style.display = 'none';
                    }
                }
            }
        }
    </script>


</body>

</html>