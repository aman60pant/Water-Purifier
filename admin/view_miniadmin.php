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
        .suspend-button {
            background-color: #e74c3c; /* Red color */
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            font-family: Arial, sans-serif;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .suspend-button:hover {
            text-decoration: none;
            color: white;
            background-color: #c0392b; /* Darker red on hover */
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
                                    View &nbsp;<i class="fa-solid fa-arrow-right-arrow-left"></i>&nbsp; Sub-Admin
                                </h4>
                            </div>
                            <div class="row pt-5 px-5 ">
                                <!-- Filter by Role -->
<div class="col-6 d-flex justify-content-start mb-3">
    <select id="roleFilter" class="form-control" style="width: 250px;">
        <option value="">All Roles</option>
        <?php
        $roleQuery = "SELECT DISTINCT role FROM miniadmin_tb WHERE TRIM(role) != '' ORDER BY role ASC";
        $roleResult = mysqli_query($con, $roleQuery);
        while ($row = mysqli_fetch_assoc($roleResult)) {
            echo '<option value="' . htmlspecialchars($row['role']) . '">' . htmlspecialchars($row['role']) . '</option>';
        }
        ?>
    </select>
</div>

                               <!-- Filter by Name -->
<div class="col-6 d-flex justify-content-end mb-3">
    <select id="nameFilter" class="form-control" style="width: 250px;">
        <option value="">All Names</option>
        <?php
        $nameQuery = "SELECT DISTINCT name FROM miniadmin_tb WHERE TRIM(role) != '' ORDER BY name ASC";
        $nameResult = mysqli_query($con, $nameQuery);
        while ($row = mysqli_fetch_assoc($nameResult)) {
            echo '<option value="' . htmlspecialchars($row['name']) . '">' . htmlspecialchars($row['name']) . '</option>';
        }
        ?>
    </select>
</div>


                            </div>
                                <div class="box-3 py-5 px-5">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover main_table" id="myTable" width="100%">
                                            <thead>
                                                <tr>
                                                    <th>Id</th>
                                                    <th>Name</th>
                                                    <th>Phone No.</th>
                                                    <th>Password</th>

                                                    <th>Role</th>
                                                    <th>Image</th>
                                                    <th>
                                                        <center>Action</center>
                                                    </th>
                                                    <th><center>Block/Unblock</center></th> <!-- ✅ NEW COLUMN -->
                                                    <th>
                                                        <center>Suspend</center>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM `miniadmin_tb` 
                                           WHERE TRIM(phone) != '' 
                                             AND TRIM(password) != '' 
                                             AND TRIM(role) != '' 
                                           ORDER BY id DESC";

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

                                                    // Default image paths
                                                    $defaultMaleImage = "img/male_user.png";
                                                    $defaultFemaleImage = "img/female_user.jpg";

                                                    // Image handling with file existence check
                                                    if (empty($image)) {
                                                        if ($title == 'Mr.') {
                                                            $image = $defaultMaleImage;
                                                        } elseif ($title == 'Mरु.' || $title == 'Ms.') {
                                                            $image = $defaultFemaleImage;
                                                        } else {
                                                            $image = $defaultMaleImage;
                                                        }
                                                    } else {
                                                        $imagePath = "./" . $image;
                                                        if (file_exists($imagePath)) {
                                                            $image = $imagePath;
                                                        } else {
                                                            if ($title == 'Mr.') {
                                                                $image = $defaultMaleImage;
                                                            } elseif ($title == 'Mरु.' || $title == 'Ms.') {
                                                                $image = $defaultFemaleImage;
                                                            } else {
                                                                $image = $defaultMaleImage;
                                                            }
                                                        }
                                                    }
                                                ?>
                                                    <tr>
                                                        <td><?php echo $j; ?></td>
                                                        <td><?php echo $name; ?></td>
                                                        <td><?php echo $phone; ?></td>
                                                        <td><?php echo $password; ?></td>

                                                        <td><?php echo $role; ?></td>
                                                        <td>
                                                            <img src="<?php echo $image; ?>" width="50" height="50" class="rounded-circle">
                                                        </td>
                                                        <!-- <td width="100">
                                                            <center>
                                                                <a title="Edit" href="update_miniadmin.php?id=<?php echo $id; ?>">
                                                                    <i class="fa-regular fa-pen-to-square edit"></i>
                                                                </a> |
                                                               
                                                            </center>
                                                        </td>
                                                        <td width="100">
                                                            <center>
                                                            <a class="suspend-button"     title="Delete" onclick="return confirm('Are You Sure You Want To Delete?')" href="view_miniadmin.php?del=<?php echo $id; ?>">
                                                               Suspend
                                                            </a>
                                                               
                                                            </center>
                                                        </td> -->












                                                        <td width="100">
    <center>
        <a title="Edit" href="update_miniadmin.php?id=<?php echo $id; ?>">
            <i class="fa-regular fa-pen-to-square edit"></i>
        </a>
    </center>
</td>

<td width="100">
    <center>
        <?php if ($row['status'] == 1): ?>
            <a class="btn btn-success btn-sm" href="view_miniadmin.php?unblock_id=<?php echo $id; ?>" onclick="return confirm('Are you sure you want to unblock this user?')">Unblock</a>
        <?php else: ?>
            <a class="btn btn-warning btn-sm" href="view_miniadmin.php?block_id=<?php echo $id; ?>" onclick="return confirm('Are you sure you want to block this user?')">Block</a>
        <?php endif; ?>
    </center>
</td>

<td width="100">
    <center>
        <a class="suspend-button" title="Delete" onclick="return confirm('Are You Sure You Want To Delete?')" href="view_miniadmin.php?del=<?php echo $id; ?>">
            Suspend
        </a>
    </center>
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
        var table = $('#myTable').DataTable({
            "bLengthChange": false
        });

        // Filter by Name (column 1)
        $('#nameFilter').on('change', function () {
            let val = $.fn.dataTable.util.escapeRegex($(this).val());
            table.column(1).search(val ? '^' + val + '$' : '', true, false).draw();
        });

        // Filter by Role (column 4)
        $('#roleFilter').on('change', function () {
            let val = $.fn.dataTable.util.escapeRegex($(this).val());
            table.column(4).search(val ? '^' + val + '$' : '', true, false).draw();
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






// update code started - neeraj

// Block sub-admin
if (isset($_GET['block_id'])) {
    $id = $_GET['block_id'];
    $block = mysqli_query($con, "UPDATE miniadmin_tb SET status = 1 WHERE id = '$id'");
    if ($block) {
        echo "<script>alert('User Blocked Successfully!'); window.location.href='view_miniadmin.php';</script>";
        exit();
    }
}

// Unblock sub-admin
if (isset($_GET['unblock_id'])) {
    $id = $_GET['unblock_id'];
    $unblock = mysqli_query($con, "UPDATE miniadmin_tb SET status = 0 WHERE id = '$id'");
    if ($unblock) {
        echo "<script>alert('User Unblocked Successfully!'); window.location.href='view_miniadmin.php';</script>";
        exit();
    }
}


// ended neeraj



?>