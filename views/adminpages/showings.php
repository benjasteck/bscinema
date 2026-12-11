<?php

require_once __DIR__ . '/../../app/bootstrap.php';

$showingData = $adminShowingsController->index();

extract($showingData);

?>

<!doctype html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">


    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/styleAdmin.css">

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
        <?php require __DIR__ . '/../partials/nav.php'; ?>
    </div>
    <div class="adminContent">
        <?php require __DIR__ . '/../partials/admin-sidebar.php'; ?>





        <!-- Showing form -->
        <div class="showingContents">

            <section class="admin-section">
                <?php if (!empty($message)): ?>
                    <p
                        class="<?= (is_array($message) ? ($message['type'] ?? '') : '') === 'error' ? 'error-message' : 'success-message' ?>">
                        <?= htmlspecialchars(is_array($message) ? ($message['text'] ?? '') : (string) $message) ?>
                    </p>
                <?php endif; ?>
                <h2>
                    <?= $editingShowingId ? 'Edit showing' : 'Create showing' ?>
                </h2>

                <form method="POST" class="admin-form">

                    <?php if ($editingShowingId): ?>
                        <input type="hidden" name="showing_id" value="<?= (int)$editingShowingId ?>">
                    <?php endif; ?>


                    <div class="form-group">
                        <label for="film_id">Film *</label>

                        <select id="film_id" name="film_id" required>
                            <option value="">Select a film</option>

                            <?php foreach ($films as $film): ?>
                                <option value="<?= (int)$film->getFilmId() ?>" <?= $showingData['film_id'] == $film->getFilmId()
                                                                                    ? 'selected'
                                                                                    : '' ?>>
                                    <?= htmlspecialchars($film->getTitle()) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>


                    <div class="form-group">
                        <label for="hall_id">Hall *</label>

                        <select id="hall_id" name="hall_id" required>
                            <option value="">Select a hall</option>

                            <?php foreach ($halls as $hall): ?>
                                <option value="<?= (int)$hall->getHallId() ?>" <?= $showingData['hall_id'] == $hall->getHallId()
                                                                                    ? 'selected'
                                                                                    : '' ?>>
                                    <?= htmlspecialchars($hall->getName()) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>


                    <div class="form-group">
                        <label for="starts_at">Start time *</label>

                        <input type="datetime-local" id="starts_at" name="starts_at" required
                            value="<?= htmlspecialchars($showingData['starts_at'] ?? '') ?>">
                    </div>


                    <div class="form-group">
                        <label for="ends_at">End time *</label>

                        <input type="datetime-local" id="ends_at" name="ends_at" required
                            value="<?= htmlspecialchars($showingData['ends_at'] ?? '') ?>">
                    </div>


                    <div class="form-group">
                        <label for="base_price">Base price (DKK) *</label>

                        <input type="number" id="base_price" name="base_price" min="0" step="0.01" required
                            value="<?= htmlspecialchars($showingData['base_price'] ?? '') ?>">
                    </div>


                    <button type="submit" name="save_showing">
                        <?= $editingShowingId ? 'Update showing' : 'Create showing' ?>
                    </button>

                    <?php if ($editingShowingId): ?>
                        <a href="/cinema/views/adminpages/showings.php">
                            Cancel editing
                        </a>
                    <?php endif; ?>

                </form>

            </section>


            <!-- Showing overview -->

            <section class="admin-section">

                <h2>Scheduled showings</h2>
                <form method="GET" class="showing-filter">

                    <label>
                        <input type="radio" name="future" value="1" <?= $futureOnly ? 'checked' : '' ?>
                            onchange="this.form.submit()">
                        Future showings only
                    </label>

                    <label>
                        <input type="radio" name="future" value="0" <?= !$futureOnly ? 'checked' : '' ?>
                            onchange="this.form.submit()">
                        All showings
                    </label>

                </form>
                <div class="showing-admin-list">

                    <?php if (!empty($showings)): ?>

                        <?php foreach ($showings as $showing): ?>

                            <div class="showing-admin-item">

                                <div class="showing-admin-info">

                                    <h3>
                                        <?= htmlspecialchars($showing->getFilmTitle()) ?>
                                    </h3>

                                    <p>
                                        Hall: <?= htmlspecialchars($showing->getHallName()) ?>
                                    </p>

                                    <p>
                                        <?= date(
                                            'd-m-Y H:i',
                                            strtotime($showing->getStartsAt())
                                        ) ?>
                                        –
                                        <?= date(
                                            'H:i',
                                            strtotime($showing->getEndsAt())
                                        ) ?>
                                    </p>

                                    <p>
                                        Price:
                                        <?= number_format($showing->getBasePrice(), 2, ',', '.') ?> kr.
                                    </p>

                                    <p>
                                        Booking plans: <?= (int)$showing->getPlanCount() ?>
                                    </p>

                                </div>

                                <div class="showing-admin-actions">

                                    <?php if ((int)$showing->getPlanCount() === 0): ?>
                                        <a href="/cinema/views/adminpages/showings.php?edit=<?= (int)$showing->getShowingId() ?>">
                                            Edit
                                        </a>

                                        <form method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this showing?');">

                                            <input type="hidden" name="showing_id" value="<?= (int)$showing->getShowingId() ?>">

                                            <button type="submit" name="delete_showing">
                                                Delete
                                            </button>

                                        </form>
                                    <?php else: ?>
                                        <span class="showing-booked-label">
                                            Has bookings
                                        </span>
                                    <?php endif; ?>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <p>No showings have been created yet.</p>

                    <?php endif; ?>

                </div>

            </section>

        </div>
    </div>
</body>

</html>