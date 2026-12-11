<?php

require_once __DIR__ . '/app/bootstrap.php';
if (isset($_POST['send_contact'])) {
    $contactController->sendMessage();
}
if (isset($_GET['get_showings'])) {

    $filmId = (int) ($_GET['film_id'] ?? 0);

    if ($filmId <= 0) {
        http_response_code(400);
        exit;
    }

    $showings = $showingRepository->getShowingsByFilmId($filmId);

    $data = [];

    foreach ($showings as $showing) {
        $data[] = [
            'showing_id' => $showing->getShowingId(),
            'starts_at' => $showing->getStartsAt(),
            'base_price' => $showing->getBasePrice()
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

$homeData = $homeController->index();

extract($homeData);

require_once __DIR__ . '/views/home.php';
