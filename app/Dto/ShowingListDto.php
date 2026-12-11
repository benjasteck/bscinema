<?php

/**
 * Read model: showing + joined film title, hall name, plan count.
 */
class ShowingListDto
{
    private Showing $showing;
    private ?string $filmTitle;
    private ?string $hallName;
    private ?int $planCount;

    public function __construct(
        Showing $showing,
        ?string $filmTitle = null,
        ?string $hallName = null,
        ?int $planCount = null
    ) {
        $this->showing = $showing;
        $this->filmTitle = $filmTitle;
        $this->hallName = $hallName;
        $this->planCount = $planCount;
    }

    public function getShowing(): Showing
    {
        return $this->showing;
    }
    public function getFilmTitle(): ?string
    {
        return $this->filmTitle;
    }
    public function getHallName(): ?string
    {
        return $this->hallName;
    }
    public function getPlanCount(): ?int
    {
        return $this->planCount;
    }

    public function getShowingId(): ?int
    {
        return $this->showing->getShowingId();
    }
    public function getFilmId(): ?int
    {
        return $this->showing->getFilmId();
    }
    public function getHallId(): ?int
    {
        return $this->showing->getHallId();
    }
    public function getStartsAt(): ?string
    {
        return $this->showing->getStartsAt();
    }
    public function getEndsAt(): ?string
    {
        return $this->showing->getEndsAt();
    }
    public function getBasePrice(): ?float
    {
        return $this->showing->getBasePrice();
    }
}
