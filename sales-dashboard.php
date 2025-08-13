<?php
session_start();
ob_start();
include('admin/config/connection.php');

// Define the expected role for this dashboard
$expected_role = 'Sales';

// Check if user is logged in, has the correct role, and a valid session token
if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || !isset($_SESSION['session_token']) || $_SESSION['role'] !== $expected_role) {
    session_unset();
    session_destroy();
    header("Location: manager-portal.php?error=unauthorized_access");
    exit();
}

// Fetch session values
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

// Get current month and year
$current_month = (int)date('m');
$current_year = (int)date('Y');

// SQL to fetch sales & advance of current month
$sql = "
    SELECT
        SUM(CAST(price AS DECIMAL(10,2))) AS total_sales,
        SUM(CAST(Advance AS DECIMAL(10,2))) AS total_advance
    FROM add_customer
    WHERE salesmanagerId = ?
      AND MONTH(`current_Date`) = ?
      AND YEAR(`current_Date`) = ?
";

$stmt = $con->prepare($sql);
$stmt->bind_param("iii", $id, $current_month, $current_year);
$stmt->execute();
$stmt->bind_result($total_sales, $total_advance);
$stmt->fetch();
$stmt->close();

// Set to 0 if NULL
$total_sales = $total_sales ?: 0;
$total_advance = $total_advance ?: 0;
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Download RO Template - Kent RO Service Provider in CodingMSTR Bihar">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Sales Dashboard - BEST WATER</title>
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
            background: radial-gradient( circle, rgba(0, 123, 255, 0.15), transparent 70%);
            border-radius: 50%;
            z-index: 0;
            animation: ripple 6s infinite ease-in-out;
        }
        @keyframes ripple {
            0% { transform: scale(0.8); opacity: 0.7; }
            50% { transform: scale(1.2); opacity: 0.3; }
            100% { transform: scale(0.8); opacity: 0.7; }
        }
        #welcomeSection {
            position: relative;
            z-index: 1;
            background: linear-gradient(145deg, #ffffff, #f0f8ff);
        }
    </style>
</head>
<body>
    <!-- JavaScript for tab control -->
   <script>
(function() {
    const sessionId = '<?php echo session_id(); ?>';
    const tabKey = 'active_dashboard_tab';
    const alertShownKey = 'alert_shown_' + sessionId;

    // Check if another tab already claimed the session
    const currentActive = localStorage.getItem(tabKey);

    // If another tab has the session and it’s not this tab
    if (currentActive && currentActive !== sessionId && !sessionStorage.getItem(alertShownKey)) {
        sessionStorage.setItem(alertShownKey, 'true'); // prevent repeat alert in this tab
        alert("❌ Another dashboard tab is already active. Please use only one tab.");
        window.location.href = 'manager-portal.php?error=multiple_tabs';
        return;
    }

    // Mark this tab as the active one
    localStorage.setItem(tabKey, sessionId);

    // Listen for changes (when another tab becomes active)
    window.addEventListener('storage', (event) => {
        if (event.key === tabKey && event.newValue !== sessionId && !sessionStorage.getItem(alertShownKey)) {
            sessionStorage.setItem(alertShownKey, 'true');
            alert("❌ Another dashboard tab has taken over. This one will be closed.");
            window.location.href = 'manager-portal.php?error=multiple_tabs';
        }
    });

    // Cleanup on unload (when tab is closed or refreshed)
    window.addEventListener('beforeunload', () => {
        if (localStorage.getItem(tabKey) === sessionId) {
            localStorage.removeItem(tabKey);
        }
    });
})();
</script>


    <!--====== HEADER PART START ======-->
    <?php include("./include/header_manager.php") ?>

    <section id="page-banner" class="py-5 bg-dark text-white text-center">
        <div class="container">
            <h1><?= htmlspecialchars($role) ?> Manager Dashboard</h1>
        </div>
    </section>

    <section id="dashboard-part" class="py-5" style="background-color: #f0f8ff;">
        <div class="container">
            <div class="row bg-white rounded shadow p-4">
                <!-- Sidebar -->
                <div class="col-md-3 sidebar-custom p-3">
                    <?php include('include/sales-sidebar.php') ?>
                </div>
                <!-- Main Content -->
                <div class="col-md-9">
                    <div id="welcomeSection" class="text-center">
                        <h2>Welcome, <?= htmlspecialchars($name) ?></h2>
                        <p class="mt-4">Here is your performance for the current month:</p>
                        <h4>Total Sales: रु.<?= number_format($total_sales, 2) ?></h4>
                        <h4 class="mt-4">Total Advance: रु.<?= number_format($total_advance, 2) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include("./include/footer.php") ?>

    <!--====== BACK TO TOP PART START ======-->
    <a href="#" class="back-to-top">
        <img src="images/back-to-top.png" alt="Icon">
    </a>

    <a href="https://wa.me/9860075190" class="float" style="position: fixed;width: 50px;height: 50px;bottom: 20px;left: 25px;color: #FFF;border-radius: 50px;text-align: center;box-shadow: 2px 2px 3px #999;" target="_blank">
        <img src="images/whatsapp.png" alt="" height="50px" width="50px">
    </a>

    <!--====== JavaScript Libraries ======-->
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
</html>

<?php ob_flush(); ?>