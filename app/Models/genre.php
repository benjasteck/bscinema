<?php

class Genre
{
    private ?int $genreId = null;
    private ?string $name = null;

    public function __construct(?int $genreId = null, ?string $name = null)
    {
        $this->genreId = $genreId;
        $this->name = $name;
    }

    public function getGenreId(): ?int
    {
        return $this->genreId;
    }

    public function setGenreId(?int $genreId): void
    {
        $this->genreId = $genreId;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }
}
