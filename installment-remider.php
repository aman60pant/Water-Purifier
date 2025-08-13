<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
include('admin/config/connection.php');

$today = date('Y-m-d');

// Fetch all unpaid installments
$installment_query = "
    SELECT i.*, c.name, c.email 
    FROM installments i
    JOIN add_customer c ON i.customer_id = c.id
    WHERE i.status != 'Paid'
";

$result = mysqli_query($con, $installment_query);

while ($row = mysqli_fetch_assoc($result)) {
    $name = $row['name'];
    $email = $row['email'];
    $installment_no = $row['installment_number'];
    $amount = $row['amount'];
    $due_date = $row['due_date'];

    // Calculate 7 days before due_date
    $reminder_date = date('Y-m-d', strtotime($due_date . ' -7 days'));

    // Send email only if today is 7 days before due date or on due date
    if ($today === $reminder_date || $today === $due_date) {
        // Email content
        $subject = "Installment Reminder - Installment #$installment_no Due";

        if ($today === $due_date) {
            $message = "Dear $name,<br><br>This is a reminder that your installment <strong>#{$installment_no}</strong> of रु.{$amount} is <strong>due today</strong> ($due_date).<br><br>Please make your payment on time.<br><br>Best Regards,<br>Best Water";
        } elseif ($today === $reminder_date) {
            $message = "Dear $name,<br><br>This is a reminder that your installment <strong>#{$installment_no}</strong> of रु.{$amount} is due on <strong>$due_date</strong> (in 7 days).<br><br>Please prepare for payment.<br><br>Best Regards,<br>Best Water";
        }

        // Send email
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
            $mail->addAddress($email, $name);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;

            $mail->send();
            echo "✅ Reminder sent to $email for Installment #$installment_no due on $due_date<br>";
        } catch (Exception $e) {
            echo "❌ Error sending mail to $email: {$mail->ErrorInfo}<br>";
        }
    }
}
?>
