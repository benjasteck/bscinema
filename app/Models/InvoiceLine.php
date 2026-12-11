<?php

class InvoiceLine
{
    private ?int $invoiceLinesId = null;
    private ?int $invoiceId = null;
    private ?string $description = null;
    private ?int $quantity = null;
    private ?float $unitPrice = null;

    public function __construct(
        ?int $invoiceLinesId = null,
        ?int $invoiceId = null,
        ?string $description = null,
        ?int $quantity = null,
        ?float $unitPrice = null
    ) {
        $this->invoiceLinesId = $invoiceLinesId;
        $this->invoiceId = $invoiceId;
        $this->description = $description;
        $this->quantity = $quantity;
        $this->unitPrice = $unitPrice;
    }

    public function getInvoiceLinesId(): ?int
    {
        return $this->invoiceLinesId;
    }
    public function setInvoiceLinesId(?int $invoiceLinesId): void
    {
        $this->invoiceLinesId = $invoiceLinesId;
    }

    public function getInvoiceId(): ?int
    {
        return $this->invoiceId;
    }
    public function setInvoiceId(?int $invoiceId): void
    {
        $this->invoiceId = $invoiceId;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }
    public function setQuantity(?int $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function getUnitPrice(): ?float
    {
        return $this->unitPrice;
    }
    public function setUnitPrice(?float $unitPrice): void
    {
        $this->unitPrice = $unitPrice;
    }
}
