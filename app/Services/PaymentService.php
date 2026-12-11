<?php

class PaymentService
{
    private mysqli $connection;
    private $invoiceRepository;
    private $participantRepository;
    private $paymentRepository;

    public function __construct(
        mysqli $connection,
        $invoiceRepository,
        $participantRepository,
        $paymentRepository
    ) {
        $this->connection = $connection;
        $this->invoiceRepository = $invoiceRepository;
        $this->participantRepository = $participantRepository;
        $this->paymentRepository = $paymentRepository;
    }
    public function markStripePaymentPaid(string $paymentIntentId): bool
    {
        return $this->paymentRepository->markPaymentPaid(
            $paymentIntentId
        );
    }

    public function markStripePaymentFailed(string $paymentIntentId): bool
    {
        return $this->paymentRepository->markPaymentFailed(
            $paymentIntentId
        );
    }

    public function markPaymentFailedById(int $paymentId): bool
    {
        return $this->paymentRepository->markPaymentFailedById(
            $paymentId
        );
    }

    public function getStripePaymentStatus(string $paymentIntentId): ?string
    {
        return $this->paymentRepository->getPaymentStatusByStripeIntentId(
            $paymentIntentId
        );
    }

    public function createPendingPayment(
        $invoiceId,
        $payerId,
        $paidForId,
        $method
    ) {
        $payerId = (int) $payerId;
        $paidForId = (int) $paidForId;

        mysqli_begin_transaction($this->connection);

        try {
            // Lock and retrieve the invoice.
            $invoice = $this->invoiceRepository->getInvoiceForUpdate(
                $invoiceId
            );

            if (!$invoice) {
                throw new Exception("Invoice not found.");
            }

            // Verify both participants belong to the plan.
            $validParticipants = $this->participantRepository
                ->getParticipantsInPlan(
                    $invoice->getPlanId(),
                    $payerId,
                    $paidForId
                );

            if (
                count($validParticipants) !== 2 &&
                $payerId !== $paidForId
            ) {
                throw new Exception("Invalid participants for this payment.");
            }

            // Verify invoice ownership.
            if (
                $invoice->getParticipantId() !== null
                && (int) $invoice->getParticipantId() !== $paidForId
            ) {
                throw new Exception(
                    "Invoice does not belong to this participant."
                );
            }

            // Prevent paying an already-paid invoice.
            $existingPayment = $this->paymentRepository->getPaidPayment(
                $invoiceId,
                $paidForId
            );

            if ($existingPayment) {
                throw new Exception("This invoice has already been paid.");
            }

            // Convert DKK to øre.
            $amount = (int) round(
                (float) $invoice->getTotal() * 100
            );

            if ($amount <= 0) {
                throw new Exception("Invalid payment amount.");
            }
            $existingPendingPayment = $this->paymentRepository->getPendingPayment(
                $invoiceId,
                $paidForId
            );

            if ($existingPendingPayment) {
                mysqli_commit($this->connection);

                return [
                    'paymentId' => (int) $existingPendingPayment['payment_id'],
                    'amountOre' => (int) $existingPendingPayment['amount'],
                    'stripePaymentIntentId' => $existingPendingPayment['stripe_payment_intent_id']
                ];
            }
            // Create pending payment.
            $paymentId = $this->paymentRepository->createPendingPayment(
                $invoiceId,
                $payerId,
                $paidForId,
                $method,
                $amount
            );

            mysqli_commit($this->connection);

            return [
                'paymentId' => (int) $paymentId,
                'amountOre' => $amount,
                'stripePaymentIntentId' => null
            ];
        } catch (Throwable $e) {
            mysqli_rollback($this->connection);

            error_log($e->getMessage());

            return false;
        }
    }

    public function createPayment(
        $invoiceId,
        $payerId,
        $paidForId,
        $method


    ) {
        $payerId = (int) $payerId;
        $paidForId = (int) $paidForId;
        mysqli_begin_transaction($this->connection);

        try {
            // Lock the invoice while processing payment
            $invoice = $this->invoiceRepository->getInvoiceForUpdate(
                $invoiceId
            );

            if (!$invoice) {
                throw new Exception("Invoice not found.");
            }

            // Check that both participants belong to this plan
            $validParticipants = $this->participantRepository
                ->getParticipantsInPlan(
                    $invoice->getPlanId(),
                    $payerId,
                    $paidForId
                );

            if (
                count($validParticipants) !== 2 &&
                $payerId !== $paidForId
            ) {
                throw new Exception("Invalid participants for this payment.");
            }

            if (
                $invoice->getParticipantId() !== null
                && (int) $invoice->getParticipantId() !== (int) $paidForId
            ) {
                throw new Exception(
                    "Invoice does not belong to this participant."
                );
            }

            // Check whether the invoice has already been paid
            $existingPayment = $this->paymentRepository->getPaidPayment(
                $invoiceId,
                $paidForId
            );

            if ($existingPayment) {
                throw new Exception("This invoice has already been paid.");
            }

            // Store the amount in øre
            $amount = (int) round((float) $invoice->getTotal() * 100);

            // Record the successful payment
            $paymentId = $this->paymentRepository->createPayment(
                $invoiceId,
                $payerId,
                $paidForId,
                $method,
                $amount
            );

            mysqli_commit($this->connection);

            return $paymentId;
        } catch (Throwable $e) {
            mysqli_rollback($this->connection);

            error_log($e->getMessage());

            return false;
        }
    }
    public function saveStripePaymentIntentId(
        int $paymentId,
        string $paymentIntentId
    ): bool {
        return $this->paymentRepository->updateStripePaymentIntentId(
            $paymentId,
            $paymentIntentId
        );
    }
}
