<?php
include('admin/config/connection.php');

// ======== Buy Raw Material Product ========
if (isset($_POST['submit2'])) {
    $storekeeperId = mysqli_real_escape_string($con, $_POST['storekeeperId']);
    $storekeeperName = mysqli_real_escape_string($con, $_POST['storekeeperName']);
    $product_name = mysqli_real_escape_string($con, $_POST['RawMaterialProduct']);
    $product_description = mysqli_real_escape_string($con, $_POST['product_description']);
    $product_price = mysqli_real_escape_string($con, $_POST['product_price']);
    $quantity = mysqli_real_escape_string($con, $_POST['quantity']);
    $venderName = mysqli_real_escape_string($con, $_POST['venderName']);
    $vendor_id = mysqli_real_escape_string($con, $_POST['vendor_id']);

    // Fetch vendor ID from vendor table based on vendor name
    $vendorQuery = "SELECT id FROM vendor WHERE vendor = '$venderName' LIMIT 1";
    $vendorResult = mysqli_query($con, $vendorQuery);

    if ($vendorResult && mysqli_num_rows($vendorResult) > 0) {
        $vendorRow = mysqli_fetch_assoc($vendorResult);
        $vendor_id = $vendorRow['id'];
    } else {
        echo "<script>alert('Error: Vendor not found.'); window.history.back();</script>";
        exit();
    }

    $currentDateTime = (new DateTime())->format('Y-m-d H:i:s');
    $total_price = $product_price * $quantity;

    // Handle image upload if provided
    $relativePath = '';
    if (!empty($_FILES['product_image']['name'])) {
        $uploadDirectory = "product-image/";
        $originalImageName = basename($_FILES["product_image"]["name"]);
        $relativePath = $uploadDirectory . $originalImageName;
        $targetFilePath = "./admin/" . $relativePath;

        $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($imageFileType, $allowedTypes)) {
            echo "<script>alert('Only JPG, JPEG, PNG & GIF files are allowed.'); window.history.back();</script>";
            exit();
        }

        if (!move_uploaded_file($_FILES["product_image"]["tmp_name"], $targetFilePath)) {
            echo "<script>alert('Image upload failed.'); window.history.back();</script>";
            exit();
        }
    }

    // Insert into buyrawmaterialproduct
    $insert = "INSERT INTO buyrawmaterialproduct 
        (storekeeper_Id, vendorId, storekeeperName, product_name, product_description, product_price, quantity, total_price, venderName, product_image, currentdate) 
        VALUES 
        ('$storekeeperId', '$vendor_id', '$storekeeperName', '$product_name', '$product_description', '$product_price', '$quantity', '$total_price', '$venderName', '$relativePath', '$currentDateTime')";

    $productName = $product_name;
    $status = 'buy';
    $date = date('Y-m-d');

    // Get total purchase and dispatch before insert
    $purchaseQuery = "SELECT SUM(purchase_quantity) as total_purchase FROM product_stock_store WHERE product_name = '$productName' AND status = 'buy'";
    $purchaseResult = mysqli_query($con, $purchaseQuery);
    $purchaseRow = mysqli_fetch_assoc($purchaseResult);
    $totalPurchased = $purchaseRow['total_purchase'] ?? 0;

    $dispatchQuery = "SELECT SUM(dispatch_quantity) as total_dispatch FROM product_stock_store WHERE product_name = '$productName' AND status = 'dispatch'";
    $dispatchResult = mysqli_query($con, $dispatchQuery);
    $dispatchRow = mysqli_fetch_assoc($dispatchResult);
    $totalDispatched = $dispatchRow['total_dispatch'] ?? 0;

    $totalQuantity = ($totalPurchased + $quantity) - $totalDispatched;

    // Insert into stock table
    $insertStockQuery = "INSERT INTO product_stock_store 
        (product_name, purchase_quantity, dispatch_quantity, total_quantity, date, status)
        VALUES ('$productName', $quantity, 0, $totalQuantity, '$date', '$status')";

    if (!mysqli_query($con, $insertStockQuery)) {
        echo "Stock Insert Error (buy): " . mysqli_error($con);
        exit();
    }

    if (mysqli_query($con, $insert)) {
        header("location:buy-raw-material-product.php?a=1&role=" . urlencode($storekeeperName));
        exit();
    } else {
        echo "<script>alert('Error: Data insertion failed.'); window.history.back();</script>";
        exit();
    }
}

