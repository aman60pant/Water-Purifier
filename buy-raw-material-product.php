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
    <!--====== Dashboard Section START ======-->
    <section id="dashboard-part" class="py-5" style="background: #f0f8ff;">
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">
                <!-- Sidebar Menu -->
                <?php
                include('include/sidebar.php') ?>
                <!-- Main Content -->
                <div class="col-lg-9 col-md-8 p-4">

                    <!-- buy product start -->
                    <div id="buyRawmaterial" class="mt-4">
                        <h5 class="mb-3 text-primary">Buy Raw Material</h5>
                        <form method="post" action="storeKeeper_code.php" enctype="multipart/form-data">
                            <div class="mb-3 d-none">
                                <label for="storeKeeperId" class="form-label fw-semibold">StoreKeeper ID</label>
                                <input type="text" class="form-control" id="storeKeeperId" name="storekeeperId" value="<?= htmlspecialchars($id) ?>" readonly>
                            </div>
                            <div class="mb-3 d-none">
                                <label for="storeKeeperName" class="form-label fw-semibold">StoreKeeper Name</label>
                                <input type="text" class="form-control" id="storeKeeperName" name="storekeeperName"
                                    value="<?= htmlspecialchars($name) ?>" readonly>
                            </div>

                            <div class="mb-3">
                                <?php
                                $query = "SELECT product_name FROM productrawmaterial";
                                $result = mysqli_query($con, $query);
                                ?>
                                <label for="RawMaterialProduct" class="form-label fw-semibold">Raw Material Product</label>
                                <select class="form-control p-0" id="RawMaterialProduct" name="RawMaterialProduct" required>
                                    <option value="">Select Raw Material Product</option>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <option value="<?= htmlspecialchars($row['product_name']) ?>"><?= htmlspecialchars($row['product_name']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for=" product_description" class="form-label fw-semibold">Product Description</label>
                                <input type="text" class="form-control" id="product_description" name=" product_description"
                                    value="">
                            </div>


                            <div class="mb-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="productPrice" class="form-label fw-semibold">Raw Material Product Price</label>
                                        <div class="input-group">
                                            <span class="input-group-text">रु.</span>
                                            <input type="text" class="form-control" id="productPrice"
                                                name="product_price" placeholder="Enter Product Price" required>
                                        </div>
                                    </div>


                                    <div class="col-md-6">
                                        <label for="Quantity" class="form-label fw-semibold">Quantity</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Quantity</span>
                                            <input type="text" class="form-control" id="Quantity"
                                                name="quantity" placeholder="Enter quantity" required>
                                        </div>
                                    </div>


                                </div>
                            </div>
                            <div class="mb-3">
                                <label>Product Image Upload<span style="color:red"> </span> <small class="text-muted ms-2">(Only JPG, JPEG, PNG & GIF files are allowed)</small></label>
                                <input class="form-control" style="height: 52px;" type="file" name="product_image"
                                    id="imageInput" accept="image/*"  />

                                <!-- Preview image (hidden initially) -->
                                <img id="imagePreview" width="50" height="50" class="rounded-circle mt-2"
                                    style="display: none;" />
                            </div>
                            <div class="mb-3">

                              
                                <label for="venderName" class="form-label fw-semibold">Vendor Name</label>
                                <select class="form-control p-0" id="venderName" name="venderName" required>
    <option value="">Select Vendor</option>
</select>


                            </div>
                               <!-- Hidden input field for Vendor ID -->
                               <input type="hidden" name="vendor_id" value="">
                            <button type="submit2" name="submit2" class="btn btn-primary">Add Product</button>
                        </form>
                    </div>
                    <!-- buy product end -->
                </div>
            </div>
        </div>
    </section>
</body>

<?php
// Get all vendors and their product names
$vendorData = [];
$query = "SELECT vendor, product_name FROM vendor";
$result = mysqli_query($con, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $product = $row['product_name'];
    $vendor = $row['vendor'];
    $vendorData[$product][] = $vendor;
}
?>
<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
<script>
    alert("✅ Product Purchased Successfully!");
</script>
<?php endif; ?>
<script>
    // Pass PHP array to JavaScript
    const vendorMap = <?= json_encode($vendorData) ?>;
   
    const rawMaterialSelect = document.getElementById('RawMaterialProduct');
    const vendorSelect = document.getElementById('venderName');

    rawMaterialSelect.addEventListener('change', function () {
        const selectedMaterial = this.value;

        // Clear vendor dropdown
        vendorSelect.innerHTML = '<option value="">Select Vendor</option>';

        if (selectedMaterial && vendorMap[selectedMaterial]) {
            vendorMap[selectedMaterial].forEach(function (vendorName) {
                const option = document.createElement('option');
                option.value = vendorName;
                option.textContent = vendorName;
                vendorSelect.appendChild(option);
            });
        }
    });

</script>

</html>