<?php
session_start();
include('admin/config/connection.php');

function generateRandomPassword($length = 8) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $password = '';
    $maxIndex = strlen($chars) - 1;
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, $maxIndex)];
    }
    return $password;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['phone'])) {
    $phone = trim($_POST['phone']);
    $newPassword = generateRandomPassword(8);

    $tables = ['miniadmin_tb'];
    $isUpdated = false;

    foreach ($tables as $table) {
        $checkQuery = "SELECT 1 FROM $table WHERE phone = ?";
        $stmt = $con->prepare($checkQuery);
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->close();

            $updateQuery = "UPDATE $table SET password = ? WHERE phone = ? AND phone !=''";
            $updateStmt = $con->prepare($updateQuery);
            $updateStmt->bind_param("ss", $newPassword, $phone); // Use $hashedPassword if hashing
            if ($updateStmt->execute()) {
                $isUpdated = true;
            }
            $updateStmt->close();
        } else {
            $stmt->close();
        }
    }

    if ($isUpdated) {
        // Send SMS with new password
        $message = urlencode("Reminder Kindly submit the fee of your ward for the month of $newPassword with examination fee up to XXXX .JANKI CHILDREN ACADEMY");
        $username = urlencode("u749");
        $msg_token = urlencode("9SmJvm");
        $sender_id = urlencode("JCADDN");
        $mobile = urlencode($phone);
        $api = "https://manage.hivemsg.com/api/send_transactional_sms.php?username=$username&msg_token=$msg_token&sender_id=$sender_id&message=$message&mobile=$mobile";
        file_get_contents($api);

        echo "<script>alert('Password chnage successfully and SMS sent check your phone.'); window.location.href='manager-portal.php';</script>";
    } else {
        echo "<script>alert('Phone number not found in our records.'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.history.back();</script>";
}
?>
