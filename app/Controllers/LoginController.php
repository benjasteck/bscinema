<?php

class LoginController
{
    private $userRepository;

    public function __construct($userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function index()
    {
        $errors = [];

        $redirect = $_POST['redirect'] ?? $_GET['redirect'] ?? '/cinema/index.php';

        if (
            !is_string($redirect) ||
            !str_starts_with($redirect, '/cinema/') ||
            str_starts_with($redirect, '//')
        ) {
            $redirect = '/cinema/index.php';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Please enter a valid email address.";
            }

            if ($password === '') {
                $errors[] = "Please enter your password.";
            }

            if (empty($errors)) {

                $user = $this->userRepository->getUserByEmail($email);

                if ($user && password_verify($password, $user->getPasswordHash())) {

                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user->getUserId();
                    $_SESSION['role'] = $user->getRole();

                    header("Location: " . $redirect);
                    exit;
                } else {
                    $errors[] = "Incorrect email or password.";
                }
            }
        }

        return [
            'errors' => $errors,
            'redirect' => $redirect
        ];
    }
}
