<?php
session_start();
ob_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
include('admin/config/connection.php');

if (!isset($_SESSION['email'])) {
    header('Location: manager-portal.php');
    exit();
}

if (!isset($_GET['id']) || !isset($_GET['name'])) {
    die("Both Name and ID are required.");
}

$customer_name = mysqli_real_escape_string($con, $_GET['name']);
$customer_id = mysqli_real_escape_string($con, $_GET['id']);

// Session values
$id = $_SESSION['id'];
$name = $_SESSION['name'];
$email = $_SESSION['email'];
$phone = $_SESSION['phone'];
$aadhar_card = $_SESSION['aadhar_card'];
$pan_card = $_SESSION['pan_card'];
$date_of_Joining = $_SESSION['date_of_Joining'];
$address = $_SESSION['address'];
$image = $_SESSION['image'];
$username = $_SESSION['uname'];
$role = $_SESSION['role'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_POST['customer_id'];
    $installment_number = $_POST['installment_id']; // Correct field name
    $paid_amount = floatval($_POST['paid_amount']);

    $payment_mode = $_POST['payment_mode'];
    $paid_date = date('Y-m-d');


    // Get the expected installment amount first
    $stmt_check = mysqli_prepare($con, "SELECT amount FROM installments WHERE customer_id = ? AND installment_number = ?");
    mysqli_stmt_bind_param($stmt_check, 'ii', $customer_id, $installment_number);
    mysqli_stmt_execute($stmt_check);
    $result_check = mysqli_stmt_get_result($stmt_check);
    $row_check = mysqli_fetch_assoc($result_check);

    if ($row_check) {
        $current_amount = $row_check['amount'];
        $remaining_amount = $current_amount - $paid_amount;

        // If remaining amount is <= 0, mark as paid and set amount to 0
        if ($remaining_amount <= 0.00) {
            $status = 'paid';
            $remaining_amount = 0;
        } else {
            $status = 'pending';
        }

        // Update the installment with new amount and status
        $update = mysqli_prepare($con, "
            UPDATE installments 
            SET status = ?, paid_date = ?, payment_mode = ?, amount = ? 
            WHERE customer_id = ? AND installment_number = ?
        ");
        mysqli_stmt_bind_param($update, 'sssiii', $status, $paid_date, $payment_mode, $remaining_amount, $customer_id, $installment_number);
        mysqli_stmt_execute($update);
        // Fetch required customer data for payment log
        $customerDetailsSql = "
    SELECT name, phone, salesmanagerName 
    FROM add_customer 
    WHERE id = ?
";
        $customerStmt = mysqli_prepare($con, $customerDetailsSql);
        mysqli_stmt_bind_param($customerStmt, 'i', $customer_id);
        mysqli_stmt_execute($customerStmt);
        $customerResult = mysqli_stmt_get_result($customerStmt);
        $customerInfo = mysqli_fetch_assoc($customerResult);

        if ($customerInfo) {
            $insertPaymentLog = mysqli_prepare($con, "
        INSERT INTO installment_payments 
        (paid_date, customer_name, phone, salesperson_name,installment_number,installment_amount, status) 
        VALUES (?, ?, ?, ?, ?,?, ?)
    ");
    mysqli_stmt_bind_param(
        $insertPaymentLog,
        'sssssss',
        $paid_date,
        $customerInfo['name'],
        $customerInfo['phone'],
        $customerInfo['salesmanagerName'],
        $installment_number,
        $paid_amount,
        $status
    );
            mysqli_stmt_execute($insertPaymentLog);
        }



        // Fetch customer email from add_customer table
        $email_query = mysqli_prepare($con, "SELECT email FROM add_customer WHERE id = ?");
        mysqli_stmt_bind_param($email_query, 'i', $customer_id);
        mysqli_stmt_execute($email_query);
        $email_result = mysqli_stmt_get_result($email_query);
        $email_data = mysqli_fetch_assoc($email_result);

        if ($email_data) {
            $customer_email = $email_data['email'];
             
            // Send confirmation email
            $mail = new PHPMailer(true);

            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com'; // Your SMTP server
                $mail->SMTPAuth   = true;
                $mail->Username   = 'shivamiastroworld@gmail.com'; // Your SMTP email
                $mail->Password   = 'bnzoqjyafwbthilu';     // Use app password if Gmail
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                // Recipients
                $mail->setFrom('shivamiastroworld@gmail.com', 'Best Water Team');
                $mail->addAddress($customer_email, $customer_name);

                // Content
                $mail->isHTML(true);
                $mail->Subject = "Installment Payment Confirmation";
                $mail->Body    = "
            <h3>Dear $customer_name,</h3>
            <p>Your payment of <strong>रु.$paid_amount</strong> has been successfully received on <strong>$paid_date</strong>.</p>
            <p>Thank you for your timely payment!</p>
            <br>
            <p>Regards,<br><strong>Best Water Team</strong></p>
        ";

                $mail->send();
                // Optional: set a flag if email sent
                $emailSent = true;


                // Send SMS using HiveMSG
$phone_query = mysqli_prepare($con, "SELECT phone FROM add_customer WHERE id = ?");
mysqli_stmt_bind_param($phone_query, 'i', $customer_id);
mysqli_stmt_execute($phone_query);
$phone_result = mysqli_stmt_get_result($phone_query);
$phone_data = mysqli_fetch_assoc($phone_result);

// if ($phone_data) {
//     $customer_phone = $phone_data['phone'];

//     $sms_name = urlencode($customer_name);
//     $sms_amount = number_format($paid_amount, 2);
//     $sms_date = $paid_date;

    // Construct message
    // $message = urlencode("Dear $sms_name, your payment of Rs.$sms_amount has been received on $sms_date. Thank you! - Best Water Team");
   // $message = urlencode("Dear parents, Kindly submit your ward $sms_amount along with $sms_date. Principal Janki Children Academy");

    // HiveMSG credentials
    // $username = urlencode("u749");
    // $msg_token = urlencode("9SmJvm");
    // $sender_id = urlencode("JCADDN");

    // API URL
   // $api_url = "https://manage.hivemsg.com/api/send_transactional_sms.php?username=$username&msg_token=$msg_token&sender_id=$sender_id&message=$message&mobile=$customer_phone";

    // Send SMS
  //  $sms_response = file_get_contents($api_url);
    // Optional: log or debug
    // error_log("SMS Response: $sms_response");

             } catch (Exception $e) {
               error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
             }
        }

        $success = true;
        if (isset($success)) {
            header("Location: generate_installment_receipt.php?cid=$customer_id&iname=$customer_name&paid=$paid_amount&instal=$installment_number&date=$paid_date");
            exit();
        }
        
     
    } else {
        $error = "Installment not found.";
    }
}

// Fetch pending installments
$installments = [];
$totalPendingAmount = 0;

$sql = "
    SELECT customer_id, installment_number, amount, due_date 
    FROM installments 
    WHERE customer_id = ? AND status = 'pending'
    ORDER BY installment_number ASC
";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, 'i', $customer_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($result)) {
    $installments[] = $row;
    $totalPendingAmount += $row['amount'];
}
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Download RO Template - Kent RO Service Provider in CodingMSTR Bihar">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Create-Customer</title>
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

    <style>
        .sidebar-custom {
            background: linear-gradient(180deg, #f8f9fa 0%, #e9ecef 100%);
            border-right: 2px solid #dee2e6;
            border-radius: 1rem 0 0 1rem;
        }

        .sidebar-menu .custom-nav .nav-link {
            font-weight: 600;
            color: #343a40;
            padding: 10px 15px;
            border-radius: 10px;
            transition: all 0.3s ease;
            background-color: #ffffff;
        }

        .sidebar-menu .custom-nav .nav-link:hover {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            transform: translateX(5px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-menu .custom-nav .logout {
            background-color: #ffe8e8;
            color: #dc3545;
        }

        .sidebar-menu .custom-nav .logout:hover {
            background-color: #dc3545;
            color: white;
        }
        #receiptContent {
    font-family: Arial, sans-serif;
    padding: 20px;
    background: #fff;
}

    </style>
</head>

<body>

    <!-- Header -->
    <?php include("./include/header_manager.php") ?>


    <!-- Page Banner -->
    <section id="page-banner" class=" pb-5 " style="background-color: black; padding-top: 150px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-content">
                        <h1 style="color:white; text-align: center;"><?= htmlspecialchars($role) ?> Manager Login </h1>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="py-5" style="background: #f0f8ff;">
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white">

                <div class="col-lg-3 col-md-4 p-4 sidebar-custom">
                    <?php include('include/sales-sidebar.php') ?>
                </div>

                <div class="col-lg-9 col-md-8 p-4 ">
                    <div class="">

                        <h2 class="py-3">Pay Installment for <?= htmlspecialchars($customer_name) ?></h2>
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success">Payment successfully recorded!</div>
                        <?php endif; ?>
                        <form method="POST" action="" class="row g-3">
                            <input type="hidden" name="customer_id" value="<?= $customer_id ?>">

                            <!-- Installment -->
                            <div class="col-md-12 row align-items-center mb-2">
                                <label for="installment_id" class="col-md-3 col-form-label fw-semibold">Select Installment</label>
                                <div class="col-md-9">
                                    <select name="installment_id" id="installment_id" class="form-select" required>
                                        <option value="">-- Select Installment --</option>
                                        <?php foreach ($installments as $inst): ?>
                                            <option value="<?= $inst['installment_number'] ?>">
                                                Installment <?= $inst['installment_number'] ?> - रु.<?= $inst['amount'] ?> - Due: <?= $inst['due_date'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Total Pending Amount -->
                            <div class="col-md-12 row align-items-center mb-2">
                                <label class="col-md-3 col-form-label fw-semibold">Total Pending Amount</label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" value="रु.<?= number_format($totalPendingAmount, 2) ?>" readonly>
                                </div>
                            </div>

                            <!-- Payment Mode -->
                            <div class="col-md-12 row align-items-center mb-2">
                                <label for="payment_mode" class="col-md-3 col-form-label fw-semibold">Payment Mode</label>
                                <div class="col-md-9">
                                    <select name="payment_mode" id="payment_mode" class="form-select" required>
                                        <option value="cash">Cash</option>
                                        <option value="upi">UPI</option>
                                        <option value="bank">Net Banking</option>
                                        <option value="bank">Credit</option>

                                        <option value="bank">Debit</option>

                                    </select>
                                </div>
                            </div>

                            <!-- Paid Amount -->
                            <div class="col-md-12 row align-items-center mb-3">
                                <label for="paid_amount" class="col-md-3 col-form-label fw-semibold">Paid Amount</label>
                                <div class="col-md-9">
                                    <input type="text" name="paid_amount" id="paid_amount" class="form-control" placeholder="e.g. 1000.50" required>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="col-md-12 text-end">
                                <button type="submit" class="btn btn-primary px-4">Submit Payment</button>
                            </div>
                        </form>


                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- Footer -->
    <?php include('./include/footer.php') ?>




    <script>
        // Only allow numeric + decimal input in text box
        document.getElementById('paid_amount').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9.]/g, '');
            const parts = this.value.split('.');
            if (parts.length > 2) {
                this.value = parts[0] + '.' + parts[1];
            }
        });
    </script>

    <script>
        // Generate Password Function
        function generateNewPassword() {
            var generatedPassword = generatePassword(10); // Generate a new password of length 10
            document.getElementById('password').value = generatedPassword; // Set generated password to input
            document.getElementById('password').type = "password"; // Ensure password is hidden when generated
        }

        // Password Generator Function
        function generatePassword(length) {
            var characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
            var password = '';
            for (var i = 0; i < length; i++) {
                password += characteरुcharAt(Math.floor(Math.random() * characteरुlength));
            }
            return password;
        }

        // Toggle Password Visibility
        function togglePassword() {
            var passwordField = document.getElementById('password');
            if (passwordField.type === "password") {
                passwordField.type = "text"; // Show password
            } else {
                passwordField.type = "password"; // Hide password
            }
        }

        // Update Product Details (Price)
        function updateProductDetails() {
            var productSelect = document.getElementById('product');
            var selectedOption = productSelect.options[productSelect.selectedIndex];
            var price = selectedOption.getAttribute('data-price');
            var product_name = selectedOption.getAttribute('data-name');
            document.getElementById('price').value = price;
            document.getElementById('product_name').value = product_name;
        }


        const phoneInput = document.getElementById('phone');
        const errorDiv = document.getElementById('phone-error');

        phoneInput.addEventListener('input', () => {
            const phoneValue = phoneInput.value;

            // Check if it contains only digits and is exactly 10 digits
            const isValid = /^\d{10}$/.test(phoneValue);

            if (phoneValue.length > 0 && !isValid) {
                errorDiv.style.display = 'block';
            } else {
                errorDiv.style.display = 'none';
            }
        });


        function checkEmail() {
            const emailInput = document.getElementById('email');
            const emailError = document.getElementById('emailError');
            const emailValue = emailInput.value;

            // Make AJAX call to check email
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'check_email.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (this.status === 200) {
                    if (this.responseText.trim() === 'taken') {
                        emailError.innerText = "This email is already registered.";
                        emailError.style.display = 'block';
                        emailInput.setCustomValidity('Email already exists');
                    } else {
                        emailError.style.display = 'none';
                        emailInput.setCustomValidity('');
                    }
                }
            };
            xhr.send('email=' + encodeURIComponent(emailValue));
        }
    </script>

    <script>
        function getCurrentLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var latitude = position.coords.latitude;
                    var longitude = position.coords.longitude;

                    // Call Nominatim (OpenStreetMap) API to get address
                    var url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`;

                    fetch(url, {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'User-Agent': 'BestWaterApp/1.0' // Required by Nominatim's usage policy
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data && data.display_name) {
                                document.getElementById('current_location').value = data.display_name;

                                // Set map
                                var mapIframe = document.getElementById('location-iframe');
                                mapIframe.src = `https://www.openstreetmap.org/export/embed.html?bbox=${longitude - 0.01}%2C${latitude - 0.01}%2C${longitude + 0.01}%2C${latitude + 0.01}&layer=mapnik&marker=${latitude}%2C${longitude}`;
                                document.getElementById('location-map').style.display = "block";
                            } else {
                                alert("Unable to fetch address.");
                            }
                        })
                        .catch(error => {
                            console.error("Reverse geocoding error:", error);
                            alert("Failed to fetch address from coordinates.");
                        });

                }, function(error) {
                    alert("Location access denied or failed. Please allow location permission.");
                });
            } else {
                alert("Geolocation is not supported by your browser.");
            }
        }

        function calculateInstallment() {
            var price = parseFloat(document.getElementById('price').value) || 0;
            var advance = parseFloat(document.getElementById('advance').value) || 0;
            var numberOfInstallments = parseInt(document.getElementById('number_of_installments').value) || 0;

            if (price > 0 && advance >= 0 && price >= advance && numberOfInstallments > 0) {
                var installment = (price - advance) / numberOfInstallments;
                document.getElementById('installment_per_month').value = installment.toFixed(2);
            } else {
                document.getElementById('installment_per_month').value = '';
            }
        }

        // Ensure the function triggers when the number of installments is entered
        document.getElementById('number_of_installments').addEventListener('input', calculateInstallment);


        document.getElementById('advance').addEventListener('input', calculateInstallment);
        document.getElementById('product').addEventListener('change', function() {
            updateProductDetails();
            calculateInstallment();
        });
        document.getElementById('number_of_installments').addEventListener('input', calculateInstallment);
    </script>


<!--  -->
</body>

</html>