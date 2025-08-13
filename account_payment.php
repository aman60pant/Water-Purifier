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



// Query to fetch product id and product names
$query = "SELECT id, product_name FROM productrawmaterial";
$result = mysqli_query($con, $query);
$product_options = [];
while ($row = mysqli_fetch_assoc($result)) {
    $product_options[] = $row;
}

// Initialize variables for product details
$product_id = $product_name = $venderName = $quantity = $product_price = $total_price = '';

// Check if a product_id is set (e.g., from a GET request)
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // Fetch the product_name from the selected product_id (from productrawmaterial)
    $query_product = "SELECT product_name FROM productrawmaterial WHERE id = '$product_id' LIMIT 1";
    $result_product = mysqli_query($con, $query_product);
    if (mysqli_num_rows($result_product) > 0) {
        $product_data = mysqli_fetch_assoc($result_product);
        $product_name = $product_data['product_name'];
    }

    // Now fetch details from the `buyrawmaterialproduct` table using the matched product_name
    $query_buy_product = "SELECT * FROM buyrawmaterialproduct WHERE product_name = '$product_name' LIMIT 1";
    $result_buy_product = mysqli_query($con, $query_buy_product);
    if (mysqli_num_rows($result_buy_product) > 0) {
        $buy_product_data = mysqli_fetch_assoc($result_buy_product);
        $venderName = $buy_product_data['venderName'];
        $quantity = $buy_product_data['quantity'];
        $product_price = $buy_product_data['product_price'];
        $total_price = $buy_product_data['total_price'];
    }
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
        /* Style for the Quantity input field */
        .quantity-input {
            background-color: #f1f3f5;
            border: 1px solid #ced4da;
            padding: 12px;
            font-size: 16px;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .quantity-input:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
            outline: none;
        }

        /* Style for input fields */
        .form-control {
            border-radius: 0.5rem;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ced4da;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
            outline: none;
        }

        /* Style for the Payment Method dropdown */
        #paymentMethod {
            background-color: #f1f3f5;
            border-radius: 0.5rem;
            border: 1px solid #ced4da;
            padding: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        #paymentMethod:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
            outline: none;
        }

        /* Style for submit button */
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            color: white;
            padding: 12px 25px;
            border-radius: 0.5rem;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
            cursor: pointer;
        }

        /* Input group for price and total price */
        .input-group-text {
            background-color: #e9ecef;
            font-size: 16px;
            font-weight: bold;
        }

        .input-group {
            border-radius: 0.5rem;
            overflow: hidden;
        }

        /* Styling for the form */
        form {
            background-color: #ffffff;
            border-radius: 1rem;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        h5 {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .mb-3 {
            margin-bottom: 1.5rem;
        }

        /* Custom Sidebar Style */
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

</head>

<body>

<?php include("./include/header_manager.php") ?>


    <!--====== PAGE BANNER PART ENDS ======-->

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


    <!-- Manager Dashboard Section -->
    <section id="dashboard-part" class="py-5" style="background: #f0f8ff;">
     
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">
                <!-- Sidebar Menu -->
                <div class="col-lg-3 col-md-4 p-4 sidebar-custom">
                    <?php include("include/account_sidebar.php") ?>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9 col-md-8 p-4">
                    <div class="mt-4">
                        <h5 class="mb-3 text-primary">Product Payment</h5>
                        <form method="post" action="" enctype="multipart/form-data">
                            <!-- Product ID Dropdown -->
                            <div class="mb-3">
                                <label for="productId" class="form-label fw-semibold">Select Product ID</label>
                                <select class="form-control" id="productId" name="product_id" required onchange="fetchProductDetails()">
                                    <option value="">Select Product ID</option>
                                    <?php foreach ($product_options as $product): ?>
                                        <option value="<?= $product['id'] ?>" <?= $product['id'] == $product_id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($product['id']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Product Name (Will auto-fill based on selected Product ID) -->
                            <div class="mb-3">
                                <label for="productName" class="form-label fw-semibold">Product Name</label>
                                <input type="text" class="form-control" id="productName" name="product_name" value="<?= htmlspecialchars($product_name) ?>" readonly>
                            </div>

                            <!-- Vendor Name -->
                            <div class="mb-3">
                                <label for="venderName" class="form-label fw-semibold">Vendor Name</label>
                                <input type="text" class="form-control" id="venderName" name="venderName" value="<?= htmlspecialchars($venderName) ?>" readonly>
                            </div>

                            <!-- Quantity -->
                            <div class="mb-3">
                                <label for="Quantity" class="form-label fw-semibold">Quantity</label>
                                <input type="text" class="form-control" id="Quantity" name="quantity" value="<?= htmlspecialchars($quantity) ?>" required>
                            </div>

                            <!-- Product Price -->
                            <div class="mb-3">
                                <label for="productPrice" class="form-label fw-semibold">Product Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">रु.</span>
                                    <input type="text" class="form-control" id="productPrice" name="product_price" value="<?= htmlspecialchars($product_price) ?>" readonly>
                                </div>
                            </div>

                            <!-- Total Price -->
                            <div class="mb-3">
                                <label for="totalPrice" class="form-label fw-semibold">Total Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">रु.</span>
                                    <input type="text" class="form-control" id="totalPrice" name="total_price" value="<?= htmlspecialchars($total_price) ?>" readonly>
                                </div>
                            </div>

                            <!-- Paid Amount -->
                            <div class="mb-3">
                                <label for="paidAmount" class="form-label fw-semibold">Paid Amount</label>
                                <input type="text" class="form-control" id="paidAmount" name="paid_amount" placeholder="Enter Paid Amount" required>
                            </div>

                            <!-- Payment Method -->
                            <div class="mb-3">
                                <label for="paymentMethod" class="form-label fw-semibold">Payment Method</label>
                                <select class="form-control" id="paymentMethod" name="payment_method" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="Credit Card">Credit Card</option>
                                    <option value="Debit Card">Debit Card</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                </select>
                            </div>

                            <button type="submit" name="submit" class="btn btn-primary m-3">Add Product</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--====== FOOTER PART START ======-->
    <?php include("./include/footer.php") ?>
    <!--====== FOOTER PART ENDS ======-->

    <!-- BACK TO TOP PART -->
    <a href="#" class="back-to-top">
        <img src="images/back-to-top.png" alt="Icon">
    </a>
    <!-- BACK TO TOP PART ENDS -->

    <a href="https://wa.me/9860075190" class="float" style="position: fixed; width: 50px; height: 50px; bottom: 20px; left: 25px; color: #FFF; border-radius: 50px; text-align: center; box-shadow: 2px 2px 3px #999;" target="_blank">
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
        function fetchProductDetails() {
            var productId = document.getElementById('productId').value; // Use correct id here
            if (productId) {
                window.location.href = '?product_id=' + productId; // Pass product_id as the query parameter
            }
        }
    </script>
</body>

</html>