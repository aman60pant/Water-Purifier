<?php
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
$address = $_SESSION['address'];
$image = $_SESSION['image'];
$role = $_SESSION['role'];


include('admin/config/connection.php');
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
    </style>

    <style>
        @media (max-width: 768px) {
            #viewRowMaterial table {
                font-size: 12px;
            }

            #viewRowMaterial img {
                width: 40px;
                height: 40px;
            }
        }
    </style>
    <style>
        .desc-col {
            width: 150px;
            white-space: normal;
            word-wrap: break-word;
        }
    </style>


</head>

<body>

    <!--====== HEADER PART START ======-->
    <?php include("./include/header_manager.php") ?>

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
    <!--====== Dashboard Section START ======-->
    <section id="dashboard-part" class="py-5" style="background: #f0f8ff;">
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">
                <!-- Sidebar Menu -->
                <?php
                include('include/sidebar.php') ?>
                <!-- Main Content -->
                <div class="col-lg-9 col-md-8 p-4">
                    <!-- Welcome Section -->

                    <div id="profilesection" class="p-5 bg-light rounded-4 shadow-sm position-relative overflow-hidden">
                        <div class="text-center">
                            <div class="mb-3">
                                <i class="bi bi-person-check-fill text-primary display-4"></i>
                            </div>
                            <h3 class="section-title text-uppercase text-primary fw-bold mb-2"
                                style="letter-spacing: 1px;">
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
                                                    <h4 class="mt-3 fw-bold text-dark"><?= htmlspecialchars($name) ?>
                                                    </h4>
                                                    <div class="badge bg-gradient-primary text-white px-3 py-2 mt-2">
                                                        <?= htmlspecialchars($role) ?>
                                                    </div>
                                                </div>

                                                <!-- Profile Details -->
                                                <div class="col-md-8">
                                                    <div class="row g-3">

                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-envelope-fill text-danger me-1"></i>
                                                                Email
                                                            </label>
                                                            <input type="text"
                                                                class="form-control border-0 shadow-sm bg-light"
                                                                value="<?= htmlspecialchars($email) ?>" readonly>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-phone-fill text-success me-1"></i> Phone
                                                            </label>
                                                            <input type="text"
                                                                class="form-control border-0 shadow-sm bg-light"
                                                                value="<?= htmlspecialchars($phone) ?>" readonly>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-geo-alt-fill text-secondary me-1"></i>
                                                                Address
                                                            </label>
                                                            <input type="text"
                                                                class="form-control border-0 shadow-sm bg-light"
                                                                value="<?= htmlspecialchars($address) ?>" readonly>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-geo-alt-fill text-secondary me-1"></i>
                                                                Role
                                                            </label>
                                                            <input type="text"
                                                                class="form-control border-0 shadow-sm bg-light"
                                                                value="<?= htmlspecialchars($role) ?>" readonly>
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


                    <!-- profile section end  -->
                </div>
            
            </div>
        </div>
    </section>
</body>
</html>