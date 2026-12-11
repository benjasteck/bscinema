<?php

class Payment
{
    private ?int $paymentId = null;
    private ?int $invoiceId = null;
    private ?int $payerId = null;
    private ?int $paidForId = null;
    private ?string $status = null;
    private ?string $method = null;
    private ?int $amount = null;
    private ?string $paidAt = null;

    public function __construct(
        ?int $paymentId = null,
        ?int $invoiceId = null,
        ?int $payerId = null,
        ?int $paidForId = null,
        ?string $status = null,
        ?string $method = null,
        ?int $amount = null,
        ?string $paidAt = null
    ) {
        $this->paymentId = $paymentId;
        $this->invoiceId = $invoiceId;
        $this->payerId = $payerId;
        $this->paidForId = $paidForId;
        $this->status = $status;
        $this->method = $method;
        $this->amount = $amount;
        $this->paidAt = $paidAt;
    }

    public function getPaymentId(): ?int
    {
        return $this->paymentId;
    }
    public function setPaymentId(?int $paymentId): void
    {
        $this->paymentId = $paymentId;
    }

    public function getInvoiceId(): ?int
    {
        return $this->invoiceId;
    }
    public function setInvoiceId(?int $invoiceId): void
    {
        $this->invoiceId = $invoiceId;
    }

    public function getPayerId(): ?int
    {
        return $this->payerId;
    }
    public function setPayerId(?int $payerId): void
    {
        $this->payerId = $payerId;
    }

    public function getPaidForId(): ?int
    {
        return $this->paidForId;
    }
    public function setPaidForId(?int $paidForId): void
    {
        $this->paidForId = $paidForId;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }
    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getMethod(): ?string
    {
        return $this->method;
    }
    public function setMethod(?string $method): void
    {
        $this->method = $method;
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }
    public function setAmount(?int $amount): void
    {
        $this->amount = $amount;
    }

    public function getPaidAt(): ?string
    {
        return $this->paidAt;
    }
    public function setPaidAt(?string $paidAt): void
    {
        $this->paidAt = $paidAt;
    }
}
