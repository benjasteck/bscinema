<?php

class PlanPackage
{
    private ?int $planId = null;
    private ?int $packageId = null;
    private ?string $status = null;
    private ?int $price = null;

    public function __construct(
        ?int $planId = null,
        ?int $packageId = null,
        ?string $status = null,
        ?int $price = null
    ) {
        $this->planId = $planId;
        $this->packageId = $packageId;
        $this->status = $status;
        $this->price = $price;
    }

    public function getPlanId(): ?int
    {
        return $this->planId;
    }
    public function setPlanId(?int $planId): void
    {
        $this->planId = $planId;
    }

    public function getPackageId(): ?int
    {
        return $this->packageId;
    }
    public function setPackageId(?int $packageId): void
    {
        $this->packageId = $packageId;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }
    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }
    public function setPrice(?int $price): void
    {
        $this->price = $price;
    }
}
