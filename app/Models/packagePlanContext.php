<?php

/**
 * Join of plan + package + seat count used when adding a package to a plan.
 * Not a table entity — a domain context object for eligibility checks.
 */
class PackagePlanContext
{
    private ?int $planId = null;
    private ?int $organiserId = null;
    private ?string $planStatus = null;
    private ?string $deadline = null;
    private ?string $startsAt = null;
    private ?int $seatCount = null;
    private ?string $packageStatus = null;
    private ?int $basePrice = null;
    private ?string $minMovieStart = null;
    private ?string $maxMovieStart = null;
    private ?int $minAttend = null;
    private ?int $maxAttend = null;

    public function __construct(
        ?int $planId = null,
        ?int $organiserId = null,
        ?string $planStatus = null,
        ?string $deadline = null,
        ?string $startsAt = null,
        ?int $seatCount = null,
        ?string $packageStatus = null,
        ?int $basePrice = null,
        ?string $minMovieStart = null,
        ?string $maxMovieStart = null,
        ?int $minAttend = null,
        ?int $maxAttend = null
    ) {
        $this->planId = $planId;
        $this->organiserId = $organiserId;
        $this->planStatus = $planStatus;
        $this->deadline = $deadline;
        $this->startsAt = $startsAt;
        $this->seatCount = $seatCount;
        $this->packageStatus = $packageStatus;
        $this->basePrice = $basePrice;
        $this->minMovieStart = $minMovieStart;
        $this->maxMovieStart = $maxMovieStart;
        $this->minAttend = $minAttend;
        $this->maxAttend = $maxAttend;
    }

    public function getPlanId(): ?int
    {
        return $this->planId;
    }
    public function getOrganiserId(): ?int
    {
        return $this->organiserId;
    }
    public function getPlanStatus(): ?string
    {
        return $this->planStatus;
    }
    public function getDeadline(): ?string
    {
        return $this->deadline;
    }
    public function getStartsAt(): ?string
    {
        return $this->startsAt;
    }
    public function getSeatCount(): ?int
    {
        return $this->seatCount;
    }
    public function getPackageStatus(): ?string
    {
        return $this->packageStatus;
    }
    public function getBasePrice(): ?int
    {
        return $this->basePrice;
    }
    public function getMinMovieStart(): ?string
    {
        return $this->minMovieStart;
    }
    public function getMaxMovieStart(): ?string
    {
        return $this->maxMovieStart;
    }
    public function getMinAttend(): ?int
    {
        return $this->minAttend;
    }
    public function getMaxAttend(): ?int
    {
        return $this->maxAttend;
    }
}
