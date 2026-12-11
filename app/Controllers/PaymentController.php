<?php

class PaymentController
{
    private $planRepository;
    private $seatRepository;
    private $invoiceService;
    private $invoiceRepository;
    private $paymentService;
    private $stripePaymentClient;

    public function __construct(
        $planRepository,
        $seatRepository,
        $invoiceService,
        $invoiceRepository,
        $paymentService,
        $stripePaymentClient
    ) {
        $this->planRepository = $planRepository;
        $this->seatRepository = $seatRepository;
        $this->invoiceService = $invoiceService;
        $this->invoiceRepository = $invoiceRepository;
        $this->paymentService = $paymentService;
        $this->stripePaymentClient = $stripePaymentClient;
    }

    public function index($participantId)
    {
        $error = null;
        $plan = false;
        $invoice = false;
        $invoiceLines = [];
        $seats = [];

        if (!$participantId || $participantId < 1) {
            $error = "Invalid participant.";
        } else {

            $plan = $this->planRepository->getPlanDetailsByParticipant($participantId);

            if (!$plan) {
                $error = "Could not find the participant or their plan.";
            } else {

                $planId = (int) $plan->getPlanId();

                $invoice = $this->invoiceService->createParticipantInvoice(
                    $planId,
                    $participantId
                );

                if (!$invoice) {
                    $error = "Could not generate your invoice.";
                } else {

                    $invoiceLines = $this->invoiceRepository->getInvoiceLines(
                        $invoice->getInvoiceId()
                    );

                    $seats = $this->seatRepository->getPlanSeats($planId);
                }
            }
        }

        $showingDate = '';

        if ($plan && $plan->getStartsAt()) {
            $showingDate = date(
                'D d M · H:i',
                strtotime($plan->getStartsAt())
            );
        }

        $seatDescription = '';

        if (!empty($seats)) {

            $rows = [];

            foreach ($seats as $seat) {
                $rowNum = $seat->getRowNum();
                $rows[$rowNum][] = (int) $seat->getSeatNumber();
            }

            $seatParts = [];

            foreach ($rows as $row => $numbers) {
                sort($numbers);

                if (
                    count($numbers) > 1 &&
                    $numbers === range(min($numbers), max($numbers))
                ) {
                    $seatNumbers = min($numbers) . '–' . max($numbers);
                } else {
                    $seatNumbers = implode(', ', $numbers);
                }

                $seatParts[] = "Row " . $row . " · Seats " . $seatNumbers;
            }

            $seatDescription = implode(' | ', $seatParts);
        }

        $savings = 0.0;

        foreach ($invoiceLines as $line) {
            $unitPrice = (float) $line->getUnitPrice();
            $quantity = (int) ($line->getQuantity() ?? 1);
            if ($unitPrice < 0) {
                $savings += abs($unitPrice * $quantity);
            }
        }

        return [
            'error' => $error,
            'plan' => $plan,
            'invoice' => $invoice,
            'invoiceLines' => $invoiceLines,
            'showingDate' => $showingDate,
            'seatDescription' => $seatDescription,
            'savings' => $savings
        ];
    }

    public function createPaymentIntent($participantId)
    {
        $participantId = filter_var($participantId, FILTER_VALIDATE_INT);

        if (!$participantId || $participantId < 1) {
            return [
                'success' => false,
                'error' => 'Invalid participant.'
            ];
        }

        // Find the plan belonging to the participant being paid for.
        $plan = $this->planRepository->getPlanDetailsByParticipant(
            $participantId
        );

        if (!$plan) {
            return [
                'success' => false,
                'error' => 'Could not find the participant or their plan.'
            ];
        }

        $planId = (int) $plan->getPlanId();

        // Get the payer from the session, not from browser input.
        $payerId = (int) ($_SESSION['participant_ids'][$planId] ?? 0);

        if ($payerId < 1) {
            return [
                'success' => false,
                'error' => 'Your participation in this group could not be verified.'
            ];
        }

        $invoice = $this->invoiceService->createParticipantInvoice(
            $planId,
            $participantId
        );

        if (!$invoice) {
            return [
                'success' => false,
                'error' => 'Could not generate the invoice.'
            ];
        }

        // Create a pending payment using the amount stored in the invoice.
        $paymentData = $this->paymentService->createPendingPayment(
            $invoice->getInvoiceId(),
            $payerId,
            $participantId,
            'card'
        );

        if (!$paymentData) {
            return [
                'success' => false,
                'error' => 'Could not create the payment.'
            ];
        }

        try {
            $paymentIntentId = $paymentData['stripePaymentIntentId'];

            // Reuse an existing Stripe PaymentIntent if available.
            if ($paymentIntentId) {
                $intent = $this->stripePaymentClient->retrievePaymentIntent(
                    $paymentIntentId
                );

                // A succeeded PaymentIntent should not be used for another payment.
                if ($intent['status'] === 'succeeded') {
                    return [
                        'success' => false,
                        'error' => 'This payment has already been completed. Please refresh the page.'
                    ];
                }

                // A cancelled PaymentIntent cannot be reused.
                if ($intent['status'] === 'canceled') {
                    $this->paymentService->markPaymentFailedById(
                        $paymentData['paymentId']
                    );

                    $paymentData = $this->paymentService->createPendingPayment(
                        $invoice->getInvoiceId(),
                        $payerId,
                        $participantId,
                        'card'
                    );

                    if (!$paymentData) {
                        throw new Exception('Could not create a replacement payment.');
                    }

                    $paymentIntentId = null;
                }
            }

            // Only create a new Stripe PaymentIntent if there isn't a reusable one.
            if (!$paymentIntentId) {
                $intent = $this->stripePaymentClient->createPaymentIntent(
                    $paymentData['amountOre'],
                    'BSCinema ticket payment',
                    [
                        'payment_id' => $paymentData['paymentId'],
                        'invoice_id' => $invoice->getInvoiceId(),
                        'participant_id' => $participantId
                    ]
                );

                $saved = $this->paymentService->saveStripePaymentIntentId(
                    $paymentData['paymentId'],
                    $intent['id']
                );

                if (!$saved) {
                    throw new Exception('Could not save Stripe PaymentIntent.');
                }
            }

            return [
                'success' => true,
                'clientSecret' => $intent['client_secret']
            ];
        } catch (Throwable $e) {

            $this->paymentService->markPaymentFailedById(
                $paymentData['paymentId']
            );

            error_log($e->getMessage());

            return [
                'success' => false,
                'error' => 'Could not initialise the payment.'
            ];
        }
    }
}
