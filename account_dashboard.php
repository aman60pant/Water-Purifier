<?php
session_start();
ob_start();
include('admin/config/connection.php');

// Define the expected role for this dashboard
$expected_role = 'Account';

// Check if user is logged in, has the correct role, and a valid session token
if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || !isset($_SESSION['session_token']) || $_SESSION['role'] !== $expected_role) {
    session_unset();
    session_destroy();
    header("Location: manager-portal.php?error=unauthorized_access");
    exit();
}

// Handle product added success message
if (isset($_GET['a']) && $_GET['a'] == 1) {
    echo "<script>alert('Product added successfully!');</script>";
}

// Fetch session values
$id = $_SESSION['id'];
$name = $_SESSION['name'] ?? ''; // Changed from account_name to name for consistency
$email = $_SESSION['email'];
$phone = $_SESSION['phone'];
$aadhar_card = $_SESSION['aadhar_card'];
$pan_card = $_SESSION['pan_card'];
$date_of_Joining = $_SESSION['date_of_Joining'];
$address = $_SESSION['address'];
$image = $_SESSION['image'];
$username = $_SESSION['uname'];
$role = $_SESSION['role']; // Changed from account_role to role

// Get the current month and year
$current_month = date('m');
$current_year = date('Y');

// SQL query to fetch installment details along with customer information
$sql = "
    SELECT 
        i.id AS installment_id,
        i.customer_id,
        i.installment_number,
        i.amount AS installment_amount,
        i.due_date,
        i.paid_date,
        i.status AS installment_status,
        i.payment_mode,
        c.salesmanagerName,
        c.name AS customer_name,
        c.phone AS customer_phone,
        c.email AS customer_email,
        c.address AS customer_address,
        c.product_name,
        c.price AS product_price,
        c.Advance AS customer_advance,
        c.number_of_installments,
        c.installment_per_month
    FROM installments i
    JOIN add_customer c ON i.customer_id = c.id
    WHERE i.status = 'Pending'
    ORDER BY i.due_date ASC
";

$stmt = $con->prepare($sql);

if (!$stmt->execute()) {
    die("Query failed: " . $stmt->error);
}

$data = [];
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Download RO Template - Kent RO Service Provider in CodingMSTR Bihar">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Account Dashboard - BEST WATER</title>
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
            background: radial-gradient(circle, rgba(0, 123, 255, 0.15), transparent 70%);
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

    <section id="page-banner" class="pb-5 bg_cover" style="background-color:black; padding-top: 150px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-content">
                        <h1 style="color:white; text-align: center;"><?= ucwords(htmlspecialchars($role)) ?> Manager Login</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--====== PAGE BANNER PART ENDS ======-->

    <!--====== Manager Dashboard Layout START ======-->
    <section id="dashboard-part" class="py-3" style="background: #f0f8ff;">
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">
                <!-- Sidebar Menu -->
                <div class="col-lg-3 col-md-4 p-4 sidebar-custom">
                    <?php include("include/account_sidebar.php") ?>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9 col-md-8 p-4">
                    <h3 class="text-center text-danger m-1">Installment Report</h3>
                    <div id="welcomeSection" class="p-5 bg-light rounded-4 shadow-sm position-relative overflow-hidden">
                        <div class="ripple-background"></div>
                        <div style="max-height: 350px; overflow-y: auto;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Customer Name</th>
                                        <th>Customer Number</th>
                                        <th>SalesPerson Name</th>
                                        <th>Installment Per Month</th>
                                        <th>Due Date</th>
                                        <th>Total Received Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sno = 1;
                                    foreach ($data as $row) {
                                        $advance = $row['customer_advance'];
                                        $installmentPerMonth = $row['installment_per_month'];
                                        $installmentAmount = $row['installment_amount'];
                                        $status = $row['installment_status'];

                                        $customerId = $row['customer_id'];
                                        $paidSql = "
                                            SELECT COUNT(*) AS paid_count
                                            FROM installments
                                            WHERE customer_id = ? AND status = 'Paid'
                                        ";
                                        $paidStmt = $con->prepare($paidSql);
                                        $paidStmt->bind_param('i', $customerId);
                                        $paidStmt->execute();
                                        $paidResult = $paidStmt->get_result();
                                        $paidRow = $paidResult->fetch_assoc();
                                        $paidCount = $paidRow['paid_count'];

                                        $totalReceived = $advance + ($paidCount * $installmentPerMonth);
                                        $statusClass = ($status === 'Paid') ? 'bg-success' : 'bg-danger';
                                        ?>
                                        <?php
                                        $dueDate = strtotime($row['due_date']);
                                        $today = strtotime(date('Y-m-d'));
                                        $highlightClass = '';
                                        if ($status === 'Pending' && $dueDate < $today) {
                                            $highlightClass = 'table-warning';
                                        }
                                        ?>
                                        <tr class="<?= $highlightClass ?>">
                                            <td><?= $sno++ ?></td>
                                            <td><?= htmlspecialchars($row['customer_name']) ?></td>
                                            <td><?= htmlspecialchars($row['customer_phone']) ?></td>
                                            <td><?= htmlspecialchars($row['salesmanagerName']) ?></td>
                                            <td><?= number_format($installmentPerMonth, 2) ?></td>
                                            <td><?= date('d-m-Y', strtotime($row['due_date'])) ?></td>
                                            <td><?= number_format($totalReceived, 2) ?></td>
                                            <td class="<?= $statusClass ?> text-white"><?= ucfirst($status) ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--====== FOOTER PART START ======-->
        <?php include("./include/footer.php") ?>

        <!--====== BACK TO TOP PART START ======-->
        <a href="#" class="back-to-top">
            <img src="images/back-to-top.png" alt="Icon">
        </a>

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

        <!-- Image Preview Script -->
        <script>
            document.getElementById('imageInput').addEventListener('change', function() {
                const [file] = this.files;
                const preview = document.getElementById('imagePreview');
                if (file) {
                    preview.src = URL.createObjectURL(file);
                    preview.style.display = 'inline-block';
                } else {
                    preview.style.display = 'none';
                }
            });
        </script>

        <!-- Dashboard Navigation Script -->
        <script>
            $(document).ready(function() {
                $('#openAccount').click(function(e) {
                    e.preventDefault();
                    $('#welcomeSection, #viewAccountList, #profileForm').fadeOut().addClass('d-none');
                    $('#openAccountForm').removeClass('d-none').hide().fadeIn();
                });

                $('#viewAccount').click(function(e) {
                    e.preventDefault();
                    $('#welcomeSection, #openAccountForm, #profileForm').fadeOut().addClass('d-none');
                    $('#viewAccountList').removeClass('d-none').hide().fadeIn();
                });

                $('#openDashboard').click(function(e) {
                    e.preventDefault();
                    $('#openAccountForm, #viewAccountList, #profileForm').fadeOut().addClass('d-none');
                    $('#welcomeSection').removeClass('d-none').hide().fadeIn();
                });
            });
        </script>
</body>
</html>

<?php ob_flush(); ?>