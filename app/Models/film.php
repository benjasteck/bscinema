<?php

/**
 * Domain model: Film
 * Pure business entity. No DB knowledge, no array conversion API.
 */
class Film
{
    private ?int $filmId = null;
    private ?string $title = null;
    private ?string $description = null;
    private ?string $trailerUrl = null;
    private ?string $poster = null;
    private ?int $lengthMins = null;
    private ?int $ageRating = null;
    private ?float $rating = null;
    private ?string $premiere = null;

    private array $genres = [];
    private array $castMembers = [];

    // Read-model extras used on listing screens (set by repository when joined)
    private ?float $startingPrice = null;
    private ?string $nextShowing = null;

    public function __construct(
        ?int $filmId = null,
        ?string $title = null,
        ?string $description = null,
        ?string $trailerUrl = null,
        ?string $poster = null,
        ?int $lengthMins = null,
        ?int $ageRating = null,
        ?float $rating = null,
        ?string $premiere = null
    ) {
        $this->filmId = $filmId;
        $this->title = $title;
        $this->description = $description;
        $this->trailerUrl = $trailerUrl;
        $this->poster = $poster;
        $this->lengthMins = $lengthMins;
        $this->ageRating = $ageRating;
        $this->rating = $rating;
        $this->premiere = $premiere;
    }

    public function getFilmId(): ?int
    {
        return $this->filmId;
    }
    public function setFilmId(?int $filmId): void
    {
        $this->filmId = $filmId;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }
    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getTrailerUrl(): ?string
    {
        return $this->trailerUrl;
    }
    public function setTrailerUrl(?string $trailerUrl): void
    {
        $this->trailerUrl = $trailerUrl;
    }

    public function getPoster(): ?string
    {
        return $this->poster;
    }
    public function setPoster(?string $poster): void
    {
        $this->poster = $poster;
    }

    public function getLengthMins(): ?int
    {
        return $this->lengthMins;
    }
    public function setLengthMins(?int $lengthMins): void
    {
        $this->lengthMins = $lengthMins;
    }

    public function getAgeRating(): ?int
    {
        return $this->ageRating;
    }
    public function setAgeRating(?int $ageRating): void
    {
        $this->ageRating = $ageRating;
    }

    public function getRating(): ?float
    {
        return $this->rating;
    }
    public function setRating(?float $rating): void
    {
        $this->rating = $rating;
    }

    public function getPremiere(): ?string
    {
        return $this->premiere;
    }
    public function setPremiere(?string $premiere): void
    {
        $this->premiere = $premiere;
    }

    public function getGenres(): array
    {
        return $this->genres;
    }
    public function setGenres(array $genres): void
    {
        $this->genres = $genres;
    }

    public function getCastMembers(): array
    {
        return $this->castMembers;
    }
    public function setCastMembers(array $castMembers): void
    {
        $this->castMembers = $castMembers;
    }

    public function getStartingPrice(): ?float
    {
        return $this->startingPrice;
    }
    public function setStartingPrice(?float $startingPrice): void
    {
        $this->startingPrice = $startingPrice;
    }

    public function getNextShowing(): ?string
    {
        return $this->nextShowing;
    }
    public function setNextShowing(?string $nextShowing): void
    {
        $this->nextShowing = $nextShowing;
    }

    /** Genre names as a single string for display */
    public function getGenreNames(): string
    {
        if ($this->genres === []) {
            return '';
        }
        return implode(', ', array_map(
            static fn(Genre $g) => $g->getName() ?? '',
            $this->genres
        ));
    }
}
