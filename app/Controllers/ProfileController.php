<?php

class ProfileController
{
    private $userRepository;
    private $offerRepository;

    public function __construct($userRepository, $offerRepository)
    {
        $this->userRepository = $userRepository;
        $this->offerRepository = $offerRepository;
    }

    public function index()
    {
        $userId = $_SESSION['user_id'] ?? null;

        // Only logged-in visitors can see their profile.
        if (!$userId) {
            $this->redirect(
                "/cinema/views/login.php?redirect="
                    . urlencode("/cinema/views/profile.php")
            );
        }

        $userId = (int) $userId;

        $user = $this->userRepository->getUserById($userId);

        // The account no longer exists: end the session.
        if (!$user) {
            session_unset();
            session_destroy();

            $this->redirect("/cinema/views/login.php");
        }

        // Handle offer claims, then redirect so a refresh does not resubmit.
        if (
            $_SERVER['REQUEST_METHOD'] === 'POST' &&
            isset($_POST['claim_offer'])
        ) {
            $this->claimOffer($userId);

            $this->redirect("/cinema/views/profile.php");
        }

        $activeBookings = $this->userRepository->getUserActiveBookings($userId);
        $bookingHistory = $this->userRepository->getUserBookingHistory($userId);
        $offers = $this->offerRepository->getAvailableOffers($userId);

        // One-time flash message from a claim attempt.
        $offerMessage = $_SESSION['profile_offer_message'] ?? null;
        unset($_SESSION['profile_offer_message']);

        return [
            'user' => $user,
            'userInitial' => strtoupper(substr($user->getName() ?? '', 0, 1)),
            'activeBookings' => $activeBookings,
            'bookingHistory' => $bookingHistory,
            'offers' => $offers,
            'offerMessage' => $offerMessage
        ];
    }

    // ------------------------------------------------------------------
    // Offer claiming
    // ------------------------------------------------------------------

    private function claimOffer($userId)
    {
        $offerId = filter_input(INPUT_POST, 'offer_id', FILTER_VALIDATE_INT);

        if (!$offerId || $offerId < 1) {
            $message = ['type' => 'error', 'text' => 'Invalid offer.'];
        } elseif ($this->offerRepository->claimOffer($userId, $offerId)) {
            $message = ['type' => 'success', 'text' => 'Offer successfully claimed!'];
        } else {
            $message = [
                'type' => 'error',
                'text' => 'This offer is no longer available or you have already claimed it.'
            ];
        }

        $_SESSION['profile_offer_message'] = $message;
    }


    private function buildPosterUrl($poster)
    {
        if ($poster && !preg_match('~^(https?://|/)~i', $poster)) {
            return '/cinema/' . ltrim($poster, '/');
        }

        return $poster;
    }

    private function redirect($url)
    {
        header("Location: " . $url);
        exit;
    }
}
