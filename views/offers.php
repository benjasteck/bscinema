<?php

require_once __DIR__ . '/../app/bootstrap.php';

$offersData = $offersController->index();

extract($offersData);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Offers - BSCinema</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/styleOffer.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap"
        rel="stylesheet">
</head>

<body>

    <div class="contentContainer">
        <?php require __DIR__ . '/../views/partials/nav.php'; ?>
    </div>

    <div class="friend-offers-section-container">

        <!-- Top Hero Header -->
        <div class="hero-header">
            <div class="hero-title-group">
                <span class="hero-eyebrow">Offers</span>
                <h1 class="hero-main-title title-serif">
                    Going out with your friends shouldn't cost a fortune
                </h1>
            </div>

            <p class="hero-side-text">
                The more of you there are, the less each of you pays.
                Here's how it works, and what you get with a free profile.
            </p>
        </div>

        <!-- Calculator Banner Card -->
        <div class="calc-banner">

            <div class="calc-left">
                <h2 class="calc-title title-serif">How many of you are going?</h2>

                <div class="counter-row">
                    <button type="button" class="counter-btn" id="decreasePeople">−</button>

                    <span class="counter-value" id="peopleCount">5</span>

                    <button type="button" class="counter-btn" id="increasePeople">+</button>

                    <label class="toggle-label">
                        <input type="checkbox" id="memberBenefits" class="toggle-radio">
                        <span>Show with member benefits</span>
                    </label>
                </div>
            </div>

            <div class="calc-price-display">
                <span class="per-person-label">Per person</span>

                <div class="price-large-num title-serif">
                    <span class="strikethrough-price" id="originalPrice">65 kr.</span>
                    <span id="discountedPrice">52 kr.</span>
                </div>

                <span class="total-price-sub" id="totalPrice">260 kr. in total</span>
            </div>

            <div class="calc-right">
                <p class="calc-desc-text">
                    Everyone should be able to afford an amazing trip to the cinema.
                    That's why we help you find the best offers available.
                    With a free account and membership, you can save even more.
                </p>

                <div class="savings-badge-pill" id="totalSavings">
                    You save 65 kr. in total
                </div>
            </div>

        </div>

        <!-- All Our Offers Section -->
        <div class="all-offers-section">

            <h3 class="section-subtitle title-serif">All our offers</h3>

            <div class="offers-grid">

                <!-- Automatic group discount -->
                <div class="offer-box">
                    <div>
                        <div class="offer-box-top">
                            <span class="offer-box-title">Group discount</span>
                            <span class="everyone-badge">Everyone</span>
                        </div>

                        <p class="offer-box-desc">
                            15% off for 3 people and 20% off for 4 or more.
                            Applied automatically when booking as a group.
                        </p>
                    </div>
                </div>

                <!-- Automatic membership discount -->
                <div class="offer-box">
                    <div>
                        <div class="offer-box-top">
                            <span class="offer-box-title">Membership discount</span>
                            <span class="everyone-badge">Members</span>
                        </div>

                        <p class="offer-box-desc">
                            Members receive an additional 5% discount on their
                            ticket price.
                        </p>
                    </div>
                </div>

                <!-- Database offers -->
                <?php foreach ($offers as $item): ?>

                <div class="offer-box">
                    <div>
                        <div class="offer-box-top">
                            <span class="offer-box-title">
                                <?= htmlspecialchars($item->getTitle() ?? '') ?>
                            </span>

                            <span class="everyone-badge">
                                <?= $item->isEveryone() ? 'Everyone' : 'Requirements apply' ?>
                            </span>
                        </div>

                        <p class="offer-box-desc">
                            <?= htmlspecialchars($item->getDescription() ?? '') ?>
                        </p>

                        <p class="offer-box-desc">
                            <strong>
                                <?= htmlspecialchars($item->getDiscountLabel()) ?>
                            </strong>
                        </p>
                    </div>
                </div>

                <?php endforeach; ?>

            </div>

            <p class="bottom-info-note">
                Group discounts and membership discounts are applied automatically.
                Other promotional offers may have specific requirements and
                cannot necessarily be combined. Your total is always shown before you pay.
            </p>

        </div>

    </div>

    <script src="../assets/js/offersCalculator.js"></script>

