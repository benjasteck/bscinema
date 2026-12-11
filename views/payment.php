<?php

require_once __DIR__ . '/../app/bootstrap.php';

$participantId = filter_input(INPUT_GET, 'participant', FILTER_VALIDATE_INT);

$paymentData = $paymentController->index($participantId);

extract($paymentData);

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
$csrfToken = $_SESSION['csrf_token'];
// Format currency.
function formatPaymentPrice($price)
{
    return number_format((float) $price, 2, ',', '.') . " kr.";
}

?>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Payment - BSCinema</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/stylePayment.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap"
        rel="stylesheet">
    <script src="https://js.stripe.com/v3/"></script>
</head>

<body>

    <div class="contentContainer">
        <?php require __DIR__ . '/../views/partials/nav.php'; ?>
    </div>

    <?php if ($error): ?>

        <div class="pay-ticket-section-container">
            <div class="pay-left">
                <h1 class="pay-main-title title-serif">Payment unavailable</h1>
                <p class="pay-subtitle">
                    <?= htmlspecialchars($error) ?>
                </p>
            </div>
        </div>

    <?php else: ?>

        <div class="pay-ticket-section-container">

            <!-- Left Column: Payment Form -->
            <div class="pay-left">

                <div>
                    <h1 class="pay-main-title title-serif">Pay for your ticket</h1>

                    <p class="pay-subtitle">
                        <?= htmlspecialchars($plan->getDisplayTitle()) ?>
                        · <?= htmlspecialchars($showingDate) ?>
                    </p>
                </div>

                <div class="form-group">
                    <label class="form-label">How do you want to pay?</label>
                </div>

                <div class="form-group">
                    <label class="form-label">Card details</label>

                    <div id="payment-element"></div>

                    <span id="payment-message" class="helper-text" role="alert"></span>
                </div>

                <input type="hidden" id="csrf-token" value="<?= htmlspecialchars($csrfToken) ?>">

                <input type="hidden" id="participant-id" value="<?= (int) $participantId ?>">

                <button id="pay-button" class="pay-submit-btn" type="button" disabled>
                    Loading payment...
                </button>

            </div>


            <!-- Right Column: Invoice -->
            <div class="ticket-summary-card">

                <div class="ticket-summary-header">

                    <img src="/cinema/<?= htmlspecialchars($plan->getPoster() ?? '') ?>"
                        alt="<?= htmlspecialchars($plan->getDisplayTitle()) ?> Poster" class="ticket-movie-poster">

                    <div class="ticket-summary-info">

                        <h2 class="ticket-summary-title title-serif">
                            <?= htmlspecialchars($plan->getDisplayTitle()) ?>
                        </h2>

                        <span class="ticket-summary-meta">
                            <?= htmlspecialchars($showingDate) ?>
                        </span>

                        <span class="ticket-summary-venue">
                            <?= htmlspecialchars($plan->getHallName()) ?>
                            · <?= htmlspecialchars($seatDescription) ?>
                        </span>

                    </div>

                </div>


                <div class="price-breakdown-list">

                    <span class="ticket-for-label">
                        Invoice <?= htmlspecialchars($invoice->getInvoiceNumber()) ?>
                    </span>

                    <?php foreach ($invoiceLines as $line): ?>

                        <div class="price-row <?= (float) $line->getUnitPrice() < 0 ? 'discount' : '' ?>">

                            <span>
                                <?= htmlspecialchars($line->getDescription()) ?>

                                <?php if ((int) $line->getQuantity() > 1): ?>
                                    × <?= (int) $line->getQuantity() ?>
                                <?php endif; ?>
                            </span>

                            <span>
                                <?= formatPaymentPrice(
                                    $line->getUnitPrice() * $line->getQuantity()
                                ) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>


                <div class="total-row-wrapper">

                    <div class="total-display">
                        Total:
                        <span>
                            <?= formatPaymentPrice($invoice->getTotal()) ?>
                        </span>
                    </div>

                    <?php if ($savings > 0): ?>
                        <div class="savings-badge">
                            You save <?= formatPaymentPrice($savings) ?>
                        </div>
                    <?php endif; ?>

                </div>


                <span class="pay-deadline">
                    Pay before
                    <?= date('D H:i', strtotime($plan->getDeadline())) ?>
                </span>

            </div>

        </div>

        <script>
            const stripe = Stripe(<?php echo json_encode($stripePublishableKey); ?>);

            const paymentButton = document.getElementById('pay-button');
            const paymentMessage = document.getElementById('payment-message');
            const paymentElementContainer = document.getElementById('payment-element');

            const participantId = document.getElementById('participant-id').value;
            const csrfToken = document.getElementById('csrf-token').value;

            let elements = null;
            let isSubmitting = false;

            async function initialisePayment() {
                paymentMessage.textContent = 'Preparing payment...';
                paymentButton.disabled = true;

                try {
                    const formData = new FormData();

                    formData.append('participant', participantId);
                    formData.append('csrf_token', csrfToken);

                    const response = await fetch('/cinema/api/createPaymentIntent.php', {
                        method: 'POST',
                        body: formData
                    });

                    const responseText = await response.text();

                    console.log('HTTP status:', response.status);
                    console.log('Server response:', responseText);

                    const result = JSON.parse(responseText);

                    if (!response.ok || !result.success) {
                        throw new Error(result.error || 'Could not initialise payment.');
                    }

                    const appearance = {
                        theme: 'flat',

                        variables: {
                            colorPrimary: '#7A1F35',
                            colorBackground: '#e6d3b3',
                            colorText: '#2A0A14',
                            colorDanger: '#B42318',
                            fontFamily: 'Figtree, sans-serif',
                            fontSizeBase: '15px',
                            borderRadius: '8px',
                            spacingUnit: '5px'
                        },

                        rules: {
                            '.Input': {
                                border: '1px solid #D8C8B9',
                                boxShadow: 'none'
                            },

                            '.Input:focus': {
                                border: '1px solid #7A1F35',
                                boxShadow: '0 0 0 1px #2A0A14'
                            },

                            '.Label': {
                                color: '#2A0A14',
                                fontWeight: '600'
                            },

                            '.Tab': {
                                backgroundColor: '#e6d3b3',
                                border: '1px solid #D8C8B9'
                            },

                            '.Tab--selected': {
                                backgroundColor: '#7A1F35',

                            },

                            '.p-Tabicon--selected': {
                                color: '#2A0A14'
                            }

                        }
                    };

                    elements = stripe.elements({
                        clientSecret: result.clientSecret,
                        appearance: appearance
                    });

                    const paymentElement = elements.create('payment');

                    paymentElement.mount('#payment-element');

                    paymentMessage.textContent = '';
                    paymentButton.disabled = false;
                    paymentButton.textContent = 'Pay now';

                } catch (error) {
                    paymentMessage.textContent = error.message;
                    paymentButton.textContent = 'Try again';

                    paymentButton.disabled = false;
                }
            }

            paymentButton.addEventListener('click', async function() {

                if (!elements || isSubmitting) {
                    if (!elements) {
                        initialisePayment();
                    }

                    return;
                }

                isSubmitting = true;
                paymentButton.disabled = true;
                paymentButton.textContent = 'Processing...';

                paymentMessage.textContent = '';

                try {
                    const {
                        error: submitError
                    } = await elements.submit();

                    if (submitError) {
                        throw submitError;
                    }

                    const {
                        error,
                        paymentIntent
                    } = await stripe.confirmPayment({
                        elements,
                        confirmParams: {
                            return_url: window.location.href
                        },
                        redirect: 'if_required'
                    });

                    if (error) {
                        throw error;
                    }

                    if (paymentIntent && paymentIntent.status === 'succeeded') {
                        paymentMessage.textContent = 'Payment successful!';
                        paymentButton.textContent = 'Paid';
                    } else {
                        paymentMessage.textContent = 'Payment is being processed.';
                        paymentButton.textContent = 'Payment processing';
                    }

                } catch (error) {
                    paymentMessage.textContent = error.message;
                    paymentButton.disabled = false;
                    paymentButton.textContent = 'Try again';

                } finally {
                    isSubmitting = false;
                }
            });

            initialisePayment();
        </script>
    <?php endif; ?>
    <?php require __DIR__ . '/../views/partials/footer.php'; ?>
</body>

</html>