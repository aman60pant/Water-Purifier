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
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
    <!-- Custom styles for this template -->
    <link href="css/simple-sidebar.css" rel="stylesheet">
    <!--custom css-->
    <link href="css/custom-1.css" rel="stylesheet">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>


    <style>
      
/* Enable vertical scrolling, disable horizontal scrolling */
.table-responsive {
    max-height: 500px; /* adjust as needed */
    overflow-y: auto;
    overflow-x: hidden;
}

/* Prevent word break inside table cells */
table td, table th {
    white-space: normal !important; /* Allows wrapping */
    word-wrap: break-word;
}

/* Optional: Make sure images don't overflow */
table img {
    max-width: 100%;
    height: auto;
}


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
                                <div class="table-responsive">
                                    <div class="row">
                                        <div class="col-lg-12 col-xl-12 mb-3">
                                            <select id="productSelect" class="col-6 form-control" onchange="filterTable()">
                                                <option value="">All Products</option>
                                                <?php
                                                // Fetch all product names from the database for the dropdown
                                                $query = "SELECT DISTINCT product_name FROM product_list";
                                                $result = mysqli_query($con, $query);
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo "<option value='" . $row['product_name'] . "'>" . $row['product_name'] . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Ensure you have the ID for the table for the filtering script to work -->
                                    <table class="table table-bordered table-hover main_table" id="myTable" width="100%">
                                        <thead>
                                            <tr>
                                                <th>Id</th>
                                                <th>Product Name</th>
                                                <th>Product Price</th>
                                                <th>Product Description</th>
                                                <th>Product Image</th>
                                                <th>
                                                    <center>Action</center>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query = "SELECT * FROM `product_list` ORDER BY id DESC";
                                            $rs_result = mysqli_query($con, $query);
                                            $j = 1;
                                            while ($row = mysqli_fetch_array($rs_result)) {
                                                $id = $row['id'];
                                                $product_name = $row['product_name'];
                                                $product_price = $row['product_price'];
                                                $product_description = $row['product_description'];
                                                $image = $row['product_image'];
                                            ?>
                                                <tr>
                                                    <td><?php echo $j; ?></td>
                                                    <td><?php echo $product_name; ?></td>
                                                    <td>₹<?php echo $product_price; ?></td>
                                                    <td><?php echo $product_description; ?></td>
                                                    <td>
                                                        <img src="product-image/<?php echo $image; ?>" width="50" height="50" class="rounded-circle">
                                                    </td>
                                                    <td width="100">
                                                        <center>
                                                            <a title="Edit" href="update_product_list.php?id=<?php echo $id; ?>"><i class="fa-regular fa-pen-to-square edit"></i></a> |
                                                            <a title="Delete" onclick="return confirm('Are You Sure You Want To Delete?')" href="view-product-list.php?del=<?php echo $id; ?>"><i class="delete fa-solid fa-trash"></i></a>
                                                        </center>
                                                    </td>
                                                </tr>
                                            <?php $j++; } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- End of Page Content -->
            <!-- End of Page Content -->
        </div>
        <!-- /#page-content-wrapper -->
    </div>
     <!-- Bootstrap core JavaScript -->
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- javascript for data table -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.js"></script>
    <script>
        function filterTable() {
            var productSelect = document.getElementById("productSelect");
            var selectedProduct = productSelect.value.toLowerCase(); // Get the selected product
            var table = document.getElementById("myTable");
            var rows = table.getElementsByTagName("tr");

            // Loop through each table row (excluding the header)
            for (var i = 1; i < rows.length; i++) {
                var cells = rows[i].getElementsByTagName("td");
                var productName = cells[1] ? cells[1].textContent.toLowerCase() : '';

                if (selectedProduct === "" || productName.includes(selectedProduct)) {
                    rows[i].style.display = ""; // Show row
                } else {
                    rows[i].style.display = "none"; // Hide row
                }
            }
        }

     
    </script>


</body>

</html>
<?php
if (isset($_GET['del'])) {
    $id = $_GET["del"];

    // Step 1: Get the image filename from DB
    $getImage = mysqli_query($con, "SELECT product_image FROM product_list WHERE id = '$id'");
    if ($getImage && mysqli_num_rows($getImage) > 0) {
        $row = mysqli_fetch_assoc($getImage);
        $imageName = $row['product_image'];

        // Step 2: Delete the image file from folder
        $imagePath = 'product-image/' . $imageName;
        if (file_exists($imagePath)) {
            unlink($imagePath); // deletes the file
        }
    }

    // Step 3: Delete the database record
    $d = "DELETE FROM product_list WHERE id = '$id'";
    $del = mysqli_query($con, $d);

    if ($del) {
        header("location:view-product-list.php?d=1");
        exit();
    }
}
?>

<?php
if (isset($_GET['d'])) {
    if ($_GET['d'] == 1) {
?>
<script>
alert("Record Deleted Successfully!!!");
</script>
<?php
    }
}
?>
<?php
if (isset($_GET['u'])) {
    if ($_GET['u'] == 1) {
?>
<script>
alert("Record Updated Successfully!!!");
</script>
<?php
    }
}
?>
<?php
ob_flush();
?>