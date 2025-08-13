<?php
ob_start();
session_start();

// Turn on all error reporting
error_reporting(E_ALL);

// Display errors on the browser
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
// Include PHPMailer files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';
if (!$_SESSION['u']) {
    header('location:login.php');
}

include("config/connection.php");
?>

<?php
if (isset($_GET['role']))
    $role = $_GET['role'];
?>

<?php
if (isset($_POST['submit'])) {

    // Escape and sanitize form values
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $phone = mysqli_real_escape_string($con, $_POST['mobile']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['pass']);
    $role = mysqli_real_escape_string($con, $_POST['role']);
  



    // Image upload
    $targetDir = "image-subadmin/";
    $imageName = basename($_FILES["image"]["name"]);
    $targetFilePath = ""; // Will hold final image path

    if (!empty($imageName)) {
        $targetFilePath = $targetDir . $imageName;
        $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($imageFileType, $allowedTypes)) {
            echo "Only JPG, JPEG, PNG & GIF files are allowed.";
            exit();
        }

        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            echo "Image upload failed.";
            exit();
        }
    } else {
        // Set default image based on title
        if ($title === 'Mr.') {
            $targetFilePath = "./images/male_user.png";
        } else if ($title === 'Mरु.' || $title === 'Ms.') {
            $targetFilePath = "./images/female_user.png";
        }
    }



    // Check for existing user with same phone and role
    $checkQuery = "SELECT * FROM miniadmin_tb WHERE phone='$phone' AND role='$role'";
    $checkResult = mysqli_query($con, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        header("location:add_miniadmin.php?d=3&role=$role");
        exit();
    }
    $insert = "INSERT INTO miniadmin_tb 
    (title, name, phone, email, password, role, image) 
    VALUES 
   ('$title', '$name', '$phone', '$email', '$password', '$role', " .
        ($targetFilePath ? "'$targetFilePath'" : "NULL") . ")";
    if (mysqli_query($con, $insert)) {

       // $mail = new PHPMailer(true);

       // try {
            //Server settings
        //    $mail->isSMTP();
        //    $mail->Host       = 'smtp.gmail.com'; // SMTP server
        //    $mail->SMTPAuth   = true;
         //   $mail->Username   = 'shivamiastroworld@gmail.com'; // Your email
         //   $mail->Password   = 'bnzoqjyafwbthilu'; // Use App Password if 2FA
         //   $mail->SMTPSecure = 'tls';
         //   $mail->Port       = 587;

            //Recipients
          //  $mail->setFrom('shivamiastroworld@gmail.com', 'Best Water');
          //  $mail->addAddress($email, $name);

            // Content
        //    $mail->isHTML(true);
         //   $mail->Subject = 'Welcome to the Admin Panel';
         //   $mail->Body    = "<h3>Hello $title $name,</h3>
                               //   <p>Your Sub-Admin account has been successfully created.</p>
                             //     <p><b>Login Details:</b></p>
                               //   <ul>
                                //    <li>Email: $email</li>
                               //     <li>Password: $password</li>
                              //      <li>Role: $role</li>
                               //   </ul>
                              //    <p>Thank you!</p>";

          //  $mail->send();


            // Send SMS using HiveMSG
          //  $phone_query = mysqli_prepare($con, "SELECT phone, name, password FROM miniadmin_tb WHERE phone = ? AND role = ?");
          //  if ($phone_query) {
            //    mysqli_stmt_bind_param($phone_query, 'ss', $phone, $role);
          //      mysqli_stmt_execute($phone_query);
            //    $phone_result = mysqli_stmt_get_result($phone_query);

           //     if ($phone_data = mysqli_fetch_assoc($phone_result)) {
            //        $customer_phone = $phone_data['phone'];
          //          $sms_name = urlencode($phone_data['name']);
            //        $sms_password = urlencode($phone_data['password']); 
//
              //      $message = urlencode("Dear parents, Kindly submit your ward $customer_phone along with $sms_password. Principal Janki Children Academy");

             //       $username = urlencode("u749");
             //       $msg_token = urlencode("9SmJvm");
             //       $sender_id = urlencode("JCADDN");

            //        $api_url = "https://manage.hivemsg.com/api/send_transactional_sms.php?username=$username&msg_token=$msg_token&sender_id=$sender_id&message=$message&mobile=$customer_phone";

              //      $sms_response = file_get_contents($api_url);
           //     }
       //     }



        //    header("location:add_miniadmin.php?a=1&role=$role");
     //   } catch (Exception $e) {
      //      echo "Mail could not be sent. Error: {$mail->ErrorInfo}";
     //   }
   // } else {
   //     echo "Database Error: " . mysqli_error($con);
   }
}
?>

<?php
if (isset($_GET['a']) && $_GET['a'] == 1) {
    echo "<script>alert('Mini Admin Registered..!!!!');</script>";
}

