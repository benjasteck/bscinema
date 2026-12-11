<?php

class CastFilm
{
    private ?int $castId = null;
    private ?int $filmId = null;
    private ?string $role = null;

    public function __construct(
        ?int $castId = null,
        ?int $filmId = null,
        ?string $role = null
    ) {
        $this->castId = $castId;
        $this->filmId = $filmId;
        $this->role = $role;
    }

    public function getCastId(): ?int
    {
        return $this->castId;
    }
    public function setCastId(?int $castId): void
    {
        $this->castId = $castId;
    }

    public function getFilmId(): ?int
    {
        return $this->filmId;
    }
    public function setFilmId(?int $filmId): void
    {
        $this->filmId = $filmId;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }
    public function setRole(?string $role): void
    {
        $this->role = $role;
    }
}
