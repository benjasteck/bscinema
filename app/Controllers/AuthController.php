<?php

class AuthController
{
    private $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Sends visitors who are not logged in to the login page.
     * After logging in they are returned to the page they asked for.
     */
    public function requireLogin()
    {
        if (!isset($_SESSION['user_id'])) {
            $redirect = $_SERVER['REQUEST_URI'];

            header("Location: /cinema/views/login.php?redirect=" . urlencode($redirect));
            exit;
        }
    }

    /**
     * Only lets admins through.
     *
     * The role is read from the database on every request instead of
     * trusting the value stored in the session at login. That way an admin
     * who is demoted or deleted loses access immediately.
     */
    public function requireAdmin()
    {
        $this->requireLogin();

        $user = $this->userRepository->getUserRole((int) $_SESSION['user_id']);

        // The account no longer exists: end the session.
        if (!$user) {
            session_unset();
            session_destroy();

            header("Location: /cinema/views/login.php");
            exit;
        }

        // Keep the session in step with the database (the nav reads it).
        $_SESSION['role'] = $user->getRole();

        if ($user->getRole() !== 'admin') {
            http_response_code(403);
            exit("Access denied.");
        }
    }
}
