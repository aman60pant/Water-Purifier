<?php
ob_start();
session_start();
error_reporting(0);

// Check if session is set and the user is logged in
if (!isset($_SESSION['u'])) {
    header('location:login.php');
    exit();
}

// Include the database connection
include("config/connection.php");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin - Panel</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
    <link href="css/simple-sidebar.css" rel="stylesheet">
    <link href="css/custom-1.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery and Bootstrap JS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <?php include("include/sidebar.php"); ?>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Topbar -->
            <?php include("include/topbar.php"); ?>

            <div class="container-fluid">
                <!-- Mini Admin ID Selection Form -->
                <div class="row mt-5">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h5>Fetch Mini Admin Details By ID</h5>
                            </div>
                            <div class="card-body">
                                <form method="post">
                                    <div class="form-group">
                                        <label for="admin_id">Select Mini Admin ID:</label>
                                        <select name="admin_id" id="admin_id" class="form-control" required>
                                            <option value="">-- Select ID --</option>
                                            <?php
                                            // Fetch all mini admins from the database
                                            $idQuery = "SELECT id, name FROM miniadmin_tb";
                                            $idResult = mysqli_query($con, $idQuery);
                                            while ($row = mysqli_fetch_assoc($idResult)) {
                                                echo '<option value="' . $row['id'] . '">' . $row['id'] . ' - ' . $row['name'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <button type="submit" name="fetch_admin" class="btn btn-primary mt-2">Fetch Details</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mini Admin Data Display in Form -->
                <?php
                if (isset($_POST['fetch_admin']) && !empty($_POST['admin_id'])) {
                    // Sanitize the selected ID to prevent SQL injection
                    $selected_id = mysqli_real_escape_string($con, $_POST['admin_id']);

                    // Query to fetch details for the selected admin
                    $query = "SELECT * FROM miniadmin_tb WHERE id = '$selected_id'";
                    $result = mysqli_query($con, $query);

                    if ($result && mysqli_num_rows($result) > 0) {
                        $admin = mysqli_fetch_assoc($result);
                ?>
                        <div class="row mt-3">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header bg-info text-white">
                                        <h5>Mini Admin Details</h5>
                                    </div>
                                    <div class="card-body">
                                        <form method="post" action="submit_salary.php">
                                            <!-- ID -->
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($admin['id']); ?>">

                                            <!-- Name -->
                                            <div class="form-group">
                                                <label for="name">Name:</label>
                                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($admin['name']); ?>" readonly>
                                            </div>

                                            <!-- Phone -->
                                            <div class="form-group">
                                                <label for="phone">Phone:</label>
                                                <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($admin['phone']); ?>" readonly>
                                            </div>

                                            <!-- Email -->
                                            <div class="form-group">
                                                <label for="email">Email:</label>
                                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" readonly>
                                            </div>

                                            <!-- Address -->
                                            <div class="form-group">
                                                <label for="address">Address:</label>
                                                <textarea class="form-control" id="address" name="address" readonly><?php echo htmlspecialchars($admin['address']); ?></textarea>
                                            </div>

                                            <!-- Role -->
                                            <div class="form-group">
                                                <label for="role">Role:</label>
                                                <input type="text" class="form-control" id="role" name="role" value="<?php echo htmlspecialchars($admin['role']); ?>" readonly>
                                            </div>

                                            <!-- Salary -->
                                            <div class="form-group">
                                                <label for="salary">Salary:</label>
                                                <input type="number" class="form-control" id="salary" name="salary" required>
                                            </div>

                                            <!-- Commission -->
                                            <div class="form-group">
                                                <label for="commission">Commission:</label>
                                                <input type="number" class="form-control" id="commission" name="commission" required>
                                            </div>

                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php
                    } else {
                        echo "<p>No admin found with the selected ID.</p>";
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>