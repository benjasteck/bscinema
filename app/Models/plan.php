<?php

class Plan
{
    private ?int $planId = null;
    private ?int $organiserId = null;
    private ?int $showingId = null;
    private ?int $eventId = null;
    private ?int $offerId = null;
    private ?string $status = null;
    private ?int $totalPrice = null;
    private ?string $inviteCode = null;
    private ?string $createdAt = null;
    private ?string $deadline = null;
    private ?string $confirmedAt = null;

    public function __construct(
        ?int $planId = null,
        ?int $organiserId = null,
        ?int $showingId = null,
        ?int $eventId = null,
        ?int $offerId = null,
        ?string $status = null,
        ?int $totalPrice = null,
        ?string $inviteCode = null,
        ?string $createdAt = null,
        ?string $deadline = null,
        ?string $confirmedAt = null,
    ) {
        $this->planId = $planId;
        $this->organiserId = $organiserId;
        $this->showingId = $showingId;
        $this->eventId = $eventId;
        $this->offerId = $offerId;
        $this->status = $status;
        $this->totalPrice = $totalPrice;
        $this->inviteCode = $inviteCode;
        $this->createdAt = $createdAt;
        $this->deadline = $deadline;
        $this->confirmedAt = $confirmedAt;
    }

    public function getPlanId(): ?int
    {
        return $this->planId;
    }
    public function setPlanId(?int $planId): void
    {
        $this->planId = $planId;
    }

    public function getOrganiserId(): ?int
    {
        return $this->organiserId;
    }
    public function setOrganiserId(?int $organiserId): void
    {
        $this->organiserId = $organiserId;
    }

    public function getShowingId(): ?int
    {
        return $this->showingId;
    }
    public function setShowingId(?int $showingId): void
    {
        $this->showingId = $showingId;
    }

    public function getEventId(): ?int
    {
        return $this->eventId;
    }
    public function setEventId(?int $eventId): void
    {
        $this->eventId = $eventId;
    }

    public function getOfferId(): ?int
    {
        return $this->offerId;
    }
    public function setOfferId(?int $offerId): void
    {
        $this->offerId = $offerId;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }
    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getTotalPrice(): ?int
    {
        return $this->totalPrice;
    }
    public function setTotalPrice(?int $totalPrice): void
    {
        $this->totalPrice = $totalPrice;
    }

    public function getInviteCode(): ?string
    {
        return $this->inviteCode;
    }
    public function setInviteCode(?string $inviteCode): void
    {
        $this->inviteCode = $inviteCode;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
    public function setCreatedAt(?string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getDeadline(): ?string
    {
        return $this->deadline;
    }
    public function setDeadline(?string $deadline): void
    {
        $this->deadline = $deadline;
    }

    public function getConfirmedAt(): ?string
    {
        return $this->confirmedAt;
    }
    public function setConfirmedAt(?string $confirmedAt): void
    {
        $this->confirmedAt = $confirmedAt;
    }
}
