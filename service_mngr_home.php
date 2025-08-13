<?php
session_start();
ob_start();
include('admin/config/connection.php');

// Define the expected role for this dashboard
$expected_role = 'Service';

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
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Download RO Template - Kent RO Service Provider in CodingMSTR Bihar">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Service Dashboard - BEST WATER</title>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php include("./include/header_manager.php") ?>

    <section id="page-banner" class="pb-5 bg_cover" style="background-color:black; padding-top: 150px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-content">
                        <h1 style="color:white; text-align: center;"><?= htmlspecialchars($role) ?> Manager Login</h1>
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
                    <div class="sidebar-menu">
                        <h5 class="text-primary mb-4 fw-bold border-bottom pb-2">👤 <?= htmlspecialchars($role) ?> Panel</h5>
                        <ul class="nav flex-column custom-nav">
                            <li class="nav-item mb-2">
                                <a class="nav-link text-dark fw-semibold" href="#" id="openDashboard">
                                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item mb-2">
                                <a class="nav-link text-dark fw-semibold" href="#" id="openProfile">
                                    <i class="bi bi-person-circle me-2"></i> Profile
                                </a>
                            </li>
                            <li class="nav-item mb-2">
                                <a class="nav-link" href="#">
                                    <i class="bi bi-gear-fill me-2"></i> Settings
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link logout" href="service_logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9 col-md-8 p-4">
                    <!-- Welcome Section -->
                    <div id="welcomeSection" class="p-5 bg-light rounded-4 shadow-sm position-relative overflow-hidden">
                        <div class="ripple-background"></div>
                        <div class="text-center">
                            <div class="mb-3">
                                <i class="bi bi-person-check-fill text-primary display-4"></i>
                            </div>
                            <h3 class="section-title text-uppercase text-primary fw-bold mb-2" style="letter-spacing: 1px;">
                                Welcome to Your Dashboard
                            </h3>
                            <h4 class="text-dark fw-bold mb-1">
                                Hello, <span class="text-primary"><?= htmlspecialchars($name) ?></span>!
                            </h4>
                            <p class="text-muted fs-6 mb-4">
                                You have successfully logged in. Here's your account overview.
                            </p>
                            <div class="">
                                <div class="row justify-content-center">
                                    <div class="col-lg-10">
                                        <div class="bg-white rounded-4 shadow-lg p-4 border border-light">
                                            <div class="row g-4 align-items-center">
                                                <!-- Profile Image + Name -->
                                                <div class="col-md-4 text-center border-end">
                                                    <img src="./admin/<?= htmlspecialchars($image) ?>" alt="User Image"
                                                         class="rounded-circle shadow-lg border border-3 border-info"
                                                         style="width: 140px; height: 140px; object-fit: cover;">
                                                    <h4 class="mt-3 fw-bold text-dark"><?= htmlspecialchars($name) ?></h4>
                                                    <div class="badge bg-gradient-primary text-white px-3 py-2 mt-2">
                                                        <?= htmlspecialchars($role) ?>
                                                    </div>
                                                </div>
                                                <!-- Profile Details -->
                                                <div class="col-md-8">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-person-fill text-primary me-1"></i>
                                                                Username
                                                            </label>
                                                            <input type="text" class="form-control border-0 shadow-sm bg-light"
                                                                   value="<?= htmlspecialchars($username) ?>" readonly>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-envelope-fill text-danger me-1"></i>
                                                                Email
                                                            </label>
                                                            <input type="text" class="form-control border-0 shadow-sm bg-light"
                                                                   value="<?= htmlspecialchars($email) ?>" readonly>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-phone-fill text-success me-1"></i> Phone
                                                            </label>
                                                            <input type="text" class="form-control border-0 shadow-sm bg-light"
                                                                   value="<?= htmlspecialchars($phone) ?>" readonly>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-credit-card-2-front text-warning me-1"></i>
                                                                Aadhar
                                                            </label>
                                                            <input type="text" class="form-control border-0 shadow-sm bg-light"
                                                                   value="<?= htmlspecialchars($aadhar_card) ?>" readonly>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-credit-card text-info me-1"></i> PAN
                                                            </label>
                                                            <input type="text" class="form-control border-0 shadow-sm bg-light"
                                                                   value="<?= htmlspecialchars($pan_card) ?>" readonly>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-geo-alt-fill text-secondary me-1"></i>
                                                                Address
                                                            </label>
                                                            <input type="text" class="form-control border-0 shadow-sm bg-light"
                                                                   value="<?= htmlspecialchars($address) ?>" readonly>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-calendar-event-fill text-primary me-1"></i>
                                                                Joining Date
                                                            </label>
                                                            <input type="text" class="form-control border-0 shadow-sm bg-light"
                                                                   value="<?= htmlspecialchars($date_of_Joining) ?>" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Welcome',
                        text: 'Logged In Successfully...',
                    });
                    </script>

                    <!-- Profile Form (Initially Hidden) -->
                    <div id="profileForm" class="mt-4 d-none">
                        <h5 class="mb-3 text-primary">Edit Profile</h5>
                        <form>
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Name</label>
                                <input type="text" class="form-control" id="name" placeholder="Enter your name">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control" id="email" placeholder="Enter your email">
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label fw-semibold">Phone</label>
                                <input type="text" class="form-control" id="phone" placeholder="Enter your phone number">
                            </div>
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </form>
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

    <!-- Dashboard Navigation Script -->
    <script>
    $(document).ready(function() {
        $('#openProfile').click(function(e) {
            e.preventDefault();
            $('#welcomeSection').fadeOut();
            $('#profileForm').removeClass('d-none').hide().fadeIn();
        });

        $('#openDashboard').click(function(e) {
            e.preventDefault();
            $('#profileForm').fadeOut(function() {
                $(this).addClass('d-none');
            });
            $('#welcomeSection').fadeIn();
        });
    });
    </script>
</body>
</html>

<?php ob_flush(); ?>