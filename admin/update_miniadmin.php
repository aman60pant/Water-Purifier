<?php
ob_start();
session_start();
//error_reporting(0);
if (!$_SESSION['u']) {
	header('location:login.php');
}
include("config/connection.php");
?>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $q = "SELECT * FROM miniadmin_tb WHERE id='$id' LIMIT 1";
    $run = mysqli_query($con, $q);
    if ($row = mysqli_fetch_assoc($run)) {
        $name = $row['name'];
        $phone = $row['phone'];
        $email_id = $row['email'];
        $password = $row['password'];
        $address = $row['address'];
        $image = $row['image'];
        $role = $row['role'];
    }
}
?>

<?php
if (isset($_POST['post'])) {

	$name = mysqli_real_escape_string($con, $_POST['name']);
	$mobile = mysqli_real_escape_string($con, $_POST['mobile']);
	$address = mysqli_real_escape_string($con, $_POST['address']);
	$email = mysqli_real_escape_string($con, $_POST['email']);
	$password = mysqli_real_escape_string($con, $_POST['password']);

	// Check if new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $upload_folder = 'image-subadmin/';
    
        // Optional: Clean up image name if needed
        $image_name_clean = basename($image_name);
        if (strpos($image_name_clean, '_') !== false) {
            $image_name_clean = explode('_', $image_name_clean, 2)[1];
        }
    
        // Full path to store in DB
        $image_path = $upload_folder . $image_name_clean;
    
        // Create folder if not exists
        if (!file_exists($upload_folder)) {
            mkdir($upload_folder, 0777, true);
        }
    
        move_uploaded_file($image_tmp, $image_path);
    
        // Update with full path
       $role = mysqli_real_escape_string($con, $_POST['role']);
$sql = "UPDATE `miniadmin_tb` SET 
`name`='$name',
`phone`='$mobile',
`address`='$address',
`email`='$email',
`password`='$password',
`role`='$role',
`image`='$image_path' 
WHERE `id`='$id'";
    }
     else {
		$role = mysqli_real_escape_string($con, $_POST['role']);
$sql = "UPDATE `miniadmin_tb` SET 
`name`='$name',
`phone`='$mobile',
`address`='$address',
`email`='$email',
`password`='$password',
`role`='$role'
WHERE `id`='$id'";
	}

	$run = mysqli_query($con, $sql);
	if ($run) {
		header("location:view_miniadmin.php?u=1");
	} else {
		echo "Error: " . $sql . "<br>" . mysqli_error($con);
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
        padding: 0px;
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
            <div class="container-fluid">
                <!--body-->
                <div class="row">
                    <div class="col-lg-12 col-xl-12 mt-5">
                        <br>
                        <div class="form_box">
                            <div class="card-header">
                                <h4 class="font-weight-bold card-tittle text-white">
                                    Update &nbsp;<i class="fa-solid fa-arrow-right-arrow-left"></i>&nbsp; Sub Admin
                                    </h3>
                            </div>
                            <div class="box-3 py-5 px-5">
                                <form action="" method="post" enctype="multipart/form-data" autocomplete="off">

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group ">
                                                <label>Name<span style="color:red"> *</span></label>
                                                <input class="input form-control tt" type="text" name="name"
                                                    value="<?= $name ?>" placeholder="Enter Name" />
                                            </div>
                                            <!--form-group-->
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Phone No.</label>
                                                <input class="input form-control tt" type="number" name="mobile"
                                                    placeholder="Enter Phone No." value="<?= $phone ?>" />
                                            </div>
                                            <!--form-group-->
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Address</label>
                                                <input class="input form-control tt" type="text" name="address"
                                                    placeholder="Enter Address" value="<?= $address ?>" />
                                            </div>
                                            <!--form-group-->
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Email Id:</label>
                                                <input class="input form-control tt" type="email" name="email"
                                                    placeholder="Enter Email ID" value="<?= $email_id ?>" />
                                            </div>
                                            <!--form-group-->
                                        </div>
                                        <div class="col-lg-4">
                                             <label>Select Role<span style="color:red"> *</span></label>
    <select class="form-control tt" name="role" required>
        <option value="">Choose Sub-Admin Role</option>
        <option value="Office Admin" <?= ($role == 'Office Admin') ? 'selected' : '' ?>>Office Admin</option>
        <option value="Service" <?= ($role == 'Service') ? 'selected' : '' ?>>Service</option>
        <option value="Sales" <?= ($role == 'Sales') ? 'selected' : '' ?>>Sales</option>
        <option value="StoreKeeper" <?= ($role == 'StoreKeeper') ? 'selected' : '' ?>>StoreKeeper</option>
        <option value="Account" <?= ($role == 'Account') ? 'selected' : '' ?>>Account</option>
    </select>
                                        </div>
                                        <div class="col-lg-5">
                                            <div class="form-group position-relative">
                                                <label>Password<span style="color:red"> *</span></label>
                                                <button type="button" class="btn btn-danger" onclick="togglePassword()"
                                                    tabindex="-1">
                                                    Show
                                                </button>
                                                <div class="input-group">
                                                    <input class="input form-control tt" type="password" name="password"
                                                        id="passwordField" value="<?= $password ?>"
                                                        placeholder="Enter Password" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-5">
                                            <div class="form-group">
                                                <label>Image Upload<span style="color:red"> *</span></label>
                                                <input class="form-control" style="height: 42px;" type="file"
                                                    name="image" id="imageInput" accept="image/*" />

                                                <!-- Preview image (initial load from PHP) -->
                                                <img id="imagePreview" src="./<?= $image ?>" width="50" height="50"
                                                    class="rounded-circle mt-2" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="row">
                                        <div class="col-lg-12 mb-4">
                                            <button type="submit" name="post" class="submit_btn">Update</button>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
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

    <script>
    function togglePassword() {
        const passInput = document.getElementById("passwordField");
        const toggleBtn = event.target;

        if (passInput.type === "password") {
            passInput.type = "text";
            toggleBtn.textContent = "Hide";
        } else {
            passInput.type = "password";
            toggleBtn.textContent = "Show";
        }
    }
    </script>

    <!-- Image -->
    <script>
    document.getElementById('imageInput').addEventListener('change', function(
        event) {
        const [file] = this.files;
        if (file) {
            document.getElementById('imagePreview').src = URL
                .createObjectURL(file);
        }
    });
    </script>
    <!-- Image -->
</body>

</html>
<?php
ob_flush();
?>