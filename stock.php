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

        @media (max-width: 768px) {
            table {
                font-size: 12px;
            }

            table th,
            table td {
                white-space: nowrap;
            }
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



                    <!-- View Product Stock Table -->
                    <div class="mt-4">
                        <h5 class="mb-3 text-primary">📦 Product Stock Overview</h5>
                        
                        <?php
                            // 👇 Unique product names for dropdown
                            $product_query = "SELECT DISTINCT product_name FROM product_stock_store ORDER BY product_name ASC";
                            $product_result = mysqli_query($con, $product_query);
                            ?>
                            <!-- 🔍 Filter Dropdown Above Table -->
                            <div class="mb-3">
                                <div style="width: 380px;">
                                    
                                    <select class="form-select shadow-sm" id="productFilter" onchange="filterTable()" style="border-radius: 8px; padding:10px 20px;">
                                        <option value="">-- All Products --</option>
                                        <?php while ($row = mysqli_fetch_assoc($product_result)): ?>
                                            <option value="<?= htmlspecialchars($row['product_name']) ?>"><?= htmlspecialchars($row['product_name']) ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>

                        <div class="table-responsive" style="max-height: 360px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 10px;">




                            <table class="table table-hover align-middle text-center table-bordered" style="min-width: 800px;">
                                <thead class="table-dark sticky-top" style="z-index: 1;">
                                    <tr>
                                        <th style="background-color:#343a40; color:#fff;">S.No</th>
                                        <th style="background-color:#6c757d; color:#fff;">Product Name</th>
                                        <th style="background-color:#17a2b8; color:#fff;">Purchased Qty</th>
                                        <th style="background-color:#ffc107; color:#212529;">Dispatched Qty</th>
                                        <th style="background-color:#28a745; color:#fff;">Total Stock</th>
                                        <th style="background-color:#007bff; color:#fff;">Date</th>
                                        <th style="background-color:#6f42c1; color:#fff;">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="productTable">
                                    <?php
                                  
$query = "
    SELECT 
        product_name,
        SUM(purchase_quantity) AS total_purchase,
        SUM(dispatch_quantity) AS total_dispatch,
        MAX(date) AS latest_date
    FROM product_stock_store
    GROUP BY product_name
    ORDER BY latest_date DESC
";

$result = mysqli_query($con, $query);
$sn = 1;
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $total_stock = $row['total_purchase'] - $row['total_dispatch'];
        echo "<tr>";
        echo "<td>" . $sn++ . "</td>";
        echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['total_purchase']) . "</td>";
        echo "<td>" . htmlspecialchars($row['total_dispatch']) . "</td>";
        echo "<td><strong>" . htmlspecialchars($total_stock) . "</strong></td>";
        echo "<td>" . date('d-m-Y', strtotime($row['latest_date'])) . "</td>";
        echo "<td class='" . ($total_stock > 0 ? 'bg-success text-white' : 'bg-warning text-dark') . "'>" . ($total_stock > 0 ? 'In Stock' : 'Empty') . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7'>No data found.</td></tr>";
}


                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>


                    <!-- view store -->
                </div>
            </div>
        </div>
    </section>
    <script>
    function filterTable() {
        var filter = document.getElementById("productFilter").value.toUpperCase();
        var table = document.getElementById("productTable");
        var tr = table.getElementsByTagName("tr");

        for (var i = 0; i < tr.length; i++) {
            var td = tr[i].getElementsByTagName("td")[1]; // Product Name column
            if (td) {
                var txtValue = td.textContent || td.innerText;
                if (filter === "" || txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }
</script>

</body>

</html>