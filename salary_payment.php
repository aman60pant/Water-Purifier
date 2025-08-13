<?php
include('admin/config/connection.php');
session_start();
ob_start();

 use PHPMailer\PHPMailer\PHPMailer;
 use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header('Location: manager-portal.php');
    exit();
}

// Alert if product was added successfully
if (isset($_GET['a']) && $_GET['a'] == 1) {
    echo "<script>alert('Product added successfully!');</script>";
}

// Fetch miniadmin names
$miniadminsQuery = "SELECT DISTINCT name FROM miniadmin_tb ORDER BY name ASC";
$miniadminsResult = mysqli_query($con, $miniadminsQuery);

// Initialize variables
$total_balance = '';
$selectedMiniadmin = '';
$paymentAmount = '';
$modeOfPayment = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $selectedMiniadmin = $_POST['miniadminName'] ?? '';
    $paymentAmount = $_POST['paymentAmount'] ?? '';
    $modeOfPayment = $_POST['modeOfPayment'] ?? '';

    if (!empty($selectedMiniadmin)) {
        // Calculate total salary + commission via SQL
        $totalBalanceQuery = "
            SELECT SUM(salary + (
                (SELECT COUNT(*) FROM add_customer 
                 WHERE salesmanagerName = m.name 
                   AND MONTH(add_customer.current_Date) = MONTH(m.current_date) 
                   AND YEAR(add_customer.current_Date) = YEAR(m.current_date)
                ) * m.commission
            )) AS total
            FROM miniadmin_tb m
            WHERE m.name = '$selectedMiniadmin' 
              AND m.salary IS NOT NULL 
              AND m.salary != ''
        ";
        $result = mysqli_query($con, $totalBalanceQuery);
        $data = mysqli_fetch_assoc($result);
        $totalRawBalance = floatval($data['total']);

        // Get total paid so far
        $paymentQuery = "SELECT SUM(Payment) AS totalPayment FROM salary_payment WHERE miniadmin_name = '$selectedMiniadmin'";
        $paymentResult = mysqli_query($con, $paymentQuery);
        $paymentData = mysqli_fetch_assoc($paymentResult);
        $totalPaid = floatval($paymentData['totalPayment'] ?? 0);

        // Final balance
        $total_balance = $totalRawBalance - $totalPaid;

        // Insert payment if amount provided
        if (!empty($paymentAmount)) {
            $balanceLeft = $total_balance - floatval($paymentAmount);

            $insertQuery = "INSERT INTO salary_payment 
                            (miniadmin_name, Total_balance, Payment, modeOfPayment, Balance_left)
                            VALUES ('$selectedMiniadmin', '$total_balance', '$paymentAmount', '$modeOfPayment', '$balanceLeft')";
            mysqli_query($con, $insertQuery);

            // Send notification
            sendSalaryPaymentEmail($selectedMiniadmin, $total_balance, $paymentAmount, $modeOfPayment, $balanceLeft);

            $currentDate = date('Y-m-d H:i:s');

            $accountantPaymentQuery = "INSERT INTO accountant_payments (name, payment_amount, payment_date, vendor_or_miniadmin, mode_of_payment) 
                           VALUES ('$selectedMiniadmin', '$paymentAmount', '$currentDate', 'Salary', '$modeOfPayment')";
            mysqli_query($con, $accountantPaymentQuery);

            echo "<script>alert('Payment recorded successfully!'); window.location.href='salary_payment.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Please select a miniadmin.');</script>";
    }
}

