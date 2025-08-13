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

                 <div class="col-lg-9 col-md-8 p-4">
                <div id="viewAccountList" class="mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="search-bar-container">
                            <input type="text" id="vendorSearch" class="search-bar" placeholder="Search by Miniadmin Name">
                        </div>
                        <h5 class="text-primary">View All Accounts</h5>
                    </div>

                    <div class="table-responsive">
                    <?php
                    // Get all miniadmins
                    $query = "
                        SELECT DISTINCT m.name,
                               COALESCE((
                                   SELECT s.Balance_left
                                   FROM salary_payment s
                                   WHERE s.miniadmin_name = m.name
                                   ORDER BY s.Total_balance DESC, s.modeOfPayment DESC, s.Payment DESC, s.Balance_left DESC
                                   LIMIT 1
                               ), (
                                   SELECT SUM(salary) 
                                   FROM miniadmin_tb 
                                   WHERE name = m.name
                               )) AS total_salary
                        FROM miniadmin_tb m
                        ORDER BY m.name ASC
                    ";

                    $rs_result = mysqli_query($con, $query);
                    ?>

                    <table class="table table-bordered table-hover" id="vendorTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Miniadmin Name</th>
                                <th>Total Salary (रु.)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            while ($row = mysqli_fetch_array($rs_result)) {
                                $miniadminName = $row['name'];
                                $totalSalary = $row['total_salary'];
                            ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= htmlspecialchars($miniadminName); ?></td>
                                    <td>रु.<?= number_format($totalSalary, 2); ?></td>

                                    <td>
                                        <a href="salary_details.php?miniadminName=<?= urlencode($miniadminName); ?>" class="btn btn-info btn-sm">View Details</a>
                                    </td>
                                </tr>
                            <?php } ?>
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
      document.getElementById('vendorSearch').addEventListener('input', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#vendorTable tbody tr');

    rows.forEach(row => {
        let miniadminName = row.cells[1].textContent.toLowerCase();
        row.style.display = miniadminName.includes(filter) ? '' : 'none';
    });
});

    </script>


</body>

</html><?php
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

                 <div class="col-lg-9 col-md-8 p-4">
                <div id="viewAccountList" class="mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="search-bar-container">
                            <input type="text" id="vendorSearch" class="search-bar" placeholder="Search by Miniadmin Name">
                        </div>
                        <h5 class="text-primary">View All Accounts</h5>
                    </div>

                    <div class="table-responsive">
                    <?php
                    // Get all miniadmins
                    $query = "
                        SELECT DISTINCT m.name,
                               COALESCE((
                                   SELECT s.Balance_left
                                   FROM salary_payment s
                                   WHERE s.miniadmin_name = m.name
                                   ORDER BY s.Total_balance DESC, s.modeOfPayment DESC, s.Payment DESC, s.Balance_left DESC
                                   LIMIT 1
                               ), (
                                   SELECT SUM(salary) 
                                   FROM miniadmin_tb 
                                   WHERE name = m.name
                               )) AS total_salary
                        FROM miniadmin_tb m
                        ORDER BY m.name ASC
                    ";

                    $rs_result = mysqli_query($con, $query);
                    ?>

                    <table class="table table-bordered table-hover" id="vendorTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Miniadmin Name</th>
                                <th>Total Salary (रु.)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            while ($row = mysqli_fetch_array($rs_result)) {
                                $miniadminName = $row['name'];
                                $totalSalary = $row['total_salary'];


                                
                            ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= htmlspecialchars($miniadminName); ?></td>
                                    <td>रु.<?= number_format($totalSalary, 2); ?></td>

                                    <td>
                                        <a href="salary_details.php?miniadminName=<?= urlencode($miniadminName); ?>" class="btn btn-info btn-sm">View Details</a>
                                    </td>
                                </tr>
                            <?php } ?>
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
      document.getElementById('vendorSearch').addEventListener('input', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#vendorTable tbody tr');

    rows.forEach(row => {
        let miniadminName = row.cells[1].textContent.toLowerCase();
        row.style.display = miniadminName.includes(filter) ? '' : 'none';
    });
});

    </script>


</body>

</html>