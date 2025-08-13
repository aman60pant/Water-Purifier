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
if (!isset($_GET['miniadminName'])) {
    die("Both Vendor Name and ID are required.");
}
$miniadmin_name = mysqli_real_escape_string($con, $_GET['miniadminName']);

// First part: miniadmin_tb data
$query = "
    SELECT 
        DATE_FORMAT(miniadmin_tb.current_date, '%D %M %Y') AS month,
        miniadmin_tb.current_date AS sort_date,
        '-' AS remark,
        salary,
        (
            SELECT COUNT(*) 
            FROM add_customer 
            WHERE salesmanagerName = miniadmin_tb.name 
              AND MONTH(add_customer.current_Date) = MONTH(miniadmin_tb.current_date)
              AND YEAR(add_customer.current_Date) = YEAR(miniadmin_tb.current_date)
        ) * commission AS commission,
        salary + (
            SELECT COUNT(*) 
            FROM add_customer 
            WHERE salesmanagerName = miniadmin_tb.name 
              AND MONTH(add_customer.current_Date) = MONTH(miniadmin_tb.current_date)
              AND YEAR(add_customer.current_Date) = YEAR(miniadmin_tb.current_date)
        ) * commission AS total_salary,
        '-' AS payment,
        NULL AS Balance_left,
        'miniadmin' AS source
    FROM miniadmin_tb
    WHERE name = '$miniadmin_name'
     AND salary != ''

    UNION ALL

    SELECT 
        DATE_FORMAT(salary_payment.CURRENT_DATE, '%D %M %Y') AS month,
        salary_payment.CURRENT_DATE AS sort_date,
        'Payment' AS remark,
        NULL AS salary,
        NULL AS commission,
        NULL AS total_salary,
        Payment AS payment,
        Balance_left,
        'payment' AS source
    FROM salary_payment
    WHERE miniadmin_name = '$miniadmin_name'

    ORDER BY sort_date ASC, FIELD(source, 'miniadmin', 'payment')
";
$result = mysqli_query($con, $query);
if (!$result) {
    die("Query failed: " . mysqli_error($con));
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
                padding: 5px;
            }
        }

        /* Custom red background for payment rows */
        .table-danger {
            background-color: #f8d7da !important;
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
    <section id="dashboard-part" class="py-5" style="background: #f0f8ff;">
    
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">

                <!-- Sidebar Menu -->
                <div class="col-lg-3 col-md-4 p-4 sidebar-custom">
                    <?php include("include/account_sidebar.php"); ?>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9 col-md-8 p-4">
                    <h3 class="mb-4"> Mini-Admin: <?= htmlspecialchars($miniadmin_name); ?></h3>
                    <div class="d-flex justify-content-end mb-3">
    <select id="monthFilter" class="form-select w-auto me-2" onchange="filterByMonth()">
        <option value="">All Months</option>
        <option value="January">January</option>
        <option value="February">February</option>
        <option value="March">March</option>
        <option value="April">April</option>
        <option value="May">May</option>
        <option value="June">June</option>
        <option value="July">July</option>
        <option value="August">August</option>
        <option value="September">September</option>
        <option value="October">October</option>
        <option value="November">November</option>
        <option value="December">December</option>
    </select>
    <!-- <button class="btn btn-secondary" onclick="clearMonthFilter()">Reset</button> -->
</div>

                    <!-- Responsive Table Wrapper -->
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Month</th>
                                    <th>Remark</th>
                                    <th>Salary (रु.)</th>
                                    <th>Commission (रु.)</th>
                                    <th>Total Salary (रु.)</th>
                                    <th>Payment (रु.)</th>
                                    <th>Balance (रु.)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $balance = 0;

                                while ($row = mysqli_fetch_assoc($result)) {
                                    $month = $row['month'];
                                    $remark = $row['remark'];
                                    $source = $row['source'];

                                    // Raw numeric values for calculations
                                    $raw_salary = (float)$row['salary'];
                                    $raw_commission = (float)$row['commission'];
                                    $raw_total_salary = (float)$row['total_salary'];
                                    $raw_payment = (float)$row['payment'];

                                    // Display formatted values or fallback to '-'
                                    $salary = is_numeric($row['salary']) ? number_format($raw_salary, 2) : '-';
                                    $commission = is_numeric($row['commission']) ? number_format($raw_commission, 2) : '-';
                                    $total_salary = is_numeric($row['total_salary']) ? number_format($raw_total_salary, 2) : '-';
                                    $payment = is_numeric($row['payment']) ? number_format($raw_payment, 2) : '-';

                                    // Balance logic
                                    if ($source === 'miniadmin') {
                                        $balance += $raw_total_salary;
                                        $balance_display = number_format($balance, 2);
                                    } else { // payment
                                        $balance -= $raw_payment;
                                        $balance_display = number_format($balance, 2);

                                        // Reset values not relevant to 'payment' rows
                                        $salary = $commission = $total_salary = '-';
                                    }

                                    // Set row class
                                    $row_class = ($source === 'payment') ? 'table-danger' : '';

                                    // Output table row
                                    $month_for_attr = date("F", strtotime($row['sort_date'])); // Extracts "January", "February", etc.
                                    echo "<tr class='{$row_class}' data-month='{$month_for_attr}'>";
                                    
                                    echo "<td>{$month}</td>";
                                    echo "<td>{$remark}</td>";
                                    echo "<td>{$salary}</td>";
                                    echo "<td>{$commission}</td>";
                                    echo "<td>{$total_salary}</td>";
                                    echo "<td>{$payment}</td>";
                                    echo "<td>{$balance_display}</td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <a href="salary_miniadmin_2.php" class="btn btn-primary mt-4">Back to Vendor</a>
                </div>
            </div>
        </div>
    </section>

    <!--====== Manager Login Section ENDS ======-->
    <?php include("./include/footer.php") ?>

    <!--====== BACK TO TOP PART START ======-->
    <a href="#" class="back-to-top">
        <img src="images/back-to-top.png" alt="Icon">
    </a>
    <!--====== BACK TO TOP PART ENDS ======-->

    <!-- WhatsApp Button -->
    <a href="https://wa.me/9860075190" class="float" style="position: fixed; width: 50px; height: 50px; bottom: 20px; left: 25px; color: #FFF; border-radius: 50px; text-align: center; box-shadow: 2px 2px 3px #999;" target="_blank">
        <img src="images/whatsapp.png" alt="" height="50px" width="50px">
    </a>

    <!-- jQuery and other JS scripts -->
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
</body>
<script>
function filterByMonth() {
    const selectedMonth = document.getElementById("monthFilter").value;
    const rows = document.querySelectorAll("table tbody tr");

    rows.forEach(row => {
        const rowMonth = row.getAttribute("data-month");
        if (!selectedMonth || rowMonth === selectedMonth) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
}

function clearMonthFilter() {
    document.getElementById("monthFilter").value = "";
    filterByMonth();
}
</script>

</html>
