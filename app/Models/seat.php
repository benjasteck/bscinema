<?php

class Seat
{
    private ?int $seatId = null;
    private ?int $rowNum = null;
    private ?int $seatNumber = null;
    private ?int $hallId = null;



    public function __construct(
        ?int $seatId = null,
        ?int $rowNum = null,
        ?int $seatNumber = null,
        ?int $hallId = null
    ) {
        $this->seatId = $seatId;
        $this->rowNum = $rowNum;
        $this->seatNumber = $seatNumber;
        $this->hallId = $hallId;
    }

    public function getSeatId(): ?int
    {
        return $this->seatId;
    }
    public function setSeatId(?int $seatId): void
    {
        $this->seatId = $seatId;
    }

    public function getRowNum(): ?int
    {
        return $this->rowNum;
    }
    public function setRowNum(?int $rowNum): void
    {
        $this->rowNum = $rowNum;
    }

    public function getSeatNumber(): ?int
    {
        return $this->seatNumber;
    }
    public function setSeatNumber(?int $seatNumber): void
    {
        $this->seatNumber = $seatNumber;
    }

    public function getHallId(): ?int
    {
        return $this->hallId;
    }
    public function setHallId(?int $hallId): void
    {
        $this->hallId = $hallId;
    }
}
