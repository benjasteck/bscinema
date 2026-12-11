<?php

/**
 * Domain model: one saved price line on a plan (table plan_price_lines).
 */
class PlanPriceLine
{
    private ?int $planPriceLineId = null;
    private ?int $planId = null;
    private ?string $description = null;
    private ?float $unitPrice = null;
    private ?int $sortOrder = null;

    public function __construct(
        ?int $planPriceLineId = null,
        ?int $planId = null,
        ?string $description = null,
        ?float $unitPrice = null,
        ?int $sortOrder = null
    ) {
        $this->planPriceLineId = $planPriceLineId;
        $this->planId = $planId;
        $this->description = $description;
        $this->unitPrice = $unitPrice;
        $this->sortOrder = $sortOrder;
    }

    public function getPlanPriceLineId(): ?int
    {
        return $this->planPriceLineId;
    }
    public function setPlanPriceLineId(?int $planPriceLineId): void
    {
        $this->planPriceLineId = $planPriceLineId;
    }

    public function getPlanId(): ?int
    {
        return $this->planId;
    }
    public function setPlanId(?int $planId): void
    {
        $this->planId = $planId;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getUnitPrice(): ?float
    {
        return $this->unitPrice;
    }
    public function setUnitPrice(?float $unitPrice): void
    {
        $this->unitPrice = $unitPrice;
    }

    public function getSortOrder(): ?int
    {
        return $this->sortOrder;
    }
    public function setSortOrder(?int $sortOrder): void
    {
        $this->sortOrder = $sortOrder;
    }
}
