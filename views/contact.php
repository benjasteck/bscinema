<?php
require_once __DIR__ . '/../app/bootstrap.php';
?>
<!doctype html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">


    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/styleContact.css">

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
    <section id="kontakt">
        <div class="kontaktLeft">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2767.744557707291!2d8.48752473341084!3d55.47782643408148!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x464b21468235a413%3A0x69e37bcc459cc56!2sStoregade%20%26%201%2C%206705%20Esbjerg!5e0!3m2!1sen!2sdk!4v1794438362418!5m2!1sen!2sdk"
                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>
        <div class="kontaktRight">
            <div class="kontaktRightTop">
                <h2>BSCinema</h2>
                <p><?= htmlspecialchars($contactInfo->getAddress()) ?></p>
                <p>Tlf: <?= htmlspecialchars($contactInfo->getPhone()) ?></p>
                <p>Email: <?= htmlspecialchars($contactInfo->getEmail()) ?></p>
            </div>
            <div class="kontaktRightBottom">
                <h2>Opening Hours</h2>

                <div class="kontaktBottom">
                    <?php foreach ($openingHours as $hours): ?>
                        <div class="kontaktBottomContainer">
                            <p class="kontaktBottomTitel">
                                <?= htmlspecialchars($hours->getDays()) ?>
                            </p>

                            <p class="kontaktBottomTekst">
                                <?php if ($hours->getIsClosed()): ?>
                                    Closed
                                <?php else: ?>
                                    <?= date('H:i', strtotime($hours->getOpens())) ?>
                                    -
                                    <?= date('H:i', strtotime($hours->getCloses())) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        </div>
    </section>
    <section id="booking">
        <div class="bookingContent">
            <div class="bookingLeft">
                <h2 class="bookingTitle">Send on an email! we'll respod as soon as possible</h2>
                <h3 class="bookingSubTitle">Fill out the form or call us on +45 75 13 45 10</h3>
                <div class="bookingLine"></div>
                <div class="bookingText">
                    <div class="bookingText1">
                        <div class="bookingTextLeft">
                            <h1>1</h1>
                        </div>
                        <div class="bookingTextRight">
                            <h4>Have a question about a movie, booking or upcoming event? We'd love to hear from you!
                                Use our contact form and tell us what you need help with.</h4>
                        </div>
                    </div>
                    <div class="bookingText2">
                        <div class="bookingTextLeft">
                            <h1>2</h1>
                        </div>
                        <div class="bookingTextRight">
                            <h4>Once we receive your message, our team will get back to you as soon as possible. Whether
                                it's a question about tickets, our halls or arranging a private screening, we'll help
                                you find the right answer.</h4>
                        </div>
                    </div>
                    <div class="bookingText3">
                        <div class="bookingTextLeft">
                            <h1>3</h1>
                        </div>
                        <div class="bookingTextRight">
                            <h4>We'll make sure you have the information you need before your visit. If you're planning
                                something special or simply coming to enjoy a movie, we're looking forward to welcoming
                                you.

                                We aim to respond to all enquiries within 24 hours (excluding weekends and public
                                holidays).
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bookingRight">
                <form class="formularContainer" action="/cinema/index.php" method="POST">
                    <input type="hidden" name="send_contact" value="1">
                    <div class="inputContainer">
                        <label for="nameFirst">First name</label>
                        <input type="text" id="nameFirst" name="nameFirst" class="nameInput"
                            placeholder="Enter your first name" required>
                    </div>

                    <div class="inputContainer">
                        <label for="nameLast">Last name</label>
                        <input type="text" id="nameLast" name="nameLast" class="nameInput"
                            placeholder="Enter your last name" required>
                    </div>

                    <div class="inputContainer">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="nameInput" placeholder="Enter your email"
                            required>
                    </div>

                    <div class="inputContainer">
                        <label for="phone">Phone (optional)</label>
                        <input type="tel" id="phone" name="phone" class="nameInput"
                            placeholder="Enter your phone number">
                    </div>

                    <div class="inputContainer" id="inputStor">
                        <label for="message">How can we help?</label>
                        <textarea id="message" name="message" class="bigInput"
                            placeholder="Tell us what you would like to know or how we can help." required></textarea>
                    </div>

                    <div class="inputBtn">
                        <button type="submit">Send message</button>
                    </div>

                </form>
            </div>
        </div>
    </section>
    <?php require __DIR__ . '/../views/partials/footer.php'; ?>
</body>

</html>