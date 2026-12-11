<?php

require_once __DIR__ . '/../app/bootstrap.php';

$aboutData = $aboutController->index();

extract($aboutData);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">



    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/styleAbout.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap"
        rel="stylesheet">
    <script src="/cinema/assets/js/accordion.js" defer></script>
</head>

<body>
    <div class="contentContainer">
        <?php require __DIR__ . '/partials/nav.php'; ?>
    </div>
    <section id="about">
        <div class="about-container">

            <!-- Left Column: Content -->
            <div class="about-content">
                <span class="about-eyebrow">About us</span>

                <h2 class="about-title">
                    <?= htmlspecialchars($companyInfo->getHeading() ?? '') ?>
                </h2>

                <div class="about-text">
                    <?php
                    $paragraphs = preg_split('/\R\s*\R/', $companyInfo->getBodyText() ?? '');

                    foreach ($paragraphs as $paragraph):
                        if (trim($paragraph) === '') continue;
                    ?>
                        <p><?= nl2br(htmlspecialchars(trim($paragraph))) ?></p>
                    <?php endforeach; ?>
                </div>

                <!-- Feature Pills -->
                <div class="about-pills">
                    <span class="pill">
                        <?= (int) $cinemaStats['hall_count'] ?> halls
                    </span>

                    <span class="pill">
                        <?= (int) $cinemaStats['seat_count'] ?> seats
                    </span>

                    <span class="pill">Open all days</span>
                </div>

                <!-- Action Buttons -->
                <div class="about-actions">
                    <a href="#ticket-helper" class="btn-primary">Jump to ticket helper</a>
                    <a href="#read-more" class="btn-link">Read more &rarr;</a>
                </div>
            </div>

            <!-- Right Column: Tilted Photo Collage -->
            <div class="about-gallery">
                <div class="photo-card photo-1">
                    <img src="../assets/media/about1.jpg" alt="Cinema audience">
                </div>
                <div class="photo-card photo-2">
                    <img src="../assets/media/about3.jpg" alt="Friends having fun">
                </div>
                <div class="photo-card photo-3">
                    <img src="../assets/media/about2.jpg" alt="Friends eating pizza">
                </div>
            </div>

        </div>
    </section>
    <h2 class="venueTitle">Our venues</h2>
    <div class="halls-grid">
        <?php foreach ($halls as $hall): ?>
            <div class="hall-column">
                <div class="hall-card"
                    style="background-image: url('/cinema/assets/media/<?= htmlspecialchars($hall->getPhoto()) ?>');">

                    <div class="hall-card-content">
                        <div class="hall-info">
                            <h3 class="hall-title title-serif">
                                <?= htmlspecialchars($hall->getName()) ?>
                            </h3>

                            <span class="hall-desc">
                                <?= htmlspecialchars($hall->getDescription()) ?>
                            </span>
                        </div>

                        <div class="seats-badge">
                            <?= (int) ($hall->getSeatCount() ?? 0) ?> seats
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <section id="sporgsmalSektion">
        <h2>FAQ</h2>
        <div class="accordion">
            <div class="accordion-item">
                <div class="accordion-header">Am i allowed to bring my own snacks?</div>
                <div class="accordion-content">
                    <p>No you will be shot and buried in our basement.</p>
                </div>
            </div>
            <div class="accordion-item">
                <div class="accordion-header">What if i regret my order</div>
                <div class="accordion-content">
                    <p>Then cancel the plan. </p>
                </div>
            </div>
            <div class="accordion-item">
                <div class="accordion-header">What if someone hasnt paid after deadline?</div>
                <div class="accordion-content">
                    <p>That person will be hunted down and executed</p>
                </div>
            </div>
            <div class="accordion-item">
                <div class="accordion-header">What if i dont show up to our prepaid packages?</div>
                <div class="accordion-content">
                    <p>Then that sucks cus u still gotta pay</p>
                </div>
            </div>
        </div>
    </section>
    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>