<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once dirname(__DIR__, 2) . '/PHPMailer/src/Exception.php';
require_once dirname(__DIR__, 2) . '/PHPMailer/src/PHPMailer.php';
require_once dirname(__DIR__, 2) . '/PHPMailer/src/SMTP.php';

class EmailService
{
    public function sendContactMessage(
        string $firstName,
        string $lastName,
        string $email,
        string $phone,
        string $message
    ): bool {
        $mail = new PHPMailer(true);

        try {
            $config = require __DIR__ . '/../../config/Mail.php';

            $mail->isSMTP();
            $mail->Host = $config['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $config['username'];
            $mail->Password = $config['password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $config['port'];

            $mail->setFrom($config['from_email'], $config['from_name']);
            $mail->addAddress($config['to_email'], $config['to_name']);
            $mail->addReplyTo($email, "$firstName $lastName");

            $mail->isHTML(true);
            $mail->Subject = 'New contact message from BSCinema';
            $mail->Body = "
    <h2>New contact message</h2>
    <p><strong>Name:</strong> " . htmlspecialchars($firstName . ' ' . $lastName, ENT_QUOTES, 'UTF-8') . "</p>
    <p><strong>Email:</strong> " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</p>
    <p><strong>Phone:</strong> " . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "</p>
    <p><strong>Message:</strong></p>
    <p>" . nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) . "</p>
";

            $mail->AltBody = "New contact message\n
                Name: $firstName $lastName\n
                Email: $email\n
                Phone: $phone\n
                Message: $message";

            $mail->send();

            return true;
        } catch (Exception $e) {
            error_log($mail->ErrorInfo);
            return false;
        }
    }
}
