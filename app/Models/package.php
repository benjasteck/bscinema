<?php

class Package
{
    private ?int $packageId = null;
    private ?string $title = null;
    private ?string $description = null;
    private ?string $picture1 = null;
    private ?string $picture2 = null;
    private ?string $address = null;
    private ?string $status = null;
    private ?int $basePrice = null;
    private ?string $minMovieStart = null;
    private ?string $maxMovieStart = null;
    private ?int $minAttend = null;
    private ?int $maxAttend = null;
    private ?string $includesDesc = null;
    private ?array $timeline = null;
    private ?int $price = null;

    public function __construct(
        ?int $packageId = null,
        ?string $title = null,
        ?string $description = null,
        ?string $picture1 = null,
        ?string $picture2 = null,
        ?string $address = null,
        ?string $status = null,
        ?int $basePrice = null,
        ?string $minMovieStart = null,
        ?string $maxMovieStart = null,
        ?int $minAttend = null,
        ?int $maxAttend = null,
        ?string $includesDesc = null,
        ?array $timeline = null
    ) {
        $this->packageId = $packageId;
        $this->title = $title;
        $this->description = $description;
        $this->picture1 = $picture1;
        $this->picture2 = $picture2;
        $this->address = $address;
        $this->status = $status;
        $this->basePrice = $basePrice;
        $this->minMovieStart = $minMovieStart;
        $this->maxMovieStart = $maxMovieStart;
        $this->minAttend = $minAttend;
        $this->maxAttend = $maxAttend;
        $this->includesDesc = $includesDesc;
        $this->timeline = $timeline;
    }

    public function getPackageId(): ?int
    {
        return $this->packageId;
    }
    public function setPackageId(?int $packageId): void
    {
        $this->packageId = $packageId;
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

    public function getPicture1(): ?string
    {
        return $this->picture1;
    }
    public function setPicture1(?string $picture1): void
    {
        $this->picture1 = $picture1;
    }

    public function getPicture2(): ?string
    {
        return $this->picture2;
    }
    public function setPicture2(?string $picture2): void
    {
        $this->picture2 = $picture2;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }
    public function setAddress(?string $address): void
    {
        $this->address = $address;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }
    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getBasePrice(): ?int
    {
        return $this->basePrice;
    }
    public function setBasePrice(?int $basePrice): void
    {
        $this->basePrice = $basePrice;
    }

    public function getMinMovieStart(): ?string
    {
        return $this->minMovieStart;
    }
    public function setMinMovieStart(?string $minMovieStart): void
    {
        $this->minMovieStart = $minMovieStart;
    }

    public function getMaxMovieStart(): ?string
    {
        return $this->maxMovieStart;
    }
    public function setMaxMovieStart(?string $maxMovieStart): void
    {
        $this->maxMovieStart = $maxMovieStart;
    }

    public function getMinAttend(): ?int
    {
        return $this->minAttend;
    }
    public function setMinAttend(?int $minAttend): void
    {
        $this->minAttend = $minAttend;
    }

    public function getMaxAttend(): ?int
    {
        return $this->maxAttend;
    }
    public function setMaxAttend(?int $maxAttend): void
    {
        $this->maxAttend = $maxAttend;
    }

    public function getIncludesDesc(): ?string
    {
        return $this->includesDesc;
    }
    public function setIncludesDesc(?string $includesDesc): void
    {
        $this->includesDesc = $includesDesc;
    }

    public function getTimeline(): ?array
    {
        return $this->timeline;
    }
    public function setTimeline(?array $timeline): void
    {
        $this->timeline = $timeline;
    }
    public function getPrice(): ?int
    {
        return $this->price;
    }
    public function setPrice(?int $price): void
    {
        $this->price = $price;
    }
}
