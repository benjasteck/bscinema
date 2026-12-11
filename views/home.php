<?php
require_once __DIR__ . '/../app/bootstrap.php';
$homeData = $homeController->index();
extract($homeData);
?>
<!doctype html>
<html lang="en">

<head>
    <meta name="viewport" content="with=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>My Portfolio</title>
    <link rel="stylesheet" href="assets/css/style.css">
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
    <script src="/cinema/assets/js/ticketScript.js" defer></script>
    <script src="/cinema/assets/js/carouselScript.js" defer></script>
    <script src="/cinema/assets/js/showShowings.js" defer></script>
    <script src="/cinema/assets/js/adventureEventExpander.js" defer></script>
    <script src="/cinema/assets/js/newsScroll.js" defer></script>
    <script src="/cinema/assets/js/eventCounter.js" defer></script>
</head>

<body>
    <header style="--hero-image: url('/cinema/assets/media/hero.jpg');" id="header">

        <div class="contentContainer">

            <?php require __DIR__ . '/partials/nav.php'; ?>
            <h1 class="headerTitle">Films are better <span>together</span></h1>
            <div class="bottomHeaderContent">
                <div class="bottomHeaderContentContainerTop">
                    <div class="bottomHeaderContentContainer left">
                        <h2>BSCinema</h2>
                        <p>Bring your friends. Book for the whole group, pay your own share, and make a whole
                            evening of it with our adventure packages. <span><a href="#showings">See films ></a></span>
                        </p>
                    </div>
                    <div class="bottomHeaderContentContainer right">

                        <?php if (!isset($_SESSION['user_id'])): ?>
                            <h2>Group offer</h2>
                            <p>Book and bring 3 or more friends to the cinema and save 20% off! Log in to receive
                                personalized offers. <a href="/cinema/views/offers.php">See group offers</a> or <span><a
                                        href="/cinema/views/login.php">log in</a></span>
                            </p>

                        <?php elseif ($personalOffer): ?>
                            <div class="personalOffer">
                                <h2><?= htmlspecialchars($personalOffer->getTitle()) ?></h2>
                                <p><?= htmlspecialchars($personalOffer->getDescription()) ?></p>
                                <form method="POST" action="index.php">
                                    <button type="submit" id="personalOfferBtn" name="select_offer"
                                        value="<?= $personalOffer->getOfferId() ?>">
                                        Use this offer
                                    </button>
                                </form>
                            </div>

                        <?php else: ?>
                            <h2>Save money</h2>
                            <p>Book and bring 3 or more friends to the cinema and save 20% off is just one of them! <a
                                    href="/cinema/views/offers.php">See all offers</a></p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="ticket">
                    <svg width="100%" height="100%" viewBox="0 0 1801 234" fill="none"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">

                        <use xlink:href="#stroke0_1002_480" fill="#E2CEB1" />

                        <mask id="stroke1_1002_480" fill="white">

                            <use xlink:href="#stroke0_1002_480" />

                        </mask>

                        <path
                            d="M1793.89 188.639H1800.15V199.736C1796.41 199.736 1792.28 199.736 1787.62 199.736C1773.8 199.736 1762.58 209.678 1762.58 221.929C1762.58 225.99 1762.58 229.752 1762.58 233.025H37.575C37.575 229.752 37.575 225.99 37.575 221.929C37.575 209.678 26.3526 199.736 12.525 199.736C8.52952 199.736 4.18335 199.736 0 199.736V188.639H6.2625C9.7194 188.639 12.525 186.154 12.525 183.091C12.525 180.029 9.7194 177.543 6.2625 177.543H0V166.447H6.2625C9.7194 166.447 12.525 163.961 12.525 160.898C12.525 157.836 9.7194 155.35 6.2625 155.35H0V144.254H6.2625C9.7194 144.254 12.525 141.768 12.525 138.705C12.525 135.643 9.7194 133.157 6.2625 133.157H0V122.061H6.2625C9.7194 122.061 12.525 119.575 12.525 116.513C12.525 113.45 9.7194 110.964 6.2625 110.964H0V99.8679H6.2625C9.7194 99.8679 12.525 97.3823 12.525 94.3197C12.525 91.2571 9.7194 88.7714 6.2625 88.7714H0V77.675H6.2625C9.7194 77.675 12.525 75.1894 12.525 72.1268C12.525 69.0642 9.7194 66.5786 6.2625 66.5786H0V55.4821H6.2625C9.7194 55.4821 12.525 52.9965 12.525 49.9339C12.525 46.8713 9.7194 44.3857 6.2625 44.3857H0V33.2893C3.74497 33.2893 7.8657 33.2893 12.525 33.2893C26.3526 33.2893 37.575 23.3469 37.575 11.0964C37.575 7.03515 37.575 3.27347 37.575 2.02776e-05L1762.58 7.43512e-05C1762.58 3.27352 1762.58 7.03521 1762.58 11.0965C1762.58 23.347 1773.8 33.2894 1787.62 33.2894C1792.28 33.2894 1796.41 33.2894 1800.15 33.2894V44.3858H1793.89C1790.43 44.3858 1787.62 46.8714 1787.62 49.934C1787.62 52.9966 1790.43 55.4822 1793.89 55.4822H1800.15V66.5786H1793.89C1790.43 66.5786 1787.62 69.0642 1787.62 72.1269C1787.62 75.1895 1790.43 77.6751 1793.89 77.6751H1800.15V88.7715H1793.89C1790.43 88.7715 1787.62 91.2571 1787.62 94.3197C1787.62 97.3823 1790.43 99.8679 1793.89 99.8679H1800.15V110.964H1793.89C1790.43 110.964 1787.62 113.45 1787.62 116.513C1787.62 119.575 1790.43 122.061 1793.89 122.061H1800.15V133.157H1793.89C1790.43 133.157 1787.62 135.643 1787.62 138.705C1787.62 141.768 1790.43 144.254 1793.89 144.254H1800.15V155.35H1793.89C1790.43 155.35 1787.62 157.836 1787.62 160.898C1787.62 163.961 1790.43 166.447 1793.89 166.447H1800.15V177.543H1793.89C1790.43 177.543 1787.62 180.029 1787.62 183.091C1787.62 186.154 1790.43 188.639 1793.89 188.639ZM1750.05 55.4822C1750.05 43.2318 1738.83 33.2894 1725 33.2894C1711.17 33.2894 75.15 33.2893 75.15 33.2893C61.3224 33.2893 50.1 43.2317 50.1 55.4821V177.543C50.1 189.793 61.3224 199.736 75.15 199.736L1725 199.736C1738.83 199.736 1750.05 189.793 1750.05 177.543V55.4822Z"
                            stroke-width="2" stroke="black" mask="url(#stroke1_1002_480)" />

                        <rect x="46" y="25.6934" width="1710" height="177.188" fill="#E2CEB1" />

                        <defs>

                            <path id="stroke0_1002_480"
                                d="M1793.89 188.639H1800.15V199.736C1796.41 199.736 1792.28 199.736 1787.62 199.736C1773.8 199.736 1762.58 209.678 1762.58 221.929C1762.58 225.99 1762.58 229.752 1762.58 233.025H37.575C37.575 229.752 37.575 225.99 37.575 221.929C37.575 209.678 26.3526 199.736 12.525 199.736C8.52952 199.736 4.18335 199.736 0 199.736V188.639H6.2625C9.7194 188.639 12.525 186.154 12.525 183.091C12.525 180.029 9.7194 177.543 6.2625 177.543H0V166.447H6.2625C9.7194 166.447 12.525 163.961 12.525 160.898C12.525 157.836 9.7194 155.35 6.2625 155.35H0V144.254H6.2625C9.7194 144.254 12.525 141.768 12.525 138.705C12.525 135.643 9.7194 133.157 6.2625 133.157H0V122.061H6.2625C9.7194 122.061 12.525 119.575 12.525 116.513C12.525 113.45 9.7194 110.964 6.2625 110.964H0V99.8679H6.2625C9.7194 99.8679 12.525 97.3823 12.525 94.3197C12.525 91.2571 9.7194 88.7714 6.2625 88.7714H0V77.675H6.2625C9.7194 77.675 12.525 75.1894 12.525 72.1268C12.525 69.0642 9.7194 66.5786 6.2625 66.5786H0V55.4821H6.2625C9.7194 55.4821 12.525 52.9965 12.525 49.9339C12.525 46.8713 9.7194 44.3857 6.2625 44.3857H0V33.2893C3.74497 33.2893 7.8657 33.2893 12.525 33.2893C26.3526 33.2893 37.575 23.3469 37.575 11.0964C37.575 7.03515 37.575 3.27347 37.575 2.02776e-05L1762.58 7.43512e-05C1762.58 3.27352 1762.58 7.03521 1762.58 11.0965C1762.58 23.347 1773.8 33.2894 1787.62 33.2894C1792.28 33.2894 1796.41 33.2894 1800.15 33.2894V44.3858H1793.89C1790.43 44.3858 1787.62 46.8714 1787.62 49.934C1787.62 52.9966 1790.43 55.4822 1793.89 55.4822H1800.15V66.5786H1793.89C1790.43 66.5786 1787.62 69.0642 1787.62 72.1269C1787.62 75.1895 1790.43 77.6751 1793.89 77.6751H1800.15V88.7715H1793.89C1790.43 88.7715 1787.62 91.2571 1787.62 94.3197C1787.62 97.3823 1790.43 99.8679 1793.89 99.8679H1800.15V110.964H1793.89C1790.43 110.964 1787.62 113.45 1787.62 116.513C1787.62 119.575 1790.43 122.061 1793.89 122.061H1800.15V133.157H1793.89C1790.43 133.157 1787.62 135.643 1787.62 138.705C1787.62 141.768 1790.43 144.254 1793.89 144.254H1800.15V155.35H1793.89C1790.43 155.35 1787.62 157.836 1787.62 160.898C1787.62 163.961 1790.43 166.447 1793.89 166.447H1800.15V177.543H1793.89C1790.43 177.543 1787.62 180.029 1787.62 183.091C1787.62 186.154 1790.43 188.639 1793.89 188.639ZM1750.05 55.4822C1750.05 43.2318 1738.83 33.2894 1725 33.2894C1711.17 33.2894 75.15 33.2893 75.15 33.2893C61.3224 33.2893 50.1 43.2317 50.1 55.4821V177.543C50.1 189.793 61.3224 199.736 75.15 199.736L1725 199.736C1738.83 199.736 1750.05 189.793 1750.05 177.543V55.4822Z" />

                        </defs>

                    </svg>
                    <div class="ticketContainer">
                        <div class="ticketContainerLeft">
                            <p>Booking with friends</p>
                            <h2>It's that easy</h2>
                            <p>Two answers and well show you whats available for an amazing night with your group</p>
                        </div>
                        <div class="ticket-divider"></div>
                        <div class="ticketContainerMiddle">
                            <div class="control-group">
                                <label>How many of you?</label>
                                <div class="counter-wrapper">
                                    <button class="counter-btn minus">-</button>
                                    <span class="counter-number" id="peopleCount">4</span>
                                    <button class="counter-btn plus">+</button>
                                </div>
                            </div>

                            <!-- Day Selector Group (Right side of middle) -->
                            <div class="control-group">
                                <label>Which day works best?</label>
                                <div class="days-wrapper">
                                    <button type="button" class="day-btn selected" data-offset="0">Today</button>
                                    <button type="button" class="day-btn" data-offset="1">Tomorrow</button>
                                    <button type="button" class="day-btn"
                                        data-offset="2"><?= date('l', strtotime('+2 days')) ?></button>
                                    <button type="button" class="day-btn dropdown" id="customDay">
                                        Select a day <span class="arrow">▼</span>
                                    </button>
                                </div>

                                <input type="date" id="customDate" min="<?= date('Y-m-d') ?>" hidden>
                            </div>
                        </div>
                        <div class="ticket-divider"></div>
                        <div class="ticketContainerRight">
                            <div class="infoPill" id="discountInfo">20% off for 4</div>

                            <p id="ticketDescription">
                                See what we can offer for 4 people today and start an amazing night for you and your
                                group.
                            </p>

                            <div class="CTABtn2">
                                <a href="films.php" id="ticketLink">See films for 4</a>
                            </div>
                        </div>

                    </div>
                </div>
                <img src="images/logo.png" alt="Logo" class="logo">
    </header>
    <section id="showings">
        <h1>Now Showing</h1>
        <div class="carousel-container">
            <!-- Left Navigation Arrow -->
            <button class="carousel-btn prev-btn" id="prevBtn">&#10094;</button>

            <!-- Scrollable Track -->
            <div class="carousel-track" id="carouselTrack">

                <?php foreach ($nowShowing as $film): ?>

                    <div class="movie-card">
                        <div class="poster-wrapper">
                            <img src="<?= htmlspecialchars($film->getPoster()) ?>"
                                alt="<?= htmlspecialchars($film->getTitle()) ?>">
                        </div>

                        <div class="movie-info">
                            <h3><?= htmlspecialchars($film->getTitle()) ?></h3>

                            <div class="movie-sub">
                                <p>Fra <?= number_format((float) $film->getStartingPrice(), 0, ',', '.') ?> kr.</p>
                                <button class="info-icon" type="button" data-film-id="<?= (int) $film->getFilmId() ?>"
                                    data-film-title="<?= htmlspecialchars($film->getTitle(), ENT_QUOTES) ?>">
                                    i
                                </button>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

            </div>

            <!-- Right Navigation Arrow -->
            <button class="carousel-btn next-btn" id="nextBtn">&#10095;</button>
        </div>
    </section>
    <dialog id="showingModal" class="showing-modal">
        <button type="button" class="modal-close" id="closeModal">&times;</button>

        <h2 id="modalFilmTitle">Movie title</h2>
        <p class="modal-intro">Choose a showing to continue.</p>

        <div id="showingList" class="showing-list">
            <!-- Showings will be loaded here -->
        </div>

        <p id="showingMessage" class="showing-message"></p>

        <button type="button" id="continueBooking" disabled>
            Continue
        </button>
    </dialog>

    <section id="howItWorks">
        <img src="assets/media/howwork.jpg" alt="How It Works">
        <div class="howItWorksContent">
            <div class="howItWorksContainer">
                <div class="howItWorksContainerLeft">
                    <h1>How It Works</h1>
                    <div class="steps-container">

                        <!-- Step 1 -->
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h2>Pick a film, choose a time and we reserve a session for you</h2>
                                <p>When you pick a film and choose a time, whether its through our ticket helper or the
                                    traditional way. We will open a session for you that'll easily let you invite your
                                    friends. We reseve seats for you based on how many attendees you've inputted and
                                    from here you can edit choices, see available offers and add to them with our
                                    adventure packages.</p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="step-item">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h2>Share one link, your friends join with a single tap</h2>
                                <p>When you're ready to share, you can generate an easy link that you can share to your
                                    friends. With this link youll allow them to easily join your session. This way
                                    everyone can easily join, everyone can contribute and everyone can help make the
                                    whole day amazing.</p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="step-item">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h2>Everybody pays their owns share, noone has to contribute</h2>
                                <p>Once your friends are part of the session, everyone can pay for their own ticket
                                    using mobilepay or other online methods. No one has to lay out a massive bill for
                                    anyone if you dont feel like it.</p>
                            </div>
                        </div>

                        <!-- CTA Button -->


                    </div>
                    <div class="steps-cta-wrapper">
                        <a href="#header" class="steps-cta-btn">Jump to ticket helper</a>
                    </div>
                </div>
                <div class="howItWorksContainerRight">
                    <div class="polaroid-collage">
                        <!-- Top Photo -->
                        <div class="polaroid p1">
                            <img src="assets/media/photo1.jpg" alt="Cinema group">
                        </div>
                        <!-- Middle Photo -->
                        <div class="polaroid p2">
                            <img src="assets/media/photo2.jpg" alt="Friends eating popcorn">
                        </div>
                        <!-- Bottom Photo -->
                        <div class="polaroid p3">
                            <img src="assets/media/photo3.jpg" alt="Cinema selfie">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="adventure">
        <div class="adventureContent">
            <div class="adventureTop">
                <h1>Adventure Packages</h1>
                <div class="infoPillAdventure">
                    <p>Cheaper than buying seperatly!</p>
                </div>
            </div>
            <p class="adventureText">If you want to make more than just the cinema experience out of your night, choose
                a
                adventure package and
                add it to your planning session.
                Whether its ending an amazing night with an amazing dinner, or having fun before relaxing with a
                stunning
                movie at the cinema, we offer something for anything</p>
            <a href="/cinema/views/adventures.php" class="adevTopLink">See all adventure packages</a>
            <div class="adventures">

                <?php foreach ($featuredPackages as $package): ?>

                    <?php $timeline = $package->getTimeline(); ?>

                    <div class="menu"
                        style="--menu-bg: url('/cinema/<?= htmlspecialchars($package->getPicture1() ?? '', ENT_QUOTES) ?>');">

                        <div class="menuOverlay">

                            <div class="menuOverlayTop">
                                <h3><?= htmlspecialchars($package->getTitle()) ?></h3>

                                <p class="menuIntroText">
                                    <?= htmlspecialchars($package->getDescription() ?? '') ?>
                                </p>

                                <div class="menuTags">
                                    <div class="menuTag">
                                        Min. <?= (int) $package->getMinAttend() ?> attendees
                                    </div>

                                    <div class="menuTag">
                                        Only available for movies starting
                                        <?= date('H:i', strtotime($package->getMinMovieStart())) ?>
                                        -
                                        <?= date('H:i', strtotime($package->getMaxMovieStart())) ?>
                                    </div>
                                </div>

                                <div class="menuOverlayMiddle">
                                    <div class="menuMiddleContent">

                                        <div class="menuMiddleTextLeft">

                                            <h4>What's included?</h4>

                                            <p>
                                                <?= htmlspecialchars($package->getIncludesDesc() ?? '') ?>
                                            </p>

                                            <h4>Your evening example</h4>

                                            <div class="menuTimelineContainer">
                                                <div class="timelinePoints">

                                                    <?php foreach ($timeline as $i => $point): ?>

                                                        <?php
                                                        $offset = (int) $point->getTimeOffset();
                                                        $minutes = abs($offset);

                                                        if ($offset < 0) {
                                                            $timeLabel = $minutes . ' min before film';
                                                        } elseif ($offset > 0) {
                                                            $timeLabel = $minutes . ' min after film';
                                                        } else {
                                                            $timeLabel = 'Film starts';
                                                        }
                                                        ?>

                                                        <div class="point">
                                                            <span class="time">
                                                                <?= htmlspecialchars($timeLabel) ?>
                                                            </span>

                                                            <span class="label">
                                                                <?= htmlspecialchars($point->getTitle() ?? '') ?>
                                                            </span>
                                                        </div>

                                                        <?php if ($i < count($timeline) - 1): ?>
                                                            <div class="line"></div>
                                                        <?php endif; ?>

                                                    <?php endforeach; ?>

                                                </div>
                                            </div>

                                            <div class="menuFlexBottom">

                                                <div class="menuLocationBlock">
                                                    <h4>Where?</h4>

                                                    <p>
                                                        <?= htmlspecialchars($package->getAddress() ?? '') ?>
                                                    </p>
                                                </div>

                                                <div class="menuGoodToKnowBlock">
                                                    <h4>Good to know</h4>

                                                    <p>
                                                        Maximum <?= (int) $package->getMaxAttend() ?> attendees.
                                                    </p>

                                                    <p>
                                                        Price: <?= number_format($package->getBasePrice(), 0, ',', '.') ?>
                                                        DKK
                                                        per
                                                        person.
                                                    </p>
                                                </div>

                                            </div>

                                        </div>

                                        <div class="menuMiddleTextRight">

                                            <?php if (!empty($package->getPicture2())): ?>
                                                <img src="<?= htmlspecialchars($package->getPicture2()) ?>"
                                                    alt="<?= htmlspecialchars($package->getTitle()) ?>" class="menuExpandedImg">
                                            <?php endif; ?>

                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="menuOverlayBottom">

                                <div class="menuOverlayBottomLeft">

                                    <div class="menuPriceCollapsed">
                                        <p>Per person</p>
                                        <p class="menuPris">
                                            <?= number_format($package->getBasePrice(), 0, ',', '.') ?> DKK
                                        </p>
                                    </div>

                                    <div class="menuPriceExpanded">
                                        <p>Per person</p>
                                        <p class="menuPris">
                                            <?= number_format($package->getBasePrice(), 0, ',', '.') ?> DKK
                                        </p>
                                    </div>

                                </div>

                                <div class="menuOverlayBottomRight">

                                    <div class="menuBtnCollapsed">
                                        <button type="button">Click to see more</button>
                                    </div>

                                    <div class="menuBtnPinkCollapsed">
                                        <a href="javascript:void(0)">
                                            <img src="img/Arrow 54.svg" alt="">
                                        </a>
                                    </div>

                                    <div class="menuBtnExpanded">
                                        <button type="button" class="open-package-modal"
                                            data-package-id="<?= (int) $package->getPackageId() ?>"
                                            data-package-title="<?= htmlspecialchars($package->getTitle(), ENT_QUOTES) ?>"
                                            data-min-time="<?= htmlspecialchars($package->getMinMovieStart()) ?>"
                                            data-max-time="<?= htmlspecialchars($package->getMaxMovieStart()) ?>">
                                            Add to your planning session
                                        </button>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>

                <?php endforeach; ?>

            </div>
            <a href="/cinema/views/adventures.php" class="menuLink">See all adventure packages</a>
    </section>
    <dialog id="packageModal" class="package-modal">
        <div class="package-modal-content">

            <button type="button" class="package-modal-close" id="closePackageModal">
                &times;
            </button>

            <h2>Add package</h2>

            <p class="package-modal-description">
                Select which planning session you want to add
                <strong id="selectedPackageTitle"></strong> to.
            </p>

            <form method="POST" action="/cinema/views/plan.php" id="packageForm">

                <input type="hidden" name="add_package" value="1">
                <input type="hidden" name="package_id" id="selectedPackageId">

                <label for="selectedPlan">Your planning sessions</label>

                <select name="plan_id" id="selectedPlan" required>
                    <option value="">Choose a planning session</option>

                    <?php foreach ($organiserPlans as $organiserPlan): ?>
                        <option value="<?= (int) $organiserPlan->getPlanId() ?>"
                            data-starts-at="<?= date('H:i:s', strtotime($organiserPlan->getStartsAt())) ?>">
                            <?= htmlspecialchars($organiserPlan->getDisplayTitle()) ?>
                            — <?= date('d/m H:i', strtotime($organiserPlan->getStartsAt())) ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <button type="submit" class="package-modal-submit">
                    Add package
                </button>

            </form>

            <p class="package-modal-footer">
                Only your own active planning sessions are available.
            </p>

        </div>
    </dialog>
    <section id="events">
        <div class="eventContent">
            <div class="adventureTop">
                <h1>Events and specials</h1>
                <div class="infoPillAdventure">
                    <p>Cheaper than buying seperatly!</p>
                </div>
            </div>
            <p class="adventureText">Want something special? We strive to have at least one special event a week and
                bring
                you something out of the ordinary. That might be a show instead of a movie, a special thing to do for
                the
                night, a special screening or just a simple sale. Whatever it is we make it easy for you to plan your
                attendence with your group just like a movie</p>
            <a href="/cinema/views/events.php" class="adevTopLink">See all events</a>

            <div class="adventures">

                <?php foreach ($featuredEvents as $event): ?>

                    <?php $timelinePoints = $event->getTimeline(); ?>

                    <div class="menu"
                        style="--menu-bg: url('/cinema/<?= htmlspecialchars($event->getPicture1() ?? '', ENT_QUOTES) ?>');">

                        <div class="menuOverlay">

                            <div class="menuOverlayTop">
                                <h3><?= htmlspecialchars($event->getTitle()) ?></h3>

                                <p class="menuIntroText">
                                    <?= htmlspecialchars($event->getDescription() ?? '') ?>
                                </p>

                                <div class="menuTags">
                                    <div class="menuTag">
                                        Min. <?= (int) $event->getMinAttend() ?> attendees
                                    </div>

                                    <div class="menuTag">
                                        Max. <?= (int) $event->getMaxAttend() ?> attendees
                                    </div>

                                    <div class="menuTag">
                                        <?= date('d-m-Y', strtotime($event->getEventStart())) ?>
                                    </div>
                                </div>

                                <div class="menuOverlayMiddle">
                                    <div class="menuMiddleContent">

                                        <div class="menuMiddleTextLeft">

                                            <h4>What's included?</h4>

                                            <p>
                                                <?= htmlspecialchars($event->getIncludesDesc() ?? '') ?>
                                            </p>

                                            <h4>Event schedule</h4>

                                            <div class="menuTimelineContainer">
                                                <div class="timelinePoints">

                                                    <?php foreach ($timelinePoints as $i => $point): ?>

                                                        <?php
                                                        $offset = (int) $point->getTimeOffset();

                                                        if ($offset < 0) {
                                                            $timeLabel = abs($offset) . ' min before event';
                                                        } elseif ($offset > 0) {
                                                            $timeLabel = $offset . ' min after event starts';
                                                        } else {
                                                            $timeLabel = 'Event starts';
                                                        }
                                                        ?>

                                                        <div class="point">
                                                            <span class="time">
                                                                <?= htmlspecialchars($timeLabel) ?>
                                                            </span>

                                                            <span class="label">
                                                                <?= htmlspecialchars($point->getTitle()) ?>
                                                            </span>

                                                            <?php if (!empty($point->getDescription() ?? '')): ?>
                                                                <p>
                                                                    <?= htmlspecialchars($point->getDescription() ?? '') ?>
                                                                </p>
                                                            <?php endif; ?>
                                                        </div>

                                                        <?php if ($i < count($timelinePoints) - 1): ?>
                                                            <div class="line"></div>
                                                        <?php endif; ?>

                                                    <?php endforeach; ?>

                                                </div>
                                            </div>

                                            <div class="menuFlexBottom">

                                                <div class="menuLocationBlock">
                                                    <h4>Where?</h4>

                                                    <p>
                                                        <?= htmlspecialchars('') ?>
                                                    </p>
                                                </div>

                                                <div class="menuGoodToKnowBlock">
                                                    <h4>Good to know</h4>

                                                    <p>
                                                        Starts:
                                                        <?= date('d-m-Y H:i', strtotime($event->getEventStart())) ?>
                                                    </p>

                                                    <p>
                                                        Ends:
                                                        <?= date('d-m-Y H:i', strtotime($event->getEventEnd())) ?>
                                                    </p>

                                                    <p>
                                                        Price:
                                                        <?= number_format($event->getBasePrice(), 0, ',', '.') ?>
                                                        DKK per person.
                                                    </p>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="menuMiddleTextRight">

                                            <?php if (!empty($event->getPicture2())): ?>
                                                <img src="/cinema/<?= htmlspecialchars($event->getPicture2()) ?>"
                                                    alt="<?= htmlspecialchars($event->getTitle()) ?>" class="menuExpandedImg">
                                            <?php endif; ?>

                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="menuOverlayBottom">

                                <div class="menuOverlayBottomLeft">

                                    <div class="menuPriceCollapsed">
                                        <p>Per person</p>
                                        <p class="menuPris">
                                            <?= number_format($event->getBasePrice(), 0, ',', '.') ?> DKK
                                        </p>
                                    </div>

                                    <div class="menuPriceExpanded">
                                        <p>Per person</p>
                                        <p class="menuPris">
                                            <?= number_format($event->getBasePrice(), 0, ',', '.') ?> DKK
                                        </p>
                                    </div>

                                </div>

                                <div class="menuOverlayBottomRight">

                                    <div class="menuBtnCollapsed">
                                        <button type="button">Click to see more</button>
                                    </div>

                                    <div class="menuBtnPinkCollapsed">
                                        <a href="javascript:void(0)">
                                            <img src="img/Arrow 54.svg" alt="">
                                        </a>
                                    </div>

                                    <form class="eventPlanForm" method="POST" action="/cinema/views/plan.php">
                                        <input type="hidden" name="event" value="<?= (int) $event->getEventId() ?>">
                                        <input type="hidden" name="people" class="people-input"
                                            value="<?= (int) $event->getMinAttend() ?>">

                                        <div class="counter-wrapper2" data-min="<?= (int) $event->getMinAttend() ?>"
                                            data-max="<?= (int) $event->getMaxAttend() ?>">
                                            <button type="button" class="counter-btn minus">-</button>
                                            <span class="counter-number"><?= (int) $event->getMinAttend() ?></span>
                                            <button type="button" class="counter-btn plus">+</button>
                                        </div>

                                        <div class="menuBtnExpanded">
                                            <button type="submit">Start a plan with this event</button>
                                        </div>
                                    </form>

                                </div>

                            </div>

                        </div>
                    </div>

                <?php endforeach; ?>

            </div>
            <a href="/cinema/views/events.php" class="menuLink">See all events</a>
    </section>
    <section id="testimonials">
        <div class="testimonialTitleSection">
            <p class="testimonialTitleSectionText overtext">Testimonials</p>
            <h1>How does it look actually? Ask those that <span>already went</span></h1>
            <p>Real groups, filmed in our halls</p>
        </div>
        <div class="video-row-container">

            <!-- Card 1 -->
            <div class="video-card">
                <div class="embed-wrapper">
                    <iframe src="https://www.youtube.com/embed/5SPagcO2c_U" title="Walk in with us" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="video-info">
                    <h4>Walk in with us</h4>
                    <p>From the entrance to your seat</p>
                    <span class="duration">0:28</span>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="video-card">
                <div class="embed-wrapper">
                    <iframe src="https://www.youtube.com/embed/a8YscTKebMY?si=hqvaYOUBrCeCwKhi"
                        title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>
                <div class="video-info">
                    <h4>Was it worth the money?</h4>
                    <p>Sofie, group of 4</p>
                    <span class="duration">0:36</span>
                </div>
            </div>

            <div class="video-card">
                <div class="embed-wrapper">
                    <iframe src="https://www.youtube.com/embed/-rOZU4d9kDc?si=3HpexJYgCv8LFTwm"
                        title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>
                <div class="video-info">
                    <h4>Was it worth the money?</h4>
                    <p>Sofie, group of 4</p>
                    <span class="duration">0:36</span>
                </div>
            </div>

            <div class="video-card">
                <div class="embed-wrapper">
                    <iframe src="https://www.youtube.com/embed/VmlebQEPMRs?si=2q9YRKmtyJUzLnzf"
                        title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>
                <div class="video-info">
                    <h4>Was it worth the money?</h4>
                    <p>Sofie, group of 4</p>
                    <span class="duration">0:36</span>
                </div>
            </div>

            <div class="video-card">
                <div class="embed-wrapper">
                    <iframe src="https://www.youtube.com/embed/3G_6BnJSSBs?si=in9pOjO9a39wUQow"
                        title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>
                <div class="video-info">
                    <h4>Was it worth the money?</h4>
                    <p>Sofie, group of 4</p>
                    <span class="duration">0:36</span>
                </div>
            </div>

        </div>
        <a href="" class="testiPlanLink">Plan your night></a>
    </section>

    <section id="blogs">
        <div class="blogContainer">

            <?php $postNumber = 1; ?>

            <?php foreach ($latestNews as $news): ?>

                <div class="blogContent" id="post<?= $postNumber ?>">

                    <div class="stickycontainer">
                        <div class="blogImg" style="top: <?= $postNumber * 10 ?>px;">
                            <div class="stickyImg2">
                                <img src="/cinema/<?= htmlspecialchars($news->getImage() ?? '') ?>"
                                    alt="<?= htmlspecialchars($news->getTitle()) ?>" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <div class="blogText">
                        <div class="blogTextContent">

                            <div class="progressbar">
                                <div class="progressbarInner" style="width: <?= $postNumber * 30 ?>%;">
                                </div>
                            </div>

                            <p class="blogOvertext">
                                News - <?= date('d/m/Y', strtotime($news->getPublishedAt())) ?>
                            </p>

                            <h2 class="blogTitel">
                                <?= htmlspecialchars($news->getTitle()) ?>
                            </h2>

                            <p class="blogSnippet">
                                <?= htmlspecialchars(mb_strimwidth(strip_tags($news->getBody()), 0, 220, '...')) ?>
                            </p>

                            <div class="blogBtn">
                                <a href="views/news.php?id=<?= (int) $news->getNewsId() ?>">
                                    Læs Mere
                                </a>
                            </div>

                        </div>
                    </div>

                </div>

                <?php $postNumber++; ?>

            <?php endforeach; ?>

        </div>
    </section>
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
                    <a href="#header" class="btn-primary">Jump to ticket helper</a>
                    <a href="/cinema/views/about.php" class="btn-link">Read more &rarr;</a>
                </div>
            </div>

            <!-- Right Column: Tilted Photo Collage -->
            <div class="about-gallery">
                <div class="photo-card photo-1">
                    <img src="assets/media/about1.jpg" alt="Cinema audience">
                </div>
                <div class="photo-card photo-2">
                    <img src="assets/media/about3.jpg" alt="Friends having fun">
                </div>
                <div class="photo-card photo-3">
                    <img src="assets/media/about2.jpg" alt="Friends eating pizza">
                </div>
            </div>

        </div>
    </section>
    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>