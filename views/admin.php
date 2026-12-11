<?php

require_once __DIR__ . '/../app/bootstrap.php';

$adminData = $adminController->index();

extract($adminData);

?>
<!doctype html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Dashboard - BSCinema Admin</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/styleAdmin.css">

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
    <div class="adminContent">
        <?php require __DIR__ . '/../views/partials/admin-sidebar.php'; ?>
        <div class="adminMainContent">
            <div class="dashboardStats">

                <div class="statCard">
                    <p>Revenue today</p>
                    <h3><?= htmlspecialchars($stats['revenue_today']) ?></h3>
                </div>

                <div class="statCard">

                    <p>New bookings today</p>
                    <h3><?= $stats['bookings_today'] ?></h3>
                </div>

                <div class="statCard">

                    <p>Seats confirmed today</p>
                    <h3><?= $stats['seats_confirmed_today'] ?></h3>
                </div>

                <div class="statCard">
                    <p>Open bookings</p>
                    <h3><?= $stats['open_bookings'] ?></h3>
                </div>

            </div>
        </div>
    </div>
</body>

</html>