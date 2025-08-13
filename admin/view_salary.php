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
    <title>Admin - Panel</title>

    <!-- CSS Files -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
    <link href="css/simple-sidebar.css" rel="stylesheet">
    <link href="css/custom-1.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <!-- JS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <style>
        .text-1 {
            color: #fff;
            padding: 13px;
            font-weight: 500;
            font-size: 13px;
            background: #337ab7;
            margin: 0;
        }

        .box-1 {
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
                                    View &nbsp;<i class="fa-solid fa-arrow-right-arrow-left"></i>&nbsp; Salary
                                </h4>
                            </div>
                            <div class="box-3 py-5 px-5">
                                <!-- Search bar with dropdown -->
<div class="d-flex justify-content-end mb-3">
    <select id="nameFilter" class="form-control" style="width: 250px;">
        <option value="">All Names</option>
        <?php
        // Fetch unique names for the dropdown
        $nameQuery = "SELECT DISTINCT name FROM miniadmin_tb WHERE TRIM(salary) != '' ORDER BY name ASC";
        $nameResult = mysqli_query($con, $nameQuery);
        while ($row = mysqli_fetch_assoc($nameResult)) {
            echo '<option value="' . htmlspecialchars($row['name']) . '">' . htmlspecialchars($row['name']) . '</option>';
        }
        ?>
    </select>
</div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover main_table" id="myTable" width="100%">
                                        <thead>
                                            <tr>
                                                <th>Id</th>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Salary</th>
                                                <th>Commission</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                          $query = "SELECT * FROM `miniadmin_tb` WHERE TRIM(salary) != '' ORDER BY current_date DESC";


                                            $rs_result = mysqli_query($con, $query);
                                            $j = 1;
                                            while ($row = mysqli_fetch_array($rs_result)) {
                                                $id = $row['id'];
                                                $title = $row['title'];
                                                $name = $row['name'];
                                                $phone = $row['phone'];
                                                $password = $row['password'];
                                                $salary = $row['salary'];
                                                $commission = $row['commission'];
                                                $role = $row['role'];
                                                $image = $row['image'];


                                                // Default commission
                                                if (empty($commission)) {
                                                    $commission = "0.00";
                                                }


                                            ?>
                                                <tr>
                                                    <td><?php echo $j; ?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($row['current_date'])); ?></td>

                                                    <td><?php echo $name; ?></td>
                                                    <td><?php echo $salary; ?></td>
                                                    <td><?php echo $commission; ?></td>



                                                    </td>
                                                </tr>
                                            <?php
                                                $j++;
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div> <!-- End of Page Content -->
        </div> <!-- /#page-content-wrapper -->
    </div> <!-- /#wrapper -->

    <!-- Bootstrap core JavaScript -->
    <!-- jQuery (only once) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap Bundle -->
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
</body>
<script>
    $(document).ready(function () {
        // Initialize DataTable
        var table = $('#myTable').DataTable({
            "bLengthChange": false
        });

        // Name filter dropdown
        $('#nameFilter').on('change', function () {
            var selectedName = $(this).val();
            if (selectedName) {
                table.column(2).search('^' + selectedName + '$', true, false).draw(); // Exact match
            } else {
                table.column(2).search('').draw(); // Reset filter
            }
        });
    });
</script>

</html>

<?php
// Delete sub-admin
if (isset($_GET['del'])) {
    $id = $_GET["del"];

    // Step 1: Get the image filename
    $getImage = mysqli_query($con, "SELECT image FROM miniadmin_tb WHERE id = '$id'");
    if ($getImage && mysqli_num_rows($getImage) > 0) {
        $row = mysqli_fetch_assoc($getImage);
        $imageName = $row['image'];

        // Step 2: Delete image file
        $imagePath = 'image-subadmin/' . $imageName;
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    // Step 3: Delete record
    $d = "DELETE FROM miniadmin_tb WHERE id = '$id'";
    $del = mysqli_query($con, $d);

    if ($del) {
        header("location:view_miniadmin.php?d=1");
        exit();
    }
}

// Alert for delete
if (isset($_GET['d']) && $_GET['d'] == 1) {
    echo '<script>alert("Record Deleted Successfully!!!");</script>';
}

// Alert for update
if (isset($_GET['u']) && $_GET['u'] == 1) {
    echo '<script>alert("Record Updated Successfully!!!");</script>';
}

ob_flush();
?>