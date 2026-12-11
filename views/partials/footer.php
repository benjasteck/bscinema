<footer>
    <div class="footerContent">
        <div class="footerContentLeft">
            <div class="footerContentBottom">
                <div class="footerContentBottomContainer">
                    <h2 class="titelFooter">Contact</h2>

                    <?php if ($contactInfo): ?>

                        <div class="footerText">
                            <img src="/cinema/assets/media/Arrowicon.svg" alt="">
                            <p>
                                <a href="mailto:<?= htmlspecialchars($contactInfo->getEmail()) ?>">
                                    <?= htmlspecialchars($contactInfo->getEmail()) ?>
                                </a>
                            </p>
                        </div>

                        <div class="footerText">
                            <img src="/cinema/assets/media/Arrowicon.svg" alt="">
                            <p>
                                <a href="tel:<?= htmlspecialchars($contactInfo->getPhone()) ?>">
                                    <?= htmlspecialchars($contactInfo->getPhone()) ?>
                                </a>
                            </p>
                        </div>

                        <div class="footerText">
                            <img src="/cinema/assets/media/Arrowicon.svg" alt="">
                            <p><?= htmlspecialchars($contactInfo->getAddress()) ?></p>
                        </div>

                    <?php endif; ?>
                </div>
                <div class="footerContentBottomContainer">
                    <h2 class="titelFooter">Hours</h2>

                    <?php foreach ($openingHours as $hours): ?>
                        <div class="footerText">
                            <img src="/cinema/assets/media/Arrowicon.svg" alt="">
                            <p>
                                <?= htmlspecialchars($hours->getDays() ?? '') ?>

                                <?php if ($hours->getIsClosed()): ?>
                                    - Closed
                                <?php else: ?>
                                    kl.
                                    <?= $hours->getOpens() ? date('H:i', strtotime($hours->getOpens())) : '' ?>
                                    -
                                    <?= $hours->getCloses() ? date('H:i', strtotime($hours->getCloses())) : '' ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="footerContentBottomContainer">
                    <h2 class="titelFooter">Navigation</h2>
                    <div class="grid">
                        <a href="/cinema/index.php#showings">Films</a>
                        <a href="/cinema/views/events.php">Events</a>
                        <a href="/cinema/views/adventures.php">Adventures</a>
                        <a href="/cinema/views/offers.php">Offers</a>
                        <a href="/cinema/views/about.php">About us</a>
                        <a href="/cinema/views/contact.php">Contact</a>
                    </div>
                </div>
                <div class="footerContentBottomContainer">
                    <h2 class="titelFooter">Social</h2>
                    <div class="footerText">
                        <a href=""><img src="/cinema/assets/media/instIcon.svg" alt="" class="footerSocial"></a>
                        <a href=""><img src="/cinema/assets/media/faceIcon.svg" alt="" class="footerSocial"></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="footerContentRight">
            <a href="#header"><img src="/cinema/assets/media/logobig.png" alt=""></a>

        </div>
    </div>

</footer>