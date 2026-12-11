<?php

class ContactController
{
    private EmailService $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    public function sendMessage(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /cinema/index.php');
            exit;
        }

        $firstName = trim($_POST['nameFirst'] ?? '');
        $lastName = trim($_POST['nameLast'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $message = trim($_POST['message'] ?? '');

        // Validate required fields.
        if (
            $firstName === '' ||
            $lastName === '' ||
            $email === '' ||
            $message === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $_SESSION['contactMessage'] = 'Please fill in all required fields with valid information.';
            $_SESSION['contactMessageType'] = 'error';

            header('Location: /cinema/index.php?page=contact');
            exit;
        }

        // Send the email.
        $sent = $this->emailService->sendContactMessage(
            $firstName,
            $lastName,
            $email,
            $phone,
            $message
        );

        if ($sent) {
            $_SESSION['contactMessage'] = 'Your message has been sent successfully!';
            $_SESSION['contactMessageType'] = 'success';
        } else {
            $_SESSION['contactMessage'] = 'Something went wrong while sending your message. Please try again.';
            $_SESSION['contactMessageType'] = 'error';
        }

        header('Location: /cinema/index.php?page=contact');
        exit;
    }
}
