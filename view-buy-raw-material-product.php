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

// Include the database connection file
include('admin/config/connection.php');

// SQL Query to fetch the data
$query = "SELECT * FROM buyrawmaterialproduct ORDER BY currentdate DESC"; // Replace with your actual query
$result = mysqli_query($con, $query);

// Debug: Check if the query was successful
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
    <title>Buy Raw Material Products - BEST WATER</title>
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
                <?php include('include/sidebar.php') ?>

                <!-- Main Content -->
                <div class="col-lg-9 col-md-8 p-4">
                <div id="viewBuyProduct" class="mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="text-primary m-0">View Buy Raw Material Products</h5>
        <input type="text" id="searchInput" class="form-control" placeholder="Search Product / Price / Vendor..." style="max-width: 300px;">
    </div>

    <!-- Scrollable Table -->
    <div style="max-height: 400px; overflow-y: auto;">
        <table id="buyProductTable" class="table table-bordered table-hover align-middle text-nowrap text-center">
            <thead class="table-dark">
                <tr>
                    <th>S.No.</th>
                   
                    <th>Product Name</th>
                    <!-- <th>Product Description</th> -->
                    <th>Product Price</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Product Image</th>
                    <th>Vendor Name</th>
                    <th>Product Purchase Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $srNo = 1;
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                        <td><?= $srNo++; ?></td>
                           
                            <td><?= $row['product_name']; ?></td>
                            <!-- <td class="desc-col"><?= $row['product_description']; ?></td> -->
                            <td><?= $row['product_price']; ?></td>
                            <td><?= $row['quantity']; ?></td>
                            <td><?= $row['total_price']; ?></td>
                            <td><img src="./admin/<?= $row['product_image']; ?>" alt="Product Image" width="50" height="50"></td>
                            <td><?= $row['venderName']; ?></td>
                            <td><?= $row['currentdate']; ?></td>
                        </tr>
                <?php }
                } else {
                    echo "<tr><td colspan='10'>No records found.</td></tr>";
                } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- JavaScript for Live Search -->
<script>
    document.getElementById('searchInput').addEventListener('keyup', function () {
        const filter = this.value.toUpperCase();
        const rows = document.querySelectorAll('#buyProductTable tbody tr');

        rows.forEach(function (row) {
            const productName = row.cells[1].textContent.toUpperCase();
            const productPrice = row.cells[3].textContent.toUpperCase();
            const vendorName = row.cells[7].textContent.toUpperCase();

            if (
                productName.includes(filter) ||
                productPrice.includes(filter) ||
                vendorName.includes(filter)
            ) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

                    <!-- View Buy Raw Material Products End -->
                </div>
            </div>
        </div>
    </section>
</body>

</html>
