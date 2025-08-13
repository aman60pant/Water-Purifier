<?php
session_start();
ob_start();
include('admin/config/connection.php');

// Force logout if switching roles or logging in again
if (isset($_SESSION['role'])) {
    session_unset();
    session_destroy();
    session_start();
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Manager Login - BEST WATER</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<style>
    .forgot-link {
        text-decoration: none !important;
        color: #0d6efd;
    }

    .forgot-link:hover {
        text-decoration: none !important;
        color: #0a58ca;
    }
</style>

<body>
<section class="py-5" style="background: #f0f8ff;">
    <center><h3 style="color:black; font-weight: bold;">Manager Login</h3></center>
    <div class="container">
        <div class="row shadow rounded-4 overflow-hidden bg-white">
            <div class="col-lg-4 d-none d-lg-block p-0">
                <div class="d-flex align-items-center justify-content-center h-100">
                    <img src="images/water.gif" alt="Water GIF" style="width: 100%; height: auto;">
                </div>
            </div>
            <div class="col-lg-8 col-12 p-5">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-primary">Welcome to Best Water</h2>
                    <p class="text-muted">Login to access your dashboard</p>
                </div>

                <form action="" method="post" autocomplete="off" onsubmit="return validateCaptcha()">
                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">Phone</label>
                        <input type="text" class="form-control rounded-pill" name="phone" id="phone" placeholder="Enter your phone number" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control rounded-pill" name="password" id="password" placeholder="Enter password" required>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="showPassword" onclick="togglePassword()">
                            <label class="form-check-label" for="showPassword">Show Password</label>
                        </div>
                    </div>

                    <div class="text-end mt-2">
                        <a href="forgot-password.php" class="text-decoration-none fw-semibold forgot-link">Forgot Password?</a>
                    </div>

                    <div class="mb-3 mt-5">
                        <label style="color:#000;font-weight:600">Captcha Code:</label>
                        <div id="txtCaptchaDiv" style="display:inline-block; background-color:#000; color:#FFF; padding:5px 15px; font-weight:bold; border-radius: 10px;"></div>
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

<?php include("./include/footer.php"); ?>

<script>
    function generateCaptcha() {
        const captcha = Math.floor(100000 + Math.random() * 900000);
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
            generateCaptcha();
            return false;
        }
        return true;
    }

    // Prevent multiple tabs
    window.addEventListener('storage', function(event) {
        if (event.key === 'active_tab' && event.newValue !== null) {
            alert("❌ Another tab is already active. Please use only one tab.");
            window.location.href = 'manager-portal.php?error=multiple_tabs';
        }
    });

    // Set active tab flag
    localStorage.setItem('active_tab', '<?php echo session_id(); ?>');

    // Clear flag on tab close
    window.addEventListener('unload', function() {
        localStorage.removeItem('active_tab');
    });

    window.onload = generateCaptcha;
</script>

<?php
if (isset($_POST['submit'])) {
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $stmt = $con->prepare("SELECT * FROM miniadmin_tb WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if ($row['password'] === $password) {
            if ($row['status'] == 0) {
                // Clear previous sessions
                session_unset();
                session_destroy();
                session_start();

                // Generate a unique session token
                $session_token = bin2hex(random_bytes(16));

                // Set session variables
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
                $_SESSION['session_token'] = $session_token;

                // Redirect by role
                switch ($row['role']) {
                    case 'Account':
                        header("Location: account_dashboard.php");
                        break;
                    case 'StoreKeeper':
                        header("Location: dashboard.php");
                        break;
                    case 'Sales':
                        header("Location: sales-dashboard.php");
                        break;
                    case 'Service':
                        header("Location: service_mngr_home.php");
                        break;
                    case 'Customer':
                        header("Location: customer_mngr_home.php");
                        break;
                    default:
                        header("Location: office-admin-dashboard.php");
                }
                exit();
            } else {
                echo "<script>alert('❌ Your account has been blocked. Please contact admin.');</script>";
            }
        } else {
            echo "<script>alert('❌ Incorrect password. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('❌ Phone number not found. Please try again.');</script>";
    }

    $stmt->close();
}
ob_flush();
?>

</body>
</html>