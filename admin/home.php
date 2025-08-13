<?php
ob_start();
session_start();
// error_reporting(0);
if (!$_SESSION['u']) {
    header('location:login.php');
}
include("config/connection.php");
?>

<?php
// Perform the database query
$query = "SELECT COUNT(id) AS total_subadmin FROM miniadmin_tb";
$result = mysqli_query($con, $query);
if (!$result) {
    die("QUERY FAILED: " . mysqli_error($con));
}

// Fetch the result row as an associative array
$row = mysqli_fetch_assoc($result);

// Get the total number of students
$total_subadmin = $row['total_subadmin'];

// Output the total number of students
// echo "Total number of students: " . $total_student;







// Get the current month and year
$current_month = date('m');
$current_year = date('Y');

// SQL query to fetch installment details along with customer information
$sql = "
    SELECT 
        i.id AS installment_id,
        i.customer_id,
        i.installment_number,
        i.amount AS installment_amount,
        i.due_date,
        i.paid_date,
        i.status AS installment_status,
        i.payment_mode,
        c.salesmanagerName,
        c.name AS customer_name,
        c.phone AS customer_phone,
        c.email AS customer_email,
        c.address AS customer_address,
        c.product_name,
        c.price AS product_price,
        c.Advance AS customer_advance,
        c.number_of_installments,
        c.installment_per_month
    FROM installments i
    JOIN add_customer c ON i.customer_id = c.id
    WHERE i.status = 'Pending'
    ORDER BY i.due_date ASC
";

$result = mysqli_query($con, $sql);
$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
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

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<style>
        body {
            background: #f1f4f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .dashboard-wrapper {
            padding: 40px 20px;
        }

        .dashboard-icon {
            border-radius: 50%;
            width: 120px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            color: #fff;
            font-size: 36px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s;
        }

        .dashboard-icon:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }

        .dashboard-label {
            margin-top: 12px;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
            color: #333;
        }

        .dashboard-item {
            margin-bottom: 40px;
        }

        .icon-blue { background-color: #007bff; }
        .icon-green { background-color: #28a745; }
        .icon-orange { background-color: #fd7e14; }
        .icon-purple { background-color: #6f42c1; }
        .icon-red { background-color: #dc3545; }
        .icon-teal { background-color: #20c997; }
        .icon-yellow { background-color: #ffc107; }
        .icon-pink { background-color: #e83e8c; }
        .icon-indigo { background-color: #6610f2; }
        .icon-dark { background-color: #343a40; }

        @media (max-width: 768px) {
            .dashboard-icon {
                width: 100px;
                height: 100px;
                font-size: 28px;
            }

            .dashboard-label {
                font-size: 13px;
            }
        }
    </style>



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

            
            
            
           <div class="container-fluid dashboard-wrapper">
    <div class="row justify-content-center">

        

        <!-- Create Sub-Admin -->
        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-6 dashboard-item text-center">
            <a href="add_miniadmin.php" class="dashboard-icon icon-green">
                <i class="fas fa-user-plus"></i>
            </a>
            <div class="dashboard-label">Create Sub-Admin</div>
        </div>

        <!-- View Subadmins -->
        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-6 dashboard-item text-center">
            <a href="view_miniadmin.php" class="dashboard-icon icon-orange">
                <i class="fas fa-users"></i>
            </a>
            <div class="dashboard-label">View Subadmins</div>
        </div>

        <!-- Add Salary -->
        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-6 dashboard-item text-center">
            <a href="add_salary.php" class="dashboard-icon icon-purple">
                <i class="fas fa-money-check-alt"></i>
            </a>
            <div class="dashboard-label">Add Salary</div>
        </div>

        <!-- View Salary -->
        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-6 dashboard-item text-center">
            <a href="view_salary.php" class="dashboard-icon icon-red">
                <i class="fas fa-file-invoice-dollar"></i>
            </a>
            <div class="dashboard-label">View Salary</div>
        </div>

        <!-- Product Create -->
        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-6 dashboard-item text-center">
            <a href="product-create.php" class="dashboard-icon icon-teal">
                <i class="fas fa-box-open"></i>
            </a>
            <div class="dashboard-label">Product Create</div>
        </div>

        <!-- View Product List -->
        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-6 dashboard-item text-center">
            <a href="view-product-list.php" class="dashboard-icon icon-yellow">
                <i class="fas fa-list"></i>
            </a>
            <div class="dashboard-label">View Product List</div>
        </div>

        <!-- View Raw Material -->
        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-6 dashboard-item text-center">
            <a href="view_row_material.php" class="dashboard-icon icon-pink">
                <i class="fas fa-industry"></i>
            </a>
            <div class="dashboard-label">Raw Material</div>
        </div>

        <!-- View Vendor Details -->
        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-6 dashboard-item text-center">
            <a href="view_vendor_details.php" class="dashboard-icon icon-indigo">
                <i class="fas fa-truck"></i>
            </a>
            <div class="dashboard-label">Vendor Details</div>
        </div>

        

        <!-- Collection -->
        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-6 dashboard-item text-center">
            <a href="view_payment_collection.php" class="dashboard-icon icon-blue">
                <i class="fas fa-hand-holding-usd"></i>
            </a>
            <div class="dashboard-label">Account Details Collection</div>
        </div>

    </div>
</div>


    <!-- Bootstrap core JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- javascript for data table -->

    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        const now = new Date();
        if (now.getHours() === 14 && now.getMinutes() < 59) {
            fetch('installment-reminder.php');
        }
    </script>
    <script>
        $(document).ready(function() {
            $("#searchNumber").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#pendingTable tbody tr").filter(function() {
                    $(this).toggle($(this).find("td:nth-child(3)").text().toLowerCase().indexOf(value) > -1);
                });
            });
        });
    </script>
    <script>
    function printTable() {
        var divToPrint = document.getElementById("pendingTable").outerHTML;
        var newWin = window.open("");
        newWin.document.write(`
            <html>
                <head>
                    <title>Print Table</title>
                    <style>
                        table { width: 100%; border-collapse: collapse; }
                        table, th, td { border: 1px solid black; padding: 8px; text-align: center; }
                        th { background-color: #f2f2f2; }
                    </style>
                </head>
                <body onload="window.print(); window.close();">
                    <h3 style="text-align:center;">Installment Report</h3>
                    ${divToPrint}
                </body>
            </html>
        `);
        newWin.document.close();
    }
</script>


</body>

</html>
<?php
if (isset($_GET['sucess'])) {
    if ($_GET['sucess'] == 1) {
?>
        <script>
            swal({
                icon: 'success',
                title: 'Welcome',
                text: 'Logged In Successfully...',

            });

            // 		swal("error", "Something Went Wrong!", "error", {
            //   button: "OK",
            // });
        </script>
<?php
    }
}
?>
<?php
ob_flush();
?>