</body>

</html>
<div class="benefits-comparison-section-container">
    <!-- Header -->
    <div class="benefits-header">
        <h1 class="benefits-main-title title-serif">Get the full benefits. It's free.</h1>
        <p class="benefits-subtitle">A profile takes a minute, and you don't need one to join a friend's plan.</p>
    </div>

    <!-- Content Grid -->
    <div class="benefits-grid">
        <!-- Left Table -->
        <div class="comparison-table">
            <div class="comparison-row header-row">
                <div class="comparison-cell"></div>
                <div class="comparison-cell col-center">Without</div>
                <div class="comparison-cell col-center">Account</div>
                <div class="comparison-cell col-center">Membership</div>
            </div>

            <div class="comparison-row">
                <div class="comparison-cell">Group discount</div>
                <div class="comparison-cell col-center"><span class="check-icon">✓</span></div>
                <div class="comparison-cell col-center"><span class="check-icon">✓</span></div>
                <div class="comparison-cell col-center"><span class="check-icon">✓</span></div>
            </div>

            <div class="comparison-row">
                <div class="comparison-cell">Split payment</div>
                <div class="comparison-cell col-center"><span class="check-icon">✓</span></div>
                <div class="comparison-cell col-center"><span class="check-icon">✓</span></div>
                <div class="comparison-cell col-center"><span class="check-icon">✓</span></div>
            </div>

            <div class="comparison-row">
                <div class="comparison-cell">Peronal offers</div>
                <div class="comparison-cell col-center"><span class="dash-icon">—</span></div>
                <div class="comparison-cell col-center"><span class="check-icon">✓</span></div>
                <div class="comparison-cell col-center"><span class="check-icon">✓</span></div>
            </div>

            <div class="comparison-row">
                <div class="comparison-cell">Tickets and receipts in one place</div>
                <div class="comparison-cell col-center"><span class="dash-icon">—</span></div>
                <div class="comparison-cell col-center"><span class="check-icon">✓</span></div>
                <div class="comparison-cell col-center"><span class="check-icon">✓</span></div>
            </div>

            <div class="comparison-row">
                <div class="comparison-cell">Member pricing benifits</div>
                <div class="comparison-cell col-center"><span class="dash-icon">—</span></div>
                <div class="comparison-cell col-center"><span class="dash-icon">—</span></div>
                <div class="comparison-cell col-center"><span class="check-icon">✓</span></div>
            </div>

            <div class="comparison-row">
                <div class="comparison-cell">Points on every booking</div>
                <div class="comparison-cell col-center"><span class="dash-icon">—</span></div>
                <div class="comparison-cell col-center"><span class="dash-icon">—</span></div>
                <div class="comparison-cell col-center"><span class="check-icon">✓</span></div>
            </div>

            <div class="comparison-row">
                <div class="comparison-cell">Early access and info about events</div>
                <div class="comparison-cell col-center"><span class="dash-icon">—</span></div>
                <div class="comparison-cell col-center"><span class="dash-icon">—</span></div>
                <div class="comparison-cell col-center"><span class="check-icon">✓</span></div>
            </div>
        </div>

        <!-- Right Promo Card -->
        <div class="membership-promo-card">
            <span class="promo-eyebrow">Memberships</span>
            <h2 class="promo-title title-serif">Become a member and start saving</h2>
            <p class="promo-desc">Name, email and a password. That's all that's needed and you'll be able to save on
                every purchase, save up points for offers and take advantage of much more</p>

            <div class="promo-actions">
                <button class="create-account-btn">Create account</button>
                <button class="become-member-btn">Become a member</button>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
</body>

</html>