<?php
include('admin/config/connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['phone'])) {
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $response = ['exists' => false];

    $query = "SELECT * FROM add_customer WHERE phone = '$phone' LIMIT 1";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $customer = mysqli_fetch_assoc($result);
        $response = [
            'exists' => true,
            'name' => $customer['name'],
            'email' => $customer['email'],
            'address' => $customer['address'],
            'password' => $customer['password']
        ];
    }

    echo json_encode($response);
}
?>
