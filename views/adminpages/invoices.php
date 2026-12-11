<?php

require_once __DIR__ . '/../../app/bootstrap.php';

$invoiceData = $adminInvoiceController->index();

extract($invoiceData);

$currentPage = 'films';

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
        <div class="invoiceColumn">
            <section class="admin-section">
                <h2>Invoice creator</h2>


                <?php if ($message): ?>
                    <p class="error-message">
                        <?= htmlspecialchars($message) ?>
                    </p>
                <?php endif; ?>

                <!-- Select plan -->
                <form method="GET" action="invoices.php">
                    <div class="form-group">
                        <label for="plan_id">Select plan</label>

                        <select name="plan_id" id="plan_id" required>
                            <option value="">Choose a plan</option>

                            <?php foreach ($plans as $plan): ?>
                                <option value="<?= (int) $plan->getPlanId() ?>"
                                    <?= (int) $selectedPlanId === (int) $plan->getPlanId() ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($plan->getDisplayTitle()) ?>
                                    -
                                    <?= htmlspecialchars($plan->getStatus()) ?>
                                    (<?= (int) $plan->getSeatCount() ?> participants)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="invoiceButton">Select plan</button>
                </form>

                <!-- Select participant -->
                <?php if ($selectedPlanId && !empty($participants)): ?>

                    <form method="POST" action="invoices.php">
                        <input type="hidden" name="plan_id" value="<?= (int) $selectedPlanId ?>">

                        <div class="form-group">
                            <label for="participant_id">Select participant</label>

                            <select name="participant_id" id="participant_id" required>
                                <option value="">Choose a participant</option>

                                <?php foreach ($participants as $participant): ?>
                                    <option value="<?= (int) $participant->getParticipantId() ?>">
                                        <?= htmlspecialchars($participant->getFirstName()) ?>
                                        (ID: <?= (int) $participant->getParticipantId() ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <button type="submit" class="invoiceButton">
                            Create invoice
                        </button>
                    </form>

                <?php elseif ($selectedPlanId): ?>

                    <p>No participants found for this plan.</p>

                <?php endif; ?>

            </section>

            <?php if ($selectedInvoice): ?>

                <section class="invoice-preview">

                    <div class="invoice-header">
                        <div>
                            <h2>Invoice</h2>
                            <p><?= htmlspecialchars($selectedInvoice->getInvoiceNumber()) ?></p>
                        </div>

                        <span>Generated</span>
                    </div>

                    <div class="invoice-details">
                        <div>
                            <h3>Participant</h3>
                            <p><?= htmlspecialchars($selectedInvoice->getFirstName()) ?></p>
                            <p><?= htmlspecialchars((is_object($selectedInvoice) ? ($selectedInvoice->getInvoiceNumber() ?? '') : ($selectedInvoice->getEmail() ?? ''))) ?>
                            </p>
                        </div>

                        <div>
                            <h3>Invoice number</h3>
                            <p><?= htmlspecialchars($selectedInvoice->getInvoiceNumber()) ?></p>
                        </div>
                    </div>

                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th>Quantity</th>
                                <th>Unit price</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($invoiceLines as $line): ?>
                                <tr>
                                    <td><?= htmlspecialchars($line->getDescription()) ?></td>
                                    <td><?= (int) $line->getQuantity() ?></td>
                                    <td>
                                        <?= number_format($line->getUnitPrice(), 2, ',', '.') ?> kr.
                                    </td>
                                    <td>
                                        <?= number_format(
                                            $line->getUnitPrice() * $line->getQuantity(),
                                            2,
                                            ',',
                                            '.'
                                        ) ?> kr.
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="invoice-total">
                        <strong>Total</strong>
                        <strong>
                            <?= number_format($selectedInvoice->getTotal(), 2, ',', '.') ?> kr.
                        </strong>
                    </div>

                </section>

            <?php elseif (!empty($invoiceId)): ?>
                <p>Invoice not found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>