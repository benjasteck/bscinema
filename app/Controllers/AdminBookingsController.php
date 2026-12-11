<?php

class AdminBookingsController
{
    private AuthController  $authController;
    private ShowingRepository $showingRepository;

    public function __construct(AuthController $authController, ShowingRepository $showingRepository)
    {
        $this->authController = $authController;
        $this->showingRepository = $showingRepository;
    }

    public function index()
    {
        $this->authController->requireAdmin();

        $showings = $this->showingRepository->getShowingSummary();

        return [
            'showings' => $showings,
        ];
    }
}
