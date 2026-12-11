<?php

class PackageTimeline
{
    private ?int $packageTimelineId = null;
    private ?int $packageId = null;
    private ?string $title = null;
    private ?string $description = null;
    private ?int $timeOffset = null;

    public function __construct(
        ?int $packageTimelineId = null,
        ?int $packageId = null,
        ?string $title = null,
        ?string $description = null,
        ?int $timeOffset = null
    ) {
        $this->packageTimelineId = $packageTimelineId;
        $this->packageId = $packageId;
        $this->title = $title;
        $this->description = $description;
        $this->timeOffset = $timeOffset;
    }

    public function getPackageTimelineId(): ?int
    {
        return $this->packageTimelineId;
    }
    public function setPackageTimelineId(?int $packageTimelineId): void
    {
        $this->packageTimelineId = $packageTimelineId;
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

    public function getTimeOffset(): ?int
    {
        return $this->timeOffset;
    }
    public function setTimeOffset(?int $timeOffset): void
    {
        $this->timeOffset = $timeOffset;
    }
}
