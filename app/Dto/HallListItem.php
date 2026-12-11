<?php

/**
 * Read model: Hall + seat count from join (for about / hall lists).
 */
class HallListItem
{
    private Hall $hall;
    private ?int $seatCount;

    public function __construct(Hall $hall, ?int $seatCount = null)
    {
        $this->hall = $hall;
        $this->seatCount = $seatCount;
    }

    public function getHall(): Hall
    {
        return $this->hall;
    }

    public function getSeatCount(): ?int
    {
        return $this->seatCount;
    }

    public function getHallId(): ?int
    {
        return $this->hall->getHallId();
    }
    public function getName(): ?string
    {
        return $this->hall->getName();
    }
    public function getDescription(): ?string
    {
        return $this->hall->getDescription();
    }
    public function getPhoto(): ?string
    {
        return $this->hall->getPhoto();
    }
}
