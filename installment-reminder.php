<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
include('admin/config/connection.php');

date_default_timezone_set("Asia/Kolkata");
$today = date('Y-m-d');

// Query to get due_date today or 7 days from today
$query = "
    SELECT i.*, c.name, c.email, c.phone
    FROM installments i
    JOIN add_customer c ON i.customer_id = c.id
    WHERE 
        (i.due_date = ? OR i.due_date = ?)
        AND i.sent_on IS NULL
        AND i.status != 'paid'
";

$stmt = $con->prepare($query);
$seven_days_ahead = date('Y-m-d', strtotime('-7 days'));
$stmt->bind_param("ss", $today, $seven_days_ahead);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $name = $row['name'];
    $email = $row['email'];
    $phone = $row['phone'];
    $due_date = $row['due_date'];
    $amount = $row['amount'];
    $installment_number = $row['installment_number'];

    // Email Reminder
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'shivamiastroworld@gmail.com';
        $mail->Password = 'bnzoqjyafwbthilu'; // Use App Password here
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('shivamiastroworld@gmail.com', 'Best Water');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Installment Due Reminder';
        $mail->Body = "
            Dear $name,<br><br>
            This is a reminder that your installment (No. $installment_number) of ₹$amount is due on <strong>$due_date</strong>.<br><br>
            Please ensure timely payment to avoid any inconvenience.<br><br>
            Best Regards,<br>
            Best Water Team
        ";

        $mail->send();
    } catch (Exception $e) {
        echo "Email error for $email: " . $mail->ErrorInfo;
        continue; // Skip SMS and DB update if email fails
    }

    // SMS Reminder
    $msg = urlencode("Reminder: Installment ₹$amount is due on $due_date. - Best Water");
    $sms_api = "https://manage.hivemsg.com/api/send_transactional_sms.php?username=u749&msg_token=9SmJvm&sender_id=JCADDN&message=$msg&mobile=$phone";
    file_get_contents($sms_api);

    // Update sent_on date to today
    $update = $con->prepare("UPDATE installments SET sent_on = ? WHERE id = ?");
    $update->bind_param("si", $today, $row['id']);
    $update->execute();
}

echo "Reminders processed.";
?>
