<?php
session_start();
ob_start();
include('admin/config/connection.php');
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required Meta Tags and Other Links -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Download RO Template - Kent RO Service Provider in CodingMSTR Bihar">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Manager Login - BEST WATER</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <!-- HEADER PART -->


    <section class="py-5" style="background: #f0f8ff;">
        <center><h3 style="color:black; font-weight: bold;">Customer Login</h3></center>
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
                            <label for="email" class="form-label fw-semibold">Username</label>
                            <input type="text" class="form-control rounded-pill" name="email" id="email" placeholder="Enter Your Email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input type="password" class="form-control rounded-pill" name="password" id="password" placeholder="Enter password" required>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="showPassword" onclick="togglePassword()">
                                <label class="form-check-label" for="showPassword">Show Password</label>
                            </div>
                        </div>
                        <div class="mb-3 mt-5">
                            <label style="color:#000;font-weight:600">Captcha Code:</label>
                            <div id="txtCaptchaDiv" style="display:inline-block; background-color:#000; color:#FFF; padding:5px 15px; font-weight:bold; border-radius: 10px;">
                            </div>
                            <!-- Hidden field to store generated captcha -->
                            <input type="hidden" id="generatedCaptcha" name="generatedCaptcha">
                            <input type="text" class="form-control rounded-pill mt-2" name="captchaInput" id="captchaInput" placeholder="Enter Captcha Code" required>
                        </div>
                        <div class="mt-5 text-center row">
                            <div class="col-6">
                                <button type="submit" name="submit" class="btn btn-primary rounded-pill px-4 py-2 w-100">Submit</button>
                            </div>
                            <div class="col-6">
                                <a href="index.php" class="btn btn-danger rounded-pill px-4 py-2 w-100">Exit</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER PART -->
    <?php include("./include/footer.php") ?>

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

        // Use prepared statements to prevent SQL injection
        $stmt = $con->prepare("SELECT * FROM add_customer WHERE email = ? AND password = ?");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();

     
        // Check if a user with the provided credentials exists.
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc(); // Fetch the user's data.

            // Store session data as per the 'add_customer' table structure
            $_SESSION['id'] = $row['id'];
            $_SESSION['salesmanagerId'] = $row['salesmanagerId'];
            $_SESSION['salesmanagerName'] = $row['salesmanagerName'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['phone'] = $row['phone'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['password'] = $row['password'];
            $_SESSION['address'] = $row['address'];
            $_SESSION['product_id'] = $row['product_id'];
            $_SESSION['product_name'] = $row['product_name'];
            $_SESSION['price'] = $row['price'];
            $_SESSION['Advance'] = $row['Advance'];
            $_SESSION['Payment_method'] = $row['Payment_method'];
            $_SESSION['current_location'] = $row['current_location'];
            $_SESSION['current_Date'] = $row['current_Date'];
            $_SESSION['number_of_installments'] = $row['number_of_installments'];
            $_SESSION['installment_per_month'] = $row['installment_per_month'];

            // Redirect based on the role or specific data
            // Modify your logic here based on role or conditions
            header("Location: customer_dashboard.php");
            exit(); // Terminate the script execution
        } else {
            // Display an error message if the username or password is incorrect.
            echo "<script>alert('Username or password incorrect. Please try again.');</script>";
        }
        $stmt->close();
    }
    ob_flush();
    ?>
</body>
</html>
