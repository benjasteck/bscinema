<?php

class Hall
{
    private ?int $hallId = null;
    private ?string $name = null;
    private ?string $description = null;
    private ?string $photo = null;
    private ?array $seats = null;


    public function __construct(
        ?int $hallId = null,
        ?string $name = null,
        ?string $description = null,
        ?string $photo = null,
        ?array $seats = null,

    ) {
        $this->hallId = $hallId;
        $this->name = $name;
        $this->description = $description;
        $this->photo = $photo;
        $this->seats = $seats;
    }

    public function getHallId(): ?int
    {
        return $this->hallId;
    }
    public function setHallId(?int $hallId): void
    {
        $this->hallId = $hallId;
    }

    public function getName(): ?string
    {
        return $this->name;
    }
    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }
    public function setPhoto(?string $photo): void
    {
        $this->photo = $photo;
    }

    public function getSeats(): ?array
    {
        return $this->seats;
    }
    public function setSeats(?array $seats): void
    {
        $this->seats = $seats;
    }
}
