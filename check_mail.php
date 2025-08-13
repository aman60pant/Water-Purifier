<?php
include('admin/config/connection.php');

if (isset($_POST['email'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $query = "SELECT * FROM add_customer WHERE email = '$email'";
    $result = mysqli_query($con, $query);

    echo mysqli_num_rows($result) > 0 ? 'taken' : 'available';
}
?>
