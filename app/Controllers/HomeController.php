<?php

class HomeController
{
    private $showingRepository;
    private $packageRepository;
    private $eventRepository;
    private $newsRepository;
    private $companyRepository;
    private $offerRepository;
    private $hallRepository;
    private $planRepository;

    public function __construct(
        $showingRepository,
        $planRepository,
        $packageRepository,
        $eventRepository,
        $newsRepository,
        $companyRepository,
        $offerRepository,
        $hallRepository
    ) {
        $this->showingRepository = $showingRepository;
        $this->packageRepository = $packageRepository;
        $this->eventRepository = $eventRepository;
        $this->newsRepository = $newsRepository;
        $this->companyRepository = $companyRepository;
        $this->offerRepository = $offerRepository;
        $this->hallRepository = $hallRepository;
        $this->planRepository = $planRepository;
    }

    public function index()
    {

        if (
            $_SERVER['REQUEST_METHOD'] === 'POST' &&
            isset($_POST['logout'])
        ) {
            session_unset();
            session_destroy();

            header("Location: /cinema/index.php");
            exit;
        }
        // Handle offer selection.
        if (
            $_SERVER['REQUEST_METHOD'] === 'POST' &&
            isset($_POST['select_offer'])
        ) {
            $_SESSION['selected_offer'] = (int) $_POST['select_offer'];

            header("Location: index.php");
            exit;
        }

        // Get homepage content.
        $nowShowing = $this->showingRepository->getNowShowing();

        $featuredPackages = $this->packageRepository->getFeaturedPackages();

        $featuredEvents = $this->eventRepository->getFeaturedEvents();

        $latestNews = $this->newsRepository->getLatestNews();

        $companyInfo = $this->companyRepository->getCompanyInfo();

        $cinemaStats = $this->hallRepository->getCinemaStats();

        // Attach package timelines on Package objects.
        foreach ($featuredPackages as $package) {
            $package->setTimeline($this->packageRepository->getPackageTimeline($package->getPackageId()));
        }

        // Get event timelines on Event objects.
        foreach ($featuredEvents as $event) {
            if (is_object($event)) {
                $event->setTimeline($this->eventRepository->getEventTimeline($event->getEventId()));
            }
        }

        // Get personal offer.
        $personalOffer = null;

        if (isset($_SESSION['user_id'])) {
            $personalOffer = $this->offerRepository->getPersonalOfferForUser(
                $_SESSION['user_id']
            );
        }

        $organiserPlans = [];

        if (isset($_SESSION['user_id'])) {
            $organiserPlans = $this->planRepository->getOrganiserOpenPlans(
                $_SESSION['user_id']
            );
        }

        return [
            'nowShowing' => $nowShowing,
            'featuredPackages' => $featuredPackages,
            'featuredEvents' => $featuredEvents,
            'latestNews' => $latestNews,
            'companyInfo' => $companyInfo,
            'cinemaStats' => $cinemaStats,
            'personalOffer' => $personalOffer,
            'organiserPlans' => $organiserPlans
        ];
    }
}
