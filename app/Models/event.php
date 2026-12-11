<?php

class Event
{
    private ?int $eventId = null;
    private ?int $hallId = null;
    private ?string $title = null;
    private ?string $description = null;
    private ?string $picture1 = null;
    private ?string $picture2 = null;
    private ?string $eventStart = null;
    private ?string $eventEnd = null;
    private ?string $status = null;
    private ?string $includesDesc = null;
    private ?int $basePrice = null;
    private ?int $minAttend = null;
    private ?int $maxAttend = null;
    private ?array $timeline = null;

    public function __construct(
        ?int $eventId = null,
        ?int $hallId = null,
        ?string $title = null,
        ?string $description = null,
        ?string $picture1 = null,
        ?string $picture2 = null,
        ?string $eventStart = null,
        ?string $eventEnd = null,
        ?string $status = null,
        ?string $includesDesc = null,
        ?int $basePrice = null,
        ?int $minAttend = null,
        ?int $maxAttend = null,
        ?array $timeline = null
    ) {
        $this->eventId = $eventId;
        $this->hallId = $hallId;
        $this->title = $title;
        $this->description = $description;
        $this->picture1 = $picture1;
        $this->picture2 = $picture2;
        $this->eventStart = $eventStart;
        $this->eventEnd = $eventEnd;
        $this->status = $status;
        $this->includesDesc = $includesDesc;
        $this->basePrice = $basePrice;
        $this->minAttend = $minAttend;
        $this->maxAttend = $maxAttend;
        $this->timeline = $timeline;
    }

    public function getEventId(): ?int
    {
        return $this->eventId;
    }
    public function setEventId(?int $eventId): void
    {
        $this->eventId = $eventId;
    }

    public function getHallId(): ?int
    {
        return $this->hallId;
    }
    public function setHallId(?int $hallId): void
    {
        $this->hallId = $hallId;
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

    public function getEventStart(): ?string
    {
        return $this->eventStart;
    }
    public function setEventStart(?string $eventStart): void
    {
        $this->eventStart = $eventStart;
    }

    public function getEventEnd(): ?string
    {
        return $this->eventEnd;
    }
    public function setEventEnd(?string $eventEnd): void
    {
        $this->eventEnd = $eventEnd;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }
    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getIncludesDesc(): ?string
    {
        return $this->includesDesc;
    }
    public function setIncludesDesc(?string $includesDesc): void
    {
        $this->includesDesc = $includesDesc;
    }

    public function getBasePrice(): ?int
    {
        return $this->basePrice;
    }
    public function setBasePrice(?int $basePrice): void
    {
        $this->basePrice = $basePrice;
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

    public function getTimeline(): ?array
    {
        return $this->timeline;
    }
    public function setTimeline(?array $timeline): void
    {
        $this->timeline = $timeline;
    }
}
