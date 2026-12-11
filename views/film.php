<?php

require_once __DIR__ . '/../app/bootstrap.php';

$showingId = filter_input(INPUT_GET, 'showing', FILTER_VALIDATE_INT);

$people = filter_input(INPUT_GET, 'people', FILTER_VALIDATE_INT) ?: 1;
$people = max(1, min(10, $people));

if (!$showingId) {
    http_response_code(400);
    exit("Invalid showing.");
}

$filmData = $filmController->index($showingId, $people);

if (!$filmData) {
    http_response_code(404);
    exit("Showing not found.");
}

extract($filmData);

?>


<!doctype html>
<html lang="en">

<head>
    <meta name="viewport" content="with=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>My Portfolio</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/styleFilm.css">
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
</head>

<body>
    <?php
    ?>
    <header style="--hero-image: url('/cinema/assets/media/residentEvilBanner.jpg'); height: 660px; min-height: 50vh;">
        <div class="contentContainer">
            <?php require __DIR__ . '/../views/partials/nav.php'; ?>
        </div>

        <section id="movie-summary-section">
            <div class="summary-container">

                <!-- Left Column: Video Trailer, Title, Genres, Excerpt -->
                <div class="summary-left">

                    <div class="video-wrapper">
                        <?php if (!empty($film->getTrailerUrl())): ?>
                            <iframe src="<?= htmlspecialchars($film->getTrailerUrl()) ?>"
                                title="<?= htmlspecialchars($film->getTitle()) ?> Trailer" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        <?php endif; ?>
                    </div>

                    <div class="movie-details">

                        <h2 class="movie-main-title">
                            <?= htmlspecialchars($film->getTitle()) ?>
                        </h2>

                        <div class="genre-pills">
                            <?php foreach ($film->getGenres() as $genre): ?>
                                <span class="genre-pill">
                                    <?= htmlspecialchars($genre->getName() ?? '') ?>
                                </span>
                            <?php endforeach; ?>
                        </div>

                        <p class="movie-description">
                            <?= htmlspecialchars($film->getDescription()) ?>
                        </p>

                    </div>

                </div>

                <!-- Right Column: Interactive Plan Summary Card -->
                <div class="summary-right">
                    <div class="plan-card">

                        <!-- Top Notification Banner -->
                        <div class="plan-banner">
                            Your plan is ready. Change anything that doesn't fit.
                        </div>

                        <!-- Showtime & Pricing Header -->
                        <div class="plan-header-info">

                            <div class="time-block">

                                <span class="evening-label">Your evening</span>

                                <h3 class="showing-time">
                                    <?= htmlspecialchars($showingDate) ?>
                                    &middot;
                                    <?= htmlspecialchars($showingTime) ?>
                                </h3>

                                <div class="showing-meta">
                                    <span><?= htmlspecialchars($hall ? $hall->getName() : '') ?></span>
                                    <span>&bull;</span>
                                    <span><?= $people ?> tickets</span>
                                </div>

                            </div>

                            <div class="price-block">

                                <span class="total-price">
                                    <?= number_format($price['price_per_person'], 2) ?> kr.
                                </span>

                                <span class="price-sub">
                                    each &middot;
                                    <?= number_format($price['total_price'], 2) ?> kr. in total
                                </span>

                            </div>

                        </div>

                        <div class="card-divider"></div>

                        <!-- Sales and Discounts Section -->
                        <table class="discount-table">

                            <thead>
                                <tr>
                                    <th>Type of sale</th>
                                    <th>Sale</th>
                                    <th>You save</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if ($price['group_discount'] > 0): ?>
                                    <tr>
                                        <td>Group of <?= $people ?></td>
                                        <td><?= $people >= 4 ? '20%' : '15%' ?></td>
                                        <td><?= number_format($price['group_discount'], 2) ?> kr.</td>
                                    </tr>
                                <?php endif; ?>

                                <?php if ($price['member_discount'] > 0): ?>
                                    <tr>
                                        <td>Member benefits</td>
                                        <td>5%</td>
                                        <td><?= number_format($price['member_discount'], 2) ?> kr.</td>
                                    </tr>
                                <?php endif; ?>

                                <?php if ($price['offer_discount'] > 0): ?>
                                    <tr>
                                        <td>Selected offer</td>
                                        <td>Offer</td>
                                        <td><?= number_format($price['offer_discount'], 2) ?> kr.</td>
                                    </tr>
                                <?php endif; ?>

                                <?php if ($savings <= 0): ?>
                                    <tr>
                                        <td colspan="3">No discounts applied.</td>
                                    </tr>
                                <?php endif; ?>

                            </tbody>

                        </table>

                        <div class="discount-footer">

                            <span class="tickets-summary">
                                <?= $people ?> tickets:

                                <?php if ($savings > 0): ?>
                                    <span class="strikethrough">
                                        <?= number_format($originalTotal, 2) ?> kr.
                                    </span>
                                <?php endif; ?>

                                <strong>
                                    <?= number_format($price['total_price'], 2) ?> kr.
                                </strong>
                            </span>

                            <?php if ($savings > 0): ?>
                                <span class="savings-badge">
                                    You save <?= number_format($savings, 2) ?> kr. total
                                </span>
                            <?php endif; ?>

                        </div>



                        <!-- Customization Action Links -->
                        <div class="plan-actions">
                            <a href="#change-time" class="action-link">Change time</a>
                            <a href="#change-size" class="action-link">Change size</a>
                            <a href="#change-date" class="action-link">Change date</a>
                        </div>

                        <!-- Main Button -->
                        <?php
                        $returnUrl = $_SERVER['REQUEST_URI'];
                        ?>

                        <?php if ($isLoggedIn): ?>
                            <form action="/cinema/views/plan.php" method="POST">
                                <input type="hidden" name="showing" value="<?= (int) $showing->getShowingId() ?>">
                                <input type="hidden" name="people" value="<?= (int) $people ?>">

                                <button type="submit" class="btn-group-invite">
                                    Open group and invite your friends &rarr;
                                </button>
                            </form>
                        <?php else: ?>
                            <a class="btn-group-invite"
                                href="/cinema/views/login.php?redirect=<?= urlencode($returnUrl) ?>">
                                Log in to start a group &rarr;
                            </a>
                        <?php endif; ?>

                        <!-- Small Helper Note -->
                        <p class="helper-note">
                            Reserve the seats and invite your friends. Everyone pays their own part in the group so no
                            payment needed here.
                        </p>
                    </div>
                </div>
            </div>

            </div>
        </section>
        <section id="movie-meta-section">
            <div class="meta-container">
                <div class="meta-card">

                    <!-- Top Row -->
                    <div class="meta-grid-row">

                        <div class="meta-item">
                            <span class="meta-label">Premiere:</span>
                            <span class="meta-value">
                                <?= $film->getPremiere()
                                    ? date('jS \o\f F Y', strtotime($film->getPremiere()))
                                    : 'Not available' ?>
                            </span>
                        </div>

                        <div class="meta-item">
                            <span class="meta-label">Length:</span>
                            <span class="meta-value">
                                <?= htmlspecialchars($duration) ?>
                            </span>
                        </div>

                        <div class="meta-item">
                            <span class="meta-label">Ratings:</span>
                            <span class="meta-value">
                                <?= $film->getRating() !== null
                                    ? number_format((float) $film->getRating(), 1) . ' / 5 stars'
                                    : 'Not rated yet' ?>
                            </span>
                        </div>

                        <div class="meta-item">
                            <span class="meta-label">Censur:</span>
                            <span class="meta-value">
                                Allowed at age <?= (int) $film->getAgeRating() ?> and above
                            </span>
                        </div>

                        <div class="meta-item">
                            <span class="meta-label">Actors:</span>
                            <span class="meta-value">
                                <?php foreach ($actors as $actor): ?>
                                    <?= htmlspecialchars($actor->getFirstName() . ' ' . $actor->getLastName()) ?><br>
                                <?php endforeach; ?>
                            </span>
                        </div>

                        <div class="meta-item">
                            <span class="meta-label">Director:</span>
                            <span class="meta-value">
                                <?php foreach ($directors as $director): ?>
                                    <?= htmlspecialchars($director->getFirstName() . ' ' . $director->getLastName()) ?>
                                <?php endforeach; ?>
                            </span>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </header>
    <?php require __DIR__ . '/../views/partials/footer.php'; ?>
</body>

</html>