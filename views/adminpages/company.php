<?php


require_once __DIR__ . '/../../app/bootstrap.php';

$companyData = $adminCompanyController->index();

extract($companyData);

?>
<!doctype html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Company info - BSCinema Admin</title>

    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/styleAdmin.css">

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
        <?php require __DIR__ . '/../partials/nav.php'; ?>
    </div>
    <div class="adminContent">
        <?php require __DIR__ . '/../partials/admin-sidebar.php'; ?>
        <section class="admin-section">
            <h2>Company description</h2>

            <?php if ($messages['company']): ?>
                <p class="admin-<?= $messages['company']['type'] ?>">
                    <?= htmlspecialchars($messages['company']['text']) ?>
                </p>
            <?php endif; ?>

            <?php if ($company): ?>
                <form method="POST" class="admin-form">
                    <label for="heading">Heading</label>
                    <input type="text" id="heading" name="heading" maxlength="150" required
                        value="<?= htmlspecialchars($company->getHeading()) ?>">

                    <label for="body_text">Description</label>
                    <textarea id="body_text" name="body_text" rows="7"
                        required><?= htmlspecialchars($company->getBodyText()) ?></textarea>

                    <button type="submit" name="save_company">
                        Save description
                    </button>
                </form>
            <?php else: ?>
                <p>No company information has been added yet.</p>
            <?php endif; ?>
        </section>

        <!-- Opening hours -->
        <section class="admin-section">
            <h2>Opening hours</h2>

            <?php if ($messages['hours']): ?>
                <p class="admin-<?= $messages['hours']['type'] ?>">
                    <?= htmlspecialchars($messages['hours']['text']) ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($hours)): ?>
                <form method="POST" class="admin-form">
                    <div class="opening-hours-admin">
                        <?php foreach ($hours as $hour): ?>
                            <div class="opening-hours-row">
                                <div class="opening-hours-day">
                                    <strong><?= htmlspecialchars($hour->getDays() ?? '') ?></strong>
                                </div>

                                <div class="opening-hours-times">
                                    <input type="time" name="hours[<?= (int) $hour->getOpeningHoursId() ?>][opens]"
                                        value="<?= htmlspecialchars($hour->getOpens() ?? '') ?>"
                                        <?= $hour->getIsClosed() ? 'disabled' : '' ?>>

                                    <span>to</span>

                                    <input type="time" name="hours[<?= (int) $hour->getOpeningHoursId() ?>][closes]"
                                        value="<?= htmlspecialchars($hour->getCloses() ?? '') ?>"
                                        <?= $hour->getIsClosed() ? 'disabled' : '' ?>>
                                </div>

                                <label class="opening-hours-closed">
                                    <input type="checkbox" name="hours[<?= (int) $hour->getOpeningHoursId() ?>][is_closed]"
                                        value="1" <?= $hour->getIsClosed() ? 'checked' : '' ?> onchange="
                                const row = this.closest('.opening-hours-row');
                                row.querySelectorAll('.opening-hours-times input').forEach(input => {
                                input.disabled = this.checked;
                                 });
                             ">
                                    Closed
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <button type="submit" name="save_hours">
                        Save opening hours
                    </button>
                </form>
            <?php else: ?>
                <p>No opening hours have been added yet.</p>
            <?php endif; ?>
        </section>

        <!-- Contact information -->
        <section class="admin-section">
            <h2>Contact information</h2>

            <?php if ($messages['contact']): ?>
                <p class="admin-<?= $messages['contact']['type'] ?>">
                    <?= htmlspecialchars($messages['contact']['text']) ?>
                </p>
            <?php endif; ?>

            <?php if ($contact): ?>
                <form method="POST" class="admin-form">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" maxlength="150" required
                        value="<?= htmlspecialchars($contact->getEmail()) ?>">

                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" maxlength="30" required
                        value="<?= htmlspecialchars($contact->getPhone()) ?>">

                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" maxlength="150" required
                        value="<?= htmlspecialchars($contact->getAddress()) ?>">

                    <button type="submit" name="save_contact">
                        Save contact information
                    </button>
                </form>
            <?php else: ?>
                <p>No contact information has been added yet.</p>
            <?php endif; ?>
        </section>
    </div>
</body>

</html>