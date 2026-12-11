<?php

class FilmController
{
    private $showingRepository;
    private $filmRepository;
    private $hallRepository;
    private $pricingService;

    public function __construct($showingRepository, $filmRepository, $hallRepository, $pricingService)
    {
        $this->showingRepository = $showingRepository;
        $this->filmRepository = $filmRepository;
        $this->hallRepository = $hallRepository;
        $this->pricingService = $pricingService;
    }

    public function index($showingId, $people)
    {
        $showing = $this->showingRepository->getShowingById($showingId);

        if (!$showing) {
            return null;
        }

        $film = $this->filmRepository->getFilmById($showing->getFilmId());

        if (!$film) {
            return null;
        }

        $hall = $this->hallRepository->getHallById($showing->getHallId());

        $price = $this->pricingService->calculateShowingPrice(
            $showing->getBasePrice(),
            $people,
            $_SESSION['user_id'] ?? null,
            $_SESSION['selected_offer'] ?? null
        );

        $originalTotal = (float) $showing->getBasePrice() * $people;
        $savings = max(0, $originalTotal - $price['total_price']);

        $showingDate = date('D j M', strtotime($showing->getStartsAt()));
        $showingTime = date('H:i', strtotime($showing->getStartsAt()));

        $hours = intdiv((int) $film->getLengthMins(), 60);
        $minutes = (int) $film->getLengthMins() % 60;

        $duration = ($hours > 0 ? $hours . ' hour' . ($hours > 1 ? 's' : '') : '')
            . ($hours > 0 && $minutes > 0 ? ', ' : '')
            . ($minutes > 0 ? $minutes . ' minutes' : '');

        $cast = $this->filmRepository->getFilmCast($showing->getFilmId());

        $actors = array_values(array_filter(
            $cast,
            function (CastMember $person) {
                $roles = $person->getFilmRoles() ?? [];
                $role = strtolower($roles[0] ?? '');
                return $role === 'actor';
            }
        ));

        $directors = array_values(array_filter(
            $cast,
            function (CastMember $person) {
                $roles = $person->getFilmRoles() ?? [];
                $role = strtolower($roles[0] ?? '');
                return $role === 'director';
            }
        ));

        return [
            'isLoggedIn' => isset($_SESSION['user_id']),
            'showing' => $showing,
            'film' => $film,
            'hall' => $hall,
            'people' => $people,
            'price' => $price,
            'originalTotal' => $originalTotal,
            'savings' => $savings,
            'showingDate' => $showingDate,
            'showingTime' => $showingTime,
            'duration' => $duration,
            'actors' => $actors,
            'directors' => $directors
        ];
    }
}
