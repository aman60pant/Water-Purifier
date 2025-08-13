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
    <!-- Custom styles for this template -->
    <link href="css/simple-sidebar.css" rel="stylesheet">
    <!--custom css-->
    <link href="css/custom-1.css" rel="stylesheet">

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

        label {
            font-size: 18px;
            font-weight: 600;
            color: #343a40;
        }

        #searchBtn {
            font-size: 17px;
            font-weight: 500;

        }

        @media (max-width: 768px) {
            #searchBtn {
                margin-top: 10px;
            }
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
                                    View &nbsp;<i class="fa-solid fa-arrow-right-arrow-left"></i>&nbsp; Product List
                                </h4>
                            </div>
                            <!-- Search Filters -->
                            <!-- Styled Filter Section -->
                            <!-- Beautifully Designed Filter Bar -->
                            <div class="card bg-white shadow-sm border-0 mb-4">
                                <div class="card-body">
                                    <div class="row align-items-end">
                                        <!-- From Date -->
                                        <div class="col-md-3 col-sm-6 mb-3">
                                            <label for="fromDate" class="font-weight-bold mb-1">From Date</label>
                                            <input type="date" id="fromDate" class="tt form-control shadow-sm">
                                        </div>

                                        <!-- To Date -->
                                        <div class="col-md-3 col-sm-6 mb-3">
                                            <label for="toDate" class="font-weight-bold mb-1">To Date</label>
                                            <input type="date" id="toDate" class=" tt form-control shadow-sm">
                                        </div>

                                        <!-- Payment Mode -->
                                        <div class="col-md-3 col-sm-6 mb-3">
                                            <label for="paymentMode" class="font-weight-bold mb-1">Payment Mode</label>
                                            <select id="paymentMode" class=" form-control shadow-sm">
                                                <option value="">All Payment</option>
                                                <option value="Cash">Cash</option>
                                                <option value="Bank">Bank (UPI, Net Banking, Cards)</option>
                                            </select>
                                        </div>

                                        <!-- Search Button -->
                                        <div class="col-md-3 col-sm-6 mb-4 text-center">
                                            <button id="searchBtn" class="btn btn-primary w-100 py-3 shadow-sm">
                                                <i class="fa fa-search"></i> Search
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="box-3 py-5 px-5">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover main_table" id=""
                                        width="100%">
                                        <thead>
                                            <tr>
                                                <th>S.No.</th>


                                                <th>Vendor Name</th>

                                                <th>Date</th>

                                                <th>Payment</th>
                                                <th>Mode Of Payment</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tableData">
                                            <?php
                                            $query = "SELECT * FROM `account_vender_payment` ORDER BY currentdateaccount ASC";
                                            $rs_result = mysqli_query($con, $query);
                                            $j = 1;
                                            while ($row = mysqli_fetch_array($rs_result)) {
                                                $vendorName = $row['vendorName'];
                                                $currentdateaccount = $row['currentdateaccount'];
                                                $paymentAmount = $row['paymentAmount'];
                                                $modeOfPayment = $row['modeOfPayment'];
                                            ?>
                                                <tr>
                                                    <td><?= $j; ?></td>
                                                    <td><?= $vendorName; ?></td>
                                                    <td><?= $currentdateaccount; ?></td>
                                                    <td><?= $paymentAmount; ?></td>
                                                    <td><?= $modeOfPayment; ?></td>
                                                </tr>
                                            <?php $j++;
                                            } ?>
                                        </tbody>

                                        <tfoot>
                                            <tr>
                                                <th colspan="3" class="text-right">Total Collection:</th>
                                                <th id="totalPayment">0</th>
                                                <th></th>
                                            </tr>
                                            <tr>
                                                <th colspan="3" class="text-right">Total Cash Collection:</th>
                                                <th id="cashPayment">0</th>
                                                <th></th>
                                            </tr>
                                            <tr>
                                                <th colspan="3" class="text-right">Total Bank Collection:</th>
                                                <th id="bankPayment">0</th>
                                                <th></th>
                                            </tr>
                                        </tfoot>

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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- javascript for data table -->

    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.js">
    </script>
  <!-- Place this just before </body> -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.js"></script>

<script>
    function calculateTotal() {
        let total = 0;
        let cashTotal = 0;
        let bankTotal = 0;

        $('#tableData tr').each(function () {
            const payment = parseFloat($(this).find('td:eq(3)').text()) || 0;
            const mode = $(this).find('td:eq(4)').text().trim().toLowerCase();

            total += payment;

            if (mode === 'cash') {
                cashTotal += payment;
            } else {
                bankTotal += payment;
            }
        });

        $('#totalPayment').text(total.toFixed(2));
        $('#cashPayment').text(cashTotal.toFixed(2));
        $('#bankPayment').text(bankTotal.toFixed(2));
    }

    $(document).ready(function () {
        // Initial calculation on page load
        calculateTotal();

        // On search button click
        $('#searchBtn').click(function () {
            var fromDate = $('#fromDate').val();
            var toDate = $('#toDate').val();
            var paymentMode = $('#paymentMode').val();

            $.ajax({
                url: 'filter_payment_data.php',
                method: 'GET',
                data: {
                    fromDate: fromDate,
                    toDate: toDate,
                    paymentMode: paymentMode
                },
                success: function (response) {
                    $('#tableData').html(response);
                    calculateTotal(); // Recalculate after filtering
                }
            });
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