<?php
session_start();
ob_start();

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// require 'vendor/autoload.php';
include('admin/config/connection.php');

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header('Location: manager-portal.php');
    exit();
}

// Fetch session values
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

// Get latest product list
$product_query = "
    SELECT pl1.* FROM product_list pl1
    INNER JOIN (
        SELECT product_name, MAX(product_list_date) AS latest_date
        FROM product_list
        GROUP BY product_name
    ) pl2 ON pl1.product_name = pl2.product_name AND pl1.product_list_date = pl2.latest_date
";
$product_result = mysqli_query($con, $product_query);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and assign
    $salesManagerId = trim($_POST['salesManagerId']);
    $salesmanagerName = trim($_POST['salesmanagerName']);
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $product_id = trim($_POST['product']);
    $product_name = trim($_POST['product_name']);
    $price = (float) $_POST['price'];
    $advance = (float) $_POST['advance'];
    $payment_method = trim($_POST['payment_method']);
    $current_location = trim($_POST['current_location']);
    $password_plain = trim($_POST['password']);
    $number_of_installments = (int) $_POST['number_of_installments'];

    // Validate installment logic
    if ($number_of_installments > 0 && $price >= $advance) {
        $installment_per_month = ($price - $advance) / $number_of_installments;
    } else {
        echo "<script>
        alert('Invalid input values.');
        window.location.href = 'create-customer.php';
    </script>";
        exit();
    }

    // Hash password
    $password_hashed = password_hash($password_plain, PASSWORD_BCRYPT);

    // Insert customer using prepared statement
    $stmt = $con->prepare("INSERT INTO add_customer
    (salesmanagerId, salesmanagerName, name, phone, email, address, product_id, product_name, price, Advance, Payment_method, current_location, password, number_of_installments, installment_per_month)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssssssdssssii", $salesManagerId, $salesmanagerName, $name, $phone, $email, $address, $product_id, $product_name, $price, $advance, $payment_method, $current_location, $password_hashed, $number_of_installments, $installment_per_month);

    if ($stmt->execute()) {
        $customer_id = $stmt->insert_id;

        // Insert Installments
        $installment_date = date('Y-m-d');
        for ($i = 1; $i <= $number_of_installments; $i++) {
            $due_date = date('Y-m-d', strtotime("+$i month", strtotime($installment_date)));
            $con->query("INSERT INTO installments (customer_id, installment_number, amount, due_date)
        VALUES ('$customer_id', '$i', '$installment_per_month', '$due_date')");
        }

        // Insert product service schedule into product-service-details table
        $purchase_date = date('Y-m-d'); // today's date
        $customer_name_safe = $con->real_escape_string($name);
        $product_name_safe = $con->real_escape_string($product_name);

        // Define service dates
        $service_schedule = [
            ['months' => 6, 'type' => '6 month',  'amount' => 'free'],
            ['months' => 12, 'type' => '12 month', 'amount' => 'free'],
            ['months' => 16, 'type' => '16 month', 'amount' => 'paid'],
        ];

        foreach ($service_schedule as $schedule) {
            $service_date = date('Y-m-d', strtotime("+{$schedule['months']} months", strtotime($purchase_date)));
            $service_type = $schedule['type'];
            $service_amount = $schedule['amount'];
            $status = 'not alloted';

            $stmt_service = $con->prepare("INSERT INTO `product-service-details`
        (customer_id, customer_name, product_name, purchase_date, service_date, service_type, service_amount, status, serviceman_id, serviceman_name)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NULL, NULL)");

            $stmt_service->bind_param("isssssss", $customer_id, $customer_name_safe, $product_name_safe, $purchase_date, $service_date, $service_type, $service_amount, $status);
            $stmt_service->execute();
            $stmt_service->close();
        }



        // Send SMS First
        // $message = urlencode("Dear parents, Kindly submit your ward $name along with $password_plain. Principal Janki Children Academy");
        // $mobile = urlencode($phone);
        // $username = urlencode("u749");
        // $msg_token = urlencode("9SmJvm");
        // $sender_id = urlencode("JCADDN");

        // $api_url = "https://manage.hivemsg.com/api/send_transactional_sms.php?username=$username&msg_token=$msg_token&sender_id=$sender_id&message=$message&mobile=$mobile";
        // $response = file_get_contents($api_url);

        // Check the response from the SMS API
        // if ($response === FALSE) {
        //     echo "SMS sending failed.";
        // } else {
        //     echo "SMS sent successfully.";
        // }


        // After sending SMS, send the email
        // $mail = new PHPMailer(true);
        // try {
        //     $mail->isSMTP();
        //     $mail->Host = 'smtp.gmail.com';
        //     $mail->SMTPAuth = true;
        //     $mail->Username = 'shivamiastroworld@gmail.com';
        //     $mail->Password = 'bnzoqjyafwbthilu'; // 🔐 Store in .env or external config!
        //     $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        //     $mail->Port = 587;

        //     $mail->setFrom('shivamiastroworld@gmail.com', 'Best Water');
        //     $mail->addAddress($email, $name);

        //     $mail->isHTML(true);
        //     $mail->Subject = 'Your Account Details';
        //     $mail->Body = "
        // Dear $name,<br><br>
        // Your account has been created successfully.<br><br>
        // <strong>Username:</strong> $email<br>
        // <strong>Password:</strong> $password_plain<br><br>
        // Best Regards,<br>Best Water";

        //     $mail->send();

            // Store receipt session data
            $_SESSION['receipt_data'] = [
                'customer_id' => $customer_id,
                'name' => $name,
                'email' => $email,
                'product_name' => $product_name,
                'price' => $price,
                'advance' => $advance,
                'number_of_installments' => $number_of_installments,
                'installment_per_month' => $installment_per_month,
                'current_location' => $current_location,
            ];

            echo "<script>
            alert('Customer account created and SMS sent successfully!');
            window.location.href = 'receipt-template.php';
        </script>";
            exit();
        // } catch (Exception $e) {
        //     echo "Mailer Error: " . $mail->ErrorInfo;
        // }
    } else {
        echo "Error saving customer: " . $stmt->error;
    }

    $stmt->close();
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

        .scrollable-form {
            max-height: 400px;
            /* adjust this height as needed */
            overflow-y: auto;
            /* enables vertical scrollbar */
            padding-right: 10px;
            /* prevents content from hiding behind scrollbar */
        }

        /* Optional: add a subtle scrollbar style */
        .scrollable-form::-webkit-scrollbar {
            width: 8px;
        }

        .scrollable-form::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }

        .scrollable-form::-webkit-scrollbar-track {
            background-color: #f1f1f1;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <?php include("./include/header_manager.php") ?>


    <!-- Page Banner -->
    <section id="page-banner" class=" pb-5 bg_cover" style="background-color: black; padding-top: 150px;">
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

    <!-- Manager Dashboard Layout -->
    <section id="dashboard-part" class="py-5" style="background: #f0f8ff;">
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">

                <!-- Sidebar Menu -->
                <div class="col-lg-3 col-md-4 p-4 sidebar-custom">
                    <?php include('include/sales-sidebar.php') ?>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9 col-md-8 p-4">
                    <div id="welcomeSection" class="p-5 bg-light rounded-4 shadow-sm position-relative overflow-hidden">
                        <!-- Customer Form -->
                        <div class="scrollable-form">
                            <form method="POST" class="p-4 bg-light rounded-4 shadow-sm ">
                                <h4 class="mb-3">Customer Details</h4>
                                <!-- Sales Manager ID and Name -->
                                <div class="mb-3 d-none">
                                    <label for="salesmanagerId" class="form-label fw-semibold">Sales Manager ID</label>
                                    <input type="text" class="form-control" id="salesmanagerId" name="salesManagerId" value="<?= htmlspecialchars($id) ?>" readonly>
                                </div>
                                <div class="mb-3 d-none">
                                    <label for="SalesmanagerName" class="form-label fw-semibold">Sales Manager Name</label>
                                    <input type="text" class="form-control" id="salesmanagerName" name="salesmanagerName" value="<?= htmlspecialchars($name) ?>" readonly>
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="phone" name="phone" required oninput="checkPhone()" maxlength="10" pattern="\d{10}" title="Phone number must be exactly 10 digits">

                                    <div id="phone-error" style="color: red; font-size: 14px; display: none;">
                                        Phone number must be exactly 10 digits.
                                    </div>
                                </div>

                                <!-- Customer Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required placeholder="Enter Email" required />
                                    <div id="emailError" class="text-danger" style="display:none;"><?php echo $email_error; ?></div>
                                </div>

                                <!-- Customer Name -->
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required placeholder="Enter Customer Name">
                                </div>




                                <!-- Password Section -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="d-flex">
                                        <input type="text" class="form-control" id="password" name="password" readonly placeholder="Generated Password">
                                        <button type="button" class="btn btn-success ms-2" onclick="generateNewPassword()">Generate Password</button>
                                        <button type="button" class="btn btn-info ms-2" onclick="togglePassword()">Show</button>
                                    </div>
                                </div>

                                <!-- Address Section -->
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <input type="text" class="form-control" id="address" name="address" required placeholder="Enter Address">
                                </div>

                                <!-- Product Dropdown -->
                                <div class="mb-3">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label for="product" class="form-label">Product</label>
                                            <select class="form-control" id="product" name="product" required onchange="updateProductDetails()">
                                                <option value="">Select a product</option>
                                                <?php
                                                while ($product = mysqli_fetch_assoc($product_result)) {
                                                    echo '<option value="' . $product['id'] . '" data-price="' . $product['product_price'] . '" data-name="' . $product['product_name'] . '">' . $product['product_name'] . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-lg-6">
                                            <input type="hidden" id="product_name" name="product_name" required>
                                            <div class="mb-3">
                                                <label for="price" class="form-label">Price</label>
                                                <input type="text" class="form-control" id="price" name="price" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="advance" class="form-label">Advance</label>
                                    <input type="text" class="form-control" id="advance" name="advance" required oninput="validateAdvance()" placeholder="Enter Advance" required>
                                </div>
                                <div class="mb-3">
                                    <label for="payment_method" class="form-label">Payment Method</label>
                                    <select class="form-control" id="payment_method" name="payment_method" required>
                                        <option value="Cash">Cash</option>
                                        <option value="Cash">Net Banking</option>

                                        <option value="Credit">Credit</option>
                                        <option value="Credit">Debit</option>
                                        <option value="Cheque">UPI</option>
                                    </select>
                                </div>

                                <!-- Number of Installments (Fixed) -->
                                <!-- Number of Installments (Now Editable) -->
                                <div class="mb-3">
                                    <!-- Number of Installments (Now Editable) -->
                                    <div class="mb-3">
                                        <label for="number_of_installments" class="form-label">Number of Installments</label>
                                        <input type="text" class="form-control" id="number_of_installments" name="number_of_installments" value="7" readonly>
                                    </div>


                                    <!-- Installment Per Month (Calculated) -->
                                    <div class="mb-3">
                                        <label for="installment_per_month" class="form-label">Installment Per Month</label>
                                        <input type="text" class="form-control" id="installment_per_month" name="installment_per_month" readonly>
                                    </div>

                                    <!-- Customer Current Location -->
                                    <div class="mb-3">
                                        <label for="current_location" class="form-label">Current Location</label>
                                        <input type="text" class="form-control" id="current_location" name="current_location" placeholder="Click the button to fetch address..." readonly required>
                                        <button type="button" class="btn btn-info mt-2" onclick="getCurrentLocation()">Get My Current Location</button>
                                    </div>

                                    <div id="location-map" style="margin-top: 20px; display: none;">
                                        <h5>Map Showing Your Location</h5>
                                        <iframe id="location-iframe" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                                    </div>

                                    <button type="submit" class="btn btn-primary" id="submitButton">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include('./include/footer.php') ?>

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
                password += characters.charAt(Math.floor(Math.random() * characters.length));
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


        function checkPhone() {
            const phoneInput = document.getElementById('phone');
            const phoneValue = phoneInput.value;

            if (!phoneValue) return;

            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'check_phone_and_fetch.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (this.status === 200) {
                    const response = JSON.parse(this.responseText);

                    if (response.exists) {
                        if (confirm("Phone number already exists! Fetching data automatically.")) {
                            document.getElementById('name').value = response.name;
                            document.getElementById('email').value = response.email;
                            document.getElementById('address').value = response.address;
                            document.getElementById('password').value = response.password;
                        }
                    }
                }
            };
            xhr.send('phone=' + encodeURIComponent(phoneValue));
        }
    </script>

    <script>
        function getCurrentLocation() {
            if (!navigator.geolocation) {
                alert("Geolocation is not supported by this browser.");
                return;
            }

            navigator.geolocation.getCurrentPosition(
                async function(position) {
                        const lat = position.coords.latitude;
                        const lon = position.coords.longitude;

                        console.log("LAT:", lat, "LON:", lon);

                        try {
                            const url = `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json&addressdetails=1`;
                            const response = await fetch(url, {
                                headers: {
                                    "User-Agent": "LocationFetcherApp/1.0"
                                }
                            });

                            const data = await response.json();

                            if (data && data.display_name) {
                                document.getElementById("current_location").value = data.display_name;

                                // Show the map using Google Maps Embed
                                document.getElementById("location-iframe").src =
                                    `https://maps.google.com/maps?q=${lat},${lon}&z=15&output=embed`;
                                document.getElementById("location-map").style.display = "block";
                            } else {
                                alert("Could not retrieve address.");
                            }
                        } catch (err) {
                            alert("Error retrieving location details.");
                            console.error(err);
                        }
                    },
                    function(error) {
                        alert("Location access denied or not available.");
                        console.error(error);
                    }, {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
            );
        }
    </script>

    <script>
        function calculateInstallment() {
            var price = parseFloat(document.getElementById('price').value) || 0;
            var advance = parseFloat(document.getElementById('advance').value) || 0;
            var numberOfInstallments = 7;


            if (price > 0 && advance >= 0 && price >= advance && numberOfInstallments > 0) {
                var installment = (price - advance) / numberOfInstallments;
                document.getElementById('installment_per_month').value = installment.toFixed(2);
            } else {
                document.getElementById('installment_per_month').value = '';
            }
        }

        // Ensure the function triggers when the number of installments is entered


        document.getElementById('advance').addEventListener('input', calculateInstallment);
        document.getElementById('product').addEventListener('change', function() {
            updateProductDetails();
            calculateInstallment();
        });
        document.getElementById('number_of_installments').addEventListener('input', calculateInstallment);
    </script>

    </script>

</body>

</html>