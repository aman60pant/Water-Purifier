<?php
ob_start();
session_start();
include('config/connection.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <!--CDN--->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prefixfree/1.0.7/prefixfree.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!--./CDN--->
    <!--custom css-->
    <link rel="stylesheet" href="css/login.css">
    <link href="css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!--./custom css-->
    <style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: url('img/pexels-igorwfaoro-1582619.jpg') no-repeat center center fixed;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .login-container {
        background: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        max-width: 400px;
        width: 100%;
    }

    .login-container h2 {
        text-align: center;
        color: #007BFF;
        margin-bottom: 20px;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        font-size: 14px;
    }

    .checkbox-group input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin-right: 10px;
        accent-color: #007BFF;
        cursor: pointer;
    }

    .login_btn {
        width: 100%;
        background-color: #007BFF;
        color: white;
        border: none;
        padding: 12px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .login_btn:hover {
        background-color: #0056b3;
        transform: scale(1.03);
        box-shadow: 0 6px 12px rgba(0, 123, 255, 0.4);
    }

    .captcha-section {
        margin: 10px 0;
    }

    #txtCaptchaDiv {
        background-color: #000;
        color: #FFF;
        padding: 5px 10px;
        border-radius: 5px;
        font-weight: bold;
        display: inline-block;
        margin-top: 5px;
    }

    input::placeholder {
        color: #888;
    }

    label {
        font-weight: 600;
        color: #333;
    }
    </style>
</head>

<body>

    <div class="login_form">
        <div class="login_header">
            <h1>Best Water</h1>
        </div>
        <form class="login-container" action="login_get.php" method="post" autocomplete="off"
            onsubmit="return checkform(this);">
            <h2>Best Water Admin Login</h2>

            <input type="text" name="u" placeholder="Username" required>
            <input type="password" name="p" placeholder="Password" required id="myInput">

            <div class="flex">
                <input type="checkbox" id="showPassword" onclick="myFunction()"
                    style="width: 20px; height: 20px; margin-right: 10px;">
                <label for="showPassword">Show Password</label>
            </div>

            <div class="captcha-section">
                <label>Captcha Code:</label>
                <span id="txtCaptchaDiv"></span>
            </div>

            <input type="hidden" id="txtCaptcha" />
            <input type="text" name="txtInput" id="txtInput" placeholder="Enter Captcha Code" required />

            <button name="btn1" type="submit" class="login_btn">Login</button>
        </form>

        <script type="text/javascript">
        function checkform(theform) {
            var why = "";

            if (theform.txtInput.value == "") {
                why += "- Please fill Captcha code.\n";
            }
            if (theform.txtInput.value != "") {
                if (ValidCaptcha(theform.txtInput.value) == false) {
                    why += "- Captcha code did not match.\n";
                }
            }
            if (why != "") {
                alert(why);
                return false;
            }
        }

        //Generates the captcha function
        var a = Math.ceil(Math.random() * 9) + '';
        var b = Math.ceil(Math.random() * 9) + '';
        var c = Math.ceil(Math.random() * 9) + '';
        var d = Math.ceil(Math.random() * 9) + '';
        var e = Math.ceil(Math.random() * 9) + '';
        var f = Math.ceil(Math.random() * 9) + '';

        var code = a + b + c + d + e + f;
        document.getElementById("txtCaptcha").value = code;
        document.getElementById("txtCaptchaDiv").innerHTML = code;

        // Validate the Entered input aganist the generated security code function
        function ValidCaptcha() {
            var str1 = removeSpaces(document.getElementById('txtCaptcha').value);
            var str2 = removeSpaces(document.getElementById('txtInput').value);
            if (str1 == str2) {
                return true;
            } else {
                return false;
            }
        }

        // Remove the spaces from the entered and generated code
        function removeSpaces(string) {
            return string.split(' ').join('');
        }
        </script>
        <script>
        function myFunction() {
            var x = document.getElementById("myInput");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
        </script>

        <!-- javascript for Sweet Alerts -->
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</body>

</html>
<?php
if (isset($_GET['wrong'])) {
    if ($_GET['wrong'] == 2) {
?>
<script>
swal({
    icon: 'error',
    title: 'Oops...',
    text: 'Either Username or Password or Both are Wrong!',

});
</script>
<?php
    }
}
?>
<?php
if (isset($_GET['success'])) {
    if ($_GET['success'] == 1) {
?>
<script>
swal({
    icon: 'error',
    title: 'Oops...',
    text: 'Either Username or Password or Both are Wrong!',

});
</script>
<?php
    }
}
?>
<?php
if (isset($_GET['logout'])) {
    if ($_GET['logout'] == 3) {
?>
<script>
swal({
    icon: 'success',
    title: 'Logged Out Successfully...',


});
</script>
<?php
    }
}
?>




<?php
if (isset($_GET['change'])) {
    if ($_GET['change'] == 3) {
?>
<script>
swal({
    icon: 'success',
    title: 'Password Changed.!',
    text: 'Please Login With New Password..!!',

});
</script>
<?php
    }
}
?>
<?php
session_destroy();
?>
<?php
ob_flush();
?>