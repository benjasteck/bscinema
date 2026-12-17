<?php

class AuthController
{
    private $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    //send til login hvis ikke logget ind, ellers bare fortsæt.
    public function requireLogin()
    {
        if (!isset($_SESSION['user_id'])) {
            $redirect = $_SERVER['REQUEST_URI'];

            header("Location: /cinema/views/login.php?redirect=" . urlencode($redirect));
            exit;
        }
    }

    // kun admin.
    public function requireAdmin()
    {
        $this->requireLogin();

        $user = $this->userRepository->getUserRole((int) $_SESSION['user_id']);

        // hvis forsøg på at tilgå admin-sektion uden at være admin.
        if (!$user) {
            session_unset();
            session_destroy();

            header("Location: /cinema/views/login.php");
            exit;
        }


        $_SESSION['role'] = $user->getRole();

        if ($user->getRole() !== 'admin') {
            http_response_code(403);
            exit("Access denied.");
        }
    }
}
