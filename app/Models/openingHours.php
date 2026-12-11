<?php

class OpeningHours
{
    private ?int $openingHoursId = null;
    private ?string $days = null;
    private ?string $opens = null;
    private ?string $closes = null;
    private ?bool $isClosed = null;

    public function __construct(
        ?int $openingHoursId = null,
        ?string $days = null,
        ?string $opens = null,
        ?string $closes = null,
        ?bool $isClosed = null
    ) {
        $this->openingHoursId = $openingHoursId;
        $this->days = $days;
        $this->opens = $opens;
        $this->closes = $closes;
        $this->isClosed = $isClosed;
    }

    public function getOpeningHoursId(): ?int
    {
        return $this->openingHoursId;
    }
    public function setOpeningHoursId(?int $openingHoursId): void
    {
        $this->openingHoursId = $openingHoursId;
    }

    public function getDays(): ?string
    {
        return $this->days;
    }
    public function setDays(?string $days): void
    {
        $this->days = $days;
    }

    public function getOpens(): ?string
    {
        return $this->opens;
    }
    public function setOpens(?string $opens): void
    {
        $this->opens = $opens;
    }

    public function getCloses(): ?string
    {
        return $this->closes;
    }
    public function setCloses(?string $closes): void
    {
        $this->closes = $closes;
    }

    public function getIsClosed(): ?bool
    {
        return $this->isClosed;
    }
    public function setIsClosed(?bool $isClosed): void
    {
        $this->isClosed = $isClosed;
    }
}
