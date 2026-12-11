<?php

class EventTimeline
{
    private ?int $eventTimelineId = null;
    private ?int $eventId = null;
    private ?string $title = null;
    private ?string $description = null;
    private ?int $timeOffset = null;

    public function __construct(
        ?int $eventTimelineId = null,
        ?int $eventId = null,
        ?string $title = null,
        ?string $description = null,
        ?int $timeOffset = null
    ) {
        $this->eventTimelineId = $eventTimelineId;
        $this->eventId = $eventId;
        $this->title = $title;
        $this->description = $description;
        $this->timeOffset = $timeOffset;
    }

    public function getEventTimelineId(): ?int
    {
        return $this->eventTimelineId;
    }
    public function setEventTimelineId(?int $eventTimelineId): void
    {
        $this->eventTimelineId = $eventTimelineId;
    }

    public function getEventId(): ?int
    {
        return $this->eventId;
    }
    public function setEventId(?int $eventId): void
    {
        $this->eventId = $eventId;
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

    public function getTimeOffset(): ?int
    {
        return $this->timeOffset;
    }
    public function setTimeOffset(?int $timeOffset): void
    {
        $this->timeOffset = $timeOffset;
    }
}
