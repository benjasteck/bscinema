<?php

/**
 * Read model: plan entity + joined display fields for plan/payment/profile UI.
 */
class PlanViewDto
{
    private Plan $plan;
    private ?string $displayTitle = null;
    private ?string $startsAt = null;
    private ?string $endsAt = null;
    private ?string $hallName = null;
    private ?string $poster = null;
    private ?string $eventPicture = null;
    private ?int $seatCount = null;
    private ?int $paidCount = null;
    private ?int $lengthMins = null;
    private ?int $ageRating = null;
    private ?int $participantId = null;
    private ?string $participantRole = null;
    private ?int $groupSize = null;
    private ?float $amountPaid = null;
    private ?string $firstName = null;

    public function __construct(Plan $plan)
    {
        $this->plan = $plan;
    }

    public function getPlan(): Plan
    {
        return $this->plan;
    }

    public function getDisplayTitle(): ?string
    {
        return $this->displayTitle;
    }
    public function setDisplayTitle(?string $v): void
    {
        $this->displayTitle = $v;
    }

    public function getStartsAt(): ?string
    {
        return $this->startsAt;
    }
    public function setStartsAt(?string $v): void
    {
        $this->startsAt = $v;
    }

    public function getEndsAt(): ?string
    {
        return $this->endsAt;
    }
    public function setEndsAt(?string $v): void
    {
        $this->endsAt = $v;
    }

    public function getHallName(): ?string
    {
        return $this->hallName;
    }
    public function setHallName(?string $v): void
    {
        $this->hallName = $v;
    }

    public function getPoster(): ?string
    {
        return $this->poster;
    }
    public function setPoster(?string $v): void
    {
        $this->poster = $v;
    }

    public function getEventPicture(): ?string
    {
        return $this->eventPicture;
    }
    public function setEventPicture(?string $v): void
    {
        $this->eventPicture = $v;
    }

    public function getSeatCount(): ?int
    {
        return $this->seatCount;
    }
    public function setSeatCount(?int $v): void
    {
        $this->seatCount = $v;
    }

    public function getPaidCount(): ?int
    {
        return $this->paidCount;
    }
    public function setPaidCount(?int $v): void
    {
        $this->paidCount = $v;
    }

    public function getLengthMins(): ?int
    {
        return $this->lengthMins;
    }
    public function setLengthMins(?int $v): void
    {
        $this->lengthMins = $v;
    }

    public function getAgeRating(): ?int
    {
        return $this->ageRating;
    }
    public function setAgeRating(?int $v): void
    {
        $this->ageRating = $v;
    }

    public function getParticipantId(): ?int
    {
        return $this->participantId;
    }
    public function setParticipantId(?int $v): void
    {
        $this->participantId = $v;
    }

    public function getParticipantRole(): ?string
    {
        return $this->participantRole;
    }
    public function setParticipantRole(?string $v): void
    {
        $this->participantRole = $v;
    }

    public function getGroupSize(): ?int
    {
        return $this->groupSize;
    }
    public function setGroupSize(?int $v): void
    {
        $this->groupSize = $v;
    }

    public function getAmountPaid(): ?float
    {
        return $this->amountPaid;
    }
    public function setAmountPaid(?float $v): void
    {
        $this->amountPaid = $v;
    }

    // Delegate core plan fields
    public function getPlanId(): ?int
    {
        return $this->plan->getPlanId();
    }
    public function getOrganiserId(): ?int
    {
        return $this->plan->getOrganiserId();
    }
    public function getShowingId(): ?int
    {
        return $this->plan->getShowingId();
    }
    public function getEventId(): ?int
    {
        return $this->plan->getEventId();
    }
    public function getOfferId(): ?int
    {
        return $this->plan->getOfferId();
    }
    public function getStatus(): ?string
    {
        return $this->plan->getStatus();
    }
    public function getTotalPrice(): ?int
    {
        return $this->plan->getTotalPrice();
    }
    public function getInviteCode(): ?string
    {
        return $this->plan->getInviteCode();
    }
    public function getCreatedAt(): ?string
    {
        return $this->plan->getCreatedAt();
    }
    public function getDeadline(): ?string
    {
        return $this->plan->getDeadline();
    }
    public function getConfirmedAt(): ?string
    {
        return method_exists($this->plan, 'getConfirmedAt') ? $this->plan->getConfirmedAt() : null;
    }
    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }
}
