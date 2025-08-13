<?php
ob_start();
session_start();
error_reporting(0);
if (!isset($_SESSION['u'])) {
    header('location:login.php');
    exit();
}

include("config/connection.php");

// Fetch user details based on the logged-in username
$username = $_SESSION['u'];
$query = "SELECT * FROM login WHERE username = '$username'";
$run = mysqli_query($con, $query);
$user = mysqli_fetch_array($run);

if ($user) {                                        
    $dbusername = $user['username'];
    $dbpassword = $user['password']; // This is the hashed password
}

if (isset($_POST['b1'])) {
    $opassword1 = $_POST['opassword'];
    $npassword1 = $_POST['npassword'];

    // Hash the old password for comparison
    $hashed_opassword = md5($opassword1);

    if ($hashed_opassword == $dbpassword) {
        // Hash the new password before storing
        $hashed_npassword = md5($npassword1);
        $id = $user['id']; // Get the user ID

        $query = "UPDATE `login` SET `password` = '$hashed_npassword' WHERE `id` = '$id'";
        if (mysqli_query($con, $query)) {
            header("location:login.php?change=3");
            exit();
        } else {
            echo "<script>alert('Please Try again');</script>";
        }
    } else {
        echo "<script>alert('Old Password did not match');</script>";
    }
}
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
    <link href="css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom styles for this template -->
    <link href="css/simple-sidebar.css" rel="stylesheet">

    <!--custom css-->
    <link href="css/custom-1.css" rel="stylesheet">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="js/cities.js"></script>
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
    </style>
    <style>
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
    </style>
</head>

<body>

    <div class="d-flex" id="wrapper">

        <!-- Sidebar -->
        <?php include("include/sidebar.php");?>
        <!-- End of Sidebar -->

        <!-- Page Content -->
        <div id="page-content-wrapper">

            <!-- Topbar -->
            <?php include("include/topbar.php");?>
            <!-- End of Topbar -->

            <!-- Begin Page Content -->
            <div class="container-fluid">
                <!--body-->
                <div class="row">
                    <div class="col-lg-12 col-xl-12 mt-5">
                        <br>
                        <div class="form_box">
                            <div class="card-header">
                                <h4 class="font-weight-bold card-tittle text-white">
                                    Change &nbsp;<i class="fa-solid fa-arrow-right-arrow-left"></i>&nbsp; Password
                                    </h3>
                            </div>
                            <div class="box-3 py-5 px-5">
                                <form action="" method="post" enctype="multipart/form-data" autocomplete="off">
                                    <div class="col-lg-12">
                                        <div class="form-group ">
                                            <label>Username</label>
                                            <input class="input form-control tt" type="text"
                                                value="<?php echo $dbusername; ?>" readonly />
                                        </div>
                                        <!--form-group-->
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group ">
                                            <label>Old Password</label>
                                            <input class="input form-control tt" type="text" name="opassword"
                                                placeholder="Enter old Password" />
                                        </div>
                                        <!--form-group-->
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group ">
                                            <label>New Password</label>
                                            <input class="input form-control tt" type="text" name="npassword"
                                                placeholder="Enter New Password" />
                                        </div>
                                        <!--form-group-->
                                    </div>
                                    <div class="clearfix"></div>

                                    <div class="clearfix"></div>
                                    <div class="col-lg-12 reg-btn mb-4">
                                        <button type="submit" name="b1" class="submit_btn">Change</button>
                                    </div>
                                    <div class="clearfix"></div>
                                </form>
                                <!--form1-->
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--6-->
            </div>
            <!--row2-->
            <!--page matter-->
        </div>
        <!-- /.container-fluid -->
    </div>
    <!-- /#page-content-wrapper -->

    </div>
    <!-- /#wrapper -->

    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>


</body>

</html>


<?php
 if(isset($_GET['a'])){
 if($_GET['a']==1)
 {
 ?>
<script>
alert("Company is successfully Registered..");
</script>
<?php
 }
 }
 ?>
<?php
 ob_flush();
 ?>