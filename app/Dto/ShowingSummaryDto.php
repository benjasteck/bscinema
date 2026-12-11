<?php

/**
 * Read model: showing + occupancy/revenue summary for admin bookings.
 */
class ShowingSummaryDto
{
    private Showing $showing;
    private ?string $filmTitle;
    private ?string $hallName;
    private ?int $totalSeats;
    private ?int $confirmedSeats;
    private ?int $heldSeats;
    private ?int $freeSeats;
    private ?float $revenue;

    public function __construct(
        Showing $showing,
        ?string $filmTitle = null,
        ?string $hallName = null,
        ?int $totalSeats = null,
        ?int $confirmedSeats = null,
        ?int $heldSeats = null,
        ?int $freeSeats = null,
        ?float $revenue = null
    ) {
        $this->showing = $showing;
        $this->filmTitle = $filmTitle;
        $this->hallName = $hallName;
        $this->totalSeats = $totalSeats;
        $this->confirmedSeats = $confirmedSeats;
        $this->heldSeats = $heldSeats;
        $this->freeSeats = $freeSeats;
        $this->revenue = $revenue;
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
    public function getTotalSeats(): ?int
    {
        return $this->totalSeats;
    }
    public function getConfirmedSeats(): ?int
    {
        return $this->confirmedSeats;
    }
    public function getHeldSeats(): ?int
    {
        return $this->heldSeats;
    }
    public function getFreeSeats(): ?int
    {
        return $this->freeSeats;
    }
    public function getRevenue(): ?float
    {
        return $this->revenue;
    }

    public function getShowingId(): ?int
    {
        return $this->showing->getShowingId();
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
