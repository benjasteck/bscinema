<?php
require_once __DIR__ . '/../app/bootstrap.php';

$eventsData = $eventsController->index();
extract($eventsData);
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
    <script src="/cinema/assets/js/eventCounter.js" defer></script>
</head>

<body>
    <div class="contentContainer">
        <?php require __DIR__ . '/../views/partials/nav.php'; ?>
    </div>
    <section id="events">
        <div class="eventContent">

            <div class="adventureTop">
                <h1>Events and specials</h1>

                <div class="infoPillAdventure">
                    <p>Cheaper than buying separately!</p>
                </div>
            </div>

            <p class="adventureText">
                Want something special? We strive to have at least one special event a week and bring
                you something out of the ordinary. That might be a show instead of a movie, a special
                thing to do for the night, a special screening or just a simple sale. Whatever it is,
                we make it easy for you to plan your attendance with your group just like a movie.
            </p>

            <div class="adventures">

                <?php foreach ($events as $event): ?>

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

                                                    <?php foreach ($event->getTimeline() as $i => $point): ?>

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

                                                            <?php if (!empty($point->getDescription())): ?>
                                                                <p>
                                                                    <?= htmlspecialchars($point->getDescription()) ?>
                                                                </p>
                                                            <?php endif; ?>
                                                        </div>

                                                        <?php if ($i < count($event->getTimeline()) - 1): ?>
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
                                            <img src="/cinema/assets/media/Arrow 54.svg" alt="">
                                        </a>
                                    </div>

                                    <form class="eventPlanForm" method="POST" action="/cinema/views/plan.php">
                                        <input type="hidden" name="event" value="<?= (int) $event->getEventId() ?>">
                                        <input type="hidden" name="people" class="people-input"
                                            value="<?= (int) $event->getMinAttend() ?>">

                                        <div class="counter-wrapper" data-min="<?= (int) $event->getMinAttend() ?>"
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
        </div>
    </section>




    <?php require __DIR__ . '/../views/partials/footer.php'; ?>
</body>

</html>