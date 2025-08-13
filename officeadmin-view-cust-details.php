<?php
include('admin/config/connection.php');
session_start();
ob_start();

if (!isset($_SESSION['email'])) {
    header('Location: manager-portal.php');
    exit();
}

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

if (isset($_GET['id']) && isset($_GET['name'])) {
    $customer_id = $_GET['id'];
    $customer_name = $_GET['name'];

    $query = "SELECT * FROM `product-service-details` WHERE `customer_id` = ? AND `customer_name` = ? AND `status` != 'Alloted' ORDER BY `service_date` ASC";

    $stmt = $con->prepare($query);
    $stmt->bind_param("is", $customer_id, $customer_name);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    header("Location: officeadmin-view-customer.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service_id = $_POST['service_id'];
    $product_name = $_POST['product_name'];
    $service_type = $_POST['service_type'];
    $serviceman_id = $_POST['serviceman_id'];
    $serviceman_name = $_POST['serviceman_name'];
    $service_charge = $_POST['service_charge'];


    $update_query = "UPDATE `product-service-details` 
                     SET `status` = 'Alloted', 
                         `serviceman_id` = ?, 
                         `serviceman_name` = ?, 
                          `service_charge` = ?
                     WHERE `id` = ? 
                     AND `product_name` = ? 
                     AND `service_type` = ?";
    $stmt = $con->prepare($update_query);
    $stmt->bind_param("ssdiss", $serviceman_id, $serviceman_name, $service_charge, $service_id, $product_name, $service_type);
    $stmt->execute();
    $stmt->execute();

    // Optionally redirect back to same page
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit();
    
    // header("Location: generate_invoice.php?service_id=" . $service_id . "&service_charge=" . $service_charge);

    exit();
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

        .table-wrapper {
            max-height: 400px;
            overflow-y: auto;
            margin-top: 20px;
        }

        .table th,
        .table td {
            text-align: center;
            vertical-align: middle;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .action-btn {

            color: white;
            border: none;

            padding: 8px 13px;
            cursor: pointer;
            border-radius: 5px;
            transition: all 0.3s;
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

        /* Glassmorphism style */
        .modal-content {
            background: rgba(255, 255, 255, 0.2);
            /* Semi-transparent */
            backdrop-filter: blur(10px);
            /* Glassmorphism blur effect */
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .modal-dialog {
            max-width: 500px;
        }

        /* Dark background overlay */
        .modal-backdrop.show {
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-header .btn-close {
            color: white;
        }

        .modal-body {
            padding: 30px;
        }

        .form-label {
            font-weight: bold;
        }

        .form-control {
            border-radius: 10px;
            margin-bottom: 20px;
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


    <!-- Frontend Section -->
    <section id="dashboard-part" class="py-3" style="background: #f0f8ff;">
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">
                <div class="col-lg-3 col-md-4 p-4 sidebar-custom">
                    <?php include("include/officeadmin_sidebar.php") ?>
                </div>

                <div class="col-lg-9 col-md-8 p-4">
                    <section id="view-customer">
                        <div class="container">
                            <h2>Service Details for Customer: <?= htmlspecialchars($customer_name) ?></h2>
                            <div class="table-wrapper">
                                <table class="table table-responsive">
                                    <thead>
                                        <tr>
                                            <th>S.No.</th>
                                            <th>Product Name</th>
                                            <th>Service Date</th>
                                            <th>Service Type</th>
                                            <th>Service Amount</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php
$counter = 1;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $button_text = 'Allot';
        $button_class = 'btn-success';
        $modal_attributes = "data-bs-toggle='modal' data-bs-target='#allotModal'";

        echo "<tr>";
        echo "<td>{$counter}</td>";
        echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
        echo "<td>" . date("d-m-Y", strtotime($row['service_date'])) . "</td>";
        echo "<td>" . htmlspecialchars($row['service_type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['service_amount']) . "</td>";
        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
        echo "<td>
                <button class='action-btn $button_class' 
                    data-id='{$row['id']}' 
                    data-product-name='" . htmlspecialchars($row['product_name']) . "' 
                    data-service-type='" . htmlspecialchars($row['service_type']) . "' 
                    $modal_attributes>
                    $button_text
                </button>
              </td>";
        echo "</tr>";
        $counter++;
    }
} else {
    echo "<tr><td colspan='7'><strong>No service left</strong></td></tr>";
}
?>
</tbody>

                                </table>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal -->
    <div class="modal fade" id="allotModal" tabindex="-1" aria-labelledby="allotModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="allotForm" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title text-light" id="allotModalLabel">Allot Service</h5>
                        <button type="button" class=" text-black bg-black" data-bs-dismiss="modal" aria-label="Close">X</button>
                    </div>
                    <div class="modal-body">

                        <input type="hidden" name="service_id" id="service_id">
                        <input type="text" class="form-control mb-3 text-black" id="product_name" name="product_name" readonly>
                        <input type="text" class="form-control mb-3 text-black" id="service_type" name="service_type" readonly>

                        <label for="serviceman_select" class="form-label text-primary">Select Service Man</label>
                        <select class="form-control" id="serviceman_select" required>
                            <option value="">Select a Service Man</option>
                            <?php
                            $servicemen_query = "SELECT id, name FROM miniadmin_tb WHERE role='Service'";
                            $servicemen_result = $con->query($servicemen_query);
                            while ($row = $servicemen_result->fetch_assoc()) {
                                echo "<option value='{$row['name']}' data-id='{$row['id']}'>{$row['name']}</option>";
                            }
                            ?>
                        </select>
                        <label for="service_charge" class="form-label text-primary">Service Charge</label>
                        <input type="text" class="form-control mb-3 text-black" id="service_charge" name="service_charge" placeholder="0.00" required>


                        <input type="hidden" id="serviceman_id" name="serviceman_id">
                        <input type="hidden" id="serviceman_name" name="serviceman_name">

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Allot</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        document.querySelectorAll('.action-btn').forEach(button => {
            button.addEventListener('click', function() {
                const serviceType = this.getAttribute('data-service-type');

                document.getElementById('service_id').value = this.getAttribute('data-id');
                document.getElementById('product_name').value = this.getAttribute('data-product-name');
                document.getElementById('service_type').value = this.getAttribute('data-service-type');

                const serviceChargeInput = document.getElementById('service_charge');

                if (serviceType === '6 month' || serviceType === '12 month') {
                    serviceChargeInput.value = '0.00';
                    serviceChargeInput.readOnly = true;
                } else {
                    serviceChargeInput.value = '';
                    serviceChargeInput.readOnly = false;
                }

            });
        });

        document.getElementById('serviceman_select').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const id = selected.getAttribute('data-id');
            const name = selected.value;

            document.getElementById('serviceman_id').value = id;
            document.getElementById('serviceman_name').value = name;

            console.log("Selected Serviceman ID:", id); // Debug
            console.log("Selected Serviceman Name:", name); // Debug
        });
    </script>