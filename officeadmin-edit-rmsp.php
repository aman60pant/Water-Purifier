<?php
if (isset($_GET['a']) && $_GET['a'] == 1) {
    echo "<script>alert('Product added successfully!');</script>";
}
?>


<?php
include('admin/config/connection.php');

session_start();
ob_start();
$product_from_url = isset($_GET['product_name']) ? $_GET['product_name'] : '';


$venderName = isset($_GET['venderName']) ? $_GET['venderName'] : '';
$original_price = '';

if (!empty($product_from_url) && !empty($venderName)) {
    $stmt = $con->prepare("SELECT product_price FROM buyrawmaterialproduct WHERE product_name = ? AND venderName = ? LIMIT 1");
    $stmt->bind_param("ss", $product_from_url, $venderName);
    $stmt->execute();
    $stmt->bind_result($product_price);
    if ($stmt->fetch()) {
        $original_price = $product_price;
    }
    $stmt->close();
}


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
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_name'], $_POST['sales_price'], $_POST['vender_name'])) {
    $product_name = $_POST['product_name'];
    $venderName = $_POST['vender_name']; // fetch vendor name from POST
    $sales_price = $_POST['sales_price'];

    $stmt = $con->prepare("UPDATE buyrawmaterialproduct SET sales_price = ? WHERE product_name = ? AND venderName = ?");
    $stmt->bind_param("dss", $sales_price, $product_name, $venderName);
    
    if ($stmt->execute()) {
        echo "<script>alert('Sales Price updated successfully!');</script>";
    } else {
        echo "<script>alert('Error updating Sales Price.');</script>";
    }
    $stmt->close();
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

        .custom-form-container {
            background: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease-in-out;
        }

        .custom-form-container:hover {
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .custom-form-container label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .custom-form-container select,
        .custom-form-container input {
            border-radius: 10px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .custom-form-container select:focus,
        .custom-form-container input:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.15rem rgba(0, 123, 255, 0.25);
        }

        .custom-form-container .btn-primary {
            background: linear-gradient(to right, #4e54c8, #8f94fb);
            border: none;
            padding: 10px 25px;
            font-weight: bold;
            transition: all 0.3s ease-in-out;
            border-radius: 8px;
        }

        .custom-form-container .btn-primary:hover {
            background: linear-gradient(to right, #8f94fb, #4e54c8);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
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
                    <div class="custom-form-container">
                        <h4 class="mb-4 text-primary fw-bold">Update Raw Material Sales Price</h4>
                        <form method="POST" action="#">
                            <div class="form-group mb-3">
                                <label for="product-name">Product Name</label>
                                <input type="text" id="product-name" name="product_name" class="form-control" value="<?= htmlspecialchars($product_from_url) ?>" readonly>
                            </div>

                            <input type="hidden" name="vender_name" value="<?= htmlspecialchars($venderName) ?>">

                            <div class="form-group mb-3">
                                <label for="original-price">Original Price</label>
                                <input type="text" id="original-price" name="original_price" class="form-control" value="<?= htmlspecialchars($original_price) ?>" readonly>

                            </div>

                            <div class="form-group mb-4">
                                <label for="sales-price">Sales Price</label>
                                <input type="text" id="sales-price" name="sales_price" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Update Price</button>
                        </form>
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
        $('#product-vendor').change(function() {
            var selected = $(this).val();
            if (selected) {
                $.ajax({
                    url: 'fetch_price.php',
                    method: 'POST',
                    data: {
                        product_vendor: selected
                    },
                    success: function(response) {
                        $('#original-price').val(response);
                    }
                });
            }
        });
    </script>



</body>

</html>