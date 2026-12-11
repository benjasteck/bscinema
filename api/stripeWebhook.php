<?php

require_once __DIR__ . '/../app/bootstrap.php';

header('Content-Type: application/json');

// Stripe sends webhook events using POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Invalid request method.']);
    exit;
}

// Get the raw request body and Stripe signature.
$payload = file_get_contents('php://input');
$signatureHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

if (!$payload || !$signatureHeader) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing webhook data.']);
    exit;
}

// Verify the Stripe webhook signature.
$signatureParts = [];

foreach (explode(',', $signatureHeader) as $part) {
    $parts = explode('=', trim($part), 2);

    if (count($parts) === 2) {
        $signatureParts[$parts[0]][] = $parts[1];
    }
}

$timestamp = $signatureParts['t'][0] ?? null;
$signatures = $signatureParts['v1'] ?? [];

if (
    !$timestamp ||
    !ctype_digit($timestamp) ||
    abs(time() - (int) $timestamp) > 300
) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid webhook timestamp.']);
    exit;
}

$signedPayload = $timestamp . '.' . $payload;

$expectedSignature = hash_hmac(
    'sha256',
    $signedPayload,
    $stripeWebhookSecret
);

$signatureValid = false;

foreach ($signatures as $signature) {
    if (hash_equals($expectedSignature, $signature)) {
        $signatureValid = true;
        break;
    }
}

if (!$signatureValid) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid webhook signature.']);
    exit;
}

// Decode the verified Stripe event.
$event = json_decode($payload, true);

if (!$event || empty($event['type'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid event data.']);
    exit;
}

try {

    $paymentIntentId = $event['data']['object']['id'] ?? null;

    switch ($event['type']) {

        case 'payment_intent.succeeded':

            if (!$paymentIntentId) {
                throw new RuntimeException('Missing PaymentIntent ID.');
            }

            $updated = $paymentService->markStripePaymentPaid(
                $paymentIntentId
            );

            if (!$updated) {
                $status = $paymentService->getStripePaymentStatus(
                    $paymentIntentId
                );

                // Already paid means Stripe delivered this event again.
                if ($status !== 'paid') {
                    throw new RuntimeException(
                        'Could not mark payment as paid. Current status: ' .
                            ($status ?? 'not found')
                    );
                }
            }

            break;


        case 'payment_intent.payment_failed':

            if (!$paymentIntentId) {
                throw new RuntimeException('Missing PaymentIntent ID.');
            }

            $updated = $paymentService->markStripePaymentFailed(
                $paymentIntentId
            );

            if (!$updated) {
                $status = $paymentService->getStripePaymentStatus(
                    $paymentIntentId
                );

                // Already failed or paid: nothing more to do.
                // Never downgrade a successful payment.
                if (!in_array($status, ['failed', 'paid'], true)) {
                    throw new RuntimeException(
                        'Could not mark payment as failed. Current status: ' .
                            ($status ?? 'not found')
                    );
                }
            }

            break;

        default:
            // Ignore events we do not handle.
            break;
    }

    http_response_code(200);

    echo json_encode([
        'success' => true
    ]);
} catch (Throwable $e) {

    error_log('Stripe webhook error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Webhook processing failed.'
    ]);
}
