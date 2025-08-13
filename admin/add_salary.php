<?php
ob_start();
session_start();

if (!$_SESSION['u']) {
    header('location:login.php');
}

include("config/connection.php");

// Get distinct names from miniadmin_tb
$nameOptionsQuery = "SELECT DISTINCT name FROM miniadmin_tb ORDER BY name ASC";
$nameOptionsResult = mysqli_query($con, $nameOptionsQuery);
?>

<?php
if (isset($_GET['role']))
    $role = $_GET['role'];

if (isset($_POST['post'])) {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $phone = mysqli_real_escape_string($con, $_POST['mobile']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['pass']);
    $role = mysqli_real_escape_string($con, $_POST['role']);
    $address = isset($_POST['address']) ? mysqli_real_escape_string($con, $_POST['address']) : '';
    $salary = preg_replace('/\D/', '', $_POST['salary']);
    $commission = preg_replace('/\D/', '', $_POST['commission']);




    $insert = "INSERT INTO miniadmin_tb 
        (title, name, phone, email, password, address, role, image, salary, commission) 
        VALUES 
        ('$title', '$name', '$phone', '$email', '$password', '$address', '$role', " .
        ($targetFilePath ? "'$targetFilePath'" : "NULL") . ", '$salary', '$commission')";

    if (mysqli_query($con, $insert)) {
        header("location:add_salary.php?a=1&role=$role");
    } else {
        echo "Database Error: " . mysqli_error($con);
    }
}

if (isset($_GET['a']) && $_GET['a'] == 1) {
    echo "<script>alert('Salary Added..!!!!');</script>";
}

if (isset($_GET['d']) && $_GET['d'] == 1) {
    echo "<script>alert(\"Passwords Don't Match!! Try Again..!!\");</script>";
}

if (isset($_GET['d']) && $_GET['d'] == 3) {
    echo "<script>alert(\"Can't add salary! Username with same role already exists..!!\");</script>";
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
    <!-- Custom styles for this template -->
    <link href="css/simple-sidebar.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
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

        .tt3 {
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
            <div class="container-fluid px-5">
                <!--body-->
                <div class="row">
                    <!--head-->
                    <div class="col-lg-12 col-xl-12">
                        <div class="">

                        </div>
                    </div>
                    <!--./head-->
                    <div class="col-lg-12 col-xl-12 mt-5">
                        <br>
                        <div class="form_box">
                            <div class="card-header">
                                <h4 class="font-weight-bold card-tittle text-white">
                                    Add &nbsp;<i class="fa-solid fa-arrow-right-arrow-left"></i>&nbsp;Salary
                                    </h3>
                            </div>
                            <div class="box-3 py-5 px-5">
                            <form action="" method="post" autocomplete="off" enctype="multipart/form-data">
                                    <div class="row">
                                        <!-- Name Dropdown -->
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Name<span style="color:red"> *</span></label>
                                                <select class="form-control " name="name" required>
                                                    <option value="">-- Select Name --</option>
                                                    <?php while ($row = mysqli_fetch_assoc($nameOptionsResult)) { ?>
                                                        <option value="<?= htmlspecialchars($row['name']) ?>"><?= htmlspecialchars($row['name']) ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- Salary -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Salary (in रु.)<span style="color:red"> *</span></label>
                                                <input type="text" class="input form-control " name="salary" required
                                                    placeholder="Enter Salary"
                                                    oninput="this.value=this.value.replace(/[^0-9]/g,'');" />
                                            </div>
                                        </div>

                                        <!-- Commission -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Commission per Product (in रु.)<span style="color:red"> *</span></label>
                                                <input type="text" class="input form-control tt" name="commission" 
                                                    placeholder="Enter Commission"
                                                    oninput="this.value=this.value.replace(/[^0-9]/g,'');" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12 mb-4">
                                            <button type="submit" name="post" class="submit_btn">ADD SALARY</button>
                                        </div>
                                    </div>
                                </form>

                                <!--form1-->
                                <div class="col-lg-12 col-xl-12">

                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
                <!--12-->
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

 

    <!-- Image -->
    
    <!-- Image -->

</body>

</html>
<?php
ob_flush();
?>