<?php

require_once __DIR__ . '/../app/bootstrap.php';

$profileData = $profileController->index();

extract($profileData);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | BSCinema</title>
    <link rel="stylesheet" href="../assets/css/styleProfile.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="contentContainer">
        <?php require __DIR__ . '/../views/partials/nav.php'; ?>
    </div>

    <div class="user-profile-section-container">

        <div class="profile-header">

            <div class="profile-avatar">
                <?= htmlspecialchars($userInitial) ?>
            </div>

            <div class="profile-info">
                <h1 class="profile-name title-serif">
                    Hi, <?= htmlspecialchars($user->getName()) ?>
                </h1>

                <div class="profile-meta-row">
                    <span>
                        <?= $user->getIsMember() ? 'Cinema member' : 'Not a member yet' ?>
                    </span>
                    <span>·</span>
                    <span class="profile-settings-link">Settings</span>
                    <span>·</span>
                    <form action="/cinema/index.php" method="POST">
                        <button type="submit" name="logout" class="profile-settings-link">
                            Log out
                        </button>
                    </form>
                </div>
            </div>

        </div>


        <!-- Active bookings -->

        <div class="bookings-section">

            <h2 class="bookings-title title-serif">Your active bookings</h2>

            <div class="bookings-grid">

                <?php if (empty($activeBookings)): ?>

                    <p>You don't have any upcoming bookings yet.</p>

                <?php else: ?>

                    <?php foreach ($activeBookings as $booking):
                        $showingDate = date('D j M · H:i', strtotime($booking->getStartsAt()));
                        $deadlineDate = date('D, H:i', strtotime($booking->getDeadline()));
                        $now = new DateTime();
                        $deadline = new DateTime($booking->getDeadline());
                        $countdown = $deadline > $now ? $now->diff($deadline)->format('%a d %h h %i m left') : 'Deadline passed';
                        $poster = $booking->getPoster();
                        $posterUrl = ($poster && !preg_match('~^(https?://|/)~i', $poster)) ? '/cinema/' . ltrim($poster, '/') : $poster;
                        $planUrl = '/cinema/views/plan.php?invite=' . urlencode($booking->getInviteCode() ?? '');
                    ?>

                        <div class="booking-card">

                            <div class="booking-left">

                                <?php if ($posterUrl): ?>
                                    <img src="<?= htmlspecialchars($posterUrl) ?>"
                                        alt="<?= htmlspecialchars($booking->getDisplayTitle()) ?> Poster" class="booking-poster">
                                <?php endif; ?>

                                <div class="booking-details">

                                    <span class="booking-meta-top">
                                        <?= htmlspecialchars($showingDate) ?>
                                        · <?= htmlspecialchars($booking->getHallName()) ?>
                                    </span>

                                    <h3 class="booking-movie-title title-serif">
                                        <?= htmlspecialchars($booking->getDisplayTitle()) ?>
                                    </h3>

                                    <span class="booking-status-info">
                                        <?= (int) $booking->getPaidCount() ?>
                                        of
                                        <?= (int) $booking->getSeatCount() ?>
                                        have paid · pay before <?= htmlspecialchars($deadlineDate) ?>
                                    </span>

                                    <span class="badge-btn">
                                        <?= htmlspecialchars($booking->getParticipantRole()) ?>
                                    </span>

                                </div>

                            </div>

                            <div class="booking-right">

                                <div>
                                    <div class="pay-before-label">Pay before</div>

                                    <div class="pay-time title-serif">
                                        <?= htmlspecialchars($deadlineDate) ?>
                                    </div>

                                    <div class="countdown-text">
                                        <?= htmlspecialchars($countdown) ?>
                                    </div>
                                </div>

                                <a href="<?= htmlspecialchars($planUrl) ?>" class="see-plan-btn">
                                    See plan →
                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </div>


        <!-- Membership and offers -->

        <div class="profile-perks-section">

            <?php if (!$user->getIsMember()): ?>

                <div class="membership-card">

                    <span class="membership-card-label">BSCINEMA MEMBERSHIP</span>

                    <h2 class="title-serif">Become a member</h2>

                    <p>
                        Get more out of every cinema visit with exclusive
                        benefits and member discounts.
                    </p>

                    <div class="membership-benefits">

                        <div class="membership-benefit">
                            <span class="membership-benefit-icon">%</span>
                            <span>5% discount on cinema tickets</span>
                        </div>

                        <div class="membership-benefit">
                            <span class="membership-benefit-icon">★</span>
                            <span>Access to exclusive member offers</span>
                        </div>

                    </div>

                </div>

            <?php endif; ?>


            <div class="offers-section">

                <div class="offers-heading">
                    <div>
                        <span class="offers-eyebrow">EXCLUSIVE DEALS</span>
                        <h2 class="title-serif">Offers for you</h2>
                    </div>
                </div>


                <?php if ($offerMessage): ?>
                    <div class="offer-message <?= htmlspecialchars($offerMessage['type']) ?>">
                        <?= htmlspecialchars($offerMessage['text']) ?>
                    </div>
                <?php endif; ?>


                <?php if (empty($offers)): ?>

                    <p class="no-offers-message">
                        There are no available offers for you right now.
                        Check back later!
                    </p>

                <?php else: ?>

                    <div class="offers-grid">

                        <?php foreach ($offers as $offer):
                            if ($offer->getDiscountType() === 'percent') {
                                $discountText = number_format((float) $offer->getDiscountValue(), 0) . '% OFF';
                            } elseif ($offer->getDiscountType() === 'fixed') {
                                $discountText = number_format((float) $offer->getDiscountValue(), 2, ',', '.') . ' kr OFF';
                            } else {
                                $discountText = 'SPECIAL GIFT';
                            }
                            $requirements = [];
                            if ($offer->getMinPeople() !== null) {
                                $requirements[] = 'Minimum ' . (int) $offer->getMinPeople() . ' people';
                            }
                            $validUntil = $offer->getValidTill() ? date('d M Y', strtotime($offer->getValidTill())) : '';
                        ?>

                            <div class="offer-card">

                                <div class="offer-card-top">
                                    <span class="offer-discount">
                                        <?= htmlspecialchars($discountText) ?>
                                    </span>
                                    <h3 class="title-serif">
                                        <?= htmlspecialchars($offer->getTitle()) ?>
                                    </h3>
                                    <span class="offer-validity">
                                        Valid until <?= htmlspecialchars($validUntil) ?>
                                    </span>
                                </div>

                                <div class="offer-card-content">



                                    <?php if (!empty($offer->getDescription())): ?>
                                        <p>
                                            <?= htmlspecialchars($offer->getDescription()) ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($requirements)): ?>
                                        <div class="offer-requirements">
                                            <?= htmlspecialchars(implode(' · ', $requirements)) ?>
                                        </div>
                                    <?php endif; ?>

                                    <form method="POST" class="claim-offer-form">

                                        <input type="hidden" name="offer_id" value="<?= (int) $offer->getOfferId() ?>">

                                        <button type="submit" name="claim_offer" class="claim-offer-btn">
                                            Claim offer →
                                        </button>

                                    </form>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>


    <!-- Booking history -->

    <div class="booking-history-section">

        <h2 class="bookings-title title-serif">Your booking history</h2>

        <?php if (empty($bookingHistory)): ?>

            <p class="no-history-message">
                Your previous cinema visits will appear here.
            </p>

        <?php else: ?>

            <div class="history-table-wrapper">

                <table class="history-table">

                    <thead>
                        <tr>
                            <th>Film</th>
                            <th>Date</th>
                            <th>Group size</th>
                            <th>Amount paid</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($bookingHistory as $history):
                            $historyDate = date('D j M Y · H:i', strtotime($history->getStartsAt()));
                            $poster = $history->getPoster();
                            $posterUrl = ($poster && !preg_match('~^(https?://|/)~i', $poster)) ? '/cinema/' . ltrim($poster, '/') : $poster;
                            $groupSize = (int) ($history->getGroupSize() ?? 0);
                            $groupLabel = $groupSize . ' ' . ($groupSize === 1 ? 'person' : 'people');
                            $amountLabel = number_format((float) ($history->getAmountPaid() ?? 0), 2, ',', '.') . ' kr';
                        ?>

                            <tr>

                                <td>
                                    <div class="history-film">

                                        <?php if ($posterUrl): ?>
                                            <img src="<?= htmlspecialchars($posterUrl) ?>"
                                                alt="<?= htmlspecialchars($history->getDisplayTitle()) ?>" class="history-poster">
                                        <?php endif; ?>

                                        <span>
                                            <?= htmlspecialchars($history->getDisplayTitle()) ?>
                                        </span>

                                    </div>
                                </td>

                                <td>
                                    <?= htmlspecialchars($historyDate) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($groupLabel) ?>
                                </td>

                                <td class="history-amount">
                                    <?= htmlspecialchars($amountLabel) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

    <?php require __DIR__ . '/../views/partials/footer.php'; ?>
</body>

</html>