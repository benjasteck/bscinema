<?php

require_once __DIR__ . '/../app/bootstrap.php';

$planData = $planController->index();

extract($planData);

?>

<!doctype html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title><?= htmlspecialchars($plan->getDisplayTitle()) ?> - BSCinema</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/stylePlan.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap"
        rel="stylesheet">
    <script src="/cinema/assets/js/seatModal.js" defer></script>
    <script src="/cinema/assets/js/seatSelect.js" defer></script>
</head>

<body>
    <div class="contentContainer">
        <?php require __DIR__ . '/../views/partials/nav.php'; ?>
    </div>

    <div class="container">
        <?php foreach ($errors as $error): ?>
            <p class="invite-modal-error"><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
        <!-- Top Session Header -->
        <div class="session-header">

            <div class="session-left">

                <img src="<?= htmlspecialchars($posterUrl) ?>"
                    alt="<?= htmlspecialchars($plan->getDisplayTitle()) ?> Poster" class="movie-poster">

                <div class="session-info">

                    <span class="session-label">Your session</span>

                    <h1 class="movie-title">
                        <?= htmlspecialchars($plan->getDisplayTitle()) ?>
                    </h1>

                    <span class="session-meta">
                        <?= date('D d M', $startsAt) ?>
                        · <?= date('H:i', $startsAt) ?>
                        · <?= htmlspecialchars($plan->getHallName()) ?>
                        · <?= $seatCount ?> seats side by side,
                        row <?= htmlspecialchars((string) ($seats[0]->getRowNum() ?? '-')) ?>
                    </span>

                </div>
            </div>

            <div class="pay-card">

                <span class="pay-before-label">Pay before</span>

                <div class="pay-time">
                    <?= date('D, H:i', $deadlineTimestamp) ?>
                </div>

                <span class="pay-countdown" id="countdown"
                    data-deadline="<?= htmlspecialchars(date('c', $deadlineTimestamp)) ?>">
                </span>

            </div>

        </div>

        <!-- Ticket Section -->
        <div class="ticket">

            <div class="ticket-left">

                <h2>Invite your<br>friends</h2>

                <p>
                    Friends join with a tap and pay their own part.
                    Simply opening the link is all that's needed.
                </p>

            </div>

            <div class="ticket-middle">

                <input type="text" class="link-input-wrapper" value="<?= htmlspecialchars($inviteUrl) ?>" readonly
                    id="inviteLink">

                <button class="copy-btn" type="button" onclick="copyInviteLink()">
                    Copy link
                </button>

            </div>

            <div class="ticket-right">

                <span class="send-label">Or send with:</span>

                <button class="social-btn" type="button"
                    onclick="window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(document.getElementById('inviteLink').value))">
                    Messenger
                </button>

                <button class="social-btn" type="button"
                    onclick="window.open('https://wa.me/?text=' + encodeURIComponent(document.getElementById('inviteLink').value))">
                    Whatsapp
                </button>

                <button class="social-btn" type="button" onclick="copyInviteLink()">
                    Instagram
                </button>

            </div>

        </div>

    </div>

    <div class="line"></div>

    <div class="friends-seats-section-container">

        <!-- Left Column: Your Friends -->
        <div class="friends-section">

            <div class="friends-header">

                <h2 class="title-serif">Your friends</h2>

                <span class="paid-count">
                    <?= $paidCount ?> out of <?= $seatCount ?> has paid
                </span>

            </div>

            <!-- Progress Segments -->
            <div class="progress-bars">

                <?php for ($i = 0; $i < $seatCount; $i++): ?>

                    <div class="progress-segment <?= $i < $progressCount ? 'segment-paid' : 'segment-unpaid' ?>"></div>

                <?php endfor; ?>

            </div>

            <!-- Friends List -->
            <div class="friend-list">

                <?php foreach ($participants as $participant): ?>


                    <div class="friend-card">

                        <div class="friend-left">

                            <div class="avatar <?= htmlspecialchars($participant->getAvatarClass()) ?>">

                            </div>

                            <div class="friend-details">

                                <span class="friend-name">
                                    <?= htmlspecialchars($participant->getParticipant()->getFirstName()) ?>
                                </span>

                                <span class="friend-status">
                                    <?= $participant->IsOrganiser() ? 'Organiser' : 'Joined' ?>
                                </span>

                            </div>

                        </div>

                        <?php if ($participant->HasPaid()): ?>

                            <span class="status-badge">Paid</span>

                        <?php else: ?>

                            <a class="pay-seat-btn"
                                href="/cinema/views/payment.php?participant=<?= (int) $participant->getParticipant()->getParticipantId() ?>">
                                Pay for this seat
                            </a>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

                <?php for ($i = 0; $i < $openSpots; $i++): ?>

                    <div class="friend-card open-spot">

                        <div class="friend-left">

                            <div class="avatar avatar-outline"></div>

                            <div class="friend-details">
                                <span class="friend-name">Open spot</span>
                                <span class="friend-status">This spot is reserved</span>
                            </div>

                        </div>

                    </div>

                <?php endfor; ?>

            </div>

            <p class="footer-note">
                Anyone in the group can pay for anyone else.
                If the plan is cancelled, whoever paid gets the money back.
            </p>

        </div>

        <!-- Right Column: Seat and Evening Card -->
        <div class="ticket-card">

            <div class="seats-section">

                <span class="seats-eyebrow">Your seats</span>

                <h3 class="seats-title title-serif">
                    Row <?= htmlspecialchars($rowLabel) ?>
                    · seats
                    <?= htmlspecialchars($firstSeatNumber) ?>
                    to
                    <?= htmlspecialchars($lastSeatNumber) ?>
                </h3>

                <div>

                    <div class="screen-bar"></div>

                    <div class="screen-label">Screen</div>

                </div>
                <div class="seat-boxes">
                    <div class="seat-row">
                        <?php foreach ($seatRows as $seat): ?>
                            <div class="seat-box <?= htmlspecialchars($seat->getStatus()) ?>"
                                title="Row <?= (int) $seat->getRowNum() ?>, seat <?= (int) $seat->getSeatNumber() ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if ($isOrganiser): ?>

                    <button class="change-seats-btn" type="button" id="openSeatsModal">
                        Change seats
                    </button>

                <?php endif; ?>

            </div>
            <div class="plan-packages">
                <div class="plan-packages-header">
                    <h3>Your packages</h3>
                    <span><?= count($planPackages) ?></span>
                </div>

                <?php if (!empty($planPackages)): ?>
                    <div class="plan-packages-list">
                        <?php foreach ($planPackages as $package): ?>
                            <div class="plan-package-item">
                                <div class="plan-package-info">
                                    <strong>
                                        <?= htmlspecialchars($package->getTitle()) ?>
                                    </strong>

                                    <?php if (!empty($package->getDescription())): ?>
                                        <p>
                                            <?= htmlspecialchars($package->getDescription()) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <div class="plan-package-actions">
                                    <div class="plan-package-price">
                                        <?= number_format((is_object($package) ? $package->getPrice() : $package['price']) / 100, 2, ',', '.') ?>
                                        DKK
                                        <small>per person</small>
                                    </div>

                                    <?php if ($isOrganiser && $plan->getStatus() === 'open'): ?>
                                        <form method="POST" action="/cinema/views/plan.php?plan=<?= (int) $plan->getPlanId() ?>">
                                            <input type="hidden" name="remove_package" value="1">
                                            <input type="hidden" name="package_id"
                                                value="<?= (int) (is_object($package) ? $package->getPackageId() : $package['package_id']) ?>">

                                            <button type="submit" class="remove-package-btn">
                                                Remove
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="no-packages">
                        No packages have been added to this planning session yet.
                    </p>
                <?php endif; ?>
            </div>
            <div class="evening-footer">

                <div class="evening-info">

                    <span class="evening-eyebrow">Your evening</span>

                    <h3 class="evening-date title-serif">
                        <?= date('D d M', $startsAt) ?>
                        · <?= date('H:i', $startsAt) ?>
                    </h3>

                    <span class="evening-meta">
                        <?= htmlspecialchars($plan->getHallName()) ?>
                        &nbsp;&nbsp;
                        <?= $seatCount ?> seats side by side
                        &nbsp;&nbsp;
                        row <?= htmlspecialchars($rowLabel) ?>
                    </span>

                </div>

                <div class="pricing-info">

                    <div class="price-large title-serif">
                        <?= number_format($pricePerPerson, 2, ',', '.') ?> kr.
                    </div>

                    <span class="price-sub">
                        each · <?= number_format($totalPrice, 2, ',', '.') ?> kr. in total
                    </span>

                    <a href="/cinema/views/adventures.php" class="adventure-link">
                        See and add adventure packages →
                    </a>

                </div>

            </div>

        </div>

    </div>

    <div class="line"></div>

    <div class="planUnderLine">

        <p>
            If the plan is cancelled, everyone who paid is refunded automatically.
        </p>

        <?php if ($isOrganiser): ?>

            <a href="#" class="cancel-plan-link">Cancel plan</a>

        <?php endif; ?>

    </div>
    <?php if (!empty($showInviteForm)): ?>
        <dialog class="invite-modal" id="inviteModal">
            <div class="invite-modal-content">
                <button type="button" class="invite-modal-close" onclick="document.getElementById('inviteModal').close()"
                    aria-label="Close">&times;</button>



                <h2>Join the group</h2>
                <p class="invite-modal-description">
                    You're invited! Enter your details below to join this cinema booking.
                </p>

                <?php if (!empty($inviteError)): ?>
                    <p class="invite-modal-error">
                        <?= htmlspecialchars($inviteError) ?>
                    </p>
                <?php endif; ?>

                <form method="POST" class="invite-modal-form">
                    <label for="inviteFirstName">First name</label>
                    <input type="text" id="inviteFirstName" name="first_name" placeholder="Your first name" maxlength="50"
                        required value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">

                    <label for="inviteEmail">Email address</label>
                    <input type="email" id="inviteEmail" name="email" placeholder="you@example.com" maxlength="150" required
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

                    <button type="submit" class="invite-modal-submit">
                        Join group
                    </button>
                </form>

                <p class="invite-modal-footer">
                    Your details will be added to this group booking.
                </p>
            </div>
        </dialog>


        <script>
            const inviteModal = document.getElementById('inviteModal');

            if (inviteModal) {
                inviteModal.showModal();
            }
        </script>
    <?php endif; ?>
    <dialog class="invite-modal seats-modal" id="seatsModal">
        <div class="invite-modal-content">

            <button type="button" class="invite-modal-close" onclick="document.getElementById('seatsModal').close()"
                aria-label="Close">&times;</button>



            <h2>Choose your seats</h2>

            <p class="invite-modal-description">
                Select <?= count($seats) ?> consecutive seats in the same row.
            </p>

            <div class="seat-map-screen">
                <div class="screen-bar"></div>
                <div class="screen-label">Screen</div>
            </div>
            <div class="seatsContainer">
                <div id="seatSelectionMap" data-seat-count="<?= (int) count($seats) ?>"
                    style="--seats-per-row: <?= (int) $seatsPerRow ?>;">

                    <?php foreach ($seatMap as $seat): ?>
                        <button type="button" class="selectable-seat <?= htmlspecialchars($seat->getStatus()) ?>"
                            data-seat-id="<?= (int) $seat->getSeatId() ?>" data-row="<?= (int) $seat->getRowNum() ?>"
                            data-number="<?= (int) $seat->getSeatNumber() ?>" <?= $seat->isOccupied() ? 'disabled' : '' ?>
                            title="Row <?= (int) $seat->getRowNum() ?>, seat <?= (int) $seat->getSeatNumber() ?>">
                        </button>
                    <?php endforeach; ?>

                </div>
            </div>
            <div class="seat-selection-legend">
                <span><i class="legend-selected"></i>Your seats</span>
                <span><i class="legend-available"></i>Available</span>
                <span><i class="legend-occupied"></i>Unavailable</span>
            </div>

            <p class="seat-selection-count" id="seatSelectionCount">
                <?= count($seats) ?> / <?= count($seats) ?> seats selected
            </p>

            <p class="invite-modal-error" id="seatSelectionError" hidden></p>

            <form method="POST" id="saveSeatsForm">
                <input type="hidden" name="change_seats" value="1">
                <div id="selectedSeatInputs"></div>

                <button type="button" class="invite-modal-submit" id="saveSeatsBtn">
                    Save seats
                </button>
            </form>

        </div>
    </dialog>
    <script>
        function copyInviteLink() {
            const link = document.getElementById('inviteLink');

            navigator.clipboard.writeText(link.value);
        }

        const countdown = document.getElementById('countdown');

        function updateCountdown() {
            const deadline = new Date(countdown.dataset.deadline).getTime();
            const now = new Date().getTime();
            const difference = deadline - now;

            if (difference <= 0) {
                countdown.textContent = 'Payment deadline passed';
                return;
            }

            const days = Math.floor(difference / (1000 * 60 * 60 * 24));
            const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));

            countdown.textContent = `${days}d ${hours}h ${minutes}m left`;
        }

        updateCountdown();
        setInterval(updateCountdown, 60000);
    </script>
    <script>
        const seatCount = <?= (int) $seatCount ?>;
    </script>
    <?php require __DIR__ . '/../views/partials/footer.php'; ?>
</body>

</html>