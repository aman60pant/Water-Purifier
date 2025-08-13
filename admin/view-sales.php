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
    <link href="css/simple-sidebar.css" rel="stylesheet">
    <link href="css/custom-1.css" rel="stylesheet">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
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
            <div class="row mt-5">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5>Customer Details</h5>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-sm table-bordered table-hover" id="myTable">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Sales Manager ID</th>
                                        <th>Sales Manager Name</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                      
                                        <th>View More</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $customerQuery = "SELECT * FROM add_customer";
                                    $customerResult = mysqli_query($con, $customerQuery);
                                    while ($row = mysqli_fetch_assoc($customerResult)) {
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['salesmanagerId']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['salesmanagerName']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['address']) . '</td>';
                                       
                                        echo '<td><a href="customer_details.php?id=' . urlencode($row['id']) . '" class="btn btn-sm btn-info">View More</a></td>';
                                        echo '</tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Customer Table -->

        </div> <!-- /#page-content-wrapper -->
    </div> <!-- /#wrapper -->

    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.js"></script>
    <script>
        $(document).ready(function () {
            $('#myTable').DataTable();
        });
    </script>
</body>

</html>
