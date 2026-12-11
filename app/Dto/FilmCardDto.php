<?php

/**
 * Read model: film + list-only fields from joins (not film table columns).
 */
class FilmCardDto
{
    private Film $film;
    private ?float $startingPrice;

    public function __construct(Film $film, ?float $startingPrice = null)
    {
        $this->film = $film;
        $this->startingPrice = $startingPrice;
    }

    public function getFilm(): Film
    {
        return $this->film;
    }

    public function getStartingPrice(): ?float
    {
        return $this->startingPrice;
    }

    // Delegate common film fields so views can keep $film->getTitle() style on the DTO
    public function getFilmId(): ?int
    {
        return $this->film->getFilmId();
    }
    public function getTitle(): ?string
    {
        return $this->film->getTitle();
    }
    public function getDescription(): ?string
    {
        return $this->film->getDescription();
    }
    public function getPoster(): ?string
    {
        return $this->film->getPoster();
    }
    public function getTrailerUrl(): ?string
    {
        return $this->film->getTrailerUrl();
    }
    public function getLengthMins(): ?int
    {
        return $this->film->getLengthMins();
    }
    public function getAgeRating(): ?int
    {
        return $this->film->getAgeRating();
    }
    public function getRating(): ?float
    {
        return $this->film->getRating();
    }
    public function getPremiere(): ?string
    {
        return $this->film->getPremiere();
    }
    /** @return Genre[] */
    public function getGenres(): array
    {
        return $this->film->getGenres();
    }
}
