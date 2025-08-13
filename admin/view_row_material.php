<?php
ob_start();
session_start();
error_reporting(0);
if (!$_SESSION['u']) {
    header('location:login.php');
    exit;
}
include("config/connection.php");

// Handle delete request
if (isset($_GET['delname'])) {
    $delname = mysqli_real_escape_string($con, $_GET['delname']);
    $deleteQuery = "DELETE FROM buyrawmaterialproduct WHERE product_name = '$delname'";
    mysqli_query($con, $deleteQuery);
    header("Location: view_row_material.php?d=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin - Panel</title>

    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
    <link href="css/simple-sidebar.css" rel="stylesheet">
    <link href="css/custom-1.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">

    <style>
        .text-1 {
            color: #fff;
            padding: 13px;
            font-weight: 500;
            font-size: 13px;
            background: #337ab7;
            margin: 0;
        }
        .box-1 { background: #fff; }
        .tt { font-size: 14px !important; padding: 14px 0 14px 10px; }
        .tt2, .ttf { width: 102%; height: 45px; padding-left: 5px; font-size: 14px !important; }
        .dataTables_length, .dataTables_info, .dataTables_filter { display: none !important; }
    </style>
</head>
<body>
<div class="d-flex" id="wrapper">
    <?php include("include/sidebar.php"); ?>
    <div id="page-content-wrapper">
        <?php include("include/topbar.php"); ?>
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
                            <div class="d-flex justify-content-end mb-3">
                                <select id="productFilter" class="form-control" style="width: 250px;">
                                    <option value="">All Products</option>
                                    <?php
                                    $filterQuery = "SELECT DISTINCT product_name FROM buyrawmaterialproduct";
                                    $filterResult = mysqli_query($con, $filterQuery);
                                    while ($row = mysqli_fetch_assoc($filterResult)) {
                                        echo '<option value="' . htmlspecialchars($row['product_name']) . '">' . htmlspecialchars($row['product_name']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover main_table" id="myTable" width="100%">
                                    <thead>
                                        <tr>
                                            <th>S.No.</th>
                                            <th>Product Name</th>
                                            <th>Remaining Quantity</th>
                                            <th>Image</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $query = "SELECT DISTINCT product_name FROM buyrawmaterialproduct";
                                    $rs_result = mysqli_query($con, $query);
                                    $products = [];

                                    while ($row = mysqli_fetch_assoc($rs_result)) {
                                        $product_name = $row['product_name'];

                                        $dispatchQuery = "SELECT remaningquantity FROM dispatchrawmaterialproducts WHERE Product_name = '$product_name' ORDER BY currentdate DESC LIMIT 1";
                                        $dispatchResult = mysqli_query($con, $dispatchQuery);

                                        if ($dispatchResult && mysqli_num_rows($dispatchResult) > 0) {
                                            $dispatchData = mysqli_fetch_assoc($dispatchResult);
                                            $quantityToShow = $dispatchData['remaningquantity'];
                                        } else {
                                            $sumQuery = "SELECT SUM(quantity) AS total_quantity FROM buyrawmaterialproduct WHERE product_name = '$product_name'";
                                            $sumResult = mysqli_query($con, $sumQuery);
                                            $sumData = mysqli_fetch_assoc($sumResult);
                                            $quantityToShow = $sumData['total_quantity'] ?? 0;
                                        }

                                        $imageQuery = "SELECT id, product_image FROM buyrawmaterialproduct WHERE product_name = '$product_name' ORDER BY id DESC LIMIT 1";
                                        $imageResult = mysqli_query($con, $imageQuery);
                                        $product_image = '';
                                        $product_id = '';
                                        if ($imageResult && mysqli_num_rows($imageResult) > 0) {
                                            $imgData = mysqli_fetch_assoc($imageResult);
                                            $product_image = $imgData['product_image'];
                                            $product_id = $imgData['id'];
                                        }

                                        $products[] = [
                                            'name' => $product_name,
                                            'qty' => $quantityToShow,
                                            'img' => $product_image,
                                            'id' => $product_id
                                        ];
                                    }

                                    usort($products, fn($a, $b) => $a['qty'] <=> $b['qty']);
                                    $j = 1;

                                    foreach ($products as $p):
                                    ?>
                                        <tr>
                                            <td><?= $j++; ?></td>
                                            <td><?= htmlspecialchars($p['name']); ?></td>
                                            <td><?= htmlspecialchars($p['qty']); ?></td>
                                            <td>
                                                <?php if (!empty($p['img'])): ?>
                                                    <img src="./<?= $p['img']; ?>" width="50" height="50" class="rounded-circle" />
                                                <?php else: ?>
                                                    No Image
                                                <?php endif; ?>
                                            </td>
                                            <td width="100">
                                                <center>
                                                    <a title="Edit" href="update_row_material.php?id=<?= $p['id']; ?>"><i class="fa fa-edit"></i></a>&nbsp;&nbsp;
                                                    <a title="Delete" onclick="return confirm('Are You Sure You Want To Delete?')" href="view_row_material.php?delname=<?= urlencode($p['name']); ?>"><i class="delete fa-solid fa-trash"></i></a>
                                                </center>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        const table = $('#myTable').DataTable({
            paging: false,
            info: false,
            searching: true,
            columnDefs: [{ targets: [1], searchable: true }]
        });

        $('#productFilter').on('change', function() {
            table.column(1).search(this.value).draw();
        });
    });
</script>
</body>
</html>

<?php
if (isset($_GET['d']) && $_GET['d'] == 1) {
    echo "<script>alert('Record Deleted Successfully!!!');</script>";
}
if (isset($_GET['u']) && $_GET['u'] == 1) {
    echo "<script>alert('Record Updated Successfully!!!');</script>";
}
ob_flush();
?>
