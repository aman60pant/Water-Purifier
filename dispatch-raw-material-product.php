<?php
session_start();
ob_start();

if (!isset($_SESSION['email'])) {
    header('Location: manager-portal.php');
    exit();
}

// Fetch session values
$id = $_SESSION['id'];
$name = $_SESSION['name'];
$email = $_SESSION['email'];
$phone = $_SESSION['phone'];
$address = $_SESSION['address'];
$image = $_SESSION['image'];
$role = $_SESSION['role'];

include('admin/config/connection.php');

// Fetch products for the dropdown menu
$query = "SELECT DISTINCT product_name FROM buyrawmaterialproduct";
$product_result = mysqli_query($con, $query);

// Handle the request to fetch quantity for the selected product
if (isset($_GET['product_name'])) {
    $productName = mysqli_real_escape_string($con, $_GET['product_name']);

    // Total quantity bought
    $queryBought = "SELECT SUM(quantity) AS total_quantity FROM buyrawmaterialproduct WHERE product_name = '$productName'";
    $resultBought = mysqli_query($con, $queryBought);
    $rowBought = mysqli_fetch_assoc($resultBought);
    $totalBought = $rowBought['total_quantity'] ?? 0;

    // Total dispatched quantity
    $queryDispatched = "SELECT SUM(dquantity) AS dispatched_quantity FROM dispatchrawmaterialproducts WHERE product_name = '$productName'";
    $resultDispatched = mysqli_query($con, $queryDispatched);
    $rowDispatched = mysqli_fetch_assoc($resultDispatched);
    $totalDispatched = $rowDispatched['dispatched_quantity'] ?? 0;

    // Avoid null values
    $totalBought = $totalBought ?: 0;
    $totalDispatched = $totalDispatched ?: 0;
    $availableQuantity = $totalBought - $totalDispatched;

    echo json_encode([
        'success' => true,
        'quantity' => $availableQuantity,
        'total_bought' => $totalBought,
        'total_dispatched' => $totalDispatched,
        'product_name' => $productName
    ]);
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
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

    <!-- Adding jQuery -->
    <!-- Adding jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            let availableQuantity = 0;

            $('#RawMaterialProduct').change(function() {
                let productName = $(this).val();

                if (productName !== "") {
                    $.ajax({
                        url: "",
                        type: "GET",
                        data: {
                            product_name: productName
                        },
                        success: function(response) {
                            let data = JSON.parse(response);
                            if (data.success) {
                                availableQuantity = data.quantity;
                                $('#Quantity').val('');
                                $('#remainingQuantity').val(availableQuantity);

                                $('#quantityDisplay').html(
                                    // "<strong>Product:</strong> " + data.product_name + "<br>" +
                                    // "<strong>Total Bought:</strong> " + data.total_bought + "<br>" +
                                    // "<strong>Total Dispatched:</strong> " + data.total_dispatched + "<br>" +
                                    "<strong>Available Quantity:</strong> " + data.quantity
                                );
                            } else {
                                $('#quantityDisplay').text("Product not found.");
                                availableQuantity = 0;
                                $('#remainingQuantity').val(0);
                            }
                        },
                        error: function() {
                            $('#quantityDisplay').text("Error fetching quantity.");
                            availableQuantity = 0;
                            $('#remainingQuantity').val(0);
                        }
                    });
                } else {
                    $('#quantityDisplay').text("Select a product to view the quantity");
                    availableQuantity = 0;
                    $('#remainingQuantity').val(0);
                }
            });

            $('#Quantity').on('input', function() {
                let dispatchedQuantity = parseInt($(this).val(), 10);
                if (!isNaN(dispatchedQuantity) && dispatchedQuantity > 0 && dispatchedQuantity <= availableQuantity) {
                    $('#remainingQuantity').val(availableQuantity - dispatchedQuantity);
                } else {
                    $('#remainingQuantity').val(availableQuantity);
                }
            });

            $('form').submit(function(event) {
                let enteredQuantity = parseInt($('#Quantity').val(), 10);
                if (isNaN(enteredQuantity) || enteredQuantity <= 0) {
                    alert("Please enter a valid quantity.");
                    event.preventDefault();
                } else if (enteredQuantity > availableQuantity) {
                    alert("Entered quantity exceeds available quantity.");
                    event.preventDefault();
                }
            });
        });
    </script>

    <style>
        #quantityDisplay {
            font-size: 16px;
            margin-top: 10px;
            line-height: 1.6;
        }
    </style>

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

        .desc-col {
            width: 150px;
            white-space: normal;
            word-wrap: break-word;
        }
    </style>
</head>

<body>
    <?php include("include/header_manager.php"); ?>

    <!-- HEADER -->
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


    <section id="" class="py-5" style="background: #f0f8ff;">
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">
                <!-- Sidebar Menu -->
                <?php include('include/sidebar.php') ?>

                <!-- Main Content -->
                <div class="col-lg-9 col-md-8">
                    <h5 class="mb-3 text-primary">Dispatch Raw Material</h5>
                    <form method="post" action="storeKeeper_code.php" enctype="multipart/form-data">
                        <input type="hidden" name="storekeeperId" value="<?= htmlspecialchars($id) ?>">
                        <input type="hidden" name="storekeeperName" value="<?= htmlspecialchars($role) ?>">

                        <div class="mb-3">
                            <label for="RawMaterialProduct" class="form-label fw-semibold">Raw Material Product</label>
                            <select class="form-control" id="RawMaterialProduct" name="RawMaterialProduct" required>
                                <option value="">Select Raw Material Product</option>
                                <?php while ($row = mysqli_fetch_assoc($product_result)): ?>
                                    <option value="<?= htmlspecialchars($row['product_name']) ?>">
                                        <?= htmlspecialchars($row['product_name']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mt-3">
                            <div id="quantityDisplay">Select a product to view the quantity</div>
                        </div>

                        <div class="mt-3">
                            <label for="Quantity" class="form-label fw-semibold">Quantity</label>
                            <div class="input-group">
                                <span class="input-group-text">Dispatch Quantity</span>
                                <input type="text" class="form-control" id="Quantity" name="dquantity" placeholder="Enter quantity" required>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label for="remainingQuantity" class="form-label fw-semibold">Remaining Quantity</label>
                            <input type="text" class="form-control" id="remainingQuantity" name="remainingQuantity" value="0" readonly>
                        </div>

                        <button type="submit" name="submit3" class="btn btn-primary mt-3">Add Product</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>

</html>