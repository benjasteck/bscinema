<?php

require_once __DIR__ . '/../app/bootstrap.php';

$adventureData = $adventureController->index();
extract($adventureData);

?>

<!doctype html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">


    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/stylePackage.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap"
        rel="stylesheet">
    <script src="/cinema/assets/js/adventureEventExpander.js" defer></script>
</head>


<body>
    <div class="contentContainer">
        <?php require __DIR__ . '/partials/nav.php'; ?>
    </div>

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

            <div class="adventures">

                <?php foreach ($packages as $package): ?>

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
                                        <img src="../<?= htmlspecialchars($package->getPicture2()) ?>"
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

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>