<?php
ob_start();
session_start();

if (isset($_POST['btn1'])) {
    include('config/connection.php');

    $username1 = $_SESSION['u']=$_POST['u'];;
    $password1 = $_SESSION['p']=$_POST['p'];;
    $hashpassword = md5($password1);
    // $enteredOTP = $_POST['otp'];

    // Validate and sanitize user input here if needed

    // Step 1: Verify Username and Password
    // $query = "SELECT * FROM login WHERE `username`='$username1' AND `password`='$password1'";
    // $run = mysqli_query($con, $query) or die(mysqli_error($con));
    $query = "SELECT * FROM login WHERE `username`='$username1' AND `password`='$hashpassword'";
    $run = mysqli_query($con, $query) or die(mysqli_error($con));

    if (mysqli_num_rows($run) > 0) {
        
            // OTP is valid

            // You may want to delete the used OTP record from the table here
            // Example: mysqli_query($con, "DELETE FROM otp_table WHERE username='$username1' AND otp='$enteredOTP'");

            // Set a session variable to indicate that the user is logged in
            $_SESSION['authenticated'] = true;
            
            // Redirect to the dashboard or wherever they should go after successful login
            header("Location: home.php?success=1"); // Change to the appropriate page
            exit();
      
    } else if (empty($username1)) {
        // Empty username, show an error message
        header("Location: login.php?wrong=2");
        exit();
    } else {
        // Invalid username or password, show an error message
        header("Location: login.php?wrong=2");
        exit();
    }
}

ob_flush();
?>
