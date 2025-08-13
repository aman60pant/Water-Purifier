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

        /* Styling the search bar container */
        .search-bar-container {
            display: inline-block;
            width: auto;
            position: relative;
            margin-right: 10px;
            /* Add space between search bar and heading */
        }

        /* Search bar input field */
        .search-bar {
            width: 250px;
            /* Adjust width as needed */
            padding: 10px 15px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 25px;
            outline: none;
            transition: all 0.3s ease;
        }

        /* Hover effect on search bar */
        .search-bar:hover {
            border-color: #007bff;
        }

        /* Focus effect on search bar */
        .search-bar:focus {
            border-color: #0056b3;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        /* Adding space between the heading and search bar */
        .d-flex {
            display: flex;
            justify-content: space-between;
            /* Space between search bar and heading */
            align-items: center;
            width: 100%;
        }

        /* Making sure the "View All Accounts" heading aligns nicely */
        h5.text-primary {
            margin-bottom: 0;
            /* Remove bottom margin if there's any extra space */
            font-weight: bold;
        }

        /* Custom table styling */
        /* Custom table styling */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px 20px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: #fff;
            font-size: 18px;
        }

        td {
            background-color: #f9f9f9;
            font-size: 16px;
            color: #333;
        }

        /* Adding unique color to rows where vendor_or_miniadmin is 'vendor' */
        .vendor-row {
            background-color: #ffcccc;
            /* Light red for vendor rows */
        }

        .vendor-row td {
            color: #d9534f;
            font-weight: bold;
        }

        /* Adding unique color to rows where vendor_or_miniadmin is 'miniadmin' */
        .miniadmin-row {
            background-color: #d4edda;
            /* Light green for miniadmin rows */
        }

        .miniadmin-row td {
            color: #155724;
            font-weight: bold;
        }

        /* Hover effect for rows */
        tr:hover {
            background-color: #f1f1f1;
            transform: scale(1.02);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Alternating row colors */
        tr:nth-child(even) td {
            background-color: rgba(71, 85, 31, 0.36);
        }

        tr:nth-child(odd) td {
            background-color: rgba(247, 147, 147, 0.58);
        }

        /* Styling S.No column */
        td:first-child {
            font-weight: bold;
            color: rgb(0, 71, 146);
        }
        .d-flex {
    display: flex;
    flex-wrap: wrap; /* Allow items to wrap on smaller screens */
    gap: 10px; /* Adds consistent spacing between filters */
    align-items: center;
    justify-content: flex-start;
}

.search-bar-container {
    flex: 1 1 auto; /* Allow flexible resizing */
    min-width: 160px; /* Minimum width for each input/select */
}

.search-bar {
    width: 100%; /* Make input/select full width of container */
    padding: 8px 12px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 25px;
    box-sizing: border-box;
}

    </style>


</head>

<body>
    <?php include("./include/header_manager.php") ?>


    <!--====== HEADER PART START ======-->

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
                    <h4 class="text-center mb-4 text-primary">Payment Records</h4>
                    <?php
                    // Fetch unique Mode of Payment options
                    $modeQuery = "SELECT DISTINCT mode_of_payment FROM accountant_payments";
                    $modeResult = mysqli_query($con, $modeQuery);

                    // Fetch unique Vendor/Salary (vendor_or_miniadmin) options
                    $vendorQuery = "SELECT DISTINCT vendor_or_miniadmin FROM accountant_payments";
                    $vendorResult = mysqli_query($con, $vendorQuery);
                    ?>
                    <div class="d-flex mb-3">
                        <!-- Date From Input -->
                        <div class="search-bar-container">
                            <input type="date" class="search-bar" id="fromDate" placeholder="From Date">
                        </div>

                        <!-- Date To Input -->
                        <div class="search-bar-container">
                            <input type="date" class="search-bar" id="toDate" placeholder="To Date">
                        </div>

                        <!-- Dropdown for Mode of Payment -->
                        <div class="search-bar-container">
                            <select class="search-bar" id="modeFilter">
                                <option value="">All Payment</option>
                                <?php while ($row = mysqli_fetch_assoc($modeResult)) { ?>
                                    <option value="<?= htmlspecialchars($row['mode_of_payment']) ?>">
                                        <?= htmlspecialchars($row['mode_of_payment']) ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- Dropdown for Vendor/Salary -->
                        <div class="search-bar-container">
                            <select class="search-bar" id="vendorFilter">
                                <option value="">All </option>
                                <?php while ($row = mysqli_fetch_assoc($vendorResult)) { ?>
                                    <option value="<?= htmlspecialchars($row['vendor_or_miniadmin']) ?>">
                                        <?= htmlspecialchars($row['vendor_or_miniadmin']) ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>


                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Name</th>
                                <th>Payment Amount</th>
                                <th>Payment Date</th>
                                <th>Vendor/Salary</th>
                                <th>Mode of Payment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Fetch data from the accountant_payment table
                            $query = "SELECT * FROM accountant_payments ORDER BY payment_date DESC";
                            $result = mysqli_query($con, $query);

                            $counter = 1; // S.No counter

                            while ($row = mysqli_fetch_assoc($result)) {
                                // Set the row class based on vendor_or_miniadmin value
                                $rowClass = '';
                                if ($row['vendor_or_miniadmin'] == 'vendor') {
                                    $rowClass = 'vendor-row';
                                } elseif ($row['vendor_or_miniadmin'] == 'miniadmin') {
                                    $rowClass = 'miniadmin-row';
                                }
                            ?>
                                <tr class="<?= $rowClass ?>">
                                    <td><?= $counter++ ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['payment_amount']) ?></td>
                                    <td><?= date('d-m-Y', strtotime($row['payment_date'])) ?></td>
                                    <td><?= htmlspecialchars($row['vendor_or_miniadmin']) ?></td>
                                    <td><?= htmlspecialchars($row['mode_of_payment']) ?></td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>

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

</body>
<script src="js/vendor/jquery-1.12.4.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const modeFilter = document.getElementById("modeFilter");
        const vendorFilter = document.getElementById("vendorFilter");
        const fromDateInput = document.getElementById("fromDate");
        const toDateInput = document.getElementById("toDate");
        const tableRows = document.querySelectorAll("table tbody tr");

        function filterTable() {
            const selectedMode = modeFilter.value.toLowerCase();
            const selectedVendor = vendorFilter.value.toLowerCase();
            const fromDate = new Date(fromDateInput.value);
            const toDate = new Date(toDateInput.value);

            tableRows.forEach(row => {
                const mode = row.cells[5].textContent.trim().toLowerCase();
                const vendor = row.cells[4].textContent.trim().toLowerCase();
                const paymentDate = new Date(row.cells[3].textContent.trim().split("-").reverse().join("-")); // Convert dd-mm-yyyy to yyyy-mm-dd

                const modeMatches = !selectedMode || mode === selectedMode;
                const vendorMatches = !selectedVendor || vendor === selectedVendor;

                let dateMatches = true;
                if (fromDateInput.value) {
                    dateMatches = paymentDate >= fromDate;
                }
                if (toDateInput.value) {
                    dateMatches = dateMatches && paymentDate <= toDate;
                }

                row.style.display = modeMatches && vendorMatches && dateMatches ? "" : "none";
            });
        }

        modeFilter.addEventListener("change", filterTable);
        vendorFilter.addEventListener("change", filterTable);
        fromDateInput.addEventListener("change", filterTable);
        toDateInput.addEventListener("change", filterTable);
    });
</script>


</html>