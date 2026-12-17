<?php

class RegisterController
{
    private const USER_TYPES = ['youth', 'student', 'adult', 'senior'];

    private $userRepository;

    public function __construct($userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function index()
    {
        $redirect = $_POST['redirect'] ?? $_GET['redirect'] ?? '/cinema/index.php';

        // kun tillad redirects inden for vores egen hjemmeside.
        if (
            !is_string($redirect) ||
            !str_starts_with($redirect, '/cinema/') ||
            str_starts_with($redirect, '//')
        ) {
            $redirect = '/cinema/index.php';
        }

        $errors = [];

        $old = [
            'name' => '',
            'email' => '',
            'birthday' => '',
            'user_type' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = trim($_POST['name'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $birthdayInput = $_POST['birthday'] ?? '';
            $userType = $_POST['user_type'] ?? '';

            $old = [
                'name' => $name,
                'email' => $email,
                'birthday' => is_string($birthdayInput) ? $birthdayInput : '',
                'user_type' => is_string($userType) ? $userType : ''
            ];

            $errors = $this->validate(
                $name,
                $email,
                $password,
                $confirmPassword,
                $birthdayInput,
                $userType
            );

            if (empty($errors)) {
                $birthday = $birthdayInput !== '' ? $birthdayInput : null;

                $errors = $this->register(
                    $name,
                    $email,
                    $password,
                    $birthday,
                    $userType,
                    $redirect
                );
            }
        }

        return [
            'errors' => $errors,
            'redirect' => $redirect,
            'old' => $old
        ];
    }

    private function validate(
        $name,
        $email,
        $password,
        $confirmPassword,
        $birthdayInput,
        $userType
    ) {
        $errors = [];

        if ($name === '') {
            $errors[] = "Please enter your name.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }

        if (strlen($password) < 8) {
            $errors[] = "Password must contain at least 8 characters.";
        }

        if ($password !== $confirmPassword) {
            $errors[] = "Passwords do not match.";
        }

        if (!in_array($userType, self::USER_TYPES, true)) {
            $errors[] = "Please select a valid customer type.";
        }

        // fødselsdag er valgfrit.
        if ($birthdayInput !== '') {
            $date = is_string($birthdayInput)
                ? DateTime::createFromFormat('!Y-m-d', $birthdayInput)
                : false;

            if (
                !$date ||
                $date->format('Y-m-d') !== $birthdayInput ||
                $date > new DateTime('today')
            ) {
                $errors[] = "Please enter a valid birthday.";
            }
        }

        return $errors;
    }

    // laver en konto og logger brugeren ind, eller returnerer en fejlbesked.
    private function register($name, $email, $password, $birthday, $userType, $redirect)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $userId = $this->userRepository->registerUser(
                $name,
                $email,
                $passwordHash,
                $birthday,
                date('Y-m-d'),
                $userType
            );
        } catch (mysqli_sql_exception $e) {

            // 1062 = duplicate entry
            if ((int) $e->getCode() === 1062) {
                return ["An account with this email address already exists."];
            }

            error_log($e->getMessage());

            return ["Could not create your account. Please try again."];
        }

        if (!$userId) {
            return ["Could not create your account. Please try again."];
        }

        $roleRow = $this->userRepository->getUserRole($userId);

        session_regenerate_id(true);

        $_SESSION['user_id'] = $userId;
        $_SESSION['role'] = $roleRow['role'] ?? '';

        header("Location: " . $redirect);
        exit;
    }
}
