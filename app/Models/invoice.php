<?php

class Invoice
{
    private ?int $invoiceId = null;
    private ?int $planId = null;
    private ?int $participantId = null;
    private ?string $invoiceNumber = null;
    private ?float $total = null;
    private ?string $status = null;
    private ?string $createdAt = null;

    private ?array $lines = null;

    public function __construct(
        ?int $invoiceId = null,
        ?int $planId = null,
        ?int $participantId = null,
        ?string $invoiceNumber = null,
        ?float $total = null,
        ?string $status = null,
        ?string $createdAt = null
    ) {
        $this->invoiceId = $invoiceId;
        $this->planId = $planId;
        $this->participantId = $participantId;
        $this->invoiceNumber = $invoiceNumber;
        $this->total = $total;
    }

    public function getInvoiceId(): ?int
    {
        return $this->invoiceId;
    }
    public function setInvoiceId(?int $invoiceId): void
    {
        $this->invoiceId = $invoiceId;
    }

    public function getPlanId(): ?int
    {
        return $this->planId;
    }
    public function setPlanId(?int $planId): void
    {
        $this->planId = $planId;
    }

    public function getParticipantId(): ?int
    {
        return $this->participantId;
    }
    public function setParticipantId(?int $participantId): void
    {
        $this->participantId = $participantId;
    }

    public function getInvoiceNumber(): ?string
    {
        return $this->invoiceNumber;
    }
    public function setInvoiceNumber(?string $invoiceNumber): void
    {
        $this->invoiceNumber = $invoiceNumber;
    }

    public function getTotal(): ?float
    {
        return $this->total;
    }
    public function setTotal(?float $total): void
    {
        $this->total = $total;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }
    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
    public function setCreatedAt(?string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getLines(): ?array
    {
        return $this->lines;
    }
    public function setLines(?array $lines): void
    {
        $this->lines = $lines;
    }
}