// ======== Create Raw Material Product ========
if (isset($_POST['submit'])) {
    $product_name = mysqli_real_escape_string($con, $_POST['product_name']);

    $insert = "INSERT INTO productrawmaterial (product_name) VALUES ('$product_name')";

    if (mysqli_query($con, $insert)) {
        header("location:add-raw-material-product?a=1&role=" . urlencode($_POST['storekeeperName']));
        exit();
    } else {
        echo "Database Error: " . mysqli_error($con);
    }
}

// ======== Create Vendor ========
if (isset($_POST['submit1'])) {
    $vendername = mysqli_real_escape_string($con, $_POST['vendername']);
    $product_name = mysqli_real_escape_string($con, $_POST['product_name1']);

    $insert = "INSERT INTO vendor (vendor, product_name) VALUES ('$vendername', '$product_name')";

    if (mysqli_query($con, $insert)) {
        header("location:create-vendor?a=1&role=" . urlencode($_POST['storekeeperName']));
        exit();
    } else {
        echo "Database Error: " . mysqli_error($con);
    }
}

// ======== Dispatch Raw Material Product ========
if (isset($_POST['submit3'])) {
    $storekeeperId = mysqli_real_escape_string($con, $_POST['storekeeperId']);
    $storekeeperName = mysqli_real_escape_string($con, $_POST['storekeeperName']);
    $product_name = mysqli_real_escape_string($con, $_POST['RawMaterialProduct']);
    $dquantity = mysqli_real_escape_string($con, $_POST['dquantity']);
    $remainingQuantity = mysqli_real_escape_string($con, $_POST['remainingQuantity']);

    $currentDateTime = (new DateTime())->format('Y-m-d H:i:s');

    $insert = "INSERT INTO dispatchrawmaterialproducts 
        (storekeeper_Id, storekeeperName, product_name, dquantity, remaningquantity, currentdate) 
        VALUES 
        ('$storekeeperId', '$storekeeperName', '$product_name', '$dquantity','$remainingQuantity','$currentDateTime')";

    $productName = $product_name;
    $status = 'dispatch';
    $date = date('Y-m-d');

    $purchaseQuery = "SELECT SUM(purchase_quantity) as total_purchase FROM product_stock_store WHERE product_name = '$productName' AND status = 'buy'";
    $purchaseResult = mysqli_query($con, $purchaseQuery);
    $purchaseRow = mysqli_fetch_assoc($purchaseResult);
    $totalPurchased = $purchaseRow['total_purchase'] ?? 0;

    $dispatchQuery = "SELECT SUM(dispatch_quantity) as total_dispatch FROM product_stock_store WHERE product_name = '$productName' AND status = 'dispatch'";
    $dispatchResult = mysqli_query($con, $dispatchQuery);
    $dispatchRow = mysqli_fetch_assoc($dispatchResult);
    $totalDispatched = $dispatchRow['total_dispatch'] ?? 0;

    $totalQuantity = $totalPurchased - ($totalDispatched + $dquantity);

    $insertStockQuery = "INSERT INTO product_stock_store 
        (product_name, purchase_quantity, dispatch_quantity, total_quantity, date, status)
        VALUES ('$productName', 0, $dquantity, $totalQuantity, '$date', '$status')";

    if (!mysqli_query($con, $insertStockQuery)) {
        echo "Stock Insert Error (dispatch): " . mysqli_error($con);
        exit();
    }

    if (mysqli_query($con, $insert)) {
        header("location:dispatch-raw-material-product?a=1&role=" . urlencode($storekeeperName));
        exit();
    } else {
        echo "<script>alert('Error: Data insertion failed. Please try again.'); window.history.back();</script>";
        exit();
    }
}
?>
