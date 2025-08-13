<?php
session_start();
ob_start();
include('admin/config/connection.php');

// Alert for product added
if (isset($_GET['a']) && $_GET['a'] == 1) {
    echo "<script>alert('Product added successfully!');</script>";
}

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

// Check URL parameters
if (!isset($_GET['id']) || !isset($_GET['venderName'])) {
    die("Both Vendor Name and ID are required.");
}

// Get and sanitize input
$vendor_name = mysqli_real_escape_string($con, $_GET['venderName']);
$vendor_id = mysqli_real_escape_string($con, $_GET['id']);

// Unified query for product and payment entries
$query = "
    SELECT 
        brp.currentdate AS entry_date,
        brp.product_name,
        brp.quantity,
        brp.product_price,
        brp.total_price,
        NULL AS paymentAmount,
        brp.vendorId,
        1 AS type_order
    FROM 
        buyrawmaterialproduct brp
    WHERE 
        brp.venderName = '$vendor_name' AND brp.vendorId = '$vendor_id'

    UNION ALL

    SELECT 
        avp.currentdateaccount AS entry_date,
        NULL AS product_name,
        NULL AS quantity,
        NULL AS product_price,
        NULL AS total_price,
        avp.paymentAmount,
        avp.vendorId,
        2 AS type_order
    FROM 
        account_vender_payment avp
    WHERE 
        avp.vendorName = '$vendor_name' AND avp.vendorId = '$vendor_id'

    ORDER BY 
        STR_TO_DATE(entry_date, '%d/%m/%Y') ASC, type_order ASC
";

$result = mysqli_query($con, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("No data found for this vendor.");
}

// Initialize balance
$balance = 0;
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
                <div class="d-flex flex-wrap justify-content-end align-items-center mb-3">
    <!-- Date Range Inputs -->
    <div class="me-2 mb-2">
        <label for="fromDate" class="form-label mb-0">From:</label>
        <input type="date" id="fromDate" class="form-control form-control-sm">
    </div>
    <div class="me-2 mb-2">
        <label for="toDate" class="form-label mb-0">To:</label>
        <input type="date" id="toDate" class="form-control form-control-sm">
    </div>
    <button class="btn btn-outline-dark me-2 m-1" onclick="applyDateFilter()">Filter by Date</button>

    <!-- Type Filters -->
    <button class="btn btn-outline-primary me-2 m-1" onclick="filterTable('purchase')">Show Purchases</button>
    <button class="btn btn-outline-success me-2 m-1" onclick="filterTable('payment')">Show Payments</button>
    <button class="btn btn-outline-secondary m-1" onclick="filterTable('all')">Show All</button>
</div>


                    <!-- <h3 class="mb-4"> <?= htmlspecialchars($vendor_name); ?></h3> -->

                    <!-- Responsive Table Wrapper -->
                    <div class="table-responsive">
                    <table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>Date</th>
            <th>Remark</th>
            <th>Quantity</th>
            <th>Price (रु.)</th>
            <th>Total Price (रु.)</th>
            <th>Payment (रु.)</th>
            <th>Balance (रु.)</th>
        </tr>
    </thead>
    <tbody>
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            $date = date("d/m/Y", strtotime($row['entry_date']));
            $product_name = $row['product_name'];
            $quantity = $row['quantity'];
            $price = $row['product_price'];
            $total_price = $row['total_price'];
            $payment = $row['paymentAmount'];

            if ($payment === NULL) {
                // Product purchase
                $product_name_display = $product_name ?? 'N/A';
                $quantity_display = $quantity ?? '-';
                $price_display = is_numeric($price) ? number_format((float)$price, 2) : '-';
                $total_price_display = is_numeric($total_price) ? number_format((float)$total_price, 2) : '-';
                $payment_display = 'No Payment';
                $balance += is_numeric($total_price) ? (float)$total_price : 0;
            } else {
                // Payment entry
                $product_name_display = "Payment";
                $quantity_display = "-";
                $price_display = "-";
                $total_price_display = "-";
                $payment_display = is_numeric($payment) ? number_format((float)$payment, 2) : 'Invalid';
                $balance -= is_numeric($payment) ? (float)$payment : 0;
            }

            $row_type = ($payment === NULL) ? 'purchase' : 'payment';
            $entry_date_iso = date("Y-m-d", strtotime($row['entry_date'])); // for filtering
            echo "<tr data-type='{$row_type}' data-date='{$entry_date_iso}'>";
            
            echo "<td>{$date}</td>";
            echo "<td>{$product_name_display}</td>";
            echo "<td>{$quantity_display}</td>";
            echo "<td>{$price_display}</td>";
            echo "<td>{$total_price_display}</td>";
            echo "<td>{$payment_display}</td>";
            echo "<td>" . number_format((float)$balance, 2) . "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

                    </div>

                    <a href="account_vender.php" class="btn btn-primary mt-4">Back to Vendor</a>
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
function filterTable(type) {
    const rows = document.querySelectorAll("table tbody tr");
    rows.forEach(row => {
        if (row.getAttribute("data-type") === type) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
}
function filterTable(type) {
    const rows = document.querySelectorAll("table tbody tr");
    rows.forEach(row => {
        if (type === 'all' || row.getAttribute("data-type") === type) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
}

</script>
<script>
function filterTable(type) {
    const rows = document.querySelectorAll("table tbody tr");
    rows.forEach(row => {
        const rowType = row.getAttribute("data-type");
        row.style.display = (type === 'all' || rowType === type) ? "" : "none";
    });
}

function applyDateFilter() {
    const fromDate = document.getElementById("fromDate").value;
    const toDate = document.getElementById("toDate").value;
    const rows = document.querySelectorAll("table tbody tr");

    rows.forEach(row => {
        const rowDate = row.getAttribute("data-date");
        const showRow =
            (!fromDate || rowDate >= fromDate) &&
            (!toDate || rowDate <= toDate);

        row.style.display = showRow ? "" : "none";
    });
}
</script>



</body>

</html>