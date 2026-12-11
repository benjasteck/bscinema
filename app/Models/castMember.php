<?php

class castMember
{
    private ?int $castId = null;
    private ?string $firstName = null;
    private ?string $lastName = null;
    private ?array $filmRoles = null;

    public function __construct(
        ?int $castId = null,
        ?string $firstName = null,
        ?string $lastName = null,
        ?array $filmRoles = null
    ) {
        $this->castId = $castId;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->filmRoles = $filmRoles;
    }

    public function getCastId(): ?int
    {
        return $this->castId;
    }
    public function setCastId(?int $castId): void
    {
        $this->castId = $castId;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }
    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }
    public function setLastName(?string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function getFilmRoles(): ?array
    {
        return $this->filmRoles;
    }
    public function setFilmRoles(?array $filmRoles): void
    {
        $this->filmRoles = $filmRoles;
    }
}