function sendSalaryPaymentEmail($miniadminName, $totalBalance, $paymentAmount, $modeOfPayment, $balanceLeft)
{
    global $con;

    $emailQuery = "SELECT email, phone FROM miniadmin_tb WHERE name = '$miniadminName' LIMIT 1";
    $emailResult = mysqli_query($con, $emailQuery);
    $emailData = mysqli_fetch_assoc($emailResult);
    $miniadminEmail = $emailData['email'];
    $miniadminPhone = $emailData['phone'];

    if (!$miniadminEmail) return;

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'shivamiastroworld@gmail.com';
        $mail->Password = 'bnzoqjyafwbthilu';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('shivamiastroworld@gmail.com', 'Best Water');
        $mail->addAddress($miniadminEmail, $miniadminName);

        $mail->isHTML(true);
        $mail->Subject = 'Salary Payment Notification';
        $mail->Body = "Dear $miniadminName,<br><br>
                       We are pleased to inform you that your salary payment has been recorded.<br><br>
                       <strong>Total Balance:</strong> ₹$totalBalance<br>
                       <strong>Payment Amount:</strong> ₹$paymentAmount<br>
                       <strong>Mode of Payment:</strong> $modeOfPayment<br>
                       <strong>Remaining Balance:</strong> ₹$balanceLeft<br><br>
                       Thank you for your hard work and dedication.<br><br>
                       Regards,<br>
                       Your Company Name";

        $mail->send();
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

    // Send SMS
    // $message = urlencode("Dear parents, Kindly submit your ward $miniadminName along with $paymentAmount. Principal Janki Children Academy");

    // $username = urlencode("u749");
    // $msg_token = urlencode("9SmJvm");
    // $sender_id = urlencode("JCADDN");
    // $sms_api_url = "https://manage.hivemsg.com/api/send_transactional_sms.php?username=$username&msg_token=$msg_token&sender_id=$sender_id&message=$message&mobile=$miniadminPhone";

    // file_get_contents($sms_api_url);
}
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
    </style>
    <style>
        .ripple-background {
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(0, 123, 255, 0.15), transparent 70%);
            border-radius: 50%;
            z-index: 0;
            animation: ripple 6s infinite ease-in-out;
        }

        @keyframes ripple {
            0% {
                transform: scale(0.8);
                opacity: 0.7;
            }

            50% {
                transform: scale(1.2);
                opacity: 0.3;
            }

            100% {
                transform: scale(0.8);
                opacity: 0.7;
            }
        }

        #welcomeSection {
            position: relative;
            z-index: 1;
            background: linear-gradient(145deg, #ffffff, #f0f8ff);
        }


        /* Form container with a max-width */
        .form-container {
            max-width: 600px;
            /* Set a maximum width for the form */
            margin: 0 auto;
            /* Center the form on the page */
            padding: 20px;
            /* Add padding for spacing */
            background: linear-gradient(145deg, #ffffff, #f0f8ff);
            /* Light background color */
            border-radius: 8px;
            /* Rounded corners */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            /* Add subtle shadow for depth */
        }

        /* Style form groups */
        .form-group {
            margin-bottom: 20px;
            /* Add spacing between form fields */
        }

        /* Form labels */
        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
            /* Space between label and input */
            color: #333;
            /* Dark color for labels */
        }

        /* Style input fields */
        .form-control {
            width: 100%;
            /* Ensure inputs take the full width of their parent */
            padding: 5px;
            /* Add padding for better readability */
            border: 1px solid #ccc;
            /* Light border */
            border-radius: 8px;
            /* Round the edges of the input fields */
            box-sizing: border-box;
            /* Ensure padding doesn't overflow the width */
            font-size: 14px;
            /* Adjust font size */
        }

        /* Button Styling */
        .btn-primary {
            width: 100%;
            /* Button should take full width */
            padding: 12px;
            font-size: 16px;
            background-color: #007bff;
            /* Blue background */
            border: none;
            border-radius: 8px;
            color: white;
            cursor: pointer;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            /* Darker shade on hover */
        }

        /* Style for the product dropdown */
        #productList select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* Adjustments for Total Price and Balance Inputs */
        #totalPrice,
        #totalBalance {
            background-color: #e9ecef;
            /* Light gray background to indicate readonly */
            cursor: not-allowed;
            /* Indicate the field is not editable */
        }

        /* Ensuring everything looks aligned and clean */
        .form-container button {
            margin-top: 10px;
            /* Ensure there's space between the button and the inputs */
        }
    </style>


</head>

<body>
    <?php include("./include/header_manager.php") ?>


    <!--====== HEADER PART START ======-->

    <section id="page-banner" class=" pb-5 " style="background-color:black; padding-top: 150px;">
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


    <!--====== PAGE BANNER PART ENDS ======-->


    <!--====== Manager Dashboard Layout START ======-->
    <!--====== Dashboard Section START ======-->
    <section id="dashboard-part" class="py-5" style="background: #f0f8ff;">

        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">
                <!-- Sidebar Menu -->
                <div class="col-lg-3 col-md-4 p-4 sidebar-custom">
                    <?php include("include/account_sidebar.php") ?>
                </div>
                <!-- Main Content -->
                <div class="col-lg-9 col-md-8 p-4">
                    <form action="" method="POST" class="form-container">
                        <div class="row">
                            <div class="form-group col-6">
                                <label for="miniadminName">Select Miniadmin</label>
                                <select name="miniadminName" id="miniadminName" class="form-control" onchange="this.form.submit()">
                                    <option value="">Select Miniadmin</option>
                                    <?php
                                    mysqli_data_seek($miniadminsResult, 0); // reset result pointer
                                    while ($miniadmin = mysqli_fetch_assoc($miniadminsResult)) { ?>
                                        <option value="<?= $miniadmin['name'] ?>" <?= ($miniadmin['name'] == $selectedMiniadmin) ? 'selected' : '' ?>>
                                            <?= $miniadmin['name'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group col-6">
                                <label for="totalBalance">Total Balance</label>
                                <input type="text" id="totalBalance" name="totalBalance" class="form-control" value="<?= $total_balance ?>" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-6">
                                <label for="paymentAmount">Payment</label>
                                <input type="text" id="paymentAmount" name="paymentAmount" class="form-control">
                            </div>
                            <div class="form-group col-6">
                                <label for="modeOfPayment">Mode of Payment</label>
                                <select name="modeOfPayment" id="modeOfPayment" class="form-control" required>
                                    <option value="">Select Payment Mode</option>
                                    <option value="Cash">Cash</option>
                                    <option value="UPI">UPI</option>
                                    <option value="Bank Transfer">Net Banking</option>
                                    <option value="Cheque">Debit</option>
                                    <option value="Credit">Credit</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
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

    <!-- Image -->

    <!-- Image -->
    <script>
        function fetchTotalBalance() {
            var miniadminName = document.getElementById('miniadminName').value;

            if (miniadminName) {
                $.ajax({
                    url: 'fetch_total_balance_salary.php',
                    type: 'GET',
                    data: {
                        miniadminName: miniadminName
                    },
                    success: function(response) {
                        var totalBalance = parseFloat(response);
                        document.getElementById('totalBalance').value = totalBalance.toFixed(2);
                    },
                    error: function() {
                        alert("Failed to fetch balance.");
                    }
                });
            } else {
                document.getElementById('totalBalance').value = '';
            }
        }

        // Optionally trigger on dropdown change:
        document.getElementById('miniadminName').addEventListener('change', fetchTotalBalance);
    </script>
</body>

</html>