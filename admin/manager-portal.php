<?php
session_start();
ob_start();
include('admin/config/connection.php');
?>

<!doctype html>
<html lang="en">

<head>

    <!--====== Required meta tags ======-->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Download RO Template - Kent RO Service Provider in CodingMSTR Bihar">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>About Us - BEST WATER</title>
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/jquery.nice-number.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/default.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Bootstrap JS Bundle (with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <!--====== HEADER PART START ======-->

    <?php include("./include/header.php") ?>

    <section id="" class="pt-5 pb-5 bg_cover" style="background: #05056e">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-content">
                        <!-- <h1 style="color:white;">Manager Login </h1> -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--====== PAGE BANNER PART ENDS ======-->


    <!--====== Manager Login Section START ======-->
    <section id="login-part" class="py-5" style="background: #f0f8ff;">
    <center><h3 style="color:black text-center fw-bold;">Manager Login </h3></center>
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white">
                <!-- Left Image Side -->
                <div class="col-lg-4 d-none d-lg-block p-0">
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <img src="images/water.gif" alt="Water GIF" style="width: 100%; height: auto;">
                    </div>
                </div>
                <!-- Right Form Side -->
                <div class="col-lg-8 col-12 p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary">Welcome to Best Water</h2>
                        <p class="text-muted">Login to access your dashboard</p>
                    </div>
                    <form action="" method="post" autocomplete="off" onsubmit="return validateCaptcha()">
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="text" class="form-control rounded-pill" name="email" id="email"
                                placeholder="Enter Your Email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input type="password" class="form-control rounded-pill" name="password" id="password"
                                placeholder="Enter password" required>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="showPassword"
                                    onclick="togglePassword()">
                                <label class="form-check-label" for="showPassword">
                                    Show Password
                                </label>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="role" class="form-label fw-semibold">Select Role</label>
                            <div class="position-relative">
                                <select class="form-select form-control rounded-pill px-4 py-2" name="role" id="role"
                                    required>
                                    <option value="">Choose your role</option>
                                    <?php
                                    $sql = "SELECT * FROM create_subadmin_role ORDER BY id";
                                    $result = mysqli_query($con, $sql);
                                    if (mysqli_num_rows($result) > 0):
                                        while ($row = mysqli_fetch_assoc($result)): ?>
                                            <option value="<?= htmlspecialchars($row['role']) ?>">
                                                <?= htmlspecialchars($row['role']) ?>
                                            </option>
                                    <?php endwhile;
                                    endif;
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 mt-5">
                            <label style="color:#000;font-weight:600">Captcha Code :</label>
                            <div id="txtCaptchaDiv"
                                style="display:inline-block; background-color:#000; color:#FFF; padding:5px 15px; font-weight:bold; border-radius: 10px;">
                            </div>
                            <!-- Hidden field to store generated captcha -->
                            <input type="hidden" id="generatedCaptcha" name="generatedCaptcha">

                            <input type="text" class="form-control rounded-pill mt-2" name="captchaInput"
                                id="captchaInput" placeholder="Enter Captcha Code" required>
                        </div>
                        <div class="mt-5 text-center row">
                            <div class="col-6">
                                <button type="submit" name="submit"
                                    class="btn btn-primary rounded-pill px-4 py-2 w-100">
                                    Submit
                                </button>
                            </div>
                            <div class="col-6">
                                <a href="index.php" class="btn btn-danger rounded-pill px-4 py-2 w-100">
                                    Exit
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>


    <!--====== Manager Login Section ENDS ======-->




    <!--====== DELIVERY PART ENDS ======-->

    <!--====== FOOTER PART START ======-->

    <?php include("./include/footer.php") ?>

    <!--====== FOOTER PART ENDS ======-->

    <!--====== BACK TO TOP PART START ======-->

    <a href="#" class="back-to-top">
        <img src="images/back-to-top.png" alt="Icon">
    </a>
    <!--====== BACK TO TOP PART ENDS ======-->


    <a href="https://wa.me/9860075190" class="float" style="
        position: fixed;
        width: 50px;
        height: 50px;
        bottom: 20px;
        left: 25px;
        color: #FFF;
        border-radius: 50px;
        text-align: center;
        box-shadow: 2px 2px 3px #999;" target="_blank">
        <img src="images/whatsapp.png" alt="" height="50px" width="50px">
    </a>

    <!--====== jquery js ======-->
    <script src="js/vendor/modernizr-3.6.0.min.js"></script>
    <script src="js/vendor/jquery-1.12.4.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/slick.min.js"></script>
    <script src="js/jquery.nice-number.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/validator.min.js"></script>
    <script src="js/ajax-contact.js"></script>
    <script src="js/main.js"></script>
    <script src="js/map-script.js"></script>

    <script>
        function generateCaptcha() {
            const captcha = Math.floor(100000 + Math.random() * 900000); // 6-digit
            document.getElementById("txtCaptchaDiv").innerText = captcha;
            document.getElementById("generatedCaptcha").value = captcha;
        }

        function togglePassword() {
            const passwordInput = document.getElementById("password");
            passwordInput.type = (passwordInput.type === "password") ? "text" : "password";
        }

        function validateCaptcha() {
            const userInput = document.getElementById("captchaInput").value.trim();
            const actualCaptcha = document.getElementById("generatedCaptcha").value.trim();

            if (userInput !== actualCaptcha) {
                alert("❌ Incorrect Captcha Code. Please try again.");
                generateCaptcha(); // regenerate new captcha
                return false; // stop form submission
            }
            return true; // allow submission
        }

        // Generate captcha on page load
        window.onload = generateCaptcha;
    </script>


    <?php
    if (isset($_POST['submit'])) {
        // Sanitize input to prevent SQL injection
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = $_POST['role'];

        // Use prepared statements to prevent SQL injection
        $stmt = $con->prepare("SELECT * FROM miniadmin_tb WHERE email = ? AND password = ?");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if a user with the provided credentials exists.
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc(); // Fetch the user's data.
            // Verify if the role matches.
            if ($row['role'] == $role) {
                // ✅ Assuming $row contains the user details fetched from the database
                $_SESSION['id'] = $row['id'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['phone'] = $row['phone'];
                $_SESSION['aadhar_card'] = $row['aadhar_card'];
                $_SESSION['pan_card'] = $row['pan_card'];
                $_SESSION['date_of_Joining'] = $row['date_of_Joining'];
                $_SESSION['address'] = $row['address'];
                $_SESSION['image'] = $row['image'];
                $_SESSION['uname'] = $row['uname'];
                $_SESSION['role'] = $row['role'];



                // Redirect based on role
                if ($role == 'Account') {
                    header("Location: account_mngr.php");
                } elseif ($role == 'StoreKeeper') {
                    header("Location: storeKeeper_mngr_home");
                } elseif ($role == 'Sales') {
                    header("Location: sales_mngr_home.php");
                } elseif ($role == 'Service') {
                    header("Location: service_mngr_home.php");
                } elseif ($role == 'Customer') {
                    header("Location: customer_mngr_home.php");
                } else {
                    // Handle other roles if necessary
                    header("Location: default_page.php");
                }

                exit(); // Terminate the script execution.
            } else {
                // Display an error message if the role doesn't match.
                echo "<script>alert('Role does not match. Please select the correct role.');</script>";
            }
        } else {
            // Display an error message if the username or password is incorrect.
            echo "<script>alert('Username or password incorrect. Please try again.');</script>";
        }
        $stmt->close();
    }

    if (isset($_GET['logout']) && $_GET['logout'] == 3) {
        // Display logout success message using JavaScript
        echo "<script>swal({
                icon: 'success',
                title: 'Logged Out Successfully...'
            });</script>";
    }

    ob_flush();
    ?>



</body>

</html>