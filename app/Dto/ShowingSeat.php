<?php

class ShowingSeat
{
    private Seat $seat;
    private string $status;

    public function __construct(Seat $seat, string $status)
    {
        $this->seat = $seat;
        $this->status = $status;
    }

    public function getSeat(): Seat
    {
        return $this->seat;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function isMine(): bool
    {
        return $this->status === 'mine';
    }

    public function isOccupied(): bool
    {
        return $this->status === 'occupied';
    }

    public function getSeatId(): ?int
    {
        return $this->seat->getSeatId();
    }

    public function getRowNum(): ?int
    {
        return $this->seat->getRowNum();
    }

    public function getSeatNumber(): ?int
    {
        return $this->seat->getSeatNumber();
    }

    public function getHallId(): ?int
    {
        return $this->seat->getHallId();
    }
}
