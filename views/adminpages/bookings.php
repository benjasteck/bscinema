<?php

require_once __DIR__ . '/../../app/bootstrap.php';

$bookingsData = $adminBookingsController->index();

extract($bookingsData);

?>
<!doctype html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Booking overview - BSCinema Admin</title>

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
            <h2>Booking overview</h2>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Film</th>
                        <th>Hall</th>
                        <th>Date</th>
                        <th>Total seats</th>
                        <th>Confirmed</th>
                        <th>Held</th>
                        <th>Available</th>
                        <th>Revenue</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($showings)): ?>
                        <tr>
                            <td colspan="8">No showings found.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($showings as $showing): ?>
                        <tr>
                            <td><?= htmlspecialchars($showing->getFilmTitle() ?? $showing->getFilmId()) ?></td>
                            <td><?= htmlspecialchars($showing->getHallName()) ?></td>
                            <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($showing->getStartsAt()))) ?></td>
                            <td><?= $showing->getTotalSeats() ?></td>
                            <td><?= $showing->getConfirmedSeats() ?></td>
                            <td><?= $showing->getHeldSeats() ?></td>
                            <td><?= $showing->getFreeSeats() ?></td>
                            <td><?= htmlspecialchars(number_format(((float) $showing->getRevenue()) / 100, 2, ',', '.') . ' kr.') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</body>

</html>