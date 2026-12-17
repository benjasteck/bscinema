<?php

class FilmsController
{
    private $showingRepository;
    private $bookingService;
    private $pricingService;

    public function __construct(
        $showingRepository,
        $bookingService,
        $pricingService
    ) {
        $this->showingRepository = $showingRepository;
        $this->bookingService = $bookingService;
        $this->pricingService = $pricingService;
    }

    public function index($selectedDate, $people)
    {
        $rows = $this->showingRepository->getShowingsByDate($selectedDate);

        $films = [];

        foreach ($rows as $row) {
            //skal indeholde showing object
            /** @var Showing $showing */
            $showing = $row['showing'];
            //skal indeholde film object
            /** @var Film $film */
            $film = $row['film'];
            $filmId = $film->getFilmId();

            if (!isset($films[$filmId])) {
                $films[$filmId] = [
                    'film' => $film,
                    'showings' => []
                ];
            }

            $price = $this->pricingService->calculateShowingPrice(
                $showing->getBasePrice(),
                $people,
                $_SESSION['user_id'] ?? null,
                $_SESSION['selected_offer'] ?? null
            );

            $available = $this->bookingService->hasShowingSeatsAvailable(
                (int) $showing->getShowingId(),
                $people
            );

            $films[$filmId]['showings'][] = [
                'showing' => $showing,
                'available' => $available,
                'price' => $price
            ];
        }

        foreach ($films as &$entry) {
            $entry['availableShowings'] = array_values(array_filter(
                $entry['showings'],
                fn($item) => $item['available']
            ));

            $entry['cheapestShowing'] = null;

            if (count($entry['availableShowings']) > 0) {
                $entry['cheapestShowing'] = array_reduce(
                    $entry['availableShowings'],
                    function ($cheapest, $item) {
                        if ($cheapest === null) {
                            return $item;
                        }
                        return $item['price']['price_per_person'] < $cheapest['price']['price_per_person']
                            ? $item
                            : $cheapest;
                    },
                    null
                );
            }
        }
        unset($entry);

        return [
            'films' => $films,
            'people' => $people
        ];
    }
}
