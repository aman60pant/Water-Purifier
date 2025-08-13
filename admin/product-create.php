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
if (isset($_GET['role']))
    $role = $_GET['role'];
?>

<?php
if (isset($_POST['post'])) {

    // Escape form values
    $product_name = mysqli_real_escape_string($con, $_POST['product_name']);
    $product_price = mysqli_real_escape_string($con, $_POST['product_price']);
   
    $product_description = mysqli_real_escape_string($con, $_POST['product_description']);
   
    // $product_image = mysqli_real_escape_string($con, $_POST['product_image']);

    // Image upload
    $targetDir = "product-image/";
    $imageName = basename($_FILES["product_image"]["name"]);
    $uniqueImageName = time() . '_' . $imageName; // unique image name
    $targetFilePath = $targetDir . $uniqueImageName;

    $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($imageFileType, $allowedTypes)) {
        echo "Only JPG, JPEG, PNG & GIF files are allowed.";
        exit();
    }

    if (!move_uploaded_file($_FILES["product_image"]["tmp_name"], $targetFilePath)) {

        echo "Image upload failed.";
        exit();
    }

    // Store only the filename in DB
    $product_image = mysqli_real_escape_string($con, $uniqueImageName);

    // Insert only image filename (NOT full path)
    $insert = "INSERT INTO product_list 
        (product_name, product_price, product_description, product_image) 
        VALUES 
        ('$product_name', '$product_price', '$product_description', '$product_image')";

    if (mysqli_query($con, $insert)) {
        header("location:product-create.php?a=1&role=$role");
    } else {
        echo "Database Error: " . mysqli_error($con);
    }
}
?>


<?php
if (isset($_GET['a'])) {
    if ($_GET['a'] == 1) {
?>
<script>
alert("Product Create Successfully..!!!!");
</script>
<?php
    }
}
?>
<?php
if (isset($_GET['d'])) {
    if ($_GET['d'] == 1) {
?>
<script>
alert("Passwords Don't Match!! Try Again..!!");
</script>
<?php
    }
}
?>
<?php
if (isset($_GET['d'])) {
    if ($_GET['d'] == 3) {
?>
<script>
alert("Can't create.! Username with same role already exists..!!");
</script>
<?php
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
    textarea {
    resize: none; /* Prevents resizing */
    /* Fixed height */
    font-size: 16px; /* Ensures text is visible and readable */
    padding: 10px; /* Adds some padding for better visual appearance */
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
                                    Create &nbsp;<i class="fa-solid fa-arrow-right-arrow-left"></i>&nbsp;Product List
                                    </h3>
                            </div>
                            <div class="box-3 py-5 px-5">
                                <form action="" method="post" autocomplete="off" enctype="multipart/form-data">

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group ">
                                                <label>Product Name<span style="color:red"> *</span></label>
                                                <input class="input form-control tt" type="text" name="product_name"
                                                    placeholder="Enter Name" required />
                                            </div>
                                            <!--form-group-->
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group ">
                                                <label>Product Price</label>
                                                <input class="input form-control tt" type="text" name="product_price"
                                                    placeholder="Enter Product Price" required />
                                            </div>
                                            <!--form-group-->
                                        </div>
                                      


                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Product Description</label>
                                                <textarea class="form-control tt" name="product_description" rows="4"
                                                    placeholder="Enter Product Description" required></textarea>
                                            </div>
                                        </div>

                                        <!-- Image Upload -->
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Product Image Upload<span style="color:red"> *</span>  <small class="text-muted d-block mt-1">Only JPG, JPEG, PNG, and GIF formats allowed</small></label>
                                                <input class="form-control" style="height: 42px;" type="file"
                                                    name="product_image" id="imageInput" accept="image/*" />

                                                <!-- Preview image (hidden initially) -->
                                                <img id="imagePreview" width="50" height="50"
                                                    class="rounded-circle mt-2" style="display: none;" />
                                            </div>
                                        </div>

                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="row">
                                        <div class="col-lg-12 mb-4">
                                            <button type="submit" name="post" class="submit_btn">ADD Product
                                                List</button>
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
    document.getElementById('imageInput').addEventListener('change', function() {
        const [file] = this.files;
        const preview = document.getElementById('imagePreview');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'inline-block'; // Show image preview
        } else {
            preview.style.display = 'none'; // Hide if no file
        }
        []
    });
    </script>
    <!-- Image -->

</body>

</html>
<?php
ob_flush();
?>