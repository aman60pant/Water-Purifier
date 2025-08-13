<?php
if (isset($_GET['a']) && $_GET['a'] == 1) {
    echo "<script>alert('Product added successfully!');</script>";
}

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

// ✅ Fetch all vendors from `buyrawmaterialproduct`
$vendorsQuery = "SELECT DISTINCT vendorId, venderName FROM buyrawmaterialproduct ORDER BY venderName ASC";
$vendorsResult = mysqli_query($con, $vendorsQuery);

// ✅ Initialize values
$totalBalance = '';
$vendorName = '';
$vendorId = '';
$paymentAmount = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $vendorCombined = $_POST['vendorName'] ?? ''; // Format: vendorId|vendorName
    $modeOfPayment = $_POST['modeOfPayment'] ?? '';
    $paymentAmount = $_POST['paymentAmount'] ?? '';

    if (!empty($vendorCombined)) {
        list($vendorId, $vendorName) = explode('|', $vendorCombined);

        // ✅ Get total purchase for the vendor
        $purchaseQuery = "SELECT SUM(total_price) AS totalPurchase FROM buyrawmaterialproduct 
                          WHERE venderName = '$vendorName' AND vendorId = '$vendorId'";
        $purchaseResult = mysqli_query($con, $purchaseQuery);
        $purchaseData = mysqli_fetch_assoc($purchaseResult);
        $totalPurchase = floatval($purchaseData['totalPurchase'] ?? 0);

        // ✅ Get total payments made to vendor
        $paymentQuery = "SELECT SUM(paymentAmount) AS totalPayment FROM account_vender_payment 
                         WHERE vendorName = '$vendorName' AND vendorId = '$vendorId'";
        $paymentResult = mysqli_query($con, $paymentQuery);
        $paymentData = mysqli_fetch_assoc($paymentResult);
        $totalPaid = floatval($paymentData['totalPayment'] ?? 0);

        // ✅ Calculate balance
        $totalBalance = number_format($totalPurchase - $totalPaid, 2);

        // ✅ If new payment is submitted
        if (!empty($paymentAmount)) {
            $insertQuery = "INSERT INTO account_vender_payment (vendorId, vendorName, paymentAmount, modeOfPayment) 
                            VALUES ('$vendorId', '$vendorName', '$paymentAmount', '$modeOfPayment')";
            mysqli_query($con, $insertQuery);

            $currentDate = date('Y-m-d H:i:s');
            $accountantPaymentQuery = "INSERT INTO accountant_payments (name, payment_amount, payment_date, vendor_or_miniadmin, mode_of_payment) 
                                       VALUES ('$vendorName', '$paymentAmount', '$currentDate', 'Vendor', '$modeOfPayment')";
            mysqli_query($con, $accountantPaymentQuery);

            echo "<script>alert('Payment recorded successfully!'); window.location.href='account_vender_payment.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Please select a vendor.');</script>";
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


        /* Form container with a max-width */
        .form-container {
            max-width: 600px;
            /* Set a maximum width for the form */
            margin: 0 auto;
            /* Center the form on the page */
            padding: 20px;
            /* Add padding for spacing */
            background: linear-gradient(145deg, #ffffff, #f0f8ff);
            /* Light background color */
            border-radius: 8px;
            /* Rounded corners */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            /* Add subtle shadow for depth */
        }

        /* Style form groups */
        .form-group {
            margin-bottom: 20px;
            /* Add spacing between form fields */
        }

        /* Form labels */
        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
            /* Space between label and input */
            color: #333;
            /* Dark color for labels */
        }

        /* Style input fields */
        .form-control {
            width: 100%;
            /* Ensure inputs take the full width of their parent */
            padding: 5px;
            /* Add padding for better readability */
            border: 1px solid #ccc;
            /* Light border */
            border-radius: 8px;
            /* Round the edges of the input fields */
            box-sizing: border-box;
            /* Ensure padding doesn't overflow the width */
            font-size: 14px;
            /* Adjust font size */
        }

        /* Button Styling */
        .btn-primary {
            width: 100%;
            /* Button should take full width */
            padding: 12px;
            font-size: 16px;
            background-color: #007bff;
            /* Blue background */
            border: none;
            border-radius: 8px;
            color: white;
            cursor: pointer;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            /* Darker shade on hover */
        }

        /* Style for the product dropdown */
        #productList select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* Adjustments for Total Price and Balance Inputs */
        #totalPrice,
        #totalBalance {
            background-color: #e9ecef;
            /* Light gray background to indicate readonly */
            cursor: not-allowed;
            /* Indicate the field is not editable */
        }

        /* Ensuring everything looks aligned and clean */
        .form-container button {
            margin-top: 10px;
            /* Ensure there's space between the button and the inputs */
        }
    </style>


</head>

<body>
    <?php include("./include/header_manager.php") ?>


    <!--====== HEADER PART START ======-->

    <section id="page-banner" class=" pb-5 " style="background-color:black; padding-top: 150px;">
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
                    <?php include("include/account_sidebar.php") ?>
                </div>

                <!-- Main Content -->

                <div class="col-lg-9 col-md-8 p-4">
                    <form action="" method="POST" class="form-container">

                        <div class="row">
                            <div class="form-group col-6">
                                <label for="vendorName">Select Vendor</label>
                                <select name="vendorName" id="vendorName" class="form-control" onchange="this.form.submit()">
                                    <option value="">Select Vendor</option>
                                    <?php
                                    mysqli_data_seek($vendorsResult, 0); // reset result pointer
                                    while ($vendor = mysqli_fetch_assoc($vendorsResult)) {
                                        $value = $vendor['vendorId'] . '|' . $vendor['venderName'];
                                        $selected = ($vendor['vendorId'] . '|' . $vendor['venderName'] == ($_POST['vendorName'] ?? '')) ? 'selected' : '';
                                    ?>
                                        <option value="<?= htmlspecialchars($value) ?>" <?= $selected ?>>
                                            <?= htmlspecialchars($vendor['venderName']) ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group col-6">
                                <label for="totalBalance">Total Balance</label>
                                <input type="text" id="totalBalance" name="totalBalance" class="form-control" value="<?= $totalBalance ?>" readonly>
                            </div>

                        </div>


                        <div class="row">

                            <div class="form-group col-6">
                                <label for="paymentAmount">Payment</label>
                                <input type="text" id="paymentAmount" name="paymentAmount" class="form-control">
                            </div>

                            <!-- Mode of Payment Dropdown -->
                            <div class="form-group col-6">
                                <label for="modeOfPayment">Mode of Payment</label>
                                <select name="modeOfPayment" id="modeOfPayment" class="form-control" required>
                                    <option value="">Select Payment Mode</option>
                                    <option value="Cash">Cash</option>
                                    <option value="UPI">UPI</option>
                                    <option value="Bank Transfer">Net Banking</option>
                                    <option value="Cheque">Debit</option>
                                    <option value="Credit">Credit</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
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
        function fetchTotalBalance() {
            var vendorName = document.getElementById('vendorName').value;

            if (vendorName) {
                $.ajax({
                    url: 'fetch_total_balance.php',
                    type: 'GET',
                    data: {
                        vendorName: vendorName
                    },
                    success: function(response) {
                        var totalBalance = parseFloat(response);
                        document.getElementById('totalBalance').value = totalBalance.toFixed(2);
                    }
                });
            } else {
                document.getElementById('totalBalance').value = '';
            }
        }
    </script>



</body>

</html>