<?php

class InvoiceService
{
    private mysqli $connection;
    private $invoiceRepository;

    public function __construct($connection, $invoiceRepository)
    {
        $this->connection = $connection;
        $this->invoiceRepository = $invoiceRepository;
    }

    public function createParticipantInvoice($planId, $participantId)
    {
        mysqli_begin_transaction($this->connection);

        try {
            // Lock the participant and verify they belong to this plan.
            $participant = $this->invoiceRepository->getParticipantForUpdate(
                $planId,
                $participantId
            );

            if (!$participant) {
                throw new Exception("Participant does not belong to this plan.");
            }

            // Return the existing invoice if one already exists.
            $existingInvoice = $this->invoiceRepository->getParticipantInvoice(
                $planId,
                $participantId
            );

            if ($existingInvoice) {
                mysqli_commit($this->connection);
                return $existingInvoice;
            }

            // Plan price lines (PlanPriceLine objects).
            $priceLines = $this->invoiceRepository->getPlanPriceLines($planId);

            if (empty($priceLines)) {
                throw new Exception("No saved price lines found for this plan.");
            }

            // Packages still attached to the plan.
            $packages = $this->invoiceRepository->getPlanPackages($planId);

            /** @var InvoiceLine[] $invoiceLines */
            $invoiceLines = [];
            $total = 0.0;

            // PlanPriceLine → InvoiceLine
            foreach ($priceLines as $line) {
                $unitPrice = (float) $line->getUnitPrice();

                $invoiceLines[] = new InvoiceLine(
                    null,
                    null,
                    $line->getDescription(),
                    1,
                    $unitPrice
                );

                $total += $unitPrice;
            }

            // Packages → InvoiceLine
            foreach ($packages as $package) {
                $rawPrice = method_exists($package, 'getPrice') && $package->getPrice() !== null
                    ? $package->getPrice()
                    : ($package->getBasePrice() ?? 0);
                $unitPrice = (float) $rawPrice / 100;

                $invoiceLines[] = new InvoiceLine(
                    null,
                    null,
                    $package->getTitle(),
                    1,
                    $unitPrice
                );

                $total += $unitPrice;
            }

            $total = round($total, 2);

            $invoiceNumber = 'INV-' . strtoupper(bin2hex(random_bytes(6)));

            $invoiceId = $this->invoiceRepository->createInvoice(
                $planId,
                $participantId,
                $invoiceNumber,
                $total
            );

            // Persist each InvoiceLine object
            foreach ($invoiceLines as $line) {
                $line->setInvoiceId((int) $invoiceId);
                $this->invoiceRepository->createInvoiceLine($line);
            }

            mysqli_commit($this->connection);

            return $this->invoiceRepository->getParticipantInvoice(
                $planId,
                $participantId
            );
        } catch (Throwable $e) {
            mysqli_rollback($this->connection);
            error_log($e->getMessage());

            return false;
        }
    }
}
