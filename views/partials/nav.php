<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<?php


$isLoggedIn = isset($_SESSION['user_id']);
?>

<nav>
    <div class="navLeft">
        <div class="logo">
            <a href="/cinema/index.php">
                <img src="/cinema/assets/media/logo.png" alt="BSCinema">
            </a>
        </div>
    </div>

    <div class="navMid">

        <div class="navBtn <?= $currentPage === 'films' ? 'selected' : '' ?>">
            <a href="/cinema/index.php#showings">
                <p>Films</p>
            </a>
        </div>

        <div class="navBtn <?= $currentPage === 'events' ? 'selected' : '' ?>">
            <a href="/cinema/views/events.php">
                <p>Events</p>
            </a>
        </div>

        <div class="navBtn <?= $currentPage === 'offers' ? 'selected' : '' ?>">
            <a href="/cinema/views/offers.php">
                <p>Offers</p>
            </a>
        </div>

        <div class="navBtn <?= $currentPage === 'adventures' ? 'selected' : '' ?>">
            <a href="/cinema/views/adventures.php">
                <p>Adventures</p>
            </a>
        </div>

        <div class="navBtn <?= $currentPage === 'about' ? 'selected' : '' ?>">
            <a href="/cinema/views/about.php">
                <p>About</p>
            </a>
        </div>

    </div>

    <div class="navRight">
        <?php if ($isLoggedIn): ?>
        <a href="<?= $_SESSION['role'] === 'admin'
            ? '/cinema/views/admin.php'
            : '/cinema/views/profile.php' ?>">
            <img src="/cinema/assets/media/profileIcon.svg" alt="Profile">
        </a>
        <?php else: ?>
        <a href="/cinema/views/login.php">
            <img src="/cinema/assets/media/profileIcon.svg" alt="Log in">
        </a>
        <?php endif; ?>
    </div>
</nav>