<?php

require_once __DIR__ . '/../app/bootstrap.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid request method.'
    ]);
    exit;
}

// Verify the request came from our payment page.
$csrfToken = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !is_string($csrfToken) ||
    !hash_equals($_SESSION['csrf_token'], $csrfToken)
) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid request. Please refresh the page.'
    ]);
    exit;
}

$participantId = filter_input(INPUT_POST, 'participant', FILTER_VALIDATE_INT);

if (!$participantId || $participantId < 1) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid participant.'
    ]);
    exit;
}

try {
    $result = $paymentController->createPaymentIntent($participantId);

    if (!$result['success']) {
        http_response_code(400);
    }

    echo json_encode($result);
} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Could not initialise the payment.'
    ]);
}
