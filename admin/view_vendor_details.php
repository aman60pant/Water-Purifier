<?php
ob_start();
session_start();
error_reporting(0);
if (!$_SESSION['u']) {
    header('location:login.php');
}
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
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">

    <!-- Custom styles for this template -->
    <link href="css/simple-sidebar.css" rel="stylesheet">
    <!--custom css-->
    <link href="css/custom-1.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <style>
        .text-1 {
            color: #fff;
            padding: 13px;
            border-top: 0px solid #227ab7;
            font-weight: 500;
            font-size: 13px;
            background: #337ab7;
            margin: 0;
        }

        .box-1 {
            border-top: 0px solid #4e73df;
            background: #fff;
        }

        .tt {
            font-size: 14px !important;
            padding: 14px 0 14px 10px;
        }

        .tt2 {
            width: 102%;
            height: 45px;
            padding-left: 5px;
            width: 102%;
            height: 45px;
            padding-left: 5px;
        }

        .ttf {
            font-size: 14px !important;
            padding: 8px 0 14px 10px;
            height: 43px;
        }

        input[type=file]:focus,
        input[type=text]:focus,
        input[type=textarea]:focus,
        input[type=checkbox]:focus,
        input[type=radio]:focus {
            outline: 5px auto #337ab7;
            outline-offset: -2px;
        }

        /* Hide the search input */
        .dataTables_filter {
            display: none !important;
        }

        /* Hide the pagination "Show X entries" dropdown */
        .dataTables_length {
            display: none !important;
        }

        .dataTables_info {
            display: none !important;
        }

        /* Style for input element with datalist */
        input[list] {
            max-height: 120px;
            /* Set the maximum height for the datalist dropdown */
            overflow-y: auto;
            /* Enable vertical scrollbar if options exceed max height */
        }

        /* Browser-specific style (for Webkit browsers like Chrome, Edge) */
        input[list]::-webkit-calendar-picker-indicator {
            display: none;
            /* Remove default calendar icon in Webkit browsers */
        }
    </style>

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
                                    View &nbsp;<i class="fa-solid fa-arrow-right-arrow-left"></i>&nbsp; Vendor Details
                                </h4>
                            </div>
                            <div class="box-3 py-5 px-5">
                                <!-- Search Bar (Product Filter) -->
                                <div class="row mb-3 justify-content-start">
                                    <div class="col-md-4">
                                        <input list="productOptions" id="productFilter" class="form-control" placeholder="Search or select product...">
                                        <datalist id="productOptions">
                                            <?php
                                            // Get distinct product names for datalist
                                            $productResult = mysqli_query($con, "SELECT DISTINCT product_name FROM vendor ORDER BY product_name ASC");
                                            while ($prod = mysqli_fetch_assoc($productResult)) {
                                                echo '<option  value="' . htmlspecialchars($prod['product_name']) . '">';
                                            }
                                            ?>
                                        </datalist>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover main_table" id="myTable" width="100%">
                                        <thead>
                                            <tr>
                                                <th>S.No.</th>
                                                <th>Vendor Name</th>
                                                <th>Product Name</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query = "SELECT * FROM `vendor`";
                                            $rs_result = mysqli_query($con, $query);
                                            $j = 1;
                                            while ($row = mysqli_fetch_array($rs_result)) {
                                                $venderName = $row['vendor'];
                                                $product_name = $row['product_name'];
                                            ?>
                                                <tr>
                                                    <td><?= $j; ?></td>
                                                    <td><?= htmlspecialchars($venderName); ?></td>
                                                    <td><?= htmlspecialchars($product_name); ?></td>
                                                </tr>
                                            <?php $j++;
                                            } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End of Page Content -->
        </div>
        <!-- /#page-content-wrapper -->
    </div>
    <!-- /#wrapper -->

    <!-- Bootstrap core JavaScript -->
    <!-- jQuery (only once) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap Bundle -->
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            var table = $('#myTable').DataTable();

            // Helper: Clear previous custom filters
            function clearCustomFilters() {
                $.fn.dataTable.ext.search = $.fn.dataTable.ext.search.filter(function(fn) {
                    return false; // remove all custom search filters
                });
            }

            function applyFilter(value) {
                clearCustomFilters(); // remove old filters

                if (value) {
                    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                        var columnValue = data[2] ? data[2].toLowerCase() : '';
                        return columnValue === value;
                    });
                }

                table.draw();
            }

            // Handle dropdown change
            $('#productFilter').on('change', function() {
                var selectedProduct = $(this).val().trim().toLowerCase();
                applyFilter(selectedProduct);
            });

            // Handle Enter key
            document.getElementById('productFilter').addEventListener('keydown', function(event) {
                if (event.key === 'Enter') {
                    var enteredValue = this.value.trim().toLowerCase();
                    applyFilter(enteredValue);
                }
            });
        });
    </script>

</body>

</html>
<?php
if (isset($_GET['del'])) {
    $id = $_GET["del"];

    // Step 1: Get the image filename from DB
    $getImage = mysqli_query($con, "SELECT product_image FROM buyrawmaterialproduct WHERE id = '$id'");
    if ($getImage && mysqli_num_rows($getImage) > 0) {
        $row = mysqli_fetch_assoc($getImage);
        $imageName = $row['product_image'];

        // Step 2: Delete the image file from folder
        $imagePath = 'product-image/' . $imageName;
        if (file_exists($imagePath)) {
            unlink($imagePath); // deletes the file
        }
    }

    // Step 3: Delete the database record
    $d = "DELETE FROM row_material WHERE id = '$id'";
    $del = mysqli_query($con, $d);

    if ($del) {
        header("location:view_row_material.php?d=1");
        exit();
    }
}
?>

<?php
if (isset($_GET['d'])) {
    if ($_GET['d'] == 1) {
?>
        <script>
            alert("Record Deleted Successfully!!!");
        </script>
<?php
    }
}
?>
<?php
if (isset($_GET['u'])) {
    if ($_GET['u'] == 1) {
?>
        <script>
            alert("Record Updated Successfully!!!");
        </script>
<?php
    }
}
?>
<?php
ob_flush();
?>