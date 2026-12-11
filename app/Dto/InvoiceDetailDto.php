<?php

/**
 * Read model: Invoice + participant name/email from join (admin invoice detail).
 */
class InvoiceDetailDto
{
    private Invoice $invoice;
    private ?string $firstName;
    private ?string $email;

    public function __construct(
        Invoice $invoice,
        ?string $firstName = null,
        ?string $email = null
    ) {
        $this->invoice = $invoice;
        $this->firstName = $firstName;
        $this->email = $email;
    }

    public function getInvoice(): Invoice
    {
        return $this->invoice;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getInvoiceId(): ?int
    {
        return $this->invoice->getInvoiceId();
    }

    public function getPlanId(): ?int
    {
        return $this->invoice->getPlanId();
    }

    public function getParticipantId(): ?int
    {
        return $this->invoice->getParticipantId();
    }

    public function getInvoiceNumber(): ?string
    {
        return $this->invoice->getInvoiceNumber();
    }

    public function getTotal(): ?float
    {
        return $this->invoice->getTotal();
    }
}
