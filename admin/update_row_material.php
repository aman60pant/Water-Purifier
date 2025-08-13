<?php
ob_start();
session_start();
if (!$_SESSION['u']) {
    header('location:login.php');
}
include("config/connection.php");

// Initialize variables
$id = '';
$storekeeper_Id = '';
$storekeeperName = '';
$product_name = '';
$product_description = '';
$product_price = '';
$product_datetime = '';
$venderName = '';
$product_image = '';

// Fetch existing product details
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $q = "SELECT * FROM buyrawmaterialproduct WHERE id='$id'";
    $run = mysqli_query($con, $q);
    if (mysqli_num_rows($run) > 0) {
        $row = mysqli_fetch_array($run);
        $id = $row['id'];
        $storekeeper_Id = $row['storekeeper_Id'];
        $storekeeperName = $row['storekeeperName'];
        $product_name = $row['product_name'];
        $product_description = $row['product_description'];
        $product_price = $row['product_price'];
        $product_datetime = date('Y-m-d\TH:i', strtotime($row['currentdate']));
        $venderName = $row['venderName'];
        $product_image = $row['product_image'];
    } else {
        echo "No record found!";
        exit;
    }
}

// Handle form submission
if (isset($_POST['post'])) {
    $product_name = mysqli_real_escape_string($con, $_POST['product_name']);
    $product_price = mysqli_real_escape_string($con, $_POST['product_price']);
    $product_description = mysqli_real_escape_string($con, $_POST['product_description']);
    $product_datetime = mysqli_real_escape_string($con, $_POST['product_datetime']);
    $id = mysqli_real_escape_string($con, $_POST['id']);

    if (!empty($_FILES["product_image"]["name"])) {
        $originalImageName = basename($_FILES["product_image"]["name"]);
        $targetFilePath = "product-image/" . $originalImageName;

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

        $sql = "UPDATE `buyrawmaterialproduct` SET 
            `product_name`='$product_name',
            `product_price`='$product_price',
            `product_description`='$product_description',
            `currentdate`='$product_datetime',
            `product_image`='product-image/$originalImageName' 
            WHERE `id`='$id'";
    } else {
        $sql = "UPDATE `buyrawmaterialproduct` SET 
            `product_name`='$product_name',
            `product_price`='$product_price',
            `product_description`='$product_description',
            `currentdate`='$product_datetime'
            WHERE `id`='$id'";
    }

    $run = mysqli_query($con, $sql);
    if ($run) {
        header("location:view_row_material.php?u=1");
        exit;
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
    <title>Admin - Panel</title>

    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/simple-sidebar.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="css/custom-1.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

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

        .tt2,
        .tt3 {
            width: 102%;
            height: 45px;
            padding-left: 5px;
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
        <?php include("include/sidebar.php"); ?>

        <div id="page-content-wrapper">
            <?php include("include/topbar.php"); ?>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-xl-12 mt-5"><br>
                        <div class="form_box">
                            <div class="card-header">
                                <h4 class="font-weight-bold card-tittle text-white">
                                    Update &nbsp;<i class="fa-solid fa-arrow-right-arrow-left"></i>&nbsp; Product List
                                </h4>
                            </div>

                            <div class="box-3 py-5 px-5">
                                <form action="" method="post" enctype="multipart/form-data" autocomplete="off">
                                    <input type="hidden" name="id" value="<?= $id ?>">

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Storekeeper ID<span style="color:red"> *</span></label>
                                                <input class="form-control tt" type="text" name="storekeeper_Id"
                                                    value="<?= $storekeeper_Id ?>" readonly />
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Storekeeper Name<span style="color:red"> *</span></label>
                                                <input class="form-control tt" type="text" name="storekeeperName"
                                                    value="<?= $storekeeperName ?>" readonly />
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Vender Name<span style="color:red"> *</span></label>
                                                <input class="form-control tt" type="text" name="venderName"
                                                    value="<?= $venderName ?>" readonly />
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Product Name<span style="color:red"> *</span></label>
                                                <input class="form-control tt" type="text" name="product_name"
                                                    value="<?= $product_name ?>" required />
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Product Price</label>
                                                <input class="form-control tt" type="text" name="product_price"
                                                    value="<?= $product_price ?>" />
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Product List Date & Time</label>
                                                <input class="form-control tt" type="datetime-local"
                                                    name="product_datetime" value="<?= $product_datetime ?>" />
                                            </div>
                                        </div>
                                        <div class="col-lg-5">
                                            <div class="form-group">
                                                <label>Product Description</label>
                                                <textarea class="form-control tt" name="product_description" rows="4"
                                                    required><?= htmlspecialchars($product_description) ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-5">
                                            <div class="form-group">
                                                <label>Product Image Upload<span style="color:red"> *</span></label>
                                                <input class="form-control" style="height: 42px;" type="file"
                                                    name="product_image" id="imageInput" accept="image/*" />
                                                <img id="imagePreview" src="./<?= $product_image ?>" width="100"
                                                    height="80" class="rounded-circle mt-2" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12 mb-4">
                                            <button type="submit" name="post" class="submit_btn">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script>
        document.getElementById('imageInput').addEventListener('change', function (event) {
            const [file] = this.files;
            if (file) {
                document.getElementById('imagePreview').src = URL.createObjectURL(file);
            }
        });
    </script>
</body>
</html>
<?php ob_flush(); ?>