if (isset($_GET['d']) && $_GET['d'] == 1) {
    echo "<script>alert(\"Passwords Don't Match!! Try Again..!!\");</script>";
}

// if (isset($_GET['d']) && $_GET['d'] == 3) {
//     echo "<script>alert(\"Can't create.! Username with same role already exists..!!\");</script>";
// }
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
    <!--custom css-->
    <link href="css/custom-1.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>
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

        .tt3 {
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

            <!-- Begin Page Content -->
            <div class="container-fluid px-5">
                <!--body-->
                <div class="row">
                    <!--head-->
                    <div class="col-lg-12 col-xl-12">
                        <div class="">

                        </div>
                    </div>
                    <!--./head-->
                    <div class="col-lg-12 col-xl-12 mt-5">
                        <br>
                        <div class="form_box">
                            <div class="card-header">
                                <h4 class="font-weight-bold card-tittle text-white">
                                    Create &nbsp;<i class="fa-solid fa-arrow-right-arrow-left"></i>&nbsp;Sub-Admin
                                    </h3>
                            </div>
                            <div class="box-3 py-5 px-5">
                                <form action="" method="post" autocomplete="off" enctype="multipart/form-data">
                                    <div class="row">
                                        <!-- Title Dropdown -->
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label>Title<span style="color:red"> *</span></label>
                                                <select class="form-control" name="title" required>
                                                    <option value="">Select</option>
                                                    <option value="Mr.">Mr.</option>
                                                    <option value="Mrs.">Mrs.</option>
                                                    <option value="Ms.">Miss.</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Name -->
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Name<span style="color:red"> *</span></label>
                                                <input class="input form-control tt" type="text" name="name" placeholder="Enter Name" required />
                                            </div>
                                        </div>

                                        <!-- Phone -->
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label>Phone No.<span style="color:red"> *</span></label>
                                                <input class="input form-control tt" type="tel" name="mobile"
                                                    placeholder="Enter Mobile No." pattern="[0-9]{10}" maxlength="10"
                                                    required oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10);" />
                                                <small class="text-muted">Must be exactly 10 digits.</small>
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label>Email ID <span style="color:red"> *</span></label>
                                                <input class="input form-control tt" type="email" name="email" placeholder="Enter Email ID" required />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- Password -->
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Password<span style="color:red"> *</span></label>
                                                <button type="button" class="btn btn-danger" onclick="togglePassword()" tabindex="-1">Show</button>
                                                <input class="input form-control tt" type="password" name="pass" id="passwordField"
                                                    placeholder="Enter Password" />
                                            </div>
                                        </div>

                                        <!-- Role -->
                                        <div class="col-lg-4 mt-3">
                                            <div class="form-group">
                                                <label>Select Role<span style="color:red"> *</span></label>
                                                <select class="input form-control tt" name="role" id="role" required>
                                                    <option value="" selected>Choose Sub-Admin Role</option>
                                                    <?php
                                                    $sql = "SELECT * FROM create_subadmin_role ORDER BY id DESC";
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

                                        <!-- Image Upload -->
                                        <div class="col-lg-4 mt-3">
                                            <div class="form-group">
                                                <label>Image Upload
                                                    <small class="text-muted">(Only JPEG, PNG, JPG, and GIF formats allowed)</small>
                                                </label>
                                                <input class="form-control" style="height: 42px;" type="file"
                                                    name="image" id="imageInput" accept="image/*" />
                                                <img id="imagePreview" width="50" height="50" class="rounded-circle mt-2" style="display: none;" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- Salary -->


                                        <!-- Commission Per Product -->

                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12 mb-4">
                                            <button type="submit" name="submit" class="submit_btn">ADD SUB-ADMIN</button>
                                        </div>
                                    </div>
                                </form>

                                <!--form1-->
                                <div class="col-lg-12 col-xl-12">

                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
                <!--12-->
            </div>
            <!--row2-->
            <!--page matter-->
        </div>
        <!-- /.container-fluid -->
    </div>
    <!-- /#page-content-wrapper -->

    </div>
    <!-- /#wrapper -->

    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword() {
            const passInput = document.getElementById("passwordField");
            const toggleBtn = event.target;

            if (passInput.type === "password") {
                passInput.type = "text";
                toggleBtn.textContent = "Hide";
            } else {
                passInput.type = "password";
                toggleBtn.textContent = "Show";
            }
        }
    </script>

    <!-- Image -->
    <script>
        document.getElementById('imageInput').addEventListener('change', function() {
            const [file] = this.files;
            const preview = document.getElementById('imagePreview');
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'inline-block'; // Show image preview
            } else {
                preview.style.display = 'none'; // Hide if no file
            }
            []
        });
    </script>
    <!-- Image -->

</body>

</html>
<?php
ob_flush();
?>