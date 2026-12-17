<?php

class AdminController
{
    private $authController;
    private $adminRepository;

    public function __construct($authController, $adminRepository)
    {
        $this->authController = $authController;
        $this->adminRepository = $adminRepository;
    }

    public function index()
    {
        $this->authController->requireAdmin();

        $stats = $this->adminRepository->getDashboardStats();

        return [
            'stats' => [
                // betaling gemt som øre i db
                'revenue_today' => number_format(
                    ((int) $stats['revenue_today']) / 100,
                    2,
                    ',',
                    '.'
                ) . ' kr.',
                'bookings_today' => (int) $stats['bookings_today'],
                'seats_confirmed_today' => (int) $stats['seats_confirmed_today'],
                'open_bookings' => (int) $stats['open_bookings']
            ]
        ];
    }
}
