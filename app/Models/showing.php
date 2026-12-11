<?php
class Showing
{
    private ?int $showingId = null;
    private ?int $filmId = null;
    private ?int $hallId = null;
    private ?string $startsAt = null;
    private ?string $endsAt = null;
    private ?float $basePrice = null;

    public function __construct(
        ?int $showingId = null,
        ?int $filmId = null,
        ?int $hallId = null,
        ?string $startsAt = null,
        ?string $endsAt = null,
        ?float $basePrice = null
    ) {
        $this->showingId = $showingId;
        $this->filmId = $filmId;
        $this->hallId = $hallId;
        $this->startsAt = $startsAt;
        $this->endsAt = $endsAt;
        $this->basePrice = $basePrice;
    }

    public function getShowingId(): ?int
    {
        return $this->showingId;
    }
    public function setShowingId(?int $showingId): void
    {
        $this->showingId = $showingId;
    }

    public function getFilmId(): ?int
    {
        return $this->filmId;
    }
    public function setFilmId(?int $filmId): void
    {
        $this->filmId = $filmId;
    }

    public function getHallId(): ?int
    {
        return $this->hallId;
    }
    public function setHallId(?int $hallId): void
    {
        $this->hallId = $hallId;
    }

    public function getStartsAt(): ?string
    {
        return $this->startsAt;
    }
    public function setStartsAt(?string $startsAt): void
    {
        $this->startsAt = $startsAt;
    }

    public function getEndsAt(): ?string
    {
        return $this->endsAt;
    }
    public function setEndsAt(?string $endsAt): void
    {
        $this->endsAt = $endsAt;
    }

    public function getBasePrice(): ?float
    {
        return $this->basePrice;
    }
    public function setBasePrice(?float $basePrice): void
    {
        $this->basePrice = $basePrice;
    }
}
