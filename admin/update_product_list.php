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
if (isset($_GET['id']))
    $id = $_GET['id'];
$q = "SELECT * from product_list where id='$id'";
$run = mysqli_query($con, $q);
while ($row = mysqli_fetch_array($run)) {
    $product_name = $row['product_name'];
    $product_price = $row['product_price'];
    $product_titile = $row['product_titile'];
    $product_description = $row['product_description'];
    $product_list_date = $row['product_list_date'];
    $product_image = $row['product_image'];
}
?>

<?php
if (isset($_POST['post'])) {

    $product_name = mysqli_real_escape_string($con, $_POST['product_name']);
    $product_price = mysqli_real_escape_string($con, $_POST['product_price']);
    $product_title = mysqli_real_escape_string($con, $_POST['product_title']);
    $product_description = mysqli_real_escape_string($con, $_POST['product_description']);
    $product_list_date = mysqli_real_escape_string($con, $_POST['product_list_date']);

// Check if new image is uploaded
if (!empty($_FILES['product_image']['name'])) {
    $image_name = $_FILES['product_image']['name'];
    $image_tmp = $_FILES['product_image']['tmp_name'];
    $upload_folder = 'product-image/';

    if (!file_exists($upload_folder)) {
        mkdir($upload_folder, 0777, true);
    }

    move_uploaded_file($image_tmp, $upload_folder . $image_name);

        // Update with new image
        $sql = "UPDATE `product_list` SET 
            `product_name`='$product_name',
            `product_price`='$product_price',
            `product_titile`='$product_title',
            `product_description`='$product_description',
            `product_list_date`='$product_list_date',
            `image`='$image_name' 
            WHERE `id`='$id'";
    } else {
        // Update without changing image
        $sql = "UPDATE `product_list` SET 
            `product_name`='$product_name',
            `product_price`='$product_price',
            `product_titile`='$product_title',
            `product_description`='$product_description',
            `product_list_date`='$product_list_date'
            WHERE `id`='$id'";
    }

    $run = mysqli_query($con, $sql);
    if ($run) {
        header("location:view-product-list.php?u=1");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($con);
    }
}
?>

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
            <div class="container-fluid">
                <!--body-->
                <div class="row">
                    <div class="col-lg-12 col-xl-12 mt-5">
                        <br>
                        <div class="form_box">
                            <div class="card-header">
                                <h4 class="font-weight-bold card-tittle text-white">
                                    Update &nbsp;<i class="fa-solid fa-arrow-right-arrow-left"></i>&nbsp; Product List
                                    </h3>
                            </div>
                            <div class="box-3 py-5 px-5">
                                <form action="" method="post" enctype="multipart/form-data" autocomplete="off">

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group ">
                                                <label>Product Name<span style="color:red"> *</span></label>
                                                <input class="input form-control tt" type="text" name="product_name"
                                                    value="<?= $product_name ?>" placeholder="Enter Name" />
                                            </div>
                                            <!--form-group-->
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group ">
                                                <label>Product Price</label>
                                                <input class="input form-control tt" type="text" name="product_price"
                                                    value="<?= $product_price ?>" placeholder="Enter Product Price" />
                                            </div>
                                            <!--form-group-->
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group ">
                                                <label>Product Title</label>
                                                <input class="input form-control tt" type="text" name="product_title"
                                                    placeholder="Enter Product Title" value="<?= $product_titile ?>" />
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="form-group ">
                                                <label>Product List Date</label>
                                                <input class="input form-control tt" type="date"
                                                    name="product_list_date" value="<?= $product_list_date ?>"
                                                    placeholder=" Enter Product List
                                                    Date" />
                                            </div>
                                            <!--form-group-->
                                        </div>


                                        <div class="col-lg-5">
                                            <div class="form-group">
                                                <label>Product Description</label>
                                                <textarea class="form-control tt" name="product_description" rows="4"
                                                    placeholder="Enter Product Description" required>
<?php echo isset($product_description) ? htmlspecialchars($product_description) : ''; ?>
</textarea>

                                            </div>
                                        </div>

                                        <div class="col-lg-5">
                                            <div class="form-group">
                                                <label>Product Image Upload<span style="color:red"> *</span></label>
                                                <input class="form-control" style="height: 42px;" type="file"
                                                    name="product_image" id="imageInput" accept="image/*" />

                                                <!-- Preview image (initial load from PHP) -->
                                                <img id="imagePreview" src="product-image/<?= $product_image ?>"
                                                    width="100" height="80" class="rounded-circle mt-2" />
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