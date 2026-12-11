<?php

require_once __DIR__ . '/../app/bootstrap.php';

if (isset($_GET['people'], $_GET['date'])) {
    $_SESSION['booking_people'] = (int) $_GET['people'];
    $_SESSION['booking_date'] = $_GET['date'];
}

$selectedDate = $_GET['date'] ?? date('Y-m-d');

// Validate date
$dateObject = is_string($selectedDate)
    ? DateTime::createFromFormat('!Y-m-d', $selectedDate)
    : false;

if (!$dateObject || $dateObject->format('Y-m-d') !== $selectedDate) {
    $selectedDate = date('Y-m-d');
}

// Get selected number of people
$people = isset($_GET['people']) ? (int) $_GET['people'] : 1;
$people = max(1, min(10, $people));

$filmsData = $filmsController->index($selectedDate, $people);

extract($filmsData);

?>

<!doctype html>
<html lang="en">

<head>
    <meta name="viewport" content="with=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>My Portfolio</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/styleFilms.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap"
        rel="stylesheet">
    <script src="/cinema/assets/js/filmsTicketScript.js" defer></script>
    <script src="/cinema/assets/js/carouselScript.js" defer></script>
    <script src="/cinema/assets/js/filmsFilters.js" defer></script>
</head>

<body>
    <div class="contentContainer">
        <?php require __DIR__ . '/../views/partials/nav.php'; ?>
    </div>
    <section id="ticket-section">
        <div class="section-container">

            <!-- Left Column: Content & Filters -->
            <div class="ticket-info">
                <span class="ticket-eyebrow">Movie list</span>

                <h2 class="ticket-title" id="ticketTitle">
                    Saturday for 5
                </h2>

                <p class="ticket-excerpt" id="ticketDescription">
                    Pick a time and we'll hold 5 seats side by side.
                </p>

                <!-- Filter Pills -->
                <div class="filter-pills">
                    <button class="pill active" data-filter="all">All</button>
                    <button class="pill" data-filter="afternoon">Afternoon</button>
                    <button class="pill" data-filter="evening">Evening</button>
                    <button class="pill" data-filter="late">Late</button>
                    <button class="pill dropdown" id="genreFilter">Genre ▾</button>
                </div>
            </div>

            <!-- Right Column: Ticket Widget -->
            <div class="ticket-wrapper">
                <div class="ticket">

                    <!-- Left Stub -->
                    <div class="ticket-stub">
                        <span class="stub-text">From your<br>plan</span>
                    </div>

                    <!-- Perforation Separator (Dotted Line + Half Circles) -->
                    <div class="ticket-perforation">
                        <div class="notch top"></div>
                        <div class="line"></div>
                        <div class="notch bottom"></div>
                    </div>

                    <!-- Right Main Body -->
                    <div class="ticket-body">
                        <!-- Control 1 -->
                        <div class="ticket-control">
                            <span class="control-label">How many of you?</span>
                            <div class="counter-box">
                                <button class="counter-btn minus">−</button>
                                <span class="counter-value" id="peopleCount">5</span>
                                <button class="counter-btn plus">+</button>
                            </div>
                        </div>

                        <!-- Control 2 -->
                        <div class="ticket-control">
                            <span class="control-label">Which day works best?</span>
                            <div class="dropdown-group">
                                <button class="select-btn" id="todayBtn">Today</button>

                                <button class="select-btn dark" id="customDay">
                                    Select date ▾
                                </button>

                                <input type="date" id="customDate" hidden>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>
    <section id="showings">
        <div class="carousel-container">
            <!-- Left Navigation Arrow -->
            <button class="carousel-btn prev-btn" id="prevBtn">&#10094;</button>

            <!-- Scrollable Track -->
            <div class="carousel-track" id="carouselTrack">
                <!-- Movie Card 1 -->
                <?php foreach ($films as $entry): ?>
                    <?php
                    $filmObj = $entry['film'];
                    $availableShowings = $entry['availableShowings'];
                    $cheapestShowing = $entry['cheapestShowing'];
                    ?>
                    <div class="movie-card">
                        <div class="poster-wrapper">
                            <img src="/cinema/<?= htmlspecialchars($filmObj->getPoster() ?? '') ?>"
                                alt="<?= htmlspecialchars($filmObj->getTitle() ?? '') ?>">
                        </div>

                        <div class="movie-info">
                            <div class="movie-header">
                                <h3><?= htmlspecialchars($filmObj->getTitle() ?? '') ?></h3>
                                <span class="movie-price">
                                    <?php if ($cheapestShowing !== null): ?>
                                        <?php
                                        $cheapestShowingObj = $cheapestShowing['showing'];
                                        $cheapestPrice = $cheapestShowing['price'];
                                        ?>
                                        <?php if ($cheapestPrice['price_per_person'] < $cheapestShowingObj->getBasePrice()): ?>
                                            <del>
                                                <?= number_format($cheapestShowingObj->getBasePrice(), 2) ?> kr
                                            </del>
                                        <?php endif; ?>

                                        <strong>
                                            <?= number_format($cheapestPrice['price_per_person'], 2) ?> kr
                                        </strong>

                                    <?php endif; ?>
                                </span>
                            </div>



                            <?php if (count($availableShowings) > 0): ?>

                                <div class="showtimes-grid">
                                    <?php foreach ($availableShowings as $item): ?>
                                        <?php $showingObj = $item['showing']; ?>
                                        <button class="time-btn"
                                            onclick="window.location.href='/cinema/views/film.php?showing=<?= (int) $showingObj->getShowingId() ?>&people=<?= (int) $people ?>'"
                                            data-time="<?= date('H:i', strtotime($showingObj->getStartsAt())) ?>">
                                            <?= date('H:i', strtotime($showingObj->getStartsAt())) ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>

                            <?php else: ?>

                                <div class="movie-sub-info">
                                    <p>No seats available for <?= $people ?></p>
                                    <p class="sub-link">See other days</p>
                                    <p class="sub-link">Change number</p>
                                </div>

                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>


                <!-- Right Navigation Arrow -->
                <button class="carousel-btn next-btn" id="nextBtn">&#10095;</button>
            </div>
    </section>
</body>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>

</html>