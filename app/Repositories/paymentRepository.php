<?php

class PaymentRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function getPaidPayment($invoiceId, $participantId)
    {
        $sql = "SELECT payment_id
                FROM payment
                WHERE invoice_id = ?
                AND paid_for_id = ?
                AND status = 'paid'
                LIMIT 1";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $invoiceId,
            $participantId
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToPayment($row) : false;
    }
    public function getPendingPayment($invoiceId, $participantId): ?array
    {
        $sql = "SELECT
                payment_id,
                amount,
                stripe_payment_intent_id
            FROM payment
            WHERE invoice_id = ?
            AND paid_for_id = ?
            AND status = 'pending'
            ORDER BY payment_id DESC
            LIMIT 1";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $invoiceId,
            $participantId
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $row ?: null;
    }
    public function createPendingPayment(
        $invoiceId,
        $payerId,
        $paidForId,
        $method,
        $amount
    ) {
        $sql = "INSERT INTO payment (
                invoice_id,
                payer_id,
                paid_for_id,
                status,
                method,
                amount,
                paid_at
            )
            VALUES (?, ?, ?, 'pending', ?, ?, NULL)";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iiisi",
            $invoiceId,
            $payerId,
            $paidForId,
            $method,
            $amount
        );

        mysqli_stmt_execute($stmt);

        $paymentId = mysqli_insert_id($this->connection);

        mysqli_stmt_close($stmt);

        return $paymentId;
    }


    public function updateStripePaymentIntentId(
        int $paymentId,
        string $paymentIntentId
    ): bool {
        $sql = "UPDATE payment
            SET stripe_payment_intent_id = ?
            WHERE payment_id = ?
            AND status = 'pending'";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $paymentIntentId,
            $paymentId
        );

        $success = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        return $success;
    }


    public function markPaymentPaid(string $paymentIntentId): bool
    {
        $sql = "UPDATE payment
            SET status = 'paid',
                paid_at = NOW()
            WHERE stripe_payment_intent_id = ?
            AND status = 'pending'";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "s",
            $paymentIntentId
        );

        $success = mysqli_stmt_execute($stmt);
        $updated = $success && mysqli_stmt_affected_rows($stmt) > 0;

        mysqli_stmt_close($stmt);

        return $updated;
    }


    public function markPaymentFailed(string $paymentIntentId): bool
    {
        $sql = "UPDATE payment
            SET status = 'failed'
            WHERE stripe_payment_intent_id = ?
            AND status = 'pending'";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "s",
            $paymentIntentId
        );

        $success = mysqli_stmt_execute($stmt);
        $updated = $success && mysqli_stmt_affected_rows($stmt) > 0;

        mysqli_stmt_close($stmt);

        return $updated;
    }


    public function markPaymentFailedById(int $paymentId): bool
    {
        $sql = "UPDATE payment
            SET status = 'failed'
            WHERE payment_id = ?
            AND status = 'pending'";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $paymentId);

        $success = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        return $success;
    }


    public function createPayment(
        $invoiceId,
        $payerId,
        $paidForId,
        $method,
        $amount
    ) {
        $sql = "INSERT INTO payment (
                    invoice_id,
                    payer_id,
                    paid_for_id,
                    status,
                    method,
                    amount,
                    paid_at
                )
                VALUES (?, ?, ?, 'paid', ?, ?, NOW())";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iiisi",
            $invoiceId,
            $payerId,
            $paidForId,
            $method,
            $amount
        );

        mysqli_stmt_execute($stmt);

        $paymentId = mysqli_insert_id($this->connection);

        mysqli_stmt_close($stmt);

        return $paymentId;
    }

    public function getParticipantPaymentStatus(int $invoiceId, int $participantId): bool
    {
        $sql = "SELECT EXISTS (
                    SELECT 1
                    FROM payment
                    WHERE invoice_id = ?
                    AND paid_for_id = ?
                    AND status = 'paid'
                ) AS has_paid";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "ii", $invoiceId, $participantId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $payment = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return (bool) $payment['has_paid'];
    }

    public function getInvoicePayments($invoiceId)
    {
        $sql = "
            SELECT
                pay.payment_id,
                pay.payer_id,
                pay.paid_for_id,
                pay.status,
                pay.method,
                pay.amount,
                pay.paid_at,
                payer.first_name AS payer_name,
                paid_for.first_name AS paid_for_name
            FROM payment pay
            JOIN participant payer
                ON payer.participant_id = pay.payer_id
            JOIN participant paid_for
                ON paid_for.participant_id = pay.paid_for_id
            WHERE pay.invoice_id = ?
            ORDER BY pay.paid_at DESC
        ";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $invoiceId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $payments = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        return array_map(fn(array $row) => $this->mapRowToPayment($row), $payments);
    }

    public function getPaymentStatusByStripeIntentId(string $paymentIntentId): ?string
    {
        $sql = "SELECT status
            FROM payment
            WHERE stripe_payment_intent_id = ?
            LIMIT 1";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "s", $paymentIntentId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $row ? $row['status'] : null;
    }

    private function mapRowToPayment(array $row): Payment
    {
        return new Payment(
            isset($row['payment_id']) ? (int) $row['payment_id'] : null,
            isset($row['invoice_id']) ? (int) $row['invoice_id'] : null,
            isset($row['payer_id']) ? (int) $row['payer_id'] : null,
            isset($row['paid_for_id']) ? (int) $row['paid_for_id'] : null,
            $row['status'] ?? null,
            $row['method'] ?? null,
            isset($row['amount']) ? (int) $row['amount'] : null,
            $row['paid_at'] ?? null
        );
    }
}
