<?php
ob_start();
session_start();
error_reporting(0);

// Check if session is set and the user is logged in
if (!isset($_SESSION['u'])) {
    header('location:login.php');
}

// Include the database connection
include("config/connection.php");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Admin - Panel</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS For Data Table -->
    <link href="css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.css">
    <!-- Custom styles for this template -->
    <link href="css/simple-sidebar.css" rel="stylesheet">
    <!--custom css-->
    <link href="css/custom-1.css" rel="stylesheet">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<body>

    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <?php include("include/sidebar.php"); ?>
        <!-- End of Sidebar -->

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Topbar -->
            <?php include("include/topbar.php"); ?>
            <!-- End of Topbar -->

            <!-- Begin Page Content -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-xl-12 mt-5">
                        <div class="form_box">
                            <div class="card-header">
                                <h4 class="font-weight-bold card-tittle text-white">
                                    View &nbsp;<i class="fa-solid fa-arrow-right-arrow-left"></i>&nbsp; Product List
                                </h4>
                            </div>
                            <div class="box-3 py-5 px-5">
                                <h5 class="mb-3 text-primary">Add Row Material</h5>
                                <form method="post" action="storeKeeper_code.php" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="storeKeeperId" class="form-label fw-semibold">StoreKeeper ID</label>
                                        <!-- StoreKeeper ID field populated from session -->
                                        <input type="text" class="form-control" id="storeKeeperId" name="storekeeperId"
                                            value="<?= htmlspecialchars($storekeeperId) ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="storeKeeperName" class="form-label fw-semibold">StoreKeeper Name</label>
                                        <!-- StoreKeeper Name field populated from session -->
                                        <input type="text" class="form-control" id="storeKeeperName" name="storekeeperName"
                                            value="<?= htmlspecialchars($storekeeperName) ?>" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label for="productName" class="form-label fw-semibold">Product Name</label>
                                        <input type="text" class="form-control" id="productName" name="product_name"
                                            placeholder="Enter Product Name" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="productDescription" class="form-label fw-semibold">Product Description</label>
                                        <input type="text" class="form-control" id="productDescription"
                                            name="product_description" placeholder="Enter Product Description" required>
                                    </div>

                                    <div class="mb-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="productPrice" class="form-label fw-semibold">Product Price</label>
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
                                        <label>Image Upload<span style="color:red"> *</span></label>
                                        <input class="form-control" style="height: 52px;" type="file" name="product_image"
                                            id="imageInput" accept="image/*" required />

                                        <!-- Preview image (hidden initially) -->
                                        <img id="imagePreview" width="50" height="50" class="rounded-circle mt-2"
                                            style="display: none;" />
                                    </div>
                                    <div class="mb-5">
                                        <?php
                                        // Your query is selecting 'vendor' from the 'vendor' table
                                        $query = "SELECT vendor FROM vendor"; // Adjust column names as needed
                                        $result = mysqli_query($con, $query);
                                        ?>
                                        <label for="venderName" class="form-label fw-semibold">Vendor Name</label>
                                        <select class="form-control" id="venderName" name="venderName" required>
                                            <option value="">Select Vendor</option>
                                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                                <option value="<?= htmlspecialchars($row['vendor']) ?>"><?= htmlspecialchars($row['vendor']) ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <button type="submit" name="submit" class="btn btn-primary">Add Product</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- javascript for data table -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.js"></script>
    <script>
        $(document).ready(function() {
            $('#myTable').DataTable();
        });
    </script>

</body>

</html>